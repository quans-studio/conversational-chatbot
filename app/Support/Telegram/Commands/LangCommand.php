<?php

namespace App\Support\Telegram\Commands;

use App\Support\Telegram\Services\Messages\TelegramLangMessage;

final class LangCommand extends AbstractCommand
{
    protected string $name = 'lang';

    protected string $description = 'Language';

    public function handle(): void
    {
        TelegramLangMessage::make($this->getUser())
            ->addHideButton("hide {$this->getMessageId()}")
            ->command("/{$this->name}", $this->getMessageId())
            ->run();
    }
}
