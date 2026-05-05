<?php

use App\Http\Controllers\Api\v1\Characters\CharacterController;

Route::prefix('characters')
    ->name('characters.')
    ->controller(CharacterController::class)
    ->whereNumber(['id'])
    ->group(static function () {
        Route::get('', 'index')->name('index');
        Route::get('{id}', 'show')->name('show');
    });
