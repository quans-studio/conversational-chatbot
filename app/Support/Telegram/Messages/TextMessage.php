<?php

namespace App\Support\Telegram\Messages;

use App\Jobs\LLM\MessageJob;
use App\Models\Telegram\TelegramUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Telegram\Bot\Events\UpdateEvent;

final class TextMessage
{
    public function handle(UpdateEvent $event): void
    {
        /** @var TelegramUser $user */
        $user = Auth::user();

        MessageJob::dispatch($user, $event->update, Str::uuid());
    }
}
