<?php

namespace App\Jobs\Telegram;

use Illuminate\Support\Facades\Log;
use Telegram\Bot\Laravel\Facades\Telegram;
use Throwable;

class TelegramEditMessageReplyMarkupJob extends TelegramJob
{
    public function handle(): void
    {
        try {
            $this->clientHandler();

            Telegram::bot()
                ->editMessageReplyMarkup($this->parameters);
        } catch (Throwable $exception) {
            Log::channel('telegram_webhook')
                ->critical(
                    'Telegram webhook hide button message error: ' . PHP_EOL
                    . $exception->getMessage()
                );
        }
    }
}
