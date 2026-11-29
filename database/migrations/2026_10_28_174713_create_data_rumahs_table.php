<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('data_rumahs', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nik', 20)->unique();
            $table->string('no_kk', 20)->nullable();
            $table->string('lingkungan');
            $table->integer('jumlah_jiwa')->default(1);
            $table->string('dinding');
            $table->integer('dinding_bobot')->default(0);
            $table->string('lantai');
            $table->integer('lantai_bobot')->default(0);
            $table->string('ruang_tamu');
            $table->integer('ruang_tamu_bobot')->default(0);
            $table->string('listrik');
            $table->integer('listrik_bobot')->default(0);
            $table->integer('skor_ai')->default(0);
            $table->string('rekomendasi');
            $table->string('status_muskel')->default('Menunggu Muskel');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_rumahs');
    }
};
