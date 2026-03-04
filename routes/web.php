<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ── PUBLIC ────────────────────────────────────────────────────────────────────
Route::get('/',                  [ContactController::class, 'create'])->name('contact.create');
Route::get('/contact/success',   [ContactController::class, 'success'])->name('contact.success');

// Rate limit the contact form POST to 3 attempts per 10 minutes.
// Laravel 12: Route::middleware('throttle:3,10') applies the built-in ThrottleRequests middleware.
// This is COMPLEMENTARY to the manual RateLimiter in the controller —
// the route-level throttle is the first line of defense (returns 429),
// the controller-level gives a friendlier redirect with a message.
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:3,10')
    ->name('contact.store');

// ── DASHBOARD — post-login redirect for auth controllers / Breeze views ──────
Route::get('/dashboard', fn() => redirect()->route('admin.messages.index'))
    ->middleware(['auth'])
    ->name('dashboard');

// ── PROFILE ───────────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::patch('/profile/notification-preferences', [ProfileController::class, 'updateNotificationPreferences'])
        ->name('profile.notification-preferences');
});

// ── ADMIN — protected by auth + admin middleware ───────────────────────────────
// Laravel 12: register 'admin' alias in bootstrap/app.php (see Middleware file)
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])     // auth = must be logged in, admin = is_admin = true
    ->group(function () {

        // Dashboard redirect
        Route::get('/', fn() => redirect()->route('admin.messages.index'))->name('dashboard');

        // Message inbox
        Route::get('/messages',                      [MessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{message}',             [MessageController::class, 'show'])->name('messages.show');
        Route::patch('/messages/{message}/read',      [MessageController::class, 'toggleRead'])->name('messages.toggleRead');
        Route::patch('/messages/{message}/status',    [MessageController::class, 'updateStatus'])->name('messages.updateStatus');
        Route::patch('/messages/{message}/note',      [MessageController::class, 'saveNote'])->name('messages.saveNote');
        Route::post('/messages/bulk',                 [MessageController::class, 'bulk'])->name('messages.bulk');
        Route::delete('/messages/{message}',          [MessageController::class, 'destroy'])->name('messages.destroy');
    });

require __DIR__ . '/auth.php';
