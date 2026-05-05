<?php

namespace App\Jobs\Telegram;

use App\Jobs\Telegram\Middleware\RateLimited;
use App\Models\Telegram\TelegramUser;
use App\Support\Telegram\HttpClients\GuzzleHttpClient;
use DateTime;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\Skip;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Psr\Log\LoggerInterface;
use Telegram\Bot\Laravel\Facades\Telegram;
use Throwable;

abstract class TelegramJob implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * The maximum number of unhandled exceptions to allow before failing.
     */
    public int $maxExceptions = 1;

    private int $retryUntilMinutes;

    /**
     * @param array<string, mixed> $parameters
     */
    public function __construct(
        protected TelegramUser $user,
        protected string       $uuid,
        protected array        $parameters,
        protected ?string      $commandName = null,
        protected ?string      $messageId = null,
    ) {
        $this->onQueue($user->subscription->queue());

        $this->retryUntilMinutes = Config::integer('telegram.rate_limiting.retry_until_minutes');
    }

    /**
     * @return object[]
     */
    public function middleware(): array
    {
        return [
            Skip::when(empty($this->parameters)),
            new RateLimited,
        ];
    }

    public function tags(): array
    {
        return ['telegram', $this->getUniqueTag()];
    }

    public function retryUntil(): DateTime
    {
        return now()->addMinutes($this->retryUntilMinutes);
    }

    public function failed(Throwable $exception): void
    {
        $this->log()
            ->error(
                "Job failed [{$this->getUniqueTag()}]" . PHP_EOL
                . "Error: {$exception->getMessage()}"
            );
    }

    protected function log(): LoggerInterface
    {
        return Log::channel('telegram_job');
    }

    protected function clientHandler(): void
    {
        Telegram::setHttpClientHandler(app(GuzzleHttpClient::class));
    }

    private function getUniqueTag(): string
    {
        return "telegram:{$this->uuid}";
    }
}
