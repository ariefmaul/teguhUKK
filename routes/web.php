<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:super_admin'])->group(function () {
    // arahkan ke dashboard controller untuk super admin
    Route::get('/dashboard-super', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard.super');

    Route::resource('/users', \App\Http\Controllers\SuperAdmin\UserController::class);
    Route::resource('/sekolah', \App\Http\Controllers\SuperAdmin\SekolahController::class);
    Route::resource('/kelompokKategori', \App\Http\Controllers\SuperAdmin\kelompokKategoriController::class);
    Route::resource('/kategori', \App\Http\Controllers\SuperAdmin\kategoriController::class);
    Route::resource('/barang', \App\Http\Controllers\SuperAdmin\BarangController::class);
    Route::resource('/supplier', \App\Http\Controllers\SuperAdmin\SupplierController::class);
    Route::resource('/pelanggan', \App\Http\Controllers\SuperAdmin\PelangganController::class);
    Route::post('/sekolah/{id}/toggle-active', [\App\Http\Controllers\SuperAdmin\SekolahController::class, 'toggleActive'])->name('sekolah.toggleActive');
});

Route::middleware(['auth', 'role:admin_sekolah,super_admin'])->group(function () {
    Route::get('/dashboard-admin', function () {
        return view('admin.dashboard');
    })->name('dashboard.admin');
    Route::resource('/users', \App\Http\Controllers\SuperAdmin\UserController::class);
    Route::resource('/barang', \App\Http\Controllers\SuperAdmin\BarangController::class);
    Route::post('/barang/{id}/toggle-active', [\App\Http\Controllers\SuperAdmin\BarangController::class, 'toggleActive'])->name('barang.toggleActive');
    Route::resource('/supplier', \App\Http\Controllers\SuperAdmin\SupplierController::class);
});

Route::middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/dashboard-kasir', function () {
        return view('dashboard.kasir');
    })->name('dashboard.kasir');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
