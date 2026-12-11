<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Publik
Route::get('/', [PublicController::class, 'index'])->name('home');

// Autentikasi manual
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin (wajib login)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('jadwals/export-pdf', [JadwalController::class, 'exportPdf'])->name('jadwals.export-pdf');
    Route::resource('jadwals', JadwalController::class)->parameters(['jadwals' => 'jadwal']);
});

Route::get('/setup-db-uas', function () {
    \Illuminate\Support\Facades\Artisan::call('storage:link');
    \Illuminate\Support\Facades\Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);
    return "Migrasi & Seeding Berhasil! Silakan buka <a href='/'>Halaman Utama</a>";
});
