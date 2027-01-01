<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ProducerController;
use App\Models\Movie;
use Illuminate\Support\Facades\Route;
/*
Route::get('/', function () {
    return view('welcome');
});
*/
//movie

Route::get('/', [MovieController::class,'Mindex'])->name('Mindex');

Route::get('/create', [MovieController::class,'Mcreate'])->name('Mcreate');

Route::get('/details/{id}', [MovieController::class,'Mdetails'])->name('Mdetails');

Route::post('/movie', [MovieController::class,'store'])->name('movie.store');

Route::get('/index', [ProducerController::class,'Pindex'])->name('Pindex');

Route::get('/craete', [ProducerController::class,'Pcreate'])->name('Pcreate');

Route::get('/detials/{id}', [MovieController::class,'Pdetails'])->name('Pdetails');

