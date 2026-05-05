<?php

namespace App\Support\Telegram\Queries;

use App\Enums\System\LanguageType;
use App\Models\Telegram\TelegramUser;
use App\Support\Telegram\Services\Messages\TelegramLangMessage;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;

final class LangQuery extends AbstractQuery
{
    protected static string $regex = '/lang:([a-z]{2})/';

    public function handle(): void
    {
        $data = $this->event->update->callbackQuery->data ?? '';
        $langCode = Str::match(self::$regex, $data);
        $language = LanguageType::tryFrom($langCode);

        if (is_null($language)) {
            return;
        }

        $user = $this->getUser();

        $this->setLanguage($user, $language);
        $this->editMessage($user);
    }

    private function setLanguage(TelegramUser $user, LanguageType $language): void
    {
        $user->update([
            'language' => $language,
        ]);

        App::setLocale($language->value);
    }

    private function editMessage(TelegramUser $user): void
    {
        $message = TelegramLangMessage::make($user);

        $hideId = $this->findHideQueryId();

        if ($hideId) {
            $message
                ->addHideButton("hide {$hideId}");
        }

        $message
            ->editMessageId($this->getMessageId())
            ->editMessage();
    }
}
