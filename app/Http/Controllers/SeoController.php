<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataRumah;
use App\Models\KriteriaIndikator;
use App\Models\RegulasiDesil;
use App\Models\ModelAi;

class SeoController extends Controller
{
    /**
     * Sitemap XML dinamis (/sitemap.xml)
     */
    public function sitemap()
    {
        $staticUrls = [
            ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'daily', 'lastmod' => now()->toAtomString()],
            ['loc' => url('/prediksi'), 'priority' => '0.9', 'changefreq' => 'weekly', 'lastmod' => now()->toAtomString()],
            ['loc' => url('/data-rumah'), 'priority' => '0.9', 'changefreq' => 'daily', 'lastmod' => now()->toAtomString()],
            ['loc' => url('/kriteria'), 'priority' => '0.8', 'changefreq' => 'weekly', 'lastmod' => now()->toAtomString()],
            ['loc' => url('/llms.txt'), 'priority' => '0.5', 'changefreq' => 'weekly', 'lastmod' => now()->toAtomString()],
            ['loc' => url('/llms-full.txt'), 'priority' => '0.5', 'changefreq' => 'weekly', 'lastmod' => now()->toAtomString()],
            ['loc' => url('/seo.json'), 'priority' => '0.5', 'changefreq' => 'weekly', 'lastmod' => now()->toAtomString()],
        ];

