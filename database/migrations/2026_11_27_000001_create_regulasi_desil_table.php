<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('regulasi_desil', function (Blueprint $table) {
            $table->id();
            $table->string('kode_desil', 30)->unique();
            $table->unsignedInteger('urutan')->default(1);
            $table->string('badge_desil', 100);
            $table->string('lembaga', 100);
            $table->string('judul', 200);
            $table->string('label_alokasi', 100);
            $table->string('nilai_alokasi', 100);
            $table->string('satuan_alokasi', 50)->nullable();
            $table->text('deskripsi');
            $table->string('dasar_hukum', 200);
            $table->string('warna', 20)->default('rose');
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        });

        DB::table('regulasi_desil')->insert([
            [
                'kode_desil' => 'desil_1',
                'urutan' => 1,
                'badge_desil' => 'Desil 1 (Skor ≥ 75)',
                'lembaga' => 'Kemensos RI',
                'judul' => 'Desil 1: Program Keluarga Harapan (Bansos PKH)',
                'label_alokasi' => 'Penyaluran Bertahap',
                'nilai_alokasi' => 'Dana Tunai',
                'satuan_alokasi' => '/ Triwulan',
                'deskripsi' => 'Bantuan sosial tunai bersyarat untuk mendukung akses pendidikan anak usia sekolah (SD sampai SMA), fasilitas kesehatan balita dan ibu hamil, serta pendampingan lansia dan disabilitas di Kelurahan Palanro bagi keluarga sasaran prioritas tertinggi.',
                'dasar_hukum' => 'UU No. 11/2009 & Kepmensos No. 146/2020',
                'warna' => 'rose',
                'status_aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_desil' => 'desil_2',
                'urutan' => 2,
                'badge_desil' => 'Desil 2 (Skor 50 – 74)',
                'lembaga' => 'Kemensos RI',
                'judul' => 'Desil 2: Bantuan Pangan Non Tunai (BPNT / Sembako)',
                'label_alokasi' => 'Penyaluran Rutin',
                'nilai_alokasi' => 'Paket Sembako',
                'satuan_alokasi' => '/ Bulan',
                'deskripsi' => 'Penyaluran komoditas bahan pokok bernutrisi tinggi (beras, telur, dan gizi seimbang) bersubsidi melalui e-Warong resmi Kelurahan Palanro guna menjamin ketahanan pangan keluarga prasejahtera yang terdata di DTKS Kemensos.',
                'dasar_hukum' => 'Permensos RI No. 20 Tahun 2019',
                'warna' => 'amber',
                'status_aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_desil' => 'desil_3',
                'urutan' => 3,
                'badge_desil' => 'Desil 3 (Skor 25 – 49)',
                'lembaga' => 'Bapanas / Bulog',
                'judul' => 'Desil 3: Bantuan Pangan Beras CPP (Cadangan Pangan Pemerintah)',
                'label_alokasi' => 'Alokasi Pangan',
                'nilai_alokasi' => '10 Kg Beras',
                'satuan_alokasi' => '/ Bulan',
                'deskripsi' => 'Bantuan pangan pokok beras Cadangan Pangan Pemerintah (CPP) sebanyak 10 kg per bulan yang disalurkan melalui Kelurahan Palanro bagi keluarga sasaran dalam rangka pemenuhan gizi dan pencegahan rawan pangan.',
                'dasar_hukum' => 'Perpres No. 125/2022 & Bapanas RI',
                'warna' => 'blue',
                'status_aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('regulasi_desil');
    }
};
