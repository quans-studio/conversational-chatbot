<?php

namespace App\Models;

use App\Enums\System\LanguageType;
use App\Enums\System\LocalizationKey;
use App\Services\LanguageManager;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

/**
 * @property-read int $id
 *
 * @property LocalizationKey $key
 * @property string $value
 *
 * @property-read string[] $merge_tags
 * @property-read LanguageType[] $filled_locales
 *
 * @method static Builder<static>|self query()
 *
 * @mixin Eloquent
 */
final class Localization extends Model
{
    use HasTranslations;

    protected $table = 'localizations';

    protected $guarded = ['id'];

    public $timestamps = false;

    /** @noinspection PhpUnused */
    protected bool $useFallbackLocale = false;

    protected array $translatable = ['value'];

    public function casts(): array
    {
        return [
            'key' => LocalizationKey::class,
        ];
    }

    public function getFallbackLocale(): string
    {
        return LanguageManager::instance()->getLanguage()->value;
    }

    /**
     * @noinspection PhpUnused
     */
    protected function mergeTags(): Attribute
    {
        return Attribute::get(function (): array {
            return $this->key->mergeTags();
        });
    }

    /**
     * @noinspection PhpUnused
     */
    protected function filledLocales(): Attribute
    {
        return Attribute::get(function (): array {
            $translations = $this->getTranslations('value');

            $keys = array_keys(array_filter($translations));

            return array_map(static function (string $key): ?LanguageType {
                return LanguageType::tryFrom($key);
            }, $keys);
        });
    }
}
