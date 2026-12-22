<?php

use App\Http\Controllers\SuhuController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/suhu', [SuhuController::class, 'index']);
Route::post('/suhu', [SuhuController::class, 'hitung']);