<?php

namespace App\Support\Telegram\Http\Middleware;

use App\Models\Telegram\TelegramUser;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Telegram\Bot\Laravel\Facades\Telegram;

final class TelegramMyChatMemberMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var TelegramUser $telegramUser */
        $telegramUser = Auth::user();

        $update = Telegram::bot()
            ->getWebhookUpdate(false);

        $objectType = $update->objectType();

        if ($objectType !== 'my_chat_member') {
            return $next($request);
        }

        $newChatMember = $update->myChatMember?->newChatMember;

        if (is_null($newChatMember)) {
            return $next($request);
        }

        if ($newChatMember->status === 'kicked') {
            $telegramUser->update([
                'is_bot_blocked' => true,
            ]);
        }

        if ($newChatMember->status === 'member') {
            $telegramUser->update([
                'is_bot_blocked' => false,
            ]);
        }

        return $next($request);
    }
}
