<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RsvpController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
    ]);
});

// Public event page (for RSVPing)
Route::get('/e/{slug}', [EventController::class, 'publicShow'])->name('events.public');

// RSVP routes (public)
Route::post('/e/{slug}/rsvp', [RsvpController::class, 'store'])->name('rsvp.store');
Route::put('/e/{slug}/rsvp', [RsvpController::class, 'update'])->name('rsvp.update');
Route::get('/e/{slug}/rsvp/check', [RsvpController::class, 'getUserRsvp'])->name('rsvp.check');
Route::post('/e/{slug}/rsvp/login', [RsvpController::class, 'requestLoginLink'])->name('rsvp.login.request');
Route::get('/e/{slug}/rsvp/verify/{token}', [RsvpController::class, 'verifyLoginToken'])->name('rsvp.login.verify');

// Dashboard redirects to events
Route::get('/dashboard', function () {
    return redirect()->route('events.index');
})->middleware(['auth'])->name('dashboard');

// Authenticated organizer routes
Route::middleware('auth')->group(function () {
    // Events management
    Route::resource('events', EventController::class);

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
