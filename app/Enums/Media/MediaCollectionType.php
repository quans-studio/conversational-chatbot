<?php

namespace App\Enums\Media;

enum MediaCollectionType: string
{
    case CharacterMainImage = 'character_main_image';

    case CharacterGifImage = 'character_gif_image';

    public function maxSize(): int
    {
        return 10240;
    }

    public function maxWidth(): int
    {
        return 1028;
    }

    public function maxHeight(): int
    {
        return 1028;
    }

    public function disk(): string
    {
        return match ($this) {
            self::CharacterMainImage,
            self::CharacterGifImage => 'media',
        };
    }

    public function mimeTypes(): array
    {
        return match ($this) {
            self::CharacterMainImage => [
                'image/jpeg',
                'image/png',
                'image/webp',
            ],
            self::CharacterGifImage => [
                'image/gif',
            ],
        };
    }

    public function mimes(): array
    {
        return match ($this) {
            self::CharacterMainImage => [
                'jpeg',
                'png',
                'webp',
            ],
            self::CharacterGifImage => [
                'gif',
            ],
        };
    }
}
