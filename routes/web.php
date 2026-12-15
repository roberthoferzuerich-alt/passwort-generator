<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\VaultController;
use App\Http\Middleware\EnsureLocalNetwork;
use Illuminate\Support\Facades\Route;

Route::middleware([EnsureLocalNetwork::class])->group(function () {
    // Passwort-Generator (im Heimnetz immer direkt erreichbar)
    Route::get('/', [PasswordController::class, 'index'])->name('password.index');
    Route::view('/about', 'about_me')->name('about');

    // Login / Logout für den Passwort-Tresor
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
    Route::post('/account/password', [AuthController::class, 'updatePassword'])->middleware('auth')->name('account.password');

    // Geschützter Passwort-Tresor
    Route::middleware('auth')->prefix('tresor')->name('vault.')->group(function () {
        Route::get('/', [VaultController::class, 'index'])->name('index');
        Route::post('/', [VaultController::class, 'store'])->name('store');
        Route::put('/{entry}', [VaultController::class, 'update'])->name('update');
        Route::delete('/{entry}', [VaultController::class, 'destroy'])->name('destroy');
        Route::post('/{entry}/favorite', [VaultController::class, 'toggleFavorite'])->name('favorite');
        Route::get('/backup/export', [VaultController::class, 'exportBackup'])->name('backup.export');
        Route::post('/backup/import', [VaultController::class, 'importBackup'])->name('backup.import');
    });
});
