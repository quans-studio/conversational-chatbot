<?php

namespace App\Http\Resources\Api\v1\Tags;

use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property-read Tag $resource
 */
final class TagIndexResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            /**
             * Tag ID.
             *
             * @example 1
             */
            'id' => $this->resource->id,

            /**
             * Tag name.
             *
             * @var string $value
             *
             * @example Caring
             */
            'name' => $this->resource->name,
        ];
    }
}
