<?php

namespace App\Support\Models\HasLocale;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

trait HasLocale
{
    /**
     * @param Builder<Model> $query
     */
    public function scopeWhereAllLocale(Builder $query): void
    {
        $locale = App::getLocale();

        $query->where(function (Builder $query) use ($locale) {
            foreach ($this->translatable as $column) {
                $query->orWhereNotNull("{$column}->{$locale}");
            }
        });
    }
}
