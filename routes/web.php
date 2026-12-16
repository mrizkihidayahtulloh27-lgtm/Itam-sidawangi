<?php

use App\Http\Controllers\AdminItController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DirekturController;
use App\Http\Controllers\PengurusBmdController;
use App\Http\Controllers\StafRuanganController;
use Illuminate\Support\Facades\Route;

// Autentikasi
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/', [AuthController::class, 'login']);
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 1. ROLE: ADMIN IT
Route::middleware(['auth', 'role:admin_it'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminItController::class, 'dashboard'])->name('dashboard');

    // Master Data Ruangan (CRUD Lengkap)
    Route::get('/data-ruang', [AdminItController::class, 'ruangan'])->name('ruangan');
    Route::post('/data-ruang', [AdminItController::class, 'storeRuangan'])->name('ruangan.store');
    Route::put('/data-ruang/{id}', [AdminItController::class, 'updateRuangan'])->name('ruangan.update');
    Route::delete('/data-ruang/{id}', [AdminItController::class, 'destroyRuangan'])->name('ruangan.destroy');

    // Data Aset, Mutasi, Maintenance, Laporan & Pengaturan
    Route::get('/data-aset', [AdminItController::class, 'aset'])->name('aset');
    Route::post('/data-aset', [AdminItController::class, 'storeAset'])->name('aset.store');
    Route::delete('/data-aset/{id}', [AdminItController::class, 'destroyAset'])->name('aset.destroy');
    Route::get('/mutasi', [AdminItController::class, 'mutasi'])->name('mutasi');
    Route::post('/mutasi', [AdminItController::class, 'storeMutasi'])->name('mutasi.store');
    Route::get('/maintenance', [AdminItController::class, 'maintenance'])->name('maintenance');
    Route::post('/maintenance/{id}', [AdminItController::class, 'updateMaintenance'])->name('maintenance.update');
    Route::get('/laporan', [AdminItController::class, 'laporan'])->name('laporan');
    Route::get('/pengaturan', [AdminItController::class, 'pengaturan'])->name('pengaturan');
});

// 2. ROLE: STAF PENGURUS BARANG (BMD)
Route::middleware(['auth', 'role:pengurus_bmd'])->prefix('bmd')->name('bmd.')->group(function () {
    Route::get('/beranda', [PengurusBmdController::class, 'beranda'])->name('beranda');
    Route::get('/data-master', [PengurusBmdController::class, 'master'])->name('master');
    Route::post('/data-master', [PengurusBmdController::class, 'storeKategori'])->name('master.store');
    Route::get('/label-register', [PengurusBmdController::class, 'label'])->name('label');
    Route::get('/pengadaan', [PengurusBmdController::class, 'pengadaan'])->name('pengadaan');
    Route::get('/laporan-bmd', [PengurusBmdController::class, 'laporan'])->name('laporan');
});

// 3. ROLE: EKSEKUTIF / DIREKTUR
Route::middleware(['auth', 'role:direktur'])->prefix('direktur')->name('direktur.')->group(function () {
    Route::get('/ringkasan', [DirekturController::class, 'ringkasan'])->name('ringkasan');
    Route::get('/sebaran-unit', [DirekturController::class, 'sebaran'])->name('sebaran');
    Route::get('/laporan-sla', [DirekturController::class, 'laporan'])->name('laporan');
    Route::get('/ekspor-pdf', [DirekturController::class, 'ekspor'])->name('ekspor');
});

// 4. ROLE: STAF / KEPALA RUANGAN
Route::middleware(['auth', 'role:staf_ruangan'])->prefix('ruangan')->name('ruangan.')->group(function () {
    Route::get('/beranda', [StafRuanganController::class, 'beranda'])->name('beranda');
    Route::get('/konfirmasi', [StafRuanganController::class, 'konfirmasi'])->name('konfirmasi');
    Route::get('/lapor-rusak', [StafRuanganController::class, 'lapor'])->name('lapor');
    Route::post('/lapor-rusak', [StafRuanganController::class, 'storeLapor'])->name('lapor.store');
    Route::get('/riwayatku', [StafRuanganController::class, 'riwayat'])->name('riwayat');
});