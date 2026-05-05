<?php

namespace Database\Factories;

use App\Enums\Media\MediaCollectionType;
use App\Enums\System\LanguageType;
use App\Models\Category;
use App\Models\Character;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\File;

/**
 * @extends Factory<Character>
 */
final class CharacterFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'tech_name' => fake()->name,
            'name' => $this->translations(
                [LanguageType::English->value],
                [fake(LanguageType::English->locale())->name],
            ),
            'age' => fake()->numberBetween(18, 55),
            'tech_personality' => fake()->word,
            'tech_biography' => fake()->word,
            'tech_visual_description' => fake()->word,
            'is_visible' => fake()->boolean(),
        ];
    }

    public function configure(): self
    {
        return $this->afterCreating(static function (Character $character) {
            $image = collect(File::files(resource_path('default-data/characters/images')))->random();

            $character
                ->addMedia($image)
                ->preservingOriginal()
                ->toMediaCollection(MediaCollectionType::CharacterMainImage->value);

            $gif = collect(File::files(resource_path('default-data/characters/gifs')))->random();

            $character
                ->addMedia($gif)
                ->preservingOriginal()
                ->toMediaCollection(MediaCollectionType::CharacterGifImage->value);
        });
    }
}
