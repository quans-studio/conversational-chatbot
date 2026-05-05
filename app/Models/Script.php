<?php

namespace App\Models;

use App\Models\Pivots\CharacterScript;
use App\Services\LanguageManager;
use App\Support\Models\HasLocale\HasLocale;
use Database\Factories\ScriptFactory;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;
use Spatie\Translatable\HasTranslations;

/**
 * @property-read int $id
 *
 * @property string $tech_name
 * @property string $name
 * @property string $description
 * @property string $start_message
 * @property string $tech_description
 * @property string $tech_limitations
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property-read Collection<int, Character> $characters
 *
 * @method static ScriptFactory factory($count = null, $state = [])
 * @method static Builder<static>|self query()
 *
 * @mixin Eloquent
 */
final class Script extends Model
{
    use HasFactory;
    use HasLocale;
    use HasTranslations;

    protected $table = 'scripts';

    protected $guarded = ['id'];

    /** @noinspection PhpUnused */
    protected bool $useFallbackLocale = false;

    protected array $translatable = ['name', 'description', 'start_message'];

    public function casts(): array
    {
        return [
            'name' => 'json',
            'description' => 'json',
            'start_message' => 'json',
        ];
    }

    public function getFallbackLocale(): string
    {
        return LanguageManager::instance()->getLanguage()->value;
    }

    public function characters(): BelongsToMany
    {
        return $this->belongsToMany(Character::class)
            ->using(CharacterScript::class)
            ->withPivot([
                'is_recommended',
            ]);
    }
}
