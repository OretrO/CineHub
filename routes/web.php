<?php

use App\Http\Controllers\FilmController;
use Illuminate\Support\Facades\Route;


Route::get('/films', [FilmController::class, 'index'])->name('films.index');


Route::get('/', function () {
    return view('home');
})->name('home');


Route::get('/about', function () {
    return view('about');
})->name('about');


Route::get('/contact', function () {
    return view('contact');
})->name('contact');
