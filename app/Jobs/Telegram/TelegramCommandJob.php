<?php

namespace App\Jobs\Telegram;

use App\Events\Telegram\TDeleteMessage;
use App\Events\Telegram\TSaveCommand;
use Illuminate\Support\Facades\Event;
use Telegram\Bot\Exceptions\TelegramSDKException;
use Telegram\Bot\Laravel\Facades\Telegram;

class TelegramCommandJob extends TelegramJob
{
    /**
     * @throws TelegramSDKException
     */
    public function handle(): void
    {
        $this->clientHandler();

        Event::dispatch(new TDeleteMessage($this->user));

        if (array_key_exists('photo', $this->parameters)) {
            $message = Telegram::bot()
                ->sendPhoto($this->parameters);
        } else {
            $message = Telegram::bot()
                ->sendMessage($this->parameters);
        }

        Event::dispatch(new TSaveCommand(
            $this->user,
            $this->commandName,
            $this->messageId,
            $message->messageId,
        ));
    }
}
