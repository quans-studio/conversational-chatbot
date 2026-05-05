<?php

namespace App\Support\Telegram\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Support\Telegram\Services\TelegramHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class TelegramController extends Controller
{
    public function __invoke(Request $request, string $token): JsonResponse
    {
        new TelegramHandler()->handle();

        return $this->successful();
    }

    private function successful(): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => 'Success',
        ]);
    }
}
