<?php

namespace App\Repositories\Api\v1;

use App\Models\Character;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Collection;

final class CharacterRepository
{
    public function forIndex(): Collection
    {
        return Character::query()
            ->with([
                'tags' => function (Relation $query): void {
                    $query->whereAllLocale();
                },
            ])
            ->withWhereHas('mainImage')
            ->withWhereHas('gifImage')
            ->whereHas('scripts', function ($query): void {
                $query->whereAllLocale();
            })
            ->whereAllLocale()
            ->where('is_visible', true)
            ->orderBy('sort')
            ->get([
                'id',
                'category_id',
                'name',
                'age',
            ]);
    }

    public function forShow(int $id): Character
    {
        return Character::query()
            ->whereAllLocale()
            ->with([
                'scripts' => function ($query) {
                    $query
                        ->whereAllLocale()
                        ->orderByPivot('is_recommended', 'desc');
                },
            ])
            ->findOrFail($id, ['id']);
    }
}
