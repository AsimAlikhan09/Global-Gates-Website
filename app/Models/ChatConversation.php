<?php

namespace App\Models;

use App\Enums\ChatStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChatConversation extends Model
{
    protected $fillable = [
        'uuid', 'lead_id', 'visitor_name', 'visitor_phone', 'started_from',
        'status', 'unread_count', 'last_message', 'last_message_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => ChatStatus::class,
            'unread_count' => 'integer',
            'last_message_at' => 'datetime',
        ];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'conversation_id')->orderBy('id');
    }

    public function scopeOpen(Builder $query): void
    {
        $query->where('chat_conversations.status', ChatStatus::Open->value);
    }

    public function scopeUnread(Builder $query): void
    {
        $query->where('chat_conversations.unread_count', '>', 0);
    }
}
