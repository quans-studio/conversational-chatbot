<?php

namespace App\Support\Telegram\Http\Middleware;

use App\Models\Telegram\TelegramUser;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

final class TelegramUserMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var TelegramUser|null $telegramUser */
        $telegramUser = Auth::user();

        if (is_null($telegramUser)) {
            return response()->json([
                'status' => false,
                'message' => 'Access denied. Incorrect user.',
            ]);
        }

        return $next($request);
    }
}
