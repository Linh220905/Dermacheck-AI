<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'chat_type',
        'diagnosis',
        'diagnosis_probabilities',
        'user_message',
        'assistant_response',
    ];

    protected $casts = [
        'diagnosis_probabilities' => 'array',
        'created_at' => 'datetime',
    ];

    /**
     * Get the user that owns the chat history.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include consultation chats.
     */
    public function scopeConsultation($query)
    {
        return $query->where('chat_type', 'consultation');
    }

    /**
     * Scope a query to only include diagnosis chats.
     */
    public function scopeDiagnosis($query)
    {
        return $query->where('chat_type', 'diagnosis');
    }

    /**
     * Scope a query to only include chats for a specific session.
     */
    public function scopeForSession($query, $sessionId)
    {
        return $query->where('session_id', $sessionId);
    }

    /**
     * Get chat history for a user with pagination.
     */
    public static function getUserChatHistory($userId, $perPage = 20)
    {
        return self::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get chat sessions for a user.
     */
    public static function getUserChatSessions($userId)
    {
        return self::where('user_id', $userId)
            ->select('session_id', 'chat_type', 'diagnosis', 'created_at')
            ->groupBy('session_id', 'chat_type', 'diagnosis', 'created_at')
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
