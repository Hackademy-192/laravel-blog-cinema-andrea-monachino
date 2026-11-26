<?php

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// route homepage
Route::get('/', [PublicController::class, 'homepage']);

// route i miei film preferiti
Route::get('/films', [PublicController::class, 'film_index'])->name('films');

// route card dei film
Route::get('/card-film/{id}', [PublicController::class, 'card_show'])->name('film_show');

// route chi sono
Route::get('/about_me', [PublicController::class, 'talk_about_me'])->name('about_me');
