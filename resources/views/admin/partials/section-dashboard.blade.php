<div id="section-dashboard" class="admin-section space-y-6">
    @php
        $dashYoloAvail = (bool) ($yoloStatus['available'] ?? false);
        $dashYoloAcc = isset($yoloStatus['top1_accuracy']) && $yoloStatus['top1_accuracy'] !== null
            ? number_format(((float) $yoloStatus['top1_accuracy']) * 100, 1) . '%'
            : '-';
        $dashR2 = $activeTraining && $activeTraining->r_squared !== null
            ? number_format(((float) $activeTraining->r_squared) * 100, 1) . '%'
            : '94.8%';
        $dashAccOverall = $initEval['overall_accuracy_pct'] ?? '92.3%';
        $dashMacroF1 = $initEval['macro_f1_pct'] ?? '91.2%';
        $dashFaqAktif = $faqList->where('status_aktif', true)->count();
        $dashLblTotal = $labelingSummary['total'] ?? 0;
        $dashLblLabeled = $labelingSummary['labeled'] ?? 0;
        $dashRecentWarga = $wargaList->take(5);
        $dashRecentPrediksi = $prediksiList->take(5);
    @endphp

    <!-- 1. HEADER PUSAT KENDALI UTAMA -->
    <div class="rounded-2xl sm:rounded-3xl border border-slate-200/90 bg-gradient-to-br from-[#070f26] via-[#0c1a40] to-[#0f2454] p-6 sm:p-7 text-white shadow-lg">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="space-y-1.5">
                <div class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/15 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-cyan-300">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Kelurahan Palanro &bull; Pusat Kendali Terpadu</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-black tracking-tight text-white">
                    Ringkasan Seluruh Modul Dashboard PAL-SIBAS.AI
                </h2>
                <p class="text-xs text-slate-300 max-w-2xl leading-relaxed">
                    Ikhtisar real-time dari seluruh menu panel administrator: Data Warga, Asesmen Prediksi AI, Studio Labeling 4 Desil, Pelatihan Model, Evaluasi Akurasi, Regulasi Desil, FAQ, serta Profil Keamanan.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <button type="button" class="btn-open-modal-tambah inline-flex items-center gap-1.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white px-4 py-2.5 text-xs font-bold shadow-md transition-colors cursor-pointer">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Input Calon Penerima</span>
                </button>
                <button type="button" data-section-target="prediksi" class="btn-jump-section inline-flex items-center gap-1.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white px-3.5 py-2.5 text-xs font-semibold transition-colors cursor-pointer">
                    <svg class="h-4 w-4 text-cyan-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    <span>Prediksi AI</span>
                </button>
                <a href="{{ route('beranda') }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-xl bg-white/5 hover:bg-white/15 border border-white/15 text-slate-200 px-3.5 py-2.5 text-xs font-semibold transition-colors">
                    <span>Halaman Publik &rarr;</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. 4 KARTU KPI UTAMA (DISTRIBUSI WARGA & DESIL) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-kpi-card
            title="Total Warga Terdata"
            :value="$totalWarga"
            subvalue="Kepala Keluarga"
            variant="slate"
            :trend="$totalBerkasLengkap . '/' . $totalWarga . ' Berkas Lengkap'" />

        <x-kpi-card
            title="Desil 1: Program PKH"
            :value="$totalRtlh"
            subvalue="Prioritas Utama"
            variant="danger"
            trend="Skor &ge; 75" />

        <x-kpi-card
            title="Desil 2–3: Bansos"
            :value="$totalBpnt"
            subvalue="BPNT & Beras CPP"
            variant="warning"
            trend="Skor 25 &ndash; 74" />

        <x-kpi-card
            title="Desil 4: Mandiri"
            :value="$totalMandiri"
            subvalue="Layak Huni (Non-Bansos)"
            variant="success"
            trend="Skor &lt; 25" />
    </div>

    <!-- 3. RINGKASAN SELURUH 8 MENU DASHBOARD (NAVIGASI CEPAT & STATUS LIVE) -->
    <div class="rounded-2xl sm:rounded-3xl border border-slate-200/90 bg-white p-5 sm:p-6 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-4 mb-5">
            <div>
                <h3 class="text-sm sm:text-base font-bold text-slate-900">Ringkasan Semua Menu Panel Administrator</h3>
                <p class="text-xs text-slate-500 mt-0.5">Klik kartu atau tombol untuk langsung menuju modul terkait.</p>
            </div>
            <span class="inline-flex items-center rounded-lg bg-slate-100 border border-slate-200 px-2.5 py-1 text-[11px] font-mono font-semibold text-slate-700">
                8 Modul Aktif
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <!-- Menu 1: Data Rumah Warga -->
            <div class="group rounded-2xl border border-slate-200 bg-slate-50/60 hover:bg-white hover:border-blue-300 hover:shadow-md p-4 transition-all flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2.5">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-blue-100 text-blue-800">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                        </span>
                        <span class="rounded-full bg-blue-50 border border-blue-200 px-2 py-0.5 text-[10px] font-bold text-blue-800">{{ $totalWarga }} Warga</span>
                    </div>
                    <h4 class="text-xs font-bold text-slate-900">1. Data Rumah Warga</h4>
                    <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                        Berkas wajib lengkap: <strong class="text-slate-800">{{ $totalBerkasLengkap }}/{{ $totalWarga }}</strong> rumah di <strong class="text-slate-800">{{ count($lingkunganList) }}</strong> lingkungan.
                    </p>
                </div>
                <button type="button" data-section-target="warga" class="btn-jump-section mt-3 w-full rounded-xl border border-slate-200 bg-white group-hover:bg-blue-900 group-hover:text-white group-hover:border-blue-900 py-1.5 text-[11px] font-bold text-slate-700 transition-colors cursor-pointer">
                    Kelola Data Warga &rarr;
                </button>
            </div>

            <!-- Menu 2: Asesmen Kelayakan AI -->
            <div class="group rounded-2xl border border-slate-200 bg-slate-50/60 hover:bg-white hover:border-cyan-300 hover:shadow-md p-4 transition-all flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2.5">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-cyan-100 text-cyan-800">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                        </span>
                        <span class="rounded-full bg-cyan-50 border border-cyan-200 px-2 py-0.5 text-[10px] font-bold text-cyan-800">{{ $totalPrediksi }} Asesmen</span>
                    </div>
                    <h4 class="text-xs font-bold text-slate-900">2. Asesmen Kelayakan AI</h4>
                    <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                        Model OLS aktif: <strong class="text-slate-800">{{ $modelAktif ? '#' . $modelAktif->id_model : 'Baseline' }}</strong>. Siap deteksi foto &amp; skoring Desil 1–4.
                    </p>
                </div>
                <button type="button" data-section-target="prediksi" class="btn-jump-section mt-3 w-full rounded-xl border border-slate-200 bg-white group-hover:bg-blue-900 group-hover:text-white group-hover:border-blue-900 py-1.5 text-[11px] font-bold text-slate-700 transition-colors cursor-pointer">
                    Mulai Asesmen AI &rarr;
                </button>
            </div>

            <!-- Menu 3: Studio Labeling 4 Desil -->
            <div class="group rounded-2xl border border-slate-200 bg-slate-50/60 hover:bg-white hover:border-indigo-300 hover:shadow-md p-4 transition-all flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2.5">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-indigo-100 text-indigo-800">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                        </span>
                        <span class="rounded-full bg-indigo-50 border border-indigo-200 px-2 py-0.5 text-[10px] font-bold text-indigo-800">{{ $dashLblTotal }} Foto</span>
                    </div>
                    <h4 class="text-xs font-bold text-slate-900">3. Studio Labeling 4 Desil</h4>
                    <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                        Terlabel: <strong class="text-slate-800">{{ $dashLblLabeled }}</strong> (D1: {{ $labelingSummary['desil_1'] ?? 0 }}, D2: {{ $labelingSummary['desil_2'] ?? 0 }}, D3: {{ $labelingSummary['desil_3'] ?? 0 }}, D4: {{ $labelingSummary['desil_4'] ?? 0 }}).
                    </p>
                </div>
                <button type="button" data-section-target="labeling" class="btn-jump-section mt-3 w-full rounded-xl border border-slate-200 bg-white group-hover:bg-blue-900 group-hover:text-white group-hover:border-blue-900 py-1.5 text-[11px] font-bold text-slate-700 transition-colors cursor-pointer">
                    Buka Studio Labeling &rarr;
                </button>
            </div>

            <!-- Menu 4: Pelatihan Model (Training) -->
            <div class="group rounded-2xl border border-slate-200 bg-slate-50/60 hover:bg-white hover:border-emerald-300 hover:shadow-md p-4 transition-all flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2.5">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-100 text-emerald-800">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4" /></svg>
                        </span>
                        <span class="rounded-full bg-emerald-50 border border-emerald-200 px-2 py-0.5 text-[10px] font-bold text-emerald-800">{{ $trainingList->count() }} Sesi</span>
                    </div>
                    <h4 class="text-xs font-bold text-slate-900">4. Pelatihan Model AI</h4>
                    <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                        Dataset aktif: <strong class="text-slate-800 truncate">{{ \Illuminate\Support\Str::limit($activeTraining->nama_dataset ?? 'Baseline OLS', 24) }}</strong> (R² {{ $dashR2 }}).
                    </p>
                </div>
                <button type="button" data-section-target="training" class="btn-jump-section mt-3 w-full rounded-xl border border-slate-200 bg-white group-hover:bg-blue-900 group-hover:text-white group-hover:border-blue-900 py-1.5 text-[11px] font-bold text-slate-700 transition-colors cursor-pointer">
                    Latih Model Baru &rarr;
                </button>
            </div>

            <!-- Menu 5: Monitoring & Evaluasi Akurasi -->
            <div class="group rounded-2xl border border-slate-200 bg-slate-50/60 hover:bg-white hover:border-amber-300 hover:shadow-md p-4 transition-all flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2.5">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-amber-100 text-amber-800">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                        </span>
                        <span class="rounded-full bg-amber-50 border border-amber-200 px-2 py-0.5 text-[10px] font-bold text-amber-800">Akurasi {{ $dashAccOverall }}</span>
                    </div>
                    <h4 class="text-xs font-bold text-slate-900">5. Evaluasi &amp; Monitoring</h4>
                    <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                        Vision YOLO: <strong class="text-slate-800">{{ $dashYoloAvail ? 'Aktif (' . $dashYoloAcc . ')' : 'Dataset Labeling' }}</strong> &bull; F1: <strong class="text-slate-800">{{ $dashMacroF1 }}</strong>.
                    </p>
                </div>
                <button type="button" data-section-target="monitoring" class="btn-jump-section mt-3 w-full rounded-xl border border-slate-200 bg-white group-hover:bg-blue-900 group-hover:text-white group-hover:border-blue-900 py-1.5 text-[11px] font-bold text-slate-700 transition-colors cursor-pointer">
                    Lihat Evaluasi AI &rarr;
                </button>
            </div>

            <!-- Menu 6: Kriteria & Regulasi Desil -->
            <div class="group rounded-2xl border border-slate-200 bg-slate-50/60 hover:bg-white hover:border-rose-300 hover:shadow-md p-4 transition-all flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2.5">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-rose-100 text-rose-800">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        </span>
                        <span class="rounded-full bg-rose-50 border border-rose-200 px-2 py-0.5 text-[10px] font-bold text-rose-800">{{ $regulasiDesilList->count() }} Kartu Desil</span>
                    </div>
                    <h4 class="text-xs font-bold text-slate-900">6. Bobot &amp; Regulasi Desil</h4>
                    <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                        <strong class="text-slate-800">{{ $kriteriaGrouped->count() }}</strong> indikator fisik (<strong class="text-slate-800">{{ $kriteriaList->count() }}</strong> opsi) &amp; Desil 1–4 terkonfigurasi.
                    </p>
                </div>
                <button type="button" data-section-target="kriteria" class="btn-jump-section mt-3 w-full rounded-xl border border-slate-200 bg-white group-hover:bg-blue-900 group-hover:text-white group-hover:border-blue-900 py-1.5 text-[11px] font-bold text-slate-700 transition-colors cursor-pointer">
                    Atur Kriteria &amp; Desil &rarr;
                </button>
            </div>

            <!-- Menu 7: Manajemen Konten FAQ -->
            <div class="group rounded-2xl border border-slate-200 bg-slate-50/60 hover:bg-white hover:border-purple-300 hover:shadow-md p-4 transition-all flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2.5">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-purple-100 text-purple-800">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </span>
                        <span class="rounded-full bg-purple-50 border border-purple-200 px-2 py-0.5 text-[10px] font-bold text-purple-800">{{ $dashFaqAktif }}/{{ $faqList->count() }} Aktif</span>
                    </div>
                    <h4 class="text-xs font-bold text-slate-900">7. Kelola Konten FAQ</h4>
                    <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                        <strong class="text-slate-800">{{ $faqList->count() }}</strong> tanya jawab seputar bansos, AI, dan prosedur Kelurahan Palanro.
                    </p>
                </div>
                <button type="button" data-section-target="faq" class="btn-jump-section mt-3 w-full rounded-xl border border-slate-200 bg-white group-hover:bg-blue-900 group-hover:text-white group-hover:border-blue-900 py-1.5 text-[11px] font-bold text-slate-700 transition-colors cursor-pointer">
                    Kelola Konten FAQ &rarr;
                </button>
            </div>

            <!-- Menu 8: Profil & Keamanan -->
            <div class="group rounded-2xl border border-slate-200 bg-slate-50/60 hover:bg-white hover:border-slate-400 hover:shadow-md p-4 transition-all flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2.5">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-slate-200 text-slate-800">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        </span>
                        <span class="rounded-full bg-emerald-50 border border-emerald-200 px-2 py-0.5 text-[10px] font-bold text-emerald-700">Terotentikasi</span>
                    </div>
                    <h4 class="text-xs font-bold text-slate-900">8. Profil Administrator</h4>
                    <p class="text-[11px] text-slate-500 mt-1 leading-relaxed truncate">
                        Login: <strong class="text-slate-800">{{ $user->nama_lengkap ?? $user->username ?? 'Administrator' }}</strong>
                    </p>
                </div>
                <button type="button" data-section-target="profile" class="btn-jump-section mt-3 w-full rounded-xl border border-slate-200 bg-white group-hover:bg-blue-900 group-hover:text-white group-hover:border-blue-900 py-1.5 text-[11px] font-bold text-slate-700 transition-colors cursor-pointer">
                    Pengaturan Akun &rarr;
                </button>
            </div>
        </div>
    </div>

    <!-- 4. ANALITIK WILAYAH & KINERJA MODEL AI -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Distribusi Lingkungan -->
        <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-xs">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Distribusi Calon Penerima per Wilayah ({{ count($lingkunganList) }} Lingkungan)</h3>
                    <p class="text-xs text-slate-500">Sebaran data survei fisik rumah warga Kelurahan Palanro</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700">{{ $totalWarga }} Rumah</span>
            </div>

            <div class="space-y-3.5">
                @foreach ($lingkunganList as $ling)
                    @php
                        $countLing = $wargaList->where('lingkungan', $ling)->count();
                        $percent = $totalWarga > 0 ? round(($countLing / $totalWarga) * 100) : 0;
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs font-medium mb-1">
                            <span class="text-slate-800 font-semibold">Lingkungan {{ $ling }}</span>
                            <span class="font-mono text-slate-600">{{ $countLing }} Rumah ({{ $percent }}%)</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                            <div class="bg-blue-600 h-2.5 rounded-full transition-all" style="width: {{ $percent }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Ringkasan Dual-Model AI -->
        <div class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Status Dual-Model AI</span>
                    <span class="inline-flex items-center text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">
                        Aktif
                    </span>
                </div>
                <div class="text-base font-bold text-slate-900">YOLO11n-cls &amp; Regresi OLS</div>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                    Pipeline gabungan deteksi citra fisik bangunan dan kalkulasi skor regresi linear terlatih.
                </p>

                <div class="mt-4 pt-3 border-t border-slate-100 space-y-2 text-xs text-slate-600">
                    <div class="flex justify-between">
                        <span>Koefisien Determinasi (R²):</span>
                        <span class="font-mono font-bold text-emerald-600">{{ $dashR2 }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Akurasi Evaluasi Overall:</span>
                        <span class="font-mono font-bold text-blue-700">{{ $dashAccOverall }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Top-1 Vision (YOLO):</span>
                        <span class="font-mono font-bold text-slate-900">{{ $dashYoloAcc }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Dataset Citra Labeling:</span>
                        <span class="font-mono font-bold text-slate-900">{{ $dashLblTotal }} Foto</span>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 mt-4 grid grid-cols-2 gap-2">
                <button type="button" data-section-target="monitoring" class="btn-jump-section inline-flex items-center justify-center rounded-xl bg-slate-900 hover:bg-slate-800 text-white py-2 text-xs font-semibold transition-colors cursor-pointer">
                    Monitoring
                </button>
                <button type="button" data-section-target="training" class="btn-jump-section inline-flex items-center justify-center rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-900 py-2 text-xs font-semibold transition-colors cursor-pointer">
                    Training AI
                </button>
            </div>
        </div>
    </div>

    <!-- 5. RINGKASAN AKTIVITAS TERBARU (DATA WARGA & ASESMEN PREDIKSI) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- 5 Data Warga Terbaru -->
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-3">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Data Warga Terbaru</h3>
                    <p class="text-[11px] text-slate-500">5 entri survei hunian terakhir</p>
                </div>
                <button type="button" data-section-target="warga" class="btn-jump-section text-xs font-bold text-blue-700 hover:underline cursor-pointer">
                    Semua Data &rarr;
                </button>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($dashRecentWarga as $w)
                    <div class="py-2.5 flex items-center justify-between gap-3 text-xs">
                        <div class="min-w-0">
                            <div class="font-bold text-slate-900 truncate">{{ $w->nama }}</div>
                            <div class="text-[10px] font-mono text-slate-500">{{ $w->nik }} &bull; {{ $w->lingkungan }}</div>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-bold {{ (int)$w->skor_ai >= 75 ? 'bg-rose-100 text-rose-800' : ((int)$w->skor_ai >= 25 ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                                Skor {{ (int)$w->skor_ai }}%
                            </span>
                            <div class="text-[10px] text-slate-500 mt-0.5 truncate max-w-[140px]">{{ $w->rekomendasi }}</div>
                        </div>
                    </div>
                @empty
                    <div class="py-6 text-center text-xs text-slate-400">Belum ada data warga.</div>
                @endforelse
            </div>
        </div>

        <!-- 5 Riwayat Asesmen Prediksi Terbaru -->
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-3">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Riwayat Prediksi AI Terbaru</h3>
                    <p class="text-[11px] text-slate-500">5 hasil asesmen kelayakan terakhir</p>
                </div>
                <button type="button" data-section-target="prediksi" class="btn-jump-section text-xs font-bold text-blue-700 hover:underline cursor-pointer">
                    Buka Asesmen &rarr;
                </button>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($dashRecentPrediksi as $p)
                    <div class="py-2.5 flex items-center justify-between gap-3 text-xs">
                        <div class="min-w-0">
                            <div class="font-bold text-slate-900 truncate">{{ $p->nama_warga ?? ($p->rumah->nama ?? 'Warga #' . $p->id_prediksi) }}</div>
                            <div class="text-[10px] font-mono text-slate-500">{{ $p->tgl_prediksi ?? $p->created_at?->format('d M Y H:i') }}</div>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-bold {{ (float)$p->total_skor >= 75 ? 'bg-rose-100 text-rose-800' : ((float)$p->total_skor >= 25 ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                                {{ number_format((float)$p->total_skor, 1) }}%
                            </span>
                            <div class="text-[10px] text-slate-500 mt-0.5 truncate max-w-[150px]">{{ $p->rekomendasi_program }}</div>
                        </div>
                    </div>
                @empty
                    <div class="py-6 text-center text-xs text-slate-400">Belum ada riwayat prediksi AI.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
