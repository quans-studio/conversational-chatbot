<?php

namespace App\Models\Telegram;

use App\Enums\TelegramUserMessages\MessageRole;
use App\Models\Character;
use App\Models\Script;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property-read int $id
 *
 * @property int $telegram_user_id
 * @property int|null $character_id
 * @property int|null $script_id
 * @property string|null $telegram_message_id
 * @property string|null $session
 * @property MessageRole $role
 * @property string|null $content
 * @property string|null $metadata
 * @property bool $is_command
 * @property Carbon|null $created_at
 *
 * @property-read TelegramUser $telegramUser
 * @property-read Character $character
 * @property-read Script $script
 *
 * @method static Builder<static>|self query()
 *
 * @mixin Eloquent
 */
final class TelegramUserMessage extends Model
{
    public const ?string UPDATED_AT = null;

    protected $table = 'telegram_user_messages';

    protected $guarded = ['id'];

    public function casts(): array
    {
        return [
            'role' => MessageRole::class,
            'is_command' => 'bool',
        ];
    }

    /** @noinspection PhpUnused */
    public function telegramUser(): BelongsTo
    {
        return $this->belongsTo(TelegramUser::class);
    }

    public function character(): BelongsTo
    {
        return $this->belongsTo(Character::class);
    }

    public function script(): BelongsTo
    {
        return $this->belongsTo(Script::class);
    }
}
