<?php

namespace App\Support\Telegram\Queries;

use App\Models\Telegram\TelegramUser;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Telegram\Bot\Events\UpdateEvent;
use Telegram\Bot\Objects\Message;
use Telegram\Bot\Objects\TelegramObject;

abstract class AbstractQuery
{
    protected static string $regex;

    abstract public function handle(): void;

    public function __construct(protected string $data, protected UpdateEvent $event)
    {
    }

    public static function match(string $data): ?string
    {
        return collect(config('telegram.bots.bot.queries', []))
            ->firstWhere(fn($action) => preg_match($action::getRegex(), $data));
    }

    public static function getRegex(): string
    {
        return static::$regex;
    }

    protected function getUser(): TelegramUser
    {
        /** @var TelegramUser $user */
        $user = Auth::user();

        return $user;
    }

    protected function getMessageId(): int
    {
        /** @var Message $message */
        $message = $this->event->update->getMessage();

        return $message->messageId;
    }

    protected function getHideQuery(int|string $key = 2): string
    {
        return Arr::get($this->getRegexData(), $key, 'hide');
    }

    private function getRegexData(): array
    {
        preg_match(self::getRegex(), $this->data, $matches);

        return $matches;
    }

    public function findHideQueryId(): ?string
    {
        $data = $this->event->update->callbackQuery->message->replyMarkup ?? '';

        if (!$data instanceof TelegramObject) {
            return null;
        }

        $array = $data->get('inline_keyboard', []);

        return collect($array)
            ->flatten(1)
            ->pluck('callback_data')
            ->filter()
            ->map(function (string $value): string {
                return Str::match('/^hide\s+(\d+)$/', $value);
            })
            ->filter()
            ->first();
    }
}
