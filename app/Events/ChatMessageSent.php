<?php

namespace App\Events;

use App\Models\ChatMessage;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * A chat message was written. Broadcast now (no queue) to the visitor's public
 * channel and the staff private channel. The payload deliberately excludes the
 * staff user id so nothing staff-only can leak to a visitor's socket.
 */
class ChatMessageSent implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public ChatMessage $message,
        public string $conversationUuid,
        public ?string $visitorName = null,
    ) {}

    /**
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('chat.'.$this->conversationUuid),
            new PrivateChannel('chat.staff'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->message->id,
            'conversation_id' => $this->message->conversation_id,
            'conversation_uuid' => $this->conversationUuid,
            'sender' => $this->message->sender->value,
            'body' => $this->message->body,
            'created_at' => $this->message->created_at?->toIso8601String(),
            'visitor_name' => $this->visitorName,
        ];
    }
}
