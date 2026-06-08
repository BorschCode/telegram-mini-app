<?php

use Illuminate\Support\Facades\Route;

// Registered in bootstrap/app.php via then: — no web middleware, works before migrations.
Route::inertia('/tg-mini-app/sandbox', 'telegram/sandbox')->name('telegram.sandbox');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
