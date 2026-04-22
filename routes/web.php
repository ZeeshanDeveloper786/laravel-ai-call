<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CallController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [CallController::class, 'index']);
Route::post('/store', [CallController::class, 'store']);
Route::get('/call/{id}', [CallController::class, 'makeCall']);
Route::delete('/call/{id}', [CallController::class, 'destroy']);
