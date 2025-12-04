<?php

namespace App\Http\Controllers;

use App\Models\ChatHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ChatHistoryController extends Controller
{
    /**
     * Display chat history for all users (no authentication required).
     */
    public function index()
    {
        // $user = Auth::user();
        // $chatHistory = ChatHistory::getUserChatHistory($user->id);
        
        // Show all chat history when no authentication
        $chatHistory = ChatHistory::orderBy('created_at', 'desc')->get();
        
        return view('chat-history.index', compact('chatHistory'));
    }

    /**
     * Display chat sessions for all users (no authentication required).
     */
    public function sessions()
    {
        // $user = Auth::user();
        // $chatSessions = ChatHistory::getUserChatSessions($user->id);
        
        // Show all chat sessions when no authentication
        $chatSessions = ChatHistory::select('session_id', 'created_at')
            ->groupBy('session_id', 'created_at')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('chat-history.sessions', compact('chatSessions'));
    }

    /**
     * Display chat history for a specific session (no authentication required).
     */
    public function showSession($sessionId)
    {
        // $user = Auth::user();
        // $chatHistory = ChatHistory::where('user_id', $user->id)
        //     ->where('session_id', $sessionId)
        //     ->orderBy('created_at', 'asc')
        //     ->get();
        
        // Show session history without user filtering
        $chatHistory = ChatHistory::where('session_id', $sessionId)
            ->orderBy('created_at', 'asc')
            ->get();
        
        if ($chatHistory->isEmpty()) {
            return redirect()->route('chat-history.index')->with('error', 'Không tìm thấy lịch sử chat.');
        }
        
        return view('chat-history.show-session', compact('chatHistory', 'sessionId'));
    }

    /**
     * Store a new chat message in history.
     */
    public function store(Request $request)
    {
        try {
            Log::info('Chat history store request received', [
                'request_data' => $request->all(),
                'user_authenticated' => Auth::check(),
                'user_id' => Auth::id()
            ]);

				$request->validate([
					'session_id' => 'required',
					'chat_type' => 'required|in:consultation,diagnosis',
					'diagnosis' => 'nullable|string',
					'diagnosis_probabilities' => 'nullable|array',
					'user_message' => 'required|string',
					'assistant_response' => 'required|string',
				]);

            // $user = Auth::user();
            
            // No authentication required - use default user_id or null
            $userId = Auth::check() ? Auth::id() : null; // Use null if no user is authenticated
            
            // if (!$user) {
            //     Log::error('No authenticated user found');
            //     return response()->json([
            //         'success' => false,
            //         'message' => 'User not authenticated'
            //     ], 401);
            // }

            Log::info('Creating chat history record', [
                'user_id' => $userId,
                'session_id' => $request->session_id,
                'chat_type' => $request->chat_type
            ]);
            
				$chatHistory = ChatHistory::create([
					'user_id' => $userId,
					'session_id' => (string) $request->session_id,
					'chat_type' => $request->chat_type,
					'diagnosis' => $request->diagnosis,
					'diagnosis_probabilities' => $request->diagnosis_probabilities,
					'user_message' => $request->user_message,
					'assistant_response' => $request->assistant_response,
				]);

            Log::info('Chat history saved successfully', [
                'user_id' => $userId,
                'session_id' => $request->session_id,
                'chat_type' => $request->chat_type,
                'diagnosis' => $request->diagnosis,
                'chat_history_id' => $chatHistory->id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Chat history saved successfully',
                'id' => $chatHistory->id
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation error: ' . json_encode($e->errors()));
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error saving chat history: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error saving chat history: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a chat session (no authentication required).
     */
    public function deleteSession($sessionId)
    {
        // $user = Auth::user();
        
        // Delete session without user filtering
        $deleted = ChatHistory::where('session_id', $sessionId)->delete();
        
        if ($deleted > 0) {
            return redirect()->route('chat-history.sessions')->with('success', 'Đã xóa lịch sử chat.');
        }
        
        return redirect()->route('chat-history.sessions')->with('error', 'Không thể xóa lịch sử chat.');
    }

    /**
     * Clear all chat history (no authentication required).
     */
    public function clearAll()
    {
        // $user = Auth::user();
        
        // Delete all chat history
        ChatHistory::truncate(); // This will delete all records in the table
        
        return redirect()->route('chat-history.index')->with('success', 'Đã xóa tất cả lịch sử chat.');
    }
}
