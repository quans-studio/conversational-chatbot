<?php

namespace App\Support\Telegram\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Telegram\Bot\Laravel\Facades\Telegram;

final class TelegramWebhookUpdateMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $update = Telegram::bot()
            ->getWebhookUpdate(false);

        $objectType = $update->objectType();

        if (!in_array($objectType, [
            'message',
            'callback_query',
            'my_chat_member',
        ], true)) {
            return $this->failure();
        }

        $chat = $update->getChat();

        $chatId = $chat->get('id');

        if (is_null($chatId)) {
            return $this->failure();
        }

        $type = $chat->get('type');

        // Reject non-private chats.
        if ($type !== 'private') {
            return response()->json([
                'status' => false,
                'message' => 'Access denied. The chat must be private.',
            ]);
        }

        return $next($request);
    }

    private function failure(): JsonResponse
    {
        return response()->json([
            'status' => false,
            'message' => 'Access denied.',
        ]);
    }
}
