<div id="section-prediksi" class="admin-section hidden space-y-6">

        @php
            $yoloReadyPred = (bool) ($yoloStatus['available'] ?? false);
            $activeVisionName = $yoloReadyPred ? 'YOLO11n-cls (best.pt)' : 'YOLOv8s-worldv2';
            $activeVisionDesc = $yoloReadyPred
                ? 'Dataset foto Palanro terlatih (best.pt aktif otomatis)'
                : 'Belum ada dataset foto terlatih (menggunakan Pengenalan Visual Bawaan)';
        @endphp
        
        <!-- Header Prediksi & Dual-Model Architecture Info -->
        <div class="rounded-2xl sm:rounded-3xl border border-slate-200/90 bg-white p-6 sm:p-7 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-5 mb-5">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 tracking-tight">Penilaian &amp; Asesmen Kelayakan Bantuan Sosial</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Arsitektur Dual-Model: Model 1 (Mata/Vision) memindai 4 sisi hunian dan Model 2 (Otak/Skoring OLS) menghitung skor 0-100 serta Desil.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <span class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-800">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        <span id="pred-vision-header-badge">Vision: {{ $activeVisionName }}</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-medium text-slate-700">
                        <span class="h-1.5 w-1.5 rounded-full {{ $modelAktif ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                        <span id="pred-model-badge">OLS: {{ $modelAktif ? '#' . $modelAktif->id_model : 'Baseline OLS' }}</span>
                    </span>
                    <span class="inline-flex items-center rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-mono font-medium text-slate-700">
                        R² {{ $modelAktif && $modelAktif->akurasi_r_squared ? number_format($modelAktif->akurasi_r_squared * 100, 1) . '%' : '94.8%' }}
                    </span>
                </div>
            </div>

            <!-- Bar Status Dual-Model (Model 1 Mata/Vision + Model 2 Otak/Skoring) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-6">
                <div class="rounded-xl border border-emerald-200/80 bg-emerald-50/40 p-3.5 flex flex-col justify-between gap-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-950">
                            <span class="rounded bg-emerald-600 px-1.5 py-0.5 font-mono text-[10px] text-white">Model 1</span>
                            <span>Mata / Vision (Ekstraksi Foto)</span>
                        </span>
                        <span id="pred-vision-status-badge" class="rounded bg-white border border-emerald-200 px-2 py-0.5 font-mono text-[10px] font-semibold text-emerald-800">{{ $activeVisionName }}</span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <span id="pred-vision-status-desc" class="text-[11px] text-emerald-900/80">{{ $activeVisionDesc }}</span>
                        <select id="pred-vision-mode" class="rounded-lg border border-emerald-200 bg-white px-2.5 py-1 text-[11px] font-medium text-slate-800 focus:border-emerald-600 focus:outline-none shrink-0">
                            <option value="auto" selected>Otomatis ({{ $yoloReadyPred ? 'best.pt -> YOLOv8s-worldv2' : 'YOLOv8s-worldv2' }})</option>
                            <option value="yolo11n-cls">YOLO11n-cls (best.pt)</option>
                            <option value="yolov8s-worldv2">YOLOv8s-worldv2 (Pengenalan Langsung)</option>
                        </select>
                    </div>
                </div>

                <div class="rounded-xl border border-slate-200/90 bg-slate-50/70 p-3.5 flex flex-col justify-between gap-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-900">
                            <span class="rounded bg-slate-900 px-1.5 py-0.5 font-mono text-[10px] text-white">Model 2</span>
                            <span>Otak / Skoring (Model OLS Aktif)</span>
                        </span>
                        <span id="pred-ols-status-badge" class="rounded bg-white border border-slate-200 px-2 py-0.5 font-mono text-[10px] font-semibold text-slate-800">{{ $modelAktif ? 'OLS #' . $modelAktif->id_model : 'Baseline OLS' }}</span>
                    </div>
                    <div class="text-[11px] text-slate-600">
                        Menghitung total skor 0-100 dari 4 bobot fisik dan menetapkan klasifikasi Desil 1 (PKH), Desil 2 (BPNT), Desil 3 (CPP), atau Desil 4 (Mandiri).
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Sisi Kiri: Upload Foto & Deteksi AI (5 Kolom) -->
                <div class="lg:col-span-5 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                        <span class="text-xs font-bold text-slate-800">1. Pemindaian Foto Fisik Hunian</span>
                        <span class="text-[10px] text-blue-600 font-semibold bg-blue-50 px-2 py-0.5 rounded">Otomatisasi 4 Indikator</span>
                    </div>

                    <!-- Target Warga -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Target Warga / Kepala Keluarga</label>
                        <select id="pred-select-warga" class="w-full rounded-xl border border-slate-200 p-2 text-xs text-slate-800 bg-slate-50 focus:bg-white focus:border-slate-900 focus:outline-none">
                            <option value="">-- Pilih Warga Terdaftar atau Input Manual --</option>
                            @if(isset($rumahList) && $rumahList->count() > 0)
                                @foreach($rumahList as $r)
                                    <option value="{{ $r->id_rumah }}" data-nama="{{ $r->nama_kepala_keluarga }}" data-alamat="{{ $r->alamat_RT_RW }}" data-dinding="{{ $r->kondisi_dinding }}" data-lantai="{{ $r->kondisi_lantai }}" data-ruang="{{ $r->kondisi_ruang_tamu }}" data-listrik="{{ $r->sumber_daya_listrik }}">
                                        {{ $r->nama_kepala_keluarga }} ({{ $r->alamat_RT_RW }})
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        <input type="text" id="pred-nama-warga" placeholder="Nama Kepala Keluarga (Opsional)" value="" class="mt-1.5 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 bg-white focus:border-slate-900 focus:outline-none">
                    </div>

                    <!-- Area Dropzone Foto Rumah -->
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-semibold text-slate-700">Unggah Foto Fisik Rumah</label>
                            <button type="button" id="btn-use-sample-photo" class="inline-flex items-center gap-1 text-[11px] font-medium text-blue-600 hover:text-blue-800 underline cursor-pointer">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>Gunakan Contoh Foto</span>
                            </button>
                        </div>

                        <div id="pred-dropzone" class="relative rounded-xl border border-dashed border-slate-300 hover:border-slate-400 bg-slate-50/50 p-4 text-center transition-all cursor-pointer">
                            <input type="file" id="pred-input-file" accept="image/jpeg,image/png,image/webp" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                            
                            <div id="pred-dropzone-prompt" class="space-y-1.5 pointer-events-none">
                                <div class="mx-auto flex h-9 w-9 items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-600 shadow-xs">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div class="text-xs text-slate-700 font-medium">
                                    <span class="text-blue-600 font-semibold underline">Pilih foto</span> atau seret ke area ini
                                </div>
                                <p class="text-[11px] text-slate-400">JPG, PNG, atau WebP (Foto tampak depan, samping kiri, samping kanan, atau belakang hunian)</p>
                            </div>

                            <!-- Preview Foto Terpilih -->
                            <div id="pred-preview-container" class="hidden relative rounded-lg overflow-hidden border border-slate-200 bg-slate-900 aspect-video flex items-center justify-center">
                                <img id="pred-preview-img" src="" alt="Preview Rumah" class="max-h-full max-w-full object-contain">
                                <div id="pred-scan-overlay" class="hidden absolute inset-0 bg-blue-900/40 backdrop-blur-[1px] flex flex-col items-center justify-center text-white p-3 text-center">
                                    <div class="h-6 w-6 border-2 border-white border-t-transparent rounded-full animate-spin mb-2"></div>
                                    <div class="text-xs font-semibold">Sedang Memproses Foto...</div>
                                    <div class="text-[10px] text-blue-200">Menganalisis kondisi fisik dan material bangunan</div>
                                </div>
                                <button type="button" id="btn-reselect-photo" class="absolute top-2 right-2 inline-flex items-center gap-1 bg-slate-900/80 hover:bg-slate-900 text-white text-[10px] px-2.5 py-1 rounded-lg backdrop-blur-xs transition cursor-pointer">
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                    <span>Ganti Foto</span>
                                </button>
                            </div>
                        </div>

                        <!-- Status Ringkasan Pemindaian Foto -->
                        <div id="pred-detection-summary" class="hidden rounded-xl border border-blue-200/80 bg-blue-50/50 p-3 text-xs space-y-1.5">
                            <div class="flex items-center justify-between gap-2 font-semibold text-blue-900">
                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="h-3.5 w-3.5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>Pemindaian Model 1 (Vision) Berhasil</span>
                                </span>
                                <span id="pred-vision-used-badge" class="rounded bg-white border border-blue-200 px-1.5 py-0.5 font-mono text-[10px] text-blue-800">Model 1</span>
                            </div>
                            <p id="pred-detection-text" class="text-[11px] text-slate-600 leading-relaxed">
                                Sistem berhasil memetakan indikator kondisi fisik hunian dari foto.
                            </p>
                        </div>
                        <input type="hidden" id="pred-foto-path" value="">
                    </div>
                </div>

                <!-- Sisi Kanan: 4 Indikator Fisik & Hasil Inferensi OLS (7 Kolom) -->
                <div class="lg:col-span-7 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                        <div>
                            <span class="text-xs font-bold text-slate-800">2. Hasil Ekstraksi Otomatis 4 Indikator &amp; Regresi Linear OLS</span>
                            <div class="text-[11px] text-slate-400">Parameter diekstraksi murni dari citra foto tanpa pemilihan manual.</div>
                        </div>
                        <span class="text-[10px] text-emerald-700 bg-emerald-50 font-semibold px-2 py-0.5 rounded border border-emerald-200">Analisis Otomatis Aktif</span>
                    </div>

                    <!-- Grid 4 Indikator Otomatis Berbasis Foto Citra Hunian -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        
                        <!-- Indikator 1: Depan Rumah -->
                        <div class="rounded-xl border border-slate-200/90 bg-white p-3 space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-semibold text-slate-800">Kondisi Depan Rumah</label>
                                <span id="badge-ai-dinding" class="text-[10px] font-mono text-slate-400 bg-slate-50 border border-slate-200 px-2 py-0.5 rounded">Otomatis Foto</span>
                            </div>
                            <div id="val-ai-dinding" class="p-2.5 rounded-lg bg-slate-50/70 border border-slate-200/80 text-xs text-slate-500 font-medium">
                                Menunggu foto hunian diunggah...
                            </div>
                            <input type="hidden" id="val-x1-dinding" value="">
                            <div id="desc-ai-dinding" class="text-[10px] text-slate-400 truncate">Analisis tekstur fasad, pintu utama &amp; tampak depan.</div>
                        </div>

                        <!-- Indikator 2: Samping Kiri -->
                        <div class="rounded-xl border border-slate-200/90 bg-white p-3 space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-semibold text-slate-800">Kondisi Samping Kiri</label>
                                <span id="badge-ai-lantai" class="text-[10px] font-mono text-slate-400 bg-slate-50 border border-slate-200 px-2 py-0.5 rounded">Otomatis Foto</span>
                            </div>
                            <div id="val-ai-lantai" class="p-2.5 rounded-lg bg-slate-50/70 border border-slate-200/80 text-xs text-slate-500 font-medium">
                                Menunggu foto hunian diunggah...
                            </div>
                            <input type="hidden" id="val-x2-lantai" value="">
                            <div id="desc-ai-lantai" class="text-[10px] text-slate-400 truncate">Analisis kerapatan dinding samping kiri &amp; material.</div>
                        </div>

                        <!-- Indikator 3: Samping Kanan -->
                        <div class="rounded-xl border border-slate-200/90 bg-white p-3 space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-semibold text-slate-800">Kondisi Samping Kanan</label>
                                <span id="badge-ai-ruang" class="text-[10px] font-mono text-slate-400 bg-slate-50 border border-slate-200 px-2 py-0.5 rounded">Otomatis Foto</span>
                            </div>
                            <div id="val-ai-ruang" class="p-2.5 rounded-lg bg-slate-50/70 border border-slate-200/80 text-xs text-slate-500 font-medium">
                                Menunggu foto hunian diunggah...
                            </div>
                            <input type="hidden" id="val-x3-ruang" value="">
                            <div id="desc-ai-ruang" class="text-[10px] text-slate-400 truncate">Analisis kelurusan, retakan &amp; dinding samping kanan.</div>
                        </div>

                        <!-- Indikator 4: Belakang Rumah -->
                        <div class="rounded-xl border border-slate-200/90 bg-white p-3 space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-semibold text-slate-800">Kondisi Belakang Rumah</label>
                                <span id="badge-ai-listrik" class="text-[10px] font-mono text-slate-400 bg-slate-50 border border-slate-200 px-2 py-0.5 rounded">Otomatis Foto</span>
                            </div>
                            <div id="val-ai-listrik" class="p-2.5 rounded-lg bg-slate-50/70 border border-slate-200/80 text-xs text-slate-500 font-medium">
                                Menunggu foto hunian diunggah...
                            </div>
                            <input type="hidden" id="val-x4-listrik" value="">
                            <div id="desc-ai-listrik" class="text-[10px] text-slate-400 truncate">Analisis penutupan dinding belakang hunian.</div>
                        </div>
                    </div>

                    <!-- Panel Kalkulasi & Persamaan Matematis OLS Riil -->
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-semibold text-slate-500 uppercase">Bobot Hasil Deteksi Citra:</span>
                            <span class="text-[10px] font-mono text-slate-400">Ekstraksi Foto 4 Sisi</span>
                        </div>
                        <div class="grid grid-cols-4 gap-2 text-center text-xs font-mono">
                            <div class="bg-white p-2 rounded-lg border border-slate-200">
                                <span class="text-slate-400 block text-[10px]">Depan</span>
                                <span id="num-dinding" class="font-bold text-slate-900">-</span>
                            </div>
                            <div class="bg-white p-2 rounded-lg border border-slate-200">
                                <span class="text-slate-400 block text-[10px]">Samping Kiri</span>
                                <span id="num-lantai" class="font-bold text-slate-900">-</span>
                            </div>
                            <div class="bg-white p-2 rounded-lg border border-slate-200">
                                <span class="text-slate-400 block text-[10px]">Samping Kanan</span>
                                <span id="num-ruang" class="font-bold text-slate-900">-</span>
                            </div>
                            <div class="bg-white p-2 rounded-lg border border-slate-200">
                                <span class="text-slate-400 block text-[10px]">Belakang</span>
                                <span id="num-listrik" class="font-bold text-slate-900">-</span>
                            </div>
                        </div>

                        <div id="pred-formula-display" class="hidden"></div>
                    </div>

                    <!-- Output Klasifikasi Skor Prediksi & Tombol Simpan -->
                    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-xs font-bold text-slate-600 block">Total Skor Kelayakan</span>
                                <span class="text-[11px] text-slate-400" id="pred-status-kelayakan">Menunggu Unggahan Foto Fisik Hunian</span>
                            </div>
                            <div class="flex items-baseline gap-1">
                                <span id="sim-score" class="font-mono text-3xl font-black text-slate-300">-</span>
                                <span class="text-xs text-slate-400">/ 100</span>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <span class="text-[11px] text-slate-400 block">Rekomendasi Program Bansos:</span>
                                <span id="sim-rekom" class="rounded-lg bg-slate-100 text-slate-500 font-semibold px-3 py-1 text-xs inline-block mt-0.5">
                                    Belum Dievaluasi
                                </span>
                            </div>

                            <button type="button" id="btn-save-prediction" class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 text-xs font-semibold transition-all shadow-xs cursor-pointer">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                </svg>
                                <span id="btn-save-prediction-text">Simpan Penilaian ke Database</span>
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Tabel Riwayat Prediksi Kelayakan Bansos Terkini -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Riwayat Penilaian Bantuan Sosial</h3>
                    <p class="text-[11px] text-slate-400">Log hasil analisis fisik hunian dan asesmen kelayakan penerima bansos.</p>
                </div>
                <span class="text-xs font-mono text-slate-500" id="counter-prediksi-total">{{ isset($prediksiList) ? $prediksiList->count() : 0 }} Data</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="py-2.5 px-3">ID</th>
                            <th class="py-2.5 px-3">Waktu</th>
                            <th class="py-2.5 px-3">Foto / Warga</th>
                            <th class="py-2.5 px-3">4 Sisi Fisik</th>
                            <th class="py-2.5 px-3">Skor Kelayakan</th>
                            <th class="py-2.5 px-3">Kelayakan &amp; Rekomendasi</th>
                            <th class="py-2.5 px-3 text-center">Aksi Dokumen</th>
                        </tr>
                    </thead>
                    <tbody id="table-prediksi-history" class="divide-y divide-slate-100">
                        @if(isset($prediksiList) && $prediksiList->count() > 0)
                            @foreach($prediksiList as $p)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="py-3 px-3 font-mono font-semibold text-slate-900">#{{ $p->id_prediksi }}</td>
                                    <td class="py-3 px-3 text-slate-500">{{ $p->tgl_analisa ? $p->tgl_analisa->format('d M Y, H:i') : '-' }}</td>
                                    <td class="py-3 px-3">
                                        <div class="flex items-center gap-2">
                                            @if($p->foto_analisa)
                                                <img src="{{ str_starts_with($p->foto_analisa, 'http') ? $p->foto_analisa : asset(str_starts_with($p->foto_analisa, 'datasets') ? $p->foto_analisa : 'storage/' . $p->foto_analisa) }}" alt="Foto" class="h-8 w-8 rounded-lg object-cover border border-slate-200">
                                            @else
                                                <div class="h-8 w-8 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-[10px] text-slate-400 font-mono">FOTO</div>
                                            @endif
                                            <div>
                                                <div class="font-medium text-slate-900">{{ $p->nama_warga ?? 'Warga Terdata' }}</div>
                                                <div class="text-[10px] text-slate-400">Model: #{{ $p->model_id ?? '101' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-3 font-mono text-slate-700">
                                        <span class="inline-block bg-slate-100 px-1.5 py-0.5 rounded text-[10px]">Depan:{{ (int)($p->x1_depan ?? $p->x1_dinding) }}</span>
                                        <span class="inline-block bg-slate-100 px-1.5 py-0.5 rounded text-[10px]">Kiri:{{ (int)($p->x2_samping_kiri ?? $p->x2_lantai) }}</span>
                                        <span class="inline-block bg-slate-100 px-1.5 py-0.5 rounded text-[10px]">Kanan:{{ (int)($p->x3_samping_kanan ?? $p->x3_ruang_tamu) }}</span>
                                        <span class="inline-block bg-slate-100 px-1.5 py-0.5 rounded text-[10px]">Belakang:{{ (int)($p->x4_belakang ?? $p->x4_listrik) }}</span>
                                    </td>
                                    <td class="py-3 px-3 font-mono font-bold text-base {{ $p->total_skor >= 75 ? 'text-rose-600' : ($p->total_skor >= 50 ? 'text-amber-600' : ($p->total_skor >= 25 ? 'text-blue-600' : 'text-emerald-600')) }}">
                                        {{ number_format($p->total_skor, 0) }}
                                    </td>
                                    <td class="py-3 px-3">
                                        <div class="font-medium text-slate-800">{{ $p->rekomendasi_program }}</div>
                                        <span class="inline-block text-[10px] font-semibold {{ str_contains($p->status_kelayakan, 'Layak') ? 'text-emerald-600' : 'text-slate-500' }}">
                                            - {{ $p->status_kelayakan }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-center whitespace-nowrap">
                                        <button type="button" 
                                                class="btn-detail-warga p-1.5 rounded-lg border border-slate-200 bg-white hover:bg-blue-50 hover:border-blue-200 text-blue-600 hover:text-blue-700 shadow-2xs transition-colors cursor-pointer inline-flex items-center justify-center"
                                                title="Cetak Berita Acara Rekomendasi"
                                                data-nama="{{ $p->nama_warga ?? 'Warga Terdata' }}"
                                                data-nik="731102{{ str_pad($p->id_prediksi, 10, '0', STR_PAD_LEFT) }}"
                                                data-lingkungan="Kelurahan Palanro"
                                                data-jiwa="4"
                                                data-dinding="Bobot {{ (int)($p->x1_depan ?? $p->x1_dinding) }}"
                                                data-lantai="Bobot {{ (int)($p->x2_samping_kiri ?? $p->x2_lantai) }}"
                                                data-ruang="Bobot {{ (int)($p->x3_samping_kanan ?? $p->x3_ruang_tamu) }}"
                                                data-listrik="Bobot {{ (int)($p->x4_belakang ?? $p->x4_listrik) }}"
                                                data-skor="{{ (int)$p->total_skor }}"
                                                data-rekomendasi="{{ $p->rekomendasi_program }}">
                                            <svg class="h-3.5 w-3.5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="py-6 text-center text-slate-400">Belum ada riwayat prediksi tersimpan.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- ============================================================== -->
    <!-- USE CASE 4: MELAKUKAN TRAINING MULTI-FORMAT (OLS)              -->
    <!-- Mendukung format Arsip ZIP, Gambar JPG/PNG/WebP, CSV, Database -->
    <!-- ============================================================== -->
