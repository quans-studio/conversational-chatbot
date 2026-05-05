<?php

namespace App\Events\Telegram;

use App\Models\Telegram\TelegramUser;

final readonly class TDeleteMessage
{
    public function __construct(public TelegramUser $user)
    {
    }
}
