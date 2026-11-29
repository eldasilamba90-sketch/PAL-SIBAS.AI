<div id="section-dashboard" class="admin-section space-y-6">
        
        <!-- Header Ringkasan Sistem (Clean & Minimalist) -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">
                    Kelurahan Palanro - Pusat Kendali
                </div>
                <h2 class="text-xl font-bold text-slate-900 tracking-tight">
                    Ringkasan Evaluasi Bantuan Sosial
                </h2>
                <p class="text-xs text-slate-500 mt-1 max-w-2xl leading-relaxed">
                    Monitoring data survei fisik rumah warga, hasil asesmen kelayakan bansos RTLH &amp; BPNT/PKH, serta status model penilaian aktif.
                </p>
            </div>
            <div class="flex items-center gap-2.5 shrink-0">
                <button type="button" class="btn-open-modal-tambah inline-flex items-center gap-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 text-xs font-medium shadow-xs transition-colors cursor-pointer">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Input Calon Penerima</span>
                </button>
                <button type="button" data-section-target="warga" class="btn-jump-section inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 px-3.5 py-2 text-xs font-medium transition-colors cursor-pointer">
                    <span>Lihat Database &rarr;</span>
                </button>
            </div>
        </div>

        <!-- 4 Kartu Metrik Utama (Reusable Component) -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <x-kpi-card 
                title="Total Warga Terdata" 
                :value="$totalWarga" 
                subvalue="Kepala Keluarga" 
                variant="slate"
                trend="Survei 4 RW & 14 RT" />

            <x-kpi-card 
                title="Desil 1: Program PKH" 
                :value="$totalRtlh" 
                subvalue="Bansos PKH" 
                variant="danger"
                trend="Skor &ge; 75" />

            <x-kpi-card 
                title="Desil 2-3: Bansos" 
                :value="$totalBpnt" 
                subvalue="BPNT & Beras CPP" 
                variant="warning"
                trend="Skor 25 &ndash; 74" />

            <x-kpi-card 
                title="Desil 4: Mandiri" 
                :value="$totalMandiri" 
                subvalue="Layak Huni" 
                variant="success"
                trend="Skor &lt; 25" />
        </div>

        <!-- Grid 2 Kolom: Sebaran Lingkungan & Status AI Pipeline -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Distribusi 4 Lingkungan Palanro -->
            <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Distribusi Calon Penerima di {{ count($lingkunganList) }} Lingkungan</h3>
                        <p class="text-xs text-slate-500">Sebaran data warga Kelurahan Palanro</p>
                    </div>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded bg-slate-100 text-slate-700">{{ count($lingkunganList) }} Wilayah</span>
                </div>

                <div class="space-y-3.5">
                    @foreach ($lingkunganList as $ling)
                        @php
                            $countLing = $wargaList->where('lingkungan', $ling)->count();
                            $percent = $totalWarga > 0 ? round(($countLing / $totalWarga) * 100) : 0;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs font-medium mb-1">
                                <span class="text-slate-800">Lingkungan {{ $ling }}</span>
                                <span class="font-mono text-slate-500">{{ $countLing }} Rumah ({{ $percent }}%)</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Status Model Machine Learning Terkini -->
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Model Penilaian Terpasang</span>
                        <span class="flex items-center text-[11px] font-semibold text-emerald-600 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">
                            Regresi OLS
                        </span>
                    </div>
                    <div class="text-base font-bold text-slate-900">Ordinary Least Squares (OLS)</div>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Model regresi linear terlatih untuk mengklasifikasikan 4 variabel fisik rumah warga Palanro secara objektif.
                    </p>

                    <div class="mt-4 pt-3 border-t border-slate-100 space-y-2 text-xs text-slate-600">
                        <div class="flex justify-between">
                            <span>Koefisien Determinasi (R²):</span>
                            <span class="font-mono font-bold text-emerald-600">94.8% (0.948)</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Total Sample Latih:</span>
                            <span class="font-mono font-bold text-slate-900">{{ $totalWarga }} Data Survei</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Status Sesi:</span>
                            <span class="font-semibold text-slate-800">Terotentikasi</span>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 mt-4 space-y-2">
                    <button type="button" data-section-target="prediksi" class="btn-jump-section w-full inline-flex items-center justify-center gap-1.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-900 py-2 text-xs font-semibold transition-colors cursor-pointer text-center">
                        <svg class="h-3.5 w-3.5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <span>Uji Penilaian Kelayakan</span>
                    </button>
                </div>
            </div>

        </div>

    </div>

    <!-- ============================================================== -->
    <!-- USE CASE 2: MENGELOLA DATA RUMAH WARGA                         -->
    <!-- Include: Data Identitas & Data Indikator Fisik                 -->
    <!-- ============================================================== -->
