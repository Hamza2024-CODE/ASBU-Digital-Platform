<?php

namespace App\Domain\Chatbot\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChatbotConversation extends Model
{
    public const STATUS_BOT_ACTIVE = 'bot_active';
    public const STATUS_NEEDS_ADMIN = 'needs_admin';
    public const STATUS_ADMIN_REPLIED = 'admin_replied';
    public const STATUS_CLOSED = 'closed';

    protected $fillable = [
        'session_token',
        'locale',
        'visitor_name',
        'visitor_email',
        'visitor_organization',
        'status',
        'unread_by_admin',
        'last_message_at',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'unread_by_admin' => 'boolean',
            'last_message_at' => 'datetime',
        ];
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ChatbotMessage::class, 'conversation_id')->orderBy('id');
    }
}
