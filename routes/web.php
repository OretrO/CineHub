<?php

use App\Http\Controllers\FilmController;
use Illuminate\Support\Facades\Route;


Route::get('/films', [FilmController::class, 'index'])->name('films.index');

// Page d'accueil
Route::get('/', function () {
    return view('home');
})->name('home');

// Page À propos
Route::get('/about', function () {
    return view('about');
})->name('about');

// Page Contact
Route::get('/contact', function () {
    return view('contact');
})->name('contact');
