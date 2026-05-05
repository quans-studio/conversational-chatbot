<?php

namespace App\Support\Telegram\Http\Middleware;

use App\Models\Telegram\TelegramUser;
use App\Support\Telegram\Services\Messages\TelegramBlockMessage;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

final class TelegramBlockedUserMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var TelegramUser $telegramUser */
        $telegramUser = Auth::user();

        if ($telegramUser->is_blocked) {
            try {
                TelegramBlockMessage::make($telegramUser)->run();
            } catch (Throwable $exception) {
                Log::channel('telegram_webhook')
                    ->error(
                        'Error send message about profile blocked:' . PHP_EOL
                        . $exception->getMessage()
                    );
            }

            return response()->json([
                'status' => false,
                'message' => 'Access denied. You are blocked.',
            ]);
        }

        return $next($request);
    }
}
