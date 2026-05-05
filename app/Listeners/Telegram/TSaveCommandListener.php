<?php

namespace App\Listeners\Telegram;

use App\Enums\TelegramUserMessages\MessageRole;
use App\Events\Telegram\TSaveCommand;
use Throwable;

final class TSaveCommandListener
{
    public function handle(TSaveCommand $event): void
    {
        try {
            $event->user->messages()->create([
                'role' => MessageRole::User,
                'content' => $event->command,
                'metadata' => $event->metadata,
                'telegram_message_id' => $event->messageId,
                'is_command' => true,
            ]);
        } catch (Throwable) {
        }
    }
}
