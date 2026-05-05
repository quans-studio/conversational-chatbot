<?php

namespace App\Listeners\Telegram;

use App\Events\Telegram\TDeleteMessage;
use App\Jobs\Telegram\TelegramDeleteMessageJob;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;
use Telegram\Bot\Laravel\Facades\Telegram;

final class TDeleteMessageListener
{
    public function handle(TDeleteMessage $event): void
    {
        $lastCommandMessage = $event->user->messages()
            ->where('is_command', true)
            ->latest('id')
            ->first();

        if (is_null($lastCommandMessage)) {
            return;
        }

        $queue = Config::boolean('telegram.queue');

        $parameters = [
            'chat_id' => $event->user->telegram_id,
            'message_ids' => [
                $lastCommandMessage->telegram_message_id,
                $lastCommandMessage->metadata,
            ],
        ];

        if ($queue) {
            TelegramDeleteMessageJob::dispatch(
                $event->user,
                Str::uuid(),
                $parameters,
            );

            return;
        }

        Telegram::bot()
            ->deleteMessages($parameters);
    }
}
