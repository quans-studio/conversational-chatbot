<?php

namespace App\Support\Telegram\Providers;

use App\Enums\System\LanguageType;
use App\Models\Language;
use App\Models\Telegram\TelegramUser;
use App\Services\LanguageManager;
use App\Support\Telegram\Services\UTMService;
use Illuminate\Http\Request;
use Telegram\Bot\Laravel\Facades\Telegram;
use Telegram\Bot\Objects\Update;
use Telegram\Bot\Objects\User;

class TelegramAuthenticator
{
    public function handle(Request $request): ?TelegramUser
    {
        $update = Telegram::bot()
            ->getWebhookUpdate();

        $user = $this->getWebhookUser($update);

        if (is_null($user)) {
            return null;
        }

        $telegramUser = TelegramUser::query()
            ->firstWhere('telegram_id', (string)$user->get('id'));

        if ($telegramUser instanceof TelegramUser) {
            return $telegramUser;
        }

        return $this->createTelegramUser($update, $user);
    }

    /**
     * Get user data from webhook update.
     */
    private function getWebhookUser(Update $update): ?User
    {
        return match (true) {
            $update->isType('message') => $update->getMessage()->get('from'),
            $update->isType('callback_query') => $update->callbackQuery->get('from'),
            $update->isType('my_chat_member') => $update->myChatMember->get('from'),

            default => null,
        };
    }

    private function createTelegramUser(Update $update, User $user): TelegramUser
    {
        $entities = $this->getEntities($update);
        $language = $this->getLanguage($user->get('language_code', ''));

        return TelegramUser::query()
            ->create([
                'telegram_id' => (string)$user->get('id'),
                'language' => $language,
                ...$entities,
            ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function getEntities(Update $update): array
    {
        $message = $update->getMessage();

        $source = [];
        if (method_exists($message, 'hasCommand') && $message->hasCommand()) {
            $source = UTMService::make($message->get('text', ''))
                ->entities();
        }

        return $source;
    }

    /**
     * Determine user's language.
     *
     * If a supported language exists in DB, return it. Otherwise return the default.
     */
    private function getLanguage(string $languageCode): LanguageType
    {
        $language = Language::query()
            ->firstWhere('code', $languageCode);

        if ($language instanceof Language) {
            return $language->code;
        }

        return LanguageManager::instance()->getLanguage();
    }
}
