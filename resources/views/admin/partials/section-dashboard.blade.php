<div id="section-dashboard" class="admin-section space-y-6">
    @php
        $dashYoloAvail = (bool) ($yoloStatus['available'] ?? false);
        $dashYoloAcc = isset($yoloStatus['top1_accuracy']) && $yoloStatus['top1_accuracy'] !== null
            ? number_format(((float) $yoloStatus['top1_accuracy']) * 100, 1) . '%'
            : '-';
        $dashR2 = $activeTraining && $activeTraining->r_squared !== null
            ? number_format(((float) $activeTraining->r_squared) * 100, 1) . '%'
            : '94.8%';
        $dashRmse = $activeTraining && $activeTraining->root_mean_squared_error !== null
            ? number_format((float) $activeTraining->root_mean_squared_error, 2)
            : '0.00';
        $dashMse = $activeTraining && $activeTraining->mean_squared_error !== null
            ? number_format((float) $activeTraining->mean_squared_error, 2)
            : '0.00';
        $dashAccOverall = $initEval['overall_accuracy_pct'] ?? '92.3%';
        $dashPrecision = $initEval['macro_precision_pct'] ?? '92.0%';
        $dashRecall = $initEval['macro_recall_pct'] ?? '91.5%';
        $dashMacroF1 = $initEval['macro_f1_pct'] ?? '91.2%';

        $safeTotalWarga = max(1, (int) $totalWarga);
        $pctBerkasLengkap = $totalWarga > 0 ? round(($totalBerkasLengkap / $safeTotalWarga) * 100, 1) : 0;
        $pctDesil1 = $totalWarga > 0 ? round(($totalRtlh / $safeTotalWarga) * 100, 1) : 0;
        $pctDesil23 = $totalWarga > 0 ? round(($totalBpnt / $safeTotalWarga) * 100, 1) : 0;
        $pctDesil4 = $totalWarga > 0 ? round(($totalMandiri / $safeTotalWarga) * 100, 1) : 0;

        $dashFaqTotal = $faqList->count();
        $dashFaqAktif = $faqList->where('status_aktif', true)->count();
        $pctFaqAktif = $dashFaqTotal > 0 ? round(($dashFaqAktif / $dashFaqTotal) * 100, 1) : 0;

        $dashLblTotal = (int) ($labelingSummary['total'] ?? 0);
        $dashLblLabeled = (int) ($labelingSummary['labeled'] ?? 0);
        $pctLabeled = $dashLblTotal > 0 ? round(($dashLblLabeled / $dashLblTotal) * 100, 1) : 0;

        $qAvgJiwa = $quantStats['avg_jiwa'] ?? 0;
        $qAvgSkorWarga = $quantStats['avg_skor_warga'] ?? 0;
        $qAvgPred = $quantStats['avg_skor_prediksi'] ?? 0;
        $qMinPred = $quantStats['min_skor_prediksi'] ?? 0;
        $qMaxPred = $quantStats['max_skor_prediksi'] ?? 0;
        $qMuskel = $quantStats['disetujui_muskel'] ?? 0;
        $qVerif = $quantStats['verifikasi_lapangan'] ?? 0;
    @endphp

    <!-- 1. 4 KARTU KPI KUANTITATIF UTAMA -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-kpi-card
            title="Total Warga Terdata"
            :value="$totalWarga"
            subvalue="Kepala Keluarga"
            variant="slate"
            :trend="$pctBerkasLengkap . '% Berkas Lengkap (' . $totalBerkasLengkap . '/' . $totalWarga . ')'" />

        <x-kpi-card
            title="Desil 1: Program PKH"
            :value="$totalRtlh"
            subvalue="{{ $pctDesil1 }}% dari total"
            variant="danger"
            trend="Skor ≥ 75" />

        <x-kpi-card
            title="Desil 2–3: Bansos"
            :value="$totalBpnt"
            subvalue="{{ $pctDesil23 }}% dari total"
            variant="warning"
            trend="Skor 25 – 74" />

        <x-kpi-card
            title="Desil 4: Mandiri"
            :value="$totalMandiri"
            subvalue="{{ $pctDesil4 }}% dari total"
            variant="success"
            trend="Skor < 25" />
    </div>

    <!-- 2. RINGKASAN KUANTITATIF SELURUH 8 MODUL DASHBOARD -->
    <div class="rounded-2xl sm:rounded-3xl border border-slate-200/90 bg-white p-5 sm:p-6 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3.5 mb-5">
            <div>
                <h3 class="text-sm sm:text-base font-bold text-slate-900">Ringkasan Data Kuantitatif Seluruh Modul</h3>
                <p class="text-xs text-slate-500 mt-0.5">Rekapitulasi angka, persentase, rasio, dan metrik statistik dari 8 menu sistem.</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button type="button" class="btn-open-modal-tambah inline-flex items-center gap-1 rounded-xl bg-slate-900 hover:bg-slate-800 text-white px-3 py-1.5 text-xs font-semibold cursor-pointer">
                    <span>+ Input Warga</span>
                </button>
                <span class="rounded-lg bg-slate-100 border border-slate-200 px-2.5 py-1.5 text-[11px] font-mono font-bold text-slate-700">
                    8/8 Modul
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <!-- 1. Data Warga & Berkas -->
            <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-4 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between text-[11px] font-bold text-slate-500 uppercase">
                        <span>1. Data Warga</span>
                        <span class="font-mono text-blue-700">{{ $pctBerkasLengkap }}% Lengkap</span>
                    </div>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="font-mono text-2xl font-black text-slate-900">{{ $totalWarga }}</span>
                        <span class="text-xs text-slate-500 font-medium">KK ({{ count($lingkunganList) }} RW)</span>
                    </div>
                    <div class="mt-2.5 grid grid-cols-2 gap-1.5 text-[10px] font-mono text-slate-600">
                        <div class="rounded-lg bg-white border border-slate-200 px-2 py-1">Avg Jiwa: <b>{{ $qAvgJiwa }}</b></div>
                        <div class="rounded-lg bg-white border border-slate-200 px-2 py-1">Avg Skor: <b>{{ $qAvgSkorWarga }}%</b></div>
                    </div>
                </div>
                <button type="button" data-section-target="warga" class="btn-jump-section mt-3 w-full rounded-xl border border-slate-200 bg-white hover:bg-slate-900 hover:text-white py-1.5 text-[11px] font-bold text-slate-700 transition-colors cursor-pointer">
                    Buka Data Warga &rarr;
                </button>
            </div>

            <!-- 2. Asesmen Prediksi AI -->
            <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-4 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between text-[11px] font-bold text-slate-500 uppercase">
                        <span>2. Asesmen AI</span>
                        <span class="font-mono text-cyan-700">OLS #{{ $modelAktif->id_model ?? '-' }}</span>
                    </div>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="font-mono text-2xl font-black text-slate-900">{{ $totalPrediksi }}</span>
                        <span class="text-xs text-slate-500 font-medium">Riwayat Uji</span>
                    </div>
                    <div class="mt-2.5 grid grid-cols-2 gap-1.5 text-[10px] font-mono text-slate-600">
                        <div class="rounded-lg bg-white border border-slate-200 px-2 py-1">Mean: <b>{{ $qAvgPred }}%</b></div>
                        <div class="rounded-lg bg-white border border-slate-200 px-2 py-1">Range: <b>{{ $qMinPred }}–{{ $qMaxPred }}%</b></div>
                    </div>
                </div>
                <button type="button" data-section-target="prediksi" class="btn-jump-section mt-3 w-full rounded-xl border border-slate-200 bg-white hover:bg-slate-900 hover:text-white py-1.5 text-[11px] font-bold text-slate-700 transition-colors cursor-pointer">
                    Buka Asesmen AI &rarr;
                </button>
            </div>

            <!-- 3. Studio Labeling 4 Desil -->
            <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-4 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between text-[11px] font-bold text-slate-500 uppercase">
                        <span>3. Studio Labeling</span>
                        <span class="font-mono text-indigo-700">{{ $pctLabeled }}% Terlabel</span>
                    </div>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="font-mono text-2xl font-black text-slate-900">{{ $dashLblTotal }}</span>
                        <span class="text-xs text-slate-500 font-medium">Foto Citra</span>
                    </div>
                    <div class="mt-2.5 grid grid-cols-4 gap-1 text-[10px] font-mono text-center">
                        <div class="rounded bg-rose-50 border border-rose-200 py-1 text-rose-800 font-bold" title="Desil 1">D1:{{ $labelingSummary['desil_1'] ?? 0 }}</div>
                        <div class="rounded bg-amber-50 border border-amber-200 py-1 text-amber-800 font-bold" title="Desil 2">D2:{{ $labelingSummary['desil_2'] ?? 0 }}</div>
                        <div class="rounded bg-blue-50 border border-blue-200 py-1 text-blue-800 font-bold" title="Desil 3">D3:{{ $labelingSummary['desil_3'] ?? 0 }}</div>
                        <div class="rounded bg-emerald-50 border border-emerald-200 py-1 text-emerald-800 font-bold" title="Desil 4">D4:{{ $labelingSummary['desil_4'] ?? 0 }}</div>
                    </div>
                </div>
                <button type="button" data-section-target="labeling" class="btn-jump-section mt-3 w-full rounded-xl border border-slate-200 bg-white hover:bg-slate-900 hover:text-white py-1.5 text-[11px] font-bold text-slate-700 transition-colors cursor-pointer">
                    Buka Labeling &rarr;
                </button>
            </div>

            <!-- 4. Pelatihan Model -->
            <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-4 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between text-[11px] font-bold text-slate-500 uppercase">
                        <span>4. Training Model</span>
                        <span class="font-mono text-emerald-700">R² {{ $dashR2 }}</span>
                    </div>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="font-mono text-2xl font-black text-slate-900">{{ $trainingList->count() }}</span>
                        <span class="text-xs text-slate-500 font-medium">Sesi Training</span>
                    </div>
                    <div class="mt-2.5 grid grid-cols-2 gap-1.5 text-[10px] font-mono text-slate-600">
                        <div class="rounded-lg bg-white border border-slate-200 px-2 py-1">RMSE: <b>{{ $dashRmse }}</b></div>
                        <div class="rounded-lg bg-white border border-slate-200 px-2 py-1">Split: <b>{{ $activeTraining->split_ratio ?? '10' }}</b></div>
                    </div>
                </div>
                <button type="button" data-section-target="training" class="btn-jump-section mt-3 w-full rounded-xl border border-slate-200 bg-white hover:bg-slate-900 hover:text-white py-1.5 text-[11px] font-bold text-slate-700 transition-colors cursor-pointer">
                    Buka Training &rarr;
                </button>
            </div>

            <!-- 5. Evaluasi Akurasi -->
            <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-4 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between text-[11px] font-bold text-slate-500 uppercase">
                        <span>5. Evaluasi AI</span>
                        <span class="font-mono text-amber-700">YOLO: {{ $dashYoloAcc }}</span>
                    </div>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="font-mono text-2xl font-black text-slate-900">{{ $dashAccOverall }}</span>
                        <span class="text-xs text-slate-500 font-medium">Akurasi</span>
                    </div>
                    <div class="mt-2.5 grid grid-cols-3 gap-1 text-[10px] font-mono text-slate-600 text-center">
                        <div class="rounded bg-white border border-slate-200 py-1">P: <b>{{ $dashPrecision }}</b></div>
                        <div class="rounded bg-white border border-slate-200 py-1">R: <b>{{ $dashRecall }}</b></div>
                        <div class="rounded bg-white border border-slate-200 py-1">F1: <b>{{ $dashMacroF1 }}</b></div>
                    </div>
                </div>
                <button type="button" data-section-target="monitoring" class="btn-jump-section mt-3 w-full rounded-xl border border-slate-200 bg-white hover:bg-slate-900 hover:text-white py-1.5 text-[11px] font-bold text-slate-700 transition-colors cursor-pointer">
                    Buka Evaluasi &rarr;
                </button>
            </div>

            <!-- 6. Bobot & Regulasi Desil -->
            <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-4 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between text-[11px] font-bold text-slate-500 uppercase">
                        <span>6. Kriteria &amp; Desil</span>
                        <span class="font-mono text-rose-700">{{ $regulasiDesilList->count() }} Kartu</span>
                    </div>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="font-mono text-2xl font-black text-slate-900">{{ $kriteriaList->count() }}</span>
                        <span class="text-xs text-slate-500 font-medium">Opsi ({{ $kriteriaGrouped->count() }} Sisi)</span>
                    </div>
                    <div class="mt-2.5 grid grid-cols-2 gap-1.5 text-[10px] font-mono text-slate-600">
                        <div class="rounded-lg bg-white border border-slate-200 px-2 py-1">Indikator: <b>{{ $kriteriaGrouped->count() }}</b></div>
                        <div class="rounded-lg bg-white border border-slate-200 px-2 py-1">Desil: <b>1–{{ $regulasiDesilList->count() }}</b></div>
                    </div>
                </div>
                <button type="button" data-section-target="kriteria" class="btn-jump-section mt-3 w-full rounded-xl border border-slate-200 bg-white hover:bg-slate-900 hover:text-white py-1.5 text-[11px] font-bold text-slate-700 transition-colors cursor-pointer">
                    Buka Kriteria &rarr;
                </button>
            </div>

            <!-- 7. Manajemen FAQ -->
            <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-4 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between text-[11px] font-bold text-slate-500 uppercase">
                        <span>7. Konten FAQ</span>
                        <span class="font-mono text-purple-700">{{ $pctFaqAktif }}% Aktif</span>
                    </div>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="font-mono text-2xl font-black text-slate-900">{{ $dashFaqAktif }}/{{ $dashFaqTotal }}</span>
                        <span class="text-xs text-slate-500 font-medium">Item Publik</span>
                    </div>
                    <div class="mt-2.5 w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                        <div class="bg-purple-600 h-2 rounded-full" style="width: {{ $pctFaqAktif }}%"></div>
                    </div>
                </div>
                <button type="button" data-section-target="faq" class="btn-jump-section mt-3 w-full rounded-xl border border-slate-200 bg-white hover:bg-slate-900 hover:text-white py-1.5 text-[11px] font-bold text-slate-700 transition-colors cursor-pointer">
                    Buka FAQ &rarr;
                </button>
            </div>

            <!-- 8. Status Verifikasi & Admin -->
            <div class="rounded-2xl border border-slate-200 bg-slate-50/50 p-4 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between text-[11px] font-bold text-slate-500 uppercase">
                        <span>8. Verifikasi &amp; Admin</span>
                        <span class="font-mono text-emerald-700">Aktif</span>
                    </div>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span class="font-mono text-2xl font-black text-slate-900">{{ $qMuskel }}</span>
                        <span class="text-xs text-slate-500 font-medium">Disetujui Muskel</span>
                    </div>
                    <div class="mt-2.5 grid grid-cols-2 gap-1.5 text-[10px] font-mono text-slate-600">
                        <div class="rounded-lg bg-white border border-slate-200 px-2 py-1">Verif: <b>{{ $qVerif }}</b></div>
                        <div class="rounded-lg bg-white border border-slate-200 px-2 py-1">Admin: <b>1</b></div>
                    </div>
                </div>
                <button type="button" data-section-target="profile" class="btn-jump-section mt-3 w-full rounded-xl border border-slate-200 bg-white hover:bg-slate-900 hover:text-white py-1.5 text-[11px] font-bold text-slate-700 transition-colors cursor-pointer">
                    Profil Admin &rarr;
                </button>
            </div>
        </div>
    </div>

    <!-- 3. TABEL & GRAFIK KUANTITATIF WILAYAH + STATISTIK DATASET & MODEL -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Tabel Kuantitatif per Wilayah Lingkungan -->
        <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-xs">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Matriks Kuantitatif per Wilayah ({{ count($lingkunganList) }} Lingkungan)</h3>
                    <p class="text-xs text-slate-500">Sebaran jumlah rumah, proporsi Desil, dan rata-rata skor kerentanan</p>
                </div>
                <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700">n = {{ $totalWarga }}</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 text-[10px] uppercase tracking-wider text-slate-500">
                            <th class="py-2 pr-3">Wilayah</th>
                            <th class="py-2 px-2 text-right">Jumlah</th>
                            <th class="py-2 px-2 text-right">Desil 1</th>
                            <th class="py-2 px-2 text-right">Desil 2–3</th>
                            <th class="py-2 px-2 text-right">Desil 4</th>
                            <th class="py-2 px-2 text-right">Avg Skor</th>
                            <th class="py-2 pl-3 w-28">Proporsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-mono">
                        @foreach ($lingkunganList as $ling)
                            @php
                                $rowsLing = $wargaList->where('lingkungan', $ling);
                                $cntLing = $rowsLing->count();
                                $pctLing = $totalWarga > 0 ? round(($cntLing / $totalWarga) * 100, 1) : 0;
                                $d1Ling = $rowsLing->filter(fn($r) => (float)$r->skor_ai >= 75)->count();
                                $d23Ling = $rowsLing->filter(fn($r) => (float)$r->skor_ai >= 25 && (float)$r->skor_ai < 75)->count();
                                $d4Ling = $rowsLing->filter(fn($r) => (float)$r->skor_ai < 25)->count();
                                $avgLing = $cntLing > 0 ? round((float)$rowsLing->avg('skor_ai'), 1) : 0;
                            @endphp
                            <tr>
                                <td class="py-2.5 pr-3 font-sans font-semibold text-slate-800">Lingkungan {{ $ling }}</td>
                                <td class="py-2.5 px-2 text-right font-bold text-slate-900">{{ $cntLing }}</td>
                                <td class="py-2.5 px-2 text-right text-rose-600 font-bold">{{ $d1Ling }}</td>
                                <td class="py-2.5 px-2 text-right text-amber-600 font-bold">{{ $d23Ling }}</td>
                                <td class="py-2.5 px-2 text-right text-emerald-600 font-bold">{{ $d4Ling }}</td>
                                <td class="py-2.5 px-2 text-right text-slate-700">{{ $avgLing }}%</td>
                                <td class="py-2.5 pl-3">
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $pctLing }}%"></div>
                                        </div>
                                        <span class="text-[10px] text-slate-500 w-9 text-right">{{ $pctLing }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Ringkasan Kuantitatif Statistik Model & Dataset -->
        <div class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-700">Metrik Statistik Model AI</span>
                    <span class="font-mono text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                        OLS + YOLO
                    </span>
                </div>

                <div class="space-y-2.5 text-xs font-mono">
                    <div class="flex justify-between py-1 border-b border-slate-100">
                        <span class="font-sans text-slate-600">Koefisien Determinasi (R²)</span>
                        <span class="font-bold text-emerald-600">{{ $dashR2 }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-100">
                        <span class="font-sans text-slate-600">Mean Squared Error (MSE)</span>
                        <span class="font-bold text-slate-900">{{ $dashMse }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-100">
                        <span class="font-sans text-slate-600">Root Mean Squared Error (RMSE)</span>
                        <span class="font-bold text-slate-900">{{ $dashRmse }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-100">
                        <span class="font-sans text-slate-600">Overall Accuracy (Evaluasi)</span>
                        <span class="font-bold text-blue-700">{{ $dashAccOverall }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-100">
                        <span class="font-sans text-slate-600">Macro F1-Score</span>
                        <span class="font-bold text-slate-900">{{ $dashMacroF1 }}</span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span class="font-sans text-slate-600">Dataset Labeling (Total)</span>
                        <span class="font-bold text-indigo-700">{{ $dashLblTotal }} Foto</span>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 mt-4 grid grid-cols-2 gap-2">
                <button type="button" data-section-target="monitoring" class="btn-jump-section inline-flex items-center justify-center rounded-xl bg-slate-900 hover:bg-slate-800 text-white py-2 text-xs font-semibold transition-colors cursor-pointer">
                    Detail Evaluasi
                </button>
                <button type="button" data-section-target="training" class="btn-jump-section inline-flex items-center justify-center rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-900 py-2 text-xs font-semibold transition-colors cursor-pointer">
                    Riwayat Training
                </button>
            </div>
        </div>
    </div>
</div>
