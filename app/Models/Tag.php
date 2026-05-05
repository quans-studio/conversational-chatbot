<?php

namespace App\Models;

use App\Services\LanguageManager;
use App\Support\Models\HasLocale\HasLocale;
use App\Support\Translatable\Translatable;
use Database\Factories\TagFactory;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Spatie\Translatable\HasTranslations;

/**
 * @property-read int $id
 *
 * @property string $tech_name
 * @property array $name
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @method static TagFactory factory($count = null, $state = [])
 * @method static Builder<static>|self query()
 *
 * @mixin Eloquent
 */
final class Tag extends Model
{
    use HasFactory;
    use HasLocale;
    use HasTranslations;
    use Translatable;

    protected $table = 'tags';

    protected $guarded = ['id'];

    /** @noinspection PhpUnused */
    protected bool $useFallbackLocale = false;

    protected array $translatable = ['name'];

    public function casts(): array
    {
        return [
            'name' => 'json',
        ];
    }

    public function getFallbackLocale(): string
    {
        return LanguageManager::instance()->getLanguage()->value;
    }
}