        $rumahList = DataRumah::select('id', 'updated_at')->orderBy('id')->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($staticUrls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . e($u['loc']) . "</loc>\n";
            $xml .= '    <lastmod>' . $u['lastmod'] . "</lastmod>\n";
            $xml .= '    <changefreq>' . $u['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $u['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }

        foreach ($rumahList as $r) {
            $lastmod = $r->updated_at ? $r->updated_at->toAtomString() : now()->toAtomString();
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . e(url('/data-rumah/detail/' . $r->id)) . "</loc>\n";
            $xml .= '    <lastmod>' . $lastmod . "</lastmod>\n";
            $xml .= "    <changefreq>monthly</changefreq>\n";
            $xml .= "    <priority>0.6</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /**
     * Ringkasan AI/LLM (/llms.txt) sesuai standar llmstxt.org
     */
    public function llms()
    {
        $base = url('/');
        $lines = [
            '# PAL-SIBAS.AI — Sistem Informasi & Prediksi Bansos Rumah Kelurahan Palanro',
            '',
            '> Platform publik Pemerintah Kelurahan Palanro, Kecamatan Mallusetasi, Kabupaten Barru, Sulawesi Selatan untuk evaluasi kelayakan bantuan sosial (PKH, BPNT, Beras CPP) menggunakan Dual-Model AI (YOLOv8s-worldv2 / YOLO11n-cls + Regresi Linear OLS).',
            '',
            '## Halaman Publik Utama',
            "- [Beranda]({$base}/): Ringkasan sistem, statistik warga tersurvei, dan akses cepat layanan bansos.",
            "- [Form Prediksi Bansos AI]({$base}/prediksi): Uji kelayakan berbasis multi-foto 1-4 sisi rumah (Depan, Samping Kiri, Samping Kanan, Belakang) dan kalkulasi Desil otomatis.",
            "- [Data Rumah Warga]({$base}/data-rumah): Daftar rekapitulasi survei lapangan warga di 4 RW Kelurahan Palanro (NIK disamarkan untuk perlindungan privasi).",
            "- [Kriteria & Regulasi]({$base}/kriteria): Rincian 4 indikator fisik hunian, klasifikasi Desil 1-3, serta 4 Berkas Resmi Wajib.",
            '',
            '## Dokumentasi & Metadata Terstruktur',
            "- [LLMs Full Context]({$base}/llms-full.txt): Dokumentasi lengkap arsitektur model, bobot indikator, regulasi Desil, dan data sistem.",
            "- [SEO & Schema JSON]({$base}/seo.json): Metadata JSON terstruktur untuk mesin pencari dan agen AI.",
            "- [Sitemap XML]({$base}/sitemap.xml): Peta seluruh halaman publik termasuk halaman detail rumah warga.",
        ];

        return response(implode("\n", $lines) . "\n", 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    /**
     * Dokumentasi Lengkap AI/LLM (/llms-full.txt)
     */
    public function llmsFull()
    {
        $base = url('/');
        $totalWarga = DataRumah::count();
        $modelAktif = ModelAi::where('status_aktif', 'aktif')->first() ?? ModelAi::orderByDesc('tgl_pembuatan')->first();
        $hasBestPt = file_exists(storage_path('app/models/yolo11n_palanro_best.pt')) || file_exists(storage_path('app/models/best.pt'));
        $visionModel = $hasBestPt ? 'YOLO11n-cls (best.pt)' : 'YOLOv8s-worldv2';

        $kriteriaGrouped = KriteriaIndikator::orderBy('id_kriteria')->get()->groupBy('nama_indikator');
        $regulasiList = RegulasiDesil::where('status_aktif', true)->orderBy('urutan')->get();

        $visionText = $hasBestPt
            ? "YOLO11n-cls (best.pt) terlatih (fallback: YOLOv8s-worldv2)."
            : "YOLOv8s-worldv2 (Zero-Shot fallback, siap ditingkatkan ke YOLO11n-cls best.pt setelah training).";

        $olsText = $modelAktif
            ? "Regresi Linear Berganda Ordinary Least Squares (OLS) aktif (#{$modelAktif->id_model}, R²=" . round(((float) $modelAktif->akurasi_r_squared) * 100, 1) . "%)."
            : "Regresi Linear Berganda Ordinary Least Squares (OLS) baseline (siap dilatih via Database/CSV di /admin#training).";

        $out = [
            '# PAL-SIBAS.AI — Dokumentasi Lengkap Sistem',
            '',
            '## 1. Identitas Instansi & Wilayah',
            '- Instansi: Pemerintah Kelurahan Palanro, Kecamatan Mallusetasi, Kabupaten Barru, Sulawesi Selatan 90753',
            '- Alamat: Jl. Andi Bau Massepe, Kel. Palanro, Kec. Mallusetasi, Kab. Barru',
            "- URL Utama: {$base}",
            "- Total Hunian Terdata Saat Ini: {$totalWarga} Rumah",
            '',
            '## 2. Arsitektur Dual-Model AI',
            "- Model 1 (Mata / Vision): {$visionText}",
            '- Fungsi Model 1: Memvalidasi foto fisik rumah vs non-rumah (bukan_rumah) dan mengekstraksi skor kondisi 4 sisi (25 = Rusak Berat, 15 = Rusak Sedang, 0 = Kokoh/Permanen).',
            "- Model 2 (Otak / Skoring): {$olsText}",
            '- Fungsi Model 2: Menghitung Total Skor Kerentanan (0-100) dan menetapkan kategori Desil penerima bansos.',
            '',
            '## 3. Indikator Penilaian 4 Sisi Rumah',
        ];

        foreach ($kriteriaGrouped as $kategori => $items) {
            $out[] = "### {$kategori}";
            foreach ($items as $it) {
                $out[] = "- {$it->sub_kondisi}: +{$it->bobot_poin} Poin";
            }
        }

        $out[] = '';
        $out[] = '## 4. Klasifikasi Desil & Program Bantuan Resmi';
        foreach ($regulasiList as $reg) {
            $out[] = "- {$reg->badge_desil} | {$reg->judul} | {$reg->label_alokasi}: {$reg->nilai_alokasi} {$reg->satuan_alokasi} | Lembaga: {$reg->lembaga} | Dasar Hukum: {$reg->dasar_hukum}";
        }

        $out[] = '';
        $out[] = '## 5. Berkas Resmi Wajib Penerima Bansos';
        $out[] = '- 1. KTP Elektronik (e-KTP) — Wajib Mutlak';
        $out[] = '- 2. Kartu Keluarga (KK) — Wajib';
        $out[] = '- 3. Bukti Penguasaan Tanah (SHM / Girik / SKPT) — Wajib RTLH';
        $out[] = '- 4. Foto Faktual 4 Sisi Rumah (Depan, Samping Kiri, Samping Kanan, Belakang) — Wajib Survei';

        $out[] = '';
        $out[] = '## 6. Kebijakan Privasi Publik';
        $out[] = '- Data NIK warga pada halaman publik (/data-rumah dan /data-rumah/detail/{id}) disamarkan menggunakan tanda bintang (*) demi perlindungan data pribadi.';
        $out[] = '- Halaman administrasi (/admin) dan berkas sensitif (/storage/ktp, /storage/berkas_kk, /storage/berkas_tanah) diblokir dari indeksasi crawler melalui robots.txt.';

        return response(implode("\n", $out) . "\n", 200)
            ->header('Content-Type', 'text/plain; charset=utf-8');
    }

    /**
     * Metadata JSON Terstruktur (/seo.json)
     */
    public function seoJson()
    {
        $base = url('/');
        $modelAktif = ModelAi::where('status_aktif', 'aktif')->first() ?? ModelAi::orderByDesc('tgl_pembuatan')->first();
        $hasBestPt = file_exists(storage_path('app/models/yolo11n_palanro_best.pt')) || file_exists(storage_path('app/models/best.pt'));

        $payload = [
            '@context' => 'https://schema.org',
            '@type' => 'GovernmentService',
            'name' => 'PAL-SIBAS.AI - Sistem Prediksi Kelayakan Bantuan Sosial Kelurahan Palanro',
            'url' => $base,
            'serviceType' => 'Evaluasi Kelayakan Bantuan Sosial Hunian Warga (PKH, BPNT, Beras CPP)',
            'provider' => [
                '@type' => 'GovernmentOrganization',
                'name' => 'Pemerintah Kelurahan Palanro',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Jl. Andi Bau Massepe, Kel. Palanro',
                    'addressLocality' => 'Kecamatan Mallusetasi, Kabupaten Barru',
                    'addressRegion' => 'Sulawesi Selatan',
                    'postalCode' => '90753',
                    'addressCountry' => 'ID',
                ],
            ],
            'ai_pipeline' => [
                'vision_model' => $hasBestPt ? 'YOLO11n-cls (best.pt)' : 'YOLOv8s-worldv2',
                'fallback_vision_model' => 'YOLOv8s-worldv2',
                'scoring_model' => 'Multiple Linear Regression (OLS)',
                'active_ols_model_id' => $modelAktif?->id_model,
                'active_ols_r_squared' => $modelAktif ? (float) $modelAktif->akurasi_r_squared : null,
            ],
            'statistics' => [
                'total_rumah_terdata' => DataRumah::count(),
            ],
            'public_endpoints' => [
                'beranda' => $base . '/',
                'prediksi' => $base . '/prediksi',
                'data_rumah' => $base . '/data-rumah',
                'kriteria' => $base . '/kriteria',
                'sitemap_xml' => $base . '/sitemap.xml',
                'robots_txt' => $base . '/robots.txt',
                'llms_txt' => $base . '/llms.txt',
                'llms_full_txt' => $base . '/llms-full.txt',
            ],
            'regulasi_desil' => RegulasiDesil::where('status_aktif', true)->orderBy('urutan')->get([
                'kode_desil', 'badge_desil', 'lembaga', 'judul', 'label_alokasi', 'nilai_alokasi', 'satuan_alokasi', 'dasar_hukum'
            ]),
        ];

        return response()->json($payload, 200, [], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
}
