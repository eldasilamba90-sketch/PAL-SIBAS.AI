<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataRumah;
use App\Models\ModelAi;
use App\Models\Training;
use App\Models\KriteriaIndikator;
use App\Models\PrediksiBansos;
use App\Models\Faq;
use Illuminate\Support\Facades\Log;

class BerandaController extends Controller
{
    /**
     * Tampilkan Halaman Beranda PAL-SIBAS.AI dengan Data Dinamis dari Database
     */
    public function index()
    {
        // 1. Data Statistik Survei Lapangan Kelurahan Palanro
        $totalRumah = DataRumah::count();
        $totalRtlh = DataRumah::where('skor_ai', '>=', 75)
            ->orWhere('rekomendasi', 'like', '%RTLH%')
            ->orWhere('rekomendasi', 'like', '%BSPS%')
            ->count();

        $totalBansos = DataRumah::whereBetween('skor_ai', [25, 74.99])
            ->orWhere('rekomendasi', 'like', '%BPNT%')
            ->orWhere('rekomendasi', 'like', '%PKH%')
            ->count();

        $totalLayak = DataRumah::where('skor_ai', '<', 25)
            ->orWhere('rekomendasi', 'like', '%Mandiri%')
            ->orWhere('rekomendasi', 'like', '%Layak%')
            ->count();

        // 2. Ambil Model AI Regresi Linear (OLS) yang Aktif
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

        // 3. Kriteria Indikator untuk Widget Simulasi Interaktif
        $kriteriaList = KriteriaIndikator::orderBy('id_kriteria', 'asc')->get();
        $kriteriaGrouped = $kriteriaList->groupBy('nama_indikator');

        // 4. Daftar Wilayah Lingkungan Faktual di Kelurahan Palanro, Kec. Mallusetasi
        $lingkunganList = ['RW 01', 'RW 02', 'RW 03', 'RW 04'];

        // 5. Sampel Warga untuk Kartu Pratinjau
        $sampleWarga = DataRumah::orderByDesc('updated_at')->take(8)->get();

        // 6. Daftar FAQ Resmi untuk Section FAQ Publik
        $faqs = Faq::where('status_aktif', true)->orderBy('urutan')->orderBy('id')->get();

        return view('pages.beranda', compact(
            'totalRumah',
            'totalRtlh',
            'totalBansos',
            'totalLayak',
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
            'kriteriaList',
            'kriteriaGrouped',
            'lingkunganList',
            'sampleWarga',
            'faqs'
        ));
    }

