<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StarWarsController;

Route::get('/', [StarWarsController::class, 'index'])->name('starwars.index');

Route::get('/star-wars', [StarWarsController::class, 'index'])->name('starwars.home');
