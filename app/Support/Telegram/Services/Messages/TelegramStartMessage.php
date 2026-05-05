<?php

namespace App\Support\Telegram\Services\Messages;

use App\Enums\System\LocalizationKey;

final class TelegramStartMessage extends TelegramMessage
{
    protected function parameters(): array
    {
        return [
            'text' => $this->localization(LocalizationKey::StartMessage),
            'reply_markup' => $this->keyboard()
                ->row(array_merge(
                    $this->webAppKeyboard(),
                    [],
                ))
                ->row(array_merge(
                    $this->backKeyboard(),
                    $this->hideKeyboard(),
                )),
        ];
    }
}
