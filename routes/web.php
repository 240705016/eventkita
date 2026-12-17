<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\WorkshopController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('workshops', WorkshopController::class)->except(['show']);
    Route::resource('participants', ParticipantController::class);

    Route::resource('registrations', RegistrationController::class)
        ->only(['index', 'create', 'store', 'show', 'destroy']);

    Route::patch(
        'registrations/{registration}/workshops/{workshop}/status',
        [RegistrationController::class, 'updateStatus']
    )->name('registrations.updateStatus');
});