<?php

namespace App\Rules;

use App\Enums\Media\MediaCollectionType;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Arr;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final readonly class Mimetype implements ValidationRule
{
    public function __construct(private MediaCollectionType $type)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!$this->isValidFileInstance($value)) {
            $fail('The uploaded file is not a valid image.');

            return;
        }

        if ($value->getPath() === '' || $value->getRealPath() === '') {
            $fail('The uploaded file is not a valid image.');

            return;
        }

        $mimeType = mime_content_type($value->getRealPath());

        if (in_array($mimeType, $this->type->mimeTypes(), true)) {
            return;
        }

        $fail(__('validation.custom.mimetypes', [
            'values' => Arr::join($this->type->mimes(), ', ', ' or '),
        ]));
    }

    public function isValidFileInstance($value): bool
    {
        if ($value instanceof UploadedFile && !$value->isValid()) {
            return false;
        }

        return $value instanceof File;
    }
}
