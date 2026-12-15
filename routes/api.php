<?php

use App\Http\Controllers\PasswordController;
use App\Http\Middleware\EnsureLocalNetwork;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->middleware([EnsureLocalNetwork::class])
    ->group(function () {
        Route::match(['get', 'post'], '/password', [PasswordController::class, 'apiGenerate'])
            ->name('api.password.generate');
        Route::get('/health', [PasswordController::class, 'health'])
            ->name('api.password.health');
    });
