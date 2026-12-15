<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\VaultController;
use App\Http\Middleware\EnsureLocalNetwork;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

Route::middleware([EnsureLocalNetwork::class])->group(function () {
    // Passwort-Generator (im Heimnetz immer direkt erreichbar)
    Route::get('/', [PasswordController::class, 'index'])->name('password.index');
    Route::view('/about', 'about_me')->name('about');

    // Benutzeranleitung (formatiert + Raw Markdown)
    Route::get('/anleitung', function () {
        $path = base_path('BENUTZERANLEITUNG.md');
        $raw = file_exists($path) ? (string) file_get_contents($path) : '# Benutzeranleitung nicht gefunden';
        $html = Str::markdown($raw, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        // Automatische GitHub-kompatible Anker-IDs für <h2> und <h3> erzeugen
        $html = preg_replace_callback('/<(h[23])>(.*?)<\/\1>/is', function (array $m): string {
            $tag = $m[1];
            $inner = $m[2];
            $plain = html_entity_decode(strip_tags($inner), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $slug = mb_strtolower(trim($plain), 'UTF-8');
            $slug = preg_replace('/[^\p{L}\p{N} -]/u', '', $slug) ?? '';
            $slug = str_replace(' ', '-', $slug);
            return "<{$tag} id=\"{$slug}\">{$inner}</{$tag}>";
        }, $html) ?? $html;

        return view('guide', [
            'rawMarkdown' => $raw,
            'renderedHtml' => $html,
        ]);
    })->name('guide');

    Route::get('/anleitung/raw', function () {
        $path = base_path('BENUTZERANLEITUNG.md');
        $raw = file_exists($path) ? (string) file_get_contents($path) : '# Benutzeranleitung nicht gefunden';

        return response($raw, 200, [
            'Content-Type' => 'text/markdown; charset=utf-8',
            'Content-Disposition' => 'inline; filename="BENUTZERANLEITUNG.md"',
        ]);
    })->name('guide.raw');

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
