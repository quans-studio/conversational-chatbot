<?php

namespace App\Support\Telegram\Http\Middleware;

use App\Models\Telegram\TelegramUser;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

final class TelegramBotBlockedByUserMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var TelegramUser $telegramUser */
        $telegramUser = Auth::user();

        if ($telegramUser->is_bot_blocked) {
            return response()->json([
                'status' => false,
                'message' => 'Access denied. The bot is blocked by the user',
            ]);
        }

        return $next($request);
    }
}
