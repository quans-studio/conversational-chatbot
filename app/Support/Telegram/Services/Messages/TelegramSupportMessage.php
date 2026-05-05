<?php

namespace App\Support\Telegram\Services\Messages;

use App\Enums\System\LocalizationKey;

final class TelegramSupportMessage extends TelegramMessage
{
    protected function parameters(): array
    {
        $supportUsername = config('telegram.support_channel');
        $text = $this->localization(LocalizationKey::SupportMessage, [
            'supportUsername' => $supportUsername,
        ]);

        return [
            'text' => $text,
            'reply_markup' => $this->keyboard()
                ->row(array_merge(
                    $this->backKeyboard(),
                    $this->hideKeyboard(),
                )),
        ];
    }
}
