<?php

namespace App\Support\Telegram\Services\Messages;

use App\Enums\System\LocalizationKey;

final class TelegramLoadingMessage extends TelegramMessage
{
    protected function parameters(): array
    {
        return [
            'text' => $this->localization(LocalizationKey::LoadingMessage),
        ];
    }
}
