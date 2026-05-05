<?php

namespace App\Support\Telegram\Services\Messages;

use App\Enums\System\LocalizationKey;

final class TelegramBlockMessage extends TelegramMessage
{
    protected function parameters(): array
    {
        $supportUsername = config('telegram.support_channel');
        $text = $this->localization(LocalizationKey::BlockedMessage, [
            'supportUsername' => $supportUsername,
        ]);

        return [
            'text' => $text,
        ];
    }
}
