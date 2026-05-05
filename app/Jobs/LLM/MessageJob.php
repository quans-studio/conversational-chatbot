<?php

namespace App\Jobs\LLM;

use App\Enums\System\LocalizationKey;
use App\Enums\TelegramUserMessages\MessageRole;
use App\Models\Telegram\TelegramUser;
use App\Services\External\TextGeneration\ChatService;
use App\Support\Telegram\HttpClients\GuzzleHttpClient;
use App\Support\Telegram\Services\LocalizationService;
use App\Support\Telegram\Services\Messages\TelegramLoadingMessage;
use App\Support\Telegram\Services\Messages\TelegramStartMessage;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\Skip;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Telegram\Bot\Keyboard\Keyboard;
use Telegram\Bot\Laravel\Facades\Telegram;
use Telegram\Bot\Objects\Message;
use Telegram\Bot\Objects\Update;
use Throwable;

class MessageJob implements ShouldQueue
{
    use HasHideButton;
    use Queueable;
    use SerializesModels;

    public int $timeout = 300;

    public int $tries = 2;

    public function __construct(
        public TelegramUser $user,
        public Update       $update,
        public string       $uuid,
    ) {
    }

    /**
     * @return object[]
     */
    public function middleware(): array
    {
        return [
            Skip::when($this->generationCheck()),
            Skip::when($this->characterCheck()),
        ];
    }

    public function tags(): array
    {
        return ['message_generation', $this->getUniqueTag()];
    }

    public function handle(): void
    {
        $failedGenerate = false;

        try {
            DB::transaction(function (): void {
                Telegram::setHttpClientHandler(app(GuzzleHttpClient::class));

                $this->user->update([
                    'is_message_generate' => true,
                ]);

                /*
                 * Hide the "View" button on the previous message.
                 */
                $this->hideButtons();

                /** @var Message|null $userMessage */
                $userMessage = $this->update->getMessage();

                if (is_null($userMessage)) {
                    return;
                }

                $messageText = $this->getMessageText($userMessage);

                if (is_null($messageText)) {
                    return;
                }

                $this->user->messages()
                    ->create([
                        'character_id' => $this->user->character_id,
                        'script_id' => $this->user->script_id,
                        'session' => $this->user->current_session,
                        'telegram_message_id' => $userMessage->messageId,
                        'role' => MessageRole::User,
                        'content' => $messageText,
                    ]);

                $message = Telegram::bot()
                    ->sendMessage([
                        'chat_id' => $this->user->telegram_id,
                        'text' => new LocalizationService()->handle(LocalizationKey::TypingMessage),
                        'parse_mode' => 'html',
                    ]);

                $botMessage = new ChatService()->generate($this->user);

                $telegramMessage = Telegram::bot()
                    ->editMessageText([
                        'chat_id' => $this->user->telegram_id,
                        'text' => $botMessage,
                        'message_id' => $message->messageId,
                        'reply_markup' => Keyboard::make()
                            ->inline()
                            ->row([
                                Keyboard::inlineButton([
                                    'text' => new LocalizationService()->handle(LocalizationKey::ViewButton),
                                    'callback_data' => 'view',
                                ]),
                            ]),
                    ]);

                $this->user->messages()
                    ->create([
                        'character_id' => $this->user->character_id,
                        'script_id' => $this->user->script_id,
                        'session' => $this->user->current_session,
                        'telegram_message_id' => $telegramMessage->messageId,
                        'role' => MessageRole::Bot,
                        'content' => $botMessage,
                    ]);
            });
        } catch (Throwable $exception) {
            Log::channel('telegram_message_generation')
                ->critical(
                    'Bot message generate failed: ' . PHP_EOL
                    . $exception->getMessage()
                );

            $failedGenerate = true;
        } finally {
            $this->user->update([
                'is_message_generate' => false,
            ]);
        }
    }

    private function getMessageText(Message $message): ?string
    {
        $text = $message->get('text');

        if (blank($text)) {
            return null;
        }

        return trim($text);
    }

    private function characterCheck(): bool
    {
        $value = is_null($this->user->character_id)
            || is_null($this->user->script_id)
            || is_null($this->user->current_session);

        if ($value) {
            TelegramStartMessage::make($this->user)
                ->addHideButton()
                ->run();
        }

        return $value;
    }

    private function generationCheck(): bool
    {
        $value = $this->user->is_message_generate;

        if ($value) {
            TelegramLoadingMessage::make($this->user)->run();
        }

        return $value;
    }

    private function getUniqueTag(): string
    {
        return "message:{$this->uuid}";
    }
}
