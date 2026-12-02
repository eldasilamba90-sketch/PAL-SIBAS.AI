<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KriteriaIndikator;
use App\Models\ModelAi;
use App\Models\Training;
use App\Models\Faq;
use App\Models\RegulasiDesil;

class KriteriaPublikController extends Controller
{
    /**
     * Tampilkan Halaman Kriteria & Regulasi Bansos dengan Data Dinamis Database
     */
    public function index()
    {
        // 1. Ambil Semua Kriteria & Sub-Indikator dari Database
        $kriteriaList = KriteriaIndikator::orderBy('id_kriteria', 'asc')->get();
        $kriteriaGrouped = $kriteriaList->groupBy('nama_indikator');

        // 2. Ambil Model AI OLS yang Aktif
        $modelAktif = ModelAi::where('status_aktif', 'aktif')->first()
            ?? ModelAi::orderByDesc('tgl_pembuatan')->first();

        $activeTraining = $modelAktif ? Training::where('model_id', $modelAktif->id_model)->first() : null;
        if (!$activeTraining) {
            $activeTraining = Training::orderByDesc('tgl_training')->first();
        }

        // Koefisien OLS
        $b0 = $modelAktif ? (float)$modelAktif->konstanta : 0.0000;
        $koefJson = $modelAktif ? json_decode($modelAktif->koefisien, true) : [];
        $b1 = isset($koefJson['depan']) ? (float)$koefJson['depan'] : (isset($koefJson['dinding']) ? (float)$koefJson['dinding'] : 1.0000);
        $b2 = isset($koefJson['samping_kiri']) ? (float)$koefJson['samping_kiri'] : (isset($koefJson['lantai']) ? (float)$koefJson['lantai'] : 1.0000);
        $b3 = isset($koefJson['samping_kanan']) ? (float)$koefJson['samping_kanan'] : (isset($koefJson['ruang_tamu']) ? (float)$koefJson['ruang_tamu'] : 1.0000);
        $b4 = isset($koefJson['belakang']) ? (float)$koefJson['belakang'] : (isset($koefJson['listrik']) ? (float)$koefJson['listrik'] : 1.0000);

        $rSquared = $activeTraining->r_squared ?? ($modelAktif->akurasi_r_squared ?? 0.95);
        $akurasiPersen = round($rSquared * 100, 1);
        $persamaanModel = $activeTraining->persamaan_model ?? sprintf(
            "Y = %.4f + %.4f(X₁) + %.4f(X₂) + %.4f(X₃) + %.4f(X₄)",
            $b0, $b1, $b2, $b3, $b4
        );

        $faqs = Faq::where('status_aktif', true)->orderBy('urutan')->orderBy('id')->get();
        RegulasiDesil::firstOrCreate(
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
            ]
        );
        $regulasiDesilList = RegulasiDesil::where('status_aktif', true)->orderBy('urutan')->orderBy('id')->get();

        return view('pages.kriteria', compact(
            'kriteriaList',
            'kriteriaGrouped',
            'modelAktif',
            'activeTraining',
            'b0',
            'b1',
            'b2',
            'b3',
            'b4',
            'rSquared',
            'akurasiPersen',
            'persamaanModel',
            'faqs',
            'regulasiDesilList'
        ));
    }
}

