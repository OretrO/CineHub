<?php

use App\Http\Controllers\FilmController;
use Illuminate\Support\Facades\Route;


// Page principale : liste des films
Route::get('/', [FilmController::class, 'index'])->name('home');

// Ressources films : inclut index, show, destroy, edit, update
Route::resource('films', FilmController::class)->only([
    'index',
    'show',
    'destroy',
    'edit',
    'update'
]);

// Pages statiques
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');
