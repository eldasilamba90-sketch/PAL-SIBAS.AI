@extends('layouts.app')

@section('title', 'Form Prediksi Bansos AI - PAL-SIBAS.AI Palanro')

@section('content')
<div class="relative min-h-screen w-full overflow-hidden bg-slate-50 py-8 text-slate-900 print:bg-white print:py-0">
    <!-- Ambient Blue Glows for Modern Civic AI Feel -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden print:hidden">
        <div class="absolute -top-32 left-1/4 h-[550px] w-[550px] rounded-full bg-blue-600/10 blur-[150px]"></div>
        <div class="absolute top-1/3 -right-24 h-[500px] w-[500px] rounded-full bg-blue-500/10 blur-[160px]"></div>
        <div class="absolute bottom-10 left-10 h-[500px] w-[500px] rounded-full bg-indigo-600/10 blur-[150px]"></div>
    </div>

    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 print:px-0 print:max-w-full">
        
        <!-- Breadcrumb Navigation -->
        <nav class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-4 print:hidden">
            <a href="{{ route('beranda') }}" class="hover:text-blue-900 transition-colors">Beranda</a>
            <span>&rsaquo;</span>
            <span class="text-slate-900 font-bold">Prediksi Bansos AI</span>
        </nav>

        <!-- Flash Alert Notification (Reusable Component) -->
        <div class="print:hidden">
            <x-flash-messages />
        </div>

        <!-- ========================================================================================= -->
        <!-- HEADER UTAMA & MODEL STATUS                                                              -->
        <!-- ========================================================================================= -->
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between mb-8 pb-6 border-b border-slate-200/90 print:hidden">
            <div>
                <div class="inline-flex items-center rounded-full border border-blue-700/80 bg-blue-900 px-3.5 py-1 text-xs font-bold text-white shadow-sm">
                    <span>PENILAIAN BANTUAN SOSIAL RUMAH - PAL-SIBAS.AI</span>
                </div>
                
                <h1 class="mt-2 text-2xl font-black text-slate-950 sm:text-3xl lg:text-4xl tracking-tight">
                    Penilaian &amp; Prediksi <span class="text-blue-900">Kelayakan Bansos Rumah</span>
                </h1>
                
                <p class="text-xs sm:text-sm text-slate-600 font-medium mt-1.5 max-w-2xl leading-relaxed">
                    Evaluasi objektif kelayakan calon penerima bansos (Beras CPP, BPNT, PKH) secara ilmiah berdasarkan 4 indikator fisik hunian riil di Kelurahan Palanro.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('data-rumah') }}" 
                   class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-bold text-slate-700 shadow-sm hover:bg-slate-50 hover:border-slate-300 transition-all">
                    <svg class="h-4 w-4 text-blue-900" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <span>Database Rumah Warga</span>
                </a>
                <a href="{{ url('/admin#prediksi') }}" 
                   class="inline-flex items-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 text-xs font-bold shadow-xs transition-all">
                    <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    <span>Panel Admin AI</span>
                </a>
            </div>
        </div>

        <!-- ========================================================================================= -->
        <!-- BANNER MODEL AKTIF                                                                        -->
        <!-- ========================================================================================= -->
        <!-- Header Info Penilaian Bantuan Sosial -->
        <div class="mb-6 rounded-2xl border border-blue-200/90 bg-gradient-to-r from-blue-900 via-blue-950 to-slate-900 p-4 sm:p-5 text-white shadow-md print:hidden">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-md bg-blue-700/80 px-2.5 py-0.5 text-[11px] font-bold text-blue-100 tracking-wide">
                            PENILAIAN BANSOS BERBASIS FOTO
                        </span>
                        <span class="rounded-md bg-emerald-500/20 text-emerald-200 border border-emerald-400/30 px-2.5 py-0.5 text-[10px] font-medium font-sans">
                            Verifikasi Foto: Otomatis
                        </span>
                        <span class="rounded-md bg-white/10 text-blue-100 border border-white/20 px-2.5 py-0.5 text-[10px] font-medium font-sans">
                            Standar Penilaian: Kelurahan Palanro
                        </span>
                    </div>
                    <p class="text-xs text-blue-200 font-medium">
                        Sistem memindai 1–4 foto fisik hunian Anda untuk mengevaluasi kelayakan bantuan sosial secara objektif, transparan, dan adil.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0 text-[11px] text-blue-200/90">
                    <div class="hidden">
                        <select id="p-vision-mode" class="sr-only">
                            <option value="auto" selected>Otomatis</option>
                        </select>
                    </div>
                    <div>
                        <span class="block text-[10px] uppercase tracking-wider text-blue-300">Input Foto</span>
                        <span class="font-bold text-white">1–4 Sisi Rumah</span>
                    </div>
                    <div class="border-l border-blue-700/60 pl-3">
                        <span class="block text-[10px] uppercase tracking-wider text-blue-300">Hasil Evaluasi</span>
                        <span class="font-bold text-white">Tingkat Desil 1–4+</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================================================================= -->
        <!-- BAR SIMULASI CEPAT KASUS WARGA PALANRO (DARI DATABASE ASLI)                               -->
        <!-- ========================================================================================= -->
        <div class="mb-8 rounded-2xl border border-slate-200/90 bg-white p-4 sm:p-5 shadow-sm print:hidden">
            <div class="flex flex-col gap-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                    <div class="flex items-center gap-2">
                        <span class="flex h-5 w-5 items-center justify-center rounded-md bg-blue-100 text-blue-900">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </span>
                        <span class="text-xs font-bold text-slate-800">Muat Cepat Sampel Warga dari Database:</span>
                    </div>
                    <span class="text-[11px] font-semibold text-slate-400 hidden sm:inline">Pilih profil untuk auto-fill parameter asesmen</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
                    @forelse($contohWarga as $index => $warga)
                        @php
                            $namaWarga = $warga->nama ?? $warga->nama_warga ?? 'Warga';
                            $lingkWarga = $warga->lingkungan ?? 'Palanro';
                            $skorWarga = (int)($warga->skor_ai ?? $warga->skor_kelayakan ?? 0);
                            $badgeColor = $skorWarga >= 75 ? 'rose' : ($skorWarga >= 50 ? 'amber' : ($skorWarga >= 25 ? 'blue' : 'emerald'));
                        @endphp
                        <button type="button" 
                                class="btn-sample-warga w-full flex flex-col items-start gap-1 rounded-xl border border-{{ $badgeColor }}-200 bg-{{ $badgeColor }}-50/60 hover:bg-{{ $badgeColor }}-100/80 p-2.5 text-left transition-all active:scale-95"
                                data-nama="{{ $namaWarga }}"
                                data-nik="{{ $warga->nik }}"
                                data-nokk="{{ $warga->no_kk ?? '' }}"
                                data-lingkungan="{{ $lingkWarga }}"
                                data-jiwa="{{ $warga->jumlah_jiwa ?? 4 }}"
                                data-dinding="{{ $warga->dinding_bobot ?? 30 }}"
                                data-lantai="{{ $warga->lantai_bobot ?? 30 }}"
                                data-ruang="{{ $warga->ruang_tamu_bobot ?? 25 }}"
                                data-listrik="{{ $warga->listrik_bobot ?? 15 }}"
                                data-catatan="{{ $warga->catatan ?? '' }}">
                            <div class="flex items-center justify-between w-full">
                                <span class="text-xs font-bold text-{{ $badgeColor }}-900 truncate">{{ $namaWarga }}</span>
                                <span class="rounded bg-{{ $badgeColor }}-200/80 px-1.5 py-0.5 text-[9px] font-mono font-bold text-{{ $badgeColor }}-900">
                                    {{ $skorWarga }}%
                                </span>
                            </div>
                            <span class="text-[10px] text-{{ $badgeColor }}-700 font-medium">Lingk. {{ $lingkWarga }}</span>
                        </button>
                    @empty
                        <div class="col-span-4 text-xs text-slate-500 italic">Belum ada data sampel warga di database.</div>
                    @endforelse

                    <button type="button" id="btn-p-preset-reset" 
                            class="w-full flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 px-3 py-2 text-xs font-bold text-slate-600 transition-all active:scale-95"
                            title="Reset Formulir">
                        <svg class="h-3.5 w-3.5 text-slate-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>Reset Form</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- ========================================================================================= -->
        <!-- ALUR WORKFLOW UTAMA (STEPPER INDIKATOR 4 TAHAP)                                            -->
        <!-- ========================================================================================= -->
        <div class="mb-8 grid grid-cols-2 md:grid-cols-4 gap-3 print:hidden">
            <div class="flex items-center gap-3 rounded-2xl border border-blue-200 bg-blue-50/80 p-3 shadow-xs">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-blue-900 text-white font-black text-xs">
                    01
                </span>
                <div class="min-w-0">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-blue-900">Tahap 1</span>
                    <span class="block text-xs font-bold text-slate-800 truncate">Identitas Kependudukan</span>
                </div>
            </div>

            <div class="flex items-center gap-3 rounded-2xl border border-blue-200 bg-blue-50/80 p-3 shadow-xs">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-blue-900 text-white font-black text-xs">
                    02
                </span>
                <div class="min-w-0">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-blue-900">Tahap 2</span>
                    <span class="block text-xs font-bold text-slate-800 truncate">Asesmen 4 Indikator</span>
                </div>
            </div>

            <div class="flex items-center gap-3 rounded-2xl border border-cyan-200 bg-cyan-50/80 p-3 shadow-xs">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-cyan-700 text-white font-black text-xs">
                    03
                </span>
                <div class="min-w-0">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-cyan-900">Tahap 3</span>
                    <span class="block text-xs font-bold text-slate-800 truncate">Evaluasi Skor Kelayakan</span>
                </div>
            </div>

            <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/80 p-3 shadow-xs">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-700 text-white font-black text-xs">
                    04
                </span>
                <div class="min-w-0">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-emerald-900">Tahap 4</span>
                    <span class="block text-xs font-bold text-slate-800 truncate">Keputusan &amp; Simpan</span>
                </div>
            </div>
        </div>

        <!-- ========================================================================================= -->
        <!-- MAIN FORM & CALCULATION GRID (2 KOLOM: FORM INPUT + PANEL HASIL PREDIKSI)                 -->
        <!-- ========================================================================================= -->
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 items-start print:hidden">
            
            <!-- KOLOM KIRI: FORM TAHAP 1 & TAHAP 2 (7 COL) -->
            <div class="lg:col-span-7 space-y-6">
                
                <!-- KARTU TAHAP 1: IDENTITAS KEPENDUDUKAN -->
                <div class="rounded-3xl border border-slate-200/90 bg-white p-6 sm:p-7 shadow-sm">
                    <div class="mb-5 flex items-center justify-between border-b border-slate-100 pb-3">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-blue-900 text-white text-xs font-bold">
                                01
                            </span>
                            <div>
                                <h2 class="text-sm sm:text-base font-bold text-slate-900">Identitas Calon Penerima Bantuan</h2>
                                <p class="text-[11px] text-slate-500">Data kepala keluarga yang diverifikasi di wilayah Palanro</p>
                            </div>
                        </div>
                        <span class="rounded-full bg-slate-100 border border-slate-200 text-slate-700 px-2.5 py-0.5 text-[10px] font-bold">
                            Data Administrasi
                        </span>
                    </div>

                    @if(!empty($userProfile['is_logged_in']))
                        <div class="mb-4 flex items-center justify-between gap-3 rounded-2xl bg-blue-50/80 border border-blue-200/90 p-3 text-xs text-blue-950">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-900 text-white font-bold text-[10px]">
                                    ✓
                                </span>
                                <div>
                                    <span class="font-bold">Terhubung Akun Login:</span> {{ $userProfile['nama'] }}
                                    <span class="text-blue-700 text-[11px]">({{ ucfirst($userProfile['role'] ?? 'Warga') }})</span>
                                </div>
                            </div>
                            <span class="rounded-lg bg-blue-900 text-white px-2 py-0.5 text-[10px] font-semibold font-mono">
                                Data Profil Aktif
                            </span>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                        <div>
                            <label for="p-nama" class="block text-xs font-bold text-slate-700">Nama Lengkap Kepala Keluarga <span class="text-rose-500">*</span></label>
                            <input type="text" id="p-nama" value="{{ old('nama_warga', (($userProfile['role'] ?? '') === 'admin') ? '' : ($userProfile['nama'] ?? '')) }}" placeholder="Masukkan Nama Lengkap Kepala Keluarga" 
                                   class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs text-slate-900 font-semibold placeholder-slate-400 focus:border-blue-600 focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-500/30 transition-all">
                        </div>

                        <div>
                            <label for="p-nik" class="block text-xs font-bold text-slate-700">Nomor Induk Kependudukan (NIK) <span class="text-rose-500">*</span></label>
                            <input type="text" id="p-nik" value="{{ old('nik', $userProfile['nik'] ?? '') }}" placeholder="16 digit NIK sesuai KTP" maxlength="16"
                                   class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs text-slate-900 font-mono font-semibold placeholder-slate-400 focus:border-blue-600 focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-500/30 transition-all">
                        </div>

                        <div>
                            <label for="p-nokk" class="block text-xs font-bold text-slate-700">Nomor Kartu Keluarga (No. KK)</label>
                            <input type="text" id="p-nokk" value="{{ old('no_kk', $userProfile['no_kk'] ?? '') }}" placeholder="16 digit No KK (Opsional)" maxlength="16"
                                   class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs text-slate-900 font-mono font-semibold placeholder-slate-400 focus:border-blue-600 focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-500/30 transition-all">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="p-rw" class="block text-xs font-bold text-slate-700">Rukun Warga (RW) <span class="text-rose-500">*</span></label>
                                <select id="p-rw" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs text-slate-900 font-mono font-bold focus:border-blue-600 focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-500/30 transition-all">
                                    <option value="01">RW 01</option>
                                    <option value="02">RW 02</option>
                                    <option value="03">RW 03</option>
                                    <option value="04">RW 04</option>
                                </select>
                                <input type="hidden" id="p-lingkungan" name="lingkungan" value="RW 01">
                            </div>
                            <div>
                                <label for="p-rt" class="block text-xs font-bold text-slate-700">Rukun Tetangga (RT) <span class="text-rose-500">*</span></label>
                                <select id="p-rt" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs text-slate-900 font-mono font-bold focus:border-blue-600 focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-500/30 transition-all">
                            <option value="01">RT 01</option>
                            <option value="02">RT 02</option>
                            <option value="03">RT 03</option>
                            <option value="04">RT 04</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="p-jiwa" class="block text-xs font-bold text-slate-700">Jumlah Tanggungan Keluarga</label>
                            <div class="relative mt-1.5">
                                <input type="number" id="p-jiwa" value="{{ old('jumlah_jiwa', $userProfile['jumlah_jiwa'] ?: 4) }}" min="1" max="15"
                                       class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs text-slate-900 font-semibold focus:border-blue-600 focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-500/30 transition-all">
                                <span class="absolute right-3 top-2.5 text-xs text-slate-400 font-medium">Jiwa</span>
                            </div>
                        </div>

                        <div>
                            <label for="p-catatan" class="block text-xs font-bold text-slate-700">Catatan Kondisi / Lapangan</label>
                            <input type="text" id="p-catatan" value="" placeholder="Contoh: Kondisi atap bocor atau permohonan survei"
                                   class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs text-slate-900 font-medium placeholder-slate-400 focus:border-blue-600 focus:bg-white focus:outline-none focus:ring-1 focus:ring-blue-500/30 transition-all">
                        </div>
                    </div>
                </div>

                <!-- KARTU TAHAP 2: ASESMEN 4 INDIKATOR FISIK BANGUNAN (DATABASE KRITERIA_INDIKATOR) -->
                <div class="rounded-3xl border border-slate-200/90 bg-white p-6 sm:p-7 shadow-sm">
                    <div class="mb-5 flex items-center justify-between border-b border-slate-100 pb-3">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-blue-900 text-white text-xs font-bold">
                                02
                            </span>
                            <div>
                                <h2 class="text-sm sm:text-base font-bold text-slate-900">Asesmen 4 Indikator Fisik Hunian</h2>
                                <p class="text-[11px] text-slate-500">Terpilih otomatis dari pemindaian citra foto rumah — Pemilihan manual dinonaktifkan</p>
                            </div>
                        </div>
                        <span class="rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 px-2.5 py-0.5 text-[10px] font-bold">
                            Otomatis dari Citra Foto
                        </span>
                    </div>

                    <!-- KOTAK UNGGAH FOTO & SCANNER AI VISION TAHAP 02 -->
                    <div class="mb-5 rounded-2xl border-2 border-dashed border-blue-200 bg-gradient-to-b from-blue-50/60 to-slate-50/70 p-4 transition-all hover:border-blue-500">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-blue-900 text-white text-xs shadow-sm">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </span>
                                <div>
                                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Unggah Foto Fisik Hunian (Multi-Foto 1-4 Sisi Rumah)</h3>
                                    <p class="text-[11px] text-slate-500">Upload 1 s.d. 12 foto sisi rumah (maks. 3 foto per sisi: Depan, Samping Kiri, Samping Kanan, Belakang) untuk mengisi 4 indikator otomatis</p>
                                </div>
                            </div>
                            <span class="hidden sm:inline-flex rounded-md bg-emerald-100 text-emerald-800 border border-emerald-200 px-2.5 py-0.5 text-[10px] font-bold items-center">
                                Multi-Foto (Maks. 3/Sisi • 12 Foto)
                            </span>
                        </div>

                        <!-- Pilihan Posisi Sisi Rumah yang Diunggah -->
                        <div class="mt-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 rounded-xl border border-blue-200/80 bg-white/90 px-3 py-2">
                            <label for="p-tahap2-posisi-foto" class="text-[11px] font-bold text-slate-700 shrink-0">
                                Posisi Foto Rumah:
                            </label>
                            <select id="p-tahap2-posisi-foto" class="w-full sm:w-auto rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-[11px] font-semibold text-slate-800 focus:border-blue-600 focus:outline-none">
                                <option value="auto" selected>Otomatis (Sesuai Nama File / Urutan)</option>
                                <option value="depan">1. Tampak Depan Rumah</option>
                                <option value="samping_kiri">2. Samping Kiri Rumah</option>
                                <option value="samping_kanan">3. Samping Kanan Rumah</option>
                                <option value="belakang">4. Belakang Rumah</option>
                            </select>
                        </div>

                        <!-- Dropzone Box -->
                        <div id="p-tahap2-upload-box" class="relative group mt-3 rounded-xl border border-blue-200/80 bg-white p-4 text-center cursor-pointer hover:border-blue-600 hover:shadow-md transition-all">
                            <input type="file" id="p-tahap2-foto-input" accept="image/jpeg,image/png,image/webp,image/jpg" multiple class="hidden">
                            <input type="file" id="p-camera-fallback-input" accept="image/*" capture="environment" class="hidden">
                            
                            <!-- State 1: Placeholder Sebelum Foto Dipilih -->
                            <div id="p-tahap2-upload-placeholder" class="py-2 flex flex-col items-center justify-center">
                                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-50 text-blue-900 group-hover:scale-110 group-hover:bg-blue-900 group-hover:text-white transition-all shadow-sm mb-2">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <span class="text-xs font-bold text-slate-800">Klik atau Tarik Foto-Foto Rumah ke Sini</span>
                                <span class="text-[10px] text-slate-500 mt-0.5">Bisa pilih hingga 12 foto sekaligus (masing-masing maks. 3 foto: Depan, Samping Kiri, Samping Kanan, Belakang) — Format JPG, PNG, WEBP</span>

                                <div class="mt-3 flex flex-wrap items-center justify-center gap-2">
                                    <span class="inline-flex items-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50 px-3 py-1.5 text-[11px] font-bold text-blue-900">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                                        <span>Pilih dari Galeri</span>
                                    </span>
                                    <button type="button" id="btn-p-tahap2-camera" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 px-3.5 py-1.5 text-[11px] font-bold text-white shadow-xs transition-all cursor-pointer active:scale-95">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                        <span>Buka Kamera</span>
                                    </button>
                                </div>
                            </div>

                            <!-- State 2: Preview Multi-Foto Grid & Status -->
                            <div id="p-tahap2-upload-preview-wrap" class="hidden text-left space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-slate-100">
                                    <div class="flex items-center gap-2">
                                        <span id="p-scan-status-text" class="text-xs font-bold text-slate-800">Foto Hunian Terverifikasi</span>
                                        <span id="p-foto-count-badge" class="rounded-md bg-blue-100 text-blue-900 px-2 py-0.5 text-[10px] font-bold">1 Foto</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button type="button" id="btn-p-tahap2-camera-add" class="text-[10px] font-bold text-emerald-700 hover:text-emerald-900 hover:underline flex items-center gap-1 cursor-pointer">
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            Kamera
                                        </button>
                                        <span class="text-slate-300">|</span>
                                        <button type="button" id="btn-p-tahap2-add-foto" class="text-[10px] font-bold text-blue-700 hover:text-blue-900 hover:underline flex items-center gap-1 cursor-pointer">
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                            Tambah Foto
                                        </button>
                                        <span class="text-slate-300">|</span>
                                        <button type="button" id="btn-p-tahap2-remove-foto" class="text-[10px] font-bold text-rose-600 hover:text-rose-800 hover:underline cursor-pointer">
                                            Hapus Semua
                                        </button>
                                    </div>
                                </div>

                                <!-- Grid Thumbnail Foto -->
                                <div id="p-tahap2-thumbnails-grid" class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                    <!-- Dynamic thumbnails rendered by JS -->
                                </div>
                            </div>
                        </div>

                        <!-- Info Banner di Bawah Dropzone -->
                        <div class="mt-3 flex items-center justify-between rounded-xl bg-blue-100/60 border border-blue-200 px-3 py-2 text-[11px]">
                            <div class="flex items-center gap-1.5 text-blue-950 font-medium">
                                <svg class="h-4 w-4 text-blue-800 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span id="p-tahap2-auto-status-text">Status Otomatisasi: <b class="text-blue-900">Indikator Fisik Hunian</b> terisi otomatis sesuai posisi foto yang dipilih.</span>
                            </div>
                            <span id="p-tahap2-auto-status-badge" class="font-bold text-emerald-900 bg-emerald-100/90 border border-emerald-300 px-2 py-0.5 rounded-md text-[10px]">
                                4 Indikator Otomatis
                            </span>
                        </div>

                        <!-- Banner Peringatan Jika Bukan Foto Rumah -->
                        <div id="p-tahap2-warning-banner" class="hidden mt-3 rounded-xl bg-rose-50 border border-rose-300 p-3 text-xs text-rose-900 flex items-start gap-2.5 transition-all">
                            <svg class="h-5 w-5 shrink-0 text-rose-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <div class="flex-1">
                                <span class="font-bold text-rose-950 block">Peringatan: Berkas Bukan Foto Fisik Rumah!</span>
                                <span id="p-tahap2-warning-text" class="text-[11px] text-rose-800 leading-relaxed block mt-0.5">
                                    Berkas yang dimasukkan tidak terdeteksi sebagai foto fisik dinding, lantai, atau ruangan rumah warga. Pengisian otomatis dibatalkan.
                                </span>
                            </div>
                        </div>
                    </div>

                    @php
                        $prediksiInputs = [
                            'Kondisi Depan Rumah' => ['id' => 'p-dinding', 'tag' => 'tag-ai-dinding', 'sub' => 'Tampak depan fasad rumah & pintu utama', 'num' => 1],
                            'Kondisi Samping Kiri' => ['id' => 'p-lantai', 'tag' => 'tag-ai-lantai', 'sub' => 'Penutupan dinding samping kiri hunian', 'num' => 2],
                            'Kondisi Samping Kanan' => ['id' => 'p-ruang-tamu', 'tag' => 'tag-ai-ruang', 'sub' => 'Struktur & kerapatan dinding samping kanan', 'num' => 3],
                            'Kondisi Belakang Rumah' => ['id' => 'p-listrik', 'tag' => 'tag-ai-listrik', 'sub' => 'Penutupan dinding belakang hunian', 'num' => 4],
                        ];
                    @endphp
                    <div class="space-y-4">
                        @foreach($prediksiInputs as $indName => $cfg)
                            @php
                                $subList = $kriteriaGrouped[$indName] ?? collect([]);
                                $maxP = (int)($subList->max('bobot_poin') ?? 25);
                            @endphp
                            <div class="rounded-2xl border border-slate-200/90 bg-slate-50/60 p-4 transition-all hover:border-blue-300">
                                <div class="flex items-center justify-between gap-3 mb-2">
                                    <div class="flex items-center gap-2">
                                        <span class="flex h-6 w-6 items-center justify-center rounded-md bg-blue-900 text-white text-[11px] font-bold">
                                            {{ $cfg['num'] }}
                                        </span>
                                        <div>
                                            <label for="{{ $cfg['id'] }}" class="text-xs font-bold text-slate-900">{{ $indName }}</label>
                                            <p class="text-[10px] text-slate-500">{{ $cfg['sub'] }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-slate-500 bg-slate-100 border border-slate-200 px-2 py-0.5 rounded-md">
                                            <svg class="h-3 w-3 text-slate-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                                            Otomatis Foto
                                        </span>
                                    </div>
                                </div>
                                
                                @php
                                $selectedVal = null;
                                if (!empty($userProfile['existing_prediksi'])) {
                                    $pKey = match($indName) {
                                        'Kondisi Depan Rumah', 'Kondisi Tampak Depan' => 'x1_dinding',
                                        'Kondisi Samping Kiri' => 'x2_lantai',
                                        'Kondisi Samping Kanan' => 'x3_ruang_tamu',
                                        'Kondisi Belakang Rumah' => 'x4_listrik',
                                        default => null,
                                    };
                                    if ($pKey && isset($userProfile['existing_prediksi']->$pKey)) {
                                        $selectedVal = (float)$userProfile['existing_prediksi']->$pKey;
                                    }
                                } elseif (!empty($userProfile['existing_rumah'])) {
                                    $rKey = match($indName) {
                                        'Kondisi Depan Rumah', 'Kondisi Tampak Depan' => 'dinding_bobot',
                                        'Kondisi Samping Kiri' => 'lantai_bobot',
                                        'Kondisi Samping Kanan' => 'ruang_tamu_bobot',
                                        'Kondisi Belakang Rumah' => 'listrik_bobot',
                                        default => null,
                                    };
                                    if ($rKey && isset($userProfile['existing_rumah']->$rKey)) {
                                        $selectedVal = (float)$userProfile['existing_rumah']->$rKey;
                                    }
                                }
                            @endphp
                            <div class="relative select-auto-wrapper cursor-pointer" onclick="window.notifySelectLocked(event)" title="Indikator fisik hunian terpilih otomatis dari foto yang diunggah. Silakan unggah foto rumah di atas.">
                                <select id="{{ $cfg['id'] }}" 
                                        tabindex="-1"
                                        class="p-calc-input w-full rounded-xl border border-slate-200 bg-slate-100/70 px-3.5 py-2.5 text-xs text-slate-700 font-semibold pointer-events-none cursor-not-allowed select-none focus:outline-none transition-all">
                                    <option value="" disabled {{ $selectedVal === null ? 'selected' : '' }}>-- Terpilih Otomatis Berdasarkan Analisis Foto Rumah --</option>
                                    @foreach($subList as $item)
                                        <option value="{{ (float)$item->bobot_poin }}" 
                                                data-label="{{ $item->sub_kondisi }}"
                                                {{ $selectedVal !== null && (float)$item->bobot_poin == $selectedVal ? 'selected' : '' }}>
                                            {{ $item->sub_kondisi }} (+{{ (int)$item->bobot_poin }} Poin)
                                        </option>
                                    @endforeach
                                    @if($subList->isEmpty())
                                        <option value="25" data-label="Rusak Berat">Rusak Berat (+25 Poin)</option>
                                        <option value="15" data-label="Rusak Sedang">Rusak Sedang (+15 Poin)</option>
                                        <option value="10" data-label="Rusak Ringan">Rusak Ringan (+10 Poin)</option>
                                        <option value="0" data-label="Kokoh / Baik">Kokoh / Baik (+0 Poin)</option>
                                    @endif
                                </select>
                            </div>
                            <div class="mt-2">
                                <span id="{{ $cfg['tag'] }}" class="hidden items-center rounded-md bg-emerald-50 border border-emerald-300 text-emerald-800 px-2.5 py-0.5 text-[10px] font-bold"></span>
                            </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Informasi Panduan Penilaian -->
                    <div class="mt-5 rounded-2xl border border-blue-100 bg-blue-50/70 p-3.5 text-xs text-slate-700 flex items-start gap-2.5">
                        <svg class="h-4 w-4 shrink-0 text-blue-900 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="leading-relaxed text-[11px]">
                            <span class="font-bold text-blue-900">Ketentuan Asesmen:</span> Penilaian prioritas bantuan difokuskan pada rumah panggung kayu atau dinding papan semi-permanen. Rumah batu atau bertembok beton permanen diklasifikasikan sebagai <strong>Hunian Mandiri (Desil 4+ / Tidak Layak Bantuan)</strong>.
                        </p>
                    </div>
                </div>

            </div>

            <!-- ========================================================================================= -->
            <!-- KOLOM KANAN: TAHAP 3 & TAHAP 4 (KOMPUTASI REGRESI LINEAR & HASIL KEPUTUSAN) (5 COL)       -->
            <!-- ========================================================================================= -->
            <div class="lg:col-span-5 space-y-6 lg:sticky lg:top-24 print:static print:w-full">
                
                <!-- KARTU HASIL PREDIKSI REAL-TIME -->
                <div class="rounded-3xl border border-slate-200/90 bg-white p-6 sm:p-7 shadow-sm relative overflow-hidden">
                    
                    <!-- Decorative Top Accent Line -->
                    <div class="absolute top-0 left-0 right-0 h-1.5 bg-blue-900"></div>

                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div>
                            <span class="text-[10px] font-black uppercase tracking-wider text-blue-900">Hasil Evaluasi Kelayakan</span>
                            <h3 class="text-base font-black text-slate-900">Skor Kelayakan &amp; Rekomendasi</h3>
                        </div>
                        <div class="flex items-center rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700">
                            <span>Live Reaktif</span>
                        </div>
                    </div>

                    <!-- TAMPILAN SKOR UTAMA -->
                    <div class="my-5 text-center rounded-2xl border border-slate-200 bg-slate-50/80 p-5">
                        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Skor Kerentanan Hunian</span>
                        
                        <div class="mt-1 flex items-baseline justify-center gap-1">
                            <span id="p-score-number" class="font-mono text-5xl sm:text-6xl font-black text-slate-400 transition-all">
                                0
                            </span>
                            <span class="text-xs font-bold text-slate-500">/ 100</span>
                        </div>

                        <!-- Progress Bar Dinamis -->
                        <div class="mt-3.5 h-3 w-full overflow-hidden rounded-full bg-slate-200 p-0.5 border border-slate-300">
                            <div id="p-score-bar" 
                                 class="h-full rounded-full bg-slate-300 transition-all duration-300"
                                 style="width: 0%;"></div>
                        </div>

                        <div id="p-score-label" class="mt-2 text-xs font-semibold text-slate-500">
                            Status: Menunggu Pemindaian Foto atau Input 4 Indikator
                        </div>
                    </div>

                    <!-- KARTU STATUS KEPUTUSAN REKOMENDASI -->
                    <div id="p-status-card" class="rounded-2xl border border-slate-200 bg-slate-50/90 p-4 transition-all">
                        <div class="flex items-start gap-3">
                            <div id="p-status-icon" class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-400 text-white shadow-xs">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="flex-1">
                                <span class="text-[9px] font-bold uppercase tracking-wider text-slate-500">Klasifikasi Bantuan Sosial</span>
                                <h4 id="p-status-title" class="text-sm sm:text-base font-bold text-slate-700 mt-0.5 leading-snug">
                                    STANDBY: SILAKAN LAKUKAN ASESMEN
                                </h4>
                                <p id="p-status-desc" class="text-[11px] text-slate-500 font-normal mt-1 leading-relaxed">
                                    Pilih kondisi fisik 4 sisi rumah warga atau unggah foto rumah untuk memulai evaluasi kelayakan bansos AI.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- REKOMENDASI SKEMA BANTUAN -->
                    <div class="mt-4 space-y-2">
                        <span class="text-[11px] font-bold text-slate-700">Rekomendasi Paket Bantuan Terpilih:</span>
                        
                        <div class="grid grid-cols-1 gap-1.5">
                            <div id="p-badge-pkh" class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-100/70 px-3 py-1.5 text-xs font-semibold text-slate-400 opacity-40">
                                <span>Program Keluarga Harapan (PKH)</span>
                                <span class="font-mono text-[10px] text-slate-400">Bansos Bersyarat</span>
                            </div>

                            <div id="p-badge-bpnt" class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-100/70 px-3 py-1.5 text-xs font-semibold text-slate-400 opacity-40">
                                <span>Bansos Sembako / BPNT Kemensos</span>
                                <span class="font-mono text-[10px] text-slate-400">Rp 200.000/Bln</span>
                            </div>

                            <div id="p-badge-rtlh" class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-100/70 px-3 py-1.5 text-xs font-semibold text-slate-400 opacity-40">
                                <span>Bantuan Pangan Beras CPP</span>
                                <span class="font-mono text-[10px] text-slate-400">10 Kg / Bln</span>
                            </div>
                        </div>
                    </div>

                    <!-- UNGGAH FOTO BUKTI FISIK HUNIAN -->
                    <div class="mt-4 border-t border-slate-100 pt-3.5 print:hidden">
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="text-[11px] font-bold text-slate-800 flex items-center gap-1.5">
                                <svg class="h-4 w-4 text-blue-900" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>Unggah Foto Bukti Fisik Hunian</span>
                            </label>
                            <span class="text-[9px] text-slate-400 font-semibold">JPG, PNG, WEBP (Maks 10MB)</span>
                        </div>

                        <!-- Upload Area / Box -->
                        <div id="p-upload-box" class="relative rounded-2xl border-2 border-dashed border-slate-200 hover:border-blue-500 bg-slate-50/70 hover:bg-blue-50/30 p-3 text-center transition-all cursor-pointer">
                            <input type="file" id="p-foto-analisa" name="foto_analisa" accept="image/jpeg,image/png,image/webp,image/jpg" multiple class="hidden">
                            
                            <!-- Initial Placeholder -->
                            <div id="p-upload-placeholder" class="flex flex-col items-center justify-center py-1.5">
                                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-blue-100 text-blue-900 mb-1">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </span>
                                <span class="text-xs font-bold text-slate-700">Pilih atau Seret Foto Rumah Warga</span>
                                <span class="text-[10px] text-slate-500 mt-0.5">Dokumentasi kondisi dinding, atap, atau lantai lapangan</span>
                                <button type="button" id="btn-p-kanan-camera" class="mt-2 inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 px-3 py-1.5 text-[11px] font-bold text-white shadow-xs transition-all cursor-pointer active:scale-95">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>Ambil dari Kamera</span>
                                </button>
                            </div>

                            <!-- Preview View (When Photo Selected) -->
                            <div id="p-upload-preview-wrap" class="hidden text-left">
                                <div class="relative w-full h-36 rounded-xl overflow-hidden border border-slate-200 bg-slate-100 shadow-inner">
                                    <img id="p-upload-preview-img" src="" alt="Pratinjau Foto Hunian" class="w-full h-full object-cover">
                                    <button type="button" id="btn-p-remove-foto" class="absolute top-2 right-2 z-20 flex h-6 w-6 items-center justify-center rounded-full bg-slate-900/80 text-white hover:bg-rose-600 transition-all shadow-sm" title="Hapus Foto">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                                <div class="flex items-center justify-between mt-1.5 px-0.5 text-[10px] text-slate-500">
                                    <span id="p-upload-name" class="font-bold text-slate-700 truncate max-w-[200px]">foto-rumah.jpg</span>
                                    <span id="p-upload-size" class="font-mono">0 KB</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TOMBOL AKSI: SIMPAN & CETAK -->
                    <div class="mt-5 space-y-2 border-t border-slate-100 pt-4 print:hidden">
                        <button type="button" id="btn-p-simpan" 
                                class="w-full flex items-center justify-center gap-2 rounded-xl bg-blue-900 hover:bg-blue-800 text-white px-4 py-3 text-xs font-bold uppercase tracking-wider shadow-md shadow-blue-900/20 transition-all active:scale-[0.98]">
                            <svg id="btn-p-simpan-spinner" class="hidden animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <svg id="btn-p-simpan-icon" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                            </svg>
                            <span id="btn-p-simpan-text">Simpan Prediksi</span>
                        </button>

                        <button type="button" id="btn-p-cetak" 
                                class="w-full flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2.5 text-xs font-bold text-slate-700 shadow-xs transition-all active:scale-[0.98]">
                            <svg class="h-4 w-4 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Unduh PDF</span>
                        </button>
                    </div>

                </div>

                <!-- KARTU RINCIAN STATUS 4 SISI HUNIAN (LIVE REAKTIF) -->
                <div class="rounded-3xl border border-slate-200/90 bg-white p-5 sm:p-6 shadow-sm relative overflow-hidden print:hidden">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-blue-50 text-blue-900">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </span>
                            <div>
                                <span class="text-[10px] font-black uppercase tracking-wider text-blue-900">Evaluasi Komponen Fisik</span>
                                <h4 class="text-xs sm:text-sm font-black text-slate-900">Rincian Status 4 Sisi Hunian</h4>
                            </div>
                        </div>
                        <span class="rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-[9px] font-bold text-emerald-800">
                            Live Reaktif
                        </span>
                    </div>

                    <!-- 4 Sisi Fisik Hunian -->
                    <div class="mt-4 space-y-2.5 text-xs text-slate-700">
                        <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-2.5 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="flex h-5 w-5 items-center justify-center rounded-md bg-blue-900 text-[10px] font-bold text-white">1</span>
                                <div>
                                    <span class="font-bold text-slate-800 block text-[11px]">Tampak Depan (Dinding)</span>
                                    <span id="agg-status-dinding" class="text-[10px] text-slate-600 font-medium">Belum Dinilai</span>
                                </div>
                            </div>
                            <span id="agg-badge-dinding" class="text-[10px] font-semibold text-slate-400">Standby</span>
                        </div>

                        <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-2.5 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="flex h-5 w-5 items-center justify-center rounded-md bg-blue-900 text-[10px] font-bold text-white">2</span>
                                <div>
                                    <span class="font-bold text-slate-800 block text-[11px]">Samping Kiri (Lantai)</span>
                                    <span id="agg-status-lantai" class="text-[10px] text-slate-600 font-medium">Belum Dinilai</span>
                                </div>
                            </div>
                            <span id="agg-badge-lantai" class="text-[10px] font-semibold text-slate-400">Standby</span>
                        </div>

                        <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-2.5 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="flex h-5 w-5 items-center justify-center rounded-md bg-blue-900 text-[10px] font-bold text-white">3</span>
                                <div>
                                    <span class="font-bold text-slate-800 block text-[11px]">Samping Kanan (Ruang Tamu)</span>
                                    <span id="agg-status-ruang" class="text-[10px] text-slate-600 font-medium">Belum Dinilai</span>
                                </div>
                            </div>
                            <span id="agg-badge-ruang" class="text-[10px] font-semibold text-slate-400">Standby</span>
                        </div>

                        <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-2.5 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="flex h-5 w-5 items-center justify-center rounded-md bg-blue-900 text-[10px] font-bold text-white">4</span>
                                <div>
                                    <span class="font-bold text-slate-800 block text-[11px]">Belakang Rumah (Kelistrikan)</span>
                                    <span id="agg-status-listrik" class="text-[10px] text-slate-600 font-medium">Belum Dinilai</span>
                                </div>
                            </div>
                            <span id="agg-badge-listrik" class="text-[10px] font-semibold text-slate-400">Standby</span>
                        </div>

                        <!-- Ringkasan Hasil live -->
                        <div class="mt-3 rounded-2xl border border-blue-100 bg-blue-50/50 p-3 flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-blue-900 block">Hasil Evaluasi Kelayakan</span>
                                <span id="agg-live-desil" class="text-xs font-bold text-slate-800">Menunggu Penilaian</span>
                            </div>
                            <div class="text-right">
                                <span class="text-[9px] font-bold uppercase tracking-wider text-slate-500 block">Skor Evaluasi</span>
                                <span id="agg-output-score" class="font-mono text-base font-black text-blue-900">0%</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <!-- ========================================================================================= -->
        <!-- DOKUMEN CETAK RESMI: BERITA ACARA EVALUASI KELAYAKAN BANSOS (HANYA MUNCUL SAAT PRINT)    -->
        <!-- ========================================================================================= -->
        <div id="dokumen-cetak-berita-acara" class="hidden print:flex print:flex-col print:justify-between print:min-h-[260mm] w-full max-w-4xl mx-auto bg-white p-6 text-slate-900 font-sans">
            <div>
                <!-- Kop Surat Resmi Pemerintah Kabupaten Barru - Kelurahan Palanro -->
                <div class="mb-4 border-b-[3px] border-slate-950 pb-0.5">
                    <div class="border-b border-slate-950 pb-1.5">
                        <div class="flex items-center justify-between gap-4">
                            <img src="{{ asset('images/logo-barru-original.png') }}" alt="Logo Kabupaten Barru" class="h-16 w-auto object-contain shrink-0">
                            <div class="flex-1 text-center leading-tight">
                                <p class="text-sm font-semibold uppercase tracking-[0.06em] text-slate-900">PEMERINTAH KABUPATEN BARRU</p>
                                <p class="text-sm font-semibold uppercase tracking-[0.06em] text-slate-900 mt-0.5">KECAMATAN MALLUSETASI</p>
                                <h2 class="text-lg font-black uppercase text-slate-950 tracking-wide mt-0.5">KELURAHAN PALANRO</h2>
                                <p class="text-[11px] text-slate-800 font-medium mt-0.5">Jl. Veteran No. 01 Palanro</p>
                            </div>
                            <div class="w-16 shrink-0"></div>
                        </div>
                        <div class="text-right text-[10px] font-bold text-slate-950 mt-0.5">Kode Pos : 90753</div>
                    </div>
                </div>

                <!-- Judul Dokumen Berita Acara Resmi -->
                <div class="text-center my-4">
                    <h1 class="text-sm font-black uppercase tracking-wider text-slate-900 underline">BERITA ACARA REKOMENDASI KELAYAKAN BANTUAN SOSIAL</h1>
                    <p class="text-[10px] text-slate-600 font-mono mt-1">
                        Nomor: 460/BA-PLR/{{ date('Ymd') }}/<span id="p-print-no-ba">001</span> &bull; Tanggal: {{ date('d F Y') }}
                    </p>
                </div>

                <p class="text-[11px] text-slate-700 leading-relaxed mb-3">
                    Pada hari ini, <strong>{{ date('d F Y') }}</strong>, telah dilakukan asesmen lapangan dan komputasi kelayakan bantuan sosial hunian di wilayah Kelurahan Palanro, Kecamatan Mallusetasi, Kabupaten Barru dengan rincian data sebagai berikut:
                </p>

                <!-- Tabel Parameter & Hasil Evaluasi -->
                <table class="w-full text-left border-collapse border border-slate-400 mb-4 text-[10px]">
                    <tbody>
                        <tr class="bg-slate-100 border-b border-slate-300">
                            <td colspan="4" class="p-1.5 font-bold uppercase text-slate-800">I. Identitas Calon Penerima Bantuan</td>
                        </tr>
                        <tr class="border-b border-slate-300">
                            <td class="p-1.5 font-bold bg-slate-50 w-1/4">Nama Kepala Keluarga</td>
                            <td class="p-1.5 w-1/4 font-bold" id="print-td-nama">{{ $userProfile['nama'] ?: '-' }}</td>
                            <td class="p-1.5 font-bold bg-slate-50 w-1/4">Wilayah Lingkungan</td>
                            <td class="p-1.5 w-1/4" id="print-td-lingkungan">Kelurahan Palanro (RT <span id="print-span-rt">01</span> / RW <span id="print-span-rw">01</span>)</td>
                        </tr>
                        <tr class="border-b border-slate-300">
                            <td class="p-1.5 font-bold bg-slate-50">NIK</td>
                            <td class="p-1.5 font-mono" id="print-td-nik">{{ $userProfile['nik'] ?: '-' }}</td>
                            <td class="p-1.5 font-bold bg-slate-50">Jumlah Tanggungan</td>
                            <td class="p-1.5" id="print-td-jiwa">{{ $userProfile['jumlah_jiwa'] ?: 4 }} Jiwa</td>
                        </tr>
                        <tr class="border-b border-slate-300">
                            <td class="p-1.5 font-bold bg-slate-50">Nomor Kartu Keluarga</td>
                            <td class="p-1.5 font-mono" id="print-td-nokk">{{ $userProfile['no_kk'] ?: '-' }}</td>
                            <td class="p-1.5 font-bold bg-slate-50">Catatan Lapangan</td>
                            <td class="p-1.5 italic" id="print-td-catatan">-</td>
                        </tr>

                        <tr class="bg-slate-100 border-b border-slate-300">
                            <td colspan="4" class="p-1.5 font-bold uppercase text-slate-800">II. Hasil Asesmen 4 Sisi Fisik Hunian</td>
                        </tr>
                        <tr class="border-b border-slate-300">
                            <td class="p-1.5 font-bold bg-slate-50">Kondisi Tampak Depan Rumah</td>
                            <td class="p-1.5" id="print-td-dinding">-</td>
                            <td class="p-1.5 font-bold bg-slate-50">Kondisi Samping Kiri Rumah</td>
                            <td class="p-1.5" id="print-td-lantai">-</td>
                        </tr>
                        <tr class="border-b border-slate-300">
                            <td class="p-1.5 font-bold bg-slate-50">Kondisi Samping Kanan Rumah</td>
                            <td class="p-1.5" id="print-td-ruang">-</td>
                            <td class="p-1.5 font-bold bg-slate-50">Kondisi Belakang Rumah</td>
                            <td class="p-1.5" id="print-td-listrik">-</td>
                        </tr>

                        <tr class="bg-slate-100 border-b border-slate-300">
                            <td colspan="4" class="p-1.5 font-bold uppercase text-slate-800">III. Hasil Evaluasi &amp; Rekomendasi Program Bansos</td>
                        </tr>
                        <tr class="bg-slate-50 border-b border-slate-400">
                            <td class="p-2 font-bold text-slate-900">Total Skor Kerentanan</td>
                            <td class="p-2 font-mono font-bold text-slate-900 text-xs" id="print-td-skor">-</td>
                            <td class="p-2 font-bold text-slate-900">Keputusan Rekomendasi</td>
                            <td class="p-2 font-bold text-slate-900" id="print-td-rekomendasi">-</td>
                        </tr>
                    </tbody>
                </table>

                <!-- Bukti Foto Print (Jika Diunggah) -->
                <div id="print-foto-container" class="hidden mb-4">
                    <span class="font-bold uppercase text-[9px] text-slate-700 block mb-1">Dokumentasi Bukti Fisik Hunian:</span>
                    <div class="inline-block border border-slate-300 rounded-lg p-1 bg-white">
                        <img id="print-foto-img" src="" class="max-h-36 max-w-xs object-cover rounded">
                    </div>
                </div>

                <!-- Blok Tanda Tangan Resmi -->
                <div class="grid grid-cols-2 gap-8 text-center mt-6 text-xs break-inside-avoid">
                    <div>
                        <p class="font-medium text-slate-600">Mengetahui &amp; Menyetujui,</p>
                        <p class="font-bold text-slate-900 mt-0.5">Kepala Keluarga / Calon Penerima</p>
                        <div class="h-16"></div>
                        <p class="font-bold text-slate-900 underline uppercase" id="p-print-sign-warga">( {{ $userProfile['nama'] ?: '............................................' }} )</p>
                        <p class="text-[10px] text-slate-500">NIK: <span id="p-print-sign-nik">{{ $userProfile['nik'] ?: '........................................' }}</span></p>
                    </div>
                    <div>
                        <p class="font-medium text-slate-600">Palanro, {{ date('d F Y') }}</p>
                        <p class="font-bold text-slate-900 mt-0.5">Lurah / Tim Verifikator Bansos</p>
                        <div class="h-16"></div>
                        <p class="font-bold text-slate-900 underline uppercase">( ............................................ )</p>
                        <p class="text-[10px] text-slate-500">NIP. ........................................</p>
                    </div>
                </div>
            </div>

            <!-- Footer Resmi Dokumen Cetak -->
            <div class="print-doc-footer mt-8 pt-2.5 border-t border-slate-400 flex items-center justify-between gap-4 text-[8.5px] text-slate-600 break-inside-avoid">
                <div>
                    <span class="font-bold text-slate-800">Pemerintah Kelurahan Palanro, Kec. Mallusetasi, Kab. Barru</span> &mdash;
                    Dokumen resmi hasil evaluasi kelayakan bantuan sosial melalui sistem PAL-SIBAS.AI.
                </div>
                <div class="font-mono text-right shrink-0">
                    Dicetak: {{ date('d/m/Y H:i') }} WITA &bull; Validasi Muskel
                </div>
            </div>
        </div>

    </div>

    <!-- ========================================================================================= -->
    <!-- TOAST NOTIFICATION                                                                        -->
    <!-- ========================================================================================= -->
    <div id="p-toast" class="fixed bottom-6 right-6 z-50 hidden max-w-md rounded-2xl border border-slate-200 bg-white p-4 text-slate-900 shadow-2xl transition-all print:hidden">
        <div class="flex items-start gap-3">
            <span id="p-toast-icon" class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-900 border border-blue-200">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>
            </span>
            <div>
                <h4 id="p-toast-title" class="text-xs font-bold text-slate-900">Hasil Penilaian Tersimpan</h4>
                <p id="p-toast-desc" class="text-[11px] text-slate-600 mt-0.5 leading-relaxed">Data rekomendasi berhasil diperbarui ke database Kelurahan Palanro.</p>
            </div>
        </div>
    </div>

    <!-- ========================================================================================= -->
    <!-- MODAL POPUP SUKSES SIMPAN KE DATABASE                                                     -->
    <!-- ========================================================================================= -->
    <div id="p-modal-sukses" class="fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-opacity print:hidden" style="display: none;">
        <div class="relative w-full max-w-lg rounded-3xl bg-white p-6 sm:p-7 shadow-2xl border border-slate-100 transform transition-all scale-100 animate-in fade-in zoom-in duration-200">
            <!-- Tombol Tutup -->
            <button type="button" id="btn-close-modal-sukses" class="absolute top-4 right-4 text-slate-400 hover:text-slate-700 h-8 w-8 rounded-full hover:bg-slate-100 flex items-center justify-center transition-all">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <!-- Icon & Header -->
            <div class="flex items-center gap-3.5 mb-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700 shadow-sm shrink-0">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <div>
                    <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">
                        Sinkronisasi Basis Data Berhasil
                    </span>
                    <h3 class="text-base sm:text-lg font-bold text-slate-900 mt-0.5">Prediksi AI Tersimpan di Database</h3>
                </div>
            </div>

            <!-- Detail Kartu Prediksi -->
            <div class="rounded-2xl border border-slate-200/90 bg-slate-50/70 p-4 space-y-2.5">
                <div class="flex items-center justify-between border-b border-slate-200/70 pb-2">
                    <span class="text-xs text-slate-500 font-medium">Nomor Registrasi / ID:</span>
                    <span id="modal-id-prediksi" class="text-xs font-mono font-bold text-blue-900 bg-blue-50 px-2 py-0.5 rounded border border-blue-200">-</span>
                </div>
                <div class="flex items-center justify-between border-b border-slate-200/70 pb-2">
                    <span class="text-xs text-slate-500 font-medium">Nama Penerima:</span>
                    <span id="modal-nama-warga" class="text-xs font-bold text-slate-800">-</span>
                </div>
                <div class="flex items-center justify-between border-b border-slate-200/70 pb-2">
                    <span class="text-xs text-slate-500 font-medium">NIK / Lingkungan:</span>
                    <span id="modal-nik-lingk" class="text-xs font-mono text-slate-700">-</span>
                </div>
                <div class="flex items-center justify-between border-b border-slate-200/70 pb-2">
                    <span class="text-xs text-slate-500 font-medium">Tingkat Kerentanan:</span>
                    <span id="modal-skor-ai" class="text-sm font-bold text-slate-900 font-mono">0%</span>
                </div>
                <div class="flex items-center justify-between pt-1">
                    <span class="text-xs text-slate-500 font-medium">Rekomendasi Bantuan:</span>
                    <span id="modal-rekomendasi" class="text-xs font-bold text-blue-900 bg-white px-2.5 py-1 rounded-lg border border-blue-200 shadow-sm">-</span>
                </div>
            </div>

            <p class="text-[11px] text-slate-500 mt-3 leading-relaxed">
                Data penilaian telah tersimpan resmi dan disinkronkan ke rekapitulasi data rumah warga untuk keperluan Musyawarah Kelurahan (Muskel).
            </p>

            <!-- Action Buttons -->
            <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <a href="{{ route('data-rumah') }}" class="flex items-center justify-center gap-2 rounded-xl bg-blue-900 hover:bg-blue-800 text-white px-4 py-2.5 text-xs font-bold transition-all shadow-sm">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Lihat di Data Rumah</span>
                </a>
                <button type="button" id="btn-modal-cetak" class="flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 px-4 py-2.5 text-xs font-bold transition-all">
                    <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak Berita Acara</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ========================================================================================= -->
    <!-- MODAL KAMERA LANGSUNG (WEBRTC / MOBILE CAMERA)                                            -->
    <!-- ========================================================================================= -->
    <div id="p-camera-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center p-3 sm:p-4 bg-slate-950/85 backdrop-blur-sm print:hidden">
        <div class="relative w-full max-w-lg rounded-3xl bg-slate-900 border border-slate-700/80 shadow-2xl overflow-hidden text-white">
            <div class="flex items-center justify-between px-4 py-3 border-b border-slate-800">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-600 text-white">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </span>
                    <div>
                        <h3 class="text-xs sm:text-sm font-bold text-white">Kamera Survei Fisik Rumah</h3>
                        <p class="text-[10px] text-slate-400">Arahkan kamera ke dinding, lantai, atau tampak rumah warga</p>
                    </div>
                </div>
                <button type="button" id="btn-p-camera-close" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white transition-colors cursor-pointer" title="Tutup Kamera">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="relative bg-black aspect-[4/3] w-full overflow-hidden flex items-center justify-center">
                <video id="p-camera-video" autoplay playsinline muted class="h-full w-full object-cover"></video>
                <canvas id="p-camera-canvas" class="hidden"></canvas>
                <div class="pointer-events-none absolute inset-4 border border-dashed border-cyan-400/40 rounded-2xl"></div>
                <div id="p-camera-loading" class="absolute inset-0 flex flex-col items-center justify-center bg-slate-950/80 text-xs text-slate-300 gap-2">
                    <div class="h-6 w-6 animate-spin rounded-full border-2 border-emerald-400 border-t-transparent"></div>
                    <span>Mengakses kamera perangkat...</span>
                </div>
                <div id="p-camera-fallback-box" class="hidden absolute inset-0 flex flex-col items-center justify-center bg-slate-950/95 p-5 text-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-500/20 text-amber-400">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <p id="p-camera-error-msg" class="text-xs text-slate-200 leading-relaxed max-w-xs">
                        Izin kamera browser ditutup atau belum diizinkan. Gunakan kamera bawaan perangkat di bawah ini:
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-2">
                        <label for="p-camera-fallback-input" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 px-4 py-2 text-xs font-bold text-white cursor-pointer shadow-md transition-all active:scale-95">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Buka Kamera Bawaan</span>
                        </label>
                        <button type="button" id="btn-p-camera-retry" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-700 bg-slate-800 hover:bg-slate-700 px-3.5 py-2 text-xs font-semibold text-slate-200 cursor-pointer">
                            Coba Lagi
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between gap-2 px-4 py-3.5 bg-slate-900 border-t border-slate-800">
                <button type="button" id="btn-p-camera-switch" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-700 bg-slate-800 hover:bg-slate-700 px-3 py-2 text-xs font-semibold text-slate-200 transition-all cursor-pointer">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span class="hidden sm:inline">Putar Kamera</span>
                </button>
                <button type="button" id="btn-p-camera-capture" class="flex-1 inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 px-4 py-2.5 text-xs font-extrabold text-white shadow-lg shadow-emerald-900/40 transition-all active:scale-95 cursor-pointer">
                    <span class="h-3 w-3 rounded-full bg-white ring-2 ring-emerald-300"></span>
                    <span>Ambil Foto</span>
                </button>
                <button type="button" id="btn-p-camera-cancel" class="inline-flex items-center justify-center rounded-xl border border-slate-700 bg-slate-800 hover:bg-rose-900/60 hover:border-rose-700 px-3 py-2 text-xs font-semibold text-slate-300 hover:text-white transition-all cursor-pointer">
                    Batal
                </button>
            </div>
        </div>
    </div>

    <!-- ========================================================================================= -->
    <!-- MODAL VERIFIKASI & ANALISIS FOTO HUNIAN                                                    -->
    <!-- ========================================================================================= -->
    <div id="p-modal-scanning" class="fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-all print:hidden" style="display: none;">
        <div class="relative w-full max-w-lg rounded-3xl bg-white p-6 sm:p-7 shadow-2xl border border-slate-200 transform transition-all scale-100">
            
            <!-- Header Modal -->
            <div class="flex items-center gap-3.5 mb-5 pb-3.5 border-b border-slate-100">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-900 text-white shadow-sm shrink-0">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div>
                    <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-blue-900 bg-blue-50 px-2 py-0.5 rounded border border-blue-200">
                        Verifikasi Citra Hunian
                    </span>
                    <h3 class="text-base font-bold text-slate-900 mt-0.5">Analisis Fisik Rumah</h3>
                </div>
            </div>

            <!-- Loading State Saat Foto Diproses -->
            <div id="p-scan-steps-wrap" class="py-6 text-center space-y-3">
                <div class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-blue-50 text-blue-900">
                    <svg class="h-6 w-6 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                </div>
                <div>
                    <h4 id="p-scan-step-title" class="text-sm font-bold text-slate-900">Menganalisis foto kondisi fisik hunian...</h4>
                    <p class="text-xs text-slate-500 mt-1">Sistem sedang memverifikasi struktur fisik tampak depan, lantai, dan ruangan rumah warga.</p>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden border border-slate-200 mt-2">
                    <div id="p-scan-bar" class="bg-blue-900 h-2 rounded-full transition-all duration-300" style="width: 70%;"></div>
                </div>
            </div>

            <!-- Hasil Deteksi Selesai -->
            <div id="p-scan-result-card" class="hidden space-y-4">
                <div class="flex items-center gap-2 rounded-xl bg-emerald-50 border border-emerald-200 p-3 text-xs text-emerald-900 font-medium">
                    <svg class="h-5 w-5 text-emerald-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Foto hunian berhasil diverifikasi dan ke-4 indikator fisik teridentifikasi:</span>
                </div>

                <div class="grid grid-cols-2 gap-2.5 text-xs">
                    <div class="rounded-xl bg-slate-50 p-2.5 border border-slate-200">
                        <span class="text-slate-500 block text-[10px] font-medium">1. Kondisi Depan Rumah</span>
                        <span id="scan-res-dinding" class="font-bold text-slate-900 mt-0.5 block">-</span>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-2.5 border border-slate-200">
                        <span class="text-slate-500 block text-[10px] font-medium">2. Kondisi Samping Kiri</span>
                        <span id="scan-res-lantai" class="font-bold text-slate-900 mt-0.5 block">-</span>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-2.5 border border-slate-200">
                        <span class="text-slate-500 block text-[10px] font-medium">3. Kondisi Samping Kanan</span>
                        <span id="scan-res-ruang" class="font-bold text-slate-900 mt-0.5 block">-</span>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-2.5 border border-slate-200">
                        <span class="text-slate-500 block text-[10px] font-medium">4. Kondisi Belakang Rumah</span>
                        <span id="scan-res-listrik" class="font-bold text-slate-900 mt-0.5 block">-</span>
                    </div>
                </div>

                <button type="button" id="btn-apply-extraction" class="w-full flex items-center justify-center gap-2 rounded-xl bg-blue-900 hover:bg-blue-800 text-white px-4 py-2.5 text-xs font-bold transition-all shadow-sm">
                    <span>Terapkan ke Formulir Asesmen</span>
                </button>
            </div>

        </div>
    </div>

    <!-- ========================================================================================= -->
    <!-- MODAL POPUP PERINGATAN: BUKAN GAMBAR FISIK RUMAH                                          -->
    <!-- ========================================================================================= -->
    <div id="p-modal-warning" class="fixed inset-0 z-50 items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm transition-opacity print:hidden" style="display: none;">
        <div class="relative w-full max-w-md rounded-3xl bg-white p-6 sm:p-7 shadow-2xl border border-rose-200 transform transition-all scale-100 animate-in fade-in zoom-in duration-200">
            <!-- Close Button -->
            <button type="button" id="btn-close-modal-warning" class="absolute top-4 right-4 text-slate-400 hover:text-slate-700 h-8 w-8 rounded-full hover:bg-slate-100 flex items-center justify-center transition-all">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <!-- Icon & Header -->
            <div class="flex items-center gap-3.5 mb-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-100 text-rose-600 shadow-sm shrink-0">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-rose-700 bg-rose-50 px-2 py-0.5 rounded-md border border-rose-200">
                        Pemberitahuan Foto
                    </span>
                    <h3 class="text-base sm:text-lg font-bold text-slate-900 mt-0.5">Bukan Foto Fisik Rumah Warga</h3>
                </div>
            </div>

            <!-- Pesan Peringatan Detail -->
            <div class="rounded-2xl border border-rose-200 bg-rose-50/70 p-4 space-y-2.5">
                <p id="p-warning-reason" class="text-xs text-rose-950 font-semibold leading-relaxed">
                    Foto yang Anda masukkan terdeteksi bukan foto fisik bangunan rumah warga (terdeteksi gambar orang, wajah, karakter, atau objek lain).
                </p>
                <div class="pt-2 border-t border-rose-200/80 text-[11px] text-slate-700 space-y-1">
                    <p class="font-bold text-rose-900 flex items-center gap-1.5">
                        <svg class="h-4 w-4 shrink-0 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Panduan Foto Rumah yang Diterima:
                    </p>
                    <ul class="space-y-1.5 text-slate-600">
                        <li>Foto tampak fisik bangunan / dinding depan atau samping rumah warga.</li>
                        <li>Foto permukaan lantai atau sekat ruangan dalam rumah.</li>
                        <li>Pastikan bangunan rumah menjadi objek utama yang tampak jelas.</li>
                        <li><span class="text-rose-700 font-semibold">Hindari:</span> Foto orang/wajah/selfie, berkas KTP/KK/dokumen, gambar hewan, kendaraan, atau pemandangan tanpa bangunan rumah.</li>
                    </ul>
                </div>
            </div>

            <div class="mt-5">
                <button type="button" id="btn-modal-warning-ok" class="w-full flex items-center justify-center gap-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white px-4 py-3 text-xs font-bold transition-all shadow-md">
                    <span>Mengerti &amp; Unggah Ulang Foto</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================================================= -->
<!-- JAVASCRIPT MESIN INFERENSI REGRESI LINEAR OLS & AJAX SIMPAN                                  -->
<!-- ============================================================================================= -->
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Parameter Koefisien OLS Model Aktif dari Controller
    const b0 = {{ (float)$b0 }};
    const b1 = {{ (float)$b1 }};
    const b2 = {{ (float)$b2 }};
    const b3 = {{ (float)$b3 }};
    const b4 = {{ (float)$b4 }};

    // Input Elements
    const namaInput = document.getElementById('p-nama');
    const nikInput = document.getElementById('p-nik');
    const noKkInput = document.getElementById('p-nokk');
    const lingkInput = document.getElementById('p-lingkungan');
    const jiwaInput = document.getElementById('p-jiwa');
    const catatanInput = document.getElementById('p-catatan');

    const dindingSelect = document.getElementById('p-dinding');
    const lantaiSelect = document.getElementById('p-lantai');
    const ruangTamuSelect = document.getElementById('p-ruang-tamu');
    const listrikSelect = document.getElementById('p-listrik');

    [dindingSelect, lantaiSelect, ruangTamuSelect, listrikSelect].forEach(sel => {
        if (sel) {
            sel.addEventListener('change', () => calculateLinearRegression());
        }
    });

    // Display Elements
    const scoreNumber = document.getElementById('p-score-number');
    const scoreLabel = document.getElementById('p-score-label');
    const scoreBar = document.getElementById('p-score-bar');

    const statusCard = document.getElementById('p-status-card');
    const statusIcon = document.getElementById('p-status-icon');
    const statusTitle = document.getElementById('p-status-title');
    const statusDesc = document.getElementById('p-status-desc');

    const badgeRtlh = document.getElementById('p-badge-rtlh');
    const badgeBpnt = document.getElementById('p-badge-bpnt');
    const badgePkh = document.getElementById('p-badge-pkh');

    // Current calculation cache
    let currentCalculation = {
        x1: 0,
        x2: 0,
        x3: 0,
        x4: 0,
        rawY: 0,
        totalSkor: 0,
        statusKelayakan: 'Menunggu Asesmen',
        rekomendasi: 'Belum Ada Rekomendasi',
        color: 'slate',
        isAssessed: false
    };

    /**
     * Hitung Skor AI Penilaian Kelayakan Hunian
     */
    function calculateLinearRegression() {
        const v1 = dindingSelect ? dindingSelect.value : '';
        const v2 = lantaiSelect ? lantaiSelect.value : '';
        const v3 = ruangTamuSelect ? ruangTamuSelect.value : '';
        const v4 = listrikSelect ? listrikSelect.value : '';

        const hasAnySelection = (v1 !== '' || v2 !== '' || v3 !== '' || v4 !== '' || currentFotoFile !== null);

        // Referensi elemen kartu rincian status 4 sisi hunian (live)
        const aggStatusDinding = document.getElementById('agg-status-dinding');
        const aggStatusLantai = document.getElementById('agg-status-lantai');
        const aggStatusRuang = document.getElementById('agg-status-ruang');
        const aggStatusListrik = document.getElementById('agg-status-listrik');
        const aggBadgeDinding = document.getElementById('agg-badge-dinding');
        const aggBadgeLantai = document.getElementById('agg-badge-lantai');
        const aggBadgeRuang = document.getElementById('agg-badge-ruang');
        const aggBadgeListrik = document.getElementById('agg-badge-listrik');
        const aggLiveDesil = document.getElementById('agg-live-desil');
        const aggOutputScore = document.getElementById('agg-output-score');

        // Jika belum ada satupun yang dinilai (Standby Mode)
        if (!hasAnySelection) {
            if (scoreNumber) {
                scoreNumber.textContent = '0';
                scoreNumber.className = "font-mono text-5xl sm:text-6xl font-black text-slate-400 transition-all";
            }
            if (scoreBar) {
                scoreBar.style.width = '0%';
                scoreBar.className = "h-full rounded-full bg-slate-300 transition-all duration-300";
            }
            if (scoreLabel) {
                scoreLabel.textContent = "Status: Menunggu Pemindaian Foto atau Input 4 Indikator";
                scoreLabel.className = "mt-2 text-xs font-semibold text-slate-500";
            }
            if (statusCard) statusCard.className = "rounded-2xl border border-slate-200 bg-slate-50/90 p-4 transition-all";
            if (statusIcon) {
                statusIcon.className = "flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-400 text-white shadow-xs";
                statusIcon.innerHTML = '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>';
            }
            if (statusTitle) {
                statusTitle.textContent = "STANDBY: SILAKAN LAKUKAN ASESMEN";
                statusTitle.className = "text-sm sm:text-base font-bold text-slate-700 mt-0.5 leading-snug";
            }
            if (statusDesc) {
                statusDesc.textContent = "Pilih kondisi fisik 4 sisi hunian warga atau unggah foto rumah untuk memulai evaluasi kelayakan bansos AI.";
                statusDesc.className = "text-[11px] text-slate-500 font-normal mt-1 leading-relaxed";
            }

            // Badges Dimmed
            if (badgeRtlh) badgeRtlh.className = "flex items-center justify-between rounded-xl border border-slate-200 bg-slate-100/70 px-3 py-1.5 text-xs font-semibold text-slate-400 opacity-40";
            if (badgeBpnt) badgeBpnt.className = "flex items-center justify-between rounded-xl border border-slate-200 bg-slate-100/70 px-3 py-1.5 text-xs font-semibold text-slate-400 opacity-40";
            if (badgePkh) badgePkh.className = "flex items-center justify-between rounded-xl border border-slate-200 bg-slate-100/70 px-3 py-1.5 text-xs font-semibold text-slate-400 opacity-40";

            if (aggStatusDinding) aggStatusDinding.textContent = 'Belum Dinilai';
            if (aggStatusLantai) aggStatusLantai.textContent = 'Belum Dinilai';
            if (aggStatusRuang) aggStatusRuang.textContent = 'Belum Dinilai';
            if (aggStatusListrik) aggStatusListrik.textContent = 'Belum Dinilai';
            if (aggBadgeDinding) aggBadgeDinding.textContent = 'Standby';
            if (aggBadgeLantai) aggBadgeLantai.textContent = 'Standby';
            if (aggBadgeRuang) aggBadgeRuang.textContent = 'Standby';
            if (aggBadgeListrik) aggBadgeListrik.textContent = 'Standby';
            if (aggLiveDesil) aggLiveDesil.textContent = 'Menunggu Penilaian';
            if (aggOutputScore) aggOutputScore.textContent = '0%';

            currentCalculation = {
                x1: 0, x2: 0, x3: 0, x4: 0,
                rawY: 0,
                totalSkor: 0,
                statusKelayakan: 'Menunggu Asesmen',
                rekomendasi: 'Belum Ada Rekomendasi',
                color: 'slate',
                isAssessed: false
            };

            updatePrintData();
            return;
        }

        const filledSides = [v1, v2, v3, v4].filter(v => v !== '').length;
        const x1 = v1 !== '' ? (parseFloat(v1) || 0) : 0;
        const x2 = v2 !== '' ? (parseFloat(v2) || 0) : 0;
        const x3 = v3 !== '' ? (parseFloat(v3) || 0) : 0;
        const x4 = v4 !== '' ? (parseFloat(v4) || 0) : 0;

        // Perkalian bobot koefisien OLS pada sisi yang sudah dinilai
        const part1 = v1 !== '' ? (b1 * x1) : 0;
        const part2 = v2 !== '' ? (b2 * x2) : 0;
        const part3 = v3 !== '' ? (b3 * x3) : 0;
        const part4 = v4 !== '' ? (b4 * x4) : 0;

        const totalLinearSum = part1 + part2 + part3 + part4;
        const scaledLinearSum = filledSides > 0 ? totalLinearSum * (4 / filledSides) : 0;
        const rawY = b0 + scaledLinearSum;
        const clampedScore = Math.min(100, Math.max(0, Math.round(rawY * 100) / 100));
        const displayScore = Number.isInteger(clampedScore) ? String(clampedScore) : clampedScore.toFixed(2).replace(/\.?0+$/, '');

        // Update Score Displays
        if (scoreNumber) scoreNumber.textContent = displayScore;
        if (scoreBar) scoreBar.style.width = Math.round(clampedScore) + '%';

        // Update Rincian Status 4 Sisi Hunian (Live Reaktif)
        if (aggStatusDinding && dindingSelect) {
            const opt = dindingSelect.options[dindingSelect.selectedIndex];
            aggStatusDinding.textContent = opt && opt.value !== '' ? (opt.getAttribute('data-label') || opt.text) : 'Belum Dipilih';
            if (aggBadgeDinding) aggBadgeDinding.textContent = opt && opt.value !== '' ? 'Terisi' : 'Standby';
        }
        if (aggStatusLantai && lantaiSelect) {
            const opt = lantaiSelect.options[lantaiSelect.selectedIndex];
            aggStatusLantai.textContent = opt && opt.value !== '' ? (opt.getAttribute('data-label') || opt.text) : 'Belum Dipilih';
            if (aggBadgeLantai) aggBadgeLantai.textContent = opt && opt.value !== '' ? 'Terisi' : 'Standby';
        }
        if (aggStatusRuang && ruangTamuSelect) {
            const opt = ruangTamuSelect.options[ruangTamuSelect.selectedIndex];
            aggStatusRuang.textContent = opt && opt.value !== '' ? (opt.getAttribute('data-label') || opt.text) : 'Belum Dipilih';
            if (aggBadgeRuang) aggBadgeRuang.textContent = opt && opt.value !== '' ? 'Terisi' : 'Standby';
        }
        if (aggStatusListrik && listrikSelect) {
            const opt = listrikSelect.options[listrikSelect.selectedIndex];
            aggStatusListrik.textContent = opt && opt.value !== '' ? (opt.getAttribute('data-label') || opt.text) : 'Belum Dipilih';
            if (aggBadgeListrik) aggBadgeListrik.textContent = opt && opt.value !== '' ? 'Terisi' : 'Standby';
        }

        if (aggOutputScore) aggOutputScore.textContent = clampedScore + '%';

        // Decision Classification Matrix
        let statusKelayakan = '';
        let rekomendasi = '';
        let colorClass = '';

        if (clampedScore >= 75) {
            statusKelayakan = 'Layak Bantuan Sosial (Desil 1)';
            rekomendasi = 'DESIL 1: PROGRAM KELUARGA HARAPAN (PKH)';
            colorClass = 'rose';

            if (scoreNumber) scoreNumber.className = "font-mono text-5xl sm:text-6xl font-black text-rose-600 transition-all";
            if (scoreBar) scoreBar.className = "h-full rounded-full bg-rose-600 transition-all duration-300";
            if (scoreLabel) {
                scoreLabel.textContent = `Tingkat Kerentanan: SANGAT TINGGI / DESIL 1 (${clampedScore}%)`;
                scoreLabel.className = "mt-2 text-xs font-extrabold text-rose-700";
            }
            if (statusCard) statusCard.className = "rounded-2xl border border-rose-300 bg-rose-50/90 p-4 transition-all";
            if (statusIcon) {
                statusIcon.className = "flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-rose-600 text-white shadow-xs";
                statusIcon.innerHTML = '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>';
            }
            if (statusTitle) {
                statusTitle.textContent = rekomendasi;
                statusTitle.className = "text-sm sm:text-base font-black text-rose-900 mt-0.5 leading-snug";
            }
            if (statusDesc) {
                statusDesc.textContent = "Kondisi fisik 4 sisi rumah tergolong rusak berat/sangat rentan (Desil 1). Sangat direkomendasikan masuk kuota prioritas utama Bantuan Sosial Program Keluarga Harapan (Bansos PKH) Kemensos.";
                statusDesc.className = "text-[11px] text-rose-800/80 font-medium mt-1 leading-relaxed";
            }

            // Badges
            if (badgePkh) badgePkh.className = "flex items-center justify-between rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-900";
            if (badgeBpnt) badgeBpnt.className = "flex items-center justify-between rounded-xl border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-900";
            if (badgeRtlh) badgeRtlh.className = "flex items-center justify-between rounded-xl border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-900";

        } else if (clampedScore >= 50) {
            statusKelayakan = 'Layak Bantuan Sosial (Desil 2)';
            rekomendasi = 'DESIL 2: BANTUAN SOSIAL PANGAN (BPNT / SEMBAKO)';
            colorClass = 'amber';

            if (scoreNumber) scoreNumber.className = "font-mono text-5xl sm:text-6xl font-black text-amber-600 transition-all";
            if (scoreBar) scoreBar.className = "h-full rounded-full bg-amber-500 transition-all duration-300";
            if (scoreLabel) {
                scoreLabel.textContent = `Tingkat Kerentanan: SEDANG / DESIL 2 (${clampedScore}%)`;
                scoreLabel.className = "mt-2 text-xs font-extrabold text-amber-700";
            }
            if (statusCard) statusCard.className = "rounded-2xl border border-amber-300 bg-amber-50/90 p-4 transition-all";
            if (statusIcon) {
                statusIcon.className = "flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-amber-500 text-white shadow-xs";
                statusIcon.innerHTML = '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
            }
            if (statusTitle) {
                statusTitle.textContent = rekomendasi;
                statusTitle.className = "text-sm sm:text-base font-black text-amber-900 mt-0.5 leading-snug";
            }
            if (statusDesc) {
                statusDesc.textContent = "Kondisi rumah memiliki beberapa komponen fisik yang memerlukan perbaikan berkala (Desil 2). Direkomendasikan memperoleh paket Program Sembako (BPNT Kemensos) dan subsidi pangan.";
                statusDesc.className = "text-[11px] text-amber-800/80 font-medium mt-1 leading-relaxed";
            }

            // Badges
            if (badgePkh) badgePkh.className = "flex items-center justify-between rounded-xl border border-slate-200 bg-slate-100/70 px-3 py-1.5 text-xs font-semibold text-slate-400 opacity-60";
            if (badgeBpnt) badgeBpnt.className = "flex items-center justify-between rounded-xl border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-900";
            if (badgeRtlh) badgeRtlh.className = "flex items-center justify-between rounded-xl border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-900";

        } else if (clampedScore >= 25) {
            statusKelayakan = 'Layak Bantuan Sosial (Desil 3)';
            rekomendasi = 'DESIL 3: BANTUAN PANGAN BERAS CPP';
            colorClass = 'blue';

            if (scoreNumber) scoreNumber.className = "font-mono text-5xl sm:text-6xl font-black text-blue-600 transition-all";
            if (scoreBar) scoreBar.className = "h-full rounded-full bg-blue-600 transition-all duration-300";
            if (scoreLabel) {
                scoreLabel.textContent = `Tingkat Kerentanan: CUKUP / DESIL 3 (${clampedScore}%)`;
                scoreLabel.className = "mt-2 text-xs font-extrabold text-blue-700";
            }
            if (statusCard) statusCard.className = "rounded-2xl border border-blue-300 bg-blue-50/90 p-4 transition-all";
            if (statusIcon) {
                statusIcon.className = "flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-blue-600 text-white shadow-xs";
                statusIcon.innerHTML = '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
            }
            if (statusTitle) {
                statusTitle.textContent = rekomendasi;
                statusTitle.className = "text-sm sm:text-base font-black text-blue-900 mt-0.5 leading-snug";
            }
            if (statusDesc) {
                statusDesc.textContent = "Kondisi fisik bangunan dinilai dalam kategori rusak ringan/sederhana (Desil 3). Direkomendasikan menerima intervensi Bantuan Pangan Beras Cadangan Pangan Pemerintah (CPP 10 Kg/Bulan).";
                statusDesc.className = "text-[11px] text-blue-800/80 font-medium mt-1 leading-relaxed";
            }

            // Badges
            if (badgePkh) badgePkh.className = "flex items-center justify-between rounded-xl border border-slate-200 bg-slate-100/70 px-3 py-1.5 text-xs font-semibold text-slate-400 opacity-50";
            if (badgeBpnt) badgeBpnt.className = "flex items-center justify-between rounded-xl border border-slate-200 bg-slate-100/70 px-3 py-1.5 text-xs font-semibold text-slate-400 opacity-50";
            if (badgeRtlh) badgeRtlh.className = "flex items-center justify-between rounded-xl border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-900";

        } else {
            statusKelayakan = 'Mandiri / Desil 4+ (Tidak Layak)';
            rekomendasi = 'DESIL 4+: HUNIAN MANDIRI / LAYAK (NON-BANSOS)';
            colorClass = 'emerald';

            if (scoreNumber) scoreNumber.className = "font-mono text-5xl sm:text-6xl font-black text-emerald-600 transition-all";
            if (scoreBar) scoreBar.className = "h-full rounded-full bg-emerald-600 transition-all duration-300";
            if (scoreLabel) {
                scoreLabel.textContent = `Tingkat Kerentanan: RENDAH / DESIL 4+ (${clampedScore}%)`;
                scoreLabel.className = "mt-2 text-xs font-extrabold text-emerald-700";
            }
            if (statusCard) statusCard.className = "rounded-2xl border border-emerald-300 bg-emerald-50/90 p-4 transition-all";
            if (statusIcon) {
                statusIcon.className = "flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white shadow-xs";
                statusIcon.innerHTML = '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>';
            }
            if (statusTitle) {
                statusTitle.textContent = rekomendasi;
                statusTitle.className = "text-sm sm:text-base font-black text-emerald-900 mt-0.5 leading-snug";
            }
            if (statusDesc) {
                statusDesc.textContent = "Kondisi fisik 4 sisi hunian berada pada kategori aman dan layak huni (Desil 4+). Tidak direkomendasikan menerima intervensi bantuan sosial fisik.";
                statusDesc.className = "text-[11px] text-emerald-800/80 font-medium mt-1 leading-relaxed";
            }

            // Badges
            if (badgePkh) badgePkh.className = "flex items-center justify-between rounded-xl border border-slate-200 bg-slate-100/70 px-3 py-1.5 text-xs font-semibold text-slate-400 opacity-40";
            if (badgeBpnt) badgeBpnt.className = "flex items-center justify-between rounded-xl border border-slate-200 bg-slate-100/70 px-3 py-1.5 text-xs font-semibold text-slate-400 opacity-40";
            if (badgeRtlh) badgeRtlh.className = "flex items-center justify-between rounded-xl border border-slate-200 bg-slate-100/70 px-3 py-1.5 text-xs font-semibold text-slate-400 opacity-40";
        }

        if (aggLiveDesil) aggLiveDesil.textContent = rekomendasi;

        // Cache Current Computation
        currentCalculation = {
            x1, x2, x3, x4,
            rawY,
            totalSkor: clampedScore,
            statusKelayakan,
            rekomendasi,
            color: colorClass,
            isAssessed: true
        };

        try {
            sessionStorage.setItem('palsibas_last_eval', JSON.stringify({ v1, v2, v3, v4 }));
        } catch (e) {}

        updatePrintData();
    }

    /**
     * Update Data Cetak Berita Acara Resmi
     */
    function updatePrintData() {
        const nama = namaInput ? (namaInput.value.trim() || '-') : '-';
        const nik = nikInput ? (nikInput.value.trim() || '-') : '-';
        const lingk = lingkInput ? lingkInput.value : 'Palanro';
        const jiwa = jiwaInput ? jiwaInput.value : '4';

        const printNama = document.getElementById('print-td-nama');
        const printNik = document.getElementById('print-td-nik');
        const printLingk = document.getElementById('print-td-lingkungan');
        const printJiwa = document.getElementById('print-td-jiwa');
        const printNokk = document.getElementById('print-td-nokk');
        const printCatatan = document.getElementById('print-td-catatan');
        const noKk = noKkInput ? (noKkInput.value.trim() || '-') : '-';
        const catatan = catatanInput ? (catatanInput.value.trim() || 'Verifikasi survei fisik lapangan terverifikasi.') : '-';

        const printDinding = document.getElementById('print-td-dinding');
        const printLantai = document.getElementById('print-td-lantai');
        const printRuang = document.getElementById('print-td-ruang');
        const printListrik = document.getElementById('print-td-listrik');

        const printSkor = document.getElementById('print-td-skor');
        const printRekom = document.getElementById('print-td-rekomendasi');

        const signWarga = document.getElementById('p-print-sign-warga');
        const signNik = document.getElementById('p-print-sign-nik');

        if (printNama) printNama.textContent = nama;
        if (printNik) printNik.textContent = nik;
        if (printLingk) {
            const rtVal = document.getElementById('p-rt') ? document.getElementById('p-rt').value : '01';
            const rwVal = document.getElementById('p-rw') ? document.getElementById('p-rw').value : '01';
            printLingk.textContent = `${lingk} (RT ${rtVal} / RW ${rwVal})`;
        }
        if (printJiwa) printJiwa.textContent = jiwa + ' Jiwa';
        if (printNokk) printNokk.textContent = noKk;
        if (printCatatan) printCatatan.textContent = catatan;

        if (printDinding && dindingSelect) {
            const opt = dindingSelect.options[dindingSelect.selectedIndex];
            printDinding.textContent = opt && opt.value !== '' ? (opt.getAttribute('data-label') || opt.text) : '-';
        }
        if (printLantai && lantaiSelect) {
            const opt = lantaiSelect.options[lantaiSelect.selectedIndex];
            printLantai.textContent = opt && opt.value !== '' ? (opt.getAttribute('data-label') || opt.text) : '-';
        }
        if (printRuang && ruangTamuSelect) {
            const opt = ruangTamuSelect.options[ruangTamuSelect.selectedIndex];
            printRuang.textContent = opt && opt.value !== '' ? (opt.getAttribute('data-label') || opt.text) : '-';
        }
        if (printListrik && listrikSelect) {
            const opt = listrikSelect.options[listrikSelect.selectedIndex];
            printListrik.textContent = opt && opt.value !== '' ? (opt.getAttribute('data-label') || opt.text) : '-';
        }

        if (printSkor) printSkor.textContent = currentCalculation.isAssessed ? `${currentCalculation.totalSkor}%` : '-';
        if (printRekom) printRekom.textContent = currentCalculation.isAssessed ? currentCalculation.rekomendasi : '-';

        if (signWarga) signWarga.textContent = nama !== '-' ? `( ${nama} )` : '( ............................................ )';
        if (signNik) signNik.textContent = nik !== '-' ? nik : '........................................';
    }

    // Attach Listeners ke Select & Input
    document.querySelectorAll('.p-calc-input').forEach(sel => {
        sel.addEventListener('change', calculateLinearRegression);
    });

    [namaInput, nikInput, noKkInput, lingkInput, jiwaInput, catatanInput].forEach(inp => {
        if (inp) inp.addEventListener('input', updatePrintData);
    });

    // Helper Toast
    const toast = document.getElementById('p-toast');
    const toastTitle = document.getElementById('p-toast-title');
    const toastDesc = document.getElementById('p-toast-desc');

    function showNotification(title, message, isSuccess = true) {
        if (!toast) return;
        if (toastTitle) toastTitle.textContent = title;
        if (toastDesc) toastDesc.textContent = message;
        toast.classList.remove('hidden');
        setTimeout(() => {
            toast.classList.add('hidden');
        }, 4000);
    }

    // Preset Sample Warga Buttons (Data Asli Database)
    document.querySelectorAll('.btn-sample-warga').forEach(btn => {
        btn.addEventListener('click', () => {
            const nama = btn.dataset.nama;
            const nik = btn.dataset.nik;
            const nokk = btn.dataset.nokk;
            const lingk = btn.dataset.lingkungan;
            const jiwa = btn.dataset.jiwa;
            const dinding = btn.dataset.dinding;
            const lantai = btn.dataset.lantai;
            const ruang = btn.dataset.ruang;
            const listrik = btn.dataset.listrik;
            const catatan = btn.dataset.catatan;

            // Reset foto hunian sebelumnya agar tidak tertukar antar rumah berbeda
            if (currentUploadedFiles && currentUploadedFiles.length > 0) {
                resetFotoPreview();
            }

            if (namaInput) namaInput.value = nama;
            if (nikInput) nikInput.value = nik;
            if (noKkInput) noKkInput.value = nokk || nik;
            if (jiwaInput) jiwaInput.value = jiwa || '4';
            if (catatanInput) catatanInput.value = catatan || 'Verifikasi survei fisik lapangan terupdate.';

            if (lingkInput) {
                let matched = false;
                for (let i = 0; i < lingkInput.options.length; i++) {
                    if (lingkInput.options[i].value === lingk || (lingk && lingkInput.options[i].value.includes(lingk))) {
                        lingkInput.selectedIndex = i;
                        matched = true;
                        break;
                    }
                }
                if (!matched) {
                    lingkInput.selectedIndex = 0;
                }
            }

            // Set Select Options
            if (dindingSelect) dindingSelect.value = parseFloat(dinding) || 0;
            if (lantaiSelect) lantaiSelect.value = parseFloat(lantai) || 0;
            if (ruangTamuSelect) ruangTamuSelect.value = parseFloat(ruang) || 0;
            if (listrikSelect) listrikSelect.value = parseFloat(listrik) || 0;

            calculateLinearRegression();
            showNotification(
                "Profil Warga Dimuat", 
                `Data ${nama} (${lingk}) berhasil dimuat dengan skor AI ${currentCalculation.totalSkor}/100.`
            );
        });
    });

    // Foto Upload Elements (Tahap 02 & Kolom Kanan)
    const tahap2FotoInput = document.getElementById('p-tahap2-foto-input');
    const tahap2UploadPlaceholder = document.getElementById('p-tahap2-upload-placeholder');
    const tahap2UploadPreviewWrap = document.getElementById('p-tahap2-upload-preview-wrap');
    const tahap2ThumbnailsGrid = document.getElementById('p-tahap2-thumbnails-grid');
    const pFotoCountBadge = document.getElementById('p-foto-count-badge');
    const btnTahap2AddFoto = document.getElementById('btn-p-tahap2-add-foto');
    const btnTahap2RemoveFoto = document.getElementById('btn-p-tahap2-remove-foto');
    const pScanStatusText = document.getElementById('p-scan-status-text');

    const fotoInput = document.getElementById('p-foto-analisa');
    const uploadPlaceholder = document.getElementById('p-upload-placeholder');
    const uploadPreviewWrap = document.getElementById('p-upload-preview-wrap');
    const uploadPreviewImg = document.getElementById('p-upload-preview-img');
    const uploadName = document.getElementById('p-upload-name');
    const uploadSize = document.getElementById('p-upload-size');
    const btnRemoveFoto = document.getElementById('btn-p-remove-foto');

    const printFotoContainer = document.getElementById('print-foto-container');
    const printFotoImg = document.getElementById('print-foto-img');

    // Tag AI Vision di Seluruh 4 Indikator
    const tagAiDinding = document.getElementById('tag-ai-dinding');
    const tagAiLantai = document.getElementById('tag-ai-lantai');
    const tagAiRuang = document.getElementById('tag-ai-ruang');
    const tagAiListrik = document.getElementById('tag-ai-listrik');

    // Elemen Hasil di Modal Pemindaian
    const scanResDinding = document.getElementById('scan-res-dinding');
    const scanResLantai = document.getElementById('scan-res-lantai');
    const scanResRuang = document.getElementById('scan-res-ruang');
    const scanResListrik = document.getElementById('scan-res-listrik');

    let currentFotoFile = null;
    let currentUploadedFiles = [];
    let currentFileSides = [];
    let lastIndividualResults = [];

    // Elements Warning Modal & Banner
    const warningBanner = document.getElementById('p-tahap2-warning-banner');
    const warningText = document.getElementById('p-tahap2-warning-text');
    const modalWarning = document.getElementById('p-modal-warning');
    const warningReason = document.getElementById('p-warning-reason');
    const btnCloseModalWarning = document.getElementById('btn-close-modal-warning');
    const btnModalWarningOk = document.getElementById('btn-modal-warning-ok');

    window.notifySelectLocked = function(e) {
        if (e && typeof e.stopPropagation === 'function') e.stopPropagation();
        if (window.triggerToast) {
            triggerToast('Indikator fisik hunian terkunci untuk pemilihan manual dan terpilih otomatis dari foto yang diunggah. Silakan unggah foto rumah di atas.', 'info');
        } else if (typeof showNotification === 'function') {
            showNotification('Terpilih Otomatis dari Foto', 'Indikator fisik hunian terpilih otomatis berdasarkan analisis foto rumah. Silakan unggah foto rumah di atas.', false);
        }
    };

    function resetFotoPreview(keepWarning = false) {
        if (!keepWarning) {
            try { sessionStorage.removeItem('palsibas_last_eval'); } catch (e) {}
        }
        currentFotoFile = null;
        currentUploadedFiles = [];
        currentFileSides = [];
        lastIndividualResults = [];
        if (tahap2FotoInput) tahap2FotoInput.value = '';
        if (fotoInput) fotoInput.value = '';
        
        if (tahap2ThumbnailsGrid) tahap2ThumbnailsGrid.innerHTML = '';
        if (uploadPreviewImg) uploadPreviewImg.src = '';
        if (printFotoImg) printFotoImg.src = '';

        if (tahap2UploadPreviewWrap) tahap2UploadPreviewWrap.classList.add('hidden');
        if (tahap2UploadPlaceholder) tahap2UploadPlaceholder.classList.remove('hidden');

        if (uploadPreviewWrap) uploadPreviewWrap.classList.add('hidden');
        if (uploadPlaceholder) uploadPlaceholder.classList.remove('hidden');

        if (printFotoContainer) printFotoContainer.classList.add('hidden');

        if (tagAiDinding) tagAiDinding.classList.add('hidden');
        if (tagAiLantai) tagAiLantai.classList.add('hidden');
        if (tagAiRuang) tagAiRuang.classList.add('hidden');
        if (tagAiListrik) tagAiListrik.classList.add('hidden');

        // Kembalikan ke-4 select ke status standby otomatis
        [dindingSelect, lantaiSelect, ruangTamuSelect, listrikSelect].forEach(sel => {
            if (sel) {
                sel.selectedIndex = 0;
                sel.classList.remove('bg-white', 'text-slate-900', 'border-blue-500');
                sel.classList.add('bg-slate-100/70', 'text-slate-700');
            }
        });

        if (!keepWarning) {
            if (warningBanner) warningBanner.classList.add('hidden');
            const boxTahap2 = document.getElementById('p-tahap2-upload-box');
            if (boxTahap2) {
                boxTahap2.className = 'relative group mt-3 rounded-xl border border-blue-200/80 bg-white p-4 text-center cursor-pointer hover:border-blue-600 hover:shadow-md transition-all';
            }
        }

        const modalScanning = document.getElementById('p-modal-scanning');
        if (modalScanning) {
            modalScanning.classList.add('hidden');
            modalScanning.style.display = 'none';
        }

        calculateLinearRegression();
    }

    // Render Thumbnail Grid untuk Multi-Foto
    function renderThumbnails() {
        if (!tahap2ThumbnailsGrid) return;
        tahap2ThumbnailsGrid.innerHTML = '';

        if (currentUploadedFiles.length === 0) {
            resetFotoPreview();
            return;
        }

        currentFotoFile = currentUploadedFiles[0];

        if (tahap2UploadPlaceholder) tahap2UploadPlaceholder.classList.add('hidden');
        if (tahap2UploadPreviewWrap) tahap2UploadPreviewWrap.classList.remove('hidden');

        if (pFotoCountBadge) {
            pFotoCountBadge.textContent = `${currentUploadedFiles.length} Foto`;
        }

        const sideOrder = ['depan', 'samping_kiri', 'samping_kanan', 'belakang'];
        const sideLabels = {
            depan: '1. Depan',
            samping_kiri: '2. Samping Kiri',
            samping_kanan: '3. Samping Kanan',
            belakang: '4. Belakang'
        };
        currentUploadedFiles.forEach((file, idx) => {
            if (!currentFileSides[idx]) {
                currentFileSides[idx] = sideOrder[idx] || 'depan';
            }
            const assignedSide = currentFileSides[idx];

            const thumbCard = document.createElement('div');
            thumbCard.className = 'group/item relative h-32 sm:h-36 rounded-xl overflow-hidden border border-slate-200 bg-slate-900 shadow-sm transition-all hover:shadow-md';

            const img = document.createElement('img');
            img.className = 'w-full h-full object-cover';
            img.src = URL.createObjectURL(file);
            img.alt = file.name;

            const sideSelect = document.createElement('select');
            sideSelect.className = 'absolute bottom-1.5 left-1.5 right-1.5 z-10 rounded-md bg-slate-900/90 backdrop-blur-xs px-1.5 py-1 text-[10px] font-bold text-white border border-slate-600/80 focus:outline-none cursor-pointer';
            Object.entries(sideLabels).forEach(([val, lbl]) => {
                const opt = document.createElement('option');
                opt.value = val;
                opt.textContent = lbl;
                if (val === assignedSide) opt.selected = true;
                sideSelect.appendChild(opt);
            });
            sideSelect.addEventListener('click', (ev) => ev.stopPropagation());
            sideSelect.addEventListener('change', (ev) => {
                ev.stopPropagation();
                const targetSide = ev.target.value;
                const sameSideCount = currentFileSides.filter((s, i) => i !== idx && s === targetSide).length;
                if (sameSideCount >= 3) {
                    if (window.triggerToast) {
                        triggerToast(`Maksimal 3 foto untuk sisi ${sideLabels[targetSide] || targetSide}.`, 'warning');
                    }
                    ev.target.value = currentFileSides[idx];
                    return;
                }
                currentFileSides[idx] = targetSide;
                const posisiSelect = document.getElementById('p-tahap2-posisi-foto');
                if (posisiSelect && currentUploadedFiles.length === 1) {
                    posisiSelect.value = targetSide;
                }
                applyIndicatorsByAssignedSides();
            });

            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.className = 'absolute top-1.5 right-1.5 z-10 flex h-6 w-6 items-center justify-center rounded-lg bg-slate-900/80 text-white hover:bg-rose-600 transition-all shadow-md';
            delBtn.title = 'Hapus foto ini';
            delBtn.innerHTML = '<svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" /></svg>';
            delBtn.addEventListener('click', (ev) => {
                ev.preventDefault();
                ev.stopPropagation();
                removeFileByIndex(idx);
            });

            thumbCard.appendChild(img);
            thumbCard.appendChild(sideSelect);
            thumbCard.appendChild(delBtn);
            tahap2ThumbnailsGrid.appendChild(thumbCard);
        });

        // Sinkronisasi dengan Box Pratinjau Kanan & Cetak
        const primaryFile = currentUploadedFiles[0];
        const primaryUrl = URL.createObjectURL(primaryFile);
        if (uploadPreviewImg) uploadPreviewImg.src = primaryUrl;
        if (uploadName) {
            uploadName.textContent = primaryFile.name + (currentUploadedFiles.length > 1 ? ` (+${currentUploadedFiles.length - 1} foto lain)` : '');
        }
        if (uploadSize) {
            const totalBytes = currentUploadedFiles.reduce((acc, f) => acc + f.size, 0);
            uploadSize.textContent = (totalBytes / 1024).toFixed(1) + ' KB';
        }
        if (uploadPlaceholder) uploadPlaceholder.classList.add('hidden');
        if (uploadPreviewWrap) uploadPreviewWrap.classList.remove('hidden');

        if (printFotoImg) printFotoImg.src = primaryUrl;
        if (printFotoContainer) printFotoContainer.classList.remove('hidden');
    }

    // Hapus foto spesifik berdasarkan indeks
    function removeFileByIndex(index) {
        if (index < 0 || index >= currentUploadedFiles.length) return;
        currentUploadedFiles.splice(index, 1);
        currentFileSides.splice(index, 1);
        lastIndividualResults.splice(index, 1);
        if (currentUploadedFiles.length === 0) {
            resetFotoPreview();
        } else {
            renderThumbnails();
            analyzeMultipleImagesWithAI(currentUploadedFiles);
        }
    }

    function countSideAssignments(side, excludeIndex = -1) {
        return currentFileSides.filter((s, i) => i !== excludeIndex && s === side).length;
    }

    function detectSideFromFilename(fileName, fallbackIdx, ignoreDropdown = false) {
        const order = ['depan', 'samping_kiri', 'samping_kanan', 'belakang'];
        const posisiSelect = document.getElementById('p-tahap2-posisi-foto');
        const selectedPosisi = posisiSelect ? posisiSelect.value : 'auto';
        if (!ignoreDropdown && selectedPosisi && selectedPosisi !== 'auto') {
            if (countSideAssignments(selectedPosisi) < 3) {
                return selectedPosisi;
            }
        }
        const n = (fileName || '').toLowerCase();
        let keywordSide = null;
        if (n.includes('samping_kiri') || n.includes('samping kiri') || n.includes('smp_kiri') || n.includes('kiri') || n.includes('left')) keywordSide = 'samping_kiri';
        else if (n.includes('samping_kanan') || n.includes('samping kanan') || n.includes('smp_kanan') || n.includes('kanan') || n.includes('right')) keywordSide = 'samping_kanan';
        else if (n.includes('belakang') || n.includes('blkg') || n.includes('blkng') || n.includes('back') || n.includes('rear')) keywordSide = 'belakang';
        else if (n.includes('depan') || n.includes('dpn') || n.includes('front')) keywordSide = 'depan';

        if (keywordSide && countSideAssignments(keywordSide) < 3) {
            return keywordSide;
        }
        // Pilih sisi yang jumlah fotonya paling sedikit (maks 3 per sisi)
        let bestSide = order[fallbackIdx % 4] || 'depan';
        let minCount = Infinity;
        for (const s of order) {
            const c = countSideAssignments(s);
            if (c < 3 && c < minCount) {
                minCount = c;
                bestSide = s;
            }
        }
        return bestSide;
    }

    const posisiFotoSelect = document.getElementById('p-tahap2-posisi-foto');
    if (posisiFotoSelect) {
        posisiFotoSelect.addEventListener('change', (ev) => {
            const val = ev.target.value;
            if (currentUploadedFiles.length === 0) return;

            if (val === 'auto') {
                currentFileSides = [];
                currentUploadedFiles.forEach((f, idx) => {
                    currentFileSides[idx] = detectSideFromFilename(f.name, idx, true);
                });
            } else if (currentUploadedFiles.length === 1) {
                currentFileSides[0] = val;
            } else {
                currentFileSides[currentUploadedFiles.length - 1] = val;
            }

            renderThumbnails();
            if (lastIndividualResults.length > 0) {
                applyIndicatorsByAssignedSides();
            }
        });
    }

    function applyIndicatorsByAssignedSides() {
        const resetSingleSelect = (sel, tagEl) => {
            if (sel) {
                sel.selectedIndex = 0;
                sel.classList.remove('bg-white', 'text-slate-900', 'border-blue-500');
                sel.classList.add('bg-slate-100/70', 'text-slate-700');
            }
            if (tagEl) {
                tagEl.classList.add('hidden');
                tagEl.classList.remove('inline-flex');
                tagEl.textContent = '';
            }
        };

        resetSingleSelect(dindingSelect, tagAiDinding);
        resetSingleSelect(lantaiSelect, tagAiLantai);
        resetSingleSelect(ruangTamuSelect, tagAiRuang);
        resetSingleSelect(listrikSelect, tagAiListrik);

        if (scanResDinding) scanResDinding.textContent = 'Belum diunggah';
        if (scanResLantai) scanResLantai.textContent = 'Belum diunggah';
        if (scanResRuang) scanResRuang.textContent = 'Belum diunggah';
        if (scanResListrik) scanResListrik.textContent = 'Belum diunggah';

        const formatDesilOnly = (skor) => {
            const num = parseFloat(skor);
            if (num >= 25) return 'Desil 1';
            if (num >= 15) return 'Desil 2';
            if (num >= 10) return 'Desil 3';
            return 'Desil 4';
        };

        const sideTargets = {
            depan: { sel: dindingSelect, tag: tagAiDinding, scan: scanResDinding },
            samping_kiri: { sel: lantaiSelect, tag: tagAiLantai, scan: scanResLantai },
            samping_kanan: { sel: ruangTamuSelect, tag: tagAiRuang, scan: scanResRuang },
            belakang: { sel: listrikSelect, tag: tagAiListrik, scan: scanResListrik },
        };

        const groupedScores = {
            depan: [],
            samping_kiri: [],
            samping_kanan: [],
            belakang: []
        };

        currentUploadedFiles.forEach((file, idx) => {
            const side = currentFileSides[idx] || 'depan';
            const res = lastIndividualResults[idx] || lastIndividualResults[0];
            if (!res || !groupedScores[side]) return;
            groupedScores[side].push({
                skor: parseFloat(res.damage_score ?? 0),
                cat: res.damage_cat || formatDesilOnly(res.damage_score ?? 0)
            });
        });

        let filledCount = 0;
        Object.entries(groupedScores).forEach(([side, items]) => {
            const target = sideTargets[side];
            if (!target || items.length === 0) return;

            const avgSkor = items.reduce((sum, it) => sum + it.skor, 0) / items.length;
            const desilLabel = formatDesilOnly(avgSkor);
            const cat = items.length === 1 ? items[0].cat : desilLabel;

            setSelectClosestValue(target.sel, avgSkor);
            if (target.tag) {
                target.tag.classList.remove('hidden');
                target.tag.classList.add('inline-flex');
                target.tag.textContent = `Terpilih: ${desilLabel} (${items.length} Foto)`;
            }
            if (target.scan) {
                const displaySkor = Number.isInteger(avgSkor) ? avgSkor : avgSkor.toFixed(1);
                target.scan.textContent = items.length > 1
                    ? `${cat} (Rata-rata ${displaySkor} Poin • ${items.length} Foto)`
                    : `${cat} (${displaySkor} Poin)`;
            }
            filledCount++;
        });

        if (pScanStatusText) {
            pScanStatusText.textContent = `${currentUploadedFiles.length} Foto Terverifikasi — ${filledCount} Sisi Terisi`;
        }
        const autoStatusText = document.getElementById('p-tahap2-auto-status-text');
        const autoStatusBadge = document.getElementById('p-tahap2-auto-status-badge');
        if (autoStatusText) {
            autoStatusText.innerHTML = filledCount > 0
                ? `Status Otomatisasi: <b class="text-blue-900">${filledCount} dari 4 Indikator Fisik Hunian</b> terisi otomatis sesuai posisi foto.`
                : `Status Otomatisasi: <b class="text-blue-900">Indikator Fisik Hunian</b> terisi otomatis sesuai posisi foto yang dipilih.`;
        }
        if (autoStatusBadge) {
            autoStatusBadge.textContent = `${filledCount} Indikator Terisi`;
        }
        calculateLinearRegression();
    }
    // Helper untuk memilih opsi select berdasarkan nilai float terdekat dari hasil citra
    function setSelectClosestValue(selectEl, targetValue) {
        if (!selectEl || !selectEl.options.length) return;
        let closestIdx = 1; // Mulai dari opsi data pertama (lewati placeholder disabled index 0)
        let minDiff = Infinity;
        for (let i = 1; i < selectEl.options.length; i++) {
            const opt = selectEl.options[i];
            if (opt.disabled && opt.value === '') continue;
            const val = parseFloat(opt.value);
            if (isNaN(val)) continue;
            const diff = Math.abs(val - targetValue);
            if (diff < minDiff) {
                minDiff = diff;
                closestIdx = i;
            }
        }
        selectEl.selectedIndex = closestIdx;
        selectEl.classList.remove('bg-slate-100/70', 'text-slate-700');
        selectEl.classList.add('bg-white', 'text-slate-900', 'border-blue-500');
        selectEl.dispatchEvent(new Event('change', { bubbles: true }));
    }

    // Kompres & resize gambar di sisi klien agar tidak melebihi batas post_max_size server
    function compressImageForUpload(file, maxDim = 1024, quality = 0.82) {
        return new Promise((resolve) => {
            if (!file || !file.type || !file.type.startsWith('image/')) {
                resolve(file);
                return;
            }
            const img = new Image();
            const url = URL.createObjectURL(file);
            img.onload = () => {
                URL.revokeObjectURL(url);
                let w = img.naturalWidth || img.width;
                let h = img.naturalHeight || img.height;
                if (w > maxDim || h > maxDim) {
                    if (w >= h) {
                        h = Math.round((h * maxDim) / w);
                        w = maxDim;
                    } else {
                        w = Math.round((w * maxDim) / h);
                        h = maxDim;
                    }
                }
                const canvas = document.createElement('canvas');
                canvas.width = Math.max(1, w);
                canvas.height = Math.max(1, h);
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                canvas.toBlob((blob) => {
                    if (!blob) {
                        resolve(file);
                        return;
                    }
                    const baseName = (file.name || 'foto_rumah.jpg').replace(/\.[^.]+$/, '');
                    resolve(new File([blob], baseName + '.jpg', { type: 'image/jpeg' }));
                }, 'image/jpeg', quality);
            };
            img.onerror = () => {
                URL.revokeObjectURL(url);
                resolve(file);
            };
            img.src = url;
        });
    }

    // Analisis Citra Fisik Hunian via Endpoint Backend (Mendukung Multi-Foto)
    async function analyzeMultipleImagesWithAI(files) {
        if (!files || files.length === 0) return;

        const modalScanning = document.getElementById('p-modal-scanning');
        const pScanBar = document.getElementById('p-scan-bar');
        const pScanStepTitle = document.getElementById('p-scan-step-title');
        const pScanStepsWrap = document.getElementById('p-scan-steps-wrap');
        const pScanResultCard = document.getElementById('p-scan-result-card');
        const btnApplyExtraction = document.getElementById('btn-apply-extraction');

        if (modalScanning) {
            modalScanning.classList.remove('hidden');
            modalScanning.style.display = 'flex';
        }
        if (pScanStepsWrap) pScanStepsWrap.classList.remove('hidden');
        if (pScanResultCard) pScanResultCard.classList.add('hidden');
        if (pScanBar) pScanBar.style.width = '45%';
        if (pScanStepTitle) pScanStepTitle.textContent = `Mengompres & menganalisis ${files.length} foto fisik hunian...`;

        try {
            const compressedFiles = await Promise.all(files.map(f => compressImageForUpload(f, 1024, 0.82)));
            currentFotoFile = compressedFiles[0] || currentFotoFile;

            const formData = new FormData();
            compressedFiles.forEach((file) => {
                formData.append('fotos[]', file);
            });
            const visionModeEl = document.getElementById('p-vision-mode');
            if (visionModeEl) {
                formData.append('vision_mode', visionModeEl.value || 'auto');
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 
                || document.querySelector('input[name="_token"]')?.value 
                || '{{ csrf_token() }}';

            const response = await fetch('{{ route("prediksi.ekstrak_foto") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await response.json();

            // Cek apakah citra berhasil divalidasi sebagai fisik rumah dan berasal dari rumah yang sama
            if (!response.ok || !data.success || !data.is_house || data.different_house_detected) {
                if (modalScanning) {
                    modalScanning.classList.add('hidden');
                    modalScanning.style.display = 'none';
                }
                resetFotoPreview(true);

                const isDiff = data.different_house_detected;
                const failMsg = data.validation_message || data.message || data.error || (isDiff 
                    ? 'Terdeteksi foto dari rumah yang berbeda! Mohon hanya unggah foto sisi (maks. 3 foto per sisi, total 12 foto) dari SATU objek rumah yang sama.' 
                    : 'Peringatan: Berkas yang dimasukkan bukan foto fisik rumah! Mohon hanya unggah foto fisik bangunan rumah warga.');
                
                const boxTahap2 = document.getElementById('p-tahap2-upload-box');
                if (boxTahap2) {
                    boxTahap2.className = 'relative group mt-3 rounded-xl border-2 border-dashed border-rose-500 bg-rose-50/80 p-4 text-center cursor-pointer transition-all ring-4 ring-rose-200';
                }

                if (warningBanner) {
                    warningBanner.classList.remove('hidden');
                    if (warningText) warningText.textContent = failMsg;
                }
                if (warningReason) {
                    warningReason.textContent = failMsg;
                }
                if (modalWarning) {
                    const warnTitle = modalWarning.querySelector('h3');
                    if (warnTitle) {
                        warnTitle.textContent = isDiff ? 'Peringatan: Terdeteksi Foto Rumah Berbeda!' : 'Peringatan: Berkas Bukan Foto Fisik Rumah!';
                    }
                    modalWarning.classList.remove('hidden');
                    modalWarning.style.display = 'flex';
                }
                if (window.triggerToast) {
                    window.triggerToast(failMsg, 'error');
                } else if (typeof showNotification === 'function') {
                    showNotification('Foto Ditolak', failMsg, false);
                }

                if (pScanStatusText) {
                    pScanStatusText.textContent = isDiff ? 'Rumah Berbeda Terdeteksi' : 'Bukan Foto Rumah (Dibatalkan)';
                }

                if (tagAiDinding) tagAiDinding.classList.add('hidden');
                if (tagAiLantai) tagAiLantai.classList.add('hidden');
                if (tagAiRuang) tagAiRuang.classList.add('hidden');
                if (tagAiListrik) tagAiListrik.classList.add('hidden');
                currentFotoFile = null;
                currentUploadedFiles = [];

                calculateLinearRegression();
                return;
            }

            // Citra Lolos Validasi
            if (pScanBar) pScanBar.style.width = '100%';
            if (pScanStepTitle) pScanStepTitle.textContent = 'Verifikasi dan ekstraksi 4 indikator selesai.';

            const indicators = data.extracted_indicators || {};
            lastIndividualResults = Array.isArray(data.individual_results) && data.individual_results.length > 0
                ? data.individual_results
                : [{
                    damage_score: (indicators.depan || indicators.dinding || {}).skor ?? 10,
                    damage_cat: (indicators.depan || indicators.dinding || {}).label || 'Terverifikasi'
                }];

            if (pScanStepsWrap) pScanStepsWrap.classList.add('hidden');
            if (pScanResultCard) pScanResultCard.classList.remove('hidden');

            const boxTahap2 = document.getElementById('p-tahap2-upload-box');
            if (boxTahap2) {
                boxTahap2.className = 'relative group mt-3 rounded-xl border border-blue-200/80 bg-white p-4 text-center cursor-pointer hover:border-blue-600 hover:shadow-md transition-all';
            }
            if (warningBanner) warningBanner.classList.add('hidden');
            if (modalWarning) {
                modalWarning.classList.add('hidden');
                modalWarning.style.display = 'none';
            }

            // Isi hanya indikator sesuai posisi sisi foto yang diunggah
            applyIndicatorsByAssignedSides();

            // Hitung Ulang Skor Kelayakan Real-Time
            calculateLinearRegression();

            // Handler Tombol Terapkan Ekstraksi
            if (btnApplyExtraction) {
                btnApplyExtraction.onclick = () => {
                    if (modalScanning) {
                        modalScanning.classList.add('hidden');
                        modalScanning.style.display = 'none';
                    }
                    showNotification(
                        "Foto Berhasil Diterapkan", 
                        `Semua 4 indikator fisik hunian berhasil diisi otomatis berdasarkan verifikasi ${files.length} foto.`
                    );
                };
            }

        } catch (err) {
            console.error("Gagal verifikasi foto:", err);
            if (modalScanning) {
                modalScanning.classList.add('hidden');
                modalScanning.style.display = 'none';
            }
            if (window.triggerToast) { triggerToast('Terjadi kesalahan verifikasi foto: ' + err.message, 'error'); }
        }
    }

    // Handler Pemrosesan File-File yang Diunggah (Multi-Foto)
    function processUploadedFiles(incomingFiles) {
        if (!incomingFiles || incomingFiles.length === 0) return;

        const validImages = [];
        for (let i = 0; i < incomingFiles.length; i++) {
            const f = incomingFiles[i];
            if (!f.type.startsWith('image/')) {
                if (window.triggerToast) { triggerToast(`Berkas "${f.name}" bukan format gambar (JPG/PNG/WEBP).`, 'warning'); }
                continue;
            }
            if (f.size > 15 * 1024 * 1024) {
                if (window.triggerToast) { triggerToast(`Berkas "${f.name}" melebihi batas 15 MB.`, 'warning'); }
                continue;
            }
            // Cegah duplikasi berdasarkan nama dan ukuran
            const alreadyExists = currentUploadedFiles.some(existing => existing.name === f.name && existing.size === f.size);
            if (!alreadyExists) {
                validImages.push(f);
            }
        }

        if (validImages.length === 0) return;

        const startIdx = currentUploadedFiles.length;
        currentUploadedFiles = currentUploadedFiles.concat(validImages);
        validImages.forEach((vf, offset) => {
            const idx = startIdx + offset;
            if (idx < 12) {
                currentFileSides[idx] = detectSideFromFilename(vf.name, idx);
            }
        });

        // Batasi maksimal 12 foto rumah (maks. 3 foto per sisi: Depan, Samping Kiri, Samping Kanan, Belakang)
        if (currentUploadedFiles.length > 12) {
            currentUploadedFiles = currentUploadedFiles.slice(0, 12);
            currentFileSides = currentFileSides.slice(0, 12);
            if (window.triggerToast) { triggerToast('Maksimal 12 foto rumah (masing-masing 3 foto untuk Depan, Samping Kiri, Samping Kanan, dan Belakang).', 'info'); }
        }

        renderThumbnails();
        analyzeMultipleImagesWithAI(currentUploadedFiles);
    }

    // Event Listener Input Foto & Dropzone Tahap 02
    const uploadBoxTahap2 = document.getElementById('p-tahap2-upload-box');
    if (uploadBoxTahap2 && tahap2FotoInput) {
        tahap2FotoInput.addEventListener('click', (e) => e.stopPropagation());

        uploadBoxTahap2.addEventListener('click', (e) => {
            if (e.target === tahap2FotoInput) return;
            if (e.target.closest('#btn-p-tahap2-remove-foto') || e.target.closest('#btn-p-tahap2-add-foto') || e.target.closest('#btn-p-tahap2-camera') || e.target.closest('#btn-p-tahap2-camera-add')) return;
            tahap2FotoInput.value = '';
            tahap2FotoInput.click();
        });

        if (btnTahap2AddFoto) {
            btnTahap2AddFoto.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                tahap2FotoInput.value = '';
                tahap2FotoInput.click();
            });
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            uploadBoxTahap2.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                uploadBoxTahap2.classList.add('border-blue-600', 'bg-blue-50/70');
            });
        });
        ['dragleave', 'drop'].forEach(eventName => {
            uploadBoxTahap2.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                uploadBoxTahap2.classList.remove('border-blue-600', 'bg-blue-50/70');
            });
        });
        uploadBoxTahap2.addEventListener('drop', (e) => {
            const dt = e.dataTransfer;
            if (dt && dt.files && dt.files.length > 0) {
                processUploadedFiles(dt.files);
            }
        });

        tahap2FotoInput.addEventListener('change', (e) => {
            if (e.target.files && e.target.files.length > 0) {
                processUploadedFiles(e.target.files);
            }
        });
    }

    // Event Listener Input Foto & Dropzone Kolom Kanan
    const uploadBoxKanan = document.getElementById('p-upload-box');
    if (uploadBoxKanan && fotoInput) {
        fotoInput.addEventListener('click', (e) => e.stopPropagation());

        uploadBoxKanan.addEventListener('click', (e) => {
            if (e.target === fotoInput) return;
            if (e.target.closest('#btn-p-remove-foto') || e.target.closest('#btn-p-kanan-camera')) return;
            fotoInput.value = '';
            fotoInput.click();
        });

        ['dragenter', 'dragover'].forEach(eventName => {
            uploadBoxKanan.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                uploadBoxKanan.classList.add('border-blue-600', 'bg-blue-50/70');
            });
        });
        ['dragleave', 'drop'].forEach(eventName => {
            uploadBoxKanan.addEventListener(eventName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                uploadBoxKanan.classList.remove('border-blue-600', 'bg-blue-50/70');
            });
        });
        uploadBoxKanan.addEventListener('drop', (e) => {
            const dt = e.dataTransfer;
            if (dt && dt.files && dt.files.length > 0) {
                processUploadedFiles(dt.files);
            }
        });

        fotoInput.addEventListener('change', (e) => {
            if (e.target.files && e.target.files.length > 0) {
                processUploadedFiles(e.target.files);
            }
        });
    }

    if (btnTahap2RemoveFoto) {
        btnTahap2RemoveFoto.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            resetFotoPreview();
        });
    }

    if (btnRemoveFoto) {
        btnRemoveFoto.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            resetFotoPreview();
        });
    }

    // Modal Sukses Buttons Handler
    const btnCloseModal = document.getElementById('btn-close-modal-sukses');
    if (btnCloseModal) {
        btnCloseModal.addEventListener('click', () => {
            const modal = document.getElementById('p-modal-sukses');
            if (modal) {
                modal.classList.add('hidden');
                modal.style.display = 'none';
            }
        });
    }

    const btnModalCetak = document.getElementById('btn-modal-cetak');
    if (btnModalCetak) {
        btnModalCetak.addEventListener('click', () => {
            const modal = document.getElementById('p-modal-sukses');
            if (modal) {
                modal.classList.add('hidden');
                modal.style.display = 'none';
            }
            downloadBeritaAcaraPdf();
        });
    }

    // Modal Peringatan Bukan Rumah Buttons Handler
    if (btnCloseModalWarning) {
        btnCloseModalWarning.addEventListener('click', () => {
            if (modalWarning) {
                modalWarning.classList.add('hidden');
                modalWarning.style.display = 'none';
            }
            resetFotoPreview(true);
        });
    }

    if (btnModalWarningOk) {
        btnModalWarningOk.addEventListener('click', () => {
            if (modalWarning) {
                modalWarning.classList.add('hidden');
                modalWarning.style.display = 'none';
            }
            resetFotoPreview(false);
            if (tahap2FotoInput) tahap2FotoInput.click();
        });
    }

    // Reset Button (Kembalikan ke data sesi login atau kosong)
    const btnReset = document.getElementById('btn-p-preset-reset');
    if (btnReset) {
        btnReset.addEventListener('click', () => {
            try { sessionStorage.removeItem('palsibas_last_eval'); } catch (e) {}
            const defaultNama = @json((($userProfile['role'] ?? '') === 'admin') ? '' : ($userProfile['nama'] ?? ''));
            const defaultNik = @json($userProfile['nik'] ?? '');
            const defaultNokk = @json($userProfile['no_kk'] ?? '');
            const defaultLingk = @json($userProfile['lingkungan'] ?? 'RW 01');
            const defaultJiwa = @json($userProfile['jumlah_jiwa'] ?? 4);

            if (namaInput) namaInput.value = defaultNama;
            if (nikInput) nikInput.value = defaultNik;
            if (noKkInput) noKkInput.value = defaultNokk;
            if (jiwaInput) jiwaInput.value = defaultJiwa;
            if (catatanInput) catatanInput.value = '';

            if (lingkInput) {
                for (let i = 0; i < lingkInput.options.length; i++) {
                    if (lingkInput.options[i].value === defaultLingk) {
                        lingkInput.selectedIndex = i;
                        break;
                    }
                }
            }

            if (dindingSelect) dindingSelect.selectedIndex = 0;
            if (lantaiSelect) lantaiSelect.selectedIndex = 0;
            if (ruangTamuSelect) ruangTamuSelect.selectedIndex = 0;
            if (listrikSelect) listrikSelect.selectedIndex = 0;

            resetFotoPreview();
            calculateLinearRegression();
            showNotification("Formulir Direset", "Parameter penilaian telah dikembalikan ke kondisi awal.");
        });
    }

    // Mapping RT & RW Kelurahan Palanro (RW 01: 4 RT, RW 02: 4 RT, RW 03: 3 RT, RW 04: 3 RT)
    const rwRtMappingPalanro = {
        '01': ['01', '02', '03', '04'],
        '02': ['01', '02', '03', '04'],
        '03': ['01', '02', '03'],
        '04': ['01', '02', '03']
    };

    function updatePrediksiRtOptions() {
        const pRwSelect = document.getElementById('p-rw');
        const pRtSelect = document.getElementById('p-rt');
        const pLingkSelect = document.getElementById('p-lingkungan');
        if (!pRwSelect || !pRtSelect) return;

        const rwVal = pRwSelect.value;
        if (pLingkSelect) pLingkSelect.value = 'RW ' + rwVal;

        const currentRt = pRtSelect.value;
        const availableRts = rwRtMappingPalanro[rwVal] || ['01', '02', '03', '04'];
        
        pRtSelect.innerHTML = '';
        availableRts.forEach(rt => {
            const opt = document.createElement('option');
            opt.value = rt;
            opt.textContent = `RT ${rt}`;
            if (rt === currentRt) opt.selected = true;
            pRtSelect.appendChild(opt);
        });

        // Update display print Berita Acara
        const printRw = document.getElementById('print-span-rw');
        if (printRw) printRw.textContent = rwVal;
        const printRt = document.getElementById('print-span-rt');
        if (printRt) printRt.textContent = pRtSelect.value;
    }

    const pRwSelect = document.getElementById('p-rw');
    if (pRwSelect) {
        pRwSelect.addEventListener('change', updatePrediksiRtOptions);
        updatePrediksiRtOptions();
    }

    const pRtSelect = document.getElementById('p-rt');
    if (pRtSelect) {
        pRtSelect.addEventListener('change', () => {
            const printRt = document.getElementById('print-span-rt');
            if (printRt) printRt.textContent = pRtSelect.value;
        });
    }

    // Helper Load Image as Base64 for jsPDF
    function loadImageAsDataUrl(url) {
        return new Promise((resolve) => {
            if (!url) { resolve(null); return; }
            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = () => {
                try {
                    const canvas = document.createElement('canvas');
                    canvas.width = img.naturalWidth || img.width;
                    canvas.height = img.naturalHeight || img.height;
                    canvas.getContext('2d').drawImage(img, 0, 0);
                    resolve({
                        dataUrl: canvas.toDataURL('image/jpeg', 0.90),
                        w: canvas.width,
                        h: canvas.height
                    });
                } catch (e) {
                    resolve(null);
                }
            };
            img.onerror = () => resolve(null);
            img.src = url;
        });
    }

    // Generate & Direct Download PDF Berita Acara (Mobile & Desktop)
    async function downloadBeritaAcaraPdf() {
        updatePrintData();

        if (!window.jspdf || !window.jspdf.jsPDF) {
            window.print();
            return;
        }

        const btnCetakEl = document.getElementById('btn-p-cetak');
        const origHtml = btnCetakEl ? btnCetakEl.innerHTML : '';
        if (btnCetakEl) {
            btnCetakEl.disabled = true;
            btnCetakEl.innerHTML = '<span>Menyiapkan PDF...</span>';
        }

        try {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF({ orientation: 'p', unit: 'mm', format: 'a4' });
            const pageW = 210;
            const marginL = 15;
            const marginR = 15;
            const contentW = pageW - marginL - marginR;

            const getText = (id, fallback = '-') => {
                const el = document.getElementById(id);
                return el ? (el.textContent || fallback).trim() : fallback;
            };

            // 1. Kop Surat Resmi Kelurahan Palanro
            const logoBarru = await loadImageAsDataUrl("{{ asset('images/logo-barru-original.png') }}");
            if (logoBarru && logoBarru.dataUrl) {
                doc.addImage(logoBarru.dataUrl, 'JPEG', marginL, 11, 18, 21);
            }

            doc.setTextColor(15, 23, 42);
            doc.setFont('helvetica', 'normal');
            doc.setFontSize(12);
            doc.text('PEMERINTAH KABUPATEN BARRU', pageW / 2, 15, { align: 'center' });
            doc.text('KECAMATAN MALLUSETASI', pageW / 2, 20.5, { align: 'center' });
            doc.setFont('helvetica', 'bold');
            doc.setFontSize(15);
            doc.text('KELURAHAN PALANRO', pageW / 2, 26.5, { align: 'center' });
            doc.setFont('helvetica', 'normal');
            doc.setFontSize(9.5);
            doc.text('Jl. Veteran No. 01 Palanro', pageW / 2, 31.5, { align: 'center' });

            doc.setFont('helvetica', 'bold');
            doc.setFontSize(9);
            doc.text('Kode Pos : 90753', pageW - marginR, 35, { align: 'right' });

            doc.setDrawColor(15, 23, 42);
            doc.setLineWidth(0.9);
            doc.line(marginL, 37, pageW - marginR, 37);
            doc.setLineWidth(0.3);
            doc.line(marginL, 38.2, pageW - marginR, 38.2);

            // 2. Judul Berita Acara
            let y = 46;
            doc.setFont('helvetica', 'bold');
            doc.setFontSize(11);
            const titleText = 'BERITA ACARA REKOMENDASI KELAYAKAN BANTUAN SOSIAL';
            doc.text(titleText, pageW / 2, y, { align: 'center' });
            const titleW = doc.getTextWidth(titleText);
            doc.setLineWidth(0.35);
            doc.line((pageW - titleW) / 2, y + 1, (pageW + titleW) / 2, y + 1);

            y += 5.5;
            doc.setFont('helvetica', 'normal');
            doc.setFontSize(8.5);
            const noBa = getText('p-print-no-ba', '001');
            const tglStr = "{{ date('d F Y') }}";
            doc.text(`Nomor: 460/BA-PLR/{{ date('Ymd') }}/${noBa}  •  Tanggal: ${tglStr}`, pageW / 2, y, { align: 'center' });

            y += 7;
            doc.setFontSize(9.5);
            const assessedCount = [dindingSelect, lantaiSelect, ruangTamuSelect, listrikSelect].filter(s => s && s.value !== '').length;
            const sidesNote = assessedCount > 0 && assessedCount < 4
                ? ` Catatan: Penilaian dihitung secara proporsional ke skala 0-100 berdasarkan ${assessedCount} dari 4 sisi rumah yang diunggah.`
                : '';
            const introLines = doc.splitTextToSize(
                `Pada hari ini, ${tglStr}, telah dilakukan asesmen lapangan dan komputasi kelayakan bantuan sosial hunian di wilayah Kelurahan Palanro, Kecamatan Mallusetasi, Kabupaten Barru dengan rincian data sebagai berikut:${sidesNote}`,
                contentW
            );
            doc.text(introLines, marginL, y);
            y += introLines.length * 4.5 + 3;

            // Helper Tabel 4 Kolom
            const drawSectionHeader = (title) => {
                doc.setFillColor(241, 245, 249);
                doc.setDrawColor(148, 163, 184);
                doc.rect(marginL, y, contentW, 6.5, 'FD');
                doc.setFont('helvetica', 'bold');
                doc.setFontSize(8.5);
                doc.setTextColor(30, 41, 59);
                doc.text(title, marginL + 2.5, y + 4.3);
                y += 6.5;
            };

            const drawRow = (l1, v1, l2, v2, isBoldVal = false) => {
                const col1 = 42, col2 = 48, col3 = 42, col4 = contentW - 132;
                doc.setFont('helvetica', 'normal');
                doc.setFontSize(8);
                const v1Lines = doc.splitTextToSize(String(v1 || '-'), col2 - 4);
                const v2Lines = doc.splitTextToSize(String(v2 || '-'), col4 - 4);
                const rowH = Math.max(7, Math.max(v1Lines.length, v2Lines.length) * 3.8 + 3);

                doc.setFillColor(248, 250, 252);
                doc.rect(marginL, y, col1, rowH, 'FD');
                doc.setFillColor(255, 255, 255);
                doc.rect(marginL + col1, y, col2, rowH, 'D');
                doc.setFillColor(248, 250, 252);
                doc.rect(marginL + col1 + col2, y, col3, rowH, 'FD');
                doc.setFillColor(255, 255, 255);
                doc.rect(marginL + col1 + col2 + col3, y, col4, rowH, 'D');

                doc.setTextColor(51, 65, 85);
                doc.setFont('helvetica', 'bold');
                doc.text(l1, marginL + 2, y + 4.3);
                doc.text(l2, marginL + col1 + col2 + 2, y + 4.3);

                doc.setTextColor(15, 23, 42);
                doc.setFont('helvetica', isBoldVal ? 'bold' : 'normal');
                doc.text(v1Lines, marginL + col1 + 2, y + 4.3);
                doc.text(v2Lines, marginL + col1 + col2 + col3 + 2, y + 4.3);

                y += rowH;
            };

            drawSectionHeader('I. IDENTITAS CALON PENERIMA BANTUAN');
            drawRow('Nama Kepala Keluarga', getText('print-td-nama'), 'Wilayah Lingkungan', getText('print-td-lingkungan'), true);
            drawRow('NIK', getText('print-td-nik'), 'Jumlah Tanggungan', getText('print-td-jiwa'));
            drawRow('Nomor Kartu Keluarga', getText('print-td-nokk'), 'Catatan Lapangan', getText('print-td-catatan'));

            drawSectionHeader('II. HASIL ASESMEN 4 SISI FISIK HUNIAN');
            drawRow('Kondisi Tampak Depan', getText('print-td-dinding'), 'Kondisi Samping Kiri', getText('print-td-lantai'));
            drawRow('Kondisi Samping Kanan', getText('print-td-ruang'), 'Kondisi Belakang', getText('print-td-listrik'));

            drawSectionHeader('III. HASIL EVALUASI & REKOMENDASI PROGRAM BANSOS');
            drawRow('Total Skor Kerentanan', getText('print-td-skor'), 'Keputusan Rekomendasi', getText('print-td-rekomendasi'), true);

            // 3. Dokumentasi Foto (Jika Ada)
            const fotoImgEl = document.getElementById('print-foto-img');
            const fotoSrc = fotoImgEl && fotoImgEl.getAttribute('src') ? fotoImgEl.getAttribute('src') : '';
            if (fotoSrc) {
                const fotoObj = await loadImageAsDataUrl(fotoSrc);
                if (fotoObj && fotoObj.dataUrl) {
                    y += 5;
                    doc.setFont('helvetica', 'bold');
                    doc.setFontSize(8.5);
                    doc.setTextColor(51, 65, 85);
                    doc.text('DOKUMENTASI BUKTI FISIK HUNIAN:', marginL, y);
                    y += 2.5;
                    const maxW = 55;
                    const maxH = 38;
                    const ratio = Math.min(maxW / fotoObj.w, maxH / fotoObj.h);
                    const drawW = fotoObj.w * ratio;
                    const drawH = fotoObj.h * ratio;
                    doc.setDrawColor(203, 213, 225);
                    doc.rect(marginL, y, drawW + 2, drawH + 2);
                    doc.addImage(fotoObj.dataUrl, 'JPEG', marginL + 1, y + 1, drawW, drawH);
                    y += drawH + 5;
                }
            }

            // 4. Blok Tanda Tangan
            y = Math.max(y + 8, 220);
            const leftCenter = marginL + contentW * 0.25;
            const rightCenter = marginL + contentW * 0.75;
            doc.setFont('helvetica', 'normal');
            doc.setFontSize(9);
            doc.setTextColor(71, 85, 105);
            doc.text('Mengetahui & Menyetujui,', leftCenter, y, { align: 'center' });
            doc.text(`Palanro, ${tglStr}`, rightCenter, y, { align: 'center' });

            y += 4.5;
            doc.setFont('helvetica', 'bold');
            doc.setTextColor(15, 23, 42);
            doc.text('Kepala Keluarga / Calon Penerima', leftCenter, y, { align: 'center' });
            doc.text('Lurah / Tim Verifikator Bansos', rightCenter, y, { align: 'center' });

            y += 20;
            const namaSign = getText('p-print-sign-warga', '( ............................................ )');
            const nikSign = getText('p-print-sign-nik', '........................................');
            doc.text(namaSign, leftCenter, y, { align: 'center' });
            doc.text('( ............................................ )', rightCenter, y, { align: 'center' });

            y += 4.5;
            doc.setFont('helvetica', 'normal');
            doc.setFontSize(8);
            doc.setTextColor(100, 116, 139);
            doc.text(`NIK: ${nikSign}`, leftCenter, y, { align: 'center' });
            doc.text('NIP. ........................................', rightCenter, y, { align: 'center' });

            // 5. Footer Resmi
            doc.setDrawColor(148, 163, 184);
            doc.setLineWidth(0.3);
            doc.line(marginL, 280, pageW - marginR, 280);
            doc.setFontSize(7.5);
            doc.setTextColor(71, 85, 105);
            doc.text('Pemerintah Kelurahan Palanro, Kec. Mallusetasi, Kab. Barru — Sistem PAL-SIBAS.AI', marginL, 284.5);
            doc.text('Dicetak: {{ date("d/m/Y H:i") }} WITA • Validasi Muskel', pageW - marginR, 284.5, { align: 'right' });

            const rawName = getText('print-td-nama', 'Warga').replace(/[^a-zA-Z0-9_-]+/g, '_');
            doc.save(`Berita-Acara-Palanro-${rawName}.pdf`);

            if (window.triggerToast) {
                triggerToast('Berita Acara PDF berhasil diunduh.', 'success');
            }
        } catch (err) {
            console.error('Gagal membuat PDF:', err);
            window.print();
        } finally {
            if (btnCetakEl) {
                btnCetakEl.disabled = false;
                btnCetakEl.innerHTML = origHtml;
            }
        }
    }

    // Unduh Berita Acara (PDF)
    const btnCetak = document.getElementById('btn-p-cetak');
    if (btnCetak) {
        btnCetak.addEventListener('click', downloadBeritaAcaraPdf);
    }

    // AJAX Simpan ke Database (prediksi_bansos & data_rumahs)
    const btnSimpan = document.getElementById('btn-p-simpan');
    const btnSimpanIcon = document.getElementById('btn-p-simpan-icon');
    const btnSimpanSpinner = document.getElementById('btn-p-simpan-spinner');
    const btnSimpanText = document.getElementById('btn-p-simpan-text');

    if (btnSimpan) {
        btnSimpan.addEventListener('click', async () => {
            let nama = namaInput ? namaInput.value.trim() : '';
            let nik = nikInput ? nikInput.value.trim() : '';
            let noKk = noKkInput ? noKkInput.value.trim() : '';

            // Validasi data input kependudukan riil
            if (!nama) {
                if (window.triggerToast) {
                    triggerToast('Harap masukkan Nama Lengkap Kepala Keluarga sebelum menyimpan.', 'warning');
                } else {
                    showNotification("Data Belum Lengkap", "Harap isi Nama Lengkap Kepala Keluarga.", false);
                }
                if (namaInput) {
                    namaInput.focus();
                    namaInput.classList.add('border-rose-500', 'ring-2', 'ring-rose-300');
                    setTimeout(() => namaInput.classList.remove('border-rose-500', 'ring-2', 'ring-rose-300'), 3000);
                }
                return;
            }

            if (!nik || nik.length < 16) {
                if (window.triggerToast) {
                    triggerToast('Harap masukkan NIK 16 digit yang valid sesuai KTP.', 'warning');
                } else {
                    showNotification("NIK Tidak Valid", "Harap isi Nomor Induk Kependudukan (NIK) 16 digit.", false);
                }
                if (nikInput) {
                    nikInput.focus();
                    nikInput.classList.add('border-rose-500', 'ring-2', 'ring-rose-300');
                    setTimeout(() => nikInput.classList.remove('border-rose-500', 'ring-2', 'ring-rose-300'), 3000);
                }
                return;
            }

            if (!currentCalculation.isAssessed && (!dindingSelect || !dindingSelect.value || dindingSelect.value === '')) {
                if (window.triggerToast) {
                    triggerToast('Harap unggah foto fisik hunian terlebih dahulu. Ke-4 indikator akan dianalisis dan terpilih otomatis dari foto.', 'warning');
                } else {
                    showNotification("Foto Belum Diunggah", "Harap unggah foto fisik hunian untuk mengisi ke-4 indikator secara otomatis.", false);
                }
                return;
            }

            const optDinding = dindingSelect.options[dindingSelect.selectedIndex];
            const optLantai = lantaiSelect.options[lantaiSelect.selectedIndex];
            const optRuang = ruangTamuSelect.options[ruangTamuSelect.selectedIndex];
            const optListrik = listrikSelect.options[listrikSelect.selectedIndex];

            const formData = new FormData();
            formData.append('nama_warga', nama);
            formData.append('nik', nik);
            formData.append('no_kk', noKk);
            formData.append('lingkungan', lingkInput ? lingkInput.value : 'Palanro');
            formData.append('rt', document.getElementById('p-rt') ? document.getElementById('p-rt').value : '01');
            formData.append('rw', document.getElementById('p-rw') ? document.getElementById('p-rw').value : '01');
            formData.append('jumlah_jiwa', jiwaInput ? parseInt(jiwaInput.value) || 4 : 4);
            formData.append('catatan', catatanInput && catatanInput.value.trim() ? catatanInput.value.trim() : 'Asesmen AI Prediksi Bansos Palanro');
            const assessedSides = [dindingSelect, lantaiSelect, ruangTamuSelect, listrikSelect]
                .filter(sel => sel && sel.value !== '').length;
            formData.append('assessed_sides', assessedSides > 0 ? assessedSides : 4);
            formData.append('x1_dinding', parseFloat(dindingSelect.value) || 0);
            formData.append('x2_lantai', parseFloat(lantaiSelect.value) || 0);
            formData.append('x3_ruang_tamu', parseFloat(ruangTamuSelect.value) || 0);
            formData.append('x4_listrik', parseFloat(listrikSelect.value) || 0);
            formData.append('label_dinding', optDinding ? (optDinding.getAttribute('data-label') || optDinding.text) : '');
            formData.append('label_lantai', optLantai ? (optLantai.getAttribute('data-label') || optLantai.text) : '');
            formData.append('label_ruang', optRuang ? (optRuang.getAttribute('data-label') || optRuang.text) : '');
            formData.append('label_listrik', optListrik ? (optListrik.getAttribute('data-label') || optListrik.text) : '');

            // Ambil berkas foto dari file yang sedang aktif (mendukung multi-foto)
            if (currentUploadedFiles && currentUploadedFiles.length > 0) {
                currentUploadedFiles.forEach((f) => {
                    formData.append('fotos[]', f);
                });
                formData.append('foto_analisa', currentUploadedFiles[0]);
            } else {
                const fileUpload = currentFotoFile || (tahap2FotoInput && tahap2FotoInput.files[0]) || (fotoInput && fotoInput.files[0]);
                if (fileUpload) {
                    formData.append('foto_analisa', fileUpload);
                }
            }

            // Tampilkan Loading State pada tombol Simpan
            btnSimpan.disabled = true;
            if (btnSimpanIcon) btnSimpanIcon.classList.add('hidden');
            if (btnSimpanSpinner) btnSimpanSpinner.classList.remove('hidden');
            if (btnSimpanText) btnSimpanText.textContent = 'Menyimpan...';

            try {
                const response = await fetch("{{ route('prediksi.simpan') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const result = await response.json();

                if (response.ok && result.success) {
                    // Isi data modal sukses
                    const idPred = result.data.id_prediksi || ('REG-' + Date.now());
                    const mId = document.getElementById('modal-id-prediksi');
                    const mNama = document.getElementById('modal-nama-warga');
                    const mNikLingk = document.getElementById('modal-nik-lingk');
                    const mSkor = document.getElementById('modal-skor-ai');
                    const mRekom = document.getElementById('modal-rekomendasi');

                    if (mId) mId.textContent = '#' + idPred;
                    if (mNama) mNama.textContent = result.data.nama_warga;
                    if (mNikLingk) mNikLingk.textContent = `${result.data.nik} - Lingk. ${result.data.lingkungan}`;
                    if (mSkor) mSkor.textContent = `${result.data.total_skor}%`;
                    if (mRekom) mRekom.textContent = result.data.rekomendasi_program;

                    // Tampilkan Popup Modal Sukses
                    const modalSukses = document.getElementById('p-modal-sukses');
                    if (modalSukses) {
                        modalSukses.classList.remove('hidden');
                        modalSukses.style.display = 'flex';
                    }

                    showNotification(
                        "Tersimpan!", 
                        `Prediksi AI untuk ${result.data.nama_warga} berhasil disimpan.`
                    );
                } else {
                    const errorMsg = result.message || 'Gagal menyimpan data ke database.';
                    showNotification("Gagal Menyimpan", errorMsg, false);
                    if (window.triggerToast) { triggerToast(errorMsg, 'error'); }
                }
            } catch (err) {
                console.error(err);
                showNotification("Terjadi Kesalahan", "Tidak dapat terhubung ke server database.", false);
                if (window.triggerToast) { triggerToast('Koneksi gagal: ' + err.message, 'error'); }
            } finally {
                btnSimpan.disabled = false;
                if (btnSimpanIcon) btnSimpanIcon.classList.remove('hidden');
                if (btnSimpanSpinner) btnSimpanSpinner.classList.add('hidden');
                if (btnSimpanText) btnSimpanText.textContent = 'Simpan Prediksi';
            }
        });
    }

    // =========================================================================
    // AKSES KAMERA LANGSUNG (WebRTC + Fallback Native Camera Mobile)
    // =========================================================================
    const cameraModal = document.getElementById('p-camera-modal');
    const cameraVideo = document.getElementById('p-camera-video');
    const cameraCanvas = document.getElementById('p-camera-canvas');
    const cameraLoading = document.getElementById('p-camera-loading');
    const cameraFallbackBox = document.getElementById('p-camera-fallback-box');
    const cameraErrorMsg = document.getElementById('p-camera-error-msg');
    const cameraFallbackInput = document.getElementById('p-camera-fallback-input');
    const btnCameraRetry = document.getElementById('btn-p-camera-retry');
    const btnCameraClose = document.getElementById('btn-p-camera-close');
    const btnCameraCancel = document.getElementById('btn-p-camera-cancel');
    const btnCameraSwitch = document.getElementById('btn-p-camera-switch');
    const btnCameraCapture = document.getElementById('btn-p-camera-capture');
    let activeCameraStream = null;
    let currentFacingMode = 'environment';

    function stopCameraStream() {
        if (activeCameraStream) {
            activeCameraStream.getTracks().forEach(track => track.stop());
            activeCameraStream = null;
        }
        if (cameraVideo) {
            cameraVideo.srcObject = null;
        }
    }

    function closeCameraModal() {
        stopCameraStream();
        if (cameraModal) {
            cameraModal.classList.add('hidden');
            cameraModal.classList.remove('flex');
        }
    }

    async function startCameraStream() {
        stopCameraStream();
        if (cameraFallbackBox) cameraFallbackBox.classList.add('hidden');
        if (cameraLoading) cameraLoading.classList.remove('hidden');

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            if (cameraLoading) cameraLoading.classList.add('hidden');
            if (cameraErrorMsg) cameraErrorMsg.textContent = 'Kamera live tidak didukung di browser ini. Tekan tombol di bawah untuk membuka kamera bawaan perangkat.';
            if (cameraFallbackBox) cameraFallbackBox.classList.remove('hidden');
            return;
        }

        try {
            const stream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: { ideal: currentFacingMode }, width: { ideal: 1280 }, height: { ideal: 960 } },
                audio: false
            });
            activeCameraStream = stream;
            if (cameraVideo) {
                cameraVideo.srcObject = stream;
                await cameraVideo.play();
            }
            if (cameraLoading) cameraLoading.classList.add('hidden');
        } catch (err) {
            console.warn('WebRTC camera unavailable:', err);
            if (cameraLoading) cameraLoading.classList.add('hidden');
            if (cameraErrorMsg) {
                cameraErrorMsg.textContent = 'Izin kamera browser ditutup atau ditolak. Izinkan akses kamera di pengaturan situs atau tekan "Buka Kamera Bawaan" di bawah.';
            }
            if (cameraFallbackBox) cameraFallbackBox.classList.remove('hidden');
        }
    }

    function openCameraModal(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        if (!cameraModal) return;
        cameraModal.classList.remove('hidden');
        cameraModal.classList.add('flex');
        startCameraStream();
    }

    ['btn-p-tahap2-camera', 'btn-p-tahap2-camera-add', 'btn-p-kanan-camera'].forEach(id => {
        const btn = document.getElementById(id);
        if (btn) btn.addEventListener('click', openCameraModal);
    });

    if (btnCameraClose) btnCameraClose.addEventListener('click', closeCameraModal);
    if (btnCameraCancel) btnCameraCancel.addEventListener('click', closeCameraModal);
    if (btnCameraRetry) btnCameraRetry.addEventListener('click', startCameraStream);

    if (btnCameraSwitch) {
        btnCameraSwitch.addEventListener('click', () => {
            currentFacingMode = currentFacingMode === 'environment' ? 'user' : 'environment';
            startCameraStream();
        });
    }

    if (btnCameraCapture) {
        btnCameraCapture.addEventListener('click', () => {
            if (!cameraVideo || !cameraCanvas || !cameraVideo.videoWidth) return;
            cameraCanvas.width = cameraVideo.videoWidth;
            cameraCanvas.height = cameraVideo.videoHeight;
            const ctx = cameraCanvas.getContext('2d');
            ctx.drawImage(cameraVideo, 0, 0, cameraCanvas.width, cameraCanvas.height);

            cameraCanvas.toBlob((blob) => {
                if (!blob) return;
                const fileName = `kamera-rumah-${Date.now()}.jpg`;
                const capturedFile = new File([blob], fileName, { type: 'image/jpeg' });
                closeCameraModal();
                processUploadedFiles([capturedFile]);
            }, 'image/jpeg', 0.92);
        });
    }

    if (cameraFallbackInput) {
        cameraFallbackInput.addEventListener('change', (e) => {
            if (e.target.files && e.target.files.length > 0) {
                closeCameraModal();
                processUploadedFiles(e.target.files);
            }
        });
    }

    window.addEventListener('beforeunload', stopCameraStream);

    // Pulihkan evaluasi terakhir dari sessionStorage jika halaman direfresh sebelum/sesudah pengisian
    try {
        const savedEvalRaw = sessionStorage.getItem('palsibas_last_eval');
        if (savedEvalRaw) {
            const savedEval = JSON.parse(savedEvalRaw);
            const hasDbPreselect = [dindingSelect, lantaiSelect, ruangTamuSelect, listrikSelect].some(s => s && s.value !== '');
            if (!hasDbPreselect && savedEval) {
                if (dindingSelect && savedEval.v1 !== undefined && savedEval.v1 !== '') dindingSelect.value = savedEval.v1;
                if (lantaiSelect && savedEval.v2 !== undefined && savedEval.v2 !== '') lantaiSelect.value = savedEval.v2;
                if (ruangTamuSelect && savedEval.v3 !== undefined && savedEval.v3 !== '') ruangTamuSelect.value = savedEval.v3;
                if (listrikSelect && savedEval.v4 !== undefined && savedEval.v4 !== '') listrikSelect.value = savedEval.v4;
            }
        }
    } catch (e) {}

    // Inisialisasi awal saat halaman dibuka
    calculateLinearRegression();
});
</script>
@endsection
