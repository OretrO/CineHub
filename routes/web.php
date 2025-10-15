<?php

use App\Http\Controllers\FilmController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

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
