<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\JsonResponse;

abstract class Controller extends BaseController
{
    public function successful(
        ?string                $message = null,
        Responsable|array|null $data = []
    ): JsonResponse {
        return response()->json([
            'message' => is_null($message)
                ? __('api.base.success')
                : __("api/v1/responses/{$message}"),
            'data' => $data,
        ]);
    }
}
