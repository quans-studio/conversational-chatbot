<?php

namespace App\Http\Resources\Api\v1\Characters;

use App\Http\Resources\Api\v1\Media\MediaResource;
use App\Http\Resources\Api\v1\Tags\TagIndexResource;
use App\Models\Character;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property-read Character $resource
 */
final class CharacterIndexResource extends JsonResource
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

            /**
             * Category ID.
             *
             * @example 2
             */
            'category_id' => $this->resource->category_id,

            /**
             * Character name.
             *
             * @var string $value
             *
             * @example Charlotte
             */
            'name' => $this->resource->name,

            /**
             * Age.
             *
             * @var int $value
             *
             * @example 24
             */
            'age' => $this->resource->age,

            /** Tags. */
            'tags' => TagIndexResource::collection($this->resource->tags),

            /** Main image. */
            'main_image' => MediaResource::make($this->resource->mainImage),

            /** GIF image. */
            'gif_image' => MediaResource::make($this->resource->gifImage),
        ];
    }
}
