<?php

namespace App\Support\Translatable;

use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * @property-read array $all_names
 */
trait Translatable
{
    public function allNames(): Attribute
    {
        return Attribute::get(function () {
            return $this->getTranslations('name');
        });
    }
}
