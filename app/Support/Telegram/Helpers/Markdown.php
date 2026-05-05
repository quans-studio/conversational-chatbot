<?php

namespace App\Support\Telegram\Helpers;

use Illuminate\Support\Str;

final class Markdown
{
    private const array SYMBOLS = [
        '_', '*', '[', ']', '(', ')',
        '~', '`', '>', '#', '+', '-',
        '=', '|', '{', '}', '.', '!',
    ];

    public static function search(string $text): string
    {
        return Str::replace(self::SYMBOLS, self::replace(), $text);
    }

    private static function replace(): array
    {
        return array_map(static function (string $symbol) {
            return '\\' . $symbol;
        }, self::SYMBOLS);
    }
}
