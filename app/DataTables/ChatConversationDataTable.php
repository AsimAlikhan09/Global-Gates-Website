<?php

namespace App\DataTables;

use App\Models\ChatConversation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ChatConversationDataTable extends BaseDataTable
{
    public function headers(): array
    {
        return [
            ['title' => 'ID', 'name' => 'chat_conversations.id', 'value' => 'id', 'type' => 'number', 'searchable' => false],
            ['title' => 'Visitor', 'name' => 'chat_conversations.visitor_name', 'value' => 'visitor_name', 'type' => 'text'],
            ['title' => 'Last message', 'name' => 'chat_conversations.last_message_at', 'value' => 'last_message_at', 'type' => 'datetime'],
            ['title' => 'Started from', 'name' => 'chat_conversations.started_from', 'value' => 'started_from', 'type' => 'text', 'searchable' => false],
            ['title' => 'Unread', 'name' => 'chat_conversations.unread_count', 'value' => 'unread_count', 'type' => 'number'],
            ['title' => 'Status', 'name' => 'chat_conversations.status', 'value' => 'status', 'type' => 'map',
                'map' => ['open' => 'Open', 'closed' => 'Closed'],
                'class' => ['open' => 'bg-emerald-100 text-emerald-700', 'closed' => 'bg-slate-200 text-slate-600'],
            ],
            ['title' => '', 'name' => 'chat_conversations.id', 'value' => 'id', 'type' => 'action', 'searchable' => false,
                'href' => route('admin.chat.show', ':id'), 'label' => 'Open',
            ],
        ];
    }

    public function query(Request $request): Builder
    {
        return ChatConversation::query()
            ->select([
                'chat_conversations.id',
                'chat_conversations.visitor_name',
                'chat_conversations.visitor_phone',
                'chat_conversations.started_from',
                'chat_conversations.status',
                'chat_conversations.unread_count',
                'chat_conversations.last_message_at',
            ])
            ->when($request->status, function ($q, $status) {
                $q->where('chat_conversations.status', $status);
            })
            ->when($request->unread, function ($q, $unread) {
                $q->where('chat_conversations.unread_count', '>', 0);
            });
    }
}
