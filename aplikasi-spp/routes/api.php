<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\SiswaApiController;

/*
|--------------------------------------------------------------------------
| API Routes untuk Mobile Siswa
|--------------------------------------------------------------------------
*/

// Public routes (tanpa auth)
Route::post('/login', [AuthApiController::class, 'login']);

// Protected routes (butuh auth token)
Route::middleware('auth:sanctum')->group(function () {
    // Auth endpoints
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/profile', [AuthApiController::class, 'profile']);
    
    // Siswa endpoints
    Route::get('/tanggungan', [SiswaApiController::class, 'tanggungan']);
    Route::get('/tanggungan/{id}', [SiswaApiController::class, 'detailTanggungan']);
    Route::get('/riwayat-pembayaran', [SiswaApiController::class, 'riwayatPembayaran']);
    
    // Bayar - PENTING INI HARUS ADA!
    Route::post('/bayar', [SiswaApiController::class, 'createPembayaran']);
});