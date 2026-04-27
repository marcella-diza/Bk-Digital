<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KeluhanController;
use App\Http\Controllers\JadwalKonselingController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\LaporanController;

// ===== HALAMAN AWAL =====
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// ===== GUEST ONLY (belum login) =====
Route::middleware('guest')->group(function () {
    Route::get('/login',            [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',           [AuthController::class, 'login']);
    Route::get('/register',         [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',        [AuthController::class, 'register']);
    Route::get('/forgot-password',  [AuthController::class, 'showForgot'])->name('forgot');
    Route::post('/forgot-password', [AuthController::class, 'sendOtp'])->name('otp.send');
    Route::get('/verify-otp',       [AuthController::class, 'showOtp'])->name('otp.form');
    Route::post('/verify-otp',      [AuthController::class, 'verifyOtp'])->name('otp.verify');
    Route::get('/reset-password',   [AuthController::class, 'showReset'])->name('reset.form');
    Route::post('/reset-password',  [AuthController::class, 'resetPassword'])->name('reset.password');
});

// ===== AUTH ONLY (sudah login) =====
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Keluhan
    Route::prefix('keluhan')->group(function () {
        Route::get('/',        [KeluhanController::class, 'index'])->name('keluhan.index');
        Route::get('/buat',    [KeluhanController::class, 'create'])->name('keluhan.create');
        Route::post('/simpan', [KeluhanController::class, 'store'])->name('keluhan.store');
        Route::delete('/{keluhan}', [KeluhanController::class, 'destroy'])->name('keluhan.destroy');
    });

    // Jadwal Konseling
    Route::prefix('jadwal')->group(function () {
        Route::get('/',           [JadwalKonselingController::class, 'index'])->name('jadwal.index');
        Route::post('/',          [JadwalKonselingController::class, 'store'])->name('jadwal.store');
        Route::put('/{jadwal}',   [JadwalKonselingController::class, 'update'])->name('jadwal.update');
        Route::delete('/{jadwal}',[JadwalKonselingController::class, 'destroy'])->name('jadwal.destroy');
    });

    // Data Siswa
    Route::prefix('siswa')->group(function () {
        Route::get('/',           [SiswaController::class, 'index'])->name('siswa.index');
        Route::post('/',          [SiswaController::class, 'store'])->name('siswa.store');
        Route::get('/{siswa}',    [SiswaController::class, 'show'])->name('siswa.show');
        Route::put('/{siswa}',    [SiswaController::class, 'update'])->name('siswa.update');
        Route::delete('/{siswa}', [SiswaController::class, 'destroy'])->name('siswa.destroy');
    });

    // Laporan
    Route::get('/laporan',        [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
});