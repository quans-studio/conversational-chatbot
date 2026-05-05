<?php

namespace App\Support\Telegram\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

final class LogMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (config('telegram.debug_mode')) {
            Log::channel('telegram_webhook')
                ->debug('Telegraph webhook received', $request->all());
        }

        return $next($request);
    }
}
