<?php

use App\Http\Controllers\BmiController;
use App\Http\Controllers\SuhuController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/suhu', [SuhuController::class, 'index']);
Route::post('/suhu', [SuhuController::class, 'hitung']);

Route::get('/bmi', [BmiController::class, 'index']);
Route::post('/bmi', [BmiController::class, 'hitung']);