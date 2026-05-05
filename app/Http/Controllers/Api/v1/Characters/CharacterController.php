<?php

namespace App\Http\Controllers\Api\v1\Characters;

use App\Http\Controllers\Api\v1\Controller;
use App\Http\Resources\Api\v1\Characters\CharacterIndexResource;
use App\Http\Resources\Api\v1\Characters\CharacterShowResource;
use App\Repositories\Api\v1\CharacterRepository;
use Illuminate\Http\JsonResponse;

final class CharacterController extends Controller
{
    /**
     * List characters.
     */
    public function index(): JsonResponse
    {
        $items = new CharacterRepository()->forIndex();

        return $this->successful(
            message: 'characters.index',
            data: CharacterIndexResource::collection($items),
        );
    }

    /**
     * Show character.
     */
    public function show(int $id): JsonResponse
    {
        $item = new CharacterRepository()->forShow($id);

        return $this->successful(
            message: 'characters.show',
            data: CharacterShowResource::make($item),
        );
    }
}
