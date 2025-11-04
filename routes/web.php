<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\SpkController;


Route::middleware('auth')->group(function () {
    Route::get('/', [FilmController::class, 'index'])->name('films.index');
    Route::resource('films', FilmController::class);

    Route::post('/logout', [AuthController::class, 'logoutAction'])->name('logout');
});

Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
Route::post('/login', [AuthController::class, 'loginAction'])->name('login.action');
Route::get('/welcome', [FilmController::class, 'welcome'])->name('welcome');

Route::get('/cinematch', [SpkController::class, 'index'])->name('spk.index');
Route::get('/cinematch', [SpkController::class, 'index'])->name('cinematch.index');

// Route untuk pencarian rekomendasi (AJAX POST)
Route::post('/search-recommendations', [SpkController::class, 'searchRecommendations'])->name('spk.search');

// Route untuk trending films (AJAX GET)
Route::get('/api/trending-films', [SpkController::class, 'getTrendingFilms'])->name('api.trending');

Route::get('/film/{id}', [FilmController::class, 'showForUser'])->name('film.detail');
