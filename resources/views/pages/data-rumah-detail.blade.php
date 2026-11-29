@extends('layouts.app')

@section('title', 'Detail Rumah Warga ' . ($rumah->nama ?? '') . ' - PAL-SIBAS.AI')

@section('content')
@php
    $rtPad = str_pad($rumah->rt ?? '01', 2, '0', STR_PAD_LEFT);
    $rwPad = str_pad($rumah->rw ?? '01', 2, '0', STR_PAD_LEFT);
    $nikStr = (string) ($rumah->nik ?? '');
    $lenNik = strlen($nikStr);
    if ($lenNik >= 12) {
        $maskedNik = substr($nikStr, 0, 6) . '******' . substr($nikStr, -4);
    } elseif ($lenNik >= 6) {
        $maskedNik = substr($nikStr, 0, 2) . '****' . substr($nikStr, -2);
    } else {
        $maskedNik = '****************';
    }
    $sisiTerunggah = collect($fotoSisiList)->filter(fn($v) => !empty($v))->count();
    $berkasDone = (!empty($rumah->foto_ktp) ? 1 : 0)
        + (!empty($rumah->foto_kk) ? 1 : 0)
        + (!empty($rumah->dokumen_tanah) ? 1 : 0)
        + ($sisiTerunggah === 4 ? 1 : 0);
@endphp

