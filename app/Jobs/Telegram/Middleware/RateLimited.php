<?php

namespace App\Jobs\Telegram\Middleware;

use Closure;
use Illuminate\Contracts\Redis\LimiterTimeoutException;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Redis;

final class RateLimited
{
    private int $releaseDecaySeconds;

    private int $maxLocks;

    private int $decay;

    public function __construct()
    {
        $this->releaseDecaySeconds = Config::integer('telegram.rate_limiting.release_decay_seconds');

        $this->maxLocks = Config::integer('telegram.rate_limiting.allow_max_locks');

        $this->decay = Config::integer('telegram.rate_limiting.every_decay');
    }

    /**
     * Process the queued job.
     *
     * @throws LimiterTimeoutException
     */
    public function handle(object $job, Closure $next): void
    {
        Redis::throttle('telegram-rate-limited')
            ->allow($this->maxLocks)
            ->every($this->decay)
            ->then(
                function () use ($job, $next) {
                    $next($job);
                },
                function () use ($job) {
                    if (!method_exists($job, 'release')) {
                        return;
                    }

                    $job->release($this->releaseDecaySeconds);
                },
            );
    }
}
