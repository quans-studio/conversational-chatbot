<?php

namespace App\Jobs\Telegram;

use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Support\Arr;
use Telegram\Bot\Exceptions\TelegramSDKException;
use Telegram\Bot\Laravel\Facades\Telegram;

class TelegramDeleteMessageJob extends TelegramJob implements ShouldBeUnique
{
    /** @noinspection PhpUnused */
    public int $uniqueFor = 3600;

    /** @noinspection PhpUnused */
    public function uniqueId(): string
    {
        /** @var string|null $chatId */
        $chatId = Arr::get($this->parameters, 'chat_id');

        /** @var array $messageIds */
        $messageIds = Arr::get($this->parameters, 'message_ids', []);

        return 'telegram_job_delete:' . $chatId . ':'
            . implode(',', $messageIds);
    }

    /**
     * @throws TelegramSDKException
     */
    public function handle(): void
    {
        $this->clientHandler();

        Telegram::bot()
            ->deleteMessages($this->parameters);
    }
}
