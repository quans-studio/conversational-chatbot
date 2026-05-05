<?php

namespace App\Support\Models\HasSort;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $sort
 */
trait HasSort
{
    protected static function bootHasSort(): void
    {
        static::creating(static function (Model|self $model) {
            if (!$model->sort) {
                $model->generateNewOrder();
            }
        });
    }

    protected function generateNewOrder(): void
    {
        $this->sort = $this::class::query()->max('sort') + 1;
    }
}
