<?php

namespace App\Jobs\LLM;

use App\Enums\TelegramUserMessages\MessageRole;
use App\Jobs\Telegram\TelegramEditMessageReplyMarkupJob;
use Illuminate\Support\Str;

trait HasHideButton
{
    protected function hideButtons(): void
    {
        $message = $this->user->messages()
            ->where('role', MessageRole::Bot)
            ->latest()
            ->limit(1)
            ->first([
                'id',
                'telegram_message_id',
            ]);

        if (is_null($message)) {
            return;
        }

        TelegramEditMessageReplyMarkupJob::dispatch(
            $this->user,
            Str::uuid(),
            [
                'chat_id' => $this->user->telegram_id,
                'message_id' => $message->telegram_message_id,
                'reply_markup' => '',
            ],
        );
    }
}
