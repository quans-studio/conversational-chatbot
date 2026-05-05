<?php

namespace App\Support\Telegram\Queries;

use App\Jobs\Telegram\TelegramDeleteMessageJob;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;
use Telegram\Bot\Laravel\Facades\Telegram;

final class HideQuery extends AbstractQuery
{
    protected static string $regex = '/^hide(?:\s\d+(?:,\d+)*)?$/';

    public function handle(): void
    {
        $queue = Config::boolean('telegram.queue');

        $queue
            ? $this->dispatch()
            : $this->deleteMessages();
    }

    private function deleteMessages(): void
    {
        Telegram::bot()
            ->deleteMessages($this->parameters());
    }

    private function dispatch(): void
    {
        TelegramDeleteMessageJob::dispatch(
            $this->getUser(),
            Str::uuid(),
            $this->parameters(),
        );
    }

    private function parameters(): array
    {
        $data = $this->event->update->callbackQuery->data;

        // Find all numbers.
        preg_match_all('/\d+/', $data, $matches);

        return [
            'chat_id' => $this->getUser()->telegram_id,
            'message_ids' => array_merge(
                [$this->getMessageId()],
                Arr::first($matches, default: []),
            ),
        ];
    }
}
