<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ArtworkController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\EnsureAdministrator;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::get('/artworks/search', [ArtworkController::class, 'search'])
    ->middleware('throttle:30,1,artwork-search')
    ->name('artworks.search');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:30,1,login')
        ->name('login.store');

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->middleware('throttle:5,1,register')
        ->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/collection', DashboardController::class)->name('dashboard');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/admin', AdminDashboardController::class)
        ->middleware(EnsureAdministrator::class)
        ->name('admin.dashboard');
});
