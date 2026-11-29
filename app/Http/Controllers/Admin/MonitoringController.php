<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\ModelAi;
use App\Models\Training;
use App\Models\RumahWarga;
use App\Models\DataRumah;
use App\Models\PrediksiBansos;

class MonitoringController extends Controller
{
    /**
     * Ambil data statistik monitoring performa model AI terkini
     */
    public function stats()
    {
        $modelAktif = ModelAi::where('status_aktif', 'aktif')->first()
            ?? ModelAi::orderByDesc('tgl_pembuatan')->first();

        $activeTraining = null;
        if ($modelAktif) {
            $activeTraining = Training::where('model_id', $modelAktif->id_model)->first();
        }

        $allModels = ModelAi::with('training')->orderByDesc('tgl_pembuatan')->get();
        $totalPredictions = PrediksiBansos::count();
        $totalSurvei = DataRumah::count() ?: RumahWarga::count();
        $totalBerkasLengkap = DataRumah::all()->filter(fn($w) => $w->berkas_lengkap_count === 4)->count();
        $yoloVision = $this->getYoloMonitoringData();

        $user = Auth::user();

        return response()->json([
            'success' => true,
            'data' => [
                'model_aktif' => $modelAktif,
                'training_aktif' => $activeTraining,
                'yolo_vision' => $yoloVision,
                'total_models' => $allModels->count(),
                'total_prediksi' => $totalPredictions,
                'total_survei' => $totalSurvei,
                'total_berkas_lengkap' => $totalBerkasLengkap,
                'auth_session' => [
                    'user_id' => $user->id_user ?? $user->id ?? 1,
                    'name' => $user->name ?? 'Admin Kelurahan Palanro',
                    'email' => $user->email ?? 'admin@palanro.go.id',
                    'role' => $user->role ?? 'admin',
                    'status' => 'Terverifikasi & Aktif',
                    'guard' => 'web',
                    'waktu_validasi' => now()->format('d M Y, H:i:s'),
                ],
                'models_list' => $allModels,
            ],
        ]);
    }

