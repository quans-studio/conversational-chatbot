<?php

namespace App\Support\Telegram\Providers;

use App\Models\Telegram\TelegramUser;
use App\Support\Telegram\HttpClients\GuzzleHttpClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Telegram\Bot\Laravel\Facades\Telegram;

final class TelegramServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Telegram::setHttpClientHandler(app(GuzzleHttpClient::class));

        Auth::viaRequest('telegram', static function (Request $request): ?TelegramUser {
            return app(TelegramAuthenticator::class)
                ->handle($request);
        });
    }
}
