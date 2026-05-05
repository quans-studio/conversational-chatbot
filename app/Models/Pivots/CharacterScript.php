<?php

namespace App\Models\Pivots;

use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property int $character_id
 * @property int $script_id
 * @property bool $is_recommended
 *
 * @method static Builder<static>|self query()
 *
 * @mixin Eloquent
 */
final class CharacterScript extends Pivot
{
    public $timestamps = false;

    protected $table = 'character_script';

    protected $fillable = [
        'character_id',
        'script_id',
        'is_recommended',
    ];

    public function casts(): array
    {
        return [
            'is_recommended' => 'bool',
        ];
    }

    protected static function booted(): void
    {
        self::saving(static function (CharacterScript $characterScript) {
            if ($characterScript->is_recommended) {
                self::query()
                    ->where('character_id', $characterScript->character_id)
                    ->where('script_id', '!=', $characterScript->script_id)
                    ->update(['is_recommended' => false]);
            }
        });
    }
}
