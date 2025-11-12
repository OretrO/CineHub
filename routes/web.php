<?php

use App\Http\Controllers\FilmController;
use Illuminate\Support\Facades\Route;


// Page principale : liste des films
Route::get('/', [FilmController::class, 'index'])->name('home');
Route::resource('films', FilmController::class)->only([
    'index', 'show', 'destroy'
]);

Route::get('/about', function () {
    return view('about');
})->name('about');


Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::resource('films', FilmController::class);



