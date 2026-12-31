<?php

use App\Http\Controllers\LayananController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LoginController::class, 'index'])->name('login');
Route::post('/login-auth', [LoginController::class, 'login'])->name('login.auth');

Route::middleware('check.login')->prefix('admin-panel')->name('admin.')->group(function () {
    Route::view('/', 'logistics.dashboard')->name('dashboard');
    Route::get('/layanan', [LayananController::class, 'index'])->name('layanan');
    Route::post('/layanan', [LayananController::class, 'store'])->name('layanan.store');
    Route::put('/layanan/{layanan}', [LayananController::class, 'update'])->name('layanan.update');
    Route::delete('/layanan/{layanan}', [LayananController::class, 'destroy'])->name('layanan.destroy');
});

Route::get('/logout', [LoginController::class, 'logout'])->middleware('check.login')->name('logout');