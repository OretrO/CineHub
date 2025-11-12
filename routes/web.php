<?php

use App\Http\Controllers\FilmController;
use Illuminate\Support\Facades\Route;


// Page principale : liste des films
Route::get('/', [FilmController::class, 'index'])->name('home');
Route::get('/films', [FilmController::class, 'index'])->name('films.index');


Route::get('/about', function () {
    return view('about');
})->name('about');


Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::resource('films', FilmController::class);



