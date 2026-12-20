<?php

namespace App\Http\Controllers\Chat;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Chat\StartChatRequest;
use App\Http\Requests\Chat\StoreChatMessageRequest;
use App\Services\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VisitorChatController extends Controller
{
    public function __construct(private ChatService $chat) {}

    public function start(StartChatRequest $request): JsonResponse
    {
        abort_unless(config('chat.enabled'), 404);

        $conversation = $this->chat->start($request);

        return ResponseHelper::success([
            'uuid' => $conversation->uuid,
            'messages' => $this->chat->visitorMessages($conversation),
        ], 201);
    }

    public function messages(Request $request, string $uuid): JsonResponse
    {
        abort_unless(config('chat.enabled'), 404);

        $conversation = $this->chat->findByUuid($uuid);

        return ResponseHelper::success([
            'status' => $conversation->status->value,
            'messages' => $this->chat->visitorMessages($conversation, $request->integer('after') ?: null),
        ]);
    }

    public function store(StoreChatMessageRequest $request, string $uuid): JsonResponse
    {
        abort_unless(config('chat.enabled'), 404);

        $message = $this->chat->postVisitorMessage($this->chat->findByUuid($uuid), $request);

        return ResponseHelper::success(['message' => $this->chat->messagePayload($message)], 201);
    }
}
