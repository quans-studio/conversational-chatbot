<?php

namespace App\Models\Pivots;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property int $character_id
 * @property int $tag_id
 *
 * @method static Builder<static>|self query()
 *
 * @mixin Eloquent
 */
final class CharacterTag extends Pivot
{
    public $timestamps = false;

    protected $table = 'character_tag';

    protected $fillable = ['character_id', 'tag_id'];
}
