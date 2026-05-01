<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\KeyAuthController;
use App\Http\Controllers\AdminKeyController;
use App\Http\Middleware\CekKeyLogin;


// ==========================================
// HALAMAN DEPAN
// ==========================================
Route::get('/', function () { 
    return redirect()->route('key.login'); 
});

// ==========================================
// 1. PINTU DEPAN IOT (SISTEM ACCESS KEY)
// Untuk teknisi & pekerja lapangan
// ==========================================
Route::get('/login-key', [KeyAuthController::class, 'index'])->name('key.login');

// BENTENG 1: Maksimal 5x percobaan gagal dalam 1 menit
Route::post('/login-key', [KeyAuthController::class, 'login'])
    ->middleware('throttle:5,1') 
    ->name('key.process');
    
Route::post('/logout-key', [KeyAuthController::class, 'logout'])->name('key.logout');

// Area Dashboard IoT (Hanya bisa dibuka jika punya Key valid)
Route::middleware([CekKeyLogin::class])->group(function () {
    Route::get('/dashboard', function () { 
        return view('dashboard'); 
    })->name('dashboard');
});

// ==========================================
// 2. PORTAL RAHASIA (KHUSUS PEMILIK/ADMIN)
// URL: /portal-rahasia
// ==========================================
// Proses Login Portal
Route::get('/portal-rahasia', [AdminKeyController::class, 'showLogin'])->name('admin.secret.login');

// BENTENG 2: Lebih ketat! Maksimal 3x percobaan gagal dalam 1 menit
Route::post('/portal-rahasia/login', [AdminKeyController::class, 'processLogin'])
    ->middleware('throttle:3,1') 
    ->name('admin.secret.process');
    
Route::post('/portal-rahasia/logout', [AdminKeyController::class, 'logout'])->name('admin.secret.logout');

// Halaman Generator Key (Hanya bisa dibuka jika sukses login di portal rahasia)
Route::get('/portal-rahasia/keys', [AdminKeyController::class, 'index'])->name('admin.keys.index');
Route::post('/portal-rahasia/keys', [AdminKeyController::class, 'store'])->name('admin.keys.store');
Route::delete('/portal-rahasia/keys/{id}', [AdminKeyController::class, 'destroy'])->name('admin.keys.destroy');