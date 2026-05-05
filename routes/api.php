<?php

use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->name('api.v1.')
    ->middleware('throttle:api')
    ->group(static function () {
        require __DIR__ . '/api/v1/characters.php';
    });
