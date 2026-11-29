<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\PrediksiBansos;
use App\Models\ModelAi;
use App\Models\RumahWarga;
use App\Models\DataRumah;

class PrediksiController extends Controller
{
    /**
     * Ambil histori prediksi bansos
     */
    public function history()
    {
        $prediksi = PrediksiBansos::orderBy('tgl_analisa', 'desc')->take(20)->get();

        return response()->json([
            'success' => true,
            'data' => $prediksi,
        ]);
    }

    /**
     * Deteksi Otomatis Indikator Fisik Menggunakan Foto Rumah
     * Menganalisis kondisi dinding, lantai, ruang tamu, dan listrik dari citra fisik,
     * lalu secara instan menghitung estimasi regresi linear OLS dari model hasil pelatihan yang aktif.
     */
    public function detectPhoto(Request $request)
    {
        $request->validate([
            'foto' => ['required', 'file', 'image', 'max:51200'], // Maks. 50MB
            'vision_mode' => ['nullable', 'string', 'in:auto,yolo11n-cls,yolov8s-worldv2'],
        ]);

        $visionMode = $request->input('vision_mode', 'auto');
        $file = $request->file('foto');
        $storedPath = $file->store('prediksi_fotos', 'public');
        $fullPath = storage_path('app/public/' . $storedPath);

        // Model 1 (Mata/Vision): YOLOv8s-worldv2 (jika best.pt belum ada) atau YOLO11n-cls (best.pt) (jika sudah dilatih)
        $analysis = $this->analyzeImageFeatures($fullPath, $visionMode);

        // Validasi 1: Tolak jika terdeteksi foto dari rumah yang berbeda
        if (isset($analysis['different_house_detected']) && $analysis['different_house_detected']) {
            return response()->json([
                'success' => false,
                'different_house_detected' => true,
                'vision_engine' => $analysis['vision_engine'] ?? 'Verifikasi Citra Hunian',
                'message' => $analysis['validation_message'] ?? 'Terdeteksi foto dari rumah yang berbeda! Satu sesi asesmen prediksi hanya dapat dilakukan untuk 1 objek rumah yang sama.',
                'validation_message' => $analysis['validation_message'] ?? 'Foto berasal dari rumah yang berbeda'
            ], 422);
        }

        // Validasi 2: Tolak jika citra bukan foto fisik bangunan / rumah warga
        if (isset($analysis['is_house']) && !$analysis['is_house']) {
            return response()->json([
                'success' => false,
                'is_house' => false,
                'vision_engine' => $analysis['vision_engine'] ?? 'Verifikasi Citra Hunian',
                'message' => $analysis['validation_message'] ?? 'Foto yang diunggah terdeteksi bukan foto fisik bangunan rumah warga. Hanya foto fisik bangunan rumah yang dapat dianalisis.',
                'validation_message' => $analysis['validation_message'] ?? 'Bukan foto fisik bangunan rumah warga'
            ], 422);
        }

        $x1 = (float) ($analysis['depan']['bobot'] ?? ($analysis['dinding']['bobot'] ?? 0));
        $x2 = (float) ($analysis['samping_kiri']['bobot'] ?? ($analysis['lantai']['bobot'] ?? 0));
        $x3 = (float) ($analysis['samping_kanan']['bobot'] ?? ($analysis['ruang_tamu']['bobot'] ?? 0));
        $x4 = (float) ($analysis['belakang']['bobot'] ?? ($analysis['listrik']['bobot'] ?? 0));

        // Ambil Model AI OLS hasil pelatihan yang aktif
        $model = ModelAi::where('status_aktif', 'aktif')->first()
            ?? ModelAi::orderByDesc('tgl_pembuatan')->first();

        $b0 = 0.0;
        $b1 = 1.0;
        $b2 = 1.0;
        $b3 = 1.0;
        $b4 = 1.0;
        $modelId = null;

        if ($model) {
            $modelId = $model->id_model;
            $b0 = (float) $model->konstanta;
            $koef = json_decode($model->koefisien, true) ?? [];
            $b1 = (float) ($koef['depan'] ?? $koef['dinding'] ?? 1.0);
            $b2 = (float) ($koef['samping_kiri'] ?? $koef['lantai'] ?? 1.0);
            $b3 = (float) ($koef['samping_kanan'] ?? $koef['ruang_tamu'] ?? 1.0);
            $b4 = (float) ($koef['belakang'] ?? $koef['listrik'] ?? 1.0);
        }

        // Kalkulasi Persamaan Regresi Linear OLS: Y = b0 + b1X1 + b2X2 + b3X3 + b4X4
        $hasilY = $b0 + ($b1 * $x1) + ($b2 * $x2) + ($b3 * $x3) + ($b4 * $x4);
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

        return response()->json([
            'success' => true,
            'message' => 'Analisis citra fisik hunian berhasil dieksekusi oleh Model 1 (Vision) & Model 2 (OLS).',
            'foto_url' => asset('storage/' . $storedPath),
            'foto_path' => $storedPath,
            'detection' => $analysis,
            'vision_model' => $analysis['vision_engine'] ?? 'YOLO11n-cls (best.pt)',
            'scoring_model' => $model ? ('Model OLS Aktif #' . $model->id_model) : 'Baseline OLS',
            'prediction' => [
                'model_id' => $modelId,
                'scoring_model' => $model ? ('Model OLS Aktif #' . $model->id_model) : 'Baseline OLS',
                'konstanta' => $b0,
                'koefisien' => [
                    'b0' => $b0,
                    'b1' => $b1,
                    'b2' => $b2,
                    'b3' => $b3,
                    'b4' => $b4,
                ],
                'x1_dinding' => $x1,
                'x2_lantai' => $x2,
                'x3_ruang_tamu' => $x3,
                'x4_listrik' => $x4,
                'hasil_regresi_y' => $hasilY,
                'total_skor' => $totalSkor,
                'status_kelayakan' => $statusKelayakan,
                'rekomendasi_program' => $rekomendasi,
                'persamaan_diterapkan' => $formulaStr,
                'badge_color' => $badgeColor,
            ],
        ]);
    }

