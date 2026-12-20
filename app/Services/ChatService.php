<?php

namespace App\Services;

use App\Enums\ChatSender;
use App\Enums\ChatStatus;
use App\Enums\LeadSource;
use App\Events\ChatMessageSent;
use App\Http\Requests\Admin\ReplyChatRequest;
use App\Http\Requests\Chat\StartChatRequest;
use App\Http\Requests\Chat\StoreChatMessageRequest;
use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\Program;
use App\Models\Service;
use Illuminate\Support\Str;

class ChatService
{
    public function __construct(private ActivityService $activity, private LeadService $leads) {}

    /**
     * Open a conversation from the visitor widget: a lead (source "chat")
     * plus the conversation and its first message.
     */
    public function start(StartChatRequest $request): ChatConversation
    {
        $page = Str::of((string) $request->validated('started_from'))->before('?');

        // A chat opened on a service or programme page is an enquiry about that page.
        $lead = $this->leads->capture([
            'name' => $request->validated('name'),
            'phone' => $request->validated('phone'),
            'answers' => ['message' => $request->validated('message')],
            'service_id' => Service::query()->where('slug', $page->match('~/services/([^/]+)~')->toString())->value('id'),
            'program_id' => Program::query()->where('slug', $page->match('~/(?:programs|eligibility)/([^/]+)~')->toString())->value('id'),
        ], LeadSource::Chat);

        $conversation = ChatConversation::query()->create([
            'uuid' => (string) Str::uuid(),
            'lead_id' => $lead->id,
            'visitor_name' => $request->validated('name'),
            'visitor_phone' => $request->validated('phone'),
            'started_from' => $request->validated('started_from'),
            'status' => ChatStatus::Open,
        ]);

        $this->record($conversation, ChatSender::Visitor, $request->validated('message'));

        return $conversation;
    }

    public function findByUuid(string $uuid): ChatConversation
    {
        return ChatConversation::query()->where('uuid', $uuid)->firstOrFail();
    }

    /**
     * A thin, visitor-safe payload list (never exposes sender user id).
     *
     * @return array<int, array<string, mixed>>
     */
    public function visitorMessages(ChatConversation $conversation, ?int $after = null): array
    {
        return ChatMessage::query()
            ->where('conversation_id', $conversation->id)
            ->when($after, function ($q, $after) {
                $q->where('chat_messages.id', '>', $after);
            }, function ($q) {
                $q->limit(config('chat.history_limit'));
            })
            ->orderByDesc('chat_messages.id')
            ->get(['chat_messages.id', 'chat_messages.sender', 'chat_messages.body', 'chat_messages.created_at'])
            ->reverse()
            ->values()
            ->toArray();
    }

    public function postVisitorMessage(ChatConversation $conversation, StoreChatMessageRequest $request): ChatMessage
    {
        return $this->record($conversation, ChatSender::Visitor, $request->validated('body'));
    }

    /**
     * Newest visitor messages across every conversation — the admin notifier's
     * polling fallback when the websocket is unavailable.
     *
     * @return array<int, array<string, mixed>>
     */
    public function recentVisitorFeed(?int $after = null): array
    {
        return ChatMessage::query()
            ->join('chat_conversations', 'chat_conversations.id', '=', 'chat_messages.conversation_id')
            ->where('chat_messages.sender', ChatSender::Visitor->value)
            ->when($after, function ($q, $after) {
                $q->where('chat_messages.id', '>', $after);
            })
            ->orderBy('chat_messages.id')
            ->limit(20)
            ->get([
                'chat_messages.id',
                'chat_messages.conversation_id',
                'chat_conversations.uuid as conversation_uuid',
                'chat_conversations.visitor_name',
                'chat_messages.body',
                'chat_messages.created_at',
            ])
            ->toArray();
    }

    /**
     * The shape sent to the visitor's widget — safe fields only.
     *
     * @return array<string, mixed>
     */
    public function messagePayload(ChatMessage $message): array
    {
        return [
            'id' => $message->id,
            'sender' => $message->sender->value,
            'body' => $message->body,
            'created_at' => $message->created_at?->toIso8601String(),
        ];
    }

    /**
     * A conversation with everything the admin thread needs.
     */
    public function detail(ChatConversation $conversation): ChatConversation
    {
        return $conversation->load([
            'lead:id,name,phone,email',
            'messages' => fn ($q) => $q->select([
                'chat_messages.id', 'chat_messages.conversation_id', 'chat_messages.sender',
                'chat_messages.body', 'chat_messages.created_at',
            ]),
        ]);
    }

    public function reply(ReplyChatRequest $request, ChatConversation $conversation): ChatMessage
    {
        return $this->record($conversation, ChatSender::Staff, $request->validated('body'));
    }

    public function markRead(ChatConversation $conversation): void
    {
        $conversation->update(['unread_count' => 0]);
    }

    public function close(ChatConversation $conversation): ChatConversation
    {
        $conversation->update(['status' => ChatStatus::Closed]);

        $this->activity->log('chat.closed', $conversation);

        return $conversation;
    }

    /**
     * Persist a message, keep the conversation summary current and fan it out.
     */
    private function record(ChatConversation $conversation, ChatSender $sender, string $body): ChatMessage
    {
        $message = $conversation->messages()->create([
            'sender' => $sender,
            'user_id' => $sender === ChatSender::Staff ? auth()->id() : null,
            'body' => $body,
        ]);

        $conversation->update([
            'last_message' => $body,
            'last_message_at' => $message->created_at,
        ]);

        if ($sender === ChatSender::Visitor) {
            $conversation->increment('unread_count');
        } else {
            $conversation->update(['unread_count' => 0]);
        }

        rescue(function () use ($message, $conversation): void {
            ChatMessageSent::dispatch($message, $conversation->uuid, $conversation->visitor_name);
        });

        return $message;
    }
}