    /**
     * Quick Simpan dari Widget Simulasi di Beranda
     */
    public function quickSimpan(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama' => ['required', 'string', 'max:150'],
                'nik' => ['required', 'string', 'min:16', 'max:20'],
                'lingkungan' => ['required', 'string', 'max:100'],
                'jumlah_jiwa' => ['nullable', 'numeric'],
                'depan_bobot' => ['nullable', 'numeric'],
                'samping_kiri_bobot' => ['nullable', 'numeric'],
                'samping_kanan_bobot' => ['nullable', 'numeric'],
                'belakang_bobot' => ['nullable', 'numeric'],
                'dinding_bobot' => ['nullable', 'numeric'],
                'lantai_bobot' => ['nullable', 'numeric'],
                'ruang_tamu_bobot' => ['nullable', 'numeric'],
                'listrik_bobot' => ['nullable', 'numeric'],
            ]);

            // Model Aktif
            $model = ModelAi::where('status_aktif', 'aktif')->first()
                ?? ModelAi::orderByDesc('tgl_pembuatan')->first();

            $b0 = $model ? (float)$model->konstanta : 0.0000;
            $koef = $model ? json_decode($model->koefisien, true) : [];
            $b1 = isset($koef['depan']) ? (float)$koef['depan'] : (isset($koef['dinding']) ? (float)$koef['dinding'] : 1.0000);
            $b2 = isset($koef['samping_kiri']) ? (float)$koef['samping_kiri'] : (isset($koef['lantai']) ? (float)$koef['lantai'] : 1.0000);
            $b3 = isset($koef['samping_kanan']) ? (float)$koef['samping_kanan'] : (isset($koef['ruang_tamu']) ? (float)$koef['ruang_tamu'] : 1.0000);
            $b4 = isset($koef['belakang']) ? (float)$koef['belakang'] : (isset($koef['listrik']) ? (float)$koef['listrik'] : 1.0000);

            $x1 = (float)($request->input('depan_bobot') ?? $request->input('dinding_bobot') ?? 0);
            $x2 = (float)($request->input('samping_kiri_bobot') ?? $request->input('lantai_bobot') ?? 0);
            $x3 = (float)($request->input('samping_kanan_bobot') ?? $request->input('ruang_tamu_bobot') ?? 0);
            $x4 = (float)($request->input('belakang_bobot') ?? $request->input('listrik_bobot') ?? 0);

            $rawY = $b0 + ($b1 * $x1) + ($b2 * $x2) + ($b3 * $x3) + ($b4 * $x4);
            $totalSkor = min(100.0, max(0.0, round($rawY, 2)));

            if ($totalSkor >= 75) {
                $statusKelayakan = 'Layak Bantuan Sosial (Desil 1)';
                $rekomendasi = 'Desil 1: Program Keluarga Harapan (PKH)';
            } elseif ($totalSkor >= 50) {
                $statusKelayakan = 'Layak Bantuan Sosial (Desil 2)';
                $rekomendasi = 'Desil 2: Bansos Pangan BPNT';
            } elseif ($totalSkor >= 25) {
                $statusKelayakan = 'Layak Bantuan Sosial (Desil 3)';
                $rekomendasi = 'Desil 3: Bantuan Beras CPP';
            } else {
                $statusKelayakan = 'Mandiri / Desil 4 (Tidak Layak)';
                $rekomendasi = 'Desil 4: Hunian Mandiri / Layak';
            }

            $nik = !empty($validated['nik']) ? $validated['nik'] : ('731102' . date('dmy') . rand(1000, 9999));
            $jumlahJiwa = !empty($validated['jumlah_jiwa']) ? (int)$validated['jumlah_jiwa'] : 4;

            $dataRumah = DataRumah::create([
                'nama' => $validated['nama'],
                'nik' => $nik,
                'no_kk' => '731102' . date('dmy') . '0001',
                'lingkungan' => $validated['lingkungan'],
                'jumlah_jiwa' => $jumlahJiwa,
                'dinding' => "Depan (+{$x1} Poin)",
                'dinding_bobot' => $x1,
                'lantai' => "Samping Kiri (+{$x2} Poin)",
                'lantai_bobot' => $x2,
                'ruang_tamu' => "Samping Kanan (+{$x3} Poin)",
                'ruang_tamu_bobot' => $x3,
                'listrik' => "Belakang (+{$x4} Poin)",
                'listrik_bobot' => $x4,
                'skor_ai' => $totalSkor,
                'rekomendasi' => $rekomendasi,
                'status_muskel' => 'Verifikasi Lapangan',
                'catatan' => 'Hasil simulasi cepat widget beranda PAL-SIBAS.AI',
            ]);

            return response()->json([
                'success' => true,
                'message' => "Simulasi untuk {$validated['nama']} berhasil disimpan ke database!",
                'data' => [
                    'id' => $dataRumah->id,
                    'nama' => $dataRumah->nama,
                    'lingkungan' => $dataRumah->lingkungan,
                    'skor_ai' => $totalSkor,
                    'rekomendasi' => $rekomendasi,
                    'status_kelayakan' => $statusKelayakan,
                ]
            ]);

        } catch (\Throwable $e) {
            Log::error('Gagal quick simpan beranda: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan: ' . $e->getMessage()
            ], 500);
        }
    }
}
