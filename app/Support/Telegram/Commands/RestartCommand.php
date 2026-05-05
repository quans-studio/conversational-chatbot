<?php

namespace App\Support\Telegram\Commands;

use App\Support\Telegram\Services\Messages\TelegramRestartMessage;

final class RestartCommand extends AbstractCommand
{
    protected string $name = 'restart';

    protected string $description = 'Start same story from beginning';

    public function handle(): void
    {
        TelegramRestartMessage::make($this->getUser())
            ->addHideButton("hide {$this->getMessageId()}")
            ->command("/{$this->name}", $this->getMessageId())
            ->run();
    }
}
