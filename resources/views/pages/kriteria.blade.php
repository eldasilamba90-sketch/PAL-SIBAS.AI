@extends('layouts.app')

@section('title', 'Kriteria & Regulasi Bansos - PAL-SIBAS.AI Palanro')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-6">
        <a href="{{ route('beranda') }}" class="hover:text-blue-800">Beranda</a>
        <span>&rsaquo;</span>
        <span class="text-slate-900 font-bold">Kriteria &amp; Regulasi Bansos</span>
    </nav>

    <!-- Header -->
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-10 pb-6 border-b border-slate-200/90">
        <div>
            <!-- Badge Solid Navy (Sama seperti SIBAS.AI Kelurahan Palanro) -->
            <div class="inline-flex items-center rounded-full bg-blue-900 border border-blue-700/80 px-4 py-1.5 text-xs font-bold text-white shadow-sm">
                STANDAR RESMI KEMENSOS &amp; PUPR
            </div>
            <h1 class="mt-3 text-3xl font-black text-slate-950 sm:text-4xl">
                Kriteria &amp; Regulasi Bantuan Sosial Rumah
            </h1>
            <p class="text-sm text-slate-600 font-medium mt-1.5 max-w-2xl">
                Pedoman teknis pembobotan 4 indikator fisik hunian dan dasar hukum penetapan bansos (PKH, BPNT, Beras CPP) di Kelurahan Palanro, Kec. Mallusetasi, Kab. Barru.
            </p>
        </div>
        <div>
            <a href="{{ route('prediksi') }}" 
               class="inline-flex items-center gap-2 rounded-xl bg-blue-900 hover:bg-blue-800 px-5 py-3 text-xs font-bold text-white shadow-sm transition-all">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <span>Mulai Prediksi Kelayakan</span>
            </a>
        </div>
    </div>

    <!-- 4 Indikator Fisik Hunian -->
    <div class="mb-14">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-xl font-black text-slate-950">4 Indikator Kelayakan Fisik Hunian</h2>
                <p class="text-xs text-slate-500 font-medium mt-0.5">Standar variabel asesmen 4 sisi struktur bangunan di Kelurahan Palanro</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="rounded-full bg-blue-50 border border-blue-200 px-3.5 py-1 text-xs font-bold text-blue-900">
                    Standar Baku PUPR &amp; Kemensos
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
                $metaIcons = [
                    'Kondisi Depan Rumah' => [
                        'sisi' => 'Sisi 1',
                        'barClass' => 'bg-rose-500',
                        'iconBg' => 'bg-rose-100 text-rose-700',
                        'badgeBg' => 'bg-rose-50 border-rose-200 text-rose-700',
                        'dotClass' => 'bg-rose-500',
                        'desc' => 'Ketahanan fasad tampak depan rumah, pintu utama, dan dinding pelindung dari cuaca pesisir Barru.',
                        'regulasi' => 'Permen PUPR 07/2018',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />'
                    ],
                    'Kondisi Samping Kiri' => [
                        'sisi' => 'Sisi 2',
                        'barClass' => 'bg-amber-500',
                        'iconBg' => 'bg-amber-100 text-amber-700',
                        'badgeBg' => 'bg-amber-50 border-amber-200 text-amber-700',
                        'dotClass' => 'bg-amber-500',
                        'desc' => 'Kekuatan dinding samping kiri terhadap risiko celah angin liar, kelembaban tanah, dan pelapukan material.',
                        'regulasi' => 'Standar Rumah Sehat Kemensos',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z" />'
                    ],
                    'Kondisi Samping Kanan' => [
                        'sisi' => 'Sisi 3',
                        'barClass' => 'bg-blue-600',
                        'iconBg' => 'bg-blue-100 text-blue-700',
                        'badgeBg' => 'bg-blue-50 border-blue-200 text-blue-700',
                        'dotClass' => 'bg-blue-600',
                        'desc' => 'Integritas struktur sisi kanan hunian terhadap penurunan fondasi, kemiringan tiang, dan retak dinding.',
                        'regulasi' => 'Permensos No. 20/2019',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />'
                    ],
                    'Kondisi Belakang Rumah' => [
                        'sisi' => 'Sisi 4',
                        'barClass' => 'bg-teal-600',
                        'iconBg' => 'bg-teal-100 text-teal-700',
                        'badgeBg' => 'bg-teal-50 border-teal-200 text-teal-700',
                        'dotClass' => 'bg-teal-600',
                        'desc' => 'Kerapatan dinding belakang hunian, proteksi area dapur/sanitasi keluarga, dan ketahanan terhadap cuaca.',
                        'regulasi' => 'DTKS Terpadu Kemensos',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />'
                    ],
                ];
                $colorCycle = [
                    ['sisi' => 'Sisi 1', 'barClass' => 'bg-rose-500', 'iconBg' => 'bg-rose-100 text-rose-700', 'badgeBg' => 'bg-rose-50 border-rose-200 text-rose-700', 'dotClass' => 'bg-rose-500', 'desc' => 'Evaluasi kelayakan tampak fisik depan.', 'regulasi' => 'Standar PUPR 07/2018', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />'],
                    ['sisi' => 'Sisi 2', 'barClass' => 'bg-amber-500', 'iconBg' => 'bg-amber-100 text-amber-700', 'badgeBg' => 'bg-amber-50 border-amber-200 text-amber-700', 'dotClass' => 'bg-amber-500', 'desc' => 'Evaluasi kelayakan tampak fisik samping kiri.', 'regulasi' => 'Standar Kemensos RI', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />'],
                    ['sisi' => 'Sisi 3', 'barClass' => 'bg-blue-600', 'iconBg' => 'bg-blue-100 text-blue-700', 'badgeBg' => 'bg-blue-50 border-blue-200 text-blue-700', 'dotClass' => 'bg-blue-600', 'desc' => 'Evaluasi kelayakan tampak fisik samping kanan.', 'regulasi' => 'Permensos No. 20/2019', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />'],
                    ['sisi' => 'Sisi 4', 'barClass' => 'bg-teal-600', 'iconBg' => 'bg-teal-100 text-teal-700', 'badgeBg' => 'bg-teal-50 border-teal-200 text-teal-700', 'dotClass' => 'bg-teal-600', 'desc' => 'Evaluasi kelayakan tampak fisik belakang.', 'regulasi' => 'DTKS Kemensos', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />'],
                ];
            @endphp

            @foreach($kriteriaGrouped as $indikatorName => $items)
                @php
                    $loopIndex = $loop->iteration;
                    $meta = $metaIcons[$indikatorName] ?? $colorCycle[($loopIndex - 1) % count($colorCycle)];
                @endphp
                <div class="group relative overflow-hidden rounded-3xl border border-slate-200/90 bg-white p-6 shadow-xs hover:shadow-md hover:border-slate-300 transition-all duration-200 flex flex-col justify-between">
                    <!-- Accent Line Top -->
                    <div class="absolute top-0 left-0 right-0 h-1.5 {{ $meta['barClass'] }}"></div>

                    <div>
                        <!-- Header Row: Icon & Sisi Pill -->
                        <div class="flex items-center justify-between mb-4 pt-1">
                            <span class="flex h-11 w-11 items-center justify-center rounded-2xl {{ $meta['iconBg'] }} shadow-xs">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    {!! $meta['icon'] !!}
                                </svg>
                            </span>
                            <span class="rounded-full {{ $meta['badgeBg'] }} border px-3 py-1 text-[11px] font-bold">
                                {{ $meta['sisi'] }} - Bobot 25%
                            </span>
                        </div>

                        <!-- Title & Description -->
                        <h3 class="text-base font-extrabold text-slate-950 tracking-tight">
                            {{ $loopIndex }}. {{ $indikatorName }}
                        </h3>
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                            {{ $meta['desc'] }}
                        </p>

                        <!-- Parameter List -->
                        <div class="mt-5 pt-4 border-t border-slate-100">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-2.5">
                                Kategori Parameter Terdata:
                            </span>
                            <div class="space-y-1.5">
                                @foreach($items as $item)
                                    <div class="rounded-xl bg-slate-50/90 hover:bg-slate-100/90 px-3 py-2 text-xs text-slate-700 border border-slate-100 transition-colors">
                                        <span class="font-medium truncate block">{{ $item->sub_kondisi }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Footer: Regulasi & Jumlah Variasi -->
                    <div class="mt-6 pt-3.5 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <div class="flex items-center gap-1.5 text-slate-500 font-medium truncate">
                            <svg class="h-3.5 w-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span class="truncate">{{ $meta['regulasi'] }}</span>
                        </div>
                        <span class="rounded-lg bg-slate-100 font-mono font-bold text-slate-600 px-2.5 py-1 text-[10px] shrink-0">
                            {{ $items->count() }} Variasi
                        </span>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Rangkuman Distribusi Proporsi 4 Sisi Hunian -->
        <div class="mt-6 rounded-3xl border border-slate-200/90 bg-slate-50/80 p-5 sm:p-6 shadow-2xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-blue-900 text-white font-mono font-black text-xs shadow-xs">
                        100%
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-900">Distribusi Proporsi Penilaian 4 Sisi Fisik Hunian</h4>
                        <p class="text-xs text-slate-500 mt-0.5">Masing-masing tampak bangunan memiliki bobot penilaian seimbang (25%) untuk akurasi penetapan bansos.</p>
                    </div>
                </div>
                <div class="flex items-center gap-1.5 font-mono text-xs font-bold text-slate-700 bg-white border border-slate-200 px-3.5 py-1.5 rounded-xl shadow-2xs self-start sm:self-center">
                    <span>4 Sisi &times; 25% = 100% Total Asesmen</span>
                </div>
            </div>

            <!-- Segmented Multi-Color Bar -->
            <div class="mt-4 space-y-1.5">
                <div class="flex h-2.5 w-full overflow-hidden rounded-full bg-slate-200/80 p-0.5 gap-1 shadow-inner">
                    <div class="h-full w-1/4 rounded-full bg-rose-500" title="Tampak Depan: 25%"></div>
                    <div class="h-full w-1/4 rounded-full bg-amber-500" title="Samping Kiri: 25%"></div>
                    <div class="h-full w-1/4 rounded-full bg-blue-600" title="Samping Kanan: 25%"></div>
                    <div class="h-full w-1/4 rounded-full bg-teal-600" title="Belakang: 25%"></div>
                </div>
                <div class="flex items-center justify-between text-[10px] font-bold text-slate-500 px-1 font-mono">
                    <span class="text-rose-600 font-semibold">1. Depan (25%)</span>
                    <span class="text-amber-600 font-semibold">2. Samping Kiri (25%)</span>
                    <span class="text-blue-600 font-semibold">3. Samping Kanan (25%)</span>
                    <span class="text-teal-600 font-semibold">4. Belakang (25%)</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel Standarisasi & Metodologi Evaluasi Lapangan -->
    <div class="mb-14 rounded-3xl border border-slate-200/90 bg-white p-6 sm:p-8 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-6 border-b border-slate-200/90">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 border border-blue-200 px-3 py-1 text-[11px] font-bold text-blue-900">
                    STANDAR OPERASIONAL PROSEDUR (SOP)
                </span>
                <h3 class="text-xl sm:text-2xl font-black mt-2 text-slate-950">
                    Metodologi Evaluasi Fisik Hunian Terpadu
                </h3>
                <p class="text-xs text-slate-600 font-medium mt-1">
                    Standarisasi verifikasi data fisik rumah warga secara terukur dan transparan di Kelurahan Palanro.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <div class="rounded-2xl bg-slate-50 border border-slate-200 px-4 py-2.5 text-center">
                    <span class="text-[10px] text-slate-500 uppercase font-bold block">Wilayah Asesmen</span>
                    <span class="text-sm font-extrabold text-blue-900">5 Lingkungan Palanro</span>
                </div>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6 text-xs">
            <div class="rounded-2xl bg-slate-50 border border-slate-100 p-5 space-y-2">
                <div class="flex items-center gap-2 font-bold text-slate-900">
                    <span class="flex h-7 w-7 items-center justify-center rounded-xl bg-blue-100 text-blue-900 text-xs font-black">1</span>
                    <span>Asesmen Faktual 4 Sisi</span>
                </div>
                <p class="text-slate-600 leading-relaxed text-[11px]">
                    Setiap hunian dievaluasi menyeluruh pada 4 tampak fisik (depan, samping kiri, samping kanan, dan belakang) untuk memastikan tidak ada bagian kerusakan yang terlewat.
                </p>
            </div>

            <div class="rounded-2xl bg-slate-50 border border-slate-100 p-5 space-y-2">
                <div class="flex items-center gap-2 font-bold text-slate-900">
                    <span class="flex h-7 w-7 items-center justify-center rounded-xl bg-emerald-100 text-emerald-900 text-xs font-black">2</span>
                    <span>Standar Regulasi Terpadu</span>
                </div>
                <p class="text-slate-600 leading-relaxed text-[11px]">
                    Indikator kerusakan merujuk langsung pada kriteria Rumah Tidak Layak Huni (RTLH) Kementerian PUPR dan indikator kemiskinan terpadu DTKS Kementerian Sosial RI.
                </p>
            </div>

            <div class="rounded-2xl bg-slate-50 border border-slate-100 p-5 space-y-2">
                <div class="flex items-center gap-2 font-bold text-slate-900">
                    <span class="flex h-7 w-7 items-center justify-center rounded-xl bg-indigo-100 text-indigo-900 text-xs font-black">3</span>
                    <span>Akuntabel &amp; Objektif</span>
                </div>
                <p class="text-slate-600 leading-relaxed text-[11px]">
                    Sistem mengklasifikasikan tingkat kelayakan secara otomatis dan transparan ke dalam desil bantuan sosial resmi tanpa adanya intervensi atau prioritas sepihak.
                </p>
            </div>
        </div>

        <div class="mt-6 pt-5 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs">
            <p class="text-slate-500 font-medium">
                Punya data fisik rumah calon penerima bantuan untuk diverifikasi?
            </p>
            <div class="flex items-center gap-2">
                <a href="{{ route('prediksi') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-900 px-4 py-2 font-bold text-white shadow-xs hover:bg-blue-800 transition-all">
                    <span>Uji Prediksi Kelayakan</span>
                    <svg class="h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
                <a href="{{ route('data-rumah') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2 font-bold text-slate-700 shadow-xs hover:bg-slate-50 transition-all">
                    <span>Lihat Data Rumah Warga</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 3 Regulasi Resmi & Program Bantuan -->
    <div class="mb-14">
        <!-- Header Regulasi Center -->
        <div class="text-center max-w-3xl mx-auto mb-10">
            <div class="inline-flex items-center gap-1.5 rounded-full bg-blue-900/10 border border-blue-900/20 px-3.5 py-1 text-xs font-bold text-blue-950 uppercase tracking-wider shadow-xs mb-2.5">
                <svg class="h-3.5 w-3.5 text-blue-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                <span>Landasan Hukum &amp; Penyaluran Resmi</span>
            </div>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-950 tracking-tight">
                Regulasi &amp; Program Bantuan Pemerintah
            </h2>
            <p class="text-xs sm:text-sm text-slate-600 font-medium mt-2 max-w-2xl mx-auto leading-relaxed">
                Klasifikasi program bantuan sosial berdasarkan ambang batas tingkat kerentanan fisik hunian warga di Kelurahan Palanro.
            </p>
        </div>

        <!-- 3 Cards Trio Symmetrical & Clean (Dikelola dari Panel Admin) -->
        @php
            $kriteriaCardThemes = [
                'rose' => [
                    'cardHover' => 'hover:border-rose-300',
                    'topBar' => 'bg-gradient-to-r from-rose-500 to-rose-600',
                    'badge' => 'bg-rose-600',
                    'titleHover' => 'group-hover:text-rose-700',
                    'alokasiBox' => 'bg-rose-50/70 border-rose-100',
                    'alokasiLabel' => 'text-rose-800',
                    'alokasiVal' => 'text-rose-700',
                    'alokasiUnit' => 'text-rose-600',
                ],
                'amber' => [
                    'cardHover' => 'hover:border-amber-300',
                    'topBar' => 'bg-gradient-to-r from-amber-500 to-amber-600',
                    'badge' => 'bg-amber-600',
                    'titleHover' => 'group-hover:text-amber-700',
                    'alokasiBox' => 'bg-amber-50/70 border-amber-100',
                    'alokasiLabel' => 'text-amber-800',
                    'alokasiVal' => 'text-amber-700',
                    'alokasiUnit' => 'text-amber-600',
                ],
                'blue' => [
                    'cardHover' => 'hover:border-blue-300',
                    'topBar' => 'bg-gradient-to-r from-blue-700 to-blue-900',
                    'badge' => 'bg-blue-900',
                    'titleHover' => 'group-hover:text-blue-900',
                    'alokasiBox' => 'bg-blue-50/70 border-blue-100',
                    'alokasiLabel' => 'text-blue-900',
                    'alokasiVal' => 'text-blue-900',
                    'alokasiUnit' => 'text-blue-700',
                ],
                'emerald' => [
                    'cardHover' => 'hover:border-emerald-300',
                    'topBar' => 'bg-gradient-to-r from-emerald-500 to-emerald-600',
                    'badge' => 'bg-emerald-600',
                    'titleHover' => 'group-hover:text-emerald-700',
                    'alokasiBox' => 'bg-emerald-50/70 border-emerald-100',
                    'alokasiLabel' => 'text-emerald-800',
                    'alokasiVal' => 'text-emerald-700',
                    'alokasiUnit' => 'text-emerald-600',
                ],
                'indigo' => [
                    'cardHover' => 'hover:border-indigo-300',
                    'topBar' => 'bg-gradient-to-r from-indigo-600 to-indigo-700',
                    'badge' => 'bg-indigo-700',
                    'titleHover' => 'group-hover:text-indigo-800',
                    'alokasiBox' => 'bg-indigo-50/70 border-indigo-100',
                    'alokasiLabel' => 'text-indigo-800',
                    'alokasiVal' => 'text-indigo-800',
                    'alokasiUnit' => 'text-indigo-600',
                ],
            ];
        @endphp
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 max-w-7xl mx-auto">
            @foreach($regulasiDesilList ?? [] as $reg)
                @php
                    $t = $kriteriaCardThemes[$reg->warna] ?? $kriteriaCardThemes['rose'];
                @endphp
                <div class="group relative rounded-3xl border border-slate-200/90 bg-white p-6 sm:p-7 shadow-xs hover:shadow-xl {{ $t['cardHover'] }} transition-all duration-200 flex flex-col justify-between overflow-hidden" data-desil-kode="{{ $reg->kode_desil }}">
                    <div class="absolute top-0 left-0 right-0 h-1.5 {{ $t['topBar'] }}"></div>
                    <div>
                        <!-- Header Badges -->
                        <div class="flex items-center justify-between gap-2 pt-1 mb-4">
                            <span class="inline-flex items-center rounded-full {{ $t['badge'] }} px-3 py-1 text-[11px] font-bold text-white shadow-xs">
                                {{ $reg->badge_desil }}
                            </span>
                            <span class="inline-flex items-center rounded-lg bg-slate-100 border border-slate-200 px-2.5 py-1 text-[11px] font-bold text-slate-700">
                                {{ $reg->lembaga }}
                            </span>
                        </div>

                        <!-- Title -->
                        <h3 class="text-base sm:text-lg font-bold text-slate-900 leading-snug {{ $t['titleHover'] }} transition-colors">
                            {{ $reg->judul }}
                        </h3>

                        <!-- Alokasi Box -->
                        <div class="mt-4 rounded-2xl {{ $t['alokasiBox'] }} border p-3.5 flex items-center justify-between">
                            <span class="text-[11px] font-bold {{ $t['alokasiLabel'] }} uppercase tracking-wide">{{ $reg->label_alokasi }}</span>
                            <span class="text-xs sm:text-sm font-extrabold {{ $t['alokasiVal'] }}">
                                {{ $reg->nilai_alokasi }}
                                @if(!empty($reg->satuan_alokasi))
                                    <span class="text-[10px] font-semibold {{ $t['alokasiUnit'] }}">{{ $reg->satuan_alokasi }}</span>
                                @endif
                            </span>
                        </div>

                        <!-- Description -->
                        <p class="text-xs text-slate-600 mt-3.5 leading-relaxed">
                            {{ $reg->deskripsi }}
                        </p>
                    </div>

                    <!-- Footer Dasar Hukum -->
                    <div class="mt-6 pt-3.5 border-t border-slate-100 flex items-center gap-2 text-[11px] text-slate-500">
                        <svg class="h-4 w-4 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span class="truncate"><strong class="text-slate-800">Dasar Hukum:</strong> {{ $reg->dasar_hukum }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Panel Persyaratan Dokumen & Administrasi Wajib Penerima Bansos -->
    <div class="mb-14 rounded-3xl border border-slate-200/90 bg-white p-6 sm:p-8 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-6 border-b border-slate-200/90">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 border border-rose-200 px-3 py-1 text-[11px] font-bold text-rose-800">
                    BERKAS RESMI WAJIB
                </span>
                <h3 class="text-xl sm:text-2xl font-black mt-2 text-slate-950">
                    Persyaratan Dokumen &amp; Administrasi Wajib
                </h3>
                <p class="text-xs text-slate-600 font-medium mt-1">
                    Seluruh calon penerima program bantuan sosial di Kelurahan Palanro wajib melengkapi dan memverifikasi berkas identitas resmi kependudukan.
                </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <span class="rounded-xl bg-blue-900 text-white px-3.5 py-2 text-xs font-bold shadow-xs">
                    KTP Elektronik Wajib Mutlak
                </span>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Dokumen 1: KTP Elektronik (Wajib) -->
            <div class="rounded-2xl border-2 border-rose-200 bg-rose-50/40 p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-rose-600 text-white shadow-xs">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                            </svg>
                        </span>
                        <span class="rounded-full bg-rose-600 text-white px-2.5 py-0.5 text-[10px] font-bold">
                            WAJIB MUTLAK
                        </span>
                    </div>
                    <h4 class="text-sm font-black text-slate-950">1. KTP Elektronik (e-KTP)</h4>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        e-KTP asli Kepala Keluarga dan Pasangan yang masih berlaku dan berdomisili sah di salah satu dari 5 Lingkungan Kelurahan Palanro dengan 16 digit NIK aktif di Dukcapil Barru.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-rose-200/70 text-[11px] font-semibold text-rose-800">
                    Status: Dokumen Identitas Utama
                </div>
            </div>

            <!-- Dokumen 2: Kartu Keluarga (Wajib) -->
            <div class="rounded-2xl border border-slate-200 bg-slate-50/60 p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-900 text-white shadow-xs">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </span>
                        <span class="rounded-full bg-blue-100 text-blue-900 border border-blue-200 px-2.5 py-0.5 text-[10px] font-bold">
                            WAJIB
                        </span>
                    </div>
                    <h4 class="text-sm font-black text-slate-950">2. Kartu Keluarga (KK)</h4>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Fotokopi Kartu Keluarga terbaru yang memuat susunan seluruh anggota keluarga yang bertempat tinggal secara sah dan tetap pada hunian bersangkutan.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-200 text-[11px] font-semibold text-slate-700">
                    Status: Verifikasi Anggota Keluarga
                </div>
            </div>

            <!-- Dokumen 3: Bukti Penguasaan Tanah (Khusus RTLH/BSPS) -->
            <div class="rounded-2xl border border-slate-200 bg-slate-50/60 p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-600 text-white shadow-xs">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </span>
                        <span class="rounded-full bg-amber-100 text-amber-900 border border-amber-200 px-2.5 py-0.5 text-[10px] font-bold">
                            WAJIB RTLH
                        </span>
                    </div>
                    <h4 class="text-sm font-black text-slate-950">3. Bukti Penguasaan Tanah</h4>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Sertifikat Hak Milik (SHM), Girik/Letter C, atau Surat Keterangan Penguasaan Fisik Tanah dari Kelurahan Palanro yang menyatakan tanah bebas sengketa.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-200 text-[11px] font-semibold text-slate-700">
                    Status: Verifikasi Kepemilikan Lahan / Hunian
                </div>
            </div>

            <!-- Dokumen 4: Foto Faktual 4 Sisi Rumah (Wajib) -->
            <div class="rounded-2xl border border-slate-200 bg-slate-50/60 p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-700 text-white shadow-xs">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </span>
                        <span class="rounded-full bg-emerald-100 text-emerald-900 border border-emerald-200 px-2.5 py-0.5 text-[10px] font-bold">
                            WAJIB SURVEI
                        </span>
                    </div>
                    <h4 class="text-sm font-black text-slate-950">4. Foto Faktual 4 Sisi</h4>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        Dokumentasi foto riil kondisi 4 sisi eksterior hunian (Tampak Depan, Samping Kiri, Samping Kanan, dan Belakang) untuk dicocokkan pada verifikasi lapangan.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-200 text-[11px] font-semibold text-slate-700">
                    Status: Bukti Fisik Lapangan
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
