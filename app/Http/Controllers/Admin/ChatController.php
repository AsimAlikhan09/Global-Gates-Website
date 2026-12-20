<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ResponseHelper;
use App\DataTables\ChatConversationDataTable;
use App\Enums\ChatStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReplyChatRequest;
use App\Models\ChatConversation;
use App\Services\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function __construct(private ChatService $chat) {}

    public function index(ChatConversationDataTable $table): View
    {
        return view('admin.chat.index', [
            'headers' => $table->headers(),
            'statuses' => ChatStatus::cases(),
        ]);
    }

    public function datatable(Request $request, ChatConversationDataTable $table): JsonResponse
    {
        return $table->json($request);
    }

    public function feed(Request $request): JsonResponse
    {
        return ResponseHelper::success([
            'messages' => $this->chat->recentVisitorFeed($request->integer('after') ?: null),
        ]);
    }

    public function show(ChatConversation $conversation): View
    {
        $this->chat->markRead($conversation);

        return view('admin.chat.show', [
            'conversation' => $this->chat->detail($conversation),
        ]);
    }

    public function reply(ReplyChatRequest $request, ChatConversation $conversation): JsonResponse
    {
        $message = $this->chat->reply($request, $conversation);

        return ResponseHelper::success(['message' => $this->chat->messagePayload($message)]);
    }

    public function read(ChatConversation $conversation): JsonResponse
    {
        $this->chat->markRead($conversation);

        return ResponseHelper::success(['unread_count' => 0]);
    }

    public function close(ChatConversation $conversation): RedirectResponse
    {
        $this->chat->close($conversation);

        return ResponseHelper::back('Conversation closed.');
    }
}
