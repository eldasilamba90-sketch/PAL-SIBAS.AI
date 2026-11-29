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
        Schema::create('kriteria_indikator', function (Blueprint $table) {
            $table->unsignedBigInteger('id_kriteria')->primary(); // PK: id_nama_tabel (Non-Auto Increment)
            $table->unsignedBigInteger('rumah_id')->nullable(); // FK: nama_tabel_id
            $table->unsignedBigInteger('masyarakat_id')->nullable(); // FK: nama_tabel_id
            $table->string('nama_indikator', 150);
            $table->string('sub_kondisi', 150);
            $table->decimal('bobot_poin', 8, 2)->default(0);
            $table->timestamps();

            $table->foreign('rumah_id')
                ->references('id_rumah')
                ->on('rumah_warga')
                ->onDelete('cascade');

            $table->foreign('masyarakat_id')
                ->references('id_masyarakat')
                ->on('masyarakat')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kriteria_indikator');
    }
};
