<?php

namespace App\Models;

use App\Enums\System\LanguageType;
use App\Observers\LanguageObserver;
use Eloquent;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property-read int $id
 *
 * @property LanguageType $code
 * @property string $name
 * @property string $emoji
 * @property bool $is_default
 * @property bool $is_visible
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @method static Builder<static>|self query()
 *
 * @mixin Eloquent
 */
#[ObservedBy(LanguageObserver::class)]
final class Language extends Model
{
    protected $table = 'languages';

    protected $guarded = ['id'];

    public function casts(): array
    {
        return [
            'code' => LanguageType::class,
            'is_default' => 'bool',
            'is_visible' => 'bool',
        ];
    }
}
