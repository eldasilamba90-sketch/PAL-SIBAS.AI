<div id="section-training" class="admin-section hidden space-y-6">

        @php
            $latestTraining = $trainingList->first();
            $hasNoDbData = ($totalWarga ?? 0) < 2;
            $hasNoTraining = !isset($trainingList) || $trainingList->count() === 0;
            $yoloAvail = (bool) ($yoloStatus['available'] ?? false);
            $yoloAccPct = isset($yoloStatus['top1_accuracy']) && $yoloStatus['top1_accuracy'] !== null
                ? number_format(((float) $yoloStatus['top1_accuracy']) * 100, 1) . '%'
                : '-';
        @endphp
        
        <!-- Header & Form Panel Training (Dual Mode: Regresi OLS + YOLO11n-cls) -->
        <div class="rounded-2xl sm:rounded-3xl border border-slate-200/90 bg-white p-6 sm:p-7 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-5 mb-6">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 tracking-tight">
                        Pelatihan Dual-Model AI (Regresi OLS &amp; YOLO11n-cls)
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Regresi Linear OLS (Database / .CSV) menghitung bobot skor BPNT/CPP, sedangkan YOLO11n-cls (Koleksi Gambar / .ZIP) melatih bobot visual <span class="font-mono font-semibold text-slate-700">best.pt</span> untuk membedakan foto rumah Palanro vs non-rumah.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <span class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-medium text-slate-700">
                        <span class="h-1.5 w-1.5 rounded-full {{ $modelAktif ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                        <span id="badge-model-aktif">OLS: {{ $modelAktif ? '#' . $modelAktif->id_model : 'Belum Ada' }}</span>
                    </span>
                    <span id="badge-model-r2" class="inline-flex items-center rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-mono font-medium text-slate-700">
                        R² {{ $modelAktif && $modelAktif->akurasi_r_squared ? number_format($modelAktif->akurasi_r_squared * 100, 1) . '%' : '-' }}
                    </span>
                    <span id="badge-yolo-status" class="inline-flex items-center gap-1.5 rounded-lg border {{ $yoloAvail ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-amber-200 bg-amber-50 text-amber-800' }} px-2.5 py-1 text-xs font-medium">
                        <span class="h-1.5 w-1.5 rounded-full {{ $yoloAvail ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                        <span>YOLO11n-cls: {{ $yoloAvail ? 'best.pt (' . $yoloAccPct . ')' : 'Belum Dilatih' }}</span>
                    </span>
                    <button type="button" id="btn-reset-all-training" class="inline-flex items-center gap-1.5 rounded-lg border border-rose-200 bg-rose-50/60 hover:bg-rose-100/80 text-rose-700 px-2.5 py-1 text-xs font-medium transition-colors cursor-pointer" title="Hapus seluruh riwayat training dan reset model">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        <span>Reset Training</span>
                    </button>
                </div>
            </div>

            <!-- Banner Instruksi Ketika Belum Ada Data Training / Database Kosong -->
            <div id="training-empty-alert" class="{{ ($hasNoDbData || $hasNoTraining) ? '' : 'hidden' }} mb-6 rounded-2xl border border-amber-200 bg-amber-50/70 p-4 sm:p-5">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700 border border-amber-200">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                        </div>
                        <div>
                            <h3 id="training-empty-alert-title" class="text-xs sm:text-sm font-bold text-amber-950">
                                {{ $hasNoDbData ? 'Belum Ada Data Survei — Silakan Upload Data Training Terlebih Dahulu' : 'Belum Ada Data Pelatihan Model — Upload Data Training Dulu' }}
                            </h3>
                            <p id="training-empty-alert-desc" class="text-[11px] text-amber-900/80 mt-1 leading-relaxed">
                                {{ $hasNoDbData
                                    ? 'Basis data survei warga masih kosong (' . ($totalWarga ?? 0) . ' data). Silakan unggah berkas data training (.CSV, .ZIP, atau Koleksi Gambar) terlebih dahulu agar model dapat dilatih.'
                                    : 'Belum ada riwayat sesi pelatihan yang tersimpan. Silakan unggah data training (.CSV, .ZIP, atau Koleksi Gambar) atau latih model terlebih dahulu.' }}
                            </p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <button type="button" data-format="csv" class="btn-quick-upload-training inline-flex items-center gap-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white px-3.5 py-2 text-xs font-semibold shadow-xs transition-colors cursor-pointer">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            <span>Upload Data CSV</span>
                        </button>
                        <button type="button" data-format="gambar" class="btn-quick-upload-training inline-flex items-center gap-1.5 rounded-xl border border-amber-300 bg-white hover:bg-amber-100/60 text-amber-950 px-3 py-2 text-xs font-semibold transition-colors cursor-pointer">
                            <span>Upload Gambar</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Kartu Standar Regulasi & Kriteria Pembagian 4 Desil Palanro -->
            <div class="mb-6 rounded-2xl border border-blue-200/80 bg-blue-50/40 p-4 sm:p-5 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-blue-200/60 pb-3">
                    <div class="flex items-center gap-2">
                        <span class="rounded bg-blue-600 px-2 py-0.5 font-mono text-[10px] font-bold text-white">Standar Regulasi</span>
                        <h3 class="text-xs sm:text-sm font-bold text-slate-900">Kriteria Pembagian &amp; Target 4 Desil Bantuan Kelurahan Palanro</h3>
                    </div>
                    <span class="text-[10px] text-blue-700 font-medium">Dasar: Perpres 125/2022, Permensos 20/2019, &amp; Kepmensos 146/2020</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                    <!-- Desil 1 -->
                    <div class="rounded-xl bg-white border border-rose-200 p-3 shadow-xs space-y-1.5 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Desil 1 (Skor ≥ 75)</span>
                                <span class="text-[10px] font-bold text-rose-600">Prioritas 1</span>
                            </div>
                            <div class="font-bold text-slate-900 text-xs">Bantuan Beras CPP / RTLH</div>
                            <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                                <strong>Kondisi Fisik:</strong> 4 sisi rumah rusak berat / tidak layak huni parah (dinding papan lapuk, anyaman bambu rusak parah, dinding terbuka, atap seng robek/bocor parah).
                            </p>
                        </div>
                        <div class="text-[10px] font-mono text-rose-700 pt-1 border-t border-rose-100 font-semibold">Alokasi: 10 Kg Beras / Bln</div>
                    </div>
                    <!-- Desil 2 -->
                    <div class="rounded-xl bg-white border border-amber-200 p-3 shadow-xs space-y-1.5 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Desil 2 (Skor 50–74)</span>
                                <span class="text-[10px] font-bold text-amber-600">Prioritas 2</span>
                            </div>
                            <div class="font-bold text-slate-900 text-xs">Bansos Pangan BPNT / Sembako</div>
                            <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                                <strong>Kondisi Fisik:</strong> Rusak sedang / semi-permanen (dinding papan tambalan, seng berkarat, plesteran semen retak sebagian, penutup seadanya).
                            </p>
                        </div>
                        <div class="text-[10px] font-mono text-amber-700 pt-1 border-t border-amber-100 font-semibold">Alokasi: Paket Sembako Rutin</div>
                    </div>
                    <!-- Desil 3 -->
                    <div class="rounded-xl bg-white border border-blue-200 p-3 shadow-xs space-y-1.5 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">Desil 3 (Skor 25–49)</span>
                                <span class="text-[10px] font-bold text-blue-600">Prioritas 3</span>
                            </div>
                            <div class="font-bold text-slate-900 text-xs">Bansos PKH Kemensos</div>
                            <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                                <strong>Kondisi Fisik:</strong> Rumah sederhana / rusak ringan (tembok semi-bata, papan kayu terawat, plesteran retak rambut, fasilitas dasar ada).
                            </p>
                        </div>
                        <div class="text-[10px] font-mono text-blue-700 pt-1 border-t border-blue-100 font-semibold">Alokasi: Bantuan Bersyarat</div>
                    </div>
                    <!-- Desil 4 -->
                    <div class="rounded-xl bg-white border border-emerald-200 p-3 shadow-xs space-y-1.5 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Desil 4 (Skor 0–24)</span>
                                <span class="text-[10px] font-bold text-emerald-600">Mandiri</span>
                            </div>
                            <div class="font-bold text-slate-900 text-xs">Mandiri / Layak Huni (Non-Bansos)</div>
                            <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                                <strong>Kondisi Fisik:</strong> Kokoh permanen (tembok bata plesteran rapi dicat, lantai keramik/semen kuat, struktur kokoh, ventilasi baik).
                            </p>
                        </div>
                        <div class="text-[10px] font-mono text-emerald-700 pt-1 border-t border-emerald-100 font-semibold">Status: Tidak Layak Bansos</div>
                    </div>
                </div>
            </div>

            <!-- Form Training Model -->
            <form id="form-training-model" action="/admin/training" data-total-warga="{{ $totalWarga }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <!-- Tahap 1: Pemilihan Sumber & Format Dataset -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-2.5">
                        Pilih Format Dataset
                    </label>

                    <div class="grid grid-cols-1 sm:grid-cols-{{ $hasNoDbData ? '2' : '3' }} gap-3">
                        
                        <!-- Pilihan 1: Batch Foto Fisik Rumah & Berkas .ZIP (Model Visual YOLO11n-cls) -->
                        <label class="cursor-pointer">
                            <input type="radio" name="format_dataset" value="gambar" class="peer sr-only dataset-format-radio" checked>
                            <div class="p-4 rounded-xl border border-slate-200 peer-checked:border-slate-900 peer-checked:bg-slate-50/60 peer-checked:ring-2 peer-checked:ring-slate-900/10 bg-white hover:border-slate-300 transition-all flex flex-col justify-between h-full shadow-2xs">
                                <div class="flex items-center justify-between mb-2.5">
                                    <span class="rounded-md bg-emerald-50 border border-emerald-200 px-2 py-0.5 text-[10px] font-bold text-emerald-700">YOLO11n-cls</span>
                                    <span class="text-[10px] font-mono font-bold text-emerald-800 bg-emerald-100/60 px-1.5 py-0.5 rounded">best.pt</span>
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-slate-900">Koleksi Foto &amp; Arsip .ZIP</div>
                                    <div class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                                        Multi-foto (.JPG, .PNG) atau berkas .ZIP untuk melatih bobot visual klasifikasi 4 Desil Palanro dan filter non-rumah.
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- Pilihan 2: File Tabular CSV / Excel (Model Regresi OLS) -->
                        <label class="cursor-pointer">
                            <input type="radio" name="format_dataset" value="csv" class="peer sr-only dataset-format-radio">
                            <div class="p-4 rounded-xl border border-slate-200 peer-checked:border-slate-900 peer-checked:bg-slate-50/60 peer-checked:ring-2 peer-checked:ring-slate-900/10 bg-white hover:border-slate-300 transition-all flex flex-col justify-between h-full shadow-2xs">
                                <div class="flex items-center justify-between mb-2.5">
                                    <span class="rounded-md bg-blue-50 border border-blue-200 px-2 py-0.5 text-[10px] font-bold text-blue-700">Regresi OLS</span>
                                    <span class="text-[10px] font-mono font-bold text-blue-800 bg-blue-100/60 px-1.5 py-0.5 rounded">.CSV</span>
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-slate-900">Tabel Tabular .CSV</div>
                                    <div class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                                        Spreadsheet data survei 4 indikator (Depan, Samping Kiri, Samping Kanan, Belakang) untuk menghitung rumus bobot OLS.
                                    </div>
                                </div>
                            </div>
                        </label>

                        @if(!$hasNoDbData)
                        <!-- Pilihan 3: Database Internal (Hanya muncul jika basis data memuat minimal 2 sampel warga) -->
                        <label class="cursor-pointer">
                            <input type="radio" name="format_dataset" value="database" class="peer sr-only dataset-format-radio">
                            <div class="p-4 rounded-xl border border-slate-200 peer-checked:border-slate-900 peer-checked:bg-slate-50/60 peer-checked:ring-2 peer-checked:ring-slate-900/10 bg-white hover:border-slate-300 transition-all flex flex-col justify-between h-full shadow-2xs">
                                <div class="flex items-center justify-between mb-2.5">
                                    <span class="rounded-md bg-blue-50 border border-blue-200 px-2 py-0.5 text-[10px] font-bold text-blue-700">Regresi OLS</span>
                                    <span class="text-[10px] font-mono text-slate-600 bg-slate-100 px-1.5 py-0.5 rounded font-bold">{{ $totalWarga }} Data</span>
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-slate-900">Database Survei Warga</div>
                                    <div class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                                        Latih bobot formula OLS langsung dari rekapitulasi data survei warga yang tersimpan di sistem.
                                    </div>
                                </div>
                            </div>
                        </label>
                        @endif

                    </div>
                </div>

                <!-- Area Unggah File (Muncul otomatis saat memilih ZIP, Gambar, CSV, atau saat Database Kosong) -->
                <div id="container-upload-file" class="{{ $hasNoDbData ? '' : 'hidden' }}">
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-semibold text-slate-700">
                            Unggah Berkas (<span id="label-format-info" class="font-normal text-slate-500">{{ $hasNoDbData ? 'Tabular .CSV / .XLSX' : 'Format ZIP / Gambar / CSV' }}</span>)
                        </label>
                        <a id="link-download-sample" href="{{ asset('datasets/contoh_dataset_survei_palanro.csv') }}" download class="text-[11px] font-medium text-blue-600 hover:text-blue-800 underline inline-flex items-center gap-1">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            <span id="text-download-sample">Unduh Contoh Berkas .CSV</span>
                        </a>
                    </div>

                    <div id="dropzone-dataset" class="relative rounded-xl border border-dashed border-slate-300 hover:border-slate-400 bg-slate-50/50 p-5 text-center transition-all cursor-pointer">
                        <input type="file" id="input-dataset-file" name="file_dataset[]" multiple class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept=".zip,.rar,.tar,.gz,.jpg,.jpeg,.png,.webp,.csv,.xlsx">
                        
                        <div id="dropzone-prompt" class="space-y-1.5 pointer-events-none">
                            <div class="mx-auto flex h-9 w-9 items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-600 shadow-xs">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>
                            </div>
                            <div class="text-xs text-slate-700 font-medium">
                                <span class="text-blue-600 font-semibold underline">Pilih berkas</span> atau seret ke area ini
                            </div>
                            <p class="text-[11px] text-slate-400">Mendukung multi-file (>2 foto/berkas) & arsip besar hingga <span class="font-semibold text-slate-700">1 GB</span>.</p>
                        </div>

                        <!-- Info File Terpilih -->
                        <div id="dropzone-file-info" class="hidden flex items-center justify-between p-2.5 rounded-lg bg-white border border-slate-200 text-left shadow-xs">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span id="file-icon-badge" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-800 font-mono font-bold text-[10px]">
                                    ZIP
                                </span>
                                <div class="min-w-0">
                                    <div id="file-name-display" class="text-xs font-semibold text-slate-900 truncate">dataset_survei.zip</div>
                                    <div id="file-size-display" class="text-[10px] text-slate-400">14.8 MB - Siap dilatih</div>
                                </div>
                            </div>
                            <button type="button" id="btn-remove-file" class="inline-flex items-center gap-1 text-xs font-medium text-rose-600 hover:text-rose-700 px-2.5 py-1 rounded-lg hover:bg-rose-50 border border-transparent hover:border-rose-200 transition cursor-pointer">
                                <svg class="h-3.5 w-3.5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                <span>Ganti</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Tahap 2: Konfigurasi Parameter Regresi Linear (OLS) -->
                <div class="pt-2 border-t border-slate-100 space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        
                        <!-- Nama Sesi Model -->
                        <div>
                            <label class="block text-[11px] font-medium text-slate-600 mb-1">Nama Sesi</label>
                            <input type="text" name="nama_dataset" id="input-session-name" 
                                   value="Model-OLS-{{ date('Ymd_His') }}" 
                                   placeholder="Contoh: Model-OLS-Palanro"
                                   class="w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs font-medium text-slate-800 focus:border-slate-900 focus:outline-none">
                        </div>

                        <!-- Split Ratio Data Latih vs Uji -->
                        <div>
                            <label class="block text-[11px] font-medium text-slate-600 mb-1">Split Ratio (Train : Test)</label>
                            <select name="split_ratio" id="select-split-ratio" class="w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs font-medium text-slate-800 focus:border-slate-900 focus:outline-none">
                                <option value="10" selected>&#9733; 10 (Rekomendasi Laptop - Ringan &amp; Cepat)</option>
                                <option value="20">20 Sampel / Kelas</option>
                                <option value="30">30 Sampel / Kelas</option>
                                <option value="40">40 Sampel / Kelas</option>
                                <option value="50">50 Sampel / Kelas</option>
                                <option value="60">60 Sampel / Kelas</option>
                                <option value="70">70 Sampel / Kelas</option>
                                <option value="80">80 Sampel / Kelas</option>
                                <option value="90">90 Sampel / Kelas</option>
                                <option value="100">100 Sampel / Kelas</option>
                                <option value="150">150 Sampel / Kelas</option>
                                <option value="200">200 Sampel / Kelas</option>
                                <option value="250">250 Sampel / Kelas</option>
                                <option value="300">300 Sampel / Kelas</option>
                                <option value="350">350 Sampel / Kelas</option>
                                <option value="400">400 Sampel / Kelas</option>
                                <option value="450">450 Sampel / Kelas</option>
                                <option value="500">500 Sampel / Kelas</option>
                            </select>
                            <p id="split-ratio-laptop-hint" class="mt-1 text-[10px] text-emerald-700 font-medium">&#9733; Mode Ringan Laptop: 10 sampel/kelas (Batch 4, 128px) — aman &amp; cepat untuk laptop.</p>
                        </div>

                        <!-- Target Prediksi Variabel Y -->
                        <div>
                            <label class="block text-[11px] font-medium text-slate-600 mb-1">Target Dependen (Y)</label>
                            <input type="text" readonly value="Indeks Kerentanan (0 - 100)" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs font-medium text-slate-600 cursor-not-allowed">
                        </div>

                    </div>

                    <!-- Konfigurasi Khusus Pelatihan Visual YOLO11n-cls (Muncul saat format Gambar / ZIP) -->
                    <div id="container-yolo-config" class="hidden rounded-xl border border-emerald-200 bg-emerald-50/50 p-3.5 space-y-2.5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-xs font-semibold text-emerald-950">Parameter Model Visual YOLO11n-cls (Output: best.pt)</span>
                            <span class="rounded bg-emerald-100 border border-emerald-200 px-2 py-0.5 font-mono text-[10px] font-semibold text-emerald-800">imgsz=160 | 4 Desil Palanro + Non-Rumah</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-medium text-emerald-900 mb-1">Kelas Labeling Foto Unggahan (4 Desil)</label>
                                <select name="yolo_label" id="select-yolo-label" class="w-full bg-white border border-emerald-200 rounded-lg px-3 py-2 text-xs font-medium text-slate-800 focus:border-emerald-600 focus:outline-none">
                                    <option value="desil_1" selected>Desil 1: Program Keluarga Harapan / PKH (Skor ≥ 75 — Rusak Berat)</option>
                                    <option value="desil_2">Desil 2: Bansos Pangan BPNT (Skor 50–74 — Rusak Sedang)</option>
                                    <option value="desil_3">Desil 3: Bantuan Beras CPP (Skor 25–49 — Sederhana)</option>
                                    <option value="desil_4">Desil 4: Mandiri / Layak Huni (Skor 0–24 — Kokoh Permanen)</option>
                                    <option value="bukan_rumah">Bukan Rumah (Filter Penolakan Otomatis Non-Rumah)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-medium text-emerald-900 mb-1">Jumlah Epoch Training (YOLO11n-cls)</label>
                                <select name="yolo_epochs" id="select-yolo-epochs" class="w-full bg-white border border-emerald-200 rounded-lg px-3 py-2 text-xs font-medium text-slate-800 focus:border-emerald-600 focus:outline-none">
                                    <option value="3" selected>3 Epoch (Ultra Cepat ±20 detik - Sangat Disarankan)</option>
                                    <option value="5">5 Epoch (Standar ±35 detik)</option>
                                    <option value="8">8 Epoch (Presisi ±60 detik)</option>
                                </select>
                            </div>
                        </div>
                        <div class="text-[11px] text-emerald-900/80 leading-relaxed flex flex-wrap items-center gap-1.5">
                            <span>Untuk arsip .ZIP berisi subfolder kelas:</span>
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded font-mono text-[10px] font-bold" style="background-color: #ffe4e6; color: #be123c; border: 1px solid #fecdd3;">desil_1/</span>
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded font-mono text-[10px] font-bold" style="background-color: #ffedd5; color: #c2410c; border: 1px solid #fed7aa;">desil_2/</span>
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded font-mono text-[10px] font-bold" style="background-color: #dbeafe; color: #1d4ed8; border: 1px solid #bfdbfe;">desil_3/</span>
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded font-mono text-[10px] font-bold" style="background-color: #d1fae5; color: #047857; border: 1px solid #a7f3d0;">desil_4/</span>
                            <span class="inline-flex items-center px-1.5 py-0.5 rounded font-mono text-[10px] font-bold" style="background-color: #f1f5f9; color: #334155; border: 1px solid #cbd5e1;">bukan_rumah/</span>
                            <span>label dibaca otomatis dari nama folder.</span>
                        </div>
                    </div>

                    <!-- 4 Variabel Fitur Independen OLS (X1 - X4) -->
                    <div id="ols-config-vars" class="flex flex-wrap items-center gap-1.5 pt-1 text-[11px] text-slate-500">
                        <span class="font-medium text-slate-600">Variabel X (OLS):</span>
                        <span class="rounded bg-slate-100 px-2 py-0.5 font-mono text-slate-700">Depan (25%)</span>
                        <span class="rounded bg-slate-100 px-2 py-0.5 font-mono text-slate-700">Samping Kiri (25%)</span>
                        <span class="rounded bg-slate-100 px-2 py-0.5 font-mono text-slate-700">Samping Kanan (25%)</span>
                        <span class="rounded bg-slate-100 px-2 py-0.5 font-mono text-slate-700">Belakang (25%)</span>
                    </div>
                </div>

                <!-- Tombol Submit & Jalankan Pipeline -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pt-2">
                    <div class="flex flex-col gap-0.5">
                        <span id="training-algo-caption" class="text-[11px] text-slate-500">
                            Algoritma: Estimasi matriks kuadrat terkecil OLS $\beta = (X^T X)^{-1} X^T Y$.
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-[10px] text-slate-400">
                            <svg class="h-3 w-3 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Estimasi Durasi: <strong>Model OLS (~1 detik)</strong> | <strong>Model Visual YOLO (~30–60 detik di CPU)</strong></span>
                        </span>
                    </div>
                    <button type="submit" id="btn-start-training" 
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white px-4 py-2.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer shrink-0">
                        <svg id="icon-training-play" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                        </svg>
                        <span id="btn-training-text">Mulai Pelatihan OLS</span>
                    </button>
                </div>

            </form>

            <!-- Konsol Live Training Pipeline (Minimalis) -->
            <div id="container-training-live" class="mt-6 border-t border-slate-100 pt-5 hidden space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-blue-600 animate-pulse"></span>
                        <span class="text-xs font-semibold text-slate-800" id="live-step-title">Menginisialisasi pipeline...</span>
                    </div>
                    <span id="live-progress-pct" class="font-mono text-xs font-semibold text-slate-700">0%</span>
                </div>

                <!-- Progress Bar Animasi -->
                <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                    <div id="live-progress-bar" class="h-full rounded-full bg-slate-900 transition-all duration-300 w-0"></div>
                </div>

                <!-- Bar Progres Epoch Training -->
                <div id="epoch-progress-wrap" class="rounded-xl border border-emerald-200/80 bg-emerald-50/50 p-3 space-y-1.5">
                    <div class="flex items-center justify-between text-[11px]">
                        <span class="font-bold text-emerald-950 flex items-center gap-1.5">
                            <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span id="live-epoch-label">Epoch 0 / 3</span>
                        </span>
                        <span id="live-epoch-pct" class="font-mono font-bold text-emerald-800">0%</span>
                    </div>
                    <div class="h-2 w-full overflow-hidden rounded-full bg-emerald-100">
                        <div id="live-epoch-bar" class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-600 transition-all duration-300 w-0"></div>
                    </div>
                </div>

                <!-- 6 Indikator Langkah Visual (Minimalist Steps) -->
                <div class="grid grid-cols-3 sm:grid-cols-6 gap-1.5 text-center">
                    <div id="step-pill-1" class="py-1.5 px-2 rounded-lg border border-slate-200 bg-white transition-all">
                        <span class="text-[10px] font-medium block text-slate-500">1. Ingesti</span>
                        <span class="step-status text-[9px] font-mono text-slate-400">Antre</span>
                    </div>
                    <div id="step-pill-2" class="py-1.5 px-2 rounded-lg border border-slate-200 bg-white transition-all">
                        <span class="text-[10px] font-medium block text-slate-500">2. Fitur</span>
                        <span class="step-status text-[9px] font-mono text-slate-400">Antre</span>
                    </div>
                    <div id="step-pill-3" class="py-1.5 px-2 rounded-lg border border-slate-200 bg-white transition-all">
                        <span class="text-[10px] font-medium block text-slate-500">3. Split</span>
                        <span class="step-status text-[9px] font-mono text-slate-400">Antre</span>
                    </div>
                    <div id="step-pill-4" class="py-1.5 px-2 rounded-lg border border-slate-200 bg-white transition-all">
                        <span class="text-[10px] font-medium block text-slate-500">4. OLS (XᵀX)</span>
                        <span class="step-status text-[9px] font-mono text-slate-400">Antre</span>
                    </div>
                    <div id="step-pill-5" class="py-1.5 px-2 rounded-lg border border-slate-200 bg-white transition-all">
                        <span class="text-[10px] font-medium block text-slate-500">5. Evaluasi</span>
                        <span class="step-status text-[9px] font-mono text-slate-400">Antre</span>
                    </div>
                    <div id="step-pill-6" class="py-1.5 px-2 rounded-lg border border-slate-200 bg-white transition-all">
                        <span class="text-[10px] font-medium block text-slate-500">6. Simpan</span>
                        <span class="step-status text-[9px] font-mono text-slate-400">Antre</span>
                    </div>
                </div>

                <!-- Terminal Execution Console (Sleek Minimalist Dark) -->
                <div class="rounded-xl bg-slate-950 border border-slate-800 p-3.5 font-mono text-[11px] text-slate-300 space-y-1 shadow-inner max-h-36 overflow-y-auto" id="training-terminal-log">
                    <div class="text-slate-500">// Konsol Log Training OLS</div>
                    <div class="text-emerald-400">[INFO] Siap mengeksekusi pipeline pelatihan.</div>
                </div>
            </div>

            <!-- Panel Hasil Parameter Model Terbaru (Minimalis) -->
            <div id="container-training-result" class="mt-6 border-t border-slate-100 pt-5 space-y-4">
                
                <!-- Konfigurasi Model AI (Tanpa Rumus) -->
                <div class="p-3.5 rounded-xl border border-slate-200/80 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold text-slate-700">Konfigurasi Model Regresi Terlatih:</span>
                        <span class="text-xs font-bold text-slate-900">Model OLS Aktif (4 Indikator Faktual Hunian Palanro)</span>
                        <span id="res-persamaan-model" class="hidden">{{ $latestTraining->persamaan_model ?? "" }}</span>
                    </div>
                    <span id="badge-status-hasil" class="inline-flex items-center gap-1 rounded-md {{ $modelAktif ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : 'bg-slate-100 border-slate-200 text-slate-500' }} border px-2 py-0.5 text-[10px] font-semibold w-fit">
                        <span class="h-1.5 w-1.5 rounded-full {{ $modelAktif ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                        {{ $modelAktif ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                <!-- 4 Metrik Evaluasi Regresi Linear -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5">
                    <div class="rounded-xl border border-slate-200/80 bg-white p-3">
                        <div class="text-[11px] font-medium text-slate-400">Determinasi (R²)</div>
                        <div class="text-lg font-bold text-slate-900 font-mono mt-0.5" id="res-r2">
                            {{ $latestTraining ? number_format($latestTraining->r_squared * 100, 1) . '%' : '-' }}
                        </div>
                        <div class="text-[10px] text-slate-400">{{ $latestTraining ? number_format($latestTraining->r_squared, 4) . ' fit' : 'Belum dievaluasi' }}</div>
                    </div>
                    <div class="rounded-xl border border-slate-200/80 bg-white p-3">
                        <div class="text-[11px] font-medium text-slate-400">Mean Squared Error</div>
                        <div class="text-lg font-bold text-slate-900 font-mono mt-0.5" id="res-mse">
                            {{ $latestTraining && $latestTraining->mean_squared_error !== null ? number_format($latestTraining->mean_squared_error, 4) : '-' }}
                        </div>
                        <div class="text-[10px] text-slate-400">MSE residual</div>
                    </div>
                    <div class="rounded-xl border border-slate-200/80 bg-white p-3">
                        <div class="text-[11px] font-medium text-slate-400">Root MSE</div>
                        <div class="text-lg font-bold text-slate-900 font-mono mt-0.5" id="res-rmse">
                            {{ $latestTraining && $latestTraining->root_mean_squared_error !== null ? number_format($latestTraining->root_mean_squared_error, 4) : '-' }}
                        </div>
                        <div class="text-[10px] text-slate-400">Standar deviasi</div>
                    </div>
                    <div class="rounded-xl border border-slate-200/80 bg-white p-3">
                        <div class="text-[11px] font-medium text-slate-400">Mean Absolute Error</div>
                        <div class="text-lg font-bold text-slate-900 font-mono mt-0.5" id="res-mae">
                            {{ $latestTraining && $latestTraining->mean_absolute_error !== null ? number_format($latestTraining->mean_absolute_error, 4) : '-' }}
                        </div>
                        <div class="text-[10px] text-slate-400">Selisih rata-rata</div>
                    </div>
                </div>

                <!-- 4 Koefisien Estimasi OLS (Compact Strip) -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/50 p-2.5 flex items-center justify-between">
                        <span class="text-xs text-slate-500">Depan</span>
                        <span class="font-mono text-xs font-bold text-slate-900" id="res-b1">
                            {{ $latestTraining ? number_format($latestTraining->koefisien_x1_depan ?? ($latestTraining->koefisien_x1_dinding ?? 1.0), 4) : '0.0000' }}
                        </span>
                    </div>
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/50 p-2.5 flex items-center justify-between">
                        <span class="text-xs text-slate-500">Samping Kiri</span>
                        <span class="font-mono text-xs font-bold text-slate-900" id="res-b2">
                            {{ $latestTraining ? number_format($latestTraining->koefisien_x2_samping_kiri ?? ($latestTraining->koefisien_x2_lantai ?? 1.0), 4) : '0.0000' }}
                        </span>
                    </div>
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/50 p-2.5 flex items-center justify-between">
                        <span class="text-xs text-slate-500">Samping Kanan</span>
                        <span class="font-mono text-xs font-bold text-slate-900" id="res-b3">
                            {{ $latestTraining ? number_format($latestTraining->koefisien_x3_samping_kanan ?? ($latestTraining->koefisien_x3_ruang_tamu ?? 1.0), 4) : '0.0000' }}
                        </span>
                    </div>
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/50 p-2.5 flex items-center justify-between">
                        <span class="text-xs text-slate-500">Belakang</span>
                        <span class="font-mono text-xs font-bold text-slate-900" id="res-b4">
                            {{ $latestTraining ? number_format($latestTraining->koefisien_x4_belakang ?? ($latestTraining->koefisien_x4_listrik ?? 1.0), 4) : '0.0000' }}
                        </span>
                    </div>
                </div>

                <!-- Status Model Visual YOLO11n-cls (best.pt) -->
                <div id="card-yolo-status" class="rounded-xl border border-emerald-200/80 bg-emerald-50/40 p-3.5 space-y-2.5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="rounded bg-emerald-600 px-2 py-0.5 font-mono text-[10px] font-bold text-white">YOLO11n-cls</span>
                            <span class="text-xs font-semibold text-slate-900">Bobot Visual Klasifikasi Rumah Palanro (best.pt)</span>
                        </div>
                        <span id="yolo-res-badge" class="inline-flex items-center gap-1 rounded-md {{ $yoloAvail ? 'bg-emerald-100 border-emerald-200 text-emerald-800' : 'bg-amber-100 border-amber-200 text-amber-800' }} border px-2 py-0.5 text-[10px] font-semibold w-fit">
                            <span class="h-1.5 w-1.5 rounded-full {{ $yoloAvail ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                            {{ $yoloAvail ? 'best.pt Aktif di Ekstraksi Foto' : 'Belum Dilatih' }}
                        </span>
                    </div>
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 text-[11px]">
                        <div class="rounded-lg bg-white border border-emerald-200/70 p-2">
                            <div class="text-slate-400 text-[10px]">Top-1 Accuracy</div>
                            <div id="yolo-res-acc" class="font-mono font-bold text-emerald-700 text-sm">{{ $yoloAccPct }}</div>
                        </div>
                        <div class="rounded-lg bg-white border border-emerald-200/70 p-2">
                            <div class="text-slate-400 text-[10px]">Dataset Citra</div>
                            <div id="yolo-res-samples" class="font-mono font-bold text-slate-900 text-sm">{{ ($yoloStatus['total_train_images'] ?? 0) + ($yoloStatus['total_val_images'] ?? 0) }} Foto</div>
                        </div>
                        <div class="rounded-lg bg-white border border-emerald-200/70 p-2">
                            <div class="text-slate-400 text-[10px]">File Bobot</div>
                            <div id="yolo-res-path" class="font-mono font-semibold text-slate-700 truncate">yolo11n_palanro_best.pt</div>
                        </div>
                        <div class="rounded-lg bg-white border border-emerald-200/70 p-2">
                            <div class="text-slate-400 text-[10px]">Dilatih Terakhir</div>
                            <div id="yolo-res-time" class="font-mono font-semibold text-slate-700 truncate">{{ $yoloStatus['trained_at'] ?? 'Belum ada' }}</div>
                        </div>
                    </div>
                </div>

                @php
                    $initEval = $initEval ?? (
                        is_array($latestTraining->koefisien_regresi ?? null) && isset($latestTraining->koefisien_regresi['evaluation'])
                            ? $latestTraining->koefisien_regresi['evaluation']
                            : null
                    );
                @endphp

                <!-- Panel Evaluasi Bab 3.5 & 3.6: Pengujian Model pada Data Testing & Confusion Matrix 4 Desil -->
                <div id="panel-evaluation-testing" class="rounded-2xl border border-blue-200/90 bg-white p-4 sm:p-5 space-y-4 shadow-xs">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3.5">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="rounded bg-blue-700 px-2 py-0.5 font-mono text-[10px] font-bold text-white">Bab 3.5 &amp; 3.6</span>
                                <h3 class="text-xs sm:text-sm font-bold text-slate-900">Evaluasi Performa Model pada Data Testing (4 Desil Palanro)</h3>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1">
                                Pembagian partisi Data Latih vs Data Uji (<span id="eval-split-label" class="font-mono font-semibold text-slate-700">{{ $latestTraining->split_ratio ?? '80:20' }}</span>) dan pengujian klasifikasi Confusion Matrix (Akurasi, Presisi, Recall, F1-Score).
                            </p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="rounded-lg border border-blue-200 bg-blue-50 px-2.5 py-1 text-xs font-mono font-semibold text-blue-800" id="eval-badge-status">
                                {{ $initEval ? 'Tervalidasi Data Uji' : 'Siap Diuji' }}
                            </span>
                        </div>
                    </div>

                    <!-- 4 Kartu KPI Metrik Pengujian Data Testing -->
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5">
                        <div class="rounded-xl border border-blue-100 bg-blue-50/50 p-3">
                            <div class="text-[10px] font-semibold uppercase text-blue-700">Akurasi Uji (Accuracy)</div>
                            <div id="eval-val-accuracy" class="text-xl font-black font-mono text-blue-900 mt-0.5">
                                {{ $initEval['overall_accuracy_pct'] ?? ($latestTraining ? number_format($latestTraining->r_squared * 100, 1) . '%' : '-') }}
                            </div>
                            <div class="text-[10px] text-slate-400" id="eval-sub-accuracy">Rasio tebakan tepat data uji</div>
                        </div>
                        <div class="rounded-xl border border-slate-200/90 bg-slate-50/60 p-3">
                            <div class="text-[10px] font-semibold uppercase text-slate-500">Presisi Rata-rata (Macro)</div>
                            <div id="eval-val-precision" class="text-xl font-black font-mono text-slate-900 mt-0.5">
                                {{ $initEval['macro_precision_pct'] ?? '-' }}
                            </div>
                            <div class="text-[10px] text-slate-400">TP / (TP + FP)</div>
                        </div>
                        <div class="rounded-xl border border-slate-200/90 bg-slate-50/60 p-3">
                            <div class="text-[10px] font-semibold uppercase text-slate-500">Recall Rata-rata (Macro)</div>
                            <div id="eval-val-recall" class="text-xl font-black font-mono text-slate-900 mt-0.5">
                                {{ $initEval['macro_recall_pct'] ?? '-' }}
                            </div>
                            <div class="text-[10px] text-slate-400">TP / (TP + FN)</div>
                        </div>
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50/50 p-3">
                            <div class="text-[10px] font-semibold uppercase text-emerald-800">F1-Score Rata-rata</div>
                            <div id="eval-val-f1" class="text-xl font-black font-mono text-emerald-800 mt-0.5">
                                {{ $initEval['macro_f1_pct'] ?? '-' }}
                            </div>
                            <div class="text-[10px] text-slate-400">Harmonic mean P &amp; R</div>
                        </div>
                    </div>

                    <!-- 2 Tabel Berdampingan: Distribusi Train:Test & Confusion Matrix -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 pt-1">
                        
                        <!-- Tabel A: Distribusi Data Latih vs Data Uji per Desil -->
                        <div class="rounded-xl border border-slate-200 overflow-hidden bg-white">
                            <div class="bg-slate-50 px-3.5 py-2.5 border-b border-slate-200 flex items-center justify-between text-xs">
                                <span class="font-bold text-slate-800">3.5 Partisi Data Training vs Data Testing</span>
                                <span class="text-[10px] font-mono text-slate-500" id="eval-total-split-badge">
                                    {{ $initEval ? $initEval['train_count'] . ' Train : ' . $initEval['test_count'] . ' Test' : 'Proporsional' }}
                                </span>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-xs">
                                    <thead class="bg-slate-50/50 text-[10px] font-semibold uppercase text-slate-500 border-b border-slate-100">
                                        <tr>
                                            <th class="py-2 px-3">Klasifikasi Desil</th>
                                            <th class="py-2 px-3 text-center">Data Latih (Train)</th>
                                            <th class="py-2 px-3 text-center">Data Uji (Test)</th>
                                            <th class="py-2 px-3 text-center">Total Sampel</th>
                                        </tr>
                                    </thead>
                                    <tbody id="eval-table-distribution-body" class="divide-y divide-slate-100 text-[11px] font-mono">
                                        @if($initEval && isset($initEval['desil_distribution']))
                                            @foreach(['desil_1' => 'Desil 1 (PKH / ≥ 75)', 'desil_2' => 'Desil 2 (BPNT / 50–74)', 'desil_3' => 'Desil 3 (Beras CPP / 25–49)', 'desil_4' => 'Desil 4 (Mandiri / 0–24)'] as $dKey => $dTitle)
                                                @php $dRow = $initEval['desil_distribution'][$dKey] ?? null; @endphp
                                                <tr class="hover:bg-slate-50/50">
                                                    <td class="py-2 px-3 font-medium text-slate-800 font-sans">{{ $dTitle }}</td>
                                                    <td class="py-2 px-3 text-center text-blue-700 font-bold">{{ $dRow['train_count'] ?? 0 }}</td>
                                                    <td class="py-2 px-3 text-center text-amber-700 font-bold">{{ $dRow['test_count'] ?? 0 }}</td>
                                                    <td class="py-2 px-3 text-center text-slate-900 font-bold">{{ $dRow['total_count'] ?? 0 }}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="4" class="py-4 text-center text-slate-400 font-sans text-xs">Data distribusi latih &amp; uji akan dikalkulasi otomatis saat pelatihan dijalankan.</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Tabel B: Confusion Matrix 4x4 (Aktual vs Prediksi) -->
                        <div class="rounded-xl border border-slate-200 overflow-hidden bg-white">
                            <div class="bg-slate-50 px-3.5 py-2.5 border-b border-slate-200 flex items-center justify-between text-xs">
                                <span class="font-bold text-slate-800">3.6 Confusion Matrix 4 Desil (Data Testing)</span>
                                <span class="text-[10px] text-emerald-700 font-semibold bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded">Diagonal = Tebakan Benar</span>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-center text-xs">
                                    <thead class="bg-slate-50/50 text-[10px] font-semibold text-slate-500 border-b border-slate-100">
                                        <tr>
                                            <th class="py-2 px-2 text-left">Aktual \ Prediksi</th>
                                            <th class="py-2 px-2 text-rose-700 bg-rose-50/40">P: Desil 1</th>
                                            <th class="py-2 px-2 text-amber-700 bg-amber-50/40">P: Desil 2</th>
                                            <th class="py-2 px-2 text-blue-700 bg-blue-50/40">P: Desil 3</th>
                                            <th class="py-2 px-2 text-emerald-700 bg-emerald-50/40">P: Desil 4</th>
                                        </tr>
                                    </thead>
                                    <tbody id="eval-table-confusion-body" class="divide-y divide-slate-100 text-[11px] font-mono">
                                        @if($initEval && isset($initEval['confusion_matrix']))
                                            @php $cm = $initEval['confusion_matrix']; @endphp
                                            @foreach(['desil_1' => 'A: Desil 1', 'desil_2' => 'A: Desil 2', 'desil_3' => 'A: Desil 3', 'desil_4' => 'A: Desil 4'] as $actKey => $actLabel)
                                                <tr>
                                                    <td class="py-2 px-2 text-left font-sans font-semibold text-slate-700 bg-slate-50/30">{{ $actLabel }}</td>
                                                    <td class="py-2 px-2 font-bold {{ $actKey === 'desil_1' ? 'bg-rose-100/70 text-rose-900 ring-1 ring-inset ring-rose-300' : 'text-slate-600' }}">{{ $cm[$actKey]['desil_1'] ?? 0 }}</td>
                                                    <td class="py-2 px-2 font-bold {{ $actKey === 'desil_2' ? 'bg-amber-100/70 text-amber-900 ring-1 ring-inset ring-amber-300' : 'text-slate-600' }}">{{ $cm[$actKey]['desil_2'] ?? 0 }}</td>
                                                    <td class="py-2 px-2 font-bold {{ $actKey === 'desil_3' ? 'bg-blue-100/70 text-blue-900 ring-1 ring-inset ring-blue-300' : 'text-slate-600' }}">{{ $cm[$actKey]['desil_3'] ?? 0 }}</td>
                                                    <td class="py-2 px-2 font-bold {{ $actKey === 'desil_4' ? 'bg-emerald-100/70 text-emerald-900 ring-1 ring-inset ring-emerald-300' : 'text-slate-600' }}">{{ $cm[$actKey]['desil_4'] ?? 0 }}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="5" class="py-4 text-center text-slate-400 font-sans text-xs">Confusion matrix 4x4 akan terbentuk otomatis setelah pengujian data testing.</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>

                    <!-- Tabel C: Metrik Evaluasi Klasifikasi per Desil (Akurasi, Presisi, Recall, F1-Score) -->
                    <div class="rounded-xl border border-slate-200 overflow-hidden bg-white">
                        <div class="bg-slate-50 px-3.5 py-2.5 border-b border-slate-200 flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-800">Evaluasi Performa Model per Desil Bantuan (Akurasi, Presisi, Recall, F1-Score)</span>
                            <span class="text-[10px] font-mono text-slate-500">Evaluasi Standar Multiclass OLS</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50/50 text-[10px] font-semibold uppercase text-slate-500 border-b border-slate-100">
                                    <tr>
                                        <th class="py-2 px-3">Kelas Sasaran Desil</th>
                                        <th class="py-2 px-3">Alokasi &amp; Program Bantuan</th>
                                        <th class="py-2 px-3 text-center">Sampel Uji (N)</th>
                                        <th class="py-2 px-3 text-center">Presisi</th>
                                        <th class="py-2 px-3 text-center">Recall</th>
                                        <th class="py-2 px-3 text-center">F1-Score</th>
                                        <th class="py-2 px-3 text-center">Akurasi Kelas</th>
                                    </tr>
                                </thead>
                                <tbody id="eval-table-metrics-body" class="divide-y divide-slate-100 text-[11px] font-mono">
                                    @if($initEval && isset($initEval['metrics_per_desil']))
                                        @foreach($initEval['metrics_per_desil'] as $mKey => $m)
                                            <tr class="hover:bg-slate-50/50">
                                                <td class="py-2 px-3 font-medium text-slate-900 font-sans">
                                                    <span class="inline-flex items-center gap-1.5">
                                                        <span class="h-2 w-2 rounded-full shrink-0" style="background-color: {{ $mKey === 'desil_1' ? '#f43f5e' : ($mKey === 'desil_2' ? '#ea580c' : ($mKey === 'desil_3' ? '#2563eb' : '#059669')) }};"></span>
                                                        <strong>{{ $m['nama'] }}</strong>
                                                    </span>
                                                </td>
                                                <td class="py-2 px-3 font-sans text-slate-600">{{ $m['program'] }}</td>
                                                <td class="py-2 px-3 text-center text-slate-800 font-bold">{{ $m['support'] }}</td>
                                                <td class="py-2 px-3 text-center text-blue-700 font-bold">{{ $m['precision_pct'] }}</td>
                                                <td class="py-2 px-3 text-center text-amber-700 font-bold">{{ $m['recall_pct'] }}</td>
                                                <td class="py-2 px-3 text-center text-emerald-700 font-bold">{{ $m['f1_pct'] }}</td>
                                                <td class="py-2 px-3 text-center text-slate-900 font-bold">{{ $m['accuracy_pct'] }}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="7" class="py-4 text-center text-slate-400 font-sans text-xs">Metrik Akurasi, Presisi, Recall, dan F1-Score per desil akan dihitung otomatis saat pengujian data testing.</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- Tabel Histori Sesi Pelatihan Model (Clean & Minimalist - Bisa Dikelola) -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4 mb-4">
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Riwayat Pelatihan Model</h3>
                    <p class="text-[11px] text-slate-400">Kelola sesi pelatihan OLS, aktifkan model untuk inferensi live, dan inspeksi dekomposisi matriks.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <!-- Filter Format Dataset -->
                    <select id="filter-training-format" class="rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-xs text-slate-700 focus:border-slate-900 focus:outline-none cursor-pointer">
                        <option value="all">Semua Format</option>
                        <option value="gambar">Citra &amp; ZIP (YOLO11n-cls)</option>
                        <option value="csv">Tabular CSV (OLS)</option>
                        <option value="database">Database Internal</option>
                    </select>

                    <!-- Search Input -->
                    <div class="relative">
                        <input type="text" id="search-training-history" placeholder="Cari dataset / ID..."
                               class="w-36 sm:w-48 rounded-xl border border-slate-200 pl-7 pr-3 py-1.5 text-xs focus:border-slate-900 focus:outline-none">
                        <svg class="h-3.5 w-3.5 text-slate-400 absolute left-2.5 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>

                    <span id="training-count-badge" class="text-xs font-mono text-slate-500 whitespace-nowrap bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-1">
                        {{ isset($trainingList) ? $trainingList->count() : 0 }} Sesi
                    </span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="py-2.5 px-3">ID</th>
                            <th class="py-2.5 px-3">Waktu</th>
                            <th class="py-2.5 px-3">Dataset</th>
                            <th class="py-2.5 px-3">Sampel</th>
                            <th class="py-2.5 px-3">Split</th>
                            <th class="py-2.5 px-3">R²</th>
                            <th class="py-2.5 px-3">Status</th>
                            <th class="py-2.5 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="table-training-history" class="divide-y divide-slate-100">
                        @if(isset($trainingList) && $trainingList->count() > 0)
                            @foreach($trainingList as $t)
                                @php
                                    $regMeta = is_array($t->koefisien_regresi) ? $t->koefisien_regresi : [];
                                    $isYoloSession = ($regMeta['engine'] ?? null) === 'YOLO11n-cls' || str_contains((string) $t->persamaan_model, 'YOLO11n-cls');
                                    $isThisActive = $modelAktif && $t->model_id == $modelAktif->id_model;
                                @endphp
                                <tr class="hover:bg-slate-50/60 transition-colors training-row" data-id="{{ $t->id_training }}" data-format="{{ strtolower($t->format_dataset) }}" data-name="{{ strtolower($t->nama_dataset) }}">
                                    <td class="py-3 px-3 font-mono font-semibold text-slate-900">#{{ $t->id_training }}</td>
                                    <td class="py-3 px-3 text-slate-500">{{ $t->tgl_training ? $t->tgl_training->format('d M Y, H:i') : '-' }}</td>
                                    <td class="py-3 px-3">
                                        <div class="font-medium text-slate-800">{{ $t->nama_dataset }}</div>
                                        <div class="text-[10px] text-slate-400 uppercase font-mono">{{ $t->format_dataset }}{{ $isYoloSession ? ' (YOLO11n-cls best.pt)' : ' (OLS)' }}</div>
                                    </td>
                                    <td class="py-3 px-3 font-mono">
                                        <div>{{ $t->jumlah_sampel }} {{ $isYoloSession ? 'Citra' : 'Baris' }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $t->ukuran_file ?? 'Internal DB' }}</div>
                                    </td>
                                    <td class="py-3 px-3 font-mono text-slate-500">{{ $t->split_ratio ?? '80:20' }}</td>
                                    <td class="py-3 px-3 font-mono font-semibold text-emerald-600">{{ number_format($t->r_squared * 100, 1) }}%</td>
                                    <td class="py-3 px-3">
                                        @if($isYoloSession)
                                            <span class="badge-status-item rounded px-2 py-0.5 text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">best.pt</span>
                                        @else
                                            <span class="badge-status-item rounded px-2 py-0.5 text-[10px] font-semibold {{ $isThisActive ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-50 text-slate-600 border border-slate-200' }}">
                                                {{ $isThisActive ? 'Aktif' : 'Tersimpan' }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3 text-right">
                                        <div class="inline-flex items-center gap-1.5 justify-end">
                                            <!-- Detail Button -->
                                            <button type="button" class="btn-detail-training p-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 text-slate-600 hover:text-slate-900 transition-colors cursor-pointer" title="Lihat Detail Sesi Pelatihan" data-id="{{ $t->id_training }}">
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </button>

                                            <!-- Activate Button -->
                                            <button type="button" class="btn-activate-training p-1.5 rounded-lg border {{ ($isThisActive || $isYoloSession) ? 'border-emerald-200 bg-emerald-50 text-emerald-700 opacity-60 cursor-default' : 'border-slate-200 hover:bg-emerald-50 hover:border-emerald-300 text-slate-600 hover:text-emerald-700 cursor-pointer' }} transition-colors" title="{{ $isYoloSession ? 'Bobot visual best.pt aktif otomatis di ekstraksi foto' : ($isThisActive ? 'Model Ini Sedang Aktif' : 'Jadikan Model Aktif untuk Prediksi') }}" data-id="{{ $t->id_training }}" {{ ($isThisActive || $isYoloSession) ? 'disabled' : '' }}>
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </button>

                                            <!-- Delete Button -->
                                            <button type="button" class="btn-delete-training p-1.5 rounded-lg border border-slate-200 hover:bg-rose-50 hover:border-rose-300 text-slate-400 hover:text-rose-600 transition-colors cursor-pointer" title="Hapus Riwayat Sesi" data-id="{{ $t->id_training }}" data-name="{{ $t->nama_dataset }}">
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr id="empty-training-row">
                                <td colspan="8" class="py-10 px-4 text-center">
                                    <div class="mx-auto max-w-md space-y-2.5">
                                        <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 border border-amber-200 text-amber-600">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                            </svg>
                                        </div>
                                        <div class="text-xs font-bold text-slate-900">Belum Ada Data Pelatihan Tersimpan</div>
                                        <p class="text-[11px] text-slate-500 leading-relaxed">
                                            Silakan upload data training terlebih dahulu (format .CSV, .ZIP, atau Koleksi Gambar) pada formulir di atas untuk melatih model.
                                        </p>
                                        <div class="pt-1">
                                            <button type="button" data-format="csv" class="btn-quick-upload-training inline-flex items-center gap-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 text-xs font-semibold transition-colors cursor-pointer">
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                                </svg>
                                                <span>Upload Data Training Dulu</span>
                                            </button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- USE CASE 5: MONITORING DAN MANAJEMEN MODEL AI                  -->
    <!-- Include: Lihat Dataset Histori -> Validasi Sesi Autentikasi    -->
    <!--          -> Panggil Parameter Aktif -> Kalkulasi Akurasi       -->
    <!--          -> Split Dataset -> Melihat Hasil                     -->
    <!-- ============================================================== -->