    /**
     * Eksekusi Perhitungan Prediksi Kelayakan Bansos Berbasis OLS Model Aktif
     */
    public function execute(Request $request)
    {
        $validated = $request->validate([
            'nama_warga' => ['nullable', 'string', 'max:150'],
            'rumah_id' => ['nullable', 'integer'],
            'x1_depan' => ['nullable', 'numeric'],
            'x2_samping_kiri' => ['nullable', 'numeric'],
            'x3_samping_kanan' => ['nullable', 'numeric'],
            'x4_belakang' => ['nullable', 'numeric'],
            'x1_dinding' => ['nullable', 'numeric'],
            'x2_lantai' => ['nullable', 'numeric'],
            'x3_ruang_tamu' => ['nullable', 'numeric'],
            'x4_listrik' => ['nullable', 'numeric'],
            'foto_analisa' => ['required', 'string', 'max:255'],
            'catatan_analisa' => ['nullable', 'string'],
        ], [
            'foto_analisa.required' => 'Foto fisik rumah wajib diunggah untuk melakukan prediksi berbasis Computer Vision.',
        ]);

        $x1 = (float) ($validated['x1_depan'] ?? ($validated['x1_dinding'] ?? 0));
        $x2 = (float) ($validated['x2_samping_kiri'] ?? ($validated['x2_lantai'] ?? 0));
        $x3 = (float) ($validated['x3_samping_kanan'] ?? ($validated['x3_ruang_tamu'] ?? 0));
        $x4 = (float) ($validated['x4_belakang'] ?? ($validated['x4_listrik'] ?? 0));

        // Ambil Model AI OLS aktif
        $model = ModelAi::where('status_aktif', 'aktif')->first()
            ?? ModelAi::orderByDesc('tgl_pembuatan')->first();

        $b0 = 0.0;
        $b1 = 1.0;
        $b2 = 1.0;
        $b3 = 1.0;
        $b4 = 1.0;
        $modelId = null;

        if ($model) {
            $modelId = $model->id_model;
            $b0 = (float) $model->konstanta;
            $koef = json_decode($model->koefisien, true) ?? [];
            $b1 = (float) ($koef['depan'] ?? $koef['dinding'] ?? 1.0);
            $b2 = (float) ($koef['samping_kiri'] ?? $koef['lantai'] ?? 1.0);
            $b3 = (float) ($koef['samping_kanan'] ?? $koef['ruang_tamu'] ?? 1.0);
            $b4 = (float) ($koef['belakang'] ?? $koef['listrik'] ?? 1.0);
        }

        // Eksekusi Persamaan Regresi Linear OLS: Y = b0 + b1X1 + b2X2 + b3X3 + b4X4
        $hasilY = $b0 + ($b1 * $x1) + ($b2 * $x2) + ($b3 * $x3) + ($b4 * $x4);
        $totalSkor = min(100.0, max(0.0, round($hasilY, 2)));

        // Klasifikasi Keputusan Bantuan Sosial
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

        $idPrediksi = (int) (date('ymdHis') . rand(10, 99));

        $namaWarga = $validated['nama_warga'] ?? 'Warga Terdata';
        if (!empty($validated['rumah_id'])) {
            $rumah = RumahWarga::find($validated['rumah_id']);
            if ($rumah) {
                $namaWarga = $rumah->nama_kepala_keluarga;
            }
        }

        // Simpan Record Prediksi ke Tabel prediksi_bansos
        $prediksi = PrediksiBansos::create([
            'id_prediksi' => $idPrediksi,
            'user_id' => Auth::id() ?? 1,
            'rumah_id' => $validated['rumah_id'] ?? null,
            'model_id' => $modelId,
            'tgl_analisa' => now(),
            'nama_warga' => $namaWarga,
            'foto_analisa' => $validated['foto_analisa'] ?? null,
            'catatan_analisa' => $validated['catatan_analisa'] ?? "Hasil inferensi OLS untuk {$namaWarga} dengan skor {$totalSkor}.",
            'x1_depan' => $x1,
            'x2_samping_kiri' => $x2,
            'x3_samping_kanan' => $x3,
            'x4_belakang' => $x4,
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

        return response()->json([
            'success' => true,
            'message' => "Prediksi AI berhasil dieksekusi: {$rekomendasi} (Skor: {$totalSkor}/100).",
            'data' => [
                'id_prediksi' => $prediksi->id_prediksi,
                'nama_warga' => $prediksi->nama_warga,
                'tgl_analisa' => $prediksi->tgl_analisa->format('d M Y, H:i'),
                'x1_depan' => (float) $prediksi->x1_depan,
                'x2_samping_kiri' => (float) $prediksi->x2_samping_kiri,
                'x3_samping_kanan' => (float) $prediksi->x3_samping_kanan,
                'x4_belakang' => (float) $prediksi->x4_belakang,
                'x1_dinding' => (float) $prediksi->x1_dinding,
                'x2_lantai' => (float) $prediksi->x2_lantai,
                'x3_ruang_tamu' => (float) $prediksi->x3_ruang_tamu,
                'x4_listrik' => (float) $prediksi->x4_listrik,
                'konstanta' => (float) $prediksi->nilai_konstanta,
                'total_skor' => (float) $prediksi->total_skor,
                'status_kelayakan' => $prediksi->status_kelayakan,
                'rekomendasi_program' => $prediksi->rekomendasi_program,
                'persamaan_diterapkan' => $prediksi->persamaan_diterapkan,
                'badge_color' => $badgeColor,
                'foto_url' => $prediksi->foto_analisa ? asset('storage/' . $prediksi->foto_analisa) : null,
                'catatan_analisa' => $prediksi->catatan_analisa,
            ],
            'model' => [
                'id_model' => $modelId,
                'koefisien' => [
                    'b0' => $b0,
                    'b1' => $b1,
                    'b2' => $b2,
                    'b3' => $b3,
                    'b4' => $b4,
                ],
            ],
        ]);
    }

    /**
     * Model 1 (Mata/Vision): YOLOv8s-worldv2 (jika best.pt belum tersedia) atau YOLO11n-cls (best.pt) jika sudah dilatih
     */
    private function analyzeImageFeatures(string $filePath, string $visionMode = 'auto'): array
    {
        // 1. Prioritaskan Eksekusi Skrip Python Model 1 (YOLO11n-cls best.pt / YOLOv8s-worldv2)
        $pythonPath = env('PYTHON_BINARY');
        if (empty($pythonPath)) {
            if (PHP_OS_FAMILY === 'Windows') {
                $pythonPath = file_exists('C:\\Program Files\\Python313\\python.exe') ? 'C:\\Program Files\\Python313\\python.exe' : 'py -3.13';
            } else {
                $pythonPath = 'python3';
            }
        }
        $scriptPath = base_path('scripts/extract_housing_features.py');

        if (file_exists($scriptPath)) {
            $modeArg = in_array($visionMode, ['auto', 'yolo11n-cls', 'yolov8s-worldv2'], true) ? $visionMode : 'auto';
            $cmd = '"' . $pythonPath . '" "' . $scriptPath . '" --vision ' . escapeshellarg($modeArg) . ' "' . $filePath . '" 2>&1';
            $output = shell_exec($cmd);
            $lines = array_values(array_filter(array_map('trim', explode("\n", (string) $output))));
            $jsonLine = end($lines) ?: '';
            $pyResult = json_decode($jsonLine, true);

            if ($pyResult && isset($pyResult['is_house'])) {
                if (isset($pyResult['different_house_detected']) && $pyResult['different_house_detected']) {
                    return [
                        'is_house' => true,
                        'is_same_house' => false,
                        'different_house_detected' => true,
                        'vision_engine' => $pyResult['vision_engine'] ?? 'Model 1 Vision',
                        'validation_message' => $pyResult['validation_message'] ?? 'Terdeteksi foto dari rumah yang berbeda dalam satu kali asesmen.'
                    ];
                }

                if (!$pyResult['is_house']) {
                    return [
                        'is_house' => false,
                        'vision_engine' => $pyResult['vision_engine'] ?? 'Model 1 Vision',
                        'validation_message' => $pyResult['validation_message'] ?? 'Citra tidak terdeteksi sebagai foto fisik rumah warga.'
                    ];
                }

                // Petakan indikator hasil ekstraksi Python ke format controller
                $ind = $pyResult['extracted_indicators'] ?? [];
                $depan = $ind['depan'] ?? $ind['dinding'] ?? [];
                $kiri = $ind['samping_kiri'] ?? $ind['lantai'] ?? [];
                $kanan = $ind['samping_kanan'] ?? $ind['ruang_tamu'] ?? [];
                $belakang = $ind['belakang'] ?? $ind['listrik'] ?? ['skor' => 0, 'label' => 'Kokoh / Permanen (0 Poin)', 'confidence' => 0.90, 'reason' => 'Struktur terverifikasi.'];

                $depanScore = (int)($depan['skor'] ?? 0);
                $kiriScore = (int)($kiri['skor'] ?? 0);
                $kananScore = (int)($kanan['skor'] ?? 0);
                $belakangScore = (int)($belakang['skor'] ?? 0);

                $cleanLabel = fn($lbl) => trim(preg_replace('/\s*(\(\+?\d+.*?\)|bobot:\s*\+?\d+)/i', '', $lbl ?? ''));

                $resDepan = [
                    'bobot' => $depanScore,
                    'label' => $cleanLabel($depan['label'] ?? 'Permanen'),
                    'confidence' => ($depan['confidence'] ?? 0.88) * 100,
                    'keterangan' => $depan['reason'] ?? 'Kondisi fasad tampak depan hunian.',
                ];
                $resKiri = [
                    'bobot' => $kiriScore,
                    'label' => $cleanLabel($kiri['label'] ?? 'Permanen'),
                    'confidence' => ($kiri['confidence'] ?? 0.88) * 100,
                    'keterangan' => $kiri['reason'] ?? 'Kondisi dinding samping kiri hunian.',
                ];
                $resKanan = [
                    'bobot' => $kananScore,
                    'label' => $cleanLabel($kanan['label'] ?? 'Permanen'),
                    'confidence' => ($kanan['confidence'] ?? 0.88) * 100,
                    'keterangan' => $kanan['reason'] ?? 'Kondisi dinding samping kanan hunian.',
                ];
                $resBelakang = [
                    'bobot' => $belakangScore,
                    'label' => $cleanLabel($belakang['label'] ?? 'Permanen'),
                    'confidence' => ($belakang['confidence'] ?? 0.88) * 100,
                    'keterangan' => $belakang['reason'] ?? 'Kondisi penutupan dinding belakang hunian.',
                ];

                return [
                    'is_house' => true,
                    // Format baru 4 sisi
                    'depan' => $resDepan,
                    'samping_kiri' => $resKiri,
                    'samping_kanan' => $resKanan,
                    'belakang' => $resBelakang,
                    // Alias untuk elemen frontend
                    'dinding' => $resDepan,
                    'lantai' => $resKiri,
                    'ruang_tamu' => $resKanan,
                    'listrik' => $resBelakang,
                    'vision_engine' => $pyResult['vision_engine'] ?? 'YOLO11n-cls (best.pt)',
                    'summary' => $pyResult['validation_message'] ?? 'Deteksi citra selesai: Semua 4 indikator fisik hunian telah terisi otomatis.'
                ];
            }
        }

        // 2. Jika Python gagal atau tidak tersedia, tolak tegas agar tidak meloloskan gambar non-rumah
        return [
            'is_house' => false,
            'vision_engine' => 'Verifikasi Citra Hunian',
            'validation_message' => 'Sistem tidak dapat memverifikasi berkas sebagai foto fisik bangunan rumah warga yang valid. Mohon pastikan berkas adalah foto fisik bangunan rumah yang tampak jelas.'
        ];

        // Sampling 100 titik acak untuk komputasi luminansi, kanal warna, dan tekstur
        $sampleCount = 100;
        $totalR = 0;
        $totalG = 0;
        $totalB = 0;
        $lumSum = 0;
        $roughnessSum = 0;

        for ($i = 0; $i < $sampleCount; $i++) {
            $x = rand(0, max(0, $width - 2));
            $y = rand(0, max(0, $height - 2));

            $rgb = imagecolorat($img, $x, $y);
            $r = ($rgb >> 16) & 0xFF;
            $g = ($rgb >> 8) & 0xFF;
            $b = $rgb & 0xFF;

            $totalR += $r;
            $totalG += $g;
            $totalB += $b;

            $lum = 0.299 * $r + 0.587 * $g + 0.114 * $b;
            $lumSum += $lum;

            // Hitung gradien delta tetangga untuk deteksi tekstur/kekasaran
            $rgbNext = imagecolorat($img, $x + 1, $y);
            $rNext = ($rgbNext >> 16) & 0xFF;
            $gNext = ($rgbNext >> 8) & 0xFF;
            $bNext = $rgbNext & 0xFF;
            $lumNext = 0.299 * $rNext + 0.587 * $gNext + 0.114 * $bNext;

            $roughnessSum += abs($lum - $lumNext);
        }

        imagedestroy($img);

        $avgR = $totalR / $sampleCount;
        $avgG = $totalG / $sampleCount;
        $avgB = $totalB / $sampleCount;
        $avgLum = $lumSum / $sampleCount; // 0 - 255
        $avgRoughness = $roughnessSum / $sampleCount; // Kekasaran tekstur

        // 1. Deteksi Tampak Depan Rumah (X1: 25, 15, 0)
        if ($avgRoughness > 18 || ($avgR > 1.2 * $avgB && $avgLum < 120)) {
            $depanVal = 25;
            $depanLabel = 'Rusak Berat / Anyaman Lapuk / Seng Robek';
            $depanConf = round(min(98, 85 + ($avgRoughness / 3)), 1);
            $depanDesc = 'Terdeteksi kerusakan berat atau fasad depan lapuk non-permanen.';
        } elseif ($avgRoughness > 10 || $avgR > $avgB) {
            $depanVal = 15;
            $depanLabel = 'Rusak Sedang / Tambalan Semi-Permanen';
            $depanConf = 91.5;
            $depanDesc = 'Terdeteksi tampak depan semi-permanen atau tambalan sebagian.';
        } else {
            $depanVal = 0;
            $depanLabel = 'Kokoh / Tembok Plesteran Rapi';
            $depanConf = 94.0;
            $depanDesc = 'Tampak depan rumah rapi, tembok plesteran kuat dan layak huni.';
        }

        // 2. Deteksi Samping Kiri (X2: 25, 15, 0)
        if ($avgLum < 85 && $avgR > $avgB) {
            $kiriVal = 25;
            $kiriLabel = 'Rusak Berat / Kayu Lapuk / Terbuka';
            $kiriConf = 92.4;
            $kiriDesc = 'Sisi samping kiri terbuka atau dinding papan kayu lapuk parah.';
        } elseif ($avgRoughness > 11 || $avgLum < 135) {
            $kiriVal = 15;
            $kiriLabel = 'Rusak Sedang / Papan Tambalan / Seng';
            $kiriConf = 89.2;
            $kiriDesc = 'Dinding samping kiri menggunakan papan tambalan atau seng berkarat.';
        } else {
            $kiriVal = 0;
            $kiriLabel = 'Kokoh / Plesteran Bata Permanen';
            $kiriConf = 96.2;
            $kiriDesc = 'Dinding samping kiri kokoh dengan plesteran bata permanen.';
        }

        // 3. Deteksi Samping Kanan (X3: 25, 15, 0)
        if ($avgLum < 100 && $avgRoughness > 14) {
            $kananVal = 25;
            $kananLabel = 'Rusak Berat / Retak Parah / Miring';
            $kananConf = 93.1;
            $kananDesc = 'Struktur samping kanan retak parah atau miring rentan ambruk.';
        } elseif ($avgRoughness > 8 || $avgLum < 140) {
            $kananVal = 15;
            $kananLabel = 'Rusak Sedang / Papan Sederhana';
            $kananConf = 88.5;
            $kananDesc = 'Dinding samping kanan dari papan kayu sederhana / tambalan.';
        } else {
            $kananVal = 0;
            $kananLabel = 'Kokoh / Plesteran Permanen';
            $kananConf = 95.0;
            $kananDesc = 'Samping kanan bangunan tertata rapi dan berkontur permanen.';
        }

        // 4. Deteksi Kondisi Belakang Rumah (X4: 25, 15, 0)
        if ($avgLum < 90 || $avgRoughness > 16) {
            $belakangVal = 25;
            $belakangLabel = 'Rusak Berat / Lapuk / Terbuka';
            $belakangConf = 90.0;
            $belakangDesc = 'Bagian belakang rumah terbuka tanpa penutup kokoh atau lapuk parah.';
        } elseif ($avgLum < 150) {
            $belakangVal = 15;
            $belakangLabel = 'Rusak Sedang / Dinding Papan / Seng';
            $belakangConf = 92.0;
            $belakangDesc = 'Dinding belakang sederhana dari bahan kayu / seng campuran.';
        } else {
            $belakangVal = 0;
            $belakangLabel = 'Kokoh / Plesteran Permanen';
            $belakangConf = 95.5;
            $belakangDesc = 'Kondisi belakang rumah kokoh, tertutup rapi dengan plesteran permanen.';
        }

        $resDepan = [
            'bobot' => $depanVal,
            'label' => $depanLabel,
            'confidence' => $depanConf,
            'keterangan' => $depanDesc,
        ];
        $resKiri = [
            'bobot' => $kiriVal,
            'label' => $kiriLabel,
            'confidence' => $kiriConf,
            'keterangan' => $kiriDesc,
        ];
        $resKanan = [
            'bobot' => $kananVal,
            'label' => $kananLabel,
            'confidence' => $kananConf,
            'keterangan' => $kananDesc,
        ];
        $resBelakang = [
            'bobot' => $belakangVal,
            'label' => $belakangLabel,
            'confidence' => $belakangConf,
            'keterangan' => $belakangDesc,
        ];

        return [
            'depan' => $resDepan,
            'samping_kiri' => $resKiri,
            'samping_kanan' => $resKanan,
            'belakang' => $resBelakang,
            // Aliases untuk kompatibilitas
            'dinding' => $resDepan,
            'lantai' => $resKiri,
            'ruang_tamu' => $resKanan,
            'listrik' => $resBelakang,
            'summary' => "Sistem berhasil memindai 4 sisi fisik hunian (Kecerahan: " . round($avgLum, 1) . ", Indeks Tekstur: " . round($avgRoughness, 1) . ").",
        ];
    }

    /**
     * Fallback default indicators jika file gambar tidak terbaca
     */
    private function fallbackIndicators(): array
    {
        $depan = [
            'bobot' => 25,
            'label' => 'Rusak Berat / Anyaman Lapuk',
            'confidence' => 85.0,
            'keterangan' => 'Deteksi default fasad depan lapuk.',
        ];
        $kiri = [
            'bobot' => 25,
            'label' => 'Rusak Berat / Kayu Lapuk',
            'confidence' => 85.0,
            'keterangan' => 'Deteksi default samping kiri rusak.',
        ];
        $kanan = [
            'bobot' => 15,
            'label' => 'Rusak Sedang / Papan Sederhana',
            'confidence' => 85.0,
            'keterangan' => 'Deteksi default samping kanan sedang.',
        ];
        $belakang = [
            'bobot' => 15,
            'label' => 'Rusak Sedang / Dinding Papan',
            'confidence' => 85.0,
            'keterangan' => 'Deteksi default belakang sedang.',
        ];

        return [
            'depan' => $depan,
            'samping_kiri' => $kiri,
            'samping_kanan' => $kanan,
            'belakang' => $belakang,
            'dinding' => $depan,
            'lantai' => $kiri,
            'ruang_tamu' => $kanan,
            'listrik' => $belakang,
            'summary' => 'Deteksi default indikator 4 sisi fisik hunian.',
        ];
    }
}

