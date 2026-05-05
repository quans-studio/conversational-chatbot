<?php

namespace App\Support\Telegram\Http\Middleware;

use App\Models\Telegram\TelegramUser;
use App\Support\Telegram\Queries\AbstractQuery;
use App\Support\Telegram\Queries\RegisterQuery;
use App\Support\Telegram\Services\Messages\TelegramAgeMessage;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Telegram\Bot\Laravel\Facades\Telegram;
use Telegram\Bot\Objects\Update;

final class TelegramUserRegisterMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var TelegramUser $telegramUser */
        $telegramUser = Auth::user();

        $update = Telegram::bot()
            ->getWebhookUpdate(false);

        $objectType = $update->objectType();

        if ($objectType === 'my_chat_member') {
            return $next($request);
        }

        if ($telegramUser->is_age_verified === false && !$this->isRegisterQuery($update)) {
            TelegramAgeMessage::make($telegramUser)->run();

            return response()->json([
                'status' => true,
                'message' => 'It is necessary to confirm the age.',
            ]);
        }

        return $next($request);
    }

    private function isRegisterQuery(Update $update): bool
    {
        $class = AbstractQuery::match($update->callbackQuery?->data ?? '');

        return $class === RegisterQuery::class;
    }
}
