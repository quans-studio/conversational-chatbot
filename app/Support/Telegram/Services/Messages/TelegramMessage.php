<?php

namespace App\Support\Telegram\Services\Messages;

use App\Enums\System\LocalizationKey;
use App\Models\Telegram\TelegramUser;
use App\Support\Telegram\Services\LocalizationService;
use Illuminate\Support\Facades\Config;
use Telegram\Bot\Api;
use Telegram\Bot\Keyboard\Keyboard;
use Telegram\Bot\Laravel\Facades\Telegram;

abstract class TelegramMessage
{
    use HasEditMessage;
    use HasSendMessage;

    protected Api $api;

    protected ?string $backQuery = null;

    protected ?string $hideQuery = null;

    protected bool $isQueue;

    protected ?string $command = null;

    protected ?string $commandMessageId = null;

    /**
     * @return array<string, mixed>
     */
    abstract protected function parameters(): array;

    public function __construct(
        public TelegramUser $user,
        public string       $parseMode = 'html',
    ) {
        $this->api = Telegram::bot();

        $this->isQueue = Config::boolean('telegram.queue');
    }

    public static function make(TelegramUser $user, string $parseMode = 'html'): static
    {
        return new static($user, $parseMode);
    }

    public function addBackButton(string $query): self
    {
        $this->backQuery = $query;

        return $this;
    }

    public function addHideButton(string $query = 'hide'): self
    {
        $this->hideQuery = $query;

        return $this;
    }

    public function command(string $command, string $commandMessageId): static
    {
        $this->command = $command;

        $this->commandMessageId = $commandMessageId;

        return $this;
    }

    protected function keyboard(): Keyboard
    {
        return Keyboard::make()->inline();
    }

    protected function webAppKeyboard(): array
    {
        return [
            Keyboard::inlineButton([
                'text' => $this->localization(LocalizationKey::StartButton),
                'type' => 'web_app',
                'web_app' => [
                    'url' => config('telegram.bots.bot.twa_url'),
                ],
            ]),
        ];
    }

    protected function backKeyboard(): array
    {
        if (is_null($this->backQuery)) {
            return [];
        }

        return [
            Keyboard::inlineButton([
                'text' => $this->localization(LocalizationKey::BackButton),
                'callback_data' => $this->getHideQuery($this->backQuery),
            ]),
        ];
    }

    protected function hideKeyboard(): array
    {
        if (is_null($this->hideQuery)) {
            return [];
        }

        return [
            Keyboard::inlineButton([
                'text' => $this->localization(LocalizationKey::HintButton),
                'callback_data' => $this->hideQuery,
            ]),
        ];
    }

    protected function getHideQuery(string $query): string
    {
        if (is_null($this->hideQuery)) {
            return $query;
        }

        return "{$query}:{$this->hideQuery}";
    }

    /**
     * @param array<string, int|string> $replace
     */
    protected function localization(LocalizationKey $key, array $replace = []): string
    {
        return new LocalizationService()->handle($key, $replace);
    }
}
