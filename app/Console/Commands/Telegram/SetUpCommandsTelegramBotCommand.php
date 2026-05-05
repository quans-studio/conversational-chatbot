<?php

namespace App\Console\Commands\Telegram;

use App\Support\Telegram\HttpClients\GuzzleHttpClient;
use Illuminate\Console\Command;
use JsonException;
use Telegram\Bot\Exceptions\TelegramSDKException;
use Telegram\Bot\Laravel\Facades\Telegram;

final class SetUpCommandsTelegramBotCommand extends Command
{
    protected $signature = 'tg:commands';

    protected $description = 'Set up commands telegram bot';

    /**
     * @throws TelegramSDKException|JsonException
     */
    public function handle(): int
    {
        $scope = json_encode(['type' => 'all_private_chats'], JSON_THROW_ON_ERROR);

        Telegram::setHttpClientHandler(app(GuzzleHttpClient::class));

        Telegram::bot()
            ->deleteMyCommands();

        Telegram::bot()
            ->setMyCommands([
                'commands' => [
                    [
                        'command' => 'new',
                        'description' => 'Start a new chat',
                    ],
                    [
                        'command' => 'restart',
                        'description' => 'Restart the current chat',
                    ],
                    [
                        'command' => 'support',
                        'description' => 'Support',
                    ],
                    [
                        'command' => 'info',
                        'description' => 'Current character info',
                    ],
                    [
                        'command' => 'help',
                        'description' => 'Help',
                    ],
                ],
                'scope' => $scope,
            ]);

        return self::SUCCESS;
    }
}
