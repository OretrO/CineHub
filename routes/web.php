<?php

use App\Http\Controllers\FilmController;
use App\Http\Controllers\WatchlistController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\UserManagementController;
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

// Page principale : liste des films (accessible à tous)
Route::get('/', [FilmController::class, 'index'])->name('home');

// Routes publiques des films (accessible à tous)
Route::get('/films', [FilmController::class, 'index'])->name('films.index');

// ==========================================
// ROUTES GESTIONNAIRES (gestionnaire, admin)
// ==========================================
Route::middleware(['auth', 'role:gestionnaire,admin'])->group(function () {
    // Ajouter/Modifier/Supprimer un film - IMPORTANT: create AVANT {film}
    Route::get('/films/create', [FilmController::class, 'create'])->name('films.create');
    Route::post('/films', [FilmController::class, 'store'])->name('films.store');
    Route::get('/films/{film}/edit', [FilmController::class, 'edit'])->name('films.edit');
    Route::put('/films/{film}', [FilmController::class, 'update'])->name('films.update');
    Route::delete('/films/{film}', [FilmController::class, 'destroy'])->name('films.destroy');

    // Gérer les commentaires (modifier/supprimer)
    Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});

// ==========================================
// ROUTES AUTHENTIFIÉES - UTILISATEURS (user, gestionnaire, admin)
// ==========================================
Route::middleware(['auth', 'role:user,gestionnaire,admin'])->group(function () {
    // Visualiser les détails d'un film
    Route::get('/films/{film}', [FilmController::class, 'show'])->name('films.show');

    // Commenter un film
    Route::post('/films/{film}/comments', [CommentController::class, 'store'])->name('comments.store');

    // Route du lecteur vidéo pour un film
    Route::get('/films/{film}/player', [FilmController::class, 'player'])->name('films.player');

    // Watchlist routes
    Route::get('/watchlist', [WatchlistController::class, 'index'])->name('watchlist.index');
    Route::post('/watchlist/{film}', [WatchlistController::class, 'store'])->name('watchlist.store');
    Route::delete('/watchlist/{film}', [WatchlistController::class, 'destroy'])->name('watchlist.destroy');
});

// ==========================================
// ROUTES ADMINISTRATEURS (admin uniquement)
// ==========================================
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Gérer les utilisateurs (CRUD complet)
    Route::get('/admin/users', [UserManagementController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/create', [UserManagementController::class, 'create'])->name('admin.users.create');
    Route::post('/admin/users', [UserManagementController::class, 'store'])->name('admin.users.store');
    Route::get('/admin/users/{user}/edit', [UserManagementController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [UserManagementController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/{user}', [UserManagementController::class, 'destroy'])->name('admin.users.destroy');
});

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');
