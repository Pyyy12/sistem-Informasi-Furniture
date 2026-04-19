<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;

// POV Customer
Route::get('/', [CustomerController::class, 'index'])->name('welcome');

// Auth Manual
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Proteksi Login
Route::middleware('auth')->group(function () {
    Route::post('/buy', [CustomerController::class, 'buy'])->name('buy');

    // POV Admin (Pastikan tambah cek role di middleware nanti)
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        
        // CRUD Furniture
        Route::get('/furniture', [AdminController::class, 'indexFurniture'])->name('admin.furniture.index');
        Route::post('/furniture', [AdminController::class, 'storeFurniture'])->name('admin.furniture.store');
        Route::put('/furniture/{furniture}', [AdminController::class, 'updateFurniture'])->name('admin.furniture.update');
        Route::delete('/furniture/{furniture}', [AdminController::class, 'destroyFurniture'])->name('admin.furniture.destroy');

        // Surat Jalan
        Route::get('/surat-jalan', [AdminController::class, 'indexSuratJalan'])->name('admin.suratjalan');
    });
});