<?php

use App\Http\Controllers\FilmController;
use App\Http\Controllers\WatchlistController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

// Routes d'authentification
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Routes du profil utilisateur
Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.updatePassword');
    Route::delete('/profil', [ProfilController::class, 'destroy'])->name('profil.destroy');
});

// Page principale : liste des films
Route::get('/', [FilmController::class, 'index'])->name('home');

// Routes des films
Route::resource('films', FilmController::class)->only([
    'index', 'show', 'destroy', 'create', 'store', 'edit', 'update'
]);

// Route du lecteur vidéo pour un film
Route::get('/films/{film}/player', [FilmController::class, 'player'])->name('films.player');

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
