<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DetailPembelianController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SuperAdmin\BarangController;
use App\Http\Controllers\SuperAdmin\KelompokPelangganController;
use App\Http\Controllers\SuperAdmin\PelangganController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// unified master kategori page accessible by both super_admin and admin_sekolah
Route::middleware(['auth'])->group(function () {
    Route::get('/master-kategori', [\App\Http\Controllers\SuperAdmin\MasterKategoriController::class, 'index'])
        ->name('masterKategori.index');
    Route::get('/master-pelanggan', [\App\Http\Controllers\SuperAdmin\MasterPelangganController::class, 'index'])
        ->name('masterPelanggan.index');
});

Route::middleware(['auth', 'role:super_admin'])->group(function () {
    // arahkan ke dashboard controller untuk super admin
    Route::get('/dashboard-super', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard.super');

    Route::resource('/users', \App\Http\Controllers\SuperAdmin\UserController::class);
    Route::resource('/sekolah', \App\Http\Controllers\SuperAdmin\SekolahController::class);
    Route::resource('/kelompokKategori', \App\Http\Controllers\SuperAdmin\kelompokKategoriController::class);
    Route::resource('/kategori', \App\Http\Controllers\SuperAdmin\kategoriController::class);
    Route::resource('/barang', BarangController::class);
    Route::resource('/supplier', \App\Http\Controllers\SuperAdmin\SupplierController::class);
    Route::resource('/pelanggan', \App\Http\Controllers\SuperAdmin\PelangganController::class);
    Route::post('/sekolah/{id}/toggle-active', [\App\Http\Controllers\SuperAdmin\SekolahController::class, 'toggleActive'])->name('sekolah.toggleActive');
    route::post('/users/{id}/toggle-active', [\App\Http\Controllers\SuperAdmin\UserController::class, 'toggleActive'])->name('users.toggleActive');
    route::get('/trash/user', [\App\Http\Controllers\trashController::class, 'user'])->name('trash.user');
    route::post('/trash/user/{id}/restore', [\App\Http\Controllers\trashController::class, 'user_restore'])->name('trash.user_restore');
    route::delete('/trash/user/{id}/delete', [\App\Http\Controllers\trashController::class, 'user_delete'])->name('trash.user_delete');
    route::get('/trash/barang', [\App\Http\Controllers\trashController::class, 'barang'])->name('trash.barang');
    route::post('/trash/barang/{id}/restore', [\App\Http\Controllers\trashController::class, 'barang_restore'])->name('trash.barang_restore');
    route::delete('/trash/barang/{id}/delete', [\App\Http\Controllers\trashController::class, 'barang_delete'])->name('trash.barang_delete');
    route::get('/trash/kategori', [\App\Http\Controllers\trashController::class, 'kategori'])->name('trash.kategori');
    route::post('/trash/kategori/{id}/restore', [\App\Http\Controllers\trashController::class, 'kategori_restore'])->name('trash.kategori_restore');
    route::delete('/trash/kategori/{id}/delete', [\App\Http\Controllers\trashController::class, 'kategori_delete'])->name('trash.kategori_delete');
    route::get('/trash/pelanggan', [\App\Http\Controllers\trashController::class, 'pelanggan'])->name('trash.pelanggan');
    route::post('/trash/pelanggan/{id}/restore', [\App\Http\Controllers\trashController::class, 'pelanggan_restore'])->name('trash.pelanggan_restore');
    route::delete('/trash/pelanggan/{id}/delete', [\App\Http\Controllers\trashController::class, 'pelanggan_delete'])->name('trash.pelanggan_delete');

    // (moved) laporan pendapatan awalnya di super_admin, sekarang dialihkan ke admin_sekolah
});

// khusus admin sekolah: akses laporan pendapatan
Route::middleware(['auth', 'role:admin_sekolah'])->group(function () {
    Route::get('/laporan/pendapatan', [\App\Http\Controllers\LaporanController::class, 'pendapatan'])
        ->name('laporan.pendapatan');
    Route::get('/laporan/pendapatan/pdf', [\App\Http\Controllers\LaporanController::class, 'pendapatanPdf'])
        ->name('laporan.pendapatan.pdf');
    // detail per hari
    Route::get('/laporan/pendapatan/detail', [\App\Http\Controllers\LaporanController::class, 'pendapatanDetail'])
        ->name('laporan.pendapatan.detail');
    Route::get('/laporan/pendapatan/detail/pdf', [\App\Http\Controllers\LaporanController::class, 'pendapatanDetailPdf'])
        ->name('laporan.pendapatan.detail.pdf');
    route::resource('/kelompok-pelanggan', KelompokPelangganController::class);
});

Route::middleware(['auth', 'role:admin_sekolah,super_admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('dashboard.admin');
    Route::resource('/users', \App\Http\Controllers\SuperAdmin\UserController::class);
    Route::resource('/barang', \App\Http\Controllers\SuperAdmin\BarangController::class);
    Route::post('/barang/{id}/toggle-active', [\App\Http\Controllers\SuperAdmin\BarangController::class, 'toggleActive'])->name('barang.toggleActive');
    Route::resource('/supplier', \App\Http\Controllers\SuperAdmin\SupplierController::class);
    Route::resource('/kelompokKategori', \App\Http\Controllers\SuperAdmin\kelompokKategoriController::class);
    Route::resource('/kategori', \App\Http\Controllers\SuperAdmin\kategoriController::class);
    Route::get('/laporan/transaksi', [\App\Http\Controllers\transaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/laporan/transaksi/laporan', [\App\Http\Controllers\transaksiController::class, 'laporan'])->name('transaksi.laporan');
    Route::get('/laporan/download', [KasirController::class, 'download'])->name('laporan.download');
    Route::resource('/pelanggan', \App\Http\Controllers\SuperAdmin\PelangganController::class);
    Route::resource('/pembelian', \App\Http\Controllers\DetailPembelianController::class);
    Route::get('pembelian/{id}/print', [DetailPembelianController::class, 'print'])
        ->name('pembelian.print');
});

Route::middleware(['auth', 'role:kasir'])->group(function () {
    // only index and store are used by the cashier UI; exclude show/create/edit/other
    Route::resource('/kasir', KasirController::class)->only(['index', 'store']);

    // custom endpoints for printing and reports

    Route::get('/kasir/report', [KasirController::class, 'report'])->name('kasir.report');

    Route::get('/kasir/laporan/download', [KasirController::class, 'download'])->name('kasir.laporan.download');
});

Route::middleware(['auth', 'role:kasir,admin_sekolah'])->group(function () {
    route::resource('/pelanggan', PelangganController::class);
    Route::get('/kasir/invoice/{id}', [KasirController::class, 'invoice'])->name('kasir.invoice');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
