<?php

namespace App\Support\Telegram\Http\Middleware;

use App\Models\Telegram\TelegramUser;
use App\Support\Telegram\Services\Messages\TelegramBlockMessage;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Telegram\Bot\Laravel\Facades\Telegram;
use Telegram\Bot\Objects\Update;
use Throwable;

final class TelegramGuardMiddleware
{
    private const string SECRET_HEADER = 'X-TELEGRAM-BOT-API-SECRET-TOKEN';

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->secretCheck($request)) {
            return $this->failure();
        }

        if ($this->tokenCheck($request)) {
            return $this->failure();
        }

        $update = Telegram::bot()
            ->getWebhookUpdate(false);

        if ($this->updateCheck($update)) {
            return $this->failure();
        }

        if ($this->userCheck($update)) {
            return $this->failure();
        }

        return $next($request);
    }

    private function secretCheck(Request $request): bool
    {
        $token = $request->header(self::SECRET_HEADER);

        return $token !== config('telegram.secret_token');
    }

    private function tokenCheck(Request $request): bool
    {
        if (!App::isProduction()) {
            return false;
        }

        /** @var string|null $token */
        $token = $request->route('token');

        return $token !== config('telegram.bots.bot.token');
    }

    private function updateCheck(Update $update): bool
    {
        $objectType = $update->objectType();

        if (!in_array($objectType, [
            'message',
            'callback_query',
            'my_chat_member',
        ], true)) {
            return true;
        }

        $chat = $update->getChat();

        $chatId = $chat->get('id');

        if (is_null($chatId)) {
            return true;
        }

        $type = $chat->get('type');

        // Reject non-private chats.
        return $type !== 'private';
    }

    private function userCheck(Update $update): bool
    {
        $objectType = $update->objectType();

        /** @var TelegramUser|null $telegramUser */
        $telegramUser = Auth::user();

        if (is_null($telegramUser)) {
            return true;
        }

        if ($telegramUser->is_bot_blocked && $objectType !== 'my_chat_member') {
            return true;
        }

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

            return true;
        }

        return false;
    }

    private function failure(): JsonResponse
    {
        return response()->json([
            'status' => false,
            'message' => 'Access denied.',
        ]);
    }
}
