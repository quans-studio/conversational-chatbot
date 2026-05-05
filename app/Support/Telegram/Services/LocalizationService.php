<?php

namespace App\Support\Telegram\Services;

use App\Enums\System\LocalizationKey;
use App\Models\Localization;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;

class LocalizationService
{
    /**
     * @param array<string, int|string> $replace
     */
    public function handle(LocalizationKey $key, array $replace = []): string
    {
        $translation = Localization::query()
            ->whereLocale('value', App::getLocale())
            ->firstWhere('key', $key);

        if ($translation instanceof Localization) {
            $html = strip_tags($translation->value, '<strong><em><u><s><blockquote><ul><li><ol><b><i><ins><a>');

            return $this->makeReplacements($html, $replace);
        }

        return __("enums/system/localization.{$key->value}", $replace);
    }

    /**
     * @param array<string, int|string> $replace
     */
    private function makeReplacements(string $line, array $replace): string
    {
        if (empty($replace)) {
            return $line;
        }

        $shouldReplace = [];

        foreach ($replace as $key => $value) {
            $shouldReplace[':' . Str::ucfirst($key)] = Str::ucfirst($value ?? '');
            $shouldReplace[':' . Str::upper($key)] = Str::upper($value ?? '');
            $shouldReplace[':' . $key] = $value;
        }

        return strtr($line, $shouldReplace);
    }
}
