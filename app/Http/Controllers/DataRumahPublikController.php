<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataRumah;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DataRumahPublikController extends Controller
{
    /**
     * Tampilkan Halaman Data Rumah Warga Palanro dengan Filter & Data Real-Time
     */
    public function index(Request $request)
    {
        $query = DataRumah::query();

        // 1. Filter Pencarian Nama / NIK / RT / RW
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('no_kk', 'like', "%{$search}%")
                  ->orWhere('rt', 'like', "%{$search}%")
                  ->orWhere('rw', 'like', "%{$search}%")
                  ->orWhere('lingkungan', 'like', "%{$search}%");
            });
        }

        // 2. Filter Wilayah RW / Lingkungan
        if ($request->filled('lingkungan') && $request->lingkungan !== 'Semua') {
            $lingkungan = $request->lingkungan;
            $cleanLingk = trim(str_ireplace(['Lingkungan ', 'RW '], '', $lingkungan));
            $query->where(function ($q) use ($cleanLingk, $lingkungan) {
                $q->where('lingkungan', 'like', "%{$cleanLingk}%")
                  ->orWhere('rw', 'like', "%{$cleanLingk}%")
                  ->orWhere('lingkungan', $lingkungan);
            });
        }

        // 3. Filter Status Rekomendasi
        if ($request->filled('status') && $request->status !== 'Semua') {
            $status = $request->status;
            if (str_contains($status, 'Desil 1') || str_contains($status, 'RTLH') || str_contains($status, 'Prioritas 1')) {
                $query->where(function ($q) {
                    $q->where('skor_ai', '>=', 75)
                      ->orWhere('rekomendasi', 'like', '%Desil 1%')
                      ->orWhere('rekomendasi', 'like', '%RTLH%')
                      ->orWhere('rekomendasi', 'like', '%BSPS%');
                });
            } elseif (str_contains($status, 'Desil 2') || str_contains($status, 'Desil 3') || str_contains($status, 'Bansos') || str_contains($status, 'Prioritas 2') || str_contains($status, 'PKH')) {
                $query->where(function ($q) {
                    $q->whereBetween('skor_ai', [25, 74.99])
                      ->orWhere('rekomendasi', 'like', '%Desil 2%')
                      ->orWhere('rekomendasi', 'like', '%Desil 3%')
                      ->orWhere('rekomendasi', 'like', '%BPNT%')
                      ->orWhere('rekomendasi', 'like', '%PKH%');
                });
            } elseif (str_contains($status, 'Desil 4') || str_contains($status, 'Layak') || str_contains($status, 'Non-Prioritas') || str_contains($status, 'Mandiri')) {
                $query->where(function ($q) {
                    $q->where('skor_ai', '<', 25)
                      ->orWhere('rekomendasi', 'like', '%Desil 4%')
                      ->orWhere('rekomendasi', 'like', '%Mandiri%')
                      ->orWhere('rekomendasi', 'like', '%Layak%');
                });
            }
        }

        $dataRumahs = $query->orderByDesc('updated_at')->get();

        // 4. Statistik Keseluruhan
        $totalDisurvei = DataRumah::count();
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

        // Daftar Lingkungan di Kelurahan Palanro
        $daftarLingkungan = ['RW 01', 'RW 02', 'RW 03', 'RW 04'];

        // Jika request AJAX (misalnya untuk dynamic filter reload), kembalikan JSON
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $dataRumahs,
                'counts' => [
                    'total' => $totalDisurvei,
                    'rtlh' => $totalRtlh,
                    'bansos' => $totalBansos,
                    'layak' => $totalLayak,
                    'filtered' => $dataRumahs->count()
                ]
            ]);
        }

        return view('pages.data-rumah', compact(
            'dataRumahs',
            'totalDisurvei',
            'totalRtlh',
            'totalBansos',
            'totalLayak',
            'daftarLingkungan'
        ));
    }

    /**
     * Tampilkan Halaman Detail Data Rumah Warga (atau JSON jika request AJAX)
     */
    public function show(Request $request, $id)
    {
        $rumah = DataRumah::find($id);

        if (!$rumah) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data rumah warga tidak ditemukan.'
                ], 404);
            }
            abort(404, 'Data rumah warga tidak ditemukan.');
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $rumah
            ]);
        }

        $skor = (float) ($rumah->skor_ai ?? 0);
        if ($skor >= 75 || str_contains((string) $rumah->rekomendasi, 'Desil 1') || str_contains((string) $rumah->rekomendasi, 'RTLH') || str_contains((string) $rumah->rekomendasi, 'BSPS')) {
            $statusCat = 'Desil 1: RTLH';
            $badgeColor = 'rose';
        } elseif ($skor >= 25 || str_contains((string) $rumah->rekomendasi, 'Desil 2') || str_contains((string) $rumah->rekomendasi, 'Desil 3') || str_contains((string) $rumah->rekomendasi, 'BPNT') || str_contains((string) $rumah->rekomendasi, 'PKH')) {
            $statusCat = 'Desil 2-3: Bansos';
            $badgeColor = 'amber';
        } else {
            $statusCat = 'Desil 4+: Mandiri';
            $badgeColor = 'emerald';
        }

        $cleanTxt = function (?string $str): string {
            return trim(preg_replace('/\s*(\(\+?\d+.*?\)|bobot:\s*\+?\d+)/i', '', $str ?? ''));
        };

        $indikatorList = [
            [
                'judul' => '1. Kondisi Depan Rumah',
                'kondisi' => $cleanTxt($rumah->dinding) ?: 'Tembok / Plesteran Rapi',
                'bobot' => (int) ($rumah->dinding_bobot ?? 0),
            ],
            [
                'judul' => '2. Kondisi Samping Kiri',
                'kondisi' => $cleanTxt($rumah->lantai) ?: 'Bata Permanen',
                'bobot' => (int) ($rumah->lantai_bobot ?? 0),
            ],
            [
                'judul' => '3. Kondisi Samping Kanan',
                'kondisi' => $cleanTxt($rumah->ruang_tamu) ?: 'Plesteran Permanen',
                'bobot' => (int) ($rumah->ruang_tamu_bobot ?? 0),
            ],
            [
                'judul' => '4. Kondisi Belakang Rumah',
                'kondisi' => $cleanTxt($rumah->listrik) ?: 'Plesteran Permanen',
                'bobot' => (int) ($rumah->listrik_bobot ?? 0),
            ],
        ];

        $fotoSisiList = [
            'Tampak Depan' => $rumah->foto_depan ?? null,
            'Samping Kiri' => $rumah->foto_samping_kiri ?? null,
            'Samping Kanan' => $rumah->foto_samping_kanan ?? null,
            'Belakang Rumah' => $rumah->foto_belakang ?? null,
        ];

        return view('pages.data-rumah-detail', compact(
            'rumah',
            'skor',
            'statusCat',
            'badgeColor',
            'indikatorList',
            'fotoSisiList'
        ));
    }

    /**
     * Unduh Data Rekapitulasi Rumah Warga dalam Format CSV
     */
    public function exportCsv(Request $request)
    {
        $query = DataRumah::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        if ($request->filled('lingkungan') && $request->lingkungan !== 'Semua') {
            $cleanLingk = str_ireplace('Lingkungan ', '', $request->lingkungan);
            $query->where('lingkungan', 'like', "%{$cleanLingk}%");
        }

        $records = $query->orderByDesc('updated_at')->get();

        $fileName = 'data_rumah_warga_palanro_' . date('Ymd_His') . '.csv';

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename={$fileName}",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = [
            'ID',
            'Nama Kepala Keluarga',
            'NIK',
            'No KK',
            'Lingkungan',
            'RT',
            'RW',
            'Jumlah Jiwa',
            'Kondisi Depan Rumah',
            'Bobot Depan (X1)',
            'Kondisi Samping Kiri',
            'Bobot Samping Kiri (X2)',
            'Kondisi Samping Kanan',
            'Bobot Samping Kanan (X3)',
            'Kondisi Belakang Rumah',
            'Bobot Belakang (X4)',
            'Skor AI',
            'Rekomendasi Program',
            'Status Muskel',
            'Catatan Survei',
            'Tanggal Pendataan'
        ];

        $callback = function () use ($records, $columns) {
            $file = fopen('php://output', 'w');
            // UTF-8 BOM agar rapi di Microsoft Excel
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, $columns);

            foreach ($records as $r) {
                // Masking nama demi privasi
                $parts = explode(' ', trim($r->nama ?? 'Warga'));
                $maskedParts = [];
                foreach ($parts as $p) {
                    $len = mb_strlen($p);
                    if ($len <= 2) {
                        $maskedParts[] = mb_substr($p, 0, 1) . '*';
                    } elseif ($len <= 4) {
                        $maskedParts[] = mb_substr($p, 0, 2) . str_repeat('*', $len - 2);
                    } else {
                        $maskedParts[] = mb_substr($p, 0, 2) . str_repeat('*', min(4, $len - 2));
                    }
                }
                $maskedNama = implode(' ', $maskedParts);

                // Masking NIK demi privasi
                $nikStr = (string)($r->nik ?? '');
                $lenNik = strlen($nikStr);
                if ($lenNik >= 12) {
                    $maskedNik = substr($nikStr, 0, 6) . '******' . substr($nikStr, -4);
                } elseif ($lenNik >= 6) {
                    $maskedNik = substr($nikStr, 0, 2) . '****' . substr($nikStr, -2);
                } else {
                    $maskedNik = '****************';
                }

                fputcsv($file, [
                    $r->id,
                    $maskedNama,
                    "'" . $maskedNik,
                    "'" . ($r->no_kk ? (substr($r->no_kk, 0, 6) . '******' . substr($r->no_kk, -4)) : '-'),
                    $r->lingkungan,
                    $r->rt ?? '01',
                    $r->rw ?? '01',
                    $r->jumlah_jiwa,
                    $r->dinding ?? '-',
                    $r->dinding_bobot,
                    $r->lantai ?? '-',
                    $r->lantai_bobot,
                    $r->ruang_tamu ?? '-',
                    $r->ruang_tamu_bobot,
                    $r->listrik ?? '-',
                    $r->listrik_bobot,
                    $r->skor_ai,
                    $r->rekomendasi,
                    $r->status_muskel,
                    $r->catatan ?? '-',
                    $r->created_at ? $r->created_at->format('d/m/Y H:i') : '-'
                ]);
            }
            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }
}

