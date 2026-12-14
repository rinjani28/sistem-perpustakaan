<?php

use App\Http\Controllers\Api\BukuApiController;
use Illuminate\Support\Facades\Route;

// 4 Endpoint Dasar RESTful API Buku (Sesuai Studi Kasus)
Route::get('/buku', [BukuApiController::class, 'index']);
Route::post('/buku', [BukuApiController::class, 'store']);
Route::get('/buku/{id}', [BukuApiController::class, 'show']);
Route::put('/buku/update/{id}', [BukuApiController::class, 'update']);
Route::delete('/buku/destroy/{id}', [BukuApiController::class, 'destroy']);
