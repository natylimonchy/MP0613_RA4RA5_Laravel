<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FilmController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas de consulta (filmout)
Route::middleware('year')->group(function () {
    Route::prefix('filmout')->group(function () {
        Route::get('oldFilms/{year?}', [FilmController::class, 'listOldFilms'])->name('oldFilms');
        Route::get('newFilms/{year?}', [FilmController::class, 'listNewFilms'])->name('newFilms');
        Route::get('films/{year?}/{genre?}', [FilmController::class, 'listFilms'])->name('listFilms');
        Route::get('year/{year?}', [FilmController::class, 'listFilmsByYear'])->name('listFilmsByYear');
Route::get('genre/{genre?}', [FilmController::class, 'listFilmsByGenre'])->name('listFilmsByGenre');
        Route::get('sortFilms', [FilmController::class, 'sortFilms'])->name('sortFilms');
        Route::get('countFilms', [FilmController::class, 'countFilms'])->name('countFilms');
    });
});

// Ruta de creación (filmin)
Route::middleware('url')->group(function () {
    Route::prefix('filmin')->group(function () {
        Route::post('film', [FilmController::class, 'createFilm'])->name('createFilm');
    });
});