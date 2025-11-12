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

// Route::get('/films/create', [FilmController::class, 'search'])->name('films.search');
// Route::post('/films', [FilmController::class, 'store'])->name('films.store');
// Route::get('/films/{film}', [FilmController::class, 'show'])->name('films.show');
// Route::get('/films/{film}/edit', [FilmController::class, 'edit'])->name('films.edit');
// Route::match(['PUT','PATCH'],'/films/{film}', [FilmController::class, 'update'])->name('films.update');
// Route::delete('/films/{film}', [FilmController::class, 'destroy'])->name('films.destroy');



