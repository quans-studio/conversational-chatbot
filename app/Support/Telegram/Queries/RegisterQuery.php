<?php

namespace App\Support\Telegram\Queries;

use App\Support\Telegram\Services\Messages\TelegramInfoMessage;
use App\Support\Telegram\Services\Messages\TelegramStartMessage;

final class RegisterQuery extends AbstractQuery
{
    protected static string $regex = '/register/';

    public function handle(): void
    {
        $user = $this->getUser();

        if ($user->is_age_verified) {
            return;
        }

        $user->update([
            'is_age_verified' => true,
        ]);

        if ($user->character_id
            && $user->script_id
            && $user->current_session
        ) {
            TelegramInfoMessage::make($user)
                ->startMessage()
                ->run();
        } else {
            TelegramStartMessage::make($user)
                ->addHideButton()
                ->editMessageId($this->getMessageId())
                ->runEditMessage();
        }
    }
}
