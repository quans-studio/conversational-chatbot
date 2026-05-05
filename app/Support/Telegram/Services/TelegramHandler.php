<?php

namespace App\Support\Telegram\Services;

use App\Models\Telegram\TelegramUser;
use App\Support\Telegram\Messages\TextMessage;
use App\Support\Telegram\Queries\AbstractQuery;
use App\Support\Telegram\Services\Messages\TelegramUnknowMessage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Telegram\Bot\Events\UpdateEvent;
use Telegram\Bot\Laravel\Facades\Telegram;
use Throwable;

final class TelegramHandler
{
    public function handle(): void
    {
        try {
            /** @var TelegramUser $user */
            $user = Auth::user();

            $update = Telegram::getWebhookUpdate();

            match (true) {
                $update->isType('message')
                && $update->getMessage()->isType('text') => $this->registerMessageEvent(),

                $update->isType('callback_query') => $this->registerCallbackQueryEvent(),

                $update->isType('my_chat_member') => $this->registerMyChatMember(),

                default => $this->unknowMessage($user),
            };

            Telegram::getWebhookUpdate();
        } catch (Throwable $exception) {
            Log::channel('telegram_webhook')
                ->critical(
                    'Telegram webhook error:' . PHP_EOL
                    . $exception->getMessage()
                );
        }
    }

    private function registerMessageEvent(): void
    {
        Telegram::on('message.text', static function (UpdateEvent $event): void {
            if ($event->update->getMessage()->hasCommand()) {
                $event->telegram->processCommand($event->update);

                return;
            }

            new TextMessage()->handle($event);
        });
    }

    private function registerCallbackQueryEvent(): void
    {
        Telegram::on('callback_query', static function (UpdateEvent $event): void {
            $data = $event->update->callbackQuery->data ?? '';

            $action = AbstractQuery::match($data);

            /** @var AbstractQuery $action */
            if ($action) {
                $action = new $action($data, $event);
                $action->handle();
            }
        });
    }

    private function registerMyChatMember(): void
    {
        // Telegram::on('my_chat_member', static function (UpdateEvent $event): void {
        //     /** @var TelegramUser $user */
        //     $user = Auth::user();
        //
        //     $newChatMember = $event->update->myChatMember?->newChatMember;
        //
        //     if (is_null($newChatMember)) {
        //         return;
        //     }
        //
        //     if ($newChatMember->status === 'kicked') {
        //         $user->update([
        //             'is_bot_blocked' => true,
        //         ]);
        //     }
        //
        //     if ($newChatMember->status === 'member') {
        //         $user->update([
        //             'is_bot_blocked' => false,
        //         ]);
        //     }
        // });
    }

    private function unknowMessage(TelegramUser $user): void
    {
        TelegramUnknowMessage::make($user)
            ->addHideButton()
            ->run();
    }
}
