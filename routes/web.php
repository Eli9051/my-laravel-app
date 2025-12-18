<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\CutiController;
use App\Http\Controllers\HRMS\DashboardController;

// --- 1. PINTU MASUK UMUM (Hanya untuk yang BELUM login) ---
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/proseslogin', [AuthController::class, 'proseslogin']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// --- 2. PORTAL KARYAWAN (karyawan.elisa.test) ---
Route::domain('karyawan.elisa.test')->group(function () {
    Route::middleware(['auth', 'is_karyawan'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('home');
        
        Route::resource('cuti', CutiController::class);
        Route::resource('karyawan', KaryawanController::class);
        Route::post('/checkin', [AbsensiController::class, 'checkIn'])->name('absensi.checkin');
        Route::post('/checkout', [AbsensiController::class, 'checkOut'])->name('absensi.checkout');
        Route::post('/cuti/{cuti}/status', [CutiController::class, 'updateStatus'])->name('cuti.update.status');
    });
});

// --- 3. PORTAL MAHASISWA (mahasiswa.elisa.test) ---
Route::domain('mahasiswa.elisa.test')->group(function () {
    Route::middleware(['auth'])->group(function () {
        // Beri nama 'home.mahasiswa' agar tidak bentrok dengan 'home' milik karyawan
        Route::get('/', [MahasiswaController::class, 'index'])->name('home.mahasiswa');
        Route::resource('mahasiswa', MahasiswaController::class);
    });
});

// --- 4. LOGOUT (Global) ---
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');