<?php

namespace App\Console\Commands\DefaultData;

use App\Enums\System\LanguageType;
use App\Models\Language;
use Illuminate\Console\Command;

final class InsertLanguageCommand extends Command
{
    protected $signature = 'insert:languages';

    protected $description = 'Create default languages';

    public function handle(): void
    {
        foreach ($this->getData() as $data) {
            Language::query()
                ->updateOrCreate([
                    'code' => $data['code'],
                ], [
                    'name' => $data['name'],
                    'emoji' => $data['emoji'],
                    'is_default' => $data['is_default'],
                    'is_visible' => $data['is_visible'],
                ]);
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function getData(): array
    {
        return [
            [
                'code' => LanguageType::English,
                'name' => LanguageType::English->getLabel(),
                'emoji' => '🇺🇸',
                'is_default' => true,
                'is_visible' => true,
            ],
        ];
    }
}
