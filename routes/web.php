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
    Route::get('/dashboard-super', function () {
        return view('super.dashboard');
    })->name('dashboard.super');
    Route::resource('/users', \App\Http\Controllers\SuperAdmin\UserController::class);
    Route::resource('/sekolah', \App\Http\Controllers\SuperAdmin\SekolahController::class);
});

Route::middleware(['auth', 'role:admin_sekolah'])->group(function () {
    Route::get('/dashboard-admin', function () {
        return view('dashboard.admin');
    })->name('dashboard.admin');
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
