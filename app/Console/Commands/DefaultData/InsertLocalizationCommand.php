<?php

namespace App\Console\Commands\DefaultData;

use App\Enums\System\LanguageType;
use App\Enums\System\LocalizationKey;
use App\Models\Localization;
use Illuminate\Console\Command;

final class InsertLocalizationCommand extends Command
{
    protected $signature = 'insert:localizations';

    protected $description = 'Create default localizations';

    public function handle(): void
    {
        foreach (LocalizationKey::cases() as $key) {
            Localization::query()
                ->firstOrCreate([
                    'key' => $key,
                ], [
                    'value' => [
                        LanguageType::English->value => $key->getLabel(),
                    ],
                ]);
        }
    }
}
