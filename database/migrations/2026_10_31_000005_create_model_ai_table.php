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
        Schema::create('model_ai', function (Blueprint $table) {
            $table->unsignedBigInteger('id_model')->primary(); // PK: id_nama_tabel (Non-Auto Increment)
            $table->dateTime('tgl_pembuatan');
            $table->decimal('konstanta', 10, 4)->default(0);
            $table->text('koefisien'); // Parameter koefisien indikator fisik OLS
            $table->decimal('akurasi_r_squared', 6, 4)->default(0); // Nilai R² (misal 0.9480)
            $table->string('status_aktif', 20)->default('aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('model_ai');
    }
};
