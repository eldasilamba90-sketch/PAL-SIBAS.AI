<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KriteriaIndikator;
use App\Models\ModelAi;
use App\Models\Training;
use App\Models\DataRumah;
use App\Models\RumahWarga;
use App\Models\PrediksiBansos;
use Illuminate\Support\Facades\Storage;

class PrediksiPublikController extends Controller
{
    /**
     * Tampilkan Halaman Form Prediksi Bansos AI dengan data dinamis database
     */
    public function index()
    {
        // 1. Ambil kriteria & indikator fisik dari database
        $kriteriaList = KriteriaIndikator::orderBy('id_kriteria', 'asc')->get();
        $kriteriaGrouped = $kriteriaList->groupBy('nama_indikator');

        // 2. Ambil model AI Regresi Linear (OLS) yang aktif dari database
        $modelAktif = ModelAi::where('status_aktif', 'aktif')->first()
            ?? ModelAi::orderByDesc('tgl_pembuatan')->first();

        $activeTraining = $modelAktif ? Training::where('model_id', $modelAktif->id_model)->first() : null;
        if (!$activeTraining) {
            $activeTraining = Training::orderByDesc('tgl_training')->first();
        }

        // Koefisien OLS dari model aktif
        $b0 = $modelAktif ? (float)$modelAktif->konstanta : 0.0000;
        $koefJson = $modelAktif ? json_decode($modelAktif->koefisien, true) : [];
        $b1 = isset($koefJson['depan']) ? (float)$koefJson['depan'] : (isset($koefJson['dinding']) ? (float)$koefJson['dinding'] : 1.0000);
        $b2 = isset($koefJson['samping_kiri']) ? (float)$koefJson['samping_kiri'] : (isset($koefJson['lantai']) ? (float)$koefJson['lantai'] : 1.0000);
        $b3 = isset($koefJson['samping_kanan']) ? (float)$koefJson['samping_kanan'] : (isset($koefJson['ruang_tamu']) ? (float)$koefJson['ruang_tamu'] : 1.0000);
        $b4 = isset($koefJson['belakang']) ? (float)$koefJson['belakang'] : (isset($koefJson['listrik']) ? (float)$koefJson['listrik'] : 1.0000);

        $persamaanModel = $activeTraining->persamaan_model ?? sprintf(
            "Y = %.4f + %.4f(X₁) + %.4f(X₂) + %.4f(X₃) + %.4f(X₄)",
            $b0, $b1, $b2, $b3, $b4
        );

        $akurasiModel = $activeTraining->akurasi_hasil ?? ($modelAktif->akurasi_r_squared ?? 0.95);
        $rSquared = $activeTraining->r_squared ?? ($modelAktif->akurasi_r_squared ?? 0.95);

        $yoloWeightsExists = file_exists(storage_path('app/models/yolo11n_palanro_best.pt'))
            || file_exists(storage_path('app/models/best.pt'));
        $visionModelActive = $yoloWeightsExists ? 'YOLO11n-cls (best.pt)' : 'YOLOv8s-worldv2';

        // 3. Wilayah Kelurahan Palanro (4 RW Resmi)
        $lingkunganList = [
            'RW 01',
            'RW 02',
            'RW 03',
            'RW 04',
        ];

        // 4. Ambil contoh warga dari database untuk preset simulasi
        $contohWarga = DataRumah::orderBy('id', 'asc')->take(4)->get();
        if ($contohWarga->isEmpty()) {
            $contohWarga = RumahWarga::orderBy('id_rumah', 'asc')->take(4)->get();
        }

        // 5. Data profil pengguna yang sedang login (terkoneksi sesi autentikasi)
        $userProfile = [
            'is_logged_in' => auth()->check(),
            'nama' => '',
            'nik' => '',
            'no_kk' => '',
            'lingkungan' => 'Palanro',
            'jumlah_jiwa' => 4,
            'role' => '',
            'existing_prediksi' => null,
            'existing_rumah' => null,
        ];

        if (auth()->check()) {
            $user = auth()->user();
            $userProfile['role'] = $user->role ?? 'warga';
            $userProfile['nama'] = $user->nama_lengkap ?? $user->name ?? '';

            // Cari keterkaitan di DataRumah berdasarkan nama pengguna
            $warga = DataRumah::where('nama', $userProfile['nama'])
                ->orWhere('nama', 'like', '%' . $userProfile['nama'] . '%')
                ->first();

            if ($warga) {
                $userProfile['existing_rumah'] = $warga;
                $userProfile['nama'] = $warga->nama ?: $userProfile['nama'];
                $userProfile['nik'] = $warga->nik ?? '';
                $userProfile['no_kk'] = $warga->no_kk ?? '';
                $userProfile['lingkungan'] = $warga->lingkungan ?? 'Palanro';
                $userProfile['jumlah_jiwa'] = $warga->jumlah_jiwa ?? 4;
            } else {
                $rw = RumahWarga::where('user_id', $user->id_user ?? $user->id)->first();
                if ($rw) {
                    $userProfile['nama'] = $rw->nama_kepala_keluarga ?: $userProfile['nama'];
                }
            }

            // Ambil riwayat prediksi terakhir pengguna ini jika ada
            $lastPred = PrediksiBansos::where('user_id', $user->id_user ?? $user->id)
                ->orWhere('nama_warga', $userProfile['nama'])
                ->latest('tgl_analisa')
                ->first();

            if ($lastPred) {
                $userProfile['existing_prediksi'] = $lastPred;
                if (!$userProfile['nama']) $userProfile['nama'] = $lastPred->nama_warga;
                if (!$userProfile['lingkungan'] || $userProfile['lingkungan'] === 'Palanro') {
                    $userProfile['lingkungan'] = $lastPred->lingkungan ?: 'Palanro';
                }
            }
        }

        // Prioritaskan prediksi terakhir yang baru disimpan pada sesi browser ini (untuk tamu maupun admin)
        if (session()->has('last_prediksi_id')) {
            $sessionPred = PrediksiBansos::find(session('last_prediksi_id'));
            if ($sessionPred) {
                $userProfile['existing_prediksi'] = $sessionPred;
            }
        }

        return view('pages.prediksi', compact(
            'kriteriaList',
            'kriteriaGrouped',
            'modelAktif',
            'activeTraining',
            'b0',
            'b1',
            'b2',
            'b3',
            'b4',
            'persamaanModel',
            'akurasiModel',
            'rSquared',
            'visionModelActive',
            'yoloWeightsExists',
            'lingkunganList',
            'contohWarga',
            'userProfile'
        ));
    }

