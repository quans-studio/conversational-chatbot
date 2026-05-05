<?php

namespace App\Events\Telegram;

use App\Models\Telegram\TelegramUser;

final readonly class TSaveCommand
{
    public function __construct(
        public TelegramUser $user,
        public string       $command,
        public string       $messageId,
        public ?string      $metadata = null,
    ) {
    }
}
