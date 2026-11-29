<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Faq;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            [
                'id' => 1,
                'kategori' => 'ai',
                'nama_kategori' => 'Model Prediksi AI',
                'pertanyaan' => 'Bagaimana cara kerja model AI PAL-SIBAS v2.4 dalam menentukan kelayakan bansos?',
                'jawaban' => "<p>PAL-SIBAS.AI memanfaatkan model klasifikasi cerdas yang dilatih menggunakan data empiris survei faktual warga Kelurahan Palanro. Evaluasi dilakukan secara terstandarisasi berdasarkan 4 indikator fisik hunian:</p><ul class=\"list-disc pl-5 space-y-1.5 text-slate-700\"><li><strong>Tampak Depan Rumah:</strong> Anyaman bambu/kayu lapuk, kayu semi-permanen, hingga tembok kokoh.</li><li><strong>Kondisi Samping Kiri:</strong> Dinding papan seng lapuk, semi-permanen, hingga bata permanen.</li><li><strong>Kondisi Samping Kanan:</strong> Retak berisiko, dinding papan kayu, hingga plesteran permanen.</li><li><strong>Kondisi Belakang Rumah:</strong> Terbuka/lapuk, dinding papan, hingga plesteran tertutup rapi.</li></ul><p>Seluruh penilaian dilakukan secara objektif tanpa campur tangan subyektif untuk menjamin keadilan bagi seluruh calon penerima bantuan.</p>",
                'dasar_regulasi' => 'Permensos RI No. 146/HUK/2013 & SOP Evaluasi Kemiskinan Kelurahan Palanro',
                'urutan' => 1,
                'status_aktif' => true,
            ],
            [
                'id' => 2,
                'kategori' => 'kriteria',
                'nama_kategori' => 'Kriteria Bansos',
                'pertanyaan' => 'Apa perbedaan kriteria antara program Beras CPP, BPNT, dan PKH?',
                'jawaban' => "<div class=\"rounded-xl bg-rose-50 border border-rose-200 p-3 mb-2\"><h4 class=\"font-bold text-rose-900 text-xs\">1. Bantuan Pangan Beras CPP:</h4><p class=\"text-xs text-rose-800 mt-1 leading-relaxed\">Bantuan pangan Cadangan Pangan Pemerintah (CPP) berupa alokasi beras 10 kg per bulan yang diutamakan bagi keluarga sasaran Desil 1 dengan tingkat kerentanan fisik hunian dan sosial tertinggi.</p></div><div class=\"rounded-xl bg-amber-50 border border-amber-200 p-3 mb-2\"><h4 class=\"font-bold text-amber-900 text-xs\">2. BPNT (Bantuan Pangan Non-Tunai / Sembako):</h4><p class=\"text-xs text-amber-800 mt-1 leading-relaxed\">Ditujukan bagi keluarga rentan berpenghasilan rendah pada kategori desil menengah ke bawah guna pemenuhan gizi pokok pangan berupa beras, telur, dan bahan pangan pokok per bulan.</p></div><div class=\"rounded-xl bg-blue-50 border border-blue-200 p-3\"><h4 class=\"font-bold text-blue-900 text-xs\">3. PKH (Program Keluarga Harapan):</h4><p class=\"text-xs text-blue-800 mt-1 leading-relaxed\">Bantuan tunai bersyarat bagi keluarga rentan yang memiliki komponen pendidikan (anak sekolah SD-SMA), kesehatan (ibu hamil/balita), atau kesejahteraan sosial (lansia usia 60 tahun ke atas / disabilitas berat).</p></div>",
                'dasar_regulasi' => 'Perpres No. 125/2022 (Beras CPP) & Petunjuk Teknis Bansos Kemensos RI',
                'urutan' => 2,
                'status_aktif' => true,
            ],
            [
                'id' => 3,
                'kategori' => 'prosedur',
                'nama_kategori' => 'Prosedur Palanro',
                'pertanyaan' => 'Apakah hasil prediksi AI bersifat mutlak atau tetap memerlukan verifikasi kelurahan?',
                'jawaban' => "<p><strong>Tidak mutlak langsung menjadi SK.</strong> PAL-SIBAS.AI berfungsi sebagai <em>Decision Support System</em> (Sistem Pendukung Keputusan) yang menyusun prioritas urutan kelayakan secara objektif dan transparan.</p><p>Penetapan akhir penerima bantuan tetap wajib melalui tahapan berjenjang:</p><ol class=\"list-decimal pl-5 space-y-1 text-slate-700\"><li><strong>Musyawarah Kelurahan (Muskel) Palanro</strong> bersama Lurah, 5 Kepala Lingkungan (Palanro, Jalange, Lakessi, Pude, Botto-Botto), Babinsa, dan Bhabinkamtibmas.</li><li><strong>Verifikasi faktual lapangan</strong> oleh tim enumerator Dinas Sosial Kabupaten Barru.</li><li><strong>Pengesahan SK Bupati Barru</strong> dan pendaftaran ke DTKS Kemensos RI.</li></ol><p>Hal ini memastikan bahwa teknologi AI bekerja menguatkan transparansi tanpa mengabaikan aspek keadilan sosial kemasyarakatan.</p>",
                'dasar_regulasi' => 'Permensos No. 3 Tahun 2021 tentang Pengelolaan DTKS & SK Lurah Palanro',
                'urutan' => 3,
                'status_aktif' => true,
            ],
            [
                'id' => 4,
                'kategori' => 'kriteria',
                'nama_kategori' => 'Kriteria Bansos',
                'pertanyaan' => 'Mengapa kapasitas daya listrik (450 VA vs 900 VA) mempengaruhi prioritas kelayakan?',
                'jawaban' => "<p>Sesuai standar evaluasi kemiskinan terpadu Kementerian Sosial RI, kapasitas listrik merefleksikan tingkat daya beli dan ketahanan ekonomi keluarga:</p><ul class=\"list-disc pl-5 space-y-1.5 text-slate-700\"><li><strong>Daya 450 VA Bersubsidi / Menumpang Tetangga:</strong> Kategori sangat rentan dengan konsumsi listrik minimal, masuk dalam kelompok prioritas utama program bantuan sosial.</li><li><strong>Daya 900 VA Bersubsidi:</strong> Kategori rentan menengah dengan penggunaan energi dasar untuk kebutuhan rumah tangga sederhana.</li><li><strong>Daya di Atas 900 VA Non-Subsidi:</strong> Menunjukkan kemampuan ekonomi mandiri dalam pemenuhan tagihan listrik reguler tanpa alokasi subsidi khusus.</li></ul>",
                'dasar_regulasi' => 'Pedoman Validasi Kemiskinan Terpadu Badan Kebijakan Fiskal & Kemensos RI',
                'urutan' => 4,
                'status_aktif' => true,
            ],
            [
                'id' => 5,
                'kategori' => 'prosedur',
                'nama_kategori' => 'Prosedur Palanro',
                'pertanyaan' => 'Bagaimana jika rumah warga belum tercatat dalam database survei PAL-SIBAS.AI?',
                'jawaban' => "<p>Warga atau kepala keluarga dapat melapor ke Kepala Lingkungan masing-masing (<strong>RW 01, RW 02, RW 03, RW 04</strong>) atau langsung mendatangi Kantor Kelurahan Palanro dengan membawa berkas:</p><ol class=\"list-decimal pl-5 space-y-1 text-slate-700\"><li>Fotokopi Kartu Tanda Penduduk (KTP) Kepala Keluarga dan pasangan.</li><li>Fotokopi Kartu Keluarga (KK) yang berdomisili sah di Kelurahan Palanro.</li><li>Foto kondisi fisik 4 sisi rumah (tampak depan, samping kiri, samping kanan, dan belakang).</li></ol><p>Admin kelurahan akan menjadwalkan kunjungan verifikasi lapangan langsung ke lokasi rumah untuk dimasukkan ke dalam sistem database PAL-SIBAS.AI.</p>",
                'dasar_regulasi' => 'Standar Pelayanan Publik Kantor Kelurahan Palanro, Mallusetasi',
                'urutan' => 5,
                'status_aktif' => true,
            ],
            [
                'id' => 6,
                'kategori' => 'kriteria',
                'nama_kategori' => 'Kriteria Bansos',
                'pertanyaan' => 'Apakah warga yang menumpang di atas tanah kerabat berhak atas bantuan Beras CPP?',
                'jawaban' => "<p>Untuk bantuan pangan pokok seperti <strong>Beras CPP, BPNT (sembako), dan PKH (uang tunai bersyarat)</strong>, status kepemilikan tanah tidak membatalkan hak penerimaan sepanjang keluarga berdomisili sah di Kelurahan Palanro dan memenuhi indikator desil kemiskinan.</p>",
                'dasar_regulasi' => 'Juknis Cadangan Pangan Pemerintah & Kemensos RI',
                'urutan' => 6,
                'status_aktif' => true,
            ],
            [
                'id' => 7,
                'kategori' => 'ai',
                'nama_kategori' => 'Keamanan & Privasi',
                'pertanyaan' => 'Apakah data survei dan NIK warga aman dari penyalahgunaan?',
                'jawaban' => "<p><strong>Ya, keamanan dan privasi data warga dijamin penuh.</strong> Sistem PAL-SIBAS.AI menerapkan protokol perlindungan data ketat sesuai ketentuan UU Perlindungan Data Pribadi (UU No. 27 Tahun 2022).</p><p>Nomor Induk Kependudukan (NIK) pada seluruh tabel publik disamarkan secara otomatis (<em>data masking</em> seperti <code>731102********01</code>).</p><p>Data utuh kependudukan hanya dapat diakses melalui portal terenkripsi oleh staf administrator Kelurahan Palanro yang memiliki kewenangan dinas resmi.</p>",
                'dasar_regulasi' => 'Undang-Undang No. 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP)',
                'urutan' => 7,
                'status_aktif' => true,
            ],
            [
                'id' => 8,
                'kategori' => 'prosedur',
                'nama_kategori' => 'Prosedur Palanro',
                'pertanyaan' => 'Bagaimana cara mengajukan sanggahan jika merasa hasil evaluasi tidak sesuai?',
                'jawaban' => "<p>Pemerintah Kelurahan Palanro menyediakan masa sanggah publik selama <strong>14 hari kalender</strong> setelah hasil evaluasi awal diumumkan.</p><p>Warga dapat mengajukan permohonan sanggahan tertulis ke Kantor Kelurahan Palanro dengan melampirkan bukti perubahan kondisi riil, seperti:</p><ul class=\"list-disc pl-5 space-y-1 text-slate-700\"><li>Kerusakan baru akibat cuaca ekstrem/bencana alam.</li><li>Perubahan tanggungan keluarga (lansia sakit, anak putus sekolah).</li><li>Kehilangan mata pencaharian utama kepala keluarga.</li></ul><p>Tim verifikasi lapangan akan melakukan peninjauan ulang dan mengoreksi data sebelum penetapan daftar final.</p>",
                'dasar_regulasi' => 'SOP Penanganan Pengaduan Bansos Kelurahan Palanro & Dinsos Kab. Barru',
                'urutan' => 8,
                'status_aktif' => true,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(
                ['id' => $faq['id']],
                $faq
            );
        }
    }
}

