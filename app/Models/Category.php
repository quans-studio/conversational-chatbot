<?php

namespace App\Models;

use App\Support\Models\HasLocale\HasLocale;
use App\Support\Translatable\Translatable;
use Database\Factories\CategoryFactory;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Spatie\Translatable\HasTranslations;

/**
 * @property-read int $id
 *
 * @property string $tech_name
 * @property array $name
 * @property bool $is_anime
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property-read Collection<int, Character> $characters
 *
 * @method static CategoryFactory factory($count = null, $state = [])
 * @method static Builder<static>|self query()
 *
 * @mixin Eloquent
 */
final class Category extends Model
{
    use HasFactory;
    use HasLocale;
    use HasTranslations;
    use Translatable;

    protected $table = 'categories';

    protected $guarded = ['id'];

    /** @noinspection PhpUnused */
    protected bool $useFallbackLocale = false;

    protected array $translatable = ['name'];

    public function casts(): array
    {
        return [
            'name' => 'json',
            'is_anime' => 'bool',
        ];
    }

    public function characters(): HasMany
    {
        return $this->hasMany(Character::class);
    }
}
