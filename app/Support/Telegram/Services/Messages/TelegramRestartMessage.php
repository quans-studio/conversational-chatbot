<?php

namespace App\Support\Telegram\Services\Messages;

use App\Enums\System\LocalizationKey;
use Telegram\Bot\Keyboard\Keyboard;

final class TelegramRestartMessage extends TelegramMessage
{
    protected function parameters(): array
    {
        return [
            'text' => $this->localization(LocalizationKey::RestartMessage),
            'reply_markup' => $this->keyboard()
                ->row([
                    Keyboard::inlineButton([
                        'text' => $this->localization(LocalizationKey::RestartButton),
                        'callback_data' => 'restart',
                    ]),
                ])
                ->row(array_merge(
                    $this->backKeyboard(),
                    $this->hideKeyboard(),
                )),
        ];
    }
}
