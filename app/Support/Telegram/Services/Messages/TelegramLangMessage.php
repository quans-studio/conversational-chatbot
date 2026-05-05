<?php

namespace App\Support\Telegram\Services\Messages;

use App\Enums\System\LocalizationKey;
use App\Models\Language;
use Telegram\Bot\Keyboard\Keyboard;

final class TelegramLangMessage extends TelegramMessage
{
    protected function parameters(): array
    {
        $languages = Language::query()
            ->where('is_visible', true)
            ->orderBy('is_default')
            ->get();

        $keyboard = $this->keyboard();

        $languages->each(function (Language $language) use ($keyboard) {
            $icon = $this->user->language === $language->code
                ? '✅'
                : $language->emoji;

            $keyboard->row([
                Keyboard::inlineButton([
                    'text' => "{$icon} {$language->code->translations()}",
                    'callback_data' => 'lang:' . $language->code->value,
                ]),
            ]);
        });

        return [
            'text' => $this->localization(LocalizationKey::LanguageMessage, [
                'currentLang' => $this->user->language->translations(),
            ]),
            'reply_markup' => $keyboard
                ->row(array_merge(
                    $this->backKeyboard(),
                    $this->hideKeyboard(),
                )),
        ];
    }
}
