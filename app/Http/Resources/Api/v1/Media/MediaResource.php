<?php

namespace App\Http\Resources\Api\v1\Media;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * @property-read Media $resource
 */
final class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            /**
             * Media ID.
             *
             * @example 2ee119a2-d114-429d-b7d0-c1e03f396acb
             */
            'uuid' => $this->resource->uuid,

            /**
             * MINE Type
             *
             * @example image/webp
             */
            'mime_type' => $this->resource->mime_type,

            /**
             * Original file URL.
             *
             * @example https://example.com/xxx.webp
             */
            'original_url' => $this->resource->getUrl(),
        ];
    }
}
