<?php

namespace App\Support\Telegram\Queries;

use App\Support\Telegram\Services\Messages\TelegramSupportMessage;

final class SupportQuery extends AbstractQuery
{
    protected static string $regex = '/^(support)(?::(hide(?:\s[\d,]+)?))?$/';

    public function handle(): void
    {
        TelegramSupportMessage::make($this->getUser())
            ->addBackButton('home')
            ->addHideButton($this->getHideQuery())
            ->editMessageId($this->getMessageId())
            ->runEditMessage();
    }
}
