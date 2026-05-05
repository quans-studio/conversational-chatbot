<?php

namespace App\Support\Telegram\Commands;

use App\Support\Telegram\Services\Messages\TelegramHelpMessage;

final class HelpCommand extends AbstractCommand
{
    protected string $name = 'help';

    protected string $description = 'Help';

    public function handle(): void
    {
        TelegramHelpMessage::make($this->getUser())
            ->addHideButton("hide {$this->getMessageId()}")
            ->command("/{$this->name}", $this->getMessageId())
            ->run();
    }
}
