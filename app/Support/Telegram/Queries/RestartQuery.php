<?php

namespace App\Support\Telegram\Queries;

use App\Support\Telegram\Services\Messages\TelegramInfoMessage;
use App\Support\Telegram\Services\Messages\TelegramUnknowCharacterMessage;
use Illuminate\Support\Str;

final class RestartQuery extends AbstractQuery
{
    protected static string $regex = '/restart/';

    public function handle(): void
    {
        $user = $this->getUser();

        if (is_null($user->character_id) || is_null($user->script_id)) {
            TelegramUnknowCharacterMessage::make($user)
                ->addHideButton("hide {$this->getMessageId()}")
                ->run();

            return;
        }

        $user->update([
            'current_session' => Str::uuid(),
        ]);

        TelegramInfoMessage::make($user)
            ->addHideButton("hide {$this->getMessageId()}")
            ->startMessage()
            ->run();
    }
}
