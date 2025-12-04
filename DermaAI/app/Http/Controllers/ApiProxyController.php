<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ApiProxyController extends Controller
{
    private $djangoApiUrl;

    public function __construct()
    {
        $this->djangoApiUrl = rtrim(config('derma.django.api_url'), '/');
    }

    /**
     * Proxy all API requests to Django server
     */
    public function proxy(Request $request, $path = '')
    {
        try {
            $normalizedPath = ltrim($path, '/');
            $djangoUrl = $this->djangoApiUrl . '/' . $normalizedPath;

            if ($normalizedPath !== '' && substr($djangoUrl, -1) !== '/') {
                $djangoUrl .= '/';
            }

            $method = $request->method();
            $httpRequest = Http::acceptJson()->timeout(config('derma.django.timeout', 30));

            // Forward Authorization header
            if ($request->headers->has('Authorization')) {
                $httpRequest = $httpRequest->withToken(str_replace('Bearer ', '', $request->header('Authorization')));
            }

            // -----------------------
            // Handle POST with file
            // -----------------------
            if ($method === 'POST' && $request->hasFile('image')) {
                $file = $request->file('image');

                $response = $httpRequest
                    ->asMultipart()
                    ->attach('image', file_get_contents($file->getRealPath()), $file->getClientOriginalName())
                    ->post($djangoUrl, $request->except('image'));

            } else {
                // POST without file or other methods
                switch ($method) {
                    case 'GET':
                        $response = $httpRequest->get($djangoUrl, $request->query());
                        break;
                    case 'POST':
                        $ct = strtolower($request->header('content-type', ''));
                        if (str_contains($ct, 'application/json')) {
                            $response = $httpRequest
                                ->withHeaders(['Content-Type' => 'application/json'])
                                ->send('POST', $djangoUrl, ['body' => $request->getContent()]);
                        } else {
                            $response = $httpRequest->asForm()->post($djangoUrl, $request->all());
                        }
                        break;
                    case 'PUT':
                        $ct = strtolower($request->header('content-type', ''));
                        if (str_contains($ct, 'application/json')) {
                            $response = $httpRequest
                                ->withHeaders(['Content-Type' => 'application/json'])
                                ->send('PUT', $djangoUrl, ['body' => $request->getContent()]);
                        } else {
                            $response = $httpRequest->asForm()->put($djangoUrl, $request->all());
                        }
                        break;
                    case 'DELETE':
                        $response = $httpRequest->delete($djangoUrl, $request->all());
                        break;
                    default:
                        return response()->json(['error' => 'Method not allowed'], 405);
                }
            }

            // Logging upstream failure
            if ($response->failed()) {
                Log::warning('API Proxy upstream failure', [
                    'method' => $method,
                    'django_url' => $djangoUrl,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }

            return response($response->body(), $response->status(), $response->headers());

        } catch (\Exception $e) {
            Log::error('API Proxy Error: ' . $e->getMessage());
            return response()->json([
                'error' => 'API service temporarily unavailable',
                'message' => $e->getMessage()
            ], 503);
        }
    }

    /**
     * Health check for Django API
     */
    public function healthCheck()
    {
        try {
            $response = Http::get($this->djangoApiUrl . '/health/');
            return response()->json([
                'status' => 'healthy',
                'django_status' => $response->json()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'unhealthy',
                'error' => $e->getMessage()
            ], 503);
        }
    }
}
