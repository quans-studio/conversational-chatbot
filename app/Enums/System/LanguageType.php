<?php

namespace App\Enums\System;

enum LanguageType: string
{
    case English = 'en';

    public function getLabel(): ?string
    {
        return __("enums/system/language.{$this->value}");
    }

    public function locale(): string
    {
        return match ($this) {
            self::English => 'en_US',
        };
    }

    public function translations(): string
    {
        return match ($this) {
            self::English => 'English',
        };
    }
}
