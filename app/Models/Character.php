<?php

namespace App\Models;

use App\Enums\Media\MediaCollectionType;
use App\Models\Pivots\CharacterScript;
use App\Models\Pivots\CharacterTag;
use App\Services\LanguageManager;
use App\Support\Models\HasLocale\HasLocale;
use App\Support\Models\HasSort\HasSort;
use Database\Factories\CharacterFactory;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Carbon;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Translatable\HasTranslations;

/**
 * @property-read int $id
 *
 * @property int $category_id
 * @property string $tech_name
 * @property string $name
 * @property int $age
 * @property string $tech_personality
 * @property string $tech_biography
 * @property string $tech_visual_description
 * @property bool $is_visible
 * @property bool $is_generation_enabled
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property-read Category $category
 * @property-read Collection<int, Tag> $tags
 * @property-read Collection<int, Script> $scripts
 * @property-read MediaCollection<int, Media> $media
 * @property-read Media|null $mainImage
 * @property-read Media|null $gifImage
 *
 * @method static CharacterFactory factory($count = null, $state = [])
 * @method static Builder<static>|self query()
 *
 * @mixin Eloquent
 */
final class Character extends Model implements HasMedia
{
    use HasFactory;
    use HasLocale;
    use HasSort;
    use HasTranslations;
    use InteractsWithMedia;

    protected $table = 'characters';

    protected $guarded = ['id'];

    /** @noinspection PhpUnused */
    protected bool $useFallbackLocale = false;

    protected array $translatable = ['name'];

    public function casts(): array
    {
        return [
            'name' => 'json',
            'is_visible' => 'bool',
        ];
    }

    public function getFallbackLocale(): string
    {
        return LanguageManager::instance()->getLanguage()->value;
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(MediaCollectionType::CharacterMainImage->value)
            ->acceptsMimeTypes(MediaCollectionType::CharacterMainImage->mimeTypes())
            ->singleFile();

        $this->addMediaCollection(MediaCollectionType::CharacterGifImage->value)
            ->acceptsMimeTypes(MediaCollectionType::CharacterGifImage->mimeTypes())
            ->singleFile();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)->using(CharacterTag::class);
    }

    public function scripts(): BelongsToMany
    {
        return $this->belongsToMany(Script::class)
            ->using(CharacterScript::class)
            ->withPivot([
                'is_recommended',
            ]);
    }

    /** @noinspection PhpUnused */
    public function mainImage(): MorphOne
    {
        return $this
            ->media()
            ->where('collection_name', MediaCollectionType::CharacterMainImage->value)
            ->one();
    }

    /** @noinspection PhpUnused */
    public function gifImage(): MorphOne
    {
        return $this
            ->media()
            ->where('collection_name', MediaCollectionType::CharacterGifImage->value)
            ->one();
    }
}
