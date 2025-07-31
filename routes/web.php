<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutoevaluacionController;



Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::resource('autoevaluaciones', AutoevaluacionController::class)->parameters([
    'autoevaluaciones' => 'autoevaluacion'
]);
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

