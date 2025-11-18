<?php

use App\Http\Controllers\FilmController;
use App\Http\Controllers\WatchlistController;
use Illuminate\Support\Facades\Route;

// Page principale : liste des films
Route::get('/', [FilmController::class, 'index'])->name('home');

// Routes des films
Route::resource('films', FilmController::class)->only([
    'index', 'show', 'destroy', 'create', 'store', 'edit', 'update'
]);

// Watchlist routes
Route::get('/watchlist', [WatchlistController::class, 'index'])->name('watchlist.index');
Route::post('/watchlist/{film}', [WatchlistController::class, 'store'])->name('watchlist.store');
Route::delete('/watchlist/{film}', [WatchlistController::class, 'destroy'])->name('watchlist.destroy');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');
