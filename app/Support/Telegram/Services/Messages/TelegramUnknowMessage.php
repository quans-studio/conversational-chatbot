<?php

namespace App\Support\Telegram\Services\Messages;

use App\Enums\System\LocalizationKey;

final class TelegramUnknowMessage extends TelegramMessage
{
    protected function parameters(): array
    {
        return [
            'text' => $this->localization(LocalizationKey::UnknowMessage),
            'reply_markup' => $this->keyboard()
                ->row(array_merge(
                    $this->hideKeyboard(),
                )),
        ];
    }
}
