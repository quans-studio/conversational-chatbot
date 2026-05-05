<?php

namespace App\Support\Telegram\Commands;

use App\Support\Telegram\Services\Messages\TelegramSupportMessage;

final class SupportCommand extends AbstractCommand
{
    protected string $name = 'support';

    protected string $description = 'Contact Us';

    public function handle(): void
    {
        TelegramSupportMessage::make($this->getUser())
            ->addHideButton("hide {$this->getMessageId()}")
            ->command("/{$this->name}", $this->getMessageId())
            ->run();
    }
}
