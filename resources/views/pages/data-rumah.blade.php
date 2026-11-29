@extends('layouts.app')

@section('title', 'Data Rumah Warga Palanro - PAL-SIBAS.AI')

@section('content')
<div class="relative w-full overflow-hidden bg-slate-50 text-slate-900 py-10 print:hidden">
    <!-- Ambient Light Effects -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute -top-32 left-1/4 h-[550px] w-[550px] rounded-full bg-blue-600/10 blur-[130px]"></div>
        <div class="absolute top-1/3 -right-24 h-[500px] w-[500px] rounded-full bg-blue-500/10 blur-[140px]"></div>
        <div class="absolute bottom-10 left-10 h-[400px] w-[400px] rounded-full bg-indigo-600/10 blur-[120px]"></div>
    </div>

    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-6 print:hidden">
            <a href="{{ route('beranda') }}" class="hover:text-blue-900 transition-colors">Beranda</a>
            <span>&rsaquo;</span>
            <span class="text-slate-900 font-bold">Data Rumah Warga</span>
        </nav>

        <!-- Flash Alert Notification (Reusable Component) -->
        <div class="print:hidden">
            <x-flash-messages />
        </div>

        <!-- Header -->
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-8 pb-6 border-b border-slate-200/90 print:hidden">
            <div>
                <!-- Badge Solid Navy (Sama seperti SIBAS.AI Kelurahan Palanro) -->
                <div class="inline-flex items-center rounded-full bg-blue-900 border border-blue-700/80 px-4 py-1.5 text-xs font-bold text-white shadow-sm">
                    <span>DATABASE SURVEI LAPANGAN KELURAHAN PALANRO</span>
                </div>
                <h1 class="mt-3 text-3xl font-black text-slate-950 sm:text-4xl tracking-tight">
                    Data Rumah Warga &amp; <span class="text-blue-900 font-black">Hasil Penilaian Kelayakan</span>
                </h1>
                <p class="text-sm text-slate-600 font-medium mt-1.5 max-w-2xl leading-relaxed">
                    Daftar rekapitulasi evaluasi kondisi fisik hunian warga di 4 lingkungan Kelurahan Palanro berdasarkan penilaian indikator pembobotan fisik hunian Kelurahan Palanro.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('prediksi') }}" 
                   class="inline-flex items-center gap-2 rounded-xl bg-blue-900 px-4 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-blue-800 transition-all">
                    <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    <span>Mulai Prediksi Bansos AI</span>
                </a>
            </div>
        </div>

        <!-- 4 Overview Counter Cards (Reusable Component) -->
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4 mb-8">
            <x-kpi-card 
                title="Total Disurvei" 
                :value="$totalDisurvei ?? 0" 
                subvalue="Kelurahan Palanro" 
                variant="primary"
                trend="Survei 4 RW & 14 RT">
                <x-slot:icon>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </x-slot:icon>
            </x-kpi-card>

            <x-kpi-card 
                title="Desil 1: Program PKH" 
                :value="$totalRtlh ?? 0" 
                subvalue="PKH" 
                variant="danger"
                trend="Skor AI &ge; 75 (PKH)">
                <x-slot:icon>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </x-slot:icon>
            </x-kpi-card>

            <x-kpi-card 
                title="Bansos Reguler" 
                :value="$totalBansos ?? 0" 
                subvalue="BPNT & CPP" 
                variant="warning"
                trend="Skor AI 25 &ndash; 74">
                <x-slot:icon>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </x-slot:icon>
            </x-kpi-card>

            <x-kpi-card 
                title="Rumah Layak" 
                :value="$totalLayak ?? 0" 
                subvalue="Mandiri" 
                variant="success"
                trend="Skor AI &lt; 25">
                <x-slot:icon>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </x-slot:icon>
            </x-kpi-card>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="rounded-3xl border border-slate-200/90 bg-white text-slate-900 p-5 shadow-sm mb-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                
                <!-- Search Box -->
                <div class="relative flex-1">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                        <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" id="search-input" placeholder="Cari nama kepala keluarga atau 16 digit NIK warga Palanro..." 
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 py-2.5 pl-10 pr-4 text-xs font-medium text-slate-900 placeholder-slate-400 focus:border-blue-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all">
                </div>

                <!-- Dropdown Filters & Actions -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <!-- Filter Wilayah RW -->
                    <select id="filter-wilayah" 
                            class="rounded-2xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-xs font-semibold text-slate-700 focus:border-blue-600 focus:bg-white focus:outline-none transition-all">
                        <option value="Semua">Semua Wilayah RW (4 RW)</option>
                        <option value="RW 01">RW 01</option>
                        <option value="RW 02">RW 02</option>
                        <option value="RW 03">RW 03</option>
                        <option value="RW 04">RW 04</option>
                    </select>

                    <!-- Filter Status -->
                    <select id="filter-status" 
                            class="rounded-2xl border border-slate-200 bg-slate-50/50 px-3.5 py-2.5 text-xs font-semibold text-slate-700 focus:border-blue-600 focus:bg-white focus:outline-none transition-all">
                        <option value="Semua">Semua Desil &amp; Status</option>
                        <option value="Desil 1: RTLH">Desil 1: Program PKH</option>
                        <option value="Desil 2-3: Bansos">Desil 2-3: BPNT / Beras CPP</option>
                        <option value="Desil 4+: Mandiri">Desil 4+: Mandiri (Layak)</option>
                    </select>

                    <!-- Export CSV Button (Backend Download) -->
                    <a href="{{ route('data-rumah.export') }}" id="btn-export-csv-direct" 
                       class="inline-flex items-center gap-1.5 rounded-2xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-bold text-slate-700 shadow-xs hover:bg-slate-50 hover:border-slate-300 transition-all">
                        <svg class="h-3.5 w-3.5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Unduh CSV</span>
                    </a>
                </div>

            </div>
        </div>

        <!-- Data Table Card -->
        <div class="overflow-hidden rounded-3xl border border-slate-200/90 bg-white text-slate-900 shadow-sm backdrop-blur-md">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1020px] text-left text-xs text-slate-700">
                    <thead class="border-b border-slate-200 bg-slate-900 uppercase tracking-wider text-white text-[11px] font-bold">
                        <tr>
                            <th class="px-6 py-4 w-[280px] min-w-[260px] whitespace-nowrap">Calon Penerima</th>
                            <th class="px-6 py-4 w-[180px] min-w-[170px] whitespace-nowrap">Wilayah RT / RW</th>
                            <th class="px-6 py-4 min-w-[280px] whitespace-nowrap">Kondisi 4 Indikator Fisik</th>
                            <th class="px-6 py-4 w-[170px] min-w-[160px] whitespace-nowrap">Tingkat Kerentanan</th>
                            <th class="px-6 py-4 w-[190px] min-w-[180px] whitespace-nowrap">Rekomendasi Bantuan</th>
                            <th class="px-6 py-4 w-[100px] min-w-[100px] text-center whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100" id="table-body">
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
                        @forelse($dataRumahs as $rumah)
                            @php
                                $maskedNama = $maskName($rumah->nama);
                                $maskedNik = $maskNik($rumah->nik);
                                $skor = (float)$rumah->skor_ai;
                                if ($skor >= 75 || str_contains($rumah->rekomendasi, 'Desil 1') || str_contains($rumah->rekomendasi, 'RTLH') || str_contains($rumah->rekomendasi, 'BSPS')) {
                                    $statusCat = 'Desil 1: RTLH';
                                    $badgeColor = 'rose';
                                } elseif ($skor >= 25 || str_contains($rumah->rekomendasi, 'Desil 2') || str_contains($rumah->rekomendasi, 'Desil 3') || str_contains($rumah->rekomendasi, 'BPNT') || str_contains($rumah->rekomendasi, 'PKH')) {
                                    $statusCat = 'Desil 2-3: Bansos';
                                    $badgeColor = 'amber';
                                } else {
                                    $statusCat = 'Desil 4+: Mandiri';
                                    $badgeColor = 'emerald';
                                }

                                $cleanTxt = function($str) {
                                    return trim(preg_replace('/\s*(\(\+?\d+.*?\)|bobot:\s*\+?\d+)/i', '', $str ?? ''));
                                };
                                $txtDinding = $cleanTxt($rumah->dinding) ?: 'Tembok / Bata';
                                $txtLantai = $cleanTxt($rumah->lantai) ?: 'Semen Plesteran';
                                $txtRuang = $cleanTxt($rumah->ruang_tamu) ?: 'Sekat Permanen';
                                $txtListrik = $cleanTxt($rumah->listrik) ?: 'PLN Bersubsidi';
                            @endphp
                            <tr class="data-rumah-row hover:bg-slate-50 transition-colors"
                                data-id="{{ $rumah->id }}"
                                data-name="{{ strtolower($rumah->nama) }}" 
                                data-masked-name="{{ $maskedNama }}"
                                data-nik="{{ $rumah->nik }}" 
                                data-masked-nik="{{ $maskedNik }}"
                                data-lingkungan="{{ $rumah->lingkungan }}" 
                                data-rt="{{ $rumah->rt ?? '01' }}"
                                data-rw="{{ $rumah->rw ?? '01' }}"
                                data-rt-rw="RT {{ $rumah->rt ?? '01' }} / RW {{ $rumah->rw ?? '01' }}"
                                data-alamat-lengkap="Kelurahan Palanro, RT {{ str_pad($rumah->rt ?? '01', 2, '0', STR_PAD_LEFT) }} / RW {{ str_pad($rumah->rw ?? '01', 2, '0', STR_PAD_LEFT) }}"
                                data-status="{{ $statusCat }}"
                                data-dinding="{{ $txtDinding }}" 
                                data-lantai="{{ $txtLantai }}" 
                                data-ruang="{{ $txtRuang }}" 
                                data-listrik="{{ $txtListrik }}"
                                data-score="{{ round($skor) }}" 
                                data-jiwa="{{ $rumah->jumlah_jiwa ?? 4 }}" 
                                data-rekomendasi="{{ $rumah->rekomendasi }}">
                                <td class="px-6 py-4 align-middle">
                                    <div class="font-extrabold text-slate-900 text-sm tracking-tight">{{ $rumah->nama }}</div>
                                    <div class="font-mono text-[11px] text-slate-500 mt-1 flex items-center gap-1.5 flex-wrap">
                                        <span>NIK: <span class="font-semibold text-slate-700">{{ $maskedNik }}</span></span>
                                        <span class="text-slate-300">|</span>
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
                                        <span class="text-slate-900 font-semibold">{{ Str::limit($txtDinding, 28) }}</span>, 
                                        <span class="text-slate-700">{{ Str::limit($txtLantai, 24) }}</span>
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-1 leading-snug">
                                        <span>{{ Str::limit($txtRuang, 28) }}</span>, 
                                        <span>{{ Str::limit($txtListrik, 24) }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 align-middle whitespace-nowrap">
                                    <div class="flex items-baseline gap-1 font-mono">
                                        <span class="text-sm font-black text-{{ $badgeColor }}-600">{{ round($skor) }}%</span>
                                        <span class="text-[11px] font-bold text-slate-400">/ 100</span>
                                    </div>
                                    <div class="h-1.5 w-24 overflow-hidden rounded-full bg-slate-100 mt-1.5">
                                        <div class="h-full bg-{{ $badgeColor }}-500 rounded-full" style="width: {{ min(100, max(5, round($skor))) }}%;"></div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 align-middle whitespace-nowrap">
                                    <x-badge :type="$statusCat" :text="$statusCat" />
                                </td>
                                <td class="px-6 py-4 align-middle text-center whitespace-nowrap">
                                    <a href="{{ route('data-rumah.detail', $rumah->id) }}" class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-bold text-slate-700 shadow-xs hover:bg-blue-50 hover:border-blue-300 hover:text-blue-900 transition-all">
                                        <span>Detail</span>
                                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-500 text-xs">
                                    Belum ada data survei rumah warga di database.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            <!-- Empty Results State -->
            <div id="no-results" class="hidden flex flex-col items-center justify-center p-12 text-center">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-blue-900 border border-blue-100 mb-3">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h4 class="text-sm font-black text-slate-800">Tidak ada data rumah yang cocok</h4>
                <p class="text-xs text-slate-500 mt-1">Silakan sesuaikan kata kunci pencarian atau filter lingkungan.</p>
            </div>

            <!-- Table Footer -->
            <div class="flex flex-col sm:flex-row items-center justify-between border-t border-slate-200 bg-slate-50/70 px-5 py-4 gap-3 text-xs">
                <div class="text-slate-600 font-medium">
                    Menampilkan <span id="count-visible" class="font-bold text-slate-900">{{ count($dataRumahs) }}</span> dari <span class="font-bold text-slate-900">{{ $totalDisurvei }}</span> rumah terdata di Kelurahan Palanro
                </div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center rounded-lg bg-white border border-slate-200 px-3 py-1.5 font-bold text-slate-700 shadow-xs">
                        Status Sinkronisasi Aktif (Database Real-time)
                    </span>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('search-input');
        const filterWilayah = document.getElementById('filter-wilayah');
        const filterStatus = document.getElementById('filter-status');
        const rows = document.querySelectorAll('.data-rumah-row');
        const noResults = document.getElementById('no-results');
        const countVisible = document.getElementById('count-visible');

        function filterTable() {
            const query = (searchInput ? searchInput.value.toLowerCase().trim() : '');
            const wilayah = (filterWilayah ? filterWilayah.value : 'Semua');
            const status = (filterStatus ? filterStatus.value : 'Semua');

            let visibleCount = 0;

            rows.forEach(row => {
                const name = row.getAttribute('data-name') || '';
                const nik = row.getAttribute('data-nik') || '';
                const ling = row.getAttribute('data-lingkungan') || '';
                const rtRw = (row.getAttribute('data-rt-rw') || '').toLowerCase();
                const st = row.getAttribute('data-status') || '';

                const matchesQuery = !query || name.includes(query) || nik.includes(query) || ling.toLowerCase().includes(query) || rtRw.includes(query);
                const matchesWilayah = (wilayah === 'Semua') || (ling === wilayah);
                const matchesStatus = (status === 'Semua') || (st === status);

                if (matchesQuery && matchesWilayah && matchesStatus) {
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

        if (searchInput) searchInput.addEventListener('input', filterTable);
        if (filterWilayah) filterWilayah.addEventListener('change', filterTable);
        if (filterStatus) filterStatus.addEventListener('change', filterTable);
    });
</script>
@endsection
