<?php

namespace App\Jobs\Telegram;

use Telegram\Bot\Exceptions\TelegramSDKException;
use Telegram\Bot\Laravel\Facades\Telegram;

class TelegramMessageJob extends TelegramJob
{
    /**
     * @throws TelegramSDKException
     */
    public function handle(): void
    {
        $this->clientHandler();

        if (array_key_exists('photo', $this->parameters)) {
            Telegram::bot()
                ->sendPhoto($this->parameters);
        } else {
            Telegram::bot()
                ->sendMessage($this->parameters);
        }
    }
}