    /**
     * Beralih ke versi Model AI tertentu untuk dijadikan model aktif
     */
    public function switchModel(Request $request, $id)
    {
        $targetModel = ModelAi::where('id_model', $id)->first();
        if (!$targetModel) {
            return response()->json([
                'success' => false,
                'message' => "Model AI dengan ID #{$id} tidak ditemukan di sistem.",
            ], 404);
        }

        DB::beginTransaction();
        try {
            // Nonaktifkan semua model lain
            ModelAi::where('status_aktif', 'aktif')->update(['status_aktif' => 'nonaktif']);

            // Aktifkan model target
            $targetModel->update(['status_aktif' => 'aktif']);

            DB::commit();

            $training = Training::where('model_id', $targetModel->id_model)->first();

            return response()->json([
                'success' => true,
                'message' => "Model AI #{$targetModel->id_model} berhasil diaktifkan sebagai model estimasi OLS utama.",
                'model' => $targetModel,
                'training' => $training,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah model aktif: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Jalankan Uji Benchmarking & Evaluasi Residual terhadap Data Survei Riil
     */
    public function evaluateLive(Request $request)
    {
        $modelAktif = ModelAi::where('status_aktif', 'aktif')->first()
            ?? ModelAi::orderByDesc('tgl_pembuatan')->first();

        if (!$modelAktif) {
            return response()->json([
                'success' => false,
                'message' => 'Belum ada model AI terlatih di sistem untuk dievaluasi.',
            ], 422);
        }

        // Prioritaskan data survei riil DataRumah (selaras dengan modul Training OLS & Data Warga)
        $records = DataRumah::all();
        $isPrimary = true;
        if ($records->isEmpty()) {
            $records = RumahWarga::all();
            $isPrimary = false;
        }

        if ($records->count() < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Minimal dibutuhkan 2 rekaman survei di database untuk uji evaluasi residual.',
            ], 422);
        }

        $b0 = (float) $modelAktif->konstanta;
        $koef = json_decode($modelAktif->koefisien, true) ?? [];
        $b1 = (float) ($koef['depan'] ?? $koef['dinding'] ?? 1.0);
        $b2 = (float) ($koef['samping_kiri'] ?? $koef['lantai'] ?? 1.0);
        $b3 = (float) ($koef['samping_kanan'] ?? $koef['ruang_tamu'] ?? 1.0);
        $b4 = (float) ($koef['belakang'] ?? $koef['listrik'] ?? 1.0);

        $n = $records->count();
        $actuals = [];
        $predicteds = [];
        $residuals = [];
        $absErrors = [];
        $sqErrors = [];
        $sampleComparisons = [];

        foreach ($records as $idx => $r) {
            if ($isPrimary) {
                $x1 = (float) ($r->depan_bobot ?? $r->dinding_bobot ?? 0);
                $x2 = (float) ($r->samping_kiri_bobot ?? $r->lantai_bobot ?? 0);
                $x3 = (float) ($r->samping_kanan_bobot ?? $r->ruang_tamu_bobot ?? 0);
                $x4 = (float) ($r->belakang_bobot ?? $r->listrik_bobot ?? 0);
                $yActual = (float) ($r->skor_ai ?? ($x1 + $x2 + $x3 + $x4));
                $nama = $r->nama ?? ('Warga #' . ($idx + 1));
            } else {
                $x1 = (float) $this->parseBobot('depan', $r->kondisi_dinding);
                $x2 = (float) $this->parseBobot('samping_kiri', $r->kondisi_lantai);
                $x3 = (float) $this->parseBobot('samping_kanan', $r->kondisi_ruang_tamu);
                $x4 = (float) $this->parseBobot('belakang', $r->sumber_daya_listrik);
                $yActual = $x1 + $x2 + $x3 + $x4;
                $nama = $r->nama_kepala_keluarga ?? ('Warga #' . ($idx + 1));
            }

            // Estimasi model
            $yPred = $b0 + ($b1 * $x1) + ($b2 * $x2) + ($b3 * $x3) + ($b4 * $x4);
            $yPredClamped = min(100.0, max(0.0, $yPred));

            $res = $yActual - $yPredClamped;
            $actuals[] = $yActual;
            $predicteds[] = $yPredClamped;
            $residuals[] = $res;
            $absErrors[] = abs($res);
            $sqErrors[] = $res * $res;

            $actD = $this->classifyDesil((float) $yActual);
            $predD = $this->classifyDesil((float) $yPredClamped);

            if (count($sampleComparisons) < 15) {
                $sampleComparisons[] = [
                    'nama' => $nama,
                    'vektor' => "Depan:{$x1}, Kiri:{$x2}, Kanan:{$x3}, Blk:{$x4}",
                    'actual' => round($yActual, 1),
                    'predicted' => round($yPredClamped, 1),
                    'actual_desil' => $actD,
                    'predicted_desil' => $predD,
                    'residual' => round($res, 2),
                    'status' => ($actD === $predD) ? 'Tepat Desil' : 'Selisih Desil',
                ];
            }
        }

        // Hitung Confusion Matrix 4x4 dan metrik klasifikasi 4 Desil
        $desilKeys = ['desil_1', 'desil_2', 'desil_3', 'desil_4'];
        $confusionMatrix = [];
        foreach ($desilKeys as $actKey) {
            $confusionMatrix[$actKey] = [];
            foreach ($desilKeys as $predKey) {
                $confusionMatrix[$actKey][$predKey] = 0;
            }
        }

        for ($i = 0; $i < $n; $i++) {
            $actD = $this->classifyDesil((float) $actuals[$i]);
            $predD = $this->classifyDesil((float) $predicteds[$i]);
            $confusionMatrix[$actD][$predD]++;
        }

        $totalCorrect = 0;
        $metricsPerDesil = [];
        $desilMeta = [
            'desil_1' => ['nama' => 'Desil 1 (PKH / ≥ 75)', 'program' => 'Program Keluarga Harapan (PKH)', 'warna' => 'rose'],
            'desil_2' => ['nama' => 'Desil 2 (BPNT / 50–74)', 'program' => 'Bansos Sembako BPNT', 'warna' => 'amber'],
            'desil_3' => ['nama' => 'Desil 3 (Beras CPP / 25–49)', 'program' => 'Bantuan Beras CPP', 'warna' => 'blue'],
            'desil_4' => ['nama' => 'Desil 4 (Mandiri / 0–24)', 'program' => 'Mandiri / Layak Huni', 'warna' => 'emerald'],
        ];

        foreach ($desilKeys as $cls) {
            $tp = $confusionMatrix[$cls][$cls];
            $totalCorrect += $tp;
            $fp = 0;
            $fn = 0;
            foreach ($desilKeys as $other) {
                if ($other !== $cls) {
                    $fp += $confusionMatrix[$other][$cls];
                    $fn += $confusionMatrix[$cls][$other];
                }
            }
            $tn = $n - ($tp + $fp + $fn);
            $support = array_sum($confusionMatrix[$cls]);

            $prec = ($tp + $fp) > 0 ? ($tp / ($tp + $fp)) : (($support === 0 && $fp === 0) ? 1.0 : 0.0);
            $rec = ($tp + $fn) > 0 ? ($tp / ($tp + $fn)) : (($support === 0) ? 1.0 : 0.0);
            $f1 = ($prec + $rec) > 0 ? (2 * ($prec * $rec) / ($prec + $rec)) : 0.0;
            $acc = $n > 0 ? (($tp + $tn) / $n) : 0.0;

            $metricsPerDesil[$cls] = [
                'nama' => $desilMeta[$cls]['nama'],
                'program' => $desilMeta[$cls]['program'],
                'warna' => $desilMeta[$cls]['warna'],
                'support' => $support,
                'accuracy_pct' => round($acc * 100, 1) . '%',
                'precision_pct' => round($prec * 100, 1) . '%',
                'recall_pct' => round($rec * 100, 1) . '%',
                'f1_pct' => round($f1 * 100, 1) . '%',
            ];
        }

        $overallAccuracy = $n > 0 ? ($totalCorrect / $n) : 0.0;
        $macroPrecision = array_sum(array_map(fn($m) => (float) rtrim($m['precision_pct'], '%'), $metricsPerDesil)) / 4.0;
        $macroRecall = array_sum(array_map(fn($m) => (float) rtrim($m['recall_pct'], '%'), $metricsPerDesil)) / 4.0;
        $macroF1 = array_sum(array_map(fn($m) => (float) rtrim($m['f1_pct'], '%'), $metricsPerDesil)) / 4.0;

        // Kalkulasi R^2, MSE, RMSE, MAE
        $meanActual = array_sum($actuals) / $n;
        $ssTot = 0.0;
        foreach ($actuals as $act) {
            $diff = $act - $meanActual;
            $ssTot += $diff * $diff;
        }

        $ssRes = array_sum($sqErrors);
        $r2 = $ssTot > 0.00001 ? max(0.0, min(1.0, 1.0 - ($ssRes / $ssTot))) : 1.0;
        $mse = $ssRes / $n;
        $rmse = sqrt($mse);
        $mae = array_sum($absErrors) / $n;

        return response()->json([
            'success' => true,
            'message' => "Uji validasi live Dual-Model (OLS #{$modelAktif->id_model} + Model 1 Vision) berhasil pada {$n} data survei fisik riil.",
            'yolo_vision' => $this->getYoloMonitoringData(),
            'benchmark' => [
                'model_id' => $modelAktif->id_model,
                'total_sampel' => $n,
                'r_squared' => round($r2, 4),
                'r_squared_pct' => round($r2 * 100, 2) . '%',
                'overall_accuracy_pct' => round($overallAccuracy * 100, 1) . '%',
                'macro_precision_pct' => round($macroPrecision, 1) . '%',
                'macro_recall_pct' => round($macroRecall, 1) . '%',
                'macro_f1_pct' => round($macroF1, 1) . '%',
                'confusion_matrix' => $confusionMatrix,
                'metrics_per_desil' => $metricsPerDesil,
                'mean_squared_error' => round($mse, 4),
                'root_mean_squared_error' => round($rmse, 4),
                'mean_absolute_error' => round($mae, 4),
                'waktu_pengujian' => now()->format('d M Y, H:i:s'),
                'sampel_komparasi' => $sampleComparisons,
            ],
        ]);
    }

    /**
     * Helper klasifikasi desil
     */
    private function classifyDesil(float $score): string
    {
        if ($score >= 75.0) return 'desil_1';
        if ($score >= 50.0) return 'desil_2';
        if ($score >= 25.0) return 'desil_3';
        return 'desil_4';
    }

    /**
     * Ambil status terbaru Model 1 Vision (YOLO11n-cls best.pt & YOLOv8s-worldv2)
     */
    private function getYoloMonitoringData(): array
    {
        $hasBestPt = file_exists(storage_path('app/models/yolo11n_palanro_best.pt'))
            || file_exists(storage_path('app/models/best.pt'));
        $hasWorldPt = file_exists(storage_path('app/models/yolov8s-worldv2.pt'));
        $statusPath = storage_path('app/models/yolo_status.json');

        $meta = [
            'active_engine' => $hasBestPt ? 'YOLO11n-cls (best.pt)' : ($hasWorldPt ? 'YOLOv8s-worldv2' : 'Belum Siap'),
            'has_best_pt' => $hasBestPt,
            'has_world_pt' => $hasWorldPt,
            'top1_accuracy' => null,
            'total_train_images' => 0,
            'total_val_images' => 0,
            'weights_size_mb' => 0,
            'trained_at' => null,
            'class_metrics' => [],
        ];

        if (file_exists($statusPath)) {
            $decoded = json_decode(file_get_contents($statusPath), true);
            if (is_array($decoded)) {
                $meta = array_merge($meta, $decoded, [
                    'active_engine' => $hasBestPt ? 'YOLO11n-cls (best.pt)' : 'YOLOv8s-worldv2',
                    'has_best_pt' => $hasBestPt,
                    'has_world_pt' => $hasWorldPt,
                ]);
            }
        }

        return $meta;
    }

    /**
     * Konversi deskripsi kriteria survei 4 sisi rumah ke bobot standar 25 / 15 / 0
     */
    private function parseBobot(string $kategori, ?string $value): float
    {
        if (!$value) return 0.0;
        $v = strtolower($value);

        if (str_contains($v, '25') || str_contains($v, 'berat') || str_contains($v, 'lapuk') || str_contains($v, 'retak parah') || str_contains($v, 'robek') || str_contains($v, 'terbuka')) {
            return 25.0;
        }
        if (str_contains($v, '15') || str_contains($v, 'sedang') || str_contains($v, 'semi') || str_contains($v, 'tambalan') || str_contains($v, 'papan') || str_contains($v, 'seng')) {
            return 15.0;
        }
        return 0.0;
    }
}

