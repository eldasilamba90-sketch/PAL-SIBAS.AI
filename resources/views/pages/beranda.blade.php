@extends('layouts.app')

@section('title', 'PAL-SIBAS.AI - Prediksi Bansos Rumah Warga Palanro')

@section('content')
<!-- Custom Keyframe Animations -->
<style>
    @keyframes scanBeam {
        0% { top: 0%; opacity: 0.8; }
        50% { opacity: 1; }
        100% { top: 96%; opacity: 0.8; }
    }
    .animate-scan-beam {
        animation: scanBeam 3s ease-in-out infinite alternate;
    }

    @keyframes floatSlow {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-8px); }
    }
    .animate-float-slow {
        animation: floatSlow 4s ease-in-out infinite;
    }

    @keyframes floatReverse {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(8px); }
    }
    .animate-float-reverse {
        animation: floatReverse 4.5s ease-in-out infinite;
    }

    @keyframes pulseGlow {
        0%, 100% { opacity: 0.4; transform: scale(1); }
        50% { opacity: 0.7; transform: scale(1.05); }
    }
    .animate-pulse-glow {
        animation: pulseGlow 6s ease-in-out infinite;
    }
</style>

<!-- ========================================== -->
<!-- 1. FULL-WIDTH HERO SECTION                 -->
<!-- ========================================== -->
<section class="relative w-full overflow-hidden border-b border-blue-950/70 bg-[#060e24] py-14 lg:py-20 text-white">
    <!-- Background Image Landscape Kelurahan Palanro with Balanced Dark Tint -->
    <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
        <img src="{{ asset('images/hero-palanro-bg.jpg') }}" alt="Pemandangan Wilayah Kelurahan Palanro, Mallusetasi, Barru" 
             class="h-full w-full object-cover object-center transform scale-105"
             style="filter: brightness(0.42) contrast(1.15) saturate(1.1);">
        
        <!-- Dark gradient overlays: allows landscape to be clearly visible while keeping text crisp and legible -->
        <div class="absolute inset-0" style="background: linear-gradient(90deg, rgba(5, 12, 30, 0.90) 0%, rgba(6, 15, 38, 0.78) 45%, rgba(5, 12, 30, 0.62) 100%);"></div>
        <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(5, 12, 30, 0.88) 0%, rgba(5, 12, 30, 0.20) 45%, rgba(5, 12, 30, 0.94) 100%);"></div>
    </div>

    <!-- Subtle Ambient Glow Highlights -->
    <div class="pointer-events-none absolute inset-0 z-0 overflow-hidden">
        <div class="absolute -top-24 left-1/4 h-[500px] w-[500px] rounded-full bg-blue-600/15 blur-[140px]"></div>
        <div class="absolute top-1/2 -right-20 h-[450px] w-[450px] rounded-full bg-indigo-600/15 blur-[150px]"></div>
    </div>

    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-12">
        <!-- Main Grid Hero: 12 Kolom Responsive -->
        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-10">
            
            <!-- Hero Left Content (7 Kolom) -->
            <div class="space-y-6 text-left lg:col-span-7 min-w-0">
                
                <!-- Pill Badge Solid Navy -->
                <div class="inline-flex flex-wrap items-center gap-2 rounded-2xl sm:rounded-full border border-blue-400/40 bg-[#09153a]/90 px-3 py-1.5 sm:px-4 text-[11px] sm:text-xs font-bold text-white shadow-lg backdrop-blur-md max-w-full">
                    <span class="flex h-4 w-4 sm:h-5 sm:w-5 items-center justify-center rounded-full bg-white p-0.5 shrink-0">
                        <img src="{{ asset('images/logo-palanro-symbol.png') }}" alt="Logo PAL-SIBAS.AI Palanro" class="h-full w-auto object-contain">
                    </span>
                    <span class="font-black text-white shrink-0">PAL-SIBAS</span>
                    <span class="hidden sm:inline-block h-3 w-px bg-blue-400/50"></span>
                    <span class="hidden sm:inline-block font-medium text-slate-200">Kel. Palanro, Kec. Mallusetasi</span>
                    <span class="h-3 w-px bg-blue-400/50"></span>
                    <span class="font-bold text-cyan-300">PKH, BPNT &amp; Beras CPP</span>
                </div>

                <!-- Headline Utama (Super Tajam & Jelas) -->
                <h1 class="text-2xl sm:text-5xl lg:text-6xl font-black tracking-tight text-white leading-[1.15] break-words"
                    style="text-shadow: 0 3px 14px rgba(0, 0, 0, 0.85);">
                    Prediksi Kelayakan <span class="text-rose-400 font-black">Bantuan Sosial</span> Rumah Warga Palanro
                </h1>

                <!-- Deskripsi Lead (Kontras Tinggi) -->
                <p class="max-w-2xl text-sm sm:text-lg leading-relaxed text-slate-100 font-medium"
                   style="text-shadow: 0 1px 6px rgba(0, 0, 0, 0.9);">
                    Platform evaluasi cerdas resmi Pemerintah Kelurahan Palanro yang menganalisis kelayakan calon penerima bansos (Program Keluarga Harapan / PKH, BPNT Sembako Kemensos, dan Bantuan Beras CPP) secara terukur, adil, dan transparan berdasarkan parameter fisik hunian di Kel. Palanro, Kec. Mallusetasi, Kab. Barru.
                </p>

                <!-- Tombol CTA -->
                <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4 pt-1 w-full sm:w-auto">
                    <a href="{{ route('prediksi') }}" 
                       class="inline-flex items-center justify-center gap-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white border border-blue-400/50 px-6 py-3.5 text-sm font-extrabold shadow-xl shadow-blue-900/50 transition-all duration-200 hover:scale-[1.03] hover:shadow-cyan-500/25 cursor-pointer w-full sm:w-auto">
                        <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <span>Mulai Prediksi Kelayakan</span>
                    </a>

                    <a href="#section-data-rumah" 
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/25 bg-[#09153a]/90 hover:bg-[#0e2055] px-5 py-3.5 text-sm font-bold text-white shadow-md backdrop-blur-md transition-all hover:border-white/40 cursor-pointer w-full sm:w-auto">
                        <svg class="h-5 w-5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                        </svg>
                        <span>Data Rumah Warga</span>
                    </a>
                </div>

                <!-- Subgrid Statistik Kunci (Solid Dark Navy Cards) -->
                <div class="grid grid-cols-3 gap-2 sm:gap-4 pt-5 border-t border-white/20">
                    <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-4 shadow-xl"
                         style="background: rgba(8, 18, 48, 0.90); backdrop-filter: blur(14px); border: 1px solid rgba(255, 255, 255, 0.18); box-shadow: 0 12px 28px -5px rgba(0, 0, 0, 0.65);">
                        <div class="font-mono text-xl sm:text-3xl font-black text-white" style="text-shadow: 0 2px 6px rgba(0,0,0,0.5);">{{ $totalRumah ?? 428 }}</div>
                        <div class="text-[11px] sm:text-xs font-semibold text-slate-200 mt-1 truncate">Rumah Disurvei</div>
                        <div class="text-[9px] sm:text-[10px] text-cyan-300 font-medium mt-0.5 truncate">5 Lingkungan</div>
                    </div>
                    <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-4 shadow-xl"
                         style="background: rgba(8, 18, 48, 0.90); backdrop-filter: blur(14px); border: 1px solid rgba(255, 255, 255, 0.18); box-shadow: 0 12px 28px -5px rgba(0, 0, 0, 0.65);">
                        <div class="font-mono text-xl sm:text-3xl font-black text-rose-400" style="text-shadow: 0 2px 6px rgba(0,0,0,0.5);">{{ $totalRtlh ?? 89 }}</div>
                        <div class="text-[11px] sm:text-xs font-semibold text-slate-200 mt-1 truncate">Desil 1: PKH</div>
                        <div class="text-[9px] sm:text-[10px] text-rose-300 font-medium mt-0.5 truncate">Prioritas Utama</div>
                    </div>
                    <div class="rounded-xl sm:rounded-2xl p-2.5 sm:p-4 shadow-xl"
                         style="background: rgba(8, 18, 48, 0.90); backdrop-filter: blur(14px); border: 1px solid rgba(255, 255, 255, 0.18); box-shadow: 0 12px 28px -5px rgba(0, 0, 0, 0.65);">
                        <div class="font-mono text-xl sm:text-3xl font-black text-emerald-400" style="text-shadow: 0 2px 6px rgba(0,0,0,0.5);">{{ $akurasiPersen ?? '98.4' }}%</div>
                        <div class="text-[11px] sm:text-xs font-semibold text-slate-200 mt-1 truncate">Akurasi AI</div>
                        <div class="text-[9px] sm:text-[10px] text-emerald-300 font-medium mt-0.5 truncate">Validasi Empiris</div>
                    </div>
                </div>

            </div>

            <!-- Hero Right: Interactive Visual Assessment Card (5 Kolom, Bebas Tumpang Tindih!) -->
            <div class="lg:col-span-5 min-w-0">
                
                <!-- Single Cohesive Card Container (Tidak Tumpang Tindih) -->
                <div class="overflow-hidden rounded-3xl border border-slate-200/90 bg-white p-5 sm:p-6 shadow-2xl shadow-black/50 text-slate-900 transition-all duration-300">
                    
                    <!-- Card Header Bersih: Judul & Standar Resmi -->
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-blue-900 text-white shadow-xs">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                            <div>
                                <div class="text-xs font-black uppercase tracking-wider text-slate-900 leading-tight">Penilaian Kelayakan Hunian</div>
                                <div class="text-[10px] text-slate-500 font-medium">Standar Kemensos &amp; PUPR - Kel. Palanro</div>
                            </div>
                        </div>
                        <span class="rounded-full bg-blue-900 px-2.5 py-1 text-[10px] font-bold font-mono text-white shadow-xs">
                            Resmi
                        </span>
                    </div>

                    <!-- Simulated House Scan Preview Frame with Viewfinder (Gambar Lokal Terjamin) -->
                    <div class="relative mt-3.5 h-44 sm:h-48 w-full overflow-hidden rounded-2xl border border-slate-200 bg-slate-950 shadow-inner">
                        <!-- Background Image Sample Rumah Warga Palanro (Lokal) -->
                        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/sample-rumah-palanro.jpg') }}'); filter: brightness(0.75) contrast(1.08);"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/30 to-slate-950/60"></div>

                        <!-- Scanner Laser Animation Bar -->
                        <div class="animate-scan-beam pointer-events-none absolute left-0 right-0 h-1 bg-cyan-400 shadow-[0_0_18px_#22d3ee]"></div>

                        <!-- Scan Crosshair Markers & Viewfinder UI -->
                        <div class="pointer-events-none absolute inset-2.5 border border-dashed border-cyan-400/50 rounded-xl"></div>
                        
                        <!-- Viewfinder Corners -->
                        <div class="absolute top-2 left-2 w-3 h-3 border-t-2 border-l-2 border-cyan-400"></div>
                        <div class="absolute top-2 right-2 w-3 h-3 border-t-2 border-r-2 border-cyan-400"></div>
                        <div class="absolute bottom-2 left-2 w-3 h-3 border-b-2 border-l-2 border-cyan-400"></div>
                        <div class="absolute bottom-2 right-2 w-3 h-3 border-b-2 border-r-2 border-cyan-400"></div>

                        <!-- Overlay Details Sample -->
                        <div class="absolute top-2.5 left-2.5 rounded-lg bg-slate-950/85 px-2 py-0.5 text-[9px] font-mono font-bold text-white backdrop-blur-md border border-white/10">
                            SAMPLE: #PLR-089 - Dg. Ruslan
                        </div>
                        <div class="absolute top-2.5 right-2.5 rounded-lg bg-blue-900/90 px-2 py-0.5 text-[9px] font-mono font-bold text-cyan-200 backdrop-blur-md border border-cyan-500/30">
                            LINGK. BOTTO-BOTTO
                        </div>

                        <!-- Detected Parameters Tags (4 Indikator Faktual) -->
                        <div class="absolute bottom-2 left-2 right-2 grid grid-cols-2 gap-1 sm:flex sm:flex-wrap sm:items-center sm:justify-center">
                            <span class="rounded bg-rose-950/90 border border-rose-400/50 px-1.5 py-0.5 text-[9px] font-bold text-rose-200 backdrop-blur-md text-center">Depan: Rusak Berat</span>
                            <span class="rounded bg-rose-950/90 border border-rose-400/50 px-1.5 py-0.5 text-[9px] font-bold text-rose-200 backdrop-blur-md text-center">S. Kiri: Rusak Berat</span>
                            <span class="rounded bg-rose-950/90 border border-rose-400/50 px-1.5 py-0.5 text-[9px] font-bold text-rose-200 backdrop-blur-md text-center">S. Kanan: Rusak Sedang</span>
                            <span class="rounded bg-rose-950/90 border border-rose-400/50 px-1.5 py-0.5 text-[9px] font-bold text-rose-200 backdrop-blur-md text-center">Belakang: Rusak Sedang</span>
                        </div>
                    </div>

                    <!-- Prediction Result Breakdown -->
                    <div class="mt-3.5 space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-700">Indeks Kerentanan Struktural:</span>
                            <span class="font-mono text-sm font-black text-rose-600">85% (Sangat Rentan)</span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100 border border-slate-200/60">
                            <div class="h-full bg-gradient-to-r from-amber-500 to-rose-600 rounded-full" style="width: 85%;"></div>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-rose-50 border border-rose-200 p-2.5 text-xs">
                            <div class="flex items-center gap-1.5">
                                
                                <span class="font-bold text-rose-900">Klasifikasi Penetapan:</span>
                            </div>
                            <span class="rounded-lg bg-rose-600 px-2.5 py-1 font-extrabold text-white text-[10px] shadow-xs">
                                DESIL 1: PKH (BANSOS)
                            </span>
                        </div>
                    </div>

                    <!-- Terintegrasi Rapi: Alokasi Paket Bantuan (Bebas Tumpang Tindih) -->
                    <div class="mt-4 pt-3.5 border-t border-slate-100 space-y-2">
                        <div class="flex items-center justify-between text-[11px] font-bold text-slate-800">
                            <span class="flex items-center gap-1.5">
                                <svg class="h-3.5 w-3.5 text-blue-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                                <span>Paket Bantuan Sosial Terkait</span>
                            </span>
                            <span class="text-[9px] font-mono text-emerald-700 font-bold bg-emerald-50 border border-emerald-200 px-1.5 py-0.5 rounded">TERSEDIA</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-1.5 text-[10px]">
                            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-2 text-center">
                                <div class="text-slate-500 font-medium truncate">Harapan (PKH)</div>
                                <div class="font-mono font-bold text-rose-600 mt-0.5">Bansos Bersyarat</div>
                            </div>
                            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-2 text-center">
                                <div class="text-slate-500 font-medium truncate">Sembako BPNT</div>
                                <div class="font-mono font-bold text-amber-700 mt-0.5">Rp 200rb/Bln</div>
                            </div>
                            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-2 text-center">
                                <div class="text-slate-500 font-medium truncate">Beras CPP</div>
                                <div class="font-mono font-bold text-blue-700 mt-0.5">10 Kg / Bln</div>
                            </div>
                        </div>
                        <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[9px] text-slate-400">
                            <span>Kec. Mallusetasi, Kab. Barru</span>
                            <span class="text-blue-700 font-semibold font-mono">100% Terukur &amp; Faktual</span>
                        </div>
                    </div>

                </div>

            </div>

        </div>

        <!-- Layout Grid Baris Kedua: 5 Wilayah Lingkungan Kelurahan Palanro -->
        <div class="pt-8 border-t border-white/15">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <div class="flex items-center gap-2">
                    <svg class="h-4 w-4 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-200">Cakupan Wilayah 5 Lingkungan Kelurahan Palanro</span>
                </div>
                <span class="text-[11px] text-slate-300 font-mono">Kec. Mallusetasi, Kab. Barru</span>
            </div>

            <!-- Grid 4 Kolom Sesuai 4 RW & 14 RT Resmi Kelurahan Palanro -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <!-- 1. RW 01 -->
                <div class="rounded-xl p-3 shadow-md transition-all hover:border-blue-400/50"
                     style="background: rgba(8, 18, 48, 0.85); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.15);">
                    <div class="flex items-center justify-between text-xs font-bold text-white mb-1">
                        <span>RW 01</span>
                        <span class="text-[10px] font-mono text-cyan-300">4 RT</span>
                    </div>
                    <p class="text-[10px] text-slate-300 leading-tight">Cakupan wilayah RT 01, RT 02, RT 03, RT 04.</p>
                </div>

                <!-- 2. RW 02 -->
                <div class="rounded-xl p-3 shadow-md transition-all hover:border-blue-400/50"
                     style="background: rgba(8, 18, 48, 0.85); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.15);">
                    <div class="flex items-center justify-between text-xs font-bold text-white mb-1">
                        <span>RW 02</span>
                        <span class="text-[10px] font-mono text-cyan-300">4 RT</span>
                    </div>
                    <p class="text-[10px] text-slate-300 leading-tight">Cakupan wilayah RT 01, RT 02, RT 03, RT 04.</p>
                </div>

                <!-- 3. RW 03 -->
                <div class="rounded-xl p-3 shadow-md transition-all hover:border-blue-400/50"
                     style="background: rgba(8, 18, 48, 0.85); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.15);">
                    <div class="flex items-center justify-between text-xs font-bold text-white mb-1">
                        <span>RW 03</span>
                        <span class="text-[10px] font-mono text-cyan-300">3 RT</span>
                    </div>
                    <p class="text-[10px] text-slate-300 leading-tight">Cakupan wilayah RT 01, RT 02, RT 03.</p>
                </div>

                <!-- 4. RW 04 -->
                <div class="rounded-xl p-3 shadow-md transition-all hover:border-blue-400/50"
                     style="background: rgba(8, 18, 48, 0.85); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.15);">
                    <div class="flex items-center justify-between text-xs font-bold text-white mb-1">
                        <span>RW 04</span>
                        <span class="text-[10px] font-mono text-cyan-300">3 RT</span>
                    </div>
                    <p class="text-[10px] text-slate-300 leading-tight">Cakupan wilayah RT 01, RT 02, RT 03.</p>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ========================================== -->
