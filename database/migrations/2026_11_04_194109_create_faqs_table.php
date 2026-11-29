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
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('kategori', 50)->default('umum'); // 'ai', 'kriteria', 'prosedur', 'umum'
            $table->string('nama_kategori', 100)->nullable(); // e.g. 'Model Prediksi AI', 'Kriteria Bansos'
            $table->text('pertanyaan');
            $table->longText('jawaban');
            $table->string('dasar_regulasi', 255)->nullable(); // e.g. 'Permensos RI No. 20/2019'
            $table->integer('urutan')->default(0);
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};
