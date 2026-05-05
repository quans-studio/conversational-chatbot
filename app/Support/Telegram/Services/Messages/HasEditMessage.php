<?php

namespace App\Support\Telegram\Services\Messages;

use App\Jobs\Telegram\TelegramEditMessageJob;
use Illuminate\Support\Str;

trait HasEditMessage
{
    protected ?string $messageId = null;

    public function editMessageId(string $messageId): static
    {
        $this->messageId = $messageId;

        return $this;
    }

    public function runEditMessage(): void
    {
        $this->isQueue
            ? $this->dispatchEditMessage()
            : $this->editMessage();
    }

    public function editMessage(): void
    {
        $this->api->editMessageText(array_merge(
            $this->defaultEditParameters(),
            $this->parameters(),
        ));
    }

    public function dispatchEditMessage(): void
    {
        TelegramEditMessageJob::dispatch(
            $this->user,
            Str::uuid(),
            array_merge(
                $this->defaultEditParameters(),
                $this->parameters(),
            ),
        );
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultEditParameters(): array
    {
        return [
            'chat_id' => $this->user->telegram_id,
            'parse_mode' => $this->parseMode,
            'message_id' => $this->messageId,
        ];
    }
}
