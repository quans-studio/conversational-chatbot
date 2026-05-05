<?php

namespace App\Support\Telegram\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class TelegramTokenMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var string|null $token */
        $token = $request->route('token');

        if ($token !== config('telegram.bots.bot.token')) {
            return response()->json([
                'status' => false,
                'message' => 'Access denied. Invalid token.',
            ]);
        }

        return $next($request);
    }
}
