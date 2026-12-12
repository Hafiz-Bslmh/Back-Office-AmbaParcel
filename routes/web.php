<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LoginController::class, 'index'])->name('login');
Route::post('/login-auth', [LoginController::class, 'login'])->name('login.auth');

Route::middleware('check.login')->prefix('admin-panel')->name('admin.')->group(function () {
    Route::view('/', 'logistics.dashboard')->name('dashboard');
});

Route::get('/logout', [LoginController::class, 'logout'])->middleware('check.login')->name('logout');