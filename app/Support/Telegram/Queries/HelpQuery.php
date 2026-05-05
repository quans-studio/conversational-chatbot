<?php

namespace App\Support\Telegram\Queries;

use App\Support\Telegram\Services\Messages\TelegramHelpMessage;

final class HelpQuery extends AbstractQuery
{
    protected static string $regex = '/^(help)(?::(hide(?:\s[\d,]+)?))?$/';

    public function handle(): void
    {
        TelegramHelpMessage::make($this->getUser())
            ->addBackButton('home')
            ->addHideButton($this->getHideQuery())
            ->editMessageId($this->getMessageId())
            ->runEditMessage();
    }
}
