<?php

use App\Support\Telegram\Http\Controllers\TelegramController;

Route::name('telegram.')
    ->middleware(['telegram'])
    ->group(static function () {
        Route::post('bot/{token}/webhook', TelegramController::class)
            ->name('bot');
    });
