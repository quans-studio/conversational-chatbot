<?php

namespace Database\Factories;

use App\Enums\System\LanguageType;
use App\Models\Script;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Script>
 */
final class ScriptFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tech_name' => fake()->unique()->name(),
            'name' => $this->translations(
                [LanguageType::English->value],
                [fake(LanguageType::English->locale())->name],
            ),
            'description' => $this->translations(
                [LanguageType::English->value],
                [fake(LanguageType::English->locale())->text],
            ),
            'start_message' => $this->translations(
                [LanguageType::English->value],
                [fake(LanguageType::English->locale())->text],
            ),
            'tech_description' => fake()->text(),
            'tech_limitations' => fake()->text(),
        ];
    }
}
