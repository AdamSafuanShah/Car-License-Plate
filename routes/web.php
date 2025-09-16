<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\LicensePlateController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ✅ Option 1: Use Laravel resource routes
// Creates: GET /licenseplates, POST /licenseplates, PUT /licenseplates/{id}, DELETE /licenseplates/{id}
Route::resource('licenseplates', LicensePlateController::class);

// ✅ Option 2: Custom API-friendly routes (if your JS uses /carplates)
Route::get('/carplates', [LicensePlateController::class, 'index']);
Route::post('/carplates', [LicensePlateController::class, 'store']);
Route::put('/carplates/{id}', [LicensePlateController::class, 'update']);
Route::delete('/carplates/{id}', [LicensePlateController::class, 'destroy']);

// Your Blade view for registration page
Route::view('/new-register-car-plate', 'dashboard.index');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');
});

require __DIR__.'/auth.php';
