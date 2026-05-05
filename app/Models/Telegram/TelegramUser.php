<?php

namespace App\Models\Telegram;

use Altrntv\SanctumRefreshTokens\HasSanctumTokens;
use App\Enums\System\LanguageType;
use App\Models\Character;
use App\Models\Script;
use App\Observers\TelegramUserObserver;
use Database\Factories\Telegram\TelegramUserFactory;
use Eloquent;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

/**
 * @property-read int $id
 *
 * @property string $telegram_id
 * @property int|null $character_id
 * @property int|null $script_id
 * @property string|null $current_session
 * @property LanguageType $language
 * @property string|null $utm_source
 * @property bool $is_age_verified
 * @property bool $is_blocked
 * @property bool $is_bot_blocked
 * @property bool $is_message_generate
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property-read Character|null $character
 * @property-read Script|null $script
 * @property-read Collection<int, TelegramUserMessage> $messages
 * @property-read TelegramUserMessage|null $latestMessage
 *
 * @method static TelegramUserFactory factory($count = null, $state = [])
 * @method static Builder<static>|self query()
 *
 * @mixin Eloquent
 */
#[ObservedBy(TelegramUserObserver::class)]
final class TelegramUser extends Authenticatable
{
    use HasFactory, HasSanctumTokens, Notifiable;

    protected $table = 'telegram_users';

    protected $guarded = ['id'];

    protected $attributes = [
        'is_age_verified' => false,
        'is_blocked' => false,
        'is_message_generate' => false,
    ];

    public function casts(): array
    {
        return [
            'language' => LanguageType::class,
            'is_age_verified' => 'bool',
            'is_blocked' => 'bool',
            'is_bot_blocked' => 'bool',
            'is_message_generate' => 'bool',
        ];
    }

    public function character(): BelongsTo
    {
        return $this->belongsTo(Character::class);
    }

    public function script(): BelongsTo
    {
        return $this->belongsTo(Script::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(TelegramUserMessage::class);
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(TelegramUserMessage::class)->latestOfMany();
    }
}
