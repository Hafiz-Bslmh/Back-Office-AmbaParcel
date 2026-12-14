<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\ShipmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LoginController::class, 'index'])->name('login');
Route::post('/login-auth', [LoginController::class, 'login'])->name('login.auth');

Route::middleware('check.login')->prefix('admin-panel')->name('admin.')->group(function () {
    Route::view('/', 'logistics.dashboard')->name('dashboard');

    // Data Paket & Resi
    Route::get('/shipments', [ShipmentController::class, 'index'])->name('shipments');
    Route::post('/shipments', [ShipmentController::class, 'store'])->name('shipments.store');
    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show'])->name('shipments.show');
    Route::patch('/shipments/{shipment}/status', [ShipmentController::class, 'updateStatus'])->name('shipments.status');
    Route::delete('/shipments/{shipment}', [ShipmentController::class, 'destroy'])->name('shipments.delete');
});

Route::get('/logout', [LoginController::class, 'logout'])->middleware('check.login')->name('logout');