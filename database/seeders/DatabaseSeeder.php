<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DataRumah;
use App\Models\Masyarakat;
use App\Models\RumahWarga;
use App\Models\ModelAi;
use App\Models\Training;
use App\Models\PrediksiBansos;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Administrator Resmi Kelurahan Palanro (Wajib untuk Login)
        User::updateOrCreate(
            ['email' => 'admin@palanro.go.id'],
            [
                'id_user' => 1,
                'nama_lengkap' => 'Administrator Palanro',
                'password' => Hash::make('adminpalanro2026'),
                'no_hp' => '081234567890',
                'role' => 'admin',
            ]
        );

        // 2. Profil Administrator
        DB::table('admin')->updateOrInsert(
            ['id_admin' => 1],
            [
                'user_id' => 1,
                'foto' => 'images/logo-palanro-symbol.png',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // 3. Data Master Survei Lapangan Kelurahan Palanro (4 RW & 14 RT)
        $surveiWarga = [
            [
                'nama' => 'Dg. Ruslan',
                'nik' => '7311021405780002',
                'no_kk' => '7311021405780001',
                'lingkungan' => 'RW 01',
                'rt' => '01',
                'rw' => '01',
                'rt_rw' => 'RT 01 / RW 01',
                'jumlah_jiwa' => 5,
                'dinding' => 'Anyaman Bambu Lapuk / Kayu Lapuk',
                'dinding_bobot' => 30,
                'lantai' => 'Tanah Liat',
                'lantai_bobot' => 30,
                'ruang_tamu' => 'Menyatu Dapur / Tanpa Sekat',
                'ruang_tamu_bobot' => 25,
                'listrik' => 'Non-PLN / Numpang / 450 VA',
                'listrik_bobot' => 15,
                'skor_ai' => 100,
                'rekomendasi' => 'Desil 1: Prioritas Beras CPP',
            ],
            [
                'nama' => 'Ibu Maryam',
                'nik' => '7311025508820001',
                'no_kk' => '7311025508820002',
                'lingkungan' => 'RW 01',
                'rt' => '02',
                'rw' => '01',
                'rt_rw' => 'RT 02 / RW 01',
                'jumlah_jiwa' => 4,
                'dinding' => 'Kayu Semi Permanen',
                'dinding_bobot' => 15,
                'lantai' => 'Papan Kayu Panggung',
                'lantai_bobot' => 20,
                'ruang_tamu' => 'Sederhana Kayu',
                'ruang_tamu_bobot' => 15,
                'listrik' => 'PLN 900 VA Bersubsidi',
                'listrik_bobot' => 10,
                'skor_ai' => 60,
                'rekomendasi' => 'Desil 2: Bansos Pangan BPNT',
            ],
            [
                'nama' => 'Bpk. Baharuddin',
                'nik' => '7311022908840001',
                'no_kk' => '7311022908840003',
                'lingkungan' => 'RW 01',
                'rt' => '03',
                'rw' => '01',
                'rt_rw' => 'RT 03 / RW 01',
                'jumlah_jiwa' => 6,
                'dinding' => 'Tembok Plesteran Kokoh',
                'dinding_bobot' => 0,
                'lantai' => 'Keramik Bersih',
                'lantai_bobot' => 0,
                'ruang_tamu' => 'Layak Bersekat Permanen',
                'ruang_tamu_bobot' => 0,
                'listrik' => 'PLN >900 VA Mandiri',
                'listrik_bobot' => 0,
                'skor_ai' => 0,
                'rekomendasi' => 'Desil 4+: Hunian Mandiri / Layak',
            ],
            [
                'nama' => 'Dg. Manuntun',
                'nik' => '7311021203750004',
                'no_kk' => '7311021203750001',
                'lingkungan' => 'RW 01',
                'rt' => '04',
                'rw' => '01',
                'rt_rw' => 'RT 04 / RW 01',
                'jumlah_jiwa' => 5,
                'dinding' => 'Anyaman Bambu Lapuk / Kayu Lapuk',
                'dinding_bobot' => 30,
                'lantai' => 'Papan Kayu Panggung',
                'lantai_bobot' => 20,
                'ruang_tamu' => 'Menyatu Dapur / Tanpa Sekat',
                'ruang_tamu_bobot' => 25,
                'listrik' => 'Non-PLN / Numpang / 450 VA',
                'listrik_bobot' => 15,
                'skor_ai' => 90,
                'rekomendasi' => 'Desil 1: Prioritas Beras CPP',
            ],
            [
                'nama' => 'Dg. Pabeta',
                'nik' => '7311021006800005',
                'no_kk' => '7311021006800002',
                'lingkungan' => 'RW 02',
                'rt' => '01',
                'rw' => '02',
                'rt_rw' => 'RT 01 / RW 02',
                'jumlah_jiwa' => 4,
                'dinding' => 'Kayu Semi Permanen',
                'dinding_bobot' => 15,
                'lantai' => 'Semen Plesteran Retak',
                'lantai_bobot' => 10,
                'ruang_tamu' => 'Sederhana Kayu',
                'ruang_tamu_bobot' => 15,
                'listrik' => 'PLN 900 VA Bersubsidi',
                'listrik_bobot' => 10,
                'skor_ai' => 50,
                'rekomendasi' => 'Desil 2: Bansos Pangan BPNT',
            ],
            [
                'nama' => 'Ibu Hasnah',
                'nik' => '7311024409830006',
                'no_kk' => '7311024409830001',
                'lingkungan' => 'RW 02',
                'rt' => '02',
                'rw' => '02',
                'rt_rw' => 'RT 02 / RW 02',
                'jumlah_jiwa' => 3,
                'dinding' => 'Anyaman Bambu Lapuk / Kayu Lapuk',
                'dinding_bobot' => 30,
                'lantai' => 'Tanah Liat',
                'lantai_bobot' => 30,
                'ruang_tamu' => 'Sederhana Kayu',
                'ruang_tamu_bobot' => 15,
                'listrik' => 'Non-PLN / Numpang / 450 VA',
                'listrik_bobot' => 15,
                'skor_ai' => 90,
                'rekomendasi' => 'Desil 1: Prioritas Beras CPP',
            ],
            [
                'nama' => 'Bpk. Syamsuddin',
                'nik' => '7311021811810007',
                'no_kk' => '7311021811810002',
                'lingkungan' => 'RW 02',
                'rt' => '03',
                'rw' => '02',
                'rt_rw' => 'RT 03 / RW 02',
                'jumlah_jiwa' => 4,
                'dinding' => 'Tembok Plesteran Kokoh',
                'dinding_bobot' => 0,
                'lantai' => 'Keramik Bersih',
                'lantai_bobot' => 0,
                'ruang_tamu' => 'Sederhana Kayu',
                'ruang_tamu_bobot' => 15,
                'listrik' => 'PLN >900 VA Mandiri',
                'listrik_bobot' => 0,
                'skor_ai' => 15,
                'rekomendasi' => 'Hunian Mandiri / Layak',
            ],
            [
                'nama' => 'Dg. Matta',
                'nik' => '7311020701790008',
                'no_kk' => '7311020701790003',
                'lingkungan' => 'RW 03',
                'rt' => '01',
                'rw' => '03',
                'rt_rw' => 'RT 01 / RW 03',
                'jumlah_jiwa' => 6,
                'dinding' => 'Kayu Semi Permanen',
                'dinding_bobot' => 15,
                'lantai' => 'Papan Kayu Panggung',
                'lantai_bobot' => 20,
                'ruang_tamu' => 'Menyatu Dapur / Tanpa Sekat',
                'ruang_tamu_bobot' => 25,
                'listrik' => 'PLN 900 VA Bersubsidi',
                'listrik_bobot' => 10,
                'skor_ai' => 70,
                'rekomendasi' => 'Bansos Pangan BPNT',
            ],
            [
                'nama' => 'Bpk. Ridwan',
                'nik' => '7311022512850009',
                'no_kk' => '7311022512850001',
                'lingkungan' => 'RW 03',
                'rt' => '02',
                'rw' => '03',
                'rt_rw' => 'RT 02 / RW 03',
                'jumlah_jiwa' => 3,
                'dinding' => 'Tembok Plesteran Kokoh',
                'dinding_bobot' => 0,
                'lantai' => 'Semen Plesteran Retak',
                'lantai_bobot' => 10,
                'ruang_tamu' => 'Layak Bersekat Permanen',
                'ruang_tamu_bobot' => 0,
                'listrik' => 'PLN >900 VA Mandiri',
                'listrik_bobot' => 0,
                'skor_ai' => 10,
                'rekomendasi' => 'Hunian Mandiri / Layak',
            ],
            [
                'nama' => 'Ibu Rabiah',
                'nik' => '7311026004770010',
                'no_kk' => '7311026004770002',
                'lingkungan' => 'RW 04',
                'rt' => '01',
                'rw' => '04',
                'rt_rw' => 'RT 01 / RW 04',
                'jumlah_jiwa' => 4,
                'dinding' => 'Anyaman Bambu Lapuk / Kayu Lapuk',
                'dinding_bobot' => 30,
                'lantai' => 'Tanah Liat',
                'lantai_bobot' => 30,
                'ruang_tamu' => 'Menyatu Dapur / Tanpa Sekat',
                'ruang_tamu_bobot' => 25,
                'listrik' => 'PLN 900 VA Bersubsidi',
                'listrik_bobot' => 10,
                'skor_ai' => 95,
                'rekomendasi' => 'Desil 1: Prioritas Beras CPP',
            ],
        ];

        foreach ($surveiWarga as $idx => $item) {
            $idMasyarakat = 1001 + $idx;
            $idRumah = 2001 + $idx;

            // Simpan ke tabel data_rumahs (Dashboard Table)
            DataRumah::updateOrCreate(
                ['nik' => $item['nik']],
                [
                    'nama' => $item['nama'],
                    'no_kk' => $item['no_kk'],
                    'lingkungan' => $item['lingkungan'],
                    'rt' => $item['rt'],
                    'rw' => $item['rw'],
                    'jumlah_jiwa' => $item['jumlah_jiwa'],
                    'dinding' => $item['dinding'],
                    'dinding_bobot' => $item['dinding_bobot'],
                    'lantai' => $item['lantai'],
                    'lantai_bobot' => $item['lantai_bobot'],
                    'ruang_tamu' => $item['ruang_tamu'],
                    'ruang_tamu_bobot' => $item['ruang_tamu_bobot'],
                    'listrik' => $item['listrik'],
                    'listrik_bobot' => $item['listrik_bobot'],
                    'skor_ai' => $item['skor_ai'],
                    'rekomendasi' => $item['rekomendasi'],
                    'status_muskel' => 'Verifikasi Lapangan',
                    'catatan' => 'Data survei fisik lapangan terverifikasi 4 RW dan 14 RT Kelurahan Palanro.',
                ]
            );

            // Simpan juga ke entitas ERD masyarakat & rumah_warga (Non-Auto Increment)
            Masyarakat::updateOrCreate(
                ['id_masyarakat' => $idMasyarakat],
                [
                    'user_id' => null,
                    'nama_warga' => $item['nama'],
                    'alamat_RT_RW' => $item['rt_rw'],
                    'foto_ktp' => 'images/sample_ktp.png',
                ]
            );

            RumahWarga::updateOrCreate(
                ['id_rumah' => $idRumah],
                [
                    'user_id' => 1,
                    'masyarakat_id' => $idMasyarakat,
                    'nama_kepala_keluarga' => $item['nama'],
                    'alamat_RT_RW' => $item['rt_rw'],
                    'kondisi_dinding' => $item['dinding'],
                    'kondisi_lantai' => $item['lantai'],
                    'kondisi_ruang_tamu' => $item['ruang_tamu'],
                    'sumber_daya_listrik' => $item['listrik'],
                    'foto_rumah' => 'images/contoh_foto_rumah_survei.jpg',
                ]
            );
        }

        // 4. Inisialisasi Model AI OLS & Training Record Aktif
        $model = ModelAi::updateOrCreate(
            ['id_model' => 101],
            [
                'tgl_pembuatan' => now(),
                'konstanta' => 0.0000,
                'koefisien' => json_encode([
                    'dinding' => 1.0000,
                    'lantai' => 1.0000,
                    'ruang_tamu' => 1.0000,
                    'listrik' => 1.0000,
                ]),
                'akurasi_r_squared' => 0.9480,
                'status_aktif' => 'aktif',
            ]
        );

        $training = Training::updateOrCreate(
            ['id_training' => 101],
            [
                'user_id' => 1,
                'model_id' => 101,
                'tgl_training' => now(),
                'nama_dataset' => 'Model-OLS-Baseline-Palanro',
                'format_dataset' => 'database',
                'file_dataset' => 'database',
                'ukuran_file' => 'Database Internal',
                'jumlah_file' => count($surveiWarga),
                'split_ratio' => '80:20',
                'jumlah_sampel' => count($surveiWarga),
                'konstanta' => 0.0000,
                'koefisien_x1_dinding' => 1.0000,
                'koefisien_x2_lantai' => 1.0000,
                'koefisien_x3_ruang_tamu' => 1.0000,
                'koefisien_x4_listrik' => 1.0000,
                'persamaan_model' => 'Y = 0.0000 + 1.0000(X₁) + 1.0000(X₂) + 1.0000(X₃) + 1.0000(X₄)',
                'akurasi_hasil' => 0.9480,
                'r_squared' => 0.9480,
                'adjusted_r_squared' => 0.9320,
                'mean_squared_error' => 0.0412,
                'root_mean_squared_error' => 0.2030,
                'mean_absolute_error' => 0.1650,
                'durasi_detik' => 0.25,
                'status_training' => 'selesai',
                'catatan' => 'Model OLS baseline terlatih menggunakan data master survei 4 RW dan 14 RT Kelurahan Palanro.',
            ]
        );

        // 5. Inisialisasi Parameter Kriteria Indikator Fisik 4 Sisi & Bobot Poin (Total: 100 Poin)
        // 4 Desil Standar: Desil 1 PKH (25), Desil 2 BPNT (15), Desil 3 Beras CPP (10), Desil 4 Mandiri (0)
        $kriteriaDefaults = [
            // 1. Tampak Depan Rumah (Maks 25 Poin)
            ['id_kriteria' => 101, 'nama_indikator' => 'Kondisi Depan Rumah', 'sub_kondisi' => 'Rusak Berat / Anyaman Lapuk / Seng Robek (PKH)', 'bobot_poin' => 25.00],
            ['id_kriteria' => 102, 'nama_indikator' => 'Kondisi Depan Rumah', 'sub_kondisi' => 'Rusak Sedang / Tambalan Semi-Permanen (BPNT)', 'bobot_poin' => 15.00],
            ['id_kriteria' => 104, 'nama_indikator' => 'Kondisi Depan Rumah', 'sub_kondisi' => 'Rusak Ringan / Dinding Semi-Permanen Cukup Terawat (Beras CPP)', 'bobot_poin' => 10.00],
            ['id_kriteria' => 103, 'nama_indikator' => 'Kondisi Depan Rumah', 'sub_kondisi' => 'Kokoh / Tembok Plesteran Rapi (Mandiri)', 'bobot_poin' => 0.00],

            // 2. Kondisi Samping Kiri (Maks 25 Poin)
            ['id_kriteria' => 201, 'nama_indikator' => 'Kondisi Samping Kiri', 'sub_kondisi' => 'Rusak Berat / Kayu Lapuk / Terbuka (PKH)', 'bobot_poin' => 25.00],
            ['id_kriteria' => 202, 'nama_indikator' => 'Kondisi Samping Kiri', 'sub_kondisi' => 'Rusak Sedang / Papan Tambalan / Seng (BPNT)', 'bobot_poin' => 15.00],
            ['id_kriteria' => 204, 'nama_indikator' => 'Kondisi Samping Kiri', 'sub_kondisi' => 'Rusak Ringan / Plesteran Dinding Semi-Permanen (Beras CPP)', 'bobot_poin' => 10.00],
            ['id_kriteria' => 203, 'nama_indikator' => 'Kondisi Samping Kiri', 'sub_kondisi' => 'Kokoh / Plesteran Bata Permanen (Mandiri)', 'bobot_poin' => 0.00],

            // 3. Kondisi Samping Kanan (Maks 25 Poin)
            ['id_kriteria' => 301, 'nama_indikator' => 'Kondisi Samping Kanan', 'sub_kondisi' => 'Rusak Berat / Retak Parah / Miring (PKH)', 'bobot_poin' => 25.00],
            ['id_kriteria' => 302, 'nama_indikator' => 'Kondisi Samping Kanan', 'sub_kondisi' => 'Rusak Sedang / Papan Sederhana (BPNT)', 'bobot_poin' => 15.00],
            ['id_kriteria' => 304, 'nama_indikator' => 'Kondisi Samping Kanan', 'sub_kondisi' => 'Rusak Ringan / Semi-Permanen Cukup Baik (Beras CPP)', 'bobot_poin' => 10.00],
            ['id_kriteria' => 303, 'nama_indikator' => 'Kondisi Samping Kanan', 'sub_kondisi' => 'Kokoh / Plesteran Permanen (Mandiri)', 'bobot_poin' => 0.00],

            // 4. Kondisi Belakang Rumah (Maks 25 Poin)
            ['id_kriteria' => 401, 'nama_indikator' => 'Kondisi Belakang Rumah', 'sub_kondisi' => 'Rusak Berat / Lapuk / Terbuka (PKH)', 'bobot_poin' => 25.00],
            ['id_kriteria' => 402, 'nama_indikator' => 'Kondisi Belakang Rumah', 'sub_kondisi' => 'Rusak Sedang / Dinding Papan / Seng (BPNT)', 'bobot_poin' => 15.00],
            ['id_kriteria' => 404, 'nama_indikator' => 'Kondisi Belakang Rumah', 'sub_kondisi' => 'Rusak Ringan / Dinding Semi-Permanen Cukup Layak (Beras CPP)', 'bobot_poin' => 10.00],
            ['id_kriteria' => 403, 'nama_indikator' => 'Kondisi Belakang Rumah', 'sub_kondisi' => 'Kokoh / Plesteran Permanen (Mandiri)', 'bobot_poin' => 0.00],
        ];

        // Inisialisasi atau perbarui kriteria
        foreach ($kriteriaDefaults as $item) {
            \App\Models\KriteriaIndikator::updateOrCreate(
                ['id_kriteria' => $item['id_kriteria']],
                [
                    'nama_indikator' => $item['nama_indikator'],
                    'sub_kondisi' => $item['sub_kondisi'],
                    'bobot_poin' => $item['bobot_poin'],
                ]
            );
        }
    }
}
