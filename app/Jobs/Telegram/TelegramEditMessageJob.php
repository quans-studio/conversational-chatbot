<?php

namespace App\Jobs\Telegram;

use Telegram\Bot\Exceptions\TelegramSDKException;
use Telegram\Bot\Laravel\Facades\Telegram;

class TelegramEditMessageJob extends TelegramJob
{
    /**
     * @throws TelegramSDKException
     */
    public function handle(): void
    {
        $this->clientHandler();

        Telegram::bot()
            ->editMessageText($this->parameters);
    }
}
