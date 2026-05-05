<?php

namespace Database\Factories;

use App\Enums\System\LanguageType;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
final class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tech_name' => fake()->unique()->name(),
            'name' => $this->translations(
                [LanguageType::English->value],
                [fake(LanguageType::English->locale())->name],
            ),
        ];
    }
}
