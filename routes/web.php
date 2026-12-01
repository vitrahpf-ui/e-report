<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Warga\DashboardController as WargaDashboardController;
use App\Http\Controllers\warga\LaporanController as WargaLaporanController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Warga\ProfileController;
use App\Models\Laporan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Auth::routes();

Route::middleware(['auth', 'isWarga'])->prefix('warga')->group(function(){
    Route::get('/dashboard', [WargaDashboardController::class, 'index'])->name('warga.dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/laporan', [WargaLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/buat', [WargaLaporanController::class, 'create'])->name('laporan.create');
    Route::post('/laporan', [WargaLaporanController::class, 'store'])->name('laporan.store');
    Route::get('/laporan/{id}', [WargaLaporanController::class, 'show'])->name('laporan.show');
    Route::get('/laporan/{id}/edit', [WargaLaporanController::class, 'edit'])->name('laporan.edit');
    Route::put('/laporan/{id}', [WargaLaporanController::class, 'update'])->name('laporan.update');
    Route::delete('/laporan/{id}', [WargaLaporanController::class, 'destroy'])->name('laporan.destroy');
    
});

Route::middleware(['auth', 'isAdmin'])->prefix('admin')->group(function(){
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('admin.laporan.index');
    Route::get('/laporan/{id}', [AdminLaporanController::class, 'show'])->name('admin.laporan.show');
    Route::patch('/laporan/{id}/status', [AdminLaporanController::class, 'updateStatus'])->name('admin.laporan.status');
});