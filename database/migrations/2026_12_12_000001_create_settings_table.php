<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->timestamps();
            });
            DB::table('settings')->insert([
                ['key' => 'panduan_pembayaran', 'value' => 'Cukup Tap-In di gate masuk dan Tap-Out di gate keluar memakai KMT, kartu uang elektronik bank (e-Money, Flazz, Brizzi, TapCash), atau QRIS.', 'created_at' => now(), 'updated_at' => now()],
                ['key' => 'panduan_tarif', 'value' => "25 km pertama: Rp 3.000\nSetiap 10 km berikutnya: + Rp 1.000\nPastikan saldo kartu mencukupi sebelum Tap-In.", 'created_at' => now(), 'updated_at' => now()],
                ['key' => 'tentang_deskripsi', 'value' => 'KRL Info Board adalah sistem informasi jadwal keberangkatan KRL Commuter Line Jabodetabek berbasis web untuk mengecek jadwal 24 jam, tarif, peron, dan status kereta.', 'created_at' => now(), 'updated_at' => now()],
                ['key' => 'tentang_pengembang', 'value' => 'Raffa Fauzan Akbar', 'created_at' => now(), 'updated_at' => now()],
                ['key' => 'tentang_kampus', 'value' => 'NIM: 251011700985 - Kelas: 03SIFM03 - Universitas Pamulang (2026/2027)', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }
    }
    public function down(): void { Schema::dropIfExists('settings'); }
};