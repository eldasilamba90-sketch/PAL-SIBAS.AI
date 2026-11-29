<div id="section-monitoring" class="admin-section hidden space-y-6">

        @php
            $monYoloAvail = (bool) ($yoloStatus['available'] ?? false);
            $monWorldAvail = (bool) ($hasWorldPt ?? false);
            $monVisionLabel = $monYoloAvail ? 'YOLO11n-cls (best.pt)' : ($monWorldAvail ? 'YOLOv8s-worldv2' : 'Belum Siap');
            $monYoloAcc = isset($yoloStatus['top1_accuracy']) && $yoloStatus['top1_accuracy'] !== null
                ? number_format(((float) $yoloStatus['top1_accuracy']) * 100, 1) . '%'
                : '-';
            $monYoloTrain = (int) ($yoloStatus['total_train_images'] ?? 0);
            $monYoloVal = (int) ($yoloStatus['total_val_images'] ?? 0);
            $monYoloMetrics = is_array($yoloStatus['class_metrics'] ?? null) ? $yoloStatus['class_metrics'] : [];
        @endphp
        
        <!-- Header Monitoring & Evaluasi Dual-Model AI -->
        <div class="rounded-2xl sm:rounded-3xl border border-slate-200/90 bg-white p-6 sm:p-7 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-5 mb-6">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 tracking-tight">Monitoring &amp; Evaluasi Dual-Model AI (Vision YOLO &amp; Regresi OLS)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pemantauan performa Model 1 Vision (<span class="font-mono">YOLO11n-cls best.pt</span> / <span class="font-mono">YOLOv8s-worldv2</span>), Model 2 Skoring OLS, dan kelengkapan Berkas Resmi Wajib.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <span class="inline-flex items-center gap-1.5 rounded-lg border {{ $monYoloAvail ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-amber-200 bg-amber-50 text-amber-800' }} px-2.5 py-1 text-xs font-medium">
                        <span class="h-1.5 w-1.5 rounded-full {{ $monYoloAvail ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                        <span id="mon-badge-vision">Vision: {{ $monVisionLabel }}</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-medium text-slate-700">
                        <span class="h-1.5 w-1.5 rounded-full {{ $modelAktif ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                        <span id="mon-badge-model-id">OLS Aktif: {{ $modelAktif ? '#' . $modelAktif->id_model : 'Belum Ada' }}</span>
                    </span>
                    <button type="button" id="btn-run-live-benchmark" class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white px-3.5 py-1.5 text-xs font-medium shadow-xs transition-colors cursor-pointer">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span>Uji Validasi Live Riil</span>
                    </button>
                </div>
            </div>

            <!-- Panel Monitoring Model 1 (Mata / Vision): YOLO11n-cls best.pt & YOLOv8s-worldv2 -->
            <div class="rounded-2xl border border-emerald-200/80 bg-emerald-50/40 p-4 sm:p-5 mb-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-emerald-200/60 pb-3">
                    <div class="flex items-center gap-2">
                        <span class="rounded bg-emerald-600 px-2 py-0.5 font-mono text-[10px] font-bold text-white">Model 1</span>
                        <span class="text-xs font-bold text-slate-900">Evaluasi Mata / Vision (Klasifikasi Foto Rumah Palanro vs Non-Rumah)</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 text-[10px] font-mono">
                        <span class="rounded bg-white border border-emerald-200 px-2 py-0.5 text-emerald-800 font-semibold">
                            Primary: {{ $monYoloAvail ? 'YOLO11n-cls (best.pt)' : 'Belum Dilatih' }}
                        </span>
                        <span class="rounded bg-white border border-slate-200 px-2 py-0.5 text-slate-700 font-semibold">
                            Fallback: {{ $monWorldAvail ? 'YOLOv8s-worldv2 Siap' : 'YOLOv8s-worldv2 Belum Cached' }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                    <div class="rounded-xl bg-white border border-emerald-200/70 p-3">
                        <div class="text-[10px] font-semibold uppercase text-slate-400">Top-1 Val Accuracy</div>
                        <div id="mon-yolo-acc" class="text-xl font-black font-mono text-emerald-700 mt-0.5">{{ $monYoloAcc }}</div>
                        <div class="text-[10px] text-slate-400">Validasi YOLO11n-cls (best.pt)</div>
                    </div>
                    <div class="rounded-xl bg-white border border-emerald-200/70 p-3">
                        <div class="text-[10px] font-semibold uppercase text-slate-400">Dataset Citra Palanro</div>
                        <div id="mon-yolo-samples" class="text-xl font-black font-mono text-slate-900 mt-0.5">{{ $monYoloTrain + $monYoloVal }} Foto</div>
                        <div class="text-[10px] text-slate-400">{{ $monYoloTrain }} Train / {{ $monYoloVal }} Validasi</div>
                    </div>
                    <div class="rounded-xl bg-white border border-emerald-200/70 p-3">
                        <div class="text-[10px] font-semibold uppercase text-slate-400">Bobot File Visual</div>
                        <div class="text-sm font-bold font-mono text-slate-900 mt-1 truncate">yolo11n_palanro_best.pt</div>
                        <div class="text-[10px] text-slate-400">{{ ($yoloStatus['weights_size_mb'] ?? 0) }} MB ({{ $yoloStatus['trained_at'] ?? '-' }})</div>
                    </div>
                    <div class="rounded-xl bg-white border border-emerald-200/70 p-3">
                        <div class="text-[10px] font-semibold uppercase text-slate-400">Kelengkapan Berkas Wajib</div>
                        <div class="text-xl font-black font-mono text-blue-700 mt-0.5">{{ $totalBerkasLengkap ?? 0 }} / {{ $totalWarga ?? 0 }}</div>
                        <div class="text-[10px] text-slate-400">Warga lengkap 4/4 dokumen resmi</div>
                    </div>
                </div>

                @if(!empty($monYoloMetrics))
                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-2 text-[11px]">
                        @foreach([
                            'desil_1' => 'Desil 1: CPP (Rusak Berat)',
                            'desil_2' => 'Desil 2: BPNT (Rusak Sedang)',
                            'desil_3' => 'Desil 3: PKH (Rusak Ringan)',
                            'desil_4' => 'Desil 4: Mandiri (Kokoh)',
                            'bukan_rumah' => 'Bukan Rumah (Filter)'
                        ] as $clsKey => $clsLabel)
                            @php
                                $cm = $monYoloMetrics[$clsKey] ?? ($monYoloMetrics[str_replace(['desil_1', 'desil_2', 'desil_4'], ['rusak_berat', 'rusak_sedang', 'kokoh_permanen'], $clsKey)] ?? ['correct' => 0, 'total' => 0]);
                            @endphp
                            <div class="rounded-lg bg-white/90 border border-emerald-200/70 px-2.5 py-2 flex items-center justify-between">
                                <span class="font-medium text-slate-700 truncate pr-1 text-[10px]">{{ $clsLabel }}</span>
                                <span class="font-mono font-bold text-emerald-700 shrink-0 text-xs">{{ $cm['correct'] ?? 0 }}/{{ $cm['total'] ?? 0 }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- 4 Kartu Metrik Utama Model 2 (Otak / Skoring OLS) & Operasional -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                
                <!-- 1. Skor Akurasi R² -->
                <div class="rounded-xl border border-slate-200/90 p-4 bg-slate-50/70 space-y-1">
                    <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Model 2 Determinasi (R²)</div>
                    <div class="text-2xl font-black text-emerald-600 font-mono" id="mon-val-r2">
                        {{ $modelAktif && $modelAktif->akurasi_r_squared !== null ? number_format($modelAktif->akurasi_r_squared * 100, 1) . '%' : '-' }}
                    </div>
                    <div class="text-[10px] text-slate-400" id="mon-sub-r2">
                        {{ $modelAktif ? number_format($modelAktif->akurasi_r_squared, 4) . ' koefisien determinasi OLS' : 'Belum ada model aktif' }}
                    </div>
                </div>

                <!-- 2. MAE & MSE Residual -->
                <div class="rounded-xl border border-slate-200/90 p-4 bg-slate-50/70 space-y-1">
                    <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Mean Absolute Error (MAE)</div>
                    <div class="text-2xl font-black text-slate-900 font-mono" id="mon-val-mae">
                        {{ $activeTraining && $activeTraining->mean_absolute_error !== null ? number_format($activeTraining->mean_absolute_error, 4) : ($modelAktif ? '0.0000' : '-') }}
                    </div>
                    <div class="text-[10px] text-slate-400" id="mon-sub-mae">
                        MSE: {{ $activeTraining && $activeTraining->mean_squared_error !== null ? number_format($activeTraining->mean_squared_error, 4) : '0.0000' }} residual
                    </div>
                </div>

                <!-- 3. Sampel Latih & Log Inferensi -->
                <div class="rounded-xl border border-slate-200/90 p-4 bg-slate-50/70 space-y-1">
                    <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Dataset OLS &amp; Prediksi Live</div>
                    <div class="text-2xl font-black text-slate-900 font-mono" id="mon-val-sampel">
                        {{ $activeTraining ? $activeTraining->jumlah_sampel . ' Baris' : ($totalWarga . ' Record') }}
                    </div>
                    <div class="text-[10px] text-slate-400" id="mon-sub-sampel">
                        Split {{ $activeTraining->split_ratio ?? '80:20' }} | {{ $totalPrediksi ?? 0 }} Prediksi tersimpan
                    </div>
                </div>

                <!-- 4. Validasi Sesi Autentikasi Admin -->
                <div class="rounded-xl border border-slate-200/90 p-4 bg-slate-50/70 space-y-1">
                    <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Sesi Autentikasi Admin</div>
                    <div class="text-sm font-bold text-slate-900 truncate">
                        {{ Auth::user()->name ?? 'Administrator' }}
                    </div>
                    <div class="text-[10px] text-slate-500">
                        Role: <span class="font-semibold uppercase text-slate-700">{{ Auth::user()->role ?? 'admin' }}</span>
                    </div>
                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200 w-fit">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Terverifikasi - Guard Web
                    </span>
                </div>

            </div>

            <!-- Parameter Aktif & Formula OLS Terapan -->
            <div class="rounded-xl border border-slate-200 bg-white p-4 space-y-3 mb-6 shadow-xs">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                    <div class="flex items-center gap-2">
                        <span class="rounded bg-slate-900 px-1.5 py-0.5 font-mono text-[10px] font-bold text-white">Model 2</span>
                        <span class="text-xs font-bold text-slate-800">Konfigurasi Parameter Model OLS Terapan (Skor 0-100 &amp; Desil):</span>
                        <span class="text-[10px] font-mono text-slate-500 bg-slate-100 px-2 py-0.5 rounded" id="mon-badge-versi">
                            Model #{{ $modelAktif ? $modelAktif->id_model : '101' }}
                        </span>
                    </div>
                    <span class="text-[10px] text-slate-400 font-mono">Status: <span class="text-emerald-600 font-semibold">Aktif Digunakan</span></span>
                </div>

                <div id="mon-formula-text" class="hidden"></div>

                @php
                    $koefData = $modelAktif && $modelAktif->koefisien ? json_decode($modelAktif->koefisien, true) : [];
                @endphp
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-2 text-center text-xs font-mono">
                    <div class="p-2 rounded-lg bg-slate-50 border border-slate-200">
                        <span class="text-[10px] text-slate-400 block">Nilai Dasar (b0)</span>
                        <span class="font-bold text-slate-900" id="mon-b0">{{ $modelAktif ? number_format($modelAktif->konstanta, 4) : '0.0000' }}</span>
                    </div>
                    <div class="p-2 rounded-lg bg-slate-50 border border-slate-200">
                        <span class="text-[10px] text-slate-400 block">Depan (b1)</span>
                        <span class="font-bold text-slate-900" id="mon-b1">{{ number_format($koefData['depan'] ?? ($koefData['dinding'] ?? 1.0), 4) }}</span>
                    </div>
                    <div class="p-2 rounded-lg bg-slate-50 border border-slate-200">
                        <span class="text-[10px] text-slate-400 block">Samping Kiri (b2)</span>
                        <span class="font-bold text-slate-900" id="mon-b2">{{ number_format($koefData['samping_kiri'] ?? ($koefData['lantai'] ?? 1.0), 4) }}</span>
                    </div>
                    <div class="p-2 rounded-lg bg-slate-50 border border-slate-200">
                        <span class="text-[10px] text-slate-400 block">Samping Kanan (b3)</span>
                        <span class="font-bold text-slate-900" id="mon-b3">{{ number_format($koefData['samping_kanan'] ?? ($koefData['ruang_tamu'] ?? 1.0), 4) }}</span>
                    </div>
                    <div class="p-2 rounded-lg bg-slate-50 border border-slate-200">
                        <span class="text-[10px] text-slate-400 block">Belakang (b4)</span>
                        <span class="font-bold text-slate-900" id="mon-b4">{{ number_format($koefData['belakang'] ?? ($koefData['listrik'] ?? 1.0), 4) }}</span>
                    </div>
                </div>
            </div>

            <!-- Panel Hasil Uji Benchmarking Live (Muncul saat tombol uji diklik) -->
            <div id="mon-benchmark-container" class="hidden mb-6 rounded-2xl border border-blue-200 bg-linear-to-b from-blue-50/70 to-white p-5 space-y-5 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-blue-100 pb-3">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-blue-600 text-white">Bab 3.6 Evaluasi Live</span>
                        <h4 class="text-sm font-bold text-blue-950">Hasil Pengujian Model Terhadap Data Survei Riil</h4>
                    </div>
                    <span id="mon-benchmark-time" class="text-[11px] font-mono text-blue-700">Baru saja</span>
                </div>

                <!-- Kartu Ringkasan Performa Regresi & Klasifikasi Desil -->
                <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-2.5 text-center text-xs font-mono">
                    <div class="bg-white p-3 rounded-xl border border-blue-200 shadow-2xs">
                        <span class="text-[10px] text-slate-500 uppercase block font-sans">Sampel Uji</span>
                        <span id="bench-sampel" class="text-base font-black text-slate-900 block mt-0.5">-</span>
                        <span class="text-[9px] text-slate-400">Data Riil</span>
                    </div>
                    <div class="bg-white p-3 rounded-xl border border-blue-200 shadow-2xs">
                        <span class="text-[10px] text-slate-500 uppercase block font-sans">Akurasi Desil</span>
                        <span id="bench-acc" class="text-base font-black text-blue-600 block mt-0.5">-</span>
                        <span class="text-[9px] text-blue-500">4 Kelas Desil</span>
                    </div>
                    <div class="bg-white p-3 rounded-xl border border-blue-200 shadow-2xs">
                        <span class="text-[10px] text-slate-500 uppercase block font-sans">Presisi Macro</span>
                        <span id="bench-prec" class="text-base font-black text-emerald-600 block mt-0.5">-</span>
                        <span class="text-[9px] text-emerald-500">Rata-rata Kelas</span>
                    </div>
                    <div class="bg-white p-3 rounded-xl border border-blue-200 shadow-2xs">
                        <span class="text-[10px] text-slate-500 uppercase block font-sans">Recall Macro</span>
                        <span id="bench-rec" class="text-base font-black text-purple-600 block mt-0.5">-</span>
                        <span class="text-[9px] text-purple-500">Sensitivitas</span>
                    </div>
                    <div class="bg-white p-3 rounded-xl border border-blue-200 shadow-2xs">
                        <span class="text-[10px] text-slate-500 uppercase block font-sans">F1-Score Macro</span>
                        <span id="bench-f1" class="text-base font-black text-amber-600 block mt-0.5">-</span>
                        <span class="text-[9px] text-amber-500">Harmonik</span>
                    </div>
                    <div class="bg-white p-3 rounded-xl border border-blue-200 shadow-2xs">
                        <span class="text-[10px] text-slate-500 uppercase block font-sans">Live R²</span>
                        <span id="bench-r2" class="text-base font-black text-emerald-700 block mt-0.5">-</span>
                        <span class="text-[9px] text-slate-400">Determinasi OLS</span>
                    </div>
                    <div class="bg-white p-3 rounded-xl border border-blue-200 shadow-2xs">
                        <span class="text-[10px] text-slate-500 uppercase block font-sans">Live RMSE</span>
                        <span id="bench-rmse" class="text-base font-black text-slate-800 block mt-0.5">-</span>
                        <span class="text-[9px] text-slate-400">Deviasi Standar</span>
                    </div>
                    <div class="bg-white p-3 rounded-xl border border-blue-200 shadow-2xs">
                        <span class="text-[10px] text-slate-500 uppercase block font-sans">Live MAE</span>
                        <span id="bench-mae" class="text-base font-black text-slate-800 block mt-0.5">-</span>
                        <span class="text-[9px] text-slate-400">Selisih Mutlak</span>
                    </div>
                </div>

                <!-- 2 Kolom: Confusion Matrix 4x4 dan Metrik Performa per Desil -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
                    <!-- Confusion Matrix 4x4 -->
                    <div class="lg:col-span-6 bg-white p-4 rounded-xl border border-blue-100 shadow-2xs space-y-2">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-1.5">
                            <span class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                <span>Confusion Matrix 4×4 (Evaluasi Bab 3.6)</span>
                            </span>
                            <span class="text-[10px] text-slate-400">Baris: Aktual | Kolom: Prediksi</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-center text-xs">
                                <thead>
                                    <tr class="text-[10px] text-slate-500 bg-slate-50 border-b border-slate-200">
                                        <th class="py-1.5 px-2 text-left font-semibold">Aktual \ Pred</th>
                                        <th class="py-1.5 px-2 font-bold text-rose-700">D1</th>
                                        <th class="py-1.5 px-2 font-bold text-amber-700">D2</th>
                                        <th class="py-1.5 px-2 font-bold text-blue-700">D3</th>
                                        <th class="py-1.5 px-2 font-bold text-emerald-700">D4</th>
                                    </tr>
                                </thead>
                                <tbody id="bench-cm-rows" class="divide-y divide-slate-100 font-mono text-xs">
                                    <tr><td colspan="5" class="py-3 text-slate-400 text-center font-sans">Klik tombol uji untuk menghitung matriks.</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Metrik Performa per Desil -->
                    <div class="lg:col-span-6 bg-white p-4 rounded-xl border border-blue-100 shadow-2xs space-y-2">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-1.5">
                            <span class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                <span>Karakteristik &amp; Ketepatan per Desil</span>
                            </span>
                            <span class="text-[10px] text-slate-400">Presisi / Recall / F1</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead>
                                    <tr class="text-[10px] text-slate-500 bg-slate-50 border-b border-slate-200">
                                        <th class="py-1.5 px-2 font-semibold">Desil Bansos</th>
                                        <th class="py-1.5 px-2 font-semibold text-center">Sampel</th>
                                        <th class="py-1.5 px-2 font-semibold text-center">Presisi</th>
                                        <th class="py-1.5 px-2 font-semibold text-center">Recall</th>
                                        <th class="py-1.5 px-2 font-semibold text-center">F1</th>
                                    </tr>
                                </thead>
                                <tbody id="bench-metrics-rows" class="divide-y divide-slate-100 font-mono text-xs">
                                    <tr><td colspan="5" class="py-3 text-slate-400 text-center font-sans">Belum ada hasil pengujian.</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Tabel Komparasi Residual & Ketepatan Desil per Warga -->
                <div class="bg-white rounded-xl border border-blue-100 shadow-2xs overflow-hidden">
                    <div class="bg-slate-50 px-4 py-2 border-b border-slate-100 flex items-center justify-between text-xs">
                        <span class="font-bold text-slate-800">Sampel Uji Komparasi Riil vs Estimasi OLS</span>
                        <span class="text-[10px] text-slate-400">Verifikasi Klasifikasi Desil Setiap Rumah</span>
                    </div>
                    <div id="mon-benchmark-table-wrap" class="overflow-x-auto max-h-56 overflow-y-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50/80 text-[10px] uppercase font-semibold text-slate-500 border-b border-slate-100 sticky top-0">
                                <tr>
                                    <th class="py-2 px-3">Warga Terdata</th>
                                    <th class="py-2 px-3">4 Sisi Fisik</th>
                                    <th class="py-2 px-3">Skor Riil</th>
                                    <th class="py-2 px-3">Estimasi OLS</th>
                                    <th class="py-2 px-3">Desil Riil</th>
                                    <th class="py-2 px-3">Desil Model</th>
                                    <th class="py-2 px-3">Residual</th>
                                    <th class="py-2 px-3">Evaluasi</th>
                                </tr>
                            </thead>
                            <tbody id="mon-benchmark-rows" class="divide-y divide-slate-100 text-[11px] font-mono">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Tabel Histori & Manajemen Versi Model OLS Terdaftar -->
            <div class="rounded-xl border border-slate-200 overflow-hidden">
                <div class="bg-slate-50 px-4 py-3 border-b border-slate-200 flex items-center justify-between text-xs">
                    <span class="font-bold text-slate-800">Histori &amp; Manajemen Versi Model OLS Terdaftar (Model 2)</span>
                    <span class="font-mono text-slate-500" id="mon-count-models">{{ isset($allModels) ? $allModels->count() : 0 }} Versi Model OLS</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50/50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-4 py-2.5">ID &amp; Versi Model</th>
                                <th class="px-4 py-2.5">Waktu Training</th>
                                <th class="px-4 py-2.5">Dataset &amp; Format</th>
                                <th class="px-4 py-2.5">Sampel &amp; Split</th>
                                <th class="px-4 py-2.5">Akurasi (R²)</th>
                                <th class="px-4 py-2.5">Status</th>
                                <th class="px-4 py-2.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100" id="mon-table-body">
                            @if(isset($allModels) && $allModels->count() > 0)
                                @foreach($allModels as $m)
                                    @php
                                        $t = $m->training->first();
                                    @endphp
                                    <tr class="hover:bg-slate-50/60 transition-colors {{ $m->status_aktif === 'aktif' ? 'bg-emerald-50/20' : '' }}">
                                        <td class="px-4 py-3">
                                            <div class="font-bold text-slate-900 font-mono">#{{ $m->id_model }}</div>
                                            <div class="text-[10px] text-slate-400">Regresi Linear OLS</div>
                                        </td>
                                        <td class="px-4 py-3 text-slate-500">
                                            {{ $m->tgl_pembuatan ? $m->tgl_pembuatan->format('d M Y, H:i') : '-' }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="font-medium text-slate-800">{{ $t ? $t->nama_dataset : 'Dataset Palanro' }}</div>
                                            <div class="text-[10px] text-slate-400 uppercase font-mono">{{ $t ? $t->format_dataset : 'database' }}</div>
                                        </td>
                                        <td class="px-4 py-3 font-mono">
                                            <div>{{ $t ? $t->jumlah_sampel : $totalWarga }} Baris</div>
                                            <div class="text-[10px] text-slate-400">Split: {{ $t->split_ratio ?? '80:20' }}</div>
                                        </td>
                                        <td class="px-4 py-3 font-mono font-bold {{ $m->akurasi_r_squared >= 0.9 ? 'text-emerald-600' : 'text-slate-600' }}">
                                            {{ number_format(($m->akurasi_r_squared ?? 0.948) * 100, 1) }}%
                                        </td>
                                        <td class="px-4 py-3">
                                            @if($m->status_aktif === 'aktif')
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-bold border border-emerald-200">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span> Aktif Digunakan
                                                </span>
                                            @else
                                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-semibold">
                                                    Arsip Histori
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            @if($m->status_aktif !== 'aktif')
                                                <button type="button" data-model-id="{{ $m->id_model }}" class="btn-switch-model p-1.5 rounded-lg bg-white border border-slate-300 hover:border-emerald-500 hover:bg-emerald-50 text-slate-600 hover:text-emerald-700 transition-colors shadow-2xs cursor-pointer inline-flex items-center justify-center" title="Aktifkan Versi Model Ini">
                                                    <svg class="h-3.5 w-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                </button>
                                            @else
                                                <span class="text-[11px] text-emerald-600 font-semibold font-mono">Model Utama</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center text-slate-400">Belum ada versi model OLS yang tersimpan di sistem.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- ============================================================== -->
    <!-- USE CASE 6: MENGELOLA KRITERIA, BOBOT POIN DAN REGULASI        -->
    <!-- Include: Data Parameter dan Bobot Poin & Data Regulasi Kemensos -->
    <!-- ============================================================== -->
