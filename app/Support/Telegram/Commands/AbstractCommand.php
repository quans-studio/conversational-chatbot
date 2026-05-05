<?php

namespace App\Support\Telegram\Commands;

use App\Models\Telegram\TelegramUser;
use Illuminate\Support\Facades\Auth;
use Telegram\Bot\Commands\Command;
use Telegram\Bot\Objects\Message;

abstract class AbstractCommand extends Command
{
    protected function getUser(): TelegramUser
    {
        /** @var TelegramUser $user */
        $user = Auth::user();

        return $user;
    }

    protected function getMessageId(): string
    {
        /** @var Message $message */
        $message = $this->update->getMessage();

        return (string)$message->messageId;
    }
}
