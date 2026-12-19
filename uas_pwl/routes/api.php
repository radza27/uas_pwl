<?php

use App\Http\Controllers\Api\BukuController;
use Illuminate\Support\Facades\Route;

Route::get('/buku', [BukuController::class, 'index']);
Route::post('/buku', [BukuController::class, 'store']);
Route::put('/buku/update/{id}', [BukuController::class, 'update']);
Route::delete('/buku/destroy/{id}', [BukuController::class, 'destroy']);
