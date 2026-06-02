<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PesananController;

// Publik - tidak perlu login
Route::post('/daftar', [AuthController::class, 'daftar']);
Route::post('/masuk',  [AuthController::class, 'masuk']);

// Dilindungi Sanctum - harus login dulu
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/keluar', [AuthController::class, 'keluar']);

    Route::apiResource('barang',   BarangController::class);
    Route::apiResource('pengguna', UserController::class);
    Route::apiResource('pesanan',  PesananController::class);
});