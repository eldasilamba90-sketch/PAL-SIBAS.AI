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
        Schema::create('rumah_warga', function (Blueprint $table) {
            $table->unsignedBigInteger('id_rumah')->primary(); // PK: id_nama_tabel (Non-Auto Increment)
            $table->unsignedBigInteger('user_id')->nullable(); // FK: nama_tabel_id
            $table->unsignedBigInteger('masyarakat_id')->nullable(); // FK: nama_tabel_id
            $table->string('nama_kepala_keluarga', 150);
            $table->string('alamat_RT_RW', 255);
            $table->string('kondisi_dinding', 100);
            $table->string('kondisi_lantai', 100);
            $table->string('kondisi_ruang_tamu', 100);
            $table->string('sumber_daya_listrik', 100);
            $table->string('foto_rumah', 255)->nullable();
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id_user')
                ->on('users')
                ->onDelete('set null');

            $table->foreign('masyarakat_id')
                ->references('id_masyarakat')
                ->on('masyarakat')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rumah_warga');
    }
};
