<?php

namespace App\Http\Resources\Api\v1\Scripts;

use App\Models\Script;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property-read Script $resource
 */
final class ScriptIndexResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            /**
             * Script ID.
             *
             * @example 1
             */
            'id' => $this->resource->id,

            /**
             * Script name.
             *
             * @var string $value
             *
             * @example Forbidden Dessert
             */
            'name' => $this->resource->name,

            /**
             * Description.
             *
             * @var string $value
             */
            'description' => $this->resource->description,

            /**
             * Recommended.
             *
             * @var bool $value
             */
            'is_recommended' => $this->resource->pivot->is_recommended,
        ];
    }
}
