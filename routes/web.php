<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

// ---- Pengguna umum / Mahasiswa ----
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/cari', [LaporanController::class, 'cari'])->name('cari');
Route::get('/bantuan', fn () => view('bantuan'))->name('bantuan');

Route::get('/barang/{jenis}', [LaporanController::class, 'daftar'])
    ->whereIn('jenis', ['hilang', 'ditemukan'])->name('laporan.daftar');
Route::get('/lapor/{jenis}', [LaporanController::class, 'buat'])
    ->whereIn('jenis', ['hilang', 'ditemukan'])->name('laporan.buat');
Route::post('/lapor/{jenis}', [LaporanController::class, 'simpan'])
    ->whereIn('jenis', ['hilang', 'ditemukan'])->middleware('throttle:10,1')->name('laporan.simpan');

Route::get('/laporan/{laporan}', [LaporanController::class, 'detail'])->name('laporan.detail');
Route::get('/laporan/{laporan}/kontak', [LaporanController::class, 'kontak'])->name('laporan.kontak');

// ---- Admin ----
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.proses');

    Route::middleware('role:admin')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminLaporanController::class, 'dashboard'])->name('dashboard');
        Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/{laporan}', [AdminLaporanController::class, 'show'])->name('laporan.show');
        Route::post('/laporan/{laporan}/verifikasi', [AdminLaporanController::class, 'verifikasi'])->name('laporan.verifikasi');
        Route::post('/laporan/{laporan}/tolak', [AdminLaporanController::class, 'tolak'])->name('laporan.tolak');
        Route::delete('/laporan/{laporan}', [AdminLaporanController::class, 'hapus'])->name('laporan.hapus');
    });
});
