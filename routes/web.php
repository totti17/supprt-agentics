<?php

use App\Http\Controllers\AskController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Middleware\EnsureUserIsAdmin;

Route::get('/', [AskController::class, 'index'])->name('home');
Route::post('/ask', [AskController::class, 'ask'])->name('ask');

Route::middleware(['auth', EnsureUserIsAdmin::class])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
