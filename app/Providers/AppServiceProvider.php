<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Character;
use App\Models\Script;
use App\Models\Tag;
use App\Models\Telegram\TelegramUser;
use App\Models\User;
use App\Support\Helpers\Boilerplate;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        new Boilerplate()
            ->enforceAppSchema()
            ->configureModels()
            ->configureCommands()
            ->configureRateLimiting()
            ->logLongDbQuery();

        Relation::enforceMorphMap([
            'user' => User::class,
            'category' => Category::class,
            'character' => Character::class,
            'script' => Script::class,
            'tag' => Tag::class,
            'telegram_user' => TelegramUser::class,
        ]);
    }
}
