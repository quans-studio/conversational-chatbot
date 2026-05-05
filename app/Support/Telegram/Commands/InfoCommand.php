<?php

namespace App\Support\Telegram\Commands;

use App\Support\Telegram\Services\Messages\TelegramInfoMessage;
use App\Support\Telegram\Services\Messages\TelegramUnknowCharacterMessage;

final class InfoCommand extends AbstractCommand
{
    protected string $name = 'info';

    protected string $description = 'Current chat info';

    public function handle(): void
    {
        $user = $this->getUser();

        if (is_null($user->character_id) || is_null($user->script_id)) {
            TelegramUnknowCharacterMessage::make($user)
                ->addHideButton("hide {$this->getMessageId()}")
                ->command("/{$this->name}", $this->getMessageId())
                ->run();

            return;
        }

        TelegramInfoMessage::make($user)
            ->addHideButton("hide {$this->getMessageId()}")
            ->command("/{$this->name}", $this->getMessageId())
            ->run();
    }
}
