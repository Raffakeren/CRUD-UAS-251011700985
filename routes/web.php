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

// API JSON untuk membaca isi Panduan & Tentang Kami secara dinamis di halaman depan
Route::get('/api/site-settings', function () {
    if (!\Illuminate\Support\Facades\Schema::hasTable('settings')) {
        return response()->json([]);
    }
    return response()->json(\Illuminate\Support\Facades\DB::table('settings')->pluck('value', 'key'));
})->name('api.site-settings');

// Route Admin untuk mengedit Panduan, Tarif & Tentang Kami
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/settings', function () {
        if (!\Illuminate\Support\Facades\Schema::hasTable('settings')) {
            \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        }
        $settings = \Illuminate\Support\Facades\DB::table('settings')->pluck('value', 'key');
        return view('admin.settings.edit', compact('settings'));
    })->name('admin.settings.edit');

    Route::put('/settings', function (\Illuminate\Http\Request $request) {
        $data = $request->validate([
            'panduan_pembayaran' => 'required|string',
            'panduan_tarif' => 'required|string',
            'tentang_deskripsi' => 'required|string',
            'tentang_pengembang' => 'required|string|max:150',
            'tentang_kampus' => 'required|string|max:255',
        ]);
        foreach ($data as $key => $val) {
            \Illuminate\Support\Facades\DB::table('settings')->updateOrInsert(
                ['key' => $key],
                ['value' => $val, 'updated_at' => now()]
            );
        }
        return back()->with('success', 'Informasi Panduan, Tarif & Tentang Kami berhasil diperbarui!');
    })->name('admin.settings.update');
});