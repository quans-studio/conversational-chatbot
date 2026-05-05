<?php

namespace App\Console\Commands\Telegram;

use App\Support\Telegram\HttpClients\GuzzleHttpClient;
use Illuminate\Console\Command;
use Telegram\Bot\Exceptions\TelegramSDKException;
use Telegram\Bot\Laravel\Facades\Telegram;

final class SetUpWebhookTelegramBotCommand extends Command
{
    protected $signature = 'tg:webhook';

    protected $description = 'Set up webhook telegram bot';

    /**
     * @throws TelegramSDKException
     */
    public function handle(): int
    {
        Telegram::setHttpClientHandler(app(GuzzleHttpClient::class));

        Telegram::bot()
            ->setWebhook([
                'url' => config('telegram.bots.bot.webhook_url'),
                'allowed_updates' => [
                    'message',
                    'callback_query',
                    'pre_checkout_query',
                    'my_chat_member',
                ],
                'secret_token' => config('telegram.secret_token'),
            ]);

        return self::SUCCESS;
    }
}
