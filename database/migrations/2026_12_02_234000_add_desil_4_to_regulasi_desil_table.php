<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('regulasi_desil')->updateOrInsert(
            ['kode_desil' => 'desil_4'],
            [
                'badge_desil' => 'Desil 4 (Skor 0 – 24)',
                'lembaga' => 'Mandiri / Non-Bansos',
                'judul' => 'Desil 4: Hunian Mandiri / Layak Huni (Non-Bansos)',
                'label_alokasi' => 'Status Kelayakan',
                'nilai_alokasi' => 'Mandiri',
                'satuan_alokasi' => '/ Layak Huni',
                'deskripsi' => 'Keluarga dengan kondisi fisik rumah permanen dan kokoh (tembok beton/plesteran rapi) yang dinilai layak huni secara mandiri serta tidak termasuk prioritas penerima bantuan sosial.',
                'dasar_hukum' => 'Permensos No. 20/2019 & DTKS Kemensos',
                'warna' => 'emerald',
                'urutan' => 4,
                'status_aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    public function down(): void
    {
        DB::table('regulasi_desil')->where('kode_desil', 'desil_4')->delete();
    }
};
