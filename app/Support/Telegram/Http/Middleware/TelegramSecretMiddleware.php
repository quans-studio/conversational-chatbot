<?php

namespace App\Support\Telegram\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class TelegramSecretMiddleware
{
    private const string SECRET_HEADER = 'X-TELEGRAM-BOT-API-SECRET-TOKEN';

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header(self::SECRET_HEADER);

        if ($token !== config('telegram.secret_token')) {
            return response()->json([
                'status' => false,
                'message' => 'Access denied. Invalid token.',
            ]);
        }

        return $next($request);
    }
}
