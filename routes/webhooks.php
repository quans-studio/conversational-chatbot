<?php

use Illuminate\Support\Facades\Route;

Route::name('webhooks.')
    ->group(static function () {
        require __DIR__ . '/webhooks/telegram.php';
    });
