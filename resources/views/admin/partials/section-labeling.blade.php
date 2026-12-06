<!-- ============================================================== -->
<!-- SECTION: STUDIO LABELING 4 DESIL PALANRO                       -->
<!-- ============================================================== -->
<section id="section-labeling" class="admin-section hidden space-y-6">

    <!-- 1. Header Banner Studio (Modern Clean Palanro AI Palette) -->
    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 sm:p-7 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="space-y-2 max-w-2xl">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80 shadow-2xs">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        Dataset Studio v2.0
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200/80">
                        <svg class="w-3 h-3 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        YOLO11n-cls &amp; Dual-Model Palanro
                    </span>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                        Bab 3.5 &amp; 3.6
                    </span>
                </div>
                <h2 class="text-xl sm:text-2xl font-black tracking-tight text-slate-900">
                    Studio Labeling 4 Desil Palanro
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Anotasi dan validasi citra fisik rumah warga secara instan ke dalam 4 tingkatan Desil Bansos Palanro dan filter Non-Rumah untuk menghasilkan akurasi pelatihan model visual terbaik.
                </p>
            </div>

            <!-- Action Buttons: Minimalist, Cohesive & Clean -->
            <div class="flex items-center gap-2 lg:justify-end shrink-0">
                <!-- 1. Auto-Label AI (Secondary Action) -->
                <button type="button" id="btn-auto-extract-all" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-white text-slate-700 border border-slate-200/90 hover:bg-slate-50 hover:text-slate-900 transition-all shadow-2xs cursor-pointer" title="Ekstraksi fitur citra & sinkronkan Desil secara otomatis untuk seluruh foto dataset menggunakan Python Vision Engine">
                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                    </svg>
                    <span>Auto-Label AI</span>
                </button>

                <!-- 2. Latih Model (Primary Action) -->
                <button type="button" id="btn-train-from-labeling" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-blue-600 text-white hover:bg-blue-700 transition-all shadow-2xs cursor-pointer hover:shadow-xs" title="Mulai pelatihan model visual YOLO11">
                    <svg class="w-3.5 h-3.5 text-yellow-300" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    <span>Latih Model</span>
                </button>

                <!-- 3. Dropdown Menu (••• Opsi Dataset) -->
                <div class="relative" id="labeling-more-menu-wrap">
                    <button type="button" id="btn-labeling-more-toggle" class="inline-flex items-center justify-center w-8.5 h-8.5 rounded-xl border border-slate-200 bg-white text-slate-500 hover:text-slate-800 hover:bg-slate-50 transition-all shadow-2xs cursor-pointer focus:outline-none" title="Opsi dataset lainnya">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                        </svg>
                    </button>
                    <!-- Dropdown Content -->
                    <div id="labeling-more-menu" class="hidden absolute right-0 mt-2 w-48 rounded-2xl bg-white border border-slate-200/90 shadow-xl py-1.5 z-40">
                        <button type="button" id="btn-export-zip" class="w-full text-left px-3.5 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-slate-900 flex items-center gap-2.5 transition-colors cursor-pointer">
                            <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            <span>Unduh Dataset (.ZIP)</span>
                        </button>
                        <div class="my-1 border-t border-slate-100"></div>
                        <button type="button" id="btn-clear-all-labeling" class="w-full text-left px-3.5 py-2.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 flex items-center gap-2.5 transition-colors cursor-pointer">
                            <svg class="w-4 h-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            <span>Hapus Semua Foto</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Ringkasan Statistik Dataset Labeling & Distribusi Kelas -->
    <div class="space-y-3">
        <!-- 7 KPI Cards Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-4 xl:grid-cols-7 gap-3">
            <!-- 1. Total Foto -->
            <div class="rounded-2xl bg-white border border-slate-200/80 p-4 shadow-2xs hover:shadow-sm transition-all hover:-translate-y-0.5 flex flex-col justify-between relative group">
                <div class="flex items-center justify-between gap-1 mb-2">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Foto</span>
                    <span class="p-1 rounded-lg bg-slate-100 text-slate-600">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                </div>
                <div>
                    <div class="flex items-baseline gap-1">
                        <span id="stat-total" class="text-2xl font-black font-mono text-slate-900">0</span>
                        <span class="text-[10px] text-slate-400 font-medium">berkas</span>
                    </div>
                    <div class="flex items-center justify-between mt-2 pt-2 border-t border-slate-100 text-[10px]">
                        <span class="text-slate-500 font-medium">Semua Dataset</span>
                        <span class="font-bold text-slate-700 bg-slate-100 px-1.5 py-0.5 rounded">100%</span>
                    </div>
                </div>
            </div>

            <!-- 2. Belum Dilabel -->
            <div class="rounded-2xl bg-white border border-amber-200/80 p-4 shadow-2xs hover:shadow-sm transition-all hover:-translate-y-0.5 flex flex-col justify-between relative group bg-gradient-to-b from-amber-50/30 to-white">
                <div class="flex items-center justify-between gap-1 mb-2">
                    <span class="text-[11px] font-bold text-amber-700 uppercase tracking-wider">Belum Dilabel</span>
                    <span class="p-1 rounded-lg bg-amber-100 text-amber-700">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </span>
                </div>
                <div>
                    <div class="flex items-baseline gap-1">
                        <span id="stat-unlabeled" class="text-2xl font-black font-mono text-amber-900">0</span>
                        <span class="text-[10px] text-amber-600 font-medium">berkas</span>
                    </div>
                    <div class="flex items-center justify-between mt-2 pt-2 border-t border-amber-100 text-[10px]">
                        <span class="text-amber-700 font-medium">Perlu Anotasi</span>
                        <span id="pct-unlabeled" class="font-bold text-amber-800 bg-amber-100 px-1.5 py-0.5 rounded">0%</span>
                    </div>
                </div>
            </div>

            <!-- 3. Desil 1 (PKH) -->
            <div class="rounded-2xl bg-white border border-rose-200/80 p-4 shadow-2xs hover:shadow-sm transition-all hover:-translate-y-0.5 flex flex-col justify-between relative group bg-gradient-to-b from-rose-50/30 to-white">
                <div class="flex items-center justify-between gap-1 mb-2">
                    <span class="text-[11px] font-bold text-rose-700 uppercase tracking-wider">Desil 1 (PKH)</span>
                    <span class="p-1 rounded-lg bg-rose-100 text-rose-700">
                        <span class="font-mono text-[10px] font-black">D1</span>
                    </span>
                </div>
                <div>
                    <div class="flex items-baseline gap-1">
                        <span id="stat-desil-1" class="text-2xl font-black font-mono text-rose-900">0</span>
                        <span class="text-[10px] text-rose-600 font-medium">berkas</span>
                    </div>
                    <div class="flex items-center justify-between mt-2 pt-2 border-t border-rose-100 text-[10px]">
                        <span class="text-rose-700 font-medium truncate" title="Rusak Berat (≥75)">Rusak Berat</span>
                        <span id="pct-desil-1" class="font-bold text-rose-800 bg-rose-100 px-1.5 py-0.5 rounded">0%</span>
                    </div>
                </div>
            </div>

            <!-- 4. Desil 2 (BPNT) -->
            <div class="rounded-2xl bg-white border border-orange-200/80 p-4 shadow-2xs hover:shadow-sm transition-all hover:-translate-y-0.5 flex flex-col justify-between relative group bg-gradient-to-b from-orange-50/30 to-white">
                <div class="flex items-center justify-between gap-1 mb-2">
                    <span class="text-[11px] font-bold text-orange-700 uppercase tracking-wider">Desil 2 (BPNT)</span>
                    <span class="p-1 rounded-lg bg-orange-100 text-orange-700">
                        <span class="font-mono text-[10px] font-black">D2</span>
                    </span>
                </div>
                <div>
                    <div class="flex items-baseline gap-1">
                        <span id="stat-desil-2" class="text-2xl font-black font-mono text-orange-900">0</span>
                        <span class="text-[10px] text-orange-600 font-medium">berkas</span>
                    </div>
                    <div class="flex items-center justify-between mt-2 pt-2 border-t border-orange-100 text-[10px]">
                        <span class="text-orange-700 font-medium truncate" title="Rusak Sedang (50-74)">Rusak Sedang</span>
                        <span id="pct-desil-2" class="font-bold text-orange-800 bg-orange-100 px-1.5 py-0.5 rounded">0%</span>
                    </div>
                </div>
            </div>

            <!-- 5. Desil 3 (CPP) -->
            <div class="rounded-2xl bg-white border border-blue-200/80 p-4 shadow-2xs hover:shadow-sm transition-all hover:-translate-y-0.5 flex flex-col justify-between relative group bg-gradient-to-b from-blue-50/30 to-white">
                <div class="flex items-center justify-between gap-1 mb-2">
                    <span class="text-[11px] font-bold text-blue-700 uppercase tracking-wider">Desil 3 (CPP)</span>
                    <span class="p-1 rounded-lg bg-blue-100 text-blue-700">
                        <span class="font-mono text-[10px] font-black">D3</span>
                    </span>
                </div>
                <div>
                    <div class="flex items-baseline gap-1">
                        <span id="stat-desil-3" class="text-2xl font-black font-mono text-blue-900">0</span>
                        <span class="text-[10px] text-blue-600 font-medium">berkas</span>
                    </div>
                    <div class="flex items-center justify-between mt-2 pt-2 border-t border-blue-100 text-[10px]">
                        <span class="text-blue-700 font-medium truncate" title="Rusak Ringan (25-49)">Rusak Ringan</span>
                        <span id="pct-desil-3" class="font-bold text-blue-800 bg-blue-100 px-1.5 py-0.5 rounded">0%</span>
                    </div>
                </div>
            </div>

            <!-- 6. Desil 4 (Mandiri) -->
            <div class="rounded-2xl bg-white border border-emerald-200/80 p-4 shadow-2xs hover:shadow-sm transition-all hover:-translate-y-0.5 flex flex-col justify-between relative group bg-gradient-to-b from-emerald-50/30 to-white">
                <div class="flex items-center justify-between gap-1 mb-2">
                    <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider">Desil 4 (Mandiri)</span>
                    <span class="p-1 rounded-lg bg-emerald-100 text-emerald-700">
                        <span class="font-mono text-[10px] font-black">D4</span>
                    </span>
                </div>
                <div>
                    <div class="flex items-baseline gap-1">
                        <span id="stat-desil-4" class="text-2xl font-black font-mono text-emerald-900">0</span>
                        <span class="text-[10px] text-emerald-600 font-medium">berkas</span>
                    </div>
                    <div class="flex items-center justify-between mt-2 pt-2 border-t border-emerald-100 text-[10px]">
                        <span class="text-emerald-700 font-medium truncate" title="Permanen (0-24)">Permanen</span>
                        <span id="pct-desil-4" class="font-bold text-emerald-800 bg-emerald-100 px-1.5 py-0.5 rounded">0%</span>
                    </div>
                </div>
            </div>

            <!-- 7. Bukan Rumah -->
            <div class="rounded-2xl bg-white border border-slate-300/80 p-4 shadow-2xs hover:shadow-sm transition-all hover:-translate-y-0.5 flex flex-col justify-between relative group bg-gradient-to-b from-slate-100/40 to-white">
                <div class="flex items-center justify-between gap-1 mb-2">
                    <span class="text-[11px] font-bold text-slate-600 uppercase tracking-wider">Bukan Rumah</span>
                    <span class="p-1 rounded-lg bg-slate-200 text-slate-700">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                    </span>
                </div>
                <div>
                    <div class="flex items-baseline gap-1">
                        <span id="stat-bukan-rumah" class="text-2xl font-black font-mono text-slate-800">0</span>
                        <span class="text-[10px] text-slate-500 font-medium">berkas</span>
                    </div>
                    <div class="flex items-center justify-between mt-2 pt-2 border-t border-slate-200 text-[10px]">
                        <span class="text-slate-500 font-medium truncate" title="Filter Non-Objek">Non-Objek</span>
                        <span id="pct-bukan-rumah" class="font-bold text-slate-700 bg-slate-200 px-1.5 py-0.5 rounded">0%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Proportional Dataset Distribution Bar -->
        <div class="rounded-2xl bg-white border border-slate-200/80 p-3 sm:px-4 sm:py-3 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-xs font-bold text-slate-700 shrink-0">
                <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <span>Keseimbangan Dataset (Distribusi Kelas):</span>
            </div>
            <div class="flex-1 w-full bg-slate-100 rounded-full h-3 overflow-hidden flex shadow-inner">
                <div id="bar-desil-1" class="h-full bg-rose-500 transition-all duration-500" style="width: 0%;" title="Desil 1 (PKH)"></div>
                <div id="bar-desil-2" class="h-full bg-orange-500 transition-all duration-500" style="width: 0%;" title="Desil 2 (BPNT)"></div>
                <div id="bar-desil-3" class="h-full bg-blue-500 transition-all duration-500" style="width: 0%;" title="Desil 3 (CPP)"></div>
                <div id="bar-desil-4" class="h-full bg-emerald-500 transition-all duration-500" style="width: 0%;" title="Desil 4 (Mandiri)"></div>
                <div id="bar-bukan-rumah" class="h-full bg-slate-400 transition-all duration-500" style="width: 0%;" title="Bukan Rumah"></div>
                <div id="bar-unlabeled" class="h-full bg-amber-400 transition-all duration-500" style="width: 0%;" title="Belum Dilabel"></div>
            </div>
            <div class="flex flex-wrap items-center gap-3 text-[10px] font-semibold text-slate-500 shrink-0">
                <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-rose-500"></span> D1</span>
                <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-orange-500"></span> D2</span>
                <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-blue-500"></span> D3</span>
                <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> D4</span>
                <span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-slate-400"></span> Non</span>
            </div>
        </div>
    </div>

    <!-- 3. Mode Fast Labeling (Single Photo Focus Canvas Anotator) -->
    <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-7 shadow-sm space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <span class="p-1.5 rounded-lg bg-blue-50 text-blue-600 border border-blue-200">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </span>
                    <span>Mode Cepat: Anotasi 1-Klik &amp; Shortcut Keyboard</span>
                </h3>
                <p class="text-xs text-slate-500 mt-1">
                    Cukup tekan tombol angka <kbd class="px-1.5 py-0.5 bg-slate-100 border border-slate-300 rounded font-mono font-bold text-slate-800 text-[10px]">1</kbd>, <kbd class="px-1.5 py-0.5 bg-slate-100 border border-slate-300 rounded font-mono font-bold text-slate-800 text-[10px]">2</kbd>, <kbd class="px-1.5 py-0.5 bg-slate-100 border border-slate-300 rounded font-mono font-bold text-slate-800 text-[10px]">3</kbd>, <kbd class="px-1.5 py-0.5 bg-slate-100 border border-slate-300 rounded font-mono font-bold text-slate-800 text-[10px]">4</kbd>, atau <kbd class="px-1.5 py-0.5 bg-slate-100 border border-slate-300 rounded font-mono font-bold text-slate-800 text-[10px]">X</kbd> di keyboard untuk melabeli foto dan otomatis lanjut ke foto berikutnya!
                </p>
            </div>
            
            <div class="flex items-center gap-2 self-start sm:self-center">
                <span id="fast-label-counter" class="text-xs font-mono font-bold px-3 py-1.5 rounded-xl bg-slate-100 text-slate-700 border border-slate-200">
                    Foto 0 / 0
                </span>
                <button type="button" id="fast-btn-prev" class="p-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 shadow-2xs cursor-pointer transition-colors" title="Foto Sebelumnya (Panah Kiri)">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                </button>
                <button type="button" id="fast-btn-next" class="p-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 shadow-2xs cursor-pointer transition-colors" title="Foto Berikutnya (Panah Kanan)">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <!-- Canvas Studio Pratinjau Foto & Informasi Berkas di Bawahnya -->
            <div class="lg:col-span-7 flex flex-col">
                <!-- Frame Gambar Utama -->
                <div class="flex-1 flex flex-col items-center justify-center p-4 rounded-2xl bg-linear-to-b from-slate-950 via-slate-900 to-slate-950 border border-slate-800 min-h-[380px] max-h-[460px] relative overflow-hidden group shadow-inner">
                    <img id="fast-preview-img" src="" alt="Pratinjau Foto Labeling" class="max-h-[410px] w-auto max-w-full object-contain rounded-xl shadow-2xl transition-transform duration-300 group-hover:scale-[1.01]" />
                    
                    <div id="fast-preview-empty" class="text-center py-16 text-slate-400">
                        <div class="w-16 h-16 mx-auto rounded-2xl bg-slate-800/80 border border-slate-700 flex items-center justify-center text-slate-500 mb-3">
                            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <p class="text-sm font-bold text-slate-300">Tidak ada foto dalam antrean filter ini</p>
                        <p class="text-xs text-slate-500 mt-1">Unggah foto baru di bawah atau beralih ke tab filter "Semua".</p>
                    </div>

                    <!-- Floating Current Label Pill di Sudut Atas Foto -->
                    <div class="absolute top-3 left-3 flex items-center gap-2">
                        <span id="fast-preview-badge" class="px-3 py-1 rounded-full text-xs font-bold border backdrop-blur-md shadow-md bg-slate-900/90 text-slate-200 border-slate-700">
                            Belum Dilabeli
                        </span>
                    </div>
                </div>

                <!-- Informasi Berkas Tepat di Bawah Gambar -->
                <div class="mt-3 p-3.5 rounded-2xl border border-slate-200/90 bg-slate-50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 shadow-2xs">
                    <div class="flex items-center gap-2 min-w-0">
                        <div class="p-1.5 rounded-lg bg-blue-50 text-blue-600 border border-blue-200 shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Berkas Foto Aktif:</span>
                            <span id="fast-filename" class="font-mono text-xs font-bold text-slate-900 truncate block select-all" title="Klik untuk salin nama berkas">-</span>
                        </div>
                    </div>

                    <button type="button" id="fast-btn-delete" class="text-rose-600 hover:text-white hover:bg-rose-600 border border-rose-200 hover:border-rose-600 px-3 py-1.5 rounded-xl text-xs font-semibold flex items-center gap-1.5 transition-all cursor-pointer shrink-0 self-end sm:self-center shadow-2xs">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        <span>Hapus Foto</span>
                    </button>
                </div>
            </div>

            <!-- Panel Tombol Interaktif Tagging 1-Klik -->
            <div class="lg:col-span-5 flex flex-col justify-between space-y-2.5">
                <div class="flex items-center justify-between pb-1">
                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Pilih Klasifikasi Desil:</span>
                    <span class="text-[11px] text-slate-400 font-medium">Klik atau tekan angka</span>
                </div>

                <!-- Tombol Desil 1 -->
                <button type="button" data-label-val="desil_1" class="btn-fast-tag w-full p-3 sm:p-3.5 rounded-2xl text-left transition-all flex items-center justify-between gap-3 cursor-pointer group shadow-2xs hover:shadow-md hover:-translate-y-0.5" style="background-color: #fff1f2; border: 2px solid #fecdd3;">
                    <div class="flex items-center gap-3 min-w-0 flex-1">
                        <span class="w-8 h-8 rounded-xl font-black text-sm flex items-center justify-center shadow-xs shrink-0" style="background-color: #e11d48 !important; color: #ffffff !important; width: 32px; height: 32px; min-width: 32px; border-radius: 12px; display: inline-flex;">1</span>
                        <div class="min-w-0 flex-1">
                            <span class="block text-xs font-bold truncate" style="color: #881337;">DESIL 1: Program Keluarga Harapan (PKH)</span>
                            <span class="block text-[11px] truncate" style="color: #be123c;">Rusak Berat / Sangat Rentan (Skor ≥ 75)</span>
                        </div>
                    </div>
                    <kbd class="px-2.5 py-1 rounded-lg text-[10px] font-mono font-bold shadow-2xs shrink-0" style="background-color: #ffffff; color: #9f1239; border: 1px solid #fecdd3;">1</kbd>
                </button>

                <!-- Tombol Desil 2 -->
                <button type="button" data-label-val="desil_2" class="btn-fast-tag w-full p-3 sm:p-3.5 rounded-2xl text-left transition-all flex items-center justify-between gap-3 cursor-pointer group shadow-2xs hover:shadow-md hover:-translate-y-0.5" style="background-color: #fff7ed; border: 2px solid #fed7aa;">
                    <div class="flex items-center gap-3 min-w-0 flex-1">
                        <span class="w-8 h-8 rounded-xl font-black text-sm flex items-center justify-center shadow-xs shrink-0" style="background-color: #ea580c !important; color: #ffffff !important; width: 32px; height: 32px; min-width: 32px; border-radius: 12px; display: inline-flex;">2</span>
                        <div class="min-w-0 flex-1">
                            <span class="block text-xs font-bold truncate" style="color: #7c2d12;">DESIL 2: Sembako / BPNT</span>
                            <span class="block text-[11px] truncate" style="color: #c2410c;">Rusak Sedang / Rentan (Skor 50 – 74)</span>
                        </div>
                    </div>
                    <kbd class="px-2.5 py-1 rounded-lg text-[10px] font-mono font-bold shadow-2xs shrink-0" style="background-color: #ffffff; color: #9a3412; border: 1px solid #fed7aa;">2</kbd>
                </button>

                <!-- Tombol Desil 3 -->
                <button type="button" data-label-val="desil_3" class="btn-fast-tag w-full p-3 sm:p-3.5 rounded-2xl text-left transition-all flex items-center justify-between gap-3 cursor-pointer group shadow-2xs hover:shadow-md hover:-translate-y-0.5" style="background-color: #eff6ff; border: 2px solid #bfdbfe;">
                    <div class="flex items-center gap-3 min-w-0 flex-1">
                        <span class="w-8 h-8 rounded-xl font-black text-sm flex items-center justify-center shadow-xs shrink-0" style="background-color: #2563eb !important; color: #ffffff !important; width: 32px; height: 32px; min-width: 32px; border-radius: 12px; display: inline-flex;">3</span>
                        <div class="min-w-0 flex-1">
                            <span class="block text-xs font-bold truncate" style="color: #1e3a8a;">DESIL 3: Bantuan Beras CPP</span>
                            <span class="block text-[11px] truncate" style="color: #1d4ed8;">Rusak Ringan / Cukup Rentan (Skor 25 – 49)</span>
                        </div>
                    </div>
                    <kbd class="px-2.5 py-1 rounded-lg text-[10px] font-mono font-bold shadow-2xs shrink-0" style="background-color: #ffffff; color: #1e40af; border: 1px solid #bfdbfe;">3</kbd>
                </button>

                <!-- Tombol Desil 4 -->
                <button type="button" data-label-val="desil_4" class="btn-fast-tag w-full p-3 sm:p-3.5 rounded-2xl text-left transition-all flex items-center justify-between gap-3 cursor-pointer group shadow-2xs hover:shadow-md hover:-translate-y-0.5" style="background-color: #ecfdf5; border: 2px solid #a7f3d0;">
                    <div class="flex items-center gap-3 min-w-0 flex-1">
                        <span class="w-8 h-8 rounded-xl font-black text-sm flex items-center justify-center shadow-xs shrink-0" style="background-color: #059669 !important; color: #ffffff !important; width: 32px; height: 32px; min-width: 32px; border-radius: 12px; display: inline-flex;">4</span>
                        <div class="min-w-0 flex-1">
                            <span class="block text-xs font-bold truncate" style="color: #064e3b;">DESIL 4: Mandiri / Non-Bansos</span>
                            <span class="block text-[11px] truncate" style="color: #047857;">Layak Huni / Permanen Kokoh (Skor 0 – 24)</span>
                        </div>
                    </div>
                    <kbd class="px-2.5 py-1 rounded-lg text-[10px] font-mono font-bold shadow-2xs shrink-0" style="background-color: #ffffff; color: #065f46; border: 1px solid #a7f3d0;">4</kbd>
                </button>

                <!-- Tombol Bukan Rumah -->
                <button type="button" data-label-val="bukan_rumah" class="btn-fast-tag w-full p-3 sm:p-3.5 rounded-2xl text-left transition-all flex items-center justify-between gap-3 cursor-pointer group shadow-2xs hover:shadow-md hover:-translate-y-0.5" style="background-color: #f8fafc; border: 2px solid #cbd5e1;">
                    <div class="flex items-center gap-3 min-w-0 flex-1">
                        <span class="w-8 h-8 rounded-xl font-black text-sm flex items-center justify-center shadow-xs shrink-0" style="background-color: #475569 !important; color: #ffffff !important; width: 32px; height: 32px; min-width: 32px; border-radius: 12px; display: inline-flex;">X</span>
                        <div class="min-w-0 flex-1">
                            <span class="block text-xs font-bold truncate" style="color: #1e293b;">BUKAN RUMAH (Non-Objek)</span>
                            <span class="block text-[11px] truncate" style="color: #475569;">Hewan, Jalan, Pohon, Screenshot, Foto Acak</span>
                        </div>
                    </div>
                    <kbd class="px-2.5 py-1 rounded-lg text-[10px] font-mono font-bold shadow-2xs shrink-0" style="background-color: #ffffff; color: #334155; border: 1px solid #cbd5e1;">X</kbd>
                </button>
            </div>
        </div>
    </div>

    <!-- 4. Area Unggah Foto & Berkas ZIP (Interactive Drag-and-Drop Zone) -->
    <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-7 shadow-xs space-y-5">
        <!-- Header Card Unggah -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-100 pb-4">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <span class="p-2 rounded-xl bg-blue-50 text-blue-600 border border-blue-200/80 shadow-2xs">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight">
                            Unggah Kumpulan Foto Rumah atau Berkas ZIP Dataset
                        </h3>
                        <p class="text-xs text-slate-500">
                            Unggah foto citra fisik hunian (JPG, PNG, WEBP) atau berkas arsip .ZIP dataset untuk dianotasi ke 4 Desil.
                        </p>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-2 shrink-0 self-start sm:self-auto">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Maks. 100 MB / batch
                </span>
            </div>
        </div>

        <!-- Box Panduan Subfolder ZIP Otomatis -->
        <div class="p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-2">
            <div class="flex items-center gap-2 text-xs font-bold text-slate-700">
                <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                <span>Dukungan Deteksi Folder Otomatis untuk Berkas .ZIP:</span>
            </div>
            <p class="text-[11px] text-slate-600 leading-relaxed">
                Bila arsip <span class="font-bold text-slate-900">.ZIP</span> Anda memiliki struktur folder di bawah ini, label kategori akan dipetakan <span class="font-semibold text-emerald-700 underline">secara otomatis 100%</span> tanpa perlu tagging manual satu per satu:
            </p>
            <div class="flex flex-wrap items-center gap-2.5 pt-1">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl font-mono text-[11px] font-bold shadow-2xs shrink-0" style="background-color: #ffe4e6; color: #be123c; border: 1px solid #fecdd3;">
                    <span style="display: inline-block; width: 8px; height: 8px; border-radius: 9999px; background-color: #f43f5e; flex-shrink: 0;"></span>
                    <span>desil_1/</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl font-mono text-[11px] font-bold shadow-2xs shrink-0" style="background-color: #ffedd5; color: #c2410c; border: 1px solid #fed7aa;">
                    <span style="display: inline-block; width: 8px; height: 8px; border-radius: 9999px; background-color: #ea580c; flex-shrink: 0;"></span>
                    <span>desil_2/</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl font-mono text-[11px] font-bold shadow-2xs shrink-0" style="background-color: #dbeafe; color: #1d4ed8; border: 1px solid #bfdbfe;">
                    <span style="display: inline-block; width: 8px; height: 8px; border-radius: 9999px; background-color: #2563eb; flex-shrink: 0;"></span>
                    <span>desil_3/</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl font-mono text-[11px] font-bold shadow-2xs shrink-0" style="background-color: #d1fae5; color: #047857; border: 1px solid #a7f3d0;">
                    <span style="display: inline-block; width: 8px; height: 8px; border-radius: 9999px; background-color: #059669; flex-shrink: 0;"></span>
                    <span>desil_4/</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl font-mono text-[11px] font-bold shadow-2xs shrink-0" style="background-color: #f1f5f9; color: #334155; border: 1px solid #cbd5e1;">
                    <span style="display: inline-block; width: 8px; height: 8px; border-radius: 9999px; background-color: #475569; flex-shrink: 0;"></span>
                    <span>bukan_rumah/</span>
                </span>
            </div>
        </div>

        <form id="form-labeling-upload" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <!-- Interactive Drag and Drop Zone Area -->
            <div id="labeling-dropzone" class="relative group rounded-2xl border-2 border-dashed border-slate-300 hover:border-blue-500 bg-slate-50/70 hover:bg-blue-50/30 p-6 sm:p-8 text-center transition-all cursor-pointer">
                <input type="file" id="labeling-file-input" name="files[]" multiple accept="image/*,.zip" 
                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" required />

                <div id="labeling-dz-empty" class="space-y-3 pointer-events-none">
                    <div class="mx-auto w-12 h-12 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-blue-600 shadow-xs group-hover:scale-110 group-hover:border-blue-400 group-hover:text-blue-700 transition-all">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm font-bold text-slate-800 group-hover:text-blue-600 transition-colors">
                            Tarik &amp; lepaskan foto atau berkas .ZIP ke sini, atau <span class="text-blue-600 underline">Klik untuk Memilih</span>
                        </p>
                        <p class="text-[11px] text-slate-400 mt-1">
                            Format yang didukung: JPG, JPEG, PNG, WEBP, atau berkas arsip ZIP tunggal
                        </p>
                    </div>
                </div>

                <!-- Indikator Berkas Terpilih (Muncul saat user memilih file) -->
                <div id="labeling-dz-filled" class="hidden items-center justify-center gap-3 py-1">
                    <div class="p-2 rounded-xl bg-emerald-100 text-emerald-700 border border-emerald-300 shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                    </div>
                    <div class="text-left min-w-0">
                        <span id="labeling-selected-text" class="block text-xs font-bold text-slate-900 truncate">-</span>
                        <span id="labeling-selected-sub" class="block text-[11px] text-emerald-700 font-medium">Berkas siap diunggah ke Studio Labeling</span>
                    </div>
                </div>
            </div>

            <!-- Konfigurasi Label Awal & Dua Tombol Aksi (Proporsional, Elegan, Presisi h-11) -->
            <div class="flex flex-col lg:flex-row lg:items-end gap-3.5 pt-1">
                <!-- Kontrol 1: Pilihan Label Awal -->
                <div class="flex-1 space-y-1.5">
                    <label for="labeling-default-label" class="block text-xs font-bold text-slate-700 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                        <span>Label Awal untuk Batch Ini (Opsional):</span>
                    </label>
                    <div class="relative w-full">
                        <select id="labeling-default-label" name="default_label" class="w-full h-11 text-xs font-semibold rounded-xl border border-slate-300 py-2.5 px-3.5 pr-9 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 bg-white text-slate-800 shadow-2xs cursor-pointer transition-all hover:border-slate-400">
                            <option value="">-- Biarkan Kosong (Unlabeled - Beri Label Manual Nanti) --</option>
                            <option value="desil_1">Desil 1: Program Keluarga Harapan (PKH) (Rusak Berat / Skor ≥ 75)</option>
                            <option value="desil_2">Desil 2: Sembako BPNT (Rusak Sedang / Skor 50–74)</option>
                            <option value="desil_3">Desil 3: Bantuan Beras CPP (Rusak Ringan / Skor 25–49)</option>
                            <option value="desil_4">Desil 4: Mandiri / Non-Bansos (Permanen / Skor 0–24)</option>
                            <option value="bukan_rumah">Bukan Rumah: Non-Objek / Sampah Citra (Dieliminasi)</option>
                        </select>
                    </div>
                </div>

                <!-- Kontrol 2: Dua Tombol Aksi (Batal Pilihan & Mulai Unggah) -->
                <div class="flex items-center gap-2.5 shrink-0">
                    <!-- Tombol 1: Batal / Reset Pilihan Berkas -->
                    <button type="button" id="btn-cancel-upload" class="h-11 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 active:bg-slate-300 border border-slate-200 transition-all cursor-pointer shadow-2xs hover:text-slate-800">
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span>Batal</span>
                    </button>

                    <!-- Tombol 2: Mulai Unggah & Masukkan ke Studio -->
                    <button type="submit" id="btn-submit-upload" class="h-11 inline-flex items-center justify-center gap-2.5 px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 transition-all cursor-pointer shadow-sm hover:shadow-md hover:-translate-y-0.5 active:translate-y-0">
                        <svg class="w-4 h-4 text-white shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                        <span id="btn-submit-upload-text">Mulai Unggah &amp; Masukkan ke Studio</span>
                    </button>
                </div>
            </div>

            <!-- Live Progress Bar saat Mengunggah -->
            <div id="labeling-upload-progress-wrap" class="hidden space-y-1.5 pt-1">
                <div class="flex items-center justify-between text-xs font-bold text-slate-700">
                    <span id="labeling-upload-progress-text" class="flex items-center gap-1.5 text-blue-700">
                        <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                        <span>Mengunggah berkas ke server...</span>
                    </span>
                    <span id="labeling-upload-progress-pct" class="font-mono text-blue-700 font-extrabold">0%</span>
                </div>
                <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden border border-slate-200">
                    <div id="labeling-upload-progress-bar" class="h-full bg-linear-to-r from-blue-500 to-indigo-600 rounded-full transition-all duration-200" style="width: 0%;"></div>
                </div>
            </div>

            <div class="flex items-center justify-between text-[11px] text-slate-400 pt-0.5">
                <span id="upload-status-label">Kapasitas maksimal 100 MB per batch. Berkas ZIP otomatis diekstrak per folder.</span>
                <span class="hidden sm:inline text-slate-400">Tekan Esc untuk batal</span>
            </div>
        </form>
    </div>

    <!-- 5. Galeri Grid Dataset Citra (Filter Tabs & Bulk Actions) -->
    <div class="rounded-3xl bg-white border border-slate-200/90 p-6 sm:p-7 shadow-sm space-y-5">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <span class="p-1.5 rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-200">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                    </span>
                    <span>Galeri Kelola Dataset Citra</span>
                </h3>
                <p class="text-xs text-slate-500 mt-1">Tinjau seluruh foto, ubah label secara batch, atau bersihkan dataset Anda.</p>
            </div>

            <!-- Segmented Pill Filter Tabs -->
            <div class="inline-flex p-1 rounded-2xl bg-slate-100 border border-slate-200/80 flex-wrap gap-1" id="label-filter-tabs">
                <button type="button" data-filter="all" class="label-tab-btn active px-3 py-1.5 rounded-xl text-xs font-bold bg-blue-600 text-white cursor-pointer shadow-xs transition-all">Semua</button>
                <button type="button" data-filter="unlabeled" class="label-tab-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-transparent text-slate-600 hover:text-slate-900 cursor-pointer transition-all">Unlabeled</button>
                <button type="button" data-filter="needs_review" class="label-tab-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-transparent text-amber-700 hover:text-amber-900 cursor-pointer transition-all">Perlu Review</button>
                <button type="button" data-filter="desil_1" class="label-tab-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-transparent text-slate-600 hover:text-rose-700 cursor-pointer transition-all">Desil 1</button>
                <button type="button" data-filter="desil_2" class="label-tab-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-transparent text-slate-600 hover:text-orange-700 cursor-pointer transition-all">Desil 2</button>
                <button type="button" data-filter="desil_3" class="label-tab-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-transparent text-slate-600 hover:text-blue-700 cursor-pointer transition-all">Desil 3</button>
                <button type="button" data-filter="desil_4" class="label-tab-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-transparent text-slate-600 hover:text-emerald-700 cursor-pointer transition-all">Desil 4</button>
                <button type="button" data-filter="bukan_rumah" class="label-tab-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-transparent text-slate-600 hover:text-slate-900 cursor-pointer transition-all">Bukan Rumah</button>
            </div>
        </div>

        <!-- Bulk Action Bar: Seleksi & Penghapusan / Pelabelan Massal -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 p-3.5 rounded-2xl bg-slate-50 border border-slate-200">
            <div class="flex flex-wrap items-center gap-2.5">
                <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-700 bg-white border border-slate-200 px-2.5 py-1.5 rounded-xl hover:border-slate-300 transition-colors">
                    <input type="checkbox" id="check-select-all" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500 w-3.5 h-3.5">
                    <span>Pilih Tampilan</span>
                </label>
                <button type="button" id="btn-select-all-filtered" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-200 transition-colors cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    <span>Pilih Semua (<span id="total-filtered-count">0</span>)</span>
                </button>
                <button type="button" id="btn-deselect-all" class="hidden inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl text-xs font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-200 transition-colors cursor-pointer">
                    &times; Batal Pilih
                </button>
                <span id="selected-counter" class="text-xs font-mono font-bold text-slate-800 bg-slate-200/90 px-2.5 py-1 rounded-lg">
                    (0 foto terpilih)
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <!-- Ubah Massal Label -->
                <div class="flex items-center gap-1.5">
                    <span class="text-xs font-medium text-slate-600">Labelkan ke:</span>
                    <select id="bulk-target-label" class="text-xs rounded-xl border-slate-300 py-1.5 px-2.5 focus:ring-blue-500 bg-white shadow-2xs">
                        <option value="desil_1">Desil 1: PKH</option>
                        <option value="desil_2">Desil 2: BPNT</option>
                        <option value="desil_3">Desil 3: Beras CPP</option>
                        <option value="desil_4">Desil 4: Mandiri</option>
                        <option value="bukan_rumah">Bukan Rumah</option>
                    </select>
                    <button type="button" id="btn-apply-bulk" class="px-3.5 py-1.5 rounded-xl text-xs font-bold text-white bg-slate-900 hover:bg-slate-800 cursor-pointer shadow-xs transition-colors">
                        Terapkan
                    </button>
                </div>

                <div class="h-4 w-px bg-slate-300 mx-1 hidden sm:block"></div>

                <!-- Tombol Hapus Massal Foto Terpilih -->
                <button type="button" id="btn-delete-selected" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-600 hover:text-white border border-rose-200 hover:border-rose-600 transition-all cursor-pointer shadow-2xs">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    <span id="btn-delete-selected-text">Hapus Terpilih</span>
                </button>
            </div>
        </div>

        <!-- Grid Items Foto -->
        <div id="labeling-grid-container" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3.5 min-h-[180px]">
            <!-- Item dirender secara dinamis oleh JavaScript -->
            <div class="col-span-full py-16 text-center text-slate-400">
                <svg class="w-8 h-8 mx-auto animate-spin text-blue-600 mb-2" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                </svg>
                <p class="text-xs font-medium text-slate-600">Memuat galeri foto dataset...</p>
            </div>
        </div>
    </div>

    <!-- 6. Kartu Referensi Eksternal: Tools Anotasi Populer -->
    <div class="rounded-3xl bg-linear-to-r from-blue-50/70 via-indigo-50/50 to-slate-50 border border-blue-200/80 p-6 shadow-xs space-y-4">
        <div class="flex items-center gap-2">
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-blue-600 text-white shadow-2xs">Rekomendasi Riset</span>
            <h4 class="text-sm font-bold text-slate-900">Alternatif Tool &amp; Website Anotasi Citra untuk Tugas Akhir / Skripsi</h4>
        </div>
        <p class="text-xs text-slate-600 leading-relaxed">
            Selain menggunakan <strong>Studio Labeling Internal PAL-SIBAS.AI</strong> yang telah terintegrasi langsung di sini, platform anotasi berikut adalah standar industri yang diakui dalam riset Computer Vision:
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5 pt-1">
            <!-- Roboflow -->
            <div class="p-4 rounded-2xl bg-white border border-blue-200/80 shadow-2xs hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-900">1. Roboflow (Paling Populer)</span>
                    <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">Cloud Web</span>
                </div>
                <p class="text-[11px] text-slate-500 mt-2 leading-relaxed">
                    Website: <a href="https://roboflow.com" target="_blank" class="text-blue-600 font-semibold hover:underline font-mono">roboflow.com</a>. Sangat mudah, ada fitur augmentasi otomatis (flip, rotasi, kecerahan), dan ekspor langsung dalam format YOLO classification / detection.
                </p>
            </div>

            <!-- Label Studio -->
            <div class="p-4 rounded-2xl bg-white border border-blue-200/80 shadow-2xs hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-900">2. Label Studio</span>
                    <span class="text-[10px] font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-full border border-blue-200">Open Source</span>
                </div>
                <p class="text-[11px] text-slate-500 mt-2 leading-relaxed">
                    Website: <a href="https://labelstud.io" target="_blank" class="text-blue-600 font-semibold hover:underline font-mono">labelstud.io</a>. Dapat di-install secara offline di laptop menggunakan Docker atau <code class="font-mono text-slate-800 bg-slate-100 px-1 py-0.5 rounded text-[10px]">pip install label-studio</code> tanpa batasan kuota.
                </p>
            </div>

            <!-- CVAT -->
            <div class="p-4 rounded-2xl bg-white border border-blue-200/80 shadow-2xs hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-900">3. CVAT (Computer Vision Tool)</span>
                    <span class="text-[10px] font-bold text-purple-700 bg-purple-50 px-2 py-0.5 rounded-full border border-purple-200">Intel Web</span>
                </div>
                <p class="text-[11px] text-slate-500 mt-2 leading-relaxed">
                    Website: <a href="https://www.cvat.ai" target="_blank" class="text-blue-600 font-semibold hover:underline font-mono">cvat.ai</a>. Standar riset akademik untuk anotasi citra dan video dengan bounding box, polygon, serta klasifikasi multi-label.
                </p>
            </div>
        </div>
    </div>

</section>