<!-- 2. SECTION DATA RUMAH WARGA                -->
<!-- ========================================== -->
<section id="section-data-rumah" class="relative w-full overflow-hidden border-t border-slate-200/90 bg-slate-50 py-16 lg:py-24">
    <!-- Ambient Background Accents -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute top-1/3 -right-24 h-[500px] w-[500px] rounded-full bg-blue-900/60/20 blur-[140px]"></div>
        <div class="absolute bottom-10 left-10 h-[450px] w-[450px] rounded-full bg-indigo-600/15 blur-[140px]"></div>
        <div class="absolute inset-0 hidden"></div>
    </div>

    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="flex flex-col items-center text-center max-w-3xl mx-auto mb-12">
            <div class="inline-flex items-center rounded-full bg-blue-900 border border-blue-700/80 px-4 py-1.5 text-xs font-bold text-white shadow-sm">
                <span>DATABASE SURVEI LAPANGAN KEL. PALANRO, KEC. MALLUSETASI</span>
            </div>

            <h2 class="mt-4 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl lg:text-5xl">
                Data Rumah Warga &amp; <span class="text-blue-900 font-black">Hasil Penilaian Kelayakan</span>
            </h2>

            <p class="mt-3 text-sm sm:text-base text-slate-600 font-medium leading-relaxed">
                Transparansi arsip evaluasi kondisi fisik hunian warga di 5 lingkungan Kel. Palanro, Kec. Mallusetasi berdasarkan penilaian indikator pembobotan fisik hunian Kelurahan Palanro.
            </p>
        </div>

        <!-- 4 Overview Counter Cards -->
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4 mb-8">
            <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-xs transition-transform hover:-translate-y-0.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Disurvei</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-slate-100 text-slate-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </span>
                </div>
                <div class="mt-3 font-mono text-3xl font-black text-slate-950">{{ $totalRumah ?? 428 }}</div>
                <div class="mt-1 text-[11px] font-semibold text-slate-500">Kel. Palanro, Kec. Mallusetasi</div>
            </div>

            <div class="rounded-2xl border border-rose-200/90 bg-rose-50/50 p-5 shadow-xs transition-transform hover:-translate-y-0.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-rose-800">Desil 1: Program PKH</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-rose-100 text-rose-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </span>
                </div>
                <div class="mt-3 font-mono text-3xl font-black text-rose-600">{{ $totalRtlh ?? 89 }}</div>
                <div class="mt-1 text-[11px] font-semibold text-rose-700">Prioritas Program Keluarga Harapan (PKH)</div>
            </div>

            <div class="rounded-2xl border border-amber-200/90 bg-amber-50/50 p-5 shadow-xs transition-transform hover:-translate-y-0.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-800">Desil 2 - 3 (Bansos)</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </span>
                </div>
                <div class="mt-3 font-mono text-3xl font-black text-amber-600">{{ $totalBansos ?? 164 }}</div>
                <div class="mt-1 text-[11px] font-semibold text-amber-700">Penerima BPNT &amp; Beras CPP</div>
            </div>

            <div class="rounded-2xl border border-blue-900/50 bg-blue-950/40/50 p-5 shadow-xs transition-transform hover:-translate-y-0.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-900">Desil 4+ (Mandiri)</span>
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-blue-900/40 text-blue-900">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                </div>
                <div class="mt-3 font-mono text-3xl font-black text-blue-900">{{ $totalLayak ?? 175 }}</div>
                <div class="mt-1 text-[11px] font-semibold text-blue-900">Mandiri / Layak Huni</div>
            </div>
        </div>

        <!-- Filter & Search Toolbar Card -->
        <div class="rounded-3xl border border-slate-200/90 bg-white p-5 shadow-sm mb-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                
                <!-- Search Box -->
                <div class="relative flex-1">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                        <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" id="search-rumah-input" placeholder="Cari nama kepala keluarga atau 16 digit NIK..."
                           class="w-full rounded-xl border border-slate-300 bg-slate-50/70 py-2.5 pl-10 pr-4 text-xs font-medium text-slate-900 placeholder-slate-400 focus:border-cyan-400 focus:bg-white focus:outline-none transition-all">
                </div>

                <!-- Dropdown Filters & Actions -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <!-- Filter Lingkungan -->
                    <select id="filter-rumah-lingkungan" 
                            class="w-full sm:w-auto max-w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-xs font-semibold text-slate-700 focus:border-blue-900 focus:bg-white focus:outline-none transition-all">
                        <option value="Semua">Semua Lingkungan (Kec. Mallusetasi)</option>
                        @foreach($lingkunganList as $lingk)
                            <option value="{{ $lingk }}">Lingkungan {{ $lingk }}</option>
                        @endforeach
                    </select>

                    <!-- Filter Status Desil -->
                    <select id="filter-rumah-status" 
                            class="w-full sm:w-auto max-w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-xs font-semibold text-slate-700 focus:border-cyan-400 focus:bg-white focus:outline-none transition-all">
                        <option value="Semua">Semua Status Desil</option>
                        <option value="Desil 1 (RTLH)">Desil 1: Program PKH</option>
                        <option value="Desil 2 - 3 (Bansos)">Desil 2 - 3: BPNT / Beras CPP</option>
                        <option value="Desil 4+ (Mandiri)">Desil 4+: Mandiri (Layak)</option>
                    </select>

                    <!-- Export CSV Button -->
                    <button type="button" id="btn-export-csv" 
                            class="w-full sm:w-auto justify-center inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-xs font-bold text-slate-700 shadow-xs hover:bg-slate-50 transition-all">
                        <svg class="h-3.5 w-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Unduh CSV</span>
                    </button>
                </div>

            </div>
        </div>

        <!-- Data Table Container -->
        <div class="overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1020px] text-left text-xs text-slate-700">
                    <thead class="border-b border-slate-800 bg-slate-900 uppercase tracking-wider text-white text-[11px] font-bold">
                        <tr>
                            <th class="w-[280px] min-w-[260px] px-6 py-4 whitespace-nowrap">Calon Penerima (KK &amp; NIK)</th>
                            <th class="w-[180px] min-w-[170px] px-6 py-4 whitespace-nowrap">Wilayah Lingkungan</th>
                            <th class="min-w-[280px] px-6 py-4 whitespace-nowrap">Kondisi 4 Indikator Fisik</th>
                            <th class="w-[170px] min-w-[160px] px-6 py-4 whitespace-nowrap">Tingkat Kerentanan</th>
                            <th class="w-[190px] min-w-[180px] px-6 py-4 whitespace-nowrap">Rekomendasi Bantuan</th>
                            <th class="w-[100px] min-w-[100px] px-6 py-4 text-center whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100" id="data-rumah-table-body">
                    @php
                        $maskName = function($name) {
                            $parts = explode(' ', trim($name ?? 'Warga'));
                            $masked = [];
                            foreach ($parts as $p) {
                                $len = mb_strlen($p);
                                if ($len <= 2) {
                                    $masked[] = mb_substr($p, 0, 1) . '*';
                                } elseif ($len <= 4) {
                                    $masked[] = mb_substr($p, 0, 2) . str_repeat('*', $len - 2);
                                } else {
                                    $masked[] = mb_substr($p, 0, 2) . str_repeat('*', min(4, $len - 2));
                                }
                            }
                            return implode(' ', $masked);
                        };

                        $maskNik = function($nik) {
                            $nik = (string)($nik ?? '');
                            $len = strlen($nik);
                            if ($len >= 12) {
                                return substr($nik, 0, 6) . '******' . substr($nik, -4);
                            } elseif ($len >= 6) {
                                return substr($nik, 0, 2) . '****' . substr($nik, -2);
                            }
                            return '****************';
                        };
                    @endphp
                    @forelse($sampleWarga as $rumah)
                        @php
                            $maskedNama = $maskName($rumah->nama);
                            $maskedNik = $maskNik($rumah->nik);
                            $skor = (float)($rumah->skor_ai ?? 0);
                            if ($skor >= 75 || str_contains($rumah->rekomendasi ?? '', 'Desil 1') || str_contains($rumah->rekomendasi ?? '', 'RTLH') || str_contains($rumah->rekomendasi ?? '', 'BSPS')) {
                                $statusBadge = 'Desil 1 (RTLH)';
                                $badgeClass = 'bg-rose-100 border-rose-200 text-rose-800';
                                $barClass = 'bg-rose-600';
                                $textColor = 'text-rose-600';
                            } elseif ($skor >= 25 || str_contains($rumah->rekomendasi ?? '', 'Desil 2') || str_contains($rumah->rekomendasi ?? '', 'Desil 3') || str_contains($rumah->rekomendasi ?? '', 'BPNT') || str_contains($rumah->rekomendasi ?? '', 'PKH')) {
                                $statusBadge = 'Desil 2 - 3 (Bansos)';
                                $badgeClass = 'bg-amber-100 border-amber-200 text-amber-800';
                                $barClass = 'bg-amber-500';
                                $textColor = 'text-amber-600';
                            } else {
                                $statusBadge = 'Desil 4+ (Mandiri)';
                                $badgeClass = 'bg-emerald-100 border-emerald-200 text-emerald-800';
                                $barClass = 'bg-emerald-600';
                                $textColor = 'text-emerald-600';
                            }
                        @endphp
                        <tr class="data-rumah-row hover:bg-slate-50/80 transition-colors"
                            data-id="{{ $rumah->id }}"
                            data-name="{{ strtolower($rumah->nama) }}" 
                            data-masked-name="{{ $maskedNama }}"
                            data-nik="{{ $rumah->nik }}" 
                            data-masked-nik="{{ $maskedNik }}"
                            data-lingkungan="{{ $rumah->lingkungan }}" 
                            data-rt="{{ $rumah->rt ?? '01' }}"
                            data-rw="{{ $rumah->rw ?? '01' }}"
                            data-rt-rw="RT {{ $rumah->rt ?? '01' }} / RW {{ $rumah->rw ?? '01' }}"
                            data-status="{{ $statusBadge }}"
                            data-dinding="{{ $rumah->dinding ?? ('Bobot: +' . ($rumah->dinding_bobot ?? 0)) }}" 
                            data-lantai="{{ $rumah->lantai ?? ('Bobot: +' . ($rumah->lantai_bobot ?? 0)) }}" 
                            data-ruang="{{ $rumah->ruang_tamu ?? ('Bobot: +' . ($rumah->ruang_tamu_bobot ?? 0)) }}" 
                            data-listrik="{{ $rumah->listrik ?? ('Bobot: +' . ($rumah->listrik_bobot ?? 0)) }}"
                            data-score="{{ round($skor) }}" 
                            data-jiwa="{{ $rumah->jumlah_jiwa ?? 4 }}" 
                            data-rekomendasi="{{ $rumah->rekomendasi ?? 'Dalam Verifikasi Lapangan' }}">
                            <td class="px-6 py-4 align-middle">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="font-extrabold text-slate-900 text-sm tracking-tight data-masked-nama">{{ $maskedNama }}</span>
                                    <span class="inline-flex items-center rounded-md bg-emerald-50 border border-emerald-200/80 px-1.5 py-0.5 text-[10px] font-bold text-emerald-700">
                                        * (Privasi)
                                    </span>
                                </div>
                                <div class="font-mono text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 flex-wrap">
                                    <span>NIK: <span class="font-semibold text-slate-700">{{ $maskedNik }}</span></span>
                                    <span class="inline-flex items-center rounded-md bg-emerald-50 border border-emerald-200/80 px-1.5 py-0.5 text-[9px] font-bold text-emerald-700">
                                        * (Privasi)
                                    </span>
                                    <span class="text-slate-300">/</span>
                                    <span>{{ $rumah->jumlah_jiwa ?? 4 }} Jiwa</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 align-middle whitespace-nowrap">
                                <div class="space-y-1">
                                    <div class="inline-flex items-center gap-2 font-bold text-slate-800">
                                        <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-blue-50 border border-blue-200/70 text-blue-900">
                                            <svg class="h-3.5 w-3.5 text-blue-900" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            </svg>
                                        </span>
                                        <span class="font-extrabold text-blue-950">RW {{ str_pad($rumah->rw ?? '01', 2, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                    <div class="text-[11px] font-mono font-bold text-blue-700 pl-8">
                                        RT {{ str_pad($rumah->rt ?? '01', 2, '0', STR_PAD_LEFT) }}
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 align-middle">
                                <div class="font-medium text-slate-800 text-xs leading-snug">
                                    <span class="text-slate-900 font-semibold">{{ $rumah->dinding ? \Illuminate\Support\Str::limit($rumah->dinding, 28) : 'Dinding: +' . ($rumah->dinding_bobot ?? 0) }}</span>,
                                    <span class="text-slate-700">{{ $rumah->lantai ? \Illuminate\Support\Str::limit($rumah->lantai, 24) : 'Lantai: +' . ($rumah->lantai_bobot ?? 0) }}</span>
                                </div>
                                <div class="text-[11px] text-slate-500 mt-1 leading-snug">
                                    <span>{{ $rumah->ruang_tamu ? \Illuminate\Support\Str::limit($rumah->ruang_tamu, 28) : 'Ruang: +' . ($rumah->ruang_tamu_bobot ?? 0) }}</span>,
                                    <span>{{ $rumah->listrik ? \Illuminate\Support\Str::limit($rumah->listrik, 24) : 'Listrik: +' . ($rumah->listrik_bobot ?? 0) }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 align-middle whitespace-nowrap">
                                <div class="flex items-baseline gap-1 font-mono">
                                    <span class="text-sm font-black {{ $textColor }}">{{ round($skor) }}</span>
                                    <span class="text-[11px] font-bold text-slate-400">/ 100</span>
                                </div>
                                <div class="h-1.5 w-24 overflow-hidden rounded-full bg-slate-200 mt-1.5">
                                    <div class="h-full {{ $barClass }} rounded-full" style="width: {{ min(100, max(5, round($skor))) }}%;"></div>
                                </div>
                            </td>
                            <td class="px-6 py-4 align-middle whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 rounded-full {{ $badgeClass }} border px-3 py-1 text-[11px] font-black">
                                    {{ $statusBadge }}
                                </span>
                            </td>
                            <td class="px-6 py-4 align-middle text-center whitespace-nowrap">
                                <button type="button" class="btn-detail-rumah inline-flex items-center gap-1 rounded-xl border border-slate-300 bg-white px-3.5 py-1.5 text-xs font-bold text-slate-700 shadow-xs hover:bg-blue-50 hover:border-blue-300 hover:text-blue-900 transition-all"
                                        data-id="{{ $rumah->id }}">
                                    <span>Detail</span>
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-500 text-xs">
                                Belum ada data survei fisik rumah warga di database Kelurahan Palanro.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                </table>
            </div>

            <!-- No Results Placeholder (Hidden by default) -->
            <div id="no-results-rumah" class="hidden flex flex-col items-center justify-center p-12 text-center">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 mb-3">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h4 class="text-sm font-black text-slate-800">Tidak ada data yang cocok</h4>
                <p class="text-xs text-slate-500 mt-1">Silakan sesuaikan kata kunci pencarian atau filter lingkungan.</p>
            </div>

            <!-- Table Footer -->
            <div class="flex flex-col sm:flex-row items-center justify-between border-t border-slate-100 bg-slate-50/50 px-5 py-4 gap-3 text-xs">
                <div class="text-slate-600 font-medium">
                    Menampilkan <span id="count-visible-rumah" class="font-bold text-slate-900">{{ count($sampleWarga) }}</span> dari <span class="font-bold text-slate-900">{{ $totalRumah }}</span> rumah terdata di Kelurahan Palanro
                </div>
                <div>
                    <a href="{{ route('data-rumah') }}" 
                       class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-4 py-2 font-bold text-slate-800 shadow-xs hover:bg-slate-50 hover:border-slate-400 transition-all">
                        <span>Buka Halaman Lengkap Database Survei</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Detail Evaluation Modal -->

<!-- ========================================== -->
<!-- 3. SECTION KRITERIA & REGULASI BANSOS      -->
<!-- ========================================== -->
<section id="section-kriteria-regulasi" class="relative w-full overflow-hidden border-t border-slate-200/90 bg-white py-16 lg:py-24">
    <!-- Ambient Glow Effects -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute -top-24 left-1/4 h-[500px] w-[500px] rounded-full bg-blue-900/60/20 blur-[130px]"></div>
        <div class="absolute bottom-10 right-10 h-[450px] w-[450px] rounded-full bg-teal-200/20 blur-[140px]"></div>
        <div class="absolute inset-0 hidden"></div>
    </div>

    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="flex flex-col items-center text-center max-w-3xl mx-auto mb-14">
            <!-- Badge Solid Navy (Sama seperti SIBAS.AI Kelurahan Palanro) -->
            <div class="inline-flex items-center rounded-full bg-blue-900 border border-blue-700/80 px-4 py-1.5 text-xs font-bold text-white shadow-sm">
                <span>STANDAR BAKU KEMENSOS &amp; KEMENTERIAN PUPR</span>
            </div>

            <h2 class="mt-4 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl lg:text-5xl">
                Kriteria &amp; Regulasi <span class="text-blue-900 font-black">Bantuan Sosial Rumah</span>
            </h2>

            <p class="mt-3 text-sm sm:text-base text-slate-600 font-medium leading-relaxed">
                Dasar hukum dan indikator pembobotan standar nasional yang diterapkan secara terpadu guna menjamin transparansi, keadilan, dan objektivitas penetapan penerima bantuan sosial di Kelurahan Palanro.
            </p>
        </div>

        <!-- 4 Indikator Fisik Hunian (Cards Grid) -->
        <div class="mb-14">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-black text-slate-900">4 Indikator Pembobotan Fisik Hunian</h3>
                    <p class="text-xs text-slate-500 font-medium">Metrik penilaian kerusakan fisik rumah warga standar Ditjen Perumahan &amp; Kemensos</p>
                </div>
                <span class="rounded-full bg-slate-100 border border-slate-200 px-3.5 py-1 text-xs font-bold text-slate-700">
                    4 Parameter Faktual
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $metaIcons = [
                        'Kondisi Depan Rumah' => [
                            'color' => 'rose',
                            'desc' => 'Ketahanan tampak depan rumah, pintu utama, dan dinding fasad terhadap cuaca pesisir Barru.',
                            'regulasi' => 'Permen PUPR 07/2018',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />'
                        ],
                        'Kondisi Samping Kiri' => [
                            'color' => 'amber',
                            'desc' => 'Kekuatan dan penutupan sisi samping kiri rumah dari kerapuhan struktur dan celah angin liar.',
                            'regulasi' => 'Standar Rumah Sehat Kemensos',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />'
                        ],
                        'Kondisi Samping Kanan' => [
                            'color' => 'blue',
                            'desc' => 'Integritas dinding samping kanan terhadap pergeseran tanah, kemiringan, dan retakan bangunan.',
                            'regulasi' => 'Permensos No. 20/2019',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />'
                        ],
                        'Kondisi Belakang Rumah' => [
                            'color' => 'teal',
                            'desc' => 'Penutupan dinding belakang rumah, proteksi area dapur/sanitasi, dan ketahanan pelapukan.',
                            'regulasi' => 'DTKS Terpadu Kemensos',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />'
                        ],
                    ];
                    $colorCycle = ['rose', 'amber', 'blue', 'teal', 'indigo', 'emerald'];
                @endphp

                @foreach($kriteriaGrouped as $indikatorName => $items)
                    @php
                        $loopIndex = $loop->iteration;
                        $meta = $metaIcons[$indikatorName] ?? [
                            'color' => $colorCycle[($loopIndex - 1) % count($colorCycle)],
                            'desc' => 'Evaluasi kelayakan kondisi fisik ' . strtolower($indikatorName) . ' pada hunian calon penerima bantuan.',
                            'regulasi' => 'Standar Evaluasi Kelurahan Palanro',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />'
                        ];
                        $maxPoin = (int)$items->max('bobot_poin');
                    @endphp
                    <div class="rounded-3xl border border-slate-200/90 bg-white p-6 shadow-xs hover:border-blue-700/80 transition-all hover:shadow-md flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-{{ $meta['color'] }}-100 text-{{ $meta['color'] }}-700">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        {!! $meta['icon'] !!}
                                    </svg>
                                </span>
                                <span class="rounded-lg bg-{{ $meta['color'] }}-50 border border-{{ $meta['color'] }}-200 px-2 py-0.5 text-[10px] font-bold text-{{ $meta['color'] }}-700">
                                    Acuan Resmi
                                </span>
                            </div>
                            <h4 class="text-sm font-black text-slate-900">{{ $loopIndex }}. {{ $indikatorName }}</h4>
                            <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                                {{ $meta['desc'] }}
                            </p>
                            
                            <div class="mt-4 space-y-1.5 text-[11px] border-t border-slate-100 pt-3">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">
                                    Kategori Parameter Terdata:
                                </span>
                                @foreach($items as $item)
                                    <div class="rounded-lg bg-slate-50 px-2.5 py-1.5 text-slate-700 border border-slate-100/90 font-medium truncate">
                                        {{ $item->sub_kondisi }}
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 text-[10px] font-bold text-slate-400 uppercase">
                            {{ $meta['regulasi'] }}
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- CARD PENYESUAIAN: RANGKUMAN BOBOT 4 INDIKATOR & AMBANG BSPS -->
            <div class="mt-8 rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm hover:shadow-md transition-all">
                <div class="space-y-6">
                    <!-- Top Row: Icon + Title & Total Badge -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-5">
                        <div class="flex items-center gap-3.5">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-blue-900 text-white shadow-sm ring-4 ring-blue-50">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                            </div>
                            <div>
                                <div class="flex items-center gap-2.5 flex-wrap">
                                    <h4 class="text-base sm:text-lg font-black text-slate-900 tracking-tight">Total Akumulasi Pembobotan 4 Sisi Fisik Rumah</h4>
                                    <span class="inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-[10px] font-bold text-emerald-800">
                                        Standar Baku Terverifikasi
                                    </span>
                                </div>
                                <p class="text-xs text-slate-500 font-medium mt-1 leading-relaxed">
                                    Skala kumulatif 0 hingga 100% sebagai tolok ukur penentuan kuota bansos Kelurahan Palanro
                                </p>
                            </div>
                        </div>

                        <!-- Total Pill Badge -->
                        <div class="flex items-center gap-3 self-start sm:self-auto rounded-2xl border border-blue-900/10 bg-slate-50 px-4 py-2.5 shrink-0">
                            <div class="text-left sm:text-right">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Total Bobot</span>
                                <span class="font-mono text-2xl font-black text-blue-900 leading-none">100<span class="text-sm font-bold text-blue-700">%</span></span>
                            </div>
                        </div>
                    </div>

                    <!-- Visual Segmented Multi-Color Progress Bar (Representing the 4 Sides) -->
                    <div class="space-y-2">
                        <div class="flex h-3.5 w-full overflow-hidden rounded-full bg-slate-100 p-0.5 border border-slate-200 shadow-inner gap-1">
                            <div class="h-full w-1/4 rounded-full bg-rose-500 shadow-xs" title="1. Tampak Depan: 25%"></div>
                            <div class="h-full w-1/4 rounded-full bg-amber-500 shadow-xs" title="2. Samping Kiri: 25%"></div>
                            <div class="h-full w-1/4 rounded-full bg-blue-600 shadow-xs" title="3. Samping Kanan: 25%"></div>
                            <div class="h-full w-1/4 rounded-full bg-teal-500 shadow-xs" title="4. Sisi Belakang: 25%"></div>
                        </div>
                        <div class="flex items-center justify-between text-[11px] font-semibold text-slate-500 px-1 font-mono">
                            <span>0% (Awal)</span>
                            <span>25%</span>
                            <span>50%</span>
                            <span>75%</span>
                            <span class="font-bold text-slate-800">100% (Skor Maksimal)</span>
                        </div>
                    </div>

                    <!-- 4 Badges with Corresponding Indicator Colors -->
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 pt-1">
                        <!-- Sisi 1: Depan -->
                        <div class="rounded-2xl border border-rose-200 bg-rose-50/50 p-4 transition-all hover:bg-rose-50 hover:shadow-xs">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-black text-slate-900">1. Tampak Depan</span>
                                <span class="font-mono text-sm font-black text-rose-700">25%</span>
                            </div>
                            <div class="mt-2 text-[11px] text-slate-500 font-medium">Fasad, pintu &amp; dinding depan</div>
                        </div>

                        <!-- Sisi 2: Samping Kiri -->
                        <div class="rounded-2xl border border-amber-200 bg-amber-50/50 p-4 transition-all hover:bg-amber-50 hover:shadow-xs">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-black text-slate-900">2. Samping Kiri</span>
                                <span class="font-mono text-sm font-black text-amber-700">25%</span>
                            </div>
                            <div class="mt-2 text-[11px] text-slate-500 font-medium">Struktur dinding samping kiri</div>
                        </div>

                        <!-- Sisi 3: Samping Kanan -->
                        <div class="rounded-2xl border border-blue-200 bg-blue-50/50 p-4 transition-all hover:bg-blue-50 hover:shadow-xs">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-black text-slate-900">3. Samping Kanan</span>
                                <span class="font-mono text-sm font-black text-blue-700">25%</span>
                            </div>
                            <div class="mt-2 text-[11px] text-slate-500 font-medium">Dinding &amp; tiang samping kanan</div>
                        </div>

                        <!-- Sisi 4: Belakang -->
                        <div class="rounded-2xl border border-teal-200 bg-teal-50/50 p-4 transition-all hover:bg-teal-50 hover:shadow-xs">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-black text-slate-900">4. Sisi Belakang</span>
                                <span class="font-mono text-sm font-black text-teal-700">25%</span>
                            </div>
                            <div class="mt-2 text-[11px] text-slate-500 font-medium">Dinding dapur &amp; area sanitasi</div>
                        </div>
                    </div>

                    <!-- Footer Note -->
                    <div class="flex items-start sm:items-center gap-3 rounded-2xl border border-slate-200/90 bg-slate-50 px-4 py-3 text-xs text-slate-600">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-blue-900 text-white text-[11px] font-bold">
                            i
                        </span>
                        <span class="leading-relaxed">
                            Setiap sisi fisik hunian memiliki bobot merata <strong class="text-slate-900">25%</strong> untuk menghasilkan skor total kelayakan <strong class="text-slate-900">0 &ndash; 100%</strong> secara objektif, adil, dan transparan sesuai regulasi baku Kementerian PUPR &amp; Kemensos.
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3 Regulasi Resmi & Program Bantuan (Cards Trio) -->
        <div class="mb-14">
            <!-- Header Regulasi Center -->
            <div class="text-center max-w-3xl mx-auto mb-10">
                <div class="inline-flex items-center gap-1.5 rounded-full bg-blue-900/10 border border-blue-900/20 px-3.5 py-1 text-xs font-bold text-blue-950 uppercase tracking-wider shadow-xs mb-2.5">
                    <svg class="h-3.5 w-3.5 text-blue-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span>Landasan Hukum &amp; Penyaluran Resmi</span>
                </div>
                <h3 class="text-2xl sm:text-3xl font-black text-slate-950 tracking-tight">
                    Dasar Hukum &amp; Program Bantuan Terkait
                </h3>
                <p class="text-xs sm:text-sm text-slate-600 font-medium mt-2 max-w-2xl mx-auto leading-relaxed">
                    Regulasi perundang-undangan Republik Indonesia yang mengikat pelaksanaan dan ambang batas bansos di Kelurahan Palanro.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 max-w-7xl mx-auto">
                
                <!-- Card 1: Desil 1 PKH -->
                <div class="group relative rounded-3xl border border-slate-200/90 bg-white p-6 sm:p-7 shadow-xs hover:shadow-xl hover:border-rose-300 transition-all duration-200 flex flex-col justify-between overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-rose-500 to-rose-600"></div>
                    <div>
                        <!-- Header Badges -->
                        <div class="flex items-center justify-between gap-2 pt-1 mb-4">
                            <span class="inline-flex items-center rounded-full bg-rose-600 px-3 py-1 text-[11px] font-bold text-white shadow-xs">
                                Desil 1 (Skor &ge; 75)
                            </span>
                            <span class="inline-flex items-center rounded-lg bg-slate-100 border border-slate-200 px-2.5 py-1 text-[11px] font-bold text-slate-700">
                                Kemensos RI
                            </span>
                        </div>

                        <!-- Title -->
                        <h4 class="text-base sm:text-lg font-bold text-slate-900 leading-snug group-hover:text-rose-700 transition-colors">
                            Desil 1: Program Keluarga Harapan (Bansos PKH)
                        </h4>

                        <!-- Alokasi Box -->
                        <div class="mt-4 rounded-2xl bg-rose-50/70 border border-rose-100 p-3.5 flex items-center justify-between">
                            <span class="text-[11px] font-bold text-rose-800 uppercase tracking-wide">Penyaluran Bertahap</span>
                            <span class="text-xs sm:text-sm font-extrabold text-rose-700">
                                Dana Tunai <span class="text-[10px] font-semibold text-rose-600">/ Triwulan</span>
                            </span>
                        </div>

                        <!-- Description -->
                        <p class="text-xs text-slate-600 mt-3.5 leading-relaxed">
                            Bantuan sosial tunai bersyarat untuk mendukung akses pendidikan anak usia sekolah (SD sampai SMA), fasilitas kesehatan keluarga, serta pendampingan lansia dan penyandang disabilitas di Kelurahan Palanro dengan prioritas kerentanan fisik tertinggi.
                        </p>
                    </div>

                    <!-- Footer Dasar Hukum -->
                    <div class="mt-6 pt-3.5 border-t border-slate-100 flex items-center gap-2 text-[11px] text-slate-500">
                        <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span class="truncate"><strong class="text-slate-800">Dasar Hukum:</strong> Permensos No. 1/2018 &amp; Kemensos RI</span>
                    </div>
                </div>

                <!-- Card 2: Desil 2 BPNT Sembako -->
                <div class="group relative rounded-3xl border border-slate-200/90 bg-white p-6 sm:p-7 shadow-xs hover:shadow-xl hover:border-amber-300 transition-all duration-200 flex flex-col justify-between overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-amber-500 to-amber-600"></div>
                    <div>
                        <!-- Header Badges -->
                        <div class="flex items-center justify-between gap-2 pt-1 mb-4">
                            <span class="inline-flex items-center rounded-full bg-amber-600 px-3 py-1 text-[11px] font-bold text-white shadow-xs">
                                Desil 2 (Skor 50 &ndash; 74)
                            </span>
                            <span class="inline-flex items-center rounded-lg bg-slate-100 border border-slate-200 px-2.5 py-1 text-[11px] font-bold text-slate-700">
                                Kemensos RI
                            </span>
                        </div>

                        <!-- Title -->
                        <h4 class="text-base sm:text-lg font-bold text-slate-900 leading-snug group-hover:text-amber-700 transition-colors">
                            Desil 2: Bantuan Pangan Non Tunai (BPNT / Sembako)
                        </h4>

                        <!-- Alokasi Box -->
                        <div class="mt-4 rounded-2xl bg-amber-50/70 border border-amber-100 p-3.5 flex items-center justify-between">
                            <span class="text-[11px] font-bold text-amber-800 uppercase tracking-wide">Penyaluran Rutin</span>
                            <span class="text-xs sm:text-sm font-extrabold text-amber-700">
                                Paket Sembako <span class="text-[10px] font-semibold text-amber-600">/ Bulan</span>
                            </span>
                        </div>

                        <!-- Description -->
                        <p class="text-xs text-slate-600 mt-3.5 leading-relaxed">
                            Penyaluran komoditas bahan pokok bernutrisi tinggi (beras, telur, dan gizi seimbang) bersubsidi melalui e-Warong resmi Kelurahan Palanro guna menjamin ketahanan pangan keluarga prasejahtera.
                        </p>
                    </div>

                    <!-- Footer Dasar Hukum -->
                    <div class="mt-6 pt-3.5 border-t border-slate-100 flex items-center gap-2 text-[11px] text-slate-500">
                        <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span class="truncate"><strong class="text-slate-800">Dasar Hukum:</strong> Permensos RI No. 20 Tahun 2019</span>
                    </div>
                </div>

                <!-- Card 3: Bantuan Beras CPP -->
                <div class="group relative rounded-3xl border border-slate-200/90 bg-white p-6 sm:p-7 shadow-xs hover:shadow-xl hover:border-blue-300 transition-all duration-200 flex flex-col justify-between overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-blue-700 to-blue-900"></div>
                    <div>
                        <!-- Header Badges -->
                        <div class="flex items-center justify-between gap-2 pt-1 mb-4">
                            <span class="inline-flex items-center rounded-full bg-blue-900 px-3 py-1 text-[11px] font-bold text-white shadow-xs">
                                Desil 3 (Skor 25 &ndash; 49)
                            </span>
                            <span class="inline-flex items-center rounded-lg bg-slate-100 border border-slate-200 px-2.5 py-1 text-[11px] font-bold text-slate-700">
                                Bapanas / Bulog
                            </span>
                        </div>

                        <!-- Title -->
                        <h4 class="text-base sm:text-lg font-bold text-slate-900 leading-snug group-hover:text-blue-900 transition-colors">
                            Desil 3: Bantuan Pangan Beras CPP (Cadangan Pangan Pemerintah)
                        </h4>

                        <!-- Alokasi Box -->
                        <div class="mt-4 rounded-2xl bg-blue-50/70 border border-blue-100 p-3.5 flex items-center justify-between">
                            <span class="text-[11px] font-bold text-blue-900 uppercase tracking-wide">Alokasi Bantuan</span>
                            <span class="text-xs sm:text-sm font-extrabold text-blue-900">
                                10 Kg Beras <span class="text-[10px] font-semibold text-blue-700">/ Bulan</span>
                            </span>
                        </div>

                        <!-- Description -->
                        <p class="text-xs text-slate-600 mt-3.5 leading-relaxed">
                            Bantuan pangan pokok beras Cadangan Pangan Pemerintah (CPP) sebanyak 10 kg per bulan yang disalurkan melalui Kelurahan Palanro bagi keluarga sasaran dengan tingkat kerentanan fisik rusak ringan/sederhana.
                        </p>
                    </div>

                    <!-- Footer Dasar Hukum -->
                    <div class="mt-6 pt-3.5 border-t border-slate-100 flex items-center gap-2 text-[11px] text-slate-500">
                        <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span class="truncate"><strong class="text-slate-800">Dasar Hukum:</strong> Perpres No. 125/2022 &amp; Bapanas RI</span>
                    </div>
                </div>

                <!-- Card 4: Desil 4 Mandiri -->
                <div class="group relative rounded-3xl border border-slate-200/90 bg-white p-6 sm:p-7 shadow-xs hover:shadow-xl hover:border-emerald-300 transition-all duration-200 flex flex-col justify-between overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-emerald-500 to-emerald-600"></div>
                    <div>
                        <!-- Header Badges -->
                        <div class="flex items-center justify-between gap-2 pt-1 mb-4">
                            <span class="inline-flex items-center rounded-full bg-emerald-600 px-3 py-1 text-[11px] font-bold text-white shadow-xs">
                                Desil 4 (Skor 0 &ndash; 24)
                            </span>
                            <span class="inline-flex items-center rounded-lg bg-slate-100 border border-slate-200 px-2.5 py-1 text-[11px] font-bold text-slate-700">
                                Non-Bansos
                            </span>
                        </div>

                        <!-- Title -->
                        <h4 class="text-base sm:text-lg font-bold text-slate-900 leading-snug group-hover:text-emerald-700 transition-colors">
                            Desil 4: Hunian Mandiri / Layak Huni (Tidak Layak Bansos)
                        </h4>

                        <!-- Alokasi Box -->
                        <div class="mt-4 rounded-2xl bg-emerald-50/70 border border-emerald-100 p-3.5 flex items-center justify-between">
                            <span class="text-[11px] font-bold text-emerald-800 uppercase tracking-wide">Status Kelayakan</span>
                            <span class="text-xs sm:text-sm font-extrabold text-emerald-700">
                                Mandiri <span class="text-[10px] font-semibold text-emerald-600">/ Layak</span>
                            </span>
                        </div>

                        <!-- Description -->
                        <p class="text-xs text-slate-600 mt-3.5 leading-relaxed">
                            Keluarga dengan kondisi fisik rumah permanen dan kokoh (tembok beton/plesteran rapi) yang dinilai layak huni secara mandiri serta tidak termasuk prioritas penerima bantuan sosial.
                        </p>
                    </div>

                    <!-- Footer Dasar Hukum -->
                    <div class="mt-6 pt-3.5 border-t border-slate-100 flex items-center gap-2 text-[11px] text-slate-500">
                        <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span class="truncate"><strong class="text-slate-800">Dasar Hukum:</strong> Permensos No. 20/2019 &amp; DTKS Kemensos</span>
                    </div>
                </div>

            </div>
        </div>

        <!-- 4 Tahap Alur Verifikasi & Validasi Lapangan -->
        <div class="rounded-3xl border border-slate-200/90 bg-white p-8 shadow-sm">
            <div class="text-center max-w-2xl mx-auto mb-8">
                <h3 class="text-lg font-black text-slate-900">Alur Verifikasi Terpadu Kelurahan Palanro</h3>
                <p class="text-xs text-slate-500 font-medium mt-1">Tahapan terstruktur dari survei fisik hunian hingga penetapan resmi bansos</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 relative">
                
                <!-- Step 1 -->
                <div class="flex flex-col items-center text-center">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-900/40 text-blue-900 font-mono font-black text-base shadow-xs mb-3">
                        01
                    </div>
                    <h4 class="text-sm font-black text-slate-900">Survei Fisik Lapangan</h4>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                        Admin &amp; tim surveyor mendata kondisi fisik 4 indikator rumah warga di 4 RW dan 14 RT Kelurahan Palanro.
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="flex flex-col items-center text-center">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-100 text-teal-800 font-mono font-black text-base shadow-xs mb-3">
                        02
                    </div>
                    <h4 class="text-sm font-black text-slate-900">Evaluasi Kelayakan Terpadu</h4>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                        Sistem memproses kalkulasi skor kerentanan fisik hunian secara terstandarisasi, objektif, dan transparan.
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="flex flex-col items-center text-center">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-100 text-blue-800 font-mono font-black text-base shadow-xs mb-3">
                        03
                    </div>
                    <h4 class="text-sm font-black text-slate-900">Musyawarah Kelurahan</h4>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                        Hasil evaluasi diverifikasi terbuka dalam Musyawarah Kelurahan bersama Lurah Palanro dan tokoh masyarakat.
                    </p>
                </div>

                <!-- Step 4 -->
                <div class="flex flex-col items-center text-center">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-purple-100 text-purple-800 font-mono font-black text-base shadow-xs mb-3">
                        04
                    </div>
                    <h4 class="text-sm font-black text-slate-900">Penetapan SK &amp; Penyaluran</h4>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                        Daftar prioritas diajukan ke Dinas Sosial &amp; Dinas Perumahan Kab. Barru untuk realisasi bantuan.
                    </p>
                </div>

            </div>
        </div>
</section>

<!-- ========================================== -->
<!-- 4. SECTION FAQ (TANYA JAWAB BANSOS & AI)   -->
<!-- ========================================== -->
<section id="section-faq" class="relative w-full border-t border-slate-200/90 bg-slate-50 py-16 lg:py-24 overflow-hidden">
    <!-- Ambient Background Accents -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute -top-24 right-1/4 h-[450px] w-[450px] rounded-full bg-blue-900/15 blur-[140px]"></div>
        <div class="absolute bottom-10 left-10 h-[400px] w-[400px] rounded-full bg-indigo-600/10 blur-[130px]"></div>
    </div>

    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- Section Header -->
        <div class="flex flex-col items-center text-center max-w-3xl mx-auto mb-10">
            <!-- Badge Solid Navy dengan Tulisan Putih & Tanpa Titik -->
            <div class="inline-flex items-center rounded-full bg-blue-900 border border-blue-700/80 px-4 py-1.5 text-xs font-bold text-white shadow-sm">
                <span>FAQ &amp; PUSAT INFORMASI BANTUAN SOSIAL KELURAHAN PALANRO</span>
            </div>

            <h2 class="mt-4 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl lg:text-5xl">
                Pertanyaan Sering Diajukan <span class="text-blue-900 font-black">&amp; Jawaban Resmi</span>
            </h2>

            <p class="mt-3 text-sm sm:text-base text-slate-600 font-medium leading-relaxed">
                Temukan jawaban lengkap dan transparan langsung di bawah setiap pertanyaan seputar kriteria kelayakan dan prosedur penyaluran bantuan sosial Kelurahan Palanro.
            </p>
        </div>

        <!-- Toolbar Pencarian, Filter Kategori & Tombol Buka/Tutup Semua -->
        <div class="mb-8 flex flex-col lg:flex-row items-center justify-between gap-4">
            
            <!-- Input Pencarian Real-Time -->
            <div class="relative w-full lg:max-w-md">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" id="faq-search-input" 
                       placeholder="Cari pertanyaan atau jawaban... (misal: dinding, atap, listrik, NIK, kriteria RTLH, BPNT)" 
                       class="w-full rounded-2xl border border-slate-200 bg-white py-2.5 pl-10 pr-4 text-xs font-medium text-slate-900 placeholder:text-slate-400 focus:border-blue-700 focus:ring-2 focus:ring-blue-100 transition-all shadow-xs">
            </div>

            @php
                $totalFaq = isset($faqs) ? $faqs->count() : 8;
                $countAi = isset($faqs) ? $faqs->where('kategori', 'ai')->count() : 2;
                $countKriteria = isset($faqs) ? $faqs->where('kategori', 'kriteria')->count() : 3;
                $countProsedur = isset($faqs) ? $faqs->where('kategori', 'prosedur')->count() : 3;
            @endphp

            <div class="flex flex-wrap items-center justify-between lg:justify-end gap-2 w-full lg:w-auto">
                <!-- Tab Kategori Filter -->
                <div class="flex flex-wrap items-center gap-1.5" id="faq-category-filters">
                    <button type="button" data-category="all" onclick="window.filterFaqCategory('all', this)"
                            class="faq-cat-btn active inline-flex items-center gap-1.5 rounded-xl border border-blue-900 bg-blue-900 px-3.5 py-1.5 text-xs font-bold text-white shadow-xs hover:shadow-md transition-all cursor-pointer active:scale-95">
                        <span>Semua ({{ $totalFaq }})</span>
                    </button>
                    <button type="button" data-category="ai" onclick="window.filterFaqCategory('ai', this)"
                            class="faq-cat-btn inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-bold text-slate-700 hover:border-blue-400 hover:bg-blue-50/60 hover:text-blue-950 transition-all cursor-pointer active:scale-95">
                        <span>Prediksi AI ({{ $countAi }})</span>
                    </button>
                    <button type="button" data-category="kriteria" onclick="window.filterFaqCategory('kriteria', this)"
                            class="faq-cat-btn inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-bold text-slate-700 hover:border-amber-400 hover:bg-amber-50/60 hover:text-amber-950 transition-all cursor-pointer active:scale-95">
                        <span>Kriteria &amp; Syarat ({{ $countKriteria }})</span>
                    </button>
                    <button type="button" data-category="prosedur" onclick="window.filterFaqCategory('prosedur', this)"
                            class="faq-cat-btn inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-bold text-slate-700 hover:border-emerald-400 hover:bg-emerald-50/60 hover:text-emerald-950 transition-all cursor-pointer active:scale-95">
                        <span>Prosedur ({{ $countProsedur }})</span>
                    </button>
                </div>

                <!-- Tombol Buka / Tutup Semua Jawaban -->
                <div class="flex items-center gap-1.5 border-l border-slate-200 pl-2.5 ml-1">
                    <button type="button" id="btn-expand-all" onclick="window.expandAllFaq()"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-blue-50 hover:text-blue-900 hover:border-blue-300 active:scale-95 transition-all cursor-pointer shadow-2xs"
                            title="Buka semua jawaban">
                        <svg class="h-3.5 w-3.5 text-blue-900" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                        <span>Buka Semua</span>
                    </button>
                    <button type="button" id="btn-collapse-all" onclick="window.collapseAllFaq()"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-rose-50 hover:text-rose-900 hover:border-rose-300 active:scale-95 transition-all cursor-pointer shadow-2xs"
                            title="Tutup semua jawaban">
                        <svg class="h-3.5 w-3.5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7" />
                        </svg>
                        <span>Tutup Semua</span>
                    </button>
                </div>
            </div>

        </div>

        <!-- DAFTAR KARTU FAQ: JAWABAN PERSIS DI BAWAH PERTANYAAN (W-FULL MAX-W-7XL) -->
        <div class="space-y-4 w-full" id="faq-list-container">
            <!-- Dynamic FAQ Items dari Database Riil -->
            @forelse($faqs ?? [] as $index => $faq)
                @php
                    $isFirst = $index === 0;
                    $badgeBg = match(strtolower($faq->kategori)) {
                        'ai' => 'bg-blue-100 border-blue-200 text-blue-900',
                        'kriteria' => 'bg-amber-100 border-amber-200 text-amber-900',
                        'prosedur' => 'bg-emerald-100 border-emerald-200 text-emerald-900',
                        default => 'bg-slate-100 border-slate-200 text-slate-800',
                    };
                @endphp
                <div class="faq-item rounded-3xl border-2 {{ $isFirst ? 'border-blue-900 shadow-sm' : 'border-slate-200 hover:border-slate-300' }} bg-white overflow-hidden transition-all duration-200" data-category="{{ strtolower(trim($faq->kategori)) }}">
                    <!-- Bagian Pertanyaan (Header Kartu) -->
                    <button type="button" onclick="window.toggleFaq(this, event)" class="faq-toggle-btn flex w-full items-start justify-between gap-4 p-5 sm:p-6 text-left cursor-pointer bg-white hover:bg-slate-50/70 transition-colors" aria-expanded="{{ $isFirst ? 'true' : 'false' }}">
                        <div class="flex items-start gap-3 sm:gap-4">
                            <span class="faq-icon-num flex h-8 w-8 shrink-0 items-center justify-center rounded-xl {{ $isFirst ? 'bg-blue-900 text-white' : 'bg-slate-100 text-slate-700' }} font-black text-xs shadow-xs transition-colors">
                                {{ sprintf('%02d', $index + 1) }}
                            </span>
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="inline-block rounded-md border px-2 py-0.5 text-[10px] font-bold {{ $badgeBg }}">
                                        {{ $faq->nama_kategori ?? ucfirst($faq->kategori) }}
                                    </span>
                                    <span class="text-[11px] font-medium text-emerald-700 flex items-center gap-1">
                                        Jawaban Terverifikasi
                                    </span>
                                </div>
                                <h3 class="text-sm sm:text-base font-black text-slate-900 leading-snug">
                                    {{ $faq->pertanyaan }}
                                </h3>
                            </div>
                        </div>
                        <div class="faq-chevron flex h-7 w-7 shrink-0 items-center justify-center rounded-full {{ $isFirst ? 'bg-blue-900 text-white' : 'bg-slate-100 text-slate-600' }} transform transition-transform duration-200">
                            <svg class="h-4 w-4 transform {{ $isFirst ? 'rotate-180' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </button>

                    <!-- KOTAK JAWABAN TEPAT DI BAWAH PERTANYAAN -->
                    <div class="faq-answer-box px-5 pb-5 sm:px-6 sm:pb-6 pt-0 border-t border-slate-100 {{ $isFirst ? '' : 'hidden' }}">
                        <div class="mt-4 rounded-2xl bg-slate-50/80 border border-slate-200/90 p-4 sm:p-5">
                            <div class="flex items-center gap-2 text-xs font-bold text-blue-900 mb-2.5">
                                <span class="flex h-5 w-5 items-center justify-center rounded-md bg-blue-900 text-white text-[10px] font-black">
                                    J
                                </span>
                                <span class="uppercase tracking-wider">Jawaban Resmi Kelurahan Palanro:</span>
                            </div>
                            
                            <div class="text-xs sm:text-sm text-slate-700 leading-relaxed font-medium space-y-2.5">
                                {!! $faq->jawaban !!}
                            </div>

                            @if(!empty($faq->dasar_regulasi))
                                <div class="mt-3.5 rounded-xl border border-blue-100 bg-blue-50/60 p-3 text-xs flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <div>
                                        <span class="font-bold text-blue-900 text-[11px] uppercase tracking-wider block">Dasar Regulasi:</span>
                                        <span class="text-slate-600 font-medium">{{ $faq->dasar_regulasi }}</span>
                                    </div>
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <span class="text-[11px] text-slate-500 mr-1">Bermanfaat?</span>
                                        <button type="button" class="faq-vote-btn px-2.5 py-1 rounded-lg border border-slate-200 bg-white text-[11px] font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-800 transition-all">👍 Ya</button>
                                        <button type="button" class="faq-vote-btn px-2.5 py-1 rounded-lg border border-slate-200 bg-white text-[11px] font-bold text-slate-700 hover:bg-rose-50 hover:text-rose-800 transition-all">👎 Tidak</button>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center rounded-3xl border border-slate-200 bg-white p-8">
                    <p class="text-xs text-slate-500 font-medium">Belum ada pertanyaan FAQ yang dipublikasikan.</p>
                </div>
            @endforelse
            <div id="faq-empty-state" class="hidden text-center rounded-3xl border border-dashed border-slate-300 bg-white p-8">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 mb-3">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h4 class="text-sm font-bold text-slate-800">Pertanyaan tidak ditemukan</h4>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Tidak ada pertanyaan yang cocok dengan kata kunci Anda. Silakan coba kata kunci lain atau gunakan formulir konsultasi di bawah.</p>
            </div>

        </div>

        <!-- FORM KONSULTASI / AJUKAN PERTANYAAN WARGA (LEBAR PENUH DI BAWAH FAQ) -->
        <div class="mt-12 rounded-3xl border border-slate-200/90 bg-white p-6 sm:p-8 shadow-sm">
            <div class="flex flex-col lg:flex-row gap-8 items-start">
                
                <!-- Kiri: Penjelasan Form -->
                <div class="lg:w-1/3 space-y-3">
                    <div class="inline-flex items-center gap-1.5 rounded-full bg-blue-100 text-blue-900 border border-blue-200 px-3 py-1 text-xs font-bold">
                        <span>Konsultasi Warga Palanro</span>
                    </div>
                    <h3 class="text-xl font-black text-slate-950">Punya Pertanyaan Lain yang Belum Terjawab?</h3>
                    <p class="text-xs text-slate-600 leading-relaxed font-medium">
                        Kirimkan pertanyaan atau konsultasi seputar kriteria kelayakan dan kondisi hunian Anda langsung ke petugas verifikator Kantor Kelurahan Palanro.
                    </p>
                    <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4 text-xs space-y-2">
                        <div class="flex items-center gap-2 text-slate-700 font-bold">
                            <svg class="h-4 w-4 text-blue-900 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Jam Pelayanan Kantor:</span>
                        </div>
                        <p class="text-slate-500 pl-6">Senin - Jumat: 08.00 - 15.30 WITA</p>
                        <p class="text-slate-500 pl-6">Kantor Kelurahan Palanro, Mallusetasi</p>
                    </div>
                </div>

                <!-- Kanan: Form Input Interaktif -->
                <div class="lg:w-2/3 w-full">
                    <form id="form-faq-tanya-warga" class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap Pemohon</label>
                                <input type="text" id="warga-nama" required 
                                       placeholder="Contoh: Dg. Ruslan / Maryam" 
                                       class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-medium text-slate-900 focus:border-blue-700 focus:ring-1 focus:ring-blue-100 transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Wilayah Rukun Warga (RW)</label>
                                <select id="warga-lingkungan" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-bold font-mono text-slate-900 focus:border-blue-700 transition-all">
                                    <option value="RW 01">RW 01</option>
                                    <option value="RW 02">RW 02</option>
                                    <option value="RW 03">RW 03</option>
                                    <option value="RW 04">RW 04</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Topik Pertanyaan / Konsultasi</label>
                            <select id="warga-topik" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-medium text-slate-900 focus:border-blue-700 transition-all">
                                <option value="RTLH">Kriteria Bantuan Beras CPP</option>
                                <option value="BPNT">Bantuan Pangan Non-Tunai (BPNT)</option>
                                <option value="PKH">Program Keluarga Harapan (PKH)</option>
                                <option value="AI">Konsultasi Kelayakan Hunian</option>
                                <option value="Sanggahan">Pengajuan Sanggahan Hasil Survei</option>
                                <option value="Lainnya">Pertanyaan Umum Lainnya</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Tulis Pertanyaan atau Konsultasi Anda</label>
                            <textarea id="warga-pesan" rows="3" required 
                                      placeholder="Tuliskan pertanyaan seputar kelayakan rumah, berkas pendaftaran, atau sanggahan..." 
                                      class="w-full rounded-xl border border-slate-200 bg-white p-3 text-xs font-medium text-slate-900 focus:border-blue-700 focus:ring-1 focus:ring-blue-100 transition-all"></textarea>
                        </div>

                        <button type="submit" 
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-900 hover:bg-blue-800 text-white font-bold py-2.5 px-5 text-xs shadow-md transition-all active:scale-95">
                            <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                            <span>Kirim Pertanyaan Konsultasi</span>
                        </button>
                    </form>

                    <!-- Preview Jawaban Setelah Submit Form -->
                    <div id="warga-ai-preview" class="hidden mt-4 rounded-2xl border border-emerald-300 bg-emerald-50/80 p-4 transition-all">
                        <div class="flex items-center gap-2 text-xs font-bold text-emerald-900 mb-1.5">
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-600 text-white text-[10px]">✓</span>
                            <span>Pertanyaan Berhasil Terkirim!</span>
                        </div>
                        <p class="text-[11px] text-emerald-800 font-semibold mb-2">Nomor Tiket Konsultasi: <span id="warga-tiket-id" class="font-mono font-bold">PLN-2026-XXXX</span></p>
                        <div class="text-xs text-slate-700 leading-relaxed bg-white p-3.5 rounded-xl border border-emerald-200" id="warga-ai-text">
                            Terima kasih atas pertanyaan Anda. Petugas Kantor Kelurahan Palanro telah menerima data konsultasi ini.
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Banner Bantuan Tambahan (Solid Navy Style) -->
        <div class="mt-8 rounded-3xl border border-blue-900 bg-blue-900 p-6 sm:p-8 text-white shadow-xl shadow-blue-950/20">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-4 text-center sm:text-left">
                    <div class="hidden sm:flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/10 border border-white/20 text-white shadow-inner">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-lg font-black tracking-tight text-white">Butuh Simulasi Prediksi Langsung?</h4>
                        <p class="mt-1 text-xs sm:text-sm text-slate-200 leading-relaxed max-w-2xl font-medium">
                            Uji kelayakan kondisi rumah Anda dengan 4 indikator fisik atau periksa arsip data survei warga Palanro secara transparan.
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-center gap-3 shrink-0 w-full sm:w-auto">
                    <a href="{{ route('prediksi') }}" 
                       class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-xs font-black text-blue-900 shadow-md hover:bg-slate-100 transition-all active:scale-95">
                        <svg class="h-4 w-4 text-blue-900" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <span>Simulasi Cek Kelayakan</span>
                    </a>
                    <a href="#section-data-rumah" 
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-xs font-bold text-white hover:bg-white/20 transition-all active:scale-95">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <span>Lihat Data Lapangan</span>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>

<div id="modal-detail-rumah" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
    <div class="relative w-full max-w-lg rounded-3xl border border-slate-200 bg-white p-6 shadow-2xl transition-all">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3.5">
            <div class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-blue-50 border border-blue-200/80 text-blue-900 font-black text-xs">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </span>
                <div>
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <h3 class="text-sm font-black text-slate-900" id="modal-nama">Detail Calon Penerima</h3>
                        <span class="inline-flex items-center rounded-md bg-emerald-50 border border-emerald-200 px-1.5 py-0.5 text-[9px] font-bold text-emerald-700">* (Privasi)</span>
                    </div>
                    <p class="text-[11px] font-mono text-slate-500 mt-0.5" id="modal-nik">NIK: -</p>
                </div>
            </div>
            <button type="button" id="btn-close-modal" class="rounded-xl p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="mt-4 space-y-3.5">
            <!-- Privacy Protection Notice -->
            <div class="rounded-xl bg-emerald-50/70 border border-emerald-200/80 px-3 py-2 text-[11px] text-emerald-800 flex items-center gap-2">
                <svg class="h-4 w-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                <span>Nama dan NIK bertanda bintang (*) disamarkan demi perlindungan data pribadi warga (UU PDP).</span>
            </div>

            <!-- Lingkungan & Tanggungan -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                <div class="rounded-xl bg-slate-50 p-3 border border-slate-100">
                    <span class="text-[10px] font-bold uppercase text-slate-400">Wilayah Lingkungan</span>
                    <div class="font-bold text-slate-900 mt-0.5" id="modal-lingkungan">-</div>
                </div>
                <div class="rounded-xl bg-slate-50 p-3 border border-slate-100">
                    <span class="text-[10px] font-bold uppercase text-slate-400">Rukun Tetangga / RW</span>
                    <div class="font-mono font-bold text-blue-700 mt-0.5" id="modal-rt-rw">-</div>
                </div>
                <div class="rounded-xl bg-slate-50 p-3 border border-slate-100">
                    <span class="text-[10px] font-bold uppercase text-slate-400">Tanggungan Jiwa</span>
                    <div class="font-bold text-slate-900 mt-0.5" id="modal-jiwa">-</div>
                </div>
            </div>

            <!-- Breakdown 4 Indikator -->
            <div class="rounded-2xl border border-slate-200/80 bg-slate-50/50 p-3.5 text-xs space-y-2">
                <div class="font-black text-slate-800 text-[11px] uppercase tracking-wider">Hasil Evaluasi 4 Parameter Fisik:</div>
                <div class="flex justify-between border-b border-slate-200/50 pb-1">
                    <span class="text-slate-600">Tampak Depan:</span>
                    <span class="font-bold text-slate-900" id="modal-dinding">-</span>
                </div>
                <div class="flex justify-between border-b border-slate-200/50 pb-1">
                    <span class="text-slate-600">Samping Kiri:</span>
                    <span class="font-bold text-slate-900" id="modal-lantai">-</span>
                </div>
                <div class="flex justify-between border-b border-slate-200/50 pb-1">
                    <span class="text-slate-600">Samping Kanan:</span>
                    <span class="font-bold text-slate-900" id="modal-ruang">-</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-600">Belakang Rumah:</span>
                    <span class="font-bold text-slate-900" id="modal-listrik">-</span>
                </div>
            </div>

            <!-- Skor & Rekomendasi Program -->
            <div class="rounded-2xl border border-blue-200 bg-blue-50/60 p-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-700">Tingkat Kerentanan:</span>
                    <span class="font-mono text-xl font-black text-rose-600" id="modal-score">0%</span>
                </div>
                <div class="mt-2 text-xs">
                    <span class="font-black text-slate-800">Rekomendasi Program:</span>
                    <p class="text-slate-700 mt-0.5 leading-relaxed font-medium" id="modal-rekomendasi">-</p>
                </div>
            </div>
        </div>

        <div class="mt-5 flex items-center justify-end gap-2 border-t border-slate-100 pt-3">
            <button type="button" id="btn-print-modal" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">
                Cetak Lembar
            </button>
            <button type="button" id="btn-close-modal-footer" class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-bold text-white hover:bg-slate-800">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Floating Toast Notification -->
<div id="ai-toast" class="fixed bottom-6 right-6 z-50 transform translate-y-24 opacity-0 transition-all duration-300 pointer-events-none">
    <div class="flex items-center gap-3 rounded-2xl border border-blue-700/80 bg-white/95 px-5 py-3.5 shadow-2xl shadow-blue-950/20 backdrop-blur-md">
        <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-blue-600 text-white">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
            </svg>
        </div>
        <div>
            <div class="text-xs font-black text-slate-900" id="ai-toast-title">Prediksi AI Disimpan!</div>
            <div class="text-[11px] font-medium text-slate-600" id="ai-toast-desc">Data warga Palanro berhasil dicatat.</div>
        </div>
    </div>
</div>

<!-- ============================================== -->
<!-- JAVASCRIPT LOGIC HALAMAN BERANDA             -->
<!-- ============================================== -->
<script>
    // ==============================================
    // FUNGSI GLOBAL RESILIEN (TERDEFINISI SEKETIKA PADA WINDOW)
    // ==============================================

    // Helper Notifikasi Toast Global Beranda
    window.showToast = function(title, desc) {
        const toast = document.getElementById('ai-toast');
        const toastTitle = document.getElementById('ai-toast-title');
        const toastDesc = document.getElementById('ai-toast-desc');

        if (toast && toastTitle && toastDesc) {
            toastTitle.textContent = title;
            toastDesc.textContent = desc;
            toast.classList.remove('translate-y-24', 'opacity-0', 'pointer-events-none');
            toast.classList.add('translate-y-0', 'opacity-100');

            setTimeout(() => {
                toast.classList.remove('translate-y-0', 'opacity-100');
                toast.classList.add('translate-y-24', 'opacity-0', 'pointer-events-none');
            }, 3500);
        }
    };

    // ==============================================
    // LOGIC INTERAKTIF ACCORDION FAQ
    // ==============================================
    window.setFaqItemState = function(item, isOpen) {
        if (!item) return;
        const btn = item.querySelector('.faq-toggle-btn');
        const answerBox = item.querySelector('.faq-answer-box');
        const iconNum = item.querySelector('.faq-icon-num');
        const chevron = item.querySelector('.faq-chevron');
        const chevronSvg = item.querySelector('.faq-chevron svg');

        if (!answerBox) return;

        if (isOpen) {
            answerBox.classList.remove('hidden');
            answerBox.style.display = 'block';
            if (btn) btn.setAttribute('aria-expanded', 'true');
            item.classList.add('border-blue-900', 'shadow-sm');
            item.classList.remove('border-slate-200');

            if (iconNum) {
                iconNum.classList.add('bg-blue-900', 'text-white');
                iconNum.classList.remove('bg-slate-100', 'text-slate-700');
            }
            if (chevron) {
                chevron.classList.add('bg-blue-900', 'text-white');
                chevron.classList.remove('bg-slate-100', 'text-slate-600');
            }
            if (chevronSvg) {
                chevronSvg.classList.add('rotate-180');
            }
        } else {
            answerBox.classList.add('hidden');
            answerBox.style.display = 'none';
            if (btn) btn.setAttribute('aria-expanded', 'false');
            item.classList.remove('border-blue-900', 'shadow-sm');
            item.classList.add('border-slate-200');

            if (iconNum) {
                iconNum.classList.remove('bg-blue-900', 'text-white');
                iconNum.classList.add('bg-slate-100', 'text-slate-700');
            }
            if (chevron) {
                chevron.classList.remove('bg-blue-900', 'text-white');
                chevron.classList.add('bg-slate-100', 'text-slate-600');
            }
            if (chevronSvg) {
                chevronSvg.classList.remove('rotate-180');
            }
        }
    };

    window.toggleFaq = function(triggerEl, e = null) {
        if (e) {
            if (typeof e.preventDefault === 'function') e.preventDefault();
            if (typeof e.stopPropagation === 'function') e.stopPropagation();
        }
        const btn = triggerEl ? (triggerEl.closest ? triggerEl.closest('.faq-toggle-btn') || triggerEl : triggerEl) : (e && e.target ? e.target.closest('.faq-toggle-btn') : null);
        const item = btn && btn.closest ? btn.closest('.faq-item') : (triggerEl && triggerEl.closest ? triggerEl.closest('.faq-item') : null);
        if (!item) return;

        // Debounce guard untuk mencegah klik beruntun / duplicate dispatch
        const now = Date.now();
        if (item._lastToggle && (now - item._lastToggle < 120)) return;
        item._lastToggle = now;

        const answerBox = item.querySelector('.faq-answer-box');
        if (!answerBox) return;

        const isCurrentlyOpen = !answerBox.classList.contains('hidden') && answerBox.style.display !== 'none';
        window.setFaqItemState(item, !isCurrentlyOpen);
    };

    window.expandAllFaq = function() {
        const items = document.querySelectorAll('.faq-item');
        items.forEach(item => {
            if (!item.classList.contains('hidden')) {
                window.setFaqItemState(item, true);
            }
        });
        const btnExpand = document.getElementById('btn-expand-all');
        if (btnExpand) {
            btnExpand.classList.add('bg-blue-100', 'text-blue-950', 'border-blue-300');
            setTimeout(() => btnExpand.classList.remove('bg-blue-100', 'text-blue-950', 'border-blue-300'), 500);
        }
    };

    window.collapseAllFaq = function() {
        const items = document.querySelectorAll('.faq-item');
        items.forEach(item => {
            window.setFaqItemState(item, false);
        });
        const btnCollapse = document.getElementById('btn-collapse-all');
        if (btnCollapse) {
            btnCollapse.classList.add('bg-rose-100', 'text-rose-950', 'border-rose-300');
            setTimeout(() => btnCollapse.classList.remove('bg-rose-100', 'text-rose-950', 'border-rose-300'), 500);
        }
    };

    window.filterFaqCategory = function(cat, triggerBtn = null) {
        const buttons = document.querySelectorAll('.faq-cat-btn');
        let targetBtn = triggerBtn;

        if (!targetBtn) {
            targetBtn = Array.from(buttons).find(b => b.getAttribute('data-category') === cat) || buttons[0];
        }

        buttons.forEach(b => {
            b.classList.remove('active', 'bg-blue-900', 'text-white', 'border-blue-900', 'shadow-xs');
            b.classList.add('bg-white', 'text-slate-700', 'border-slate-200');
        });

        if (targetBtn) {
            targetBtn.classList.add('active', 'bg-blue-900', 'text-white', 'border-blue-900', 'shadow-xs');
            targetBtn.classList.remove('bg-white', 'text-slate-700', 'border-slate-200');
        }

        const searchInput = document.getElementById('faq-search-input');
        const query = searchInput ? searchInput.value.toLowerCase().trim() : '';

        const items = document.querySelectorAll('.faq-item');
        let visibleCount = 0;

        items.forEach(item => {
            const itemCat = (item.getAttribute('data-category') || '').toLowerCase().trim();
            const itemText = item.innerText.toLowerCase();

            const matchCat = (cat === 'all' || itemCat === cat);
            const matchQuery = (!query || itemText.includes(query));

            if (matchCat && matchQuery) {
                item.classList.remove('hidden');
                visibleCount++;
            } else {
                item.classList.add('hidden');
            }
        });

        const emptyState = document.getElementById('faq-empty-state');
        if (emptyState) {
            if (visibleCount === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
            }
        }
    };

    // Trigger Sanggahan Form dari Kartu FAQ
    window.bukaFormSanggahan = function() {
        const form = document.getElementById('form-faq-tanya-warga');
        if (form) {
            form.scrollIntoView({ behavior: 'smooth', block: 'center' });
            const topik = document.getElementById('warga-topik');
            if (topik) {
                topik.value = 'Sanggahan';
            }
            const pesan = document.getElementById('warga-pesan');
            if (pesan) {
                pesan.placeholder = 'Tuliskan rincian sanggahan Anda (misal: NIK/Nama Warga, kondisi riil rumah yang berubah, bukti fisik)...';
                setTimeout(() => pesan.focus(), 300);
            }
            form.classList.add('ring-2', 'ring-blue-600', 'ring-offset-2');
            setTimeout(() => form.classList.remove('ring-2', 'ring-blue-600', 'ring-offset-2'), 2500);
        }
    };

    // Detail Modal Functions
    window.openDetailModalFromRow = function(row) {
        const modalDetail = document.getElementById('modal-detail-rumah');
        if (!row || !modalDetail) return;

        const modalNama = document.getElementById('modal-nama');
        const modalNik = document.getElementById('modal-nik');
        const modalLingkungan = document.getElementById('modal-lingkungan');
        const modalRtRw = document.getElementById('modal-rt-rw');
        const modalJiwa = document.getElementById('modal-jiwa');
        const modalDinding = document.getElementById('modal-dinding');
        const modalLantai = document.getElementById('modal-lantai');
        const modalRuang = document.getElementById('modal-ruang');
        const modalListrik = document.getElementById('modal-listrik');
        const modalScore = document.getElementById('modal-score');
        const modalRekomendasi = document.getElementById('modal-rekomendasi');

        if (modalNama) modalNama.textContent = row.getAttribute('data-masked-name') || row.querySelector('.data-masked-nama')?.textContent || 'Warga Terdata';
        if (modalNik) modalNik.textContent = 'NIK: ' + (row.getAttribute('data-masked-nik') || 'Disamarkan (Privasi)');
        if (modalLingkungan) modalLingkungan.textContent = row.getAttribute('data-lingkungan') || 'Kelurahan Palanro';
        if (modalRtRw) modalRtRw.textContent = row.getAttribute('data-rt-rw') || 'RT 01 / RW 01';
        if (modalJiwa) modalJiwa.textContent = (row.getAttribute('data-jiwa') || '4') + ' Jiwa';
        if (modalDinding) modalDinding.textContent = row.getAttribute('data-dinding') || '-';
        if (modalLantai) modalLantai.textContent = row.getAttribute('data-lantai') || '-';
        if (modalRuang) modalRuang.textContent = row.getAttribute('data-ruang') || '-';
        if (modalListrik) modalListrik.textContent = row.getAttribute('data-listrik') || '-';
        if (modalScore) modalScore.textContent = (row.getAttribute('data-score') || '0') + '%';
        if (modalRekomendasi) modalRekomendasi.textContent = row.getAttribute('data-rekomendasi') || 'Dalam Verifikasi Lapangan';

        modalDetail.classList.remove('hidden');
        modalDetail.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    };

    window.closeDetailModal = function() {
        const modalDetail = document.getElementById('modal-detail-rumah');
        if (modalDetail) {
            modalDetail.classList.add('hidden');
            modalDetail.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }
    };

    // ==============================================
    // INISIALISASI DOM (RUNS SAFELY KAPAN SAJA)
    // ==============================================
    function initBeranda() {
        // Feedback Buttons (Ya / Tidak)
        const faqVoteBtns = document.querySelectorAll('.faq-vote-btn');
        faqVoteBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                window.showToast('Terima Kasih atas Tanggapan Anda!', 'Ulasan Anda membantu tim Kelurahan Palanro meningkatkan akurasi informasi bansos.');
            });
        });

        // Form Konsultasi Warga Palanro
        const formWarga = document.getElementById('form-faq-tanya-warga');
        const wargaPreview = document.getElementById('warga-ai-preview');
        const wargaText = document.getElementById('warga-ai-text');
        const wargaTiket = document.getElementById('warga-tiket-id');

        if (formWarga) {
            formWarga.addEventListener('submit', (e) => {
                e.preventDefault();
                const nama = document.getElementById('warga-nama')?.value.trim() || 'Warga';
                const lingkungan = document.getElementById('warga-lingkungan')?.value || 'RW 01';
                const topik = document.getElementById('warga-topik')?.value || 'Bansos';

                const randomTicket = 'PLN-' + new Date().getFullYear() + '-' + Math.floor(1000 + Math.random() * 9000);
                if (wargaTiket) wargaTiket.textContent = randomTicket;

                if (wargaText) {
                    wargaText.innerHTML = `
                        <div class="space-y-2">
                            <p class="font-bold text-slate-900">Halo Bpk/Ibu ${nama} (Warga ${lingkungan}):</p>
                            <p class="text-slate-700">Pertanyaan Anda terkait <strong>${topik}</strong> telah diterima dan dicatat untuk diteruskan ke Petugas Kantor Kelurahan Palanro.</p>
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-2.5 text-blue-900 mt-2">
                                <span class="font-bold block text-[11px]">Petunjuk Layanan Kelurahan:</span>
                                Kondisi fisik hunian Anda (${topik === 'RTLH' ? 'evaluasi 4 indikator fisik bangunan' : 'analisis desil kesejahteraan sosial'}) dapat dikonsultasikan langsung dengan membawa KTP &amp; KK ke Kantor Kelurahan Palanro pada jam kerja.
                            </div>
                        </div>
                    `;
                }

                if (wargaPreview) {
                    wargaPreview.classList.remove('hidden');
                }

                window.showToast('Pertanyaan Berhasil Dikirim!', `Nomor Tiket Anda: ${randomTicket}. Petugas akan menindaklanjuti konsultasi Anda.`);
            });
        }

        // Pencarian FAQ Real-time
        const faqSearchInput = document.getElementById('faq-search-input');
        if (faqSearchInput) {
            faqSearchInput.addEventListener('input', () => {
                const activeBtn = document.querySelector('.faq-cat-btn.active');
                const activeCat = activeBtn ? activeBtn.getAttribute('data-category') : 'all';
                window.filterFaqCategory(activeCat);
            });
        }

        // Section Data Rumah Warga
        const searchInput = document.getElementById('search-rumah-input');
        const filterLingkungan = document.getElementById('filter-rumah-lingkungan');
        const filterStatus = document.getElementById('filter-rumah-status');
        const tableRows = document.querySelectorAll('.data-rumah-row');
        const noResults = document.getElementById('no-results-rumah');
        const countVisible = document.getElementById('count-visible-rumah');

        function filterRumahTable() {
            const query = (searchInput ? searchInput.value.toLowerCase().trim() : '');
            const lingkungan = (filterLingkungan ? filterLingkungan.value : 'Semua');
            const status = (filterStatus ? filterStatus.value : 'Semua');

            let visibleCount = 0;

            tableRows.forEach(row => {
                const rowName = row.getAttribute('data-name') || '';
                const rowNik = row.getAttribute('data-nik') || '';
                const rowLingkungan = row.getAttribute('data-lingkungan') || '';
                const rowStatus = row.getAttribute('data-status') || '';
                const rowRtRw = (row.getAttribute('data-rt-rw') || '').toLowerCase();
                const matchesQuery = !query || rowName.includes(query) || rowNik.includes(query) || rowLingkungan.toLowerCase().includes(query) || rowRtRw.includes(query);
                const matchesLingkungan = (lingkungan === 'Semua') || (rowLingkungan === lingkungan);
                const matchesStatus = (status === 'Semua') || (rowStatus === status);

                if (matchesQuery && matchesLingkungan && matchesStatus) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            if (countVisible) countVisible.textContent = visibleCount;
            if (noResults) {
                if (visibleCount === 0) {
                    noResults.classList.remove('hidden');
                } else {
                    noResults.classList.add('hidden');
                }
            }
        }

        if (searchInput) searchInput.addEventListener('input', filterRumahTable);
        if (filterLingkungan) filterLingkungan.addEventListener('change', filterRumahTable);
        if (filterStatus) filterStatus.addEventListener('change', filterRumahTable);

        // CSV Export Logic
        const btnExportCsv = document.getElementById('btn-export-csv');
        if (btnExportCsv) {
            btnExportCsv.addEventListener('click', () => {
                window.location.href = "{{ route('data-rumah.export_csv') }}";
            });
        }

        // Delegated click listener untuk .btn-detail-rumah
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('.btn-detail-rumah');
            if (btn) {
                e.preventDefault();
                const row = btn.closest('.data-rumah-row');
                window.openDetailModalFromRow(row);
            }
        });

        // Modal detail close triggers
        const btnCloseModal = document.getElementById('btn-close-modal');
        const btnCloseModalFooter = document.getElementById('btn-close-modal-footer');
        const modalDetail = document.getElementById('modal-detail-rumah');
        const btnPrintModal = document.getElementById('btn-print-modal');

        if (btnCloseModal) btnCloseModal.addEventListener('click', window.closeDetailModal);
        if (btnCloseModalFooter) btnCloseModalFooter.addEventListener('click', window.closeDetailModal);
        if (modalDetail) {
            modalDetail.addEventListener('click', (e) => {
                if (e.target === modalDetail) window.closeDetailModal();
            });
        }
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modalDetail && !modalDetail.classList.contains('hidden')) {
                window.closeDetailModal();
            }
        });
        if (btnPrintModal) {
            btnPrintModal.addEventListener('click', () => {
                window.print();
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initBeranda);
    } else {
        initBeranda();
    }
</script>
@endsection
