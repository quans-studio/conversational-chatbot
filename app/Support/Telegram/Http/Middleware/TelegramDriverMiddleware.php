<?php

namespace App\Support\Telegram\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

final class TelegramDriverMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        Auth::setDefaultDriver('telegram');

        return $next($request);
    }
}
