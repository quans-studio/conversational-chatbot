<?php

namespace App\Http\Middleware;

use App\Models\Telegram\TelegramUser;
use App\Services\LanguageManager;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

final class DetectLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var TelegramUser|null $telegramUser */
        $telegramUser = Auth::user();

        if (is_null($telegramUser)) {
            App::setLocale(LanguageManager::instance()->getLanguage()->value);
        }

        if ($telegramUser instanceof TelegramUser) {
            App::setLocale($telegramUser->language->value);
        }

        return $next($request);
    }
}
