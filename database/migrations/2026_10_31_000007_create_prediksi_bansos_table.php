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
        Schema::create('prediksi_bansos', function (Blueprint $table) {
            $table->unsignedBigInteger('id_prediksi')->primary(); // PK: id_nama_tabel (Non-Auto Increment)
            $table->unsignedBigInteger('user_id')->nullable(); // FK: nama_tabel_id
            $table->unsignedBigInteger('rumah_id')->nullable(); // FK: nama_tabel_id
            $table->unsignedBigInteger('kriteria_id')->nullable(); // FK: nama_tabel_id
            $table->unsignedBigInteger('model_id')->nullable(); // FK: nama_tabel_id
            $table->unsignedBigInteger('training_id')->nullable(); // FK: nama_tabel_id
            $table->dateTime('tgl_analisa');

            // Metadata Analisis Foto & Calon Penerima
            $table->string('nama_warga', 150)->nullable(); // Nama kepala keluarga sasaran
            $table->string('foto_analisa', 255)->nullable(); // Berkas foto fisik yang dianalisis
            $table->text('catatan_analisa')->nullable(); // Log detail deteksi fitur AI

            // Nilai Input Fitur / Variabel Independen (X1 - X4)
            $table->decimal('x1_dinding', 8, 2)->default(0); // Bobot input kondisi dinding
            $table->decimal('x2_lantai', 8, 2)->default(0); // Bobot input kondisi lantai
            $table->decimal('x3_ruang_tamu', 8, 2)->default(0); // Bobot input kondisi ruang tamu
            $table->decimal('x4_listrik', 8, 2)->default(0); // Bobot input sumber daya listrik

            // Komponen Perhitungan Persamaan Regresi Linear Berganda: Y = b0 + b1X1 + b2X2 + b3X3 + b4X4
            $table->decimal('nilai_konstanta', 10, 4)->default(0); // Nilai Intercept Beta 0 saat inferensi
            $table->decimal('hasil_regresi_y', 10, 4)->default(0); // Nilai kontinu Y hasil persamaan regresi
            $table->string('persamaan_diterapkan', 255)->nullable(); // Rumus terisi nilai yang dievaluasi
            $table->decimal('nilai_residual', 10, 4)->nullable(); // Error residual e = Y - Y_hat

            // Output Keputusan Bantuan Sosial
            $table->decimal('total_skor', 8, 2)->default(0); // Total skor akumulasi bobot (0 - 100)
            $table->string('status_kelayakan', 50); // Layak / Tidak Layak
            $table->string('rekomendasi_program', 150); // Desil 1 RTLH / BSPS, Desil 2 BPNT, Desil 3 PKH, Desil 4+ Mandiri
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id_user')
                ->on('users')
                ->onDelete('set null');

            $table->foreign('rumah_id')
                ->references('id_rumah')
                ->on('rumah_warga')
                ->onDelete('cascade');

            $table->foreign('kriteria_id')
                ->references('id_kriteria')
                ->on('kriteria_indikator')
                ->onDelete('set null');

            $table->foreign('model_id')
                ->references('id_model')
                ->on('model_ai')
                ->onDelete('set null');

            $table->foreign('training_id')
                ->references('id_training')
                ->on('training')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prediksi_bansos');
    }
};
