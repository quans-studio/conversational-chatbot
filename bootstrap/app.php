<?php

use App\Http\Middleware\DetectLocale;
use App\Http\Middleware\ForceAcceptApplicationJson;
use App\Http\Middleware\HandleEmailAttribute;
use App\Http\Middleware\SanctumGuardMiddleware;
use App\Support\Helpers\Boilerplate;
use App\Support\Telegram\Http\Middleware\LogMiddleware;
use App\Support\Telegram\Http\Middleware\TelegramBlockedUserMiddleware;
use App\Support\Telegram\Http\Middleware\TelegramBotBlockedByUserMiddleware;
use App\Support\Telegram\Http\Middleware\TelegramDriverMiddleware;
use App\Support\Telegram\Http\Middleware\TelegramMyChatMemberMiddleware;
use App\Support\Telegram\Http\Middleware\TelegramSecretMiddleware;
use App\Support\Telegram\Http\Middleware\TelegramTokenMiddleware;
use App\Support\Telegram\Http\Middleware\TelegramUserMiddleware;
use App\Support\Telegram\Http\Middleware\TelegramUserRegisterMiddleware;
use App\Support\Telegram\Http\Middleware\TelegramWebhookUpdateMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Sentry\Laravel\Integration;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        then: function () {
            Route::middleware('webhooks')
                ->group(base_path('routes/webhooks.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->appendToGroup('api', [
            HandleEmailAttribute::class,
            ForceAcceptApplicationJson::class,
            SanctumGuardMiddleware::class,
            DetectLocale::class,
        ]);

        $middleware->appendToGroup('webhooks', [
            ForceAcceptApplicationJson::class,
        ]);

        $middleware->appendToGroup('telegram', [
            LogMiddleware::class,
            TelegramDriverMiddleware::class,
            TelegramSecretMiddleware::class,
            TelegramTokenMiddleware::class,
            TelegramWebhookUpdateMiddleware::class,
            TelegramUserMiddleware::class,
            DetectLocale::class,
            TelegramMyChatMemberMiddleware::class,
            TelegramBotBlockedByUserMiddleware::class,
            TelegramBlockedUserMiddleware::class,
            TelegramUserRegisterMiddleware::class,
        ]);

        $middleware->redirectGuestsTo('');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        Integration::handles($exceptions);

        new Boilerplate()
            ->configureRenderJson($exceptions)
            ->configureRenderView($exceptions)
            ->configureNotFoundException($exceptions);
    })
    ->create();
