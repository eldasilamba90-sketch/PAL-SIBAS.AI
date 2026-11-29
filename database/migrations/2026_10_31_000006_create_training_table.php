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
        Schema::create('training', function (Blueprint $table) {
            $table->unsignedBigInteger('id_training')->primary(); // PK: id_nama_tabel (Non-Auto Increment)
            $table->unsignedBigInteger('user_id')->nullable(); // FK: nama_tabel_id
            $table->unsignedBigInteger('model_id')->nullable(); // FK: nama_tabel_id
            $table->dateTime('tgl_training');

            // Metadata Dataset Multi-Format (Gambar, ZIP, CSV, Database)
            $table->string('nama_dataset', 150)->default('Dataset Survei Fisik Palanro');
            $table->string('format_dataset', 50)->default('database'); // 'zip', 'gambar', 'csv', 'database'
            $table->text('file_dataset')->nullable(); // Path penyimpanan file dataset jika diunggah (mendukung multi-file)
            $table->string('ukuran_file', 50)->nullable(); // Ukuran file (misal "24.5 MB")
            $table->integer('jumlah_file')->default(0); // Total file gambar / row teridentifikasi
            $table->string('split_ratio', 20)->default('80:20'); // Rasio pembagian data latih vs uji

            // Parameter Algoritma Regresi Linear Berganda (Ordinary Least Squares / OLS)
            $table->integer('jumlah_sampel')->default(0); // Ukuran dataset sampel training (n)
            $table->decimal('konstanta', 10, 4)->default(0); // Intercept (Beta 0)
            $table->decimal('koefisien_x1_dinding', 10, 4)->default(0); // Slope Beta 1 (Kondisi Dinding)
            $table->decimal('koefisien_x2_lantai', 10, 4)->default(0); // Slope Beta 2 (Kondisi Lantai)
            $table->decimal('koefisien_x3_ruang_tamu', 10, 4)->default(0); // Slope Beta 3 (Kondisi Ruang Tamu)
            $table->decimal('koefisien_x4_listrik', 10, 4)->default(0); // Slope Beta 4 (Sumber Daya Listrik)
            $table->json('koefisien_regresi')->nullable(); // Rekap format JSON vektor seluruh koefisien
            $table->string('persamaan_model', 255)->nullable(); // Formula teks: Y = a + b1X1 + b2X2 + b3X3 + b4X4

            // Metrik Evaluasi Performa Regresi Linear
            $table->decimal('akurasi_hasil', 6, 4)->default(0); // Akurasi model (misal 0.9480)
            $table->decimal('r_squared', 6, 4)->default(0); // Koefisien Determinasi R²
            $table->decimal('adjusted_r_squared', 6, 4)->nullable(); // Adjusted R²
            $table->decimal('mean_squared_error', 10, 4)->nullable(); // MSE
            $table->decimal('root_mean_squared_error', 10, 4)->nullable(); // RMSE
            $table->decimal('mean_absolute_error', 10, 4)->nullable(); // MAE
            $table->decimal('durasi_detik', 8, 2)->nullable(); // Lama waktu komputasi training OLS
            $table->string('status_training', 50)->default('selesai');
            $table->text('catatan')->nullable(); // Catatan atau log hasil training
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id_user')
                ->on('users')
                ->onDelete('set null');

            $table->foreign('model_id')
                ->references('id_model')
                ->on('model_ai')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training');
    }
};
