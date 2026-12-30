<?php

use App\Http\Controllers\ArtworkController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::get('/artworks/search', [ArtworkController::class, 'search'])
    ->middleware('throttle:30,1')
    ->name('artworks.search');
