<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiProxyController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// API Proxy Routes - Forward all API requests to Django
Route::prefix('django')->group(function () {
    // Health check for Django API
    Route::get('/health', [ApiProxyController::class, 'healthCheck']);
    
    // Proxy all other API requests to Django
    Route::any('/{path?}', [ApiProxyController::class, 'proxy'])->where('path', '.*');
});

// Direct API routes (if you want to keep some Laravel API endpoints)
Route::get('/health', function () {
    return response()->json([
        'status' => 'healthy',
        'service' => 'Laravel',
        'timestamp' => now()
    ]);
});
