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
        Schema::create('masyarakat', function (Blueprint $table) {
            $table->unsignedBigInteger('id_masyarakat')->primary(); // PK: id_nama_tabel (Non-Auto Increment)
            $table->unsignedBigInteger('user_id')->nullable(); // FK: nama_tabel_id
            $table->string('nama_warga', 150);
            $table->string('alamat_RT_RW', 255);
            $table->string('foto_ktp', 255)->nullable();
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id_user')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('masyarakat');
    }
};
