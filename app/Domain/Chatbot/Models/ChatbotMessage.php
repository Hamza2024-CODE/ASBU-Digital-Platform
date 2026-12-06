<?php

namespace App\Domain\Chatbot\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatbotMessage extends Model
{
    public const SENDER_VISITOR = 'visitor';
    public const SENDER_BOT = 'bot';
    public const SENDER_ADMIN = 'admin';

    protected $fillable = [
        'conversation_id',
        'sender_type',
        'admin_user_id',
        'body',
        'matched_qa_id',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(ChatbotConversation::class, 'conversation_id');
    }

    public function adminUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_user_id');
    }

    public function matchedQa(): BelongsTo
    {
        return $this->belongsTo(ChatbotQaItem::class, 'matched_qa_id');
    }
}
