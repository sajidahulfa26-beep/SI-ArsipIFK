<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\LaporanController;

Route::get('/', [AuthController::class, 'showLogin']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('arsip', ArsipController::class);
    Route::get('/arsip/{id}/download', [ArsipController::class, 'download'])->name('arsip.download');

    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::get('/api/kategori/{id}', [KategoriController::class, 'apiShow']);
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/kategori/create', [KategoriController::class, 'create'])->name('kategori.create');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::get('/kategori/{id}/edit', [KategoriController::class, 'edit'])->name('kategori.edit');
    Route::put('/kategori/{id}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

    Route::resource('users', UserController::class)->names('users');

    Route::get('/backup',                    [BackupController::class, 'index'])->name('backup.index');
    Route::post('/backup',                   [BackupController::class, 'store'])->name('backup.store');
    Route::get('/backup/download/{tahun}',   [BackupController::class, 'download'])->name('backup.download');
    Route::get('arsip/{id}/download', [ArsipController::class, 'download'])->name('arsip.download');
    Route::get('arsip/{id}/preview', [ArsipController::class, 'preview'])->name('arsip.preview'); // ← tambahkan ini
    Route::delete('/backup/{tahun}',         [BackupController::class, 'destroy'])->name('backup.destroy');
});

