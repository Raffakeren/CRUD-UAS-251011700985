<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwals', function (Blueprint $table) {
            $table->string('id_jadwal', 20)->primary();
            $table->string('gambar');
            $table->string('nama_kereta');
            $table->string('stasiun_awal');
            $table->string('stasiun_tujuan');
            $table->time('waktu_keberangkatan');
            $table->time('waktu_kedatangan');
            $table->string('peron', 30)->nullable();
            $table->unsignedInteger('tarif')->default(3000);
            $table->enum('status', ['Tepat Waktu', 'Persiapan Berangkat', 'Terlambat'])->default('Tepat Waktu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwals');
    }
};
