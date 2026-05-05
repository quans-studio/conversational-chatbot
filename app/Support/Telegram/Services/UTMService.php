<?php

namespace App\Support\Telegram\Services;

use App\Models\Pivots\CharacterScript;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

final class UTMService
{
    /**
     * @var array<string, mixed>
     */
    private array $entities = [];

    public function __construct(private readonly string $entity)
    {
        $this->entity();
    }

    public static function make(string $entity): self
    {
        return new self($entity);
    }

    public function entities(): array
    {
        if (Arr::hasAll($this->entities, ['character_id', 'script_id'])) {
            $exists = CharacterScript::query()
                ->where([
                    'character_id' => $this->entities['character_id'],
                    'script_id' => $this->entities['script_id'],
                ])
                ->exists();

            if (!$exists) {
                unset($this->entities['character_id'], $this->entities['script_id'], $this->entities['current_session']);
            }
        }

        return $this->entities;
    }

    private function entity(): void
    {
        $entities = explode('AND', $this->entity);

        $this->entities = Arr::mapWithKeys($entities, function (string $entity): array {
            return array_merge(
                [],
                $this->source($entity),
                $this->character($entity),
            );
        });
    }

    /**
     * @return array<string, string>
     */
    private function source(string $entity): array
    {
        $source = Str::match('/source-(.+)$/u', $entity);

        if (Str::length($source) <= 0) {
            return [];
        }

        return [
            'utm_source' => $source,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function character(string $entity): array
    {
        $character = Str::match('/character-(\d+-\d+)/u', $entity);

        if (Str::length($character) <= 0) {
            return [];
        }

        $data = explode('-', $character);

        return [
            'character_id' => Arr::first($data),
            'script_id' => Arr::last($data),
            'current_session' => Str::uuid(),
        ];
    }
}