    /**
     * Simpan hasil prediksi bansos AI ke database (prediksi_bansos & data_rumahs)
     */
    public function simpan(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama_warga' => ['required', 'string', 'max:150'],
                'nik' => ['required', 'string', 'max:30'],
                'no_kk' => ['nullable', 'string', 'max:30'],
                'lingkungan' => ['required', 'string', 'max:100'],
                'rt' => ['nullable', 'string', 'max:10'],
                'rw' => ['nullable', 'string', 'max:10'],
                'jumlah_jiwa' => ['required', 'integer', 'min:1', 'max:20'],
                'x1_dinding' => ['nullable', 'numeric'],
                'x2_lantai' => ['nullable', 'numeric'],
                'x3_ruang_tamu' => ['nullable', 'numeric'],
                'x4_listrik' => ['nullable', 'numeric'],
                'x1_depan' => ['nullable', 'numeric'],
                'x2_samping_kiri' => ['nullable', 'numeric'],
                'x3_samping_kanan' => ['nullable', 'numeric'],
                'x4_belakang' => ['nullable', 'numeric'],
                'label_dinding' => ['nullable', 'string'],
                'label_lantai' => ['nullable', 'string'],
                'label_ruang' => ['nullable', 'string'],
                'label_listrik' => ['nullable', 'string'],
                'catatan' => ['nullable', 'string'],
                'foto_analisa' => ['nullable'],
            ]);

            // Upload foto jika disertakan (mendukung file tunggal atau array multi-foto)
            $fotoPath = null;
            if ($request->hasFile('foto_analisa')) {
                $f = $request->file('foto_analisa');
                if (is_array($f) && count($f) > 0 && $f[0]->isValid()) {
                    $fotoPath = $f[0]->store('prediksi_fotos', 'public');
                } elseif (!is_array($f) && $f->isValid()) {
                    $fotoPath = $f->store('prediksi_fotos', 'public');
                }
            } elseif ($request->hasFile('fotos')) {
                $f = $request->file('fotos');
                if (is_array($f) && count($f) > 0 && $f[0]->isValid()) {
                    $fotoPath = $f[0]->store('prediksi_fotos', 'public');
                } elseif (!is_array($f) && $f->isValid()) {
                    $fotoPath = $f->store('prediksi_fotos', 'public');
                }
            }

            // Ambil Model AI OLS aktif
            $model = ModelAi::where('status_aktif', 'aktif')->first()
                ?? ModelAi::orderByDesc('tgl_pembuatan')->first();

        $b0 = $model ? (float)$model->konstanta : 0.0000;
        $koef = $model ? json_decode($model->koefisien, true) : [];
        $b1 = isset($koef['depan']) ? (float)$koef['depan'] : (isset($koef['dinding']) ? (float)$koef['dinding'] : 1.0000);
        $b2 = isset($koef['samping_kiri']) ? (float)$koef['samping_kiri'] : (isset($koef['lantai']) ? (float)$koef['lantai'] : 1.0000);
        $b3 = isset($koef['samping_kanan']) ? (float)$koef['samping_kanan'] : (isset($koef['ruang_tamu']) ? (float)$koef['ruang_tamu'] : 1.0000);
        $b4 = isset($koef['belakang']) ? (float)$koef['belakang'] : (isset($koef['listrik']) ? (float)$koef['listrik'] : 1.0000);

        $x1 = (float)($request->input('x1_depan') ?? $request->input('x1_dinding') ?? 0);
        $x2 = (float)($request->input('x2_samping_kiri') ?? $request->input('x2_lantai') ?? 0);
        $x3 = (float)($request->input('x3_samping_kanan') ?? $request->input('x3_ruang_tamu') ?? 0);
        $x4 = (float)($request->input('x4_belakang') ?? $request->input('x4_listrik') ?? 0);
        $assessedSides = max(1, min(4, (int)($request->input('assessed_sides') ?? 4)));

        // Persamaan Regresi Linear OLS: Y = b0 + (b1X1 + b2X2 + b3X3 + b4X4) * (4 / assessedSides)
        $linearSum = ($b1 * $x1) + ($b2 * $x2) + ($b3 * $x3) + ($b4 * $x4);
        $hasilY = $b0 + ($linearSum * (4.0 / $assessedSides));
        $totalSkor = min(100.0, max(0.0, round($hasilY, 2)));

        if ($totalSkor >= 75) {
            $statusKelayakan = 'Layak Bantuan Sosial (Desil 1)';
            $rekomendasi = 'Desil 1: Program Keluarga Harapan (PKH)';
            $badgeColor = 'rose';
        } elseif ($totalSkor >= 50) {
            $statusKelayakan = 'Layak Bantuan Sosial (Desil 2)';
            $rekomendasi = 'Desil 2: Bansos Pangan BPNT';
            $badgeColor = 'amber';
        } elseif ($totalSkor >= 25) {
            $statusKelayakan = 'Layak Bantuan Sosial (Desil 3)';
            $rekomendasi = 'Desil 3: Bantuan Beras CPP';
            $badgeColor = 'blue';
        } else {
            $statusKelayakan = 'Mandiri / Desil 4 (Tidak Layak)';
            $rekomendasi = 'Desil 4: Hunian Mandiri / Layak';
            $badgeColor = 'emerald';
        }

        $formulaStr = sprintf(
            "Y = %.4f + %.4f(%.0f) + %.4f(%.0f) + %.4f(%.0f) + %.4f(%.0f) = %.2f",
            $b0, $b1, $x1, $b2, $x2, $b3, $x3, $b4, $x4, $totalSkor
        );

        $idPrediksi = (int)(date('ymdHis') . rand(10, 99));

        // 1. Simpan ke tabel prediksi_bansos
        $prediksi = PrediksiBansos::create([
            'id_prediksi' => $idPrediksi,
            'user_id' => auth()->id() ?? 1,
            'model_id' => $model?->id_model,
            'tgl_analisa' => now(),
            'nama_warga' => $validated['nama_warga'],
            'foto_analisa' => $fotoPath,
            'catatan_analisa' => $validated['catatan'] ?? "Hasil inferensi algoritma regresi linear OLS untuk {$validated['nama_warga']} ({$validated['lingkungan']}).",
            'x1_dinding' => $x1,
            'x2_lantai' => $x2,
            'x3_ruang_tamu' => $x3,
            'x4_listrik' => $x4,
            'nilai_konstanta' => round($b0, 4),
            'hasil_regresi_y' => round($hasilY, 4),
            'persamaan_diterapkan' => $formulaStr,
            'nilai_residual' => 0.0,
            'total_skor' => $totalSkor,
            'status_kelayakan' => $statusKelayakan,
            'rekomendasi_program' => $rekomendasi,
        ]);

        session(['last_prediksi_id' => $prediksi->id_prediksi]);

        // 2. Simpan atau perbarui di DataRumah agar muncul pada basis data warga
        $lingkunganRwMap = [
            'RW 01' => '01',
            'RW 02' => '02',
            'RW 03' => '03',
            'RW 04' => '04',
        ];
        $selectedLingk = $validated['lingkungan'];
        $defaultRw = $lingkunganRwMap[$selectedLingk] ?? '01';
        $vRt = $request->filled('rt') ? str_pad($request->input('rt'), 2, '0', STR_PAD_LEFT) : '01';
        $vRw = $request->filled('rw') ? str_pad($request->input('rw'), 2, '0', STR_PAD_LEFT) : $defaultRw;

        $dataRumahFields = [
            'nama' => $validated['nama_warga'],
            'no_kk' => $validated['no_kk'] ?? null,
            'lingkungan' => $selectedLingk,
            'rt' => $vRt,
            'rw' => $vRw,
            'jumlah_jiwa' => $validated['jumlah_jiwa'],
            'dinding' => $validated['label_dinding'] ?? "Dinding",
            'dinding_bobot' => (int)$x1,
            'lantai' => $validated['label_lantai'] ?? "Lantai",
            'lantai_bobot' => (int)$x2,
            'ruang_tamu' => $validated['label_ruang'] ?? "Ruang Tamu",
            'ruang_tamu_bobot' => (int)$x3,
            'listrik' => $validated['label_listrik'] ?? "Listrik",
            'listrik_bobot' => (int)$x4,
            'skor_ai' => (int)$totalSkor,
            'rekomendasi' => $rekomendasi,
            'status_muskel' => 'Verifikasi Lapangan',
            'catatan' => $validated['catatan'] ?? 'Data hasil asesmen prediksi AI mandiri.',
        ];

        if ($fotoPath) {
            $dataRumahFields['foto_ktp'] = $fotoPath;
        }

        DataRumah::updateOrCreate(
            ['nik' => $validated['nik']],
            $dataRumahFields
        );

        return response()->json([
            'success' => true,
            'message' => "Prediksi AI berhasil disimpan ke database: {$rekomendasi} (Tingkat Kelayakan {$totalSkor}%)",
            'data' => [
                'id_prediksi' => $prediksi->id_prediksi,
                'nama_warga' => $prediksi->nama_warga,
                'nik' => $validated['nik'],
                'lingkungan' => $validated['lingkungan'],
                'total_skor' => $totalSkor,
                'hasil_regresi_y' => round($hasilY, 2),
                'status_kelayakan' => $statusKelayakan,
                'rekomendasi_program' => $rekomendasi,
                'persamaan_diterapkan' => $formulaStr,
                'badge_color' => $badgeColor,
                'foto_url' => $fotoPath ? asset('storage/' . $fotoPath) : null,
            ]
        ]);
    } catch (\Illuminate\Validation\ValidationException $ve) {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal: ' . implode(', ', \Illuminate\Support\Arr::flatten($ve->errors())),
            'errors' => $ve->errors()
        ], 422);
    } catch (\Throwable $e) {
        \Illuminate\Support\Facades\Log::error('Gagal simpan prediksi: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Gagal menyimpan ke database: ' . $e->getMessage()
        ], 500);
    }
}

    /**
     * Ekstraksi Fitur Citra Fisik Hunian menggunakan Model 1 Vision (YOLO11n-cls best.pt / YOLOv8s-worldv2)
     * Mendukung input multi-foto 1-4 sisi rumah (Depan, Samping Kiri, Samping Kanan, Belakang).
     */
    public function ekstrakFoto(Request $request)
    {
        try {
            $visionMode = in_array($request->input('vision_mode'), ['auto', 'yolo11n-cls', 'yolov8s-worldv2'], true)
                ? $request->input('vision_mode')
                : 'auto';

            $files = [];
            if ($request->hasFile('fotos')) {
                $rawFiles = $request->file('fotos');
                $files = is_array($rawFiles) ? $rawFiles : [$rawFiles];
            } elseif ($request->hasFile('foto')) {
                $files = [$request->file('foto')];
            }

            if (empty($files)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Silakan pilih setidaknya satu foto fisik hunian.'
                ], 422);
            }

            // Batasi maksimal 12 foto (maks. 3 foto per sisi: Depan, Samping Kiri, Samping Kanan, Belakang)
            $files = array_slice($files, 0, 12);

            $storedPaths = [];
            $fullPaths = [];
            $fileNames = [];
            $photoUrls = [];

            foreach ($files as $file) {
                if (!$file || !$file->isValid()) continue;
                $originalName = $file->getClientOriginalName();
                $storedPath = $file->store('prediksi_fotos', 'public');
                $fullPath = storage_path('app/public/' . $storedPath);

                $storedPaths[] = $storedPath;
                $fullPaths[] = $fullPath;
                $fileNames[] = $originalName;
                $photoUrls[] = asset('storage/' . $storedPath);
            }

            if (empty($fullPaths)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Berkas foto tidak valid atau gagal diunggah.'
                ], 422);
            }

            $pythonPath = env('PYTHON_BINARY');
            if (empty($pythonPath)) {
                if (PHP_OS_FAMILY === 'Windows') {
                    $pythonPath = file_exists('C:\\Program Files\\Python313\\python.exe') ? 'C:\\Program Files\\Python313\\python.exe' : 'py -3.13';
                } else {
                    $pythonPath = 'python3';
                }
            }

            $scriptPath = base_path('scripts/extract_housing_features.py');

            $escapedPaths = array_map(function($p) {
                return '"' . addslashes($p) . '"';
            }, $fullPaths);
            $cmd = '"' . $pythonPath . '" "' . $scriptPath . '" --vision ' . escapeshellarg($visionMode) . ' ' . implode(' ', $escapedPaths) . ' 2>&1';
            $output = function_exists('shell_exec') ? @shell_exec($cmd) : null;
            $lines = array_values(array_filter(array_map('trim', explode("\n", (string) $output))));
            $jsonLine = end($lines) ?: '';
            $result = json_decode($jsonLine, true);

            // Fallback ke analisis citra PHP GD jika Python/OpenCV belum terpasang di server hosting
            if (!$result || (isset($result['success']) && $result['success'] === false && isset($result['error']))) {
                $result = $this->analyzeHousingWithPhpGd($fullPaths, $fileNames);
            }

            if (!$result) {
                return response()->json([
                    'success' => false,
                    'is_house' => false,
                    'message' => 'Gagal memproses ekstraksi citra foto hunian.',
                    'error' => 'Gagal memproses ekstraksi citra Model 1 (Vision): ' . ($output ?: 'Output kosong.'),
                    'raw_output' => $output
                ], 500);
            }

            $modelAktif = ModelAi::where('status_aktif', 'aktif')->first()
                ?? ModelAi::orderByDesc('tgl_pembuatan')->first();

            $result['foto_urls'] = $photoUrls;
            $result['foto_url'] = $photoUrls[0] ?? null;
            $result['foto_paths'] = $storedPaths;
            $result['foto_path'] = $storedPaths[0] ?? null;
            $result['file_names'] = $fileNames;
            $result['file_name'] = $fileNames[0] ?? '';
            $result['vision_model'] = 'Verifikasi Citra Hunian';
            $result['scoring_model'] = 'Penilaian Kelayakan Standar Kelurahan';

            // Validasi 1: Jika terdeteksi foto dari rumah yang berbeda dalam 1 sesi pengujian
            if (isset($result['different_house_detected']) && $result['different_house_detected']) {
                $result['success'] = false;
                $result['is_same_house'] = false;
                $result['message'] = $result['validation_message'] ?? 'Peringatan: Terdeteksi foto dari rumah yang berbeda! Satu sesi prediksi hanya diperuntukkan untuk 1 objek rumah yang sama.';
                return response()->json($result, 422);
            }

            // Validasi 2: Jika citra teridentifikasi bukan foto fisik rumah, tolak deteksi (HTTP 422) dengan pesan ramah awam
            if (isset($result['is_house']) && !$result['is_house']) {
                $result['success'] = false;
                $result['message'] = $result['validation_message'] ?? 'Foto yang Anda unggah terdeteksi bukan foto fisik bangunan rumah warga. Mohon unggah foto fisik bangunan rumah yang tampak jelas.';
                return response()->json($result, 422);
            }

            return response()->json($result);

        } catch (\Illuminate\Validation\ValidationException $ve) {
            return response()->json([
                'success' => false,
                'message' => 'Berkas tidak valid: ' . implode(', ', \Illuminate\Support\Arr::flatten($ve->errors()))
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem saat ekstraksi citra: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Fallback analisis citra fisik hunian menggunakan ekstensi PHP GD
     * saat lingkungan Python/OpenCV tidak tersedia pada shared hosting.
     */
    private function analyzeHousingWithPhpGd(array $fullPaths, array $fileNames): ?array
    {
        if (!function_exists('imagecreatefromstring')) {
            return null;
        }

        $labelsMap = [
            'depan' => [
                25 => 'Desil 1: Rusak Berat / Kayu Lapuk / Bambu (PKH)',
                15 => 'Desil 2: Rusak Sedang / Papan Kayu (BPNT)',
                10 => 'Desil 3: Rusak Ringan / Plesteran Biasa (Beras CPP)',
                0 => 'Desil 4: Kokoh / Tembok Plester Modern (Mandiri)',
            ],
            'samping_kiri' => [
                25 => 'Desil 1: Rusak Berat / Dinding Lapuk (PKH)',
                15 => 'Desil 2: Rusak Sedang / Dinding Kayu Papan (BPNT)',
                10 => 'Desil 3: Rusak Ringan / Plesteran Cukup Rapi (Beras CPP)',
                0 => 'Desil 4: Kokoh / Dinding Bata Permanen (Mandiri)',
            ],
            'samping_kanan' => [
                25 => 'Desil 1: Rusak Berat / Kayu Lapuk Retak (PKH)',
                15 => 'Desil 2: Rusak Sedang / Dinding Papan Kayu (BPNT)',
                10 => 'Desil 3: Rusak Ringan / Semi-Permanen Cukup Baik (Beras CPP)',
                0 => 'Desil 4: Kokoh / Tembok Plester Rapi (Mandiri)',
            ],
            'belakang' => [
                25 => 'Desil 1: Rusak Berat / Dinding Darurat (PKH)',
                15 => 'Desil 2: Rusak Sedang / Dinding Kayu / Seng (BPNT)',
                10 => 'Desil 3: Rusak Ringan / Dinding Cukup Layak (Beras CPP)',
                0 => 'Desil 4: Kokoh / Dinding Plesteran Kuat (Mandiri)',
            ],
        ];

        $protoPath = config_path('palanro_gd_prototypes.json');
        $protoData = file_exists($protoPath) ? json_decode(file_get_contents($protoPath), true) : null;
        $prototypes = $protoData['prototypes'] ?? [];

        $results = [];
        foreach ($fullPaths as $idx => $path) {
            $raw = @file_get_contents($path);
            $src = $raw ? @imagecreatefromstring($raw) : false;
            if (!$src) {
                return [
                    'success' => false,
                    'is_house' => false,
                    'validation_message' => 'Format foto tidak dapat dibaca. Gunakan format JPG, PNG, atau WEBP.',
                ];
            }

            $origW = imagesx($src);
            $origH = imagesy($src);
            $w = 96;
            $h = 72;
            $thumb = imagecreatetruecolor($w, $h);
            imagecopyresampled($thumb, $src, 0, 0, 0, 0, $w, $h, max(1, $origW), max(1, $origH));
            imagedestroy($src);

            $total = $w * $h;
            $sumR = 0.0;
            $sumG = 0.0;
            $sumB = 0.0;
            $sumLum = 0.0;
            $sumLumSq = 0.0;
            $edgeCount = 0;
            $darkCount = 0;
            $warmWoodCount = 0;
            $neutralLightCount = 0;
            $greenCount = 0;
            $prevRow = [];

            for ($y = 0; $y < $h; $y++) {
                $prevX = 0.0;
                for ($x = 0; $x < $w; $x++) {
                    $rgb = imagecolorat($thumb, $x, $y);
                    $r = ($rgb >> 16) & 0xFF;
                    $g = ($rgb >> 8) & 0xFF;
                    $b = $rgb & 0xFF;
                    $lum = 0.299 * $r + 0.587 * $g + 0.114 * $b;

                    $sumR += $r;
                    $sumG += $g;
                    $sumB += $b;
                    $sumLum += $lum;
                    $sumLumSq += $lum * $lum;

                    if ($lum < 45) {
                        $darkCount++;
                    }
                    if ($r > $g + 8 && $g >= $b && $r > 55 && $r < 215 && ($r - $b) > 20) {
                        $warmWoodCount++;
                    }
                    $maxC = max($r, $g, $b);
                    $minC = min($r, $g, $b);
                    if ($lum > 115 && ($maxC - $minC) < 35) {
                        $neutralLightCount++;
                    }
                    if ($g > $r + 10 && $g > $b + 10) {
                        $greenCount++;
                    }

                    if ($x > 0 && abs($lum - $prevX) > 18) {
                        $edgeCount++;
                    }
                    if ($y > 0 && abs($lum - $prevRow[$x]) > 18) {
                        $edgeCount++;
                    }
                    $prevX = $lum;
                    $prevRow[$x] = $lum;
                }
            }
            imagedestroy($thumb);

            $meanLum = $sumLum / $total;
            $variance = max(0.0, ($sumLumSq / $total) - ($meanLum * $meanLum));
            $stdLum = sqrt($variance);
            $edgeRatio = $edgeCount / ($total * 2.0);
            $darkRatio = $darkCount / $total;
            $woodRatio = $warmWoodCount / $total;
            $plasterRatio = $neutralLightCount / $total;
            $greenRatio = $greenCount / $total;

            // Tolak gambar polos/blank/screenshot kosong
            if ($stdLum < 8.0 && $edgeRatio < 0.015) {
                return [
                    'success' => true,
                    'is_house' => false,
                    'validation_message' => 'Foto yang Anda unggah terdeteksi berupa gambar polos/dokumen datar tanpa tekstur fisik bangunan rumah.',
                ];
            }

            // Tolak foto gelap gulita
            if ($darkRatio > 0.78 && $edgeRatio < 0.025) {
                return [
                    'success' => true,
                    'is_house' => false,
                    'validation_message' => 'Foto terlalu gelap tanpa pencahayaan fisik bangunan yang memadai. Mohon ambil foto di tempat yang cukup cahaya.',
                ];
            }

            $desil = 'desil_4';
            $conf = 0.85;

            if (!empty($prototypes)) {
                $feat = [
                    $sumR / ($total * 255.0),
                    $sumG / ($total * 255.0),
                    $sumB / ($total * 255.0),
                    $stdLum / 128.0,
                    $edgeRatio,
                    $darkRatio,
                    $woodRatio,
                    $plasterRatio,
                    $greenRatio,
                ];

                // Weighted k-NN terhadap dataset labeling (k = 9)
                $distances = [];
                foreach ($prototypes as $p) {
                    $pf = $p['f'];
                    $distSq = 0.0;
                    for ($k = 0; $k < 9; $k++) {
                        $diff = $feat[$k] - $pf[$k];
                        $distSq += $diff * $diff;
                    }
                    $distances[] = ['c' => $p['c'], 'd' => sqrt($distSq)];
                }
                usort($distances, fn($a, $b) => $a['d'] <=> $b['d']);
                $topK = array_slice($distances, 0, 9);

                $votes = ['desil_1' => 0.0, 'desil_2' => 0.0, 'desil_3' => 0.0, 'desil_4' => 0.0, 'bukan_rumah' => 0.0];
                $bukanCount = 0;
                foreach ($topK as $nb) {
                    $wVote = 1.0 / ($nb['d'] + 0.01);
                    if (isset($votes[$nb['c']])) {
                        $votes[$nb['c']] += $wVote;
                    }
                    if ($nb['c'] === 'bukan_rumah') {
                        $bukanCount++;
                    }
                }

                // Tolak sebagai bukan_rumah hanya jika mayoritas kuat (>=7 dari 9 tetangga terdekat) cocok bukan_rumah
                if ($bukanCount >= 7) {
                    return [
                        'success' => true,
                        'is_house' => false,
                        'validation_message' => 'Foto yang Anda unggah terdeteksi bukan foto fisik bangunan rumah warga sesuai dataset referensi.',
                    ];
                }

                unset($votes['bukan_rumah']);
                arsort($votes);
                $desil = array_key_first($votes) ?: 'desil_4';
                $totalVote = max(0.0001, array_sum($votes));
                $conf = round(min(0.96, max(0.65, $votes[$desil] / $totalVote)), 2);
            } else {
                if ($woodRatio > 0.28 && $edgeRatio > 0.14) {
                    $desil = 'desil_1';
                } elseif ($woodRatio > 0.18 || $edgeRatio > 0.18) {
                    $desil = 'desil_2';
                } elseif ($plasterRatio > 0.35 && $edgeRatio <= 0.12) {
                    $desil = 'desil_4';
                } else {
                    $desil = 'desil_3';
                }
            }

            if ($desil === 'desil_1') {
                $score = 25;
                $cat = 'Rusak Berat';
                $reason = 'Sesuai referensi dataset labeling: Rumah kondisi rusak berat / kayu lapuk / non-permanen (Desil 1 PKH).';
            } elseif ($desil === 'desil_2') {
                $score = 15;
                $cat = 'Rusak Sedang';
                $reason = 'Sesuai referensi dataset labeling: Rumah kondisi rusak sedang / dinding papan kayu (Desil 2 BPNT).';
            } elseif ($desil === 'desil_3') {
                $score = 10;
                $cat = 'Rusak Ringan';
                $reason = 'Sesuai referensi dataset labeling: Rumah semi-permanen rusak ringan (Desil 3 Beras CPP).';
            } else {
                $score = 0;
                $cat = 'Kokoh / Layak';
                $reason = 'Sesuai referensi dataset labeling: Rumah tembok permanen kokoh / layak (Desil 4 Mandiri).';
            }

            $results[] = [
                'file_name' => $fileNames[$idx] ?? basename($path),
                'damage_score' => $score,
                'damage_cat' => $cat,
                'predicted_desil' => $desil,
                'confidence' => $conf,
                'vision_engine' => 'Verifikasi Citra Hunian (Dataset Labeling)',
                'reason' => $reason,
            ];
        }

        $n = count($results);
        $sDepan = $results[0]['damage_score'];
        $rDepan = $results[0]['reason'];

        $extracted = [
            'depan' => [
                'skor' => $sDepan,
                'label' => $labelsMap['depan'][$sDepan] . " (+{$sDepan} Poin)",
                'confidence' => 0.88,
                'reason' => $rDepan,
            ],
            'dinding' => ['skor' => $sDepan, 'label' => $labelsMap['depan'][$sDepan] . " (+{$sDepan} Poin)"],
            'samping_kiri' => null,
            'lantai' => null,
            'samping_kanan' => null,
            'ruang_tamu' => null,
            'belakang' => null,
            'listrik' => null,
        ];

        if ($n >= 2) {
            $sKiri = $results[1]['damage_score'];
            $extracted['samping_kiri'] = [
                'skor' => $sKiri,
                'label' => $labelsMap['samping_kiri'][$sKiri] . " (+{$sKiri} Poin)",
                'confidence' => 0.86,
                'reason' => $results[1]['reason'],
            ];
            $extracted['lantai'] = ['skor' => $sKiri, 'label' => $labelsMap['samping_kiri'][$sKiri] . " (+{$sKiri} Poin)"];
        }

        if ($n >= 3) {
            $sKanan = $results[2]['damage_score'];
            $extracted['samping_kanan'] = [
                'skor' => $sKanan,
                'label' => $labelsMap['samping_kanan'][$sKanan] . " (+{$sKanan} Poin)",
                'confidence' => 0.86,
                'reason' => $results[2]['reason'],
            ];
            $extracted['ruang_tamu'] = ['skor' => $sKanan, 'label' => $labelsMap['samping_kanan'][$sKanan] . " (+{$sKanan} Poin)"];
        }

        if ($n >= 4) {
            $sBelakang = $results[3]['damage_score'];
            $extracted['belakang'] = [
                'skor' => $sBelakang,
                'label' => $labelsMap['belakang'][$sBelakang] . " (+{$sBelakang} Poin)",
                'confidence' => 0.85,
                'reason' => $results[3]['reason'],
            ];
            $extracted['listrik'] = ['skor' => $sBelakang, 'label' => $labelsMap['belakang'][$sBelakang] . " (+{$sBelakang} Poin)"];
        }

        return [
            'success' => true,
            'is_house' => true,
            'num_photos' => $n,
            'vision_engine' => 'Verifikasi Citra Hunian',
            'predicted_desil' => $results[0]['predicted_desil'],
            'validation_message' => "Foto fisik bangunan rumah warga berhasil diverifikasi ({$n} foto).",
            'extracted_indicators' => $extracted,
            'individual_results' => $results,
        ];
    }
}
