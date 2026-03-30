<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\SppController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\TanggunganController;
use App\Http\Controllers\LaporanController;


Route::get('/', [AuthController::class, 'showLogin'])->name('welcome');  // ← Ganti jadi 'welcome'
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware(['level:admin,petugas,siswa', 'prevent.back'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['level:siswa', 'prevent.back'])->group(function () {
    Route::get('/siswa/bayar', [SiswaController::class, 'bayar'])->name('siswa.bayar');
    Route::post('/siswa/bayar', [SiswaController::class, 'prosesBayar'])->name('siswa.proses-bayar');
    Route::get('/siswa/riwayat', [SiswaController::class, 'riwayat'])->name('siswa.riwayat');
    Route::get('/siswa/tanggungan/{tahun}', [SiswaController::class, 'getTanggunganByTahun'])->name('siswa.tanggungan-tahun');
    Route::get('/siswa/dashboard-tanggungan/{tahun}', [SiswaController::class, 'getDashboardTanggunganByTahun'])->name('siswa.dashboard-tanggungan');
});

Route::middleware(['level:admin,petugas', 'prevent.back'])->group(function () {
    Route::resource('pembayaran', PembayaranController::class);
    Route::get('/tanggungan', [TanggunganController::class, 'index'])->name('tanggungan.index');
    Route::get('/tanggungan/detail-siswa', [TanggunganController::class, 'detailSiswa'])->name('tanggungan.detail-siswa');
    Route::get('/laporan/pembayaran', [LaporanController::class, 'pembayaran'])->name('laporan.pembayaran');
    Route::get('/laporan/rekap-spp', [LaporanController::class, 'rekapSpp'])->name('laporan.rekap-spp');
});

Route::middleware(['level:admin', 'prevent.back'])->group(function () {
    Route::resource('petugas', PetugasController::class);
    Route::resource('kelas', KelasController::class);
    Route::resource('spp', SppController::class);
    Route::resource('siswa', SiswaController::class);
});