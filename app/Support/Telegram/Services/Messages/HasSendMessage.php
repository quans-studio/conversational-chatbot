<?php

namespace App\Support\Telegram\Services\Messages;

use App\Events\Telegram\TDeleteMessage;
use App\Events\Telegram\TSaveCommand;
use App\Jobs\Telegram\TelegramCommandJob;
use App\Jobs\Telegram\TelegramMessageJob;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Str;
use Telegram\Bot\Objects\Message;

trait HasSendMessage
{
    public function run(): ?Message
    {
        return $this->isQueue
            ? $this->dispatchSendMessage()
            : $this->sendMessage();
    }

    public function sendMessage(): Message
    {
        if ($this->command) {
            Event::dispatch(new TDeleteMessage($this->user));
        }

        if (array_key_exists('photo', $this->parameters())) {
            $message = $this->api->sendPhoto(
                array_merge($this->defaultParameters(), $this->parameters()),
            );
        } else {
            $message = $this->api->sendMessage(
                array_merge($this->defaultParameters(), $this->parameters()),
            );
        }

        if ($this->command) {
            Event::dispatch(new TSaveCommand(
                $this->user,
                $this->command,
                $this->commandMessageId,
                $message->messageId,
            ));
        }

        return $message;
    }

    public function dispatchSendMessage(): null
    {
        $this->command
            ? $this->dispatchCommand()
            : $this->dispatchMessage();

        return null;
    }

    protected function dispatchCommand(): void
    {
        TelegramCommandJob::dispatch(
            $this->user,
            Str::uuid(),
            array_merge($this->defaultParameters(), $this->parameters()),
            $this->command,
            $this->commandMessageId,
        );
    }

    protected function dispatchMessage(): void
    {
        TelegramMessageJob::dispatch(
            $this->user,
            Str::uuid(),
            array_merge($this->defaultParameters(), $this->parameters()),
        );
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultParameters(): array
    {
        return [
            'chat_id' => $this->user->telegram_id,
            'parse_mode' => $this->parseMode,
        ];
    }
}