<div class="relative w-full overflow-hidden bg-slate-50 text-slate-900 py-10 print:hidden">
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute -top-32 left-1/4 h-[500px] w-[500px] rounded-full bg-blue-600/10 blur-[130px]"></div>
        <div class="absolute bottom-10 right-10 h-[420px] w-[420px] rounded-full bg-indigo-600/10 blur-[120px]"></div>
    </div>

    <div class="relative z-10 mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Breadcrumb -->
        <nav class="flex items-center gap-2 text-xs font-medium text-slate-500">
            <a href="{{ route('beranda') }}" class="hover:text-blue-900 transition-colors">Beranda</a>
            <span>&rsaquo;</span>
            <a href="{{ route('data-rumah') }}" class="hover:text-blue-900 transition-colors">Data Rumah Warga</a>
            <span>&rsaquo;</span>
            <span class="text-slate-900 font-bold">Detail Rumah #{{ $rumah->id }}</span>
        </nav>

        <!-- Header & Action Bar -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-200/90 pb-5">
            <div>
                <span class="inline-flex items-center rounded-full bg-blue-900 px-3 py-1 text-[11px] font-bold text-white shadow-xs">
                    PROFIL EVALUASI HUNIAN #{{ $rumah->id }}
                </span>
                <h1 class="mt-2.5 text-2xl sm:text-3xl font-black text-slate-950 tracking-tight">
                    {{ $rumah->nama }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 font-medium mt-1">
                    Kelurahan Palanro, Kecamatan Mallusetasi, Kabupaten Barru &mdash; RT {{ $rtPad }} / RW {{ $rwPad }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('data-rumah') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 shadow-xs hover:bg-slate-100 transition-all">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Kembali ke Data Rumah</span>
                </a>
                <button type="button" onclick="window.print()" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-900 hover:bg-blue-800 text-white px-4 py-2 text-xs font-bold shadow-xs transition-all cursor-pointer">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak Lembar Verifikasi</span>
                </button>
            </div>
        </div>

        <!-- Grid Utama: Identitas + Skor Kelayakan -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Identitas Calon Penerima -->
            <div class="lg:col-span-7 rounded-3xl border border-slate-200/90 bg-white p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-sm font-black text-slate-900">1. Identitas Calon Penerima</h2>
                    <span class="rounded-lg bg-slate-100 border border-slate-200 px-2.5 py-0.5 text-[11px] font-bold text-slate-700">
                        {{ $rumah->status_muskel ?? 'Verifikasi Lapangan' }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div class="rounded-2xl bg-slate-50 border border-slate-100 p-3.5">
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Nama Kepala Keluarga</span>
                        <div class="font-bold text-slate-900 text-sm mt-0.5">{{ $rumah->nama }}</div>
                    </div>
                    <div class="rounded-2xl bg-slate-50 border border-slate-100 p-3.5">
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">NIK</span>
                        <div class="font-mono font-bold text-slate-900 text-sm mt-0.5">{{ $maskedNik }}</div>
                    </div>
                    <div class="rounded-2xl bg-slate-50 border border-slate-100 p-3.5">
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Wilayah RT / RW</span>
                        <div class="font-mono font-bold text-blue-800 text-sm mt-0.5">RT {{ $rtPad }} / RW {{ $rwPad }} ({{ $rumah->lingkungan ?? 'Palanro' }})</div>
                    </div>
                    <div class="rounded-2xl bg-slate-50 border border-slate-100 p-3.5">
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Tanggungan Keluarga</span>
                        <div class="font-bold text-slate-900 text-sm mt-0.5">{{ $rumah->jumlah_jiwa ?? 4 }} Jiwa</div>
                    </div>
                </div>

                @if(!empty($rumah->catatan))
                    <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-3.5 text-xs">
                        <span class="text-[10px] font-bold uppercase text-slate-500 block mb-1">Catatan Survei Lapangan</span>
                        <p class="text-slate-700 leading-relaxed">{{ $rumah->catatan }}</p>
                    </div>
                @endif
            </div>

            <!-- Skor Kerentanan & Rekomendasi Desil -->
            <div class="lg:col-span-5 rounded-3xl border border-blue-200/90 bg-gradient-to-br from-blue-950 via-blue-900 to-slate-900 text-white p-6 shadow-md flex flex-col justify-between space-y-5">
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-blue-200">Hasil Penilaian Model AI OLS</span>
                        <x-badge :type="$statusCat" :text="$statusCat" />
                    </div>
                    <div class="flex items-baseline gap-2 pt-2">
                        <span class="font-mono text-5xl font-black text-white">{{ round($skor) }}</span>
                        <span class="text-sm font-bold text-blue-200">/ 100 Poin</span>
                    </div>
                    <div class="h-2 w-full rounded-full bg-white/15 overflow-hidden">
                        <div class="h-full rounded-full bg-emerald-400" style="width: {{ min(100, max(5, round($skor))) }}%;"></div>
                    </div>
                </div>

                <div class="rounded-2xl bg-white/10 border border-white/15 p-4 space-y-1">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-blue-200 block">Rekomendasi Program Bantuan</span>
                    <div class="text-base font-black text-white">{{ $rumah->rekomendasi }}</div>
                </div>
            </div>
        </div>

        <!-- Rincian 4 Indikator Fisik Hunian -->
        <div class="rounded-3xl border border-slate-200/90 bg-white p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h2 class="text-sm font-black text-slate-900">2. Rincian Evaluasi 4 Sisi Fisik Hunian</h2>
                <span class="text-[11px] font-mono text-slate-500">Bobot Maksimal 100 Poin (25 / Sisi)</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($indikatorList as $ind)
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4 flex flex-col justify-between space-y-2">
                        <div>
                            <div class="text-[11px] font-bold text-slate-500">{{ $ind['judul'] }}</div>
                            <div class="text-xs font-bold text-slate-900 mt-1 leading-snug">{{ $ind['kondisi'] }}</div>
                        </div>
                        <div class="pt-2 border-t border-slate-200/70 flex items-center justify-between text-xs font-mono">
                            <span class="text-slate-400 text-[10px]">Bobot Nilai</span>
                            <span class="font-extrabold {{ $ind['bobot'] >= 25 ? 'text-rose-600' : ($ind['bobot'] >= 15 ? 'text-amber-600' : 'text-emerald-600') }}">
                                +{{ $ind['bobot'] }} Poin
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Kelengkapan Berkas Resmi Wajib -->
        <div class="rounded-3xl border border-slate-200/90 bg-white p-6 shadow-xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <div>
                    <h2 class="text-sm font-black text-slate-900">3. Status Kelengkapan Berkas Resmi Wajib</h2>
                    <p class="text-[11px] text-slate-500">Status kelengkapan 4 dokumen resmi sesuai ketentuan Kelurahan Palanro.</p>
                </div>
                <span class="inline-flex items-center rounded-lg px-2.5 py-1 text-xs font-mono font-bold {{ $berkasDone === 4 ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                    {{ $berkasDone }} / 4 Berkas Terpenuhi
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                <div class="rounded-2xl border p-3.5 {{ !empty($rumah->foto_ktp) ? 'border-emerald-200 bg-emerald-50/50' : 'border-slate-200 bg-slate-50' }}">
                    <div class="font-bold text-slate-900">1. e-KTP</div>
                    <div class="text-[11px] mt-1 font-semibold {{ !empty($rumah->foto_ktp) ? 'text-emerald-700' : 'text-slate-400' }}">
                        {{ !empty($rumah->foto_ktp) ? 'Terverifikasi / Terlampir' : 'Belum diunggah' }}
                    </div>
                </div>
                <div class="rounded-2xl border p-3.5 {{ !empty($rumah->foto_kk) ? 'border-emerald-200 bg-emerald-50/50' : 'border-slate-200 bg-slate-50' }}">
                    <div class="font-bold text-slate-900">2. Kartu Keluarga (KK)</div>
                    <div class="text-[11px] mt-1 font-semibold {{ !empty($rumah->foto_kk) ? 'text-emerald-700' : 'text-slate-400' }}">
                        {{ !empty($rumah->foto_kk) ? 'Terverifikasi / Terlampir' : 'Belum diunggah' }}
                    </div>
                </div>
                <div class="rounded-2xl border p-3.5 {{ !empty($rumah->dokumen_tanah) ? 'border-emerald-200 bg-emerald-50/50' : 'border-slate-200 bg-slate-50' }}">
                    <div class="font-bold text-slate-900">3. Bukti Penguasaan Tanah</div>
                    <div class="text-[11px] mt-1 font-semibold {{ !empty($rumah->dokumen_tanah) ? 'text-emerald-700' : 'text-slate-400' }}">
                        {{ !empty($rumah->dokumen_tanah) ? 'Terverifikasi / Terlampir' : 'Belum diunggah' }}
                    </div>
                </div>
                <div class="rounded-2xl border p-3.5 {{ $sisiTerunggah === 4 ? 'border-emerald-200 bg-emerald-50/50' : 'border-slate-200 bg-slate-50' }}">
                    <div class="font-bold text-slate-900">4. Foto 4 Sisi Rumah</div>
                    <div class="text-[11px] mt-1 font-semibold {{ $sisiTerunggah === 4 ? 'text-emerald-700' : ($sisiTerunggah > 0 ? 'text-amber-700' : 'text-slate-400') }}">
                        {{ $sisiTerunggah }} / 4 Sisi Foto Tersedia
                    </div>
                </div>
            </div>

            @if($sisiTerunggah > 0)
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                    @foreach($fotoSisiList as $sisiNama => $sisiPath)
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-2 text-center">
                            @if(!empty($sisiPath))
                                <a href="{{ asset('storage/' . $sisiPath) }}" target="_blank" class="block">
                                    <img src="{{ asset('storage/' . $sisiPath) }}" alt="{{ $sisiNama }}" class="h-28 w-full rounded-xl object-cover border border-slate-200">
                                    <span class="block text-[11px] font-bold text-emerald-700 mt-1.5">{{ $sisiNama }}</span>
                                </a>
                            @else
                                <div class="h-28 w-full rounded-xl bg-slate-100 border border-dashed border-slate-300 flex items-center justify-center text-[11px] text-slate-400">Belum ada</div>
                                <span class="block text-[11px] font-medium text-slate-500 mt-1.5">{{ $sisiNama }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</div>

<!-- ========================================================================================= -->
<!-- DOKUMEN CETAK RESMI: LEMBAR VERIFIKASI FISIK HUNIAN (HANYA MUNCUL SAAT PRINT)              -->
<!-- ========================================================================================= -->
<div id="print-detail-dokumen" class="hidden print:flex print:flex-col print:justify-between print:min-h-[260mm] w-full max-w-4xl mx-auto bg-white p-6 text-slate-900 font-sans">
    <div>
        <div class="mb-4 border-b-[3px] border-slate-900 pb-0.5">
            <div class="border-b border-slate-900 pb-3">
                <div class="flex items-center justify-between gap-4">
                    <img src="{{ asset('images/logo-barru-original.png') }}" alt="Logo Kabupaten Barru" class="h-18 w-auto object-contain shrink-0">
                    <div class="flex-1 text-center leading-tight">
                        <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-slate-800">Pemerintah Kabupaten Barru</p>
                        <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-700 mt-0.5">Kecamatan Mallusetasi</p>
                        <h2 class="text-lg font-black uppercase text-slate-950 tracking-wide mt-0.5">Kelurahan Palanro</h2>
                        <p class="text-[9.5px] text-slate-600 font-medium mt-1">Jl. Andi Bau Massepe, Kel. Palanro, Kec. Mallusetasi, Kab. Barru, Sulawesi Selatan 90753</p>
                        <p class="text-[8.5px] text-slate-500 mt-0.5">Basis Data Evaluasi Kelayakan Bantuan Sosial (PKH, BPNT, Beras CPP) &mdash; PAL-SIBAS.AI</p>
                    </div>
                    <img src="{{ asset('images/logo-palanro-symbol.png') }}" alt="Logo PAL-SIBAS.AI" class="h-14 w-auto object-contain shrink-0 opacity-90">
                </div>
            </div>
        </div>

        <div class="text-center my-4">
            <h1 class="text-sm font-black uppercase tracking-wider text-slate-900 underline">LEMBAR VERIFIKASI FISIK HUNIAN &amp; HASIL EVALUASI BANSOS</h1>
            <p class="text-[10px] text-slate-600 font-mono mt-1">
                Nomor: 460/VERIF-PLR/{{ date('Ymd') }}/{{ str_pad($rumah->id, 3, '0', STR_PAD_LEFT) }} &bull; Dicetak: {{ date('d F Y, H:i') }} WITA
            </p>
        </div>

        <p class="text-[11px] text-slate-700 leading-relaxed mb-3">
            Berikut adalah data hasil verifikasi survei lapangan dan evaluasi kelayakan bantuan sosial hunian warga di wilayah Kelurahan Palanro, Kecamatan Mallusetasi, Kabupaten Barru:
        </p>

        <table class="w-full text-left border-collapse border border-slate-400 mb-4 text-[10px]">
            <tbody>
                <tr class="bg-slate-100 border-b border-slate-300">
                    <td colspan="4" class="p-1.5 font-bold uppercase text-slate-800">I. Identitas Calon Penerima Bantuan</td>
                </tr>
                <tr class="border-b border-slate-300">
                    <td class="p-1.5 font-bold bg-slate-50 w-1/4">Nama Kepala Keluarga</td>
                    <td class="p-1.5 w-1/4 font-bold">{{ $rumah->nama }}</td>
                    <td class="p-1.5 font-bold bg-slate-50 w-1/4">Wilayah RT / RW</td>
                    <td class="p-1.5 w-1/4">RT {{ $rtPad }} / RW {{ $rwPad }}</td>
                </tr>
                <tr class="border-b border-slate-300">
                    <td class="p-1.5 font-bold bg-slate-50">NIK</td>
                    <td class="p-1.5 font-mono">{{ $maskedNik }}</td>
                    <td class="p-1.5 font-bold bg-slate-50">Jumlah Tanggungan</td>
                    <td class="p-1.5">{{ $rumah->jumlah_jiwa ?? 4 }} Jiwa</td>
                </tr>

                <tr class="bg-slate-100 border-b border-slate-300">
                    <td colspan="4" class="p-1.5 font-bold uppercase text-slate-800">II. Hasil Asesmen 4 Sisi Fisik Hunian</td>
                </tr>
                <tr class="border-b border-slate-300">
                    <td class="p-1.5 font-bold bg-slate-50">Kondisi Tampak Depan</td>
                    <td class="p-1.5">{{ $indikatorList[0]['kondisi'] }} (+{{ $indikatorList[0]['bobot'] }})</td>
                    <td class="p-1.5 font-bold bg-slate-50">Kondisi Samping Kiri</td>
                    <td class="p-1.5">{{ $indikatorList[1]['kondisi'] }} (+{{ $indikatorList[1]['bobot'] }})</td>
                </tr>
                <tr class="border-b border-slate-300">
                    <td class="p-1.5 font-bold bg-slate-50">Kondisi Samping Kanan</td>
                    <td class="p-1.5">{{ $indikatorList[2]['kondisi'] }} (+{{ $indikatorList[2]['bobot'] }})</td>
                    <td class="p-1.5 font-bold bg-slate-50">Kondisi Belakang Rumah</td>
                    <td class="p-1.5">{{ $indikatorList[3]['kondisi'] }} (+{{ $indikatorList[3]['bobot'] }})</td>
                </tr>

                <tr class="bg-slate-100 border-b border-slate-300">
                    <td colspan="4" class="p-1.5 font-bold uppercase text-slate-800">III. Rekomendasi Program Terpilih</td>
                </tr>
                <tr class="bg-slate-50 border-b border-slate-400">
                    <td class="p-2 font-bold text-slate-900">Total Skor Kerentanan AI</td>
                    <td class="p-2 font-mono font-bold text-slate-900 text-xs">{{ round($skor) }} / 100</td>
                    <td class="p-2 font-bold text-slate-900">Keputusan Rekomendasi</td>
                    <td class="p-2 font-bold text-slate-900">{{ $rumah->rekomendasi }}</td>
                </tr>
            </tbody>
        </table>

        <div class="grid grid-cols-2 gap-8 text-center mt-6 text-xs break-inside-avoid">
            <div>
                <p class="font-medium text-slate-600">Mengetahui &amp; Menyetujui,</p>
                <p class="font-bold text-slate-900 mt-0.5">Kepala Keluarga / Warga</p>
                <div class="h-16"></div>
                <p class="font-bold text-slate-900 underline uppercase">( {{ $rumah->nama }} )</p>
                <p class="text-[10px] text-slate-500">NIK: {{ $maskedNik }}</p>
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

    <div class="print-doc-footer mt-8 pt-2.5 border-t border-slate-400 flex items-center justify-between gap-4 text-[8.5px] text-slate-600 break-inside-avoid">
        <div>
            <span class="font-bold text-slate-800">Pemerintah Kelurahan Palanro, Kec. Mallusetasi, Kab. Barru</span> &mdash;
            Dokumen resmi lembar verifikasi bantuan sosial melalui sistem PAL-SIBAS.AI.
        </div>
        <div class="font-mono text-right shrink-0">
            Dicetak: {{ date('d/m/Y H:i') }} WITA &bull; Validasi Muskel
        </div>
    </div>
</div>
@endsection
