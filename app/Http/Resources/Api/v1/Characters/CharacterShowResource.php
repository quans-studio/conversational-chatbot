<?php

namespace App\Http\Resources\Api\v1\Characters;

use App\Http\Resources\Api\v1\Scripts\ScriptIndexResource;
use App\Models\Character;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property-read Character $resource
 */
final class CharacterShowResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            /**
             * Character ID.
             *
             * @example 1
             */
            'id' => $this->resource->id,

            /** Scenarios / scripts. */
            'scripts' => ScriptIndexResource::collection($this->resource->scripts),
        ];
    }
}
