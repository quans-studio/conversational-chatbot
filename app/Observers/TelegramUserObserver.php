<?php

namespace App\Observers;

use App\Models\Telegram\TelegramUser;

final class TelegramUserObserver
{
    public function created(TelegramUser $user): void
    {
    }
}
