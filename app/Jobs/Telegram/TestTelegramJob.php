<?php

namespace App\Jobs\Telegram;

class TestTelegramJob extends TelegramJob
{
    public function handle(): void
    {
        $this->log()
            ->info(
                '🛠 Attempts: ' . $this->attempts() . '.'
                . ' Executed at: ' . now()->toString()
            );
    }
}
