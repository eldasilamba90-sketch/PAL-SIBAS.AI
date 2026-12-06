@extends('layouts.app')

@section('title', 'Tim Pengembang (Developer) | PAL-SIBAS.AI Kelurahan Palanro')

@section('content')
<div class="relative overflow-hidden">
    <!-- Foto Latar Belakang Halaman Developer -->
    <div style="position:absolute;inset:0;z-index:0;pointer-events:none;background-image:url('{{ asset('images/hero-palanro-bg.jpg') }}');background-size:cover;background-position:center;background-attachment:fixed;opacity:0.14;"></div>
    <div style="position:absolute;inset:0;z-index:0;pointer-events:none;background:linear-gradient(180deg, rgba(248,250,252,0.75) 0%, rgba(255,255,255,0.88) 50%, rgba(248,250,252,0.92) 100%);"></div>

<div class="relative mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8" style="z-index:1;">

    <!-- Breadcrumb -->
    <nav class="mb-6 flex items-center gap-2 text-xs font-medium text-slate-500" aria-label="Breadcrumb">
        <a href="{{ route('beranda') }}" class="inline-flex items-center gap-1 hover:text-blue-900 transition-colors">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span>Beranda</span>
        </a>
        <span>&rsaquo;</span>
        <span class="font-bold text-blue-700">Developer</span>
    </nav>

    <!-- Header Tim Pengembang -->
    <div class="mb-12 rounded-3xl border border-slate-200/90 bg-white p-6 sm:p-10 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 border border-blue-200 px-3 py-1 text-[11px] font-bold text-blue-800 uppercase tracking-wider">
                    <svg class="h-3.5 w-3.5 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                    </svg>
                    <span>KKNT UNDIPA MAKASSAR 2026</span>
                </span>
                <h1 class="mt-3 text-3xl sm:text-4xl font-black tracking-tight text-slate-950 leading-tight">
                    Tim Pengembang Sistem Digital
                    <span class="block text-blue-600">PAL-SIBAS.AI</span>
                </h1>
                <p class="mt-3 text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Website dan Sistem Informasi Pelayanan Publik PAL-SIBAS.AI Kelurahan Palanro ini dirancang dan dikembangkan sebagai wujud pengabdian masyarakat mahasiswa <strong>Kuliah Kerja Nyata Tematik (KKNT) Universitas Dipa (UNDIPA) Makassar Tahun 2026</strong> di Kecamatan Mallusetasi, Kabupaten Barru.
                </p>
            </div>
            <div class="shrink-0 flex justify-start md:justify-end">
                <div class="flex h-28 w-28 sm:h-32 sm:w-32 items-center justify-center rounded-3xl border border-slate-200 bg-white p-4 shadow-sm">
                    <img src="{{ asset('images/logo-undipa.png') }}" alt="Logo Universitas Dipa Makassar" class="h-full w-auto object-contain">
                </div>
            </div>
        </div>
    </div>

    <!-- Bagan Struktur Organisasi Tim (Statis 8 Anggota) -->
    <style>
        .dev-flip-card {
            perspective: 1000px;
            height: 228px;
            cursor: pointer;
        }
        .dev-flip-inner {
            position: relative;
            width: 100%;
            height: 100%;
            transform-style: preserve-3d;
            transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .dev-flip-card:hover .dev-flip-inner,
        .dev-flip-card.is-flipped .dev-flip-inner {
            transform: rotateY(180deg);
        }
        .dev-flip-front,
        .dev-flip-back {
            position: absolute;
            inset: 0;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
            border-radius: 16px;
            padding: 22px 18px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .dev-flip-front {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.05);
        }
        .dev-flip-back {
            transform: rotateY(180deg);
            background: linear-gradient(145deg, #07152e 0%, #1e3a8a 100%);
            border: 1px solid rgba(59, 130, 246, 0.45);
            box-shadow: 0 12px 28px rgba(7, 21, 46, 0.25);
            color: #ffffff;
        }
        .dev-photo-box {
            margin: 0 auto 14px;
            width: 140px;
            height: 175px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            border: 2px dashed #cbd5e1;
            background-color: #f8fafc;
            color: #94a3b8;
        }
        .dev-photo-box-back {
            margin: 0 auto 14px;
            width: 108px;
            height: 132px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            border: 2px dashed rgba(147, 197, 253, 0.45);
            background-color: rgba(255, 255, 255, 0.08);
            color: #bfdbfe;
        }
        .dev-conn-3, .dev-conn-2 {
            position: relative;
            height: 44px;
            width: 100%;
        }
        .dev-conn-stem-top {
            position: absolute;
            left: 50%;
            top: 0;
            height: 22px;
            width: 2px;
            transform: translateX(-50%);
            background-color: #cbd5e1;
        }
        .dev-conn-3-bar {
            position: absolute;
            left: 16.6667%;
            right: 16.6667%;
            top: 22px;
            height: 2px;
            background-color: #cbd5e1;
        }
        .dev-conn-2-bar {
            position: absolute;
            left: 25%;
            right: 25%;
            top: 22px;
            height: 2px;
            background-color: #cbd5e1;
        }
        .dev-conn-drop {
            position: absolute;
            top: 22px;
            height: 22px;
            width: 2px;
            transform: translateX(-50%);
            background-color: #cbd5e1;
        }
        @media (max-width: 639px) {
            .dev-conn-3, .dev-conn-2 { display: none; }
        }
    </style>

    <div class="rounded-3xl border border-slate-200/90 bg-white p-6 sm:p-10 shadow-sm">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 border border-blue-200 px-3.5 py-1 text-[11px] font-bold text-blue-800 uppercase tracking-wider">
                <svg class="h-3.5 w-3.5 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>STRUKTUR ORGANISASI TIM</span>
            </span>
            <h2 class="mt-3 text-2xl sm:text-3xl font-black text-slate-950 tracking-tight">
                Bagan Struktur KKNT UNDIPA Makassar 2026
            </h2>
            <p class="mt-1.5 text-xs sm:text-sm text-slate-500 font-medium">
                Susunan anggota tim Kuliah Kerja Nyata Tematik Kelurahan Palanro.
            </p>
        </div>

        <div class="max-w-5xl mx-auto">

            <!-- Baris 1: 3 Anggota -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <!-- Anggota 1 -->
                <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-xs hover:shadow-md transition-all">
                    <div class="dev-photo-box" style="border: 2px solid #e2e8f0; overflow: hidden; padding: 0;">
                        <img src="{{ asset('images/team/jessica-agnesya-uria.jpg') }}" alt="JESSICA AGNESYA URIA" style="width: 100%; height: 100%; object-fit: cover; object-position: center 22%;">
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">JESSICA AGNESYA URIA</h3>
                </div>

                <!-- Anggota 2 -->
                <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-xs hover:shadow-md transition-all">
                    <div class="dev-photo-box" style="border: 2px solid #e2e8f0; overflow: hidden; padding: 0;">
                        <img src="{{ asset('images/team/elda-silamba.jpg') }}" alt="ELDA SILAMBA" style="width: 100%; height: 100%; object-fit: cover; object-position: center 75%;">
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">ELDA SILAMBA</h3>
                </div>

                <!-- Anggota 3 -->
                <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-xs hover:shadow-md transition-all">
                    <div class="dev-photo-box" style="border: 2px solid #e2e8f0; overflow: hidden; padding: 0;">
                        <img src="{{ asset('images/team/fransiska-tumanan.jpg') }}" alt="FRANSISKA TUMANAN" style="width: 100%; height: 100%; object-fit: cover; object-position: center 22%;">
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">FRANSISKA TUMANAN</h3>
                </div>
            </div>

            <!-- Garis Penghubung Baris 1 ke Baris 2 -->
            <div class="dev-conn-3">
                <div class="dev-conn-stem-top"></div>
                <div class="dev-conn-3-bar"></div>
                <div class="dev-conn-drop" style="left: 16.6667%;"></div>
                <div class="dev-conn-drop" style="left: 50%;"></div>
                <div class="dev-conn-drop" style="left: 83.3333%;"></div>
            </div>
            <div class="sm:hidden h-6"></div>

            <!-- Baris 2: 3 Anggota -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <!-- Anggota 4 -->
                <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-xs hover:shadow-md transition-all">
                    <div class="dev-photo-box" style="border: 2px solid #e2e8f0; overflow: hidden; padding: 0;">
                        <img src="{{ asset('images/team/ahmad-raihan.jpg') }}" alt="AHMAD RAIHAN NOOR AZHAR" style="width: 100%; height: 100%; object-fit: cover; object-position: center 22%;">
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">AHMAD RAIHAN NOOR AZHAR</h3>
                </div>

                <!-- Anggota 5 -->
                <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-xs hover:shadow-md transition-all">
                    <div class="dev-photo-box" style="border: 2px solid #e2e8f0; overflow: hidden; padding: 0;">
                        <img src="{{ asset('images/team/jurnalia-altirsa-madeten.jpg') }}" alt="JURNALIA ALTIRSA MADETEN" style="width: 100%; height: 100%; object-fit: cover; object-position: center 22%;">
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">JURNALIA ALTIRSA MADETEN</h3>
                </div>

                <!-- Anggota 6 -->
                <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-xs hover:shadow-md transition-all">
                    <div class="dev-photo-box" style="border: 2px solid #e2e8f0; overflow: hidden; padding: 0;">
                        <img src="{{ asset('images/team/rahil-rahmat-hamid.jpg') }}" alt="RAHIL RAHMAT HAMID" style="width: 100%; height: 100%; object-fit: cover; object-position: center 22%;">
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">RAHIL RAHMAT HAMID</h3>
                </div>
            </div>

            <!-- Garis Penghubung Baris 2 ke Baris 3 -->
            <div class="dev-conn-2">
                <div class="dev-conn-stem-top"></div>
                <div class="dev-conn-2-bar"></div>
                <div class="dev-conn-drop" style="left: 25%;"></div>
                <div class="dev-conn-drop" style="left: 75%;"></div>
            </div>
            <div class="sm:hidden h-6"></div>

            <!-- Baris 3: 2 Anggota -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 max-w-2xl mx-auto">
                <!-- Anggota 7 -->
                <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-xs hover:shadow-md transition-all">
                    <div class="dev-photo-box" style="border: 2px solid #e2e8f0; overflow: hidden; padding: 0;">
                        <img src="{{ asset('images/team/giovano-hizkia-lati.jpg') }}" alt="GIOVANO HIZKIA LATI" style="width: 100%; height: 100%; object-fit: cover; object-position: center 22%;">
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">GIOVANO HIZKIA LATI</h3>
                </div>

                <!-- Anggota 8 -->
                <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-xs hover:shadow-md transition-all">
                    <div class="dev-photo-box" style="border: 2px solid #e2e8f0; overflow: hidden; padding: 0;">
                        <img src="{{ asset('images/team/euanggelion-kodo-todingan.jpg') }}" alt="EUANGGELION KODO TODINGAN" style="width: 100%; height: 100%; object-fit: cover; object-position: center 22%;">
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">EUANGGELION KODO TODINGAN</h3>
                </div>
            </div>

        </div>
    </div>

    <!-- Galeri Slide Dokumentasi Kegiatan (Statis 6 Slide) -->
    <style>
        #dev-gallery-stage {
            position: relative;
            overflow: hidden;
            border-radius: 24px;
            background: linear-gradient(180deg, #07152e 0%, #051024 60%, #040b18 100%);
            padding: 44px 16px 34px;
            border: 1px solid rgba(30, 58, 138, 0.45);
            box-shadow: 0 20px 45px rgba(2, 6, 23, 0.35);
            user-select: none;
        }
        .dev-gallery-track {
            position: relative;
            margin: 0 auto;
            height: 460px;
            max-width: 1200px;
            display: flex;
            align-items: center;
            justify-content: center;
            perspective: 1200px;
        }
        .dev-gallery-card {
            position: absolute;
            width: 620px;
            height: 430px;
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.16);
            box-shadow: 0 24px 50px rgba(0, 0, 0, 0.55);
            transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.5s ease;
            cursor: pointer;
        }
        .dev-gallery-badge {
            position: absolute;
            top: 14px;
            left: 14px;
            border-radius: 9999px;
            background: rgba(0, 0, 0, 0.55);
            padding: 4px 10px;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.92);
        }
        .dev-gallery-center {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            padding-bottom: 36px;
        }
        .dev-gallery-icon-box {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.16);
            margin-bottom: 10px;
        }
        .dev-gallery-caption {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            padding: 20px;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.85) 0%, rgba(0, 0, 0, 0.4) 60%, transparent 100%);
        }
        .dev-gallery-nav-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 9999px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            cursor: pointer;
            transition: background 0.2s ease;
        }
        .dev-gallery-nav-btn:hover {
            background: rgba(255, 255, 255, 0.22);
        }
        .dev-gal-dot {
            height: 8px;
            width: 8px;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.3);
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .dev-gal-dot.active {
            width: 24px;
            background: #38bdf8;
        }
        @media (max-width: 639px) {
            .dev-gallery-track { height: 320px; }
            .dev-gallery-card { width: 320px; height: 290px; }
        }
    </style>

    <div style="margin-top: 56px;">
        <div class="text-center max-w-2xl mx-auto" style="margin-bottom: 32px;">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 border border-blue-200 px-3.5 py-1 text-[11px] font-bold text-blue-800 uppercase tracking-wider">
                <svg class="h-3.5 w-3.5 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>DOKUMENTASI KEGIATAN</span>
            </span>
            <h2 class="mt-3 text-2xl sm:text-3xl font-black text-slate-950 tracking-tight">
                Galeri KKNT UNDIPA Makassar 2026
            </h2>
            <p class="mt-1.5 text-xs sm:text-sm text-slate-500 font-medium">
                Geser ke kiri/kanan atau gunakan tombol navigasi untuk melihat galeri dokumentasi kegiatan.
            </p>
        </div>

        <div id="dev-gallery-stage">
            <div class="dev-gallery-track">

                <!-- Slide 1 -->
                <div class="dev-gallery-card" style="background: #071b33;" data-index="0">
                    <img src="{{ asset('images/galeri/galeri-1.jpg') }}" alt="" aria-hidden="true" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;filter:blur(18px) brightness(0.45);transform:scale(1.1);">
                    <img src="{{ asset('images/galeri/galeri-1.jpg') }}" alt="Kegiatan Tim KKNT" style="position:absolute;inset:0;width:100%;height:100%;object-fit:contain;z-index:1;">
                    <span class="dev-gallery-badge" style="z-index:2;">01 / 06</span>
                    <div class="dev-gallery-caption" style="z-index:2;">
                        <h3 style="font-size:15px;font-weight:700;color:#fff;margin:0;">Kegiatan Tim KKNT</h3>
                        <p style="font-size:12px;font-weight:500;color:#7dd3fc;margin:4px 0 0;">Kelurahan Palanro, Kab. Barru</p>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="dev-gallery-card" style="background: #07292a;" data-index="1">
                    <img src="{{ asset('images/galeri/galeri-2.jpg') }}" alt="" aria-hidden="true" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;filter:blur(18px) brightness(0.45);transform:scale(1.1);">
                    <img src="{{ asset('images/galeri/galeri-2.jpg') }}" alt="Survei &amp; Pendataan Lapangan" style="position:absolute;inset:0;width:100%;height:100%;object-fit:contain;z-index:1;">
                    <span class="dev-gallery-badge" style="z-index:2;">02 / 06</span>
                    <div class="dev-gallery-caption" style="z-index:2;">
                        <h3 style="font-size:15px;font-weight:700;color:#fff;margin:0;">Survei &amp; Pendataan Lapangan</h3>
                        <p style="font-size:12px;font-weight:500;color:#6ee7b7;margin:4px 0 0;">Bersama Staf Kelurahan Palanro</p>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="dev-gallery-card" style="background: #14133d;" data-index="2">
                    <img src="{{ asset('images/galeri/galeri-3.jpg') }}" alt="" aria-hidden="true" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;filter:blur(18px) brightness(0.45);transform:scale(1.1);">
                    <img src="{{ asset('images/galeri/galeri-3.jpg') }}" alt="Pengembangan Sistem PAL-SIBAS.AI" style="position:absolute;inset:0;width:100%;height:100%;object-fit:contain;z-index:1;">
                    <span class="dev-gallery-badge" style="z-index:2;">03 / 06</span>
                    <div class="dev-gallery-caption" style="z-index:2;">
                        <h3 style="font-size:15px;font-weight:700;color:#fff;margin:0;">Pengembangan Sistem PAL-SIBAS.AI</h3>
                        <p style="font-size:12px;font-weight:500;color:#a5b4fc;margin:4px 0 0;">Tim KKNT UNDIPA Makassar 2026</p>
                    </div>
                </div>

                <!-- Slide 4 -->
                <div class="dev-gallery-card" style="background: #472009;" data-index="3">
                    <img src="{{ asset('images/galeri/galeri-4.jpg') }}" alt="" aria-hidden="true" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;filter:blur(18px) brightness(0.45);transform:scale(1.1);">
                    <img src="{{ asset('images/galeri/galeri-4.jpg') }}" alt="Sosialisasi Layanan Digital" style="position:absolute;inset:0;width:100%;height:100%;object-fit:contain;z-index:1;">
                    <span class="dev-gallery-badge" style="z-index:2;">04 / 06</span>
                    <div class="dev-gallery-caption" style="z-index:2;">
                        <h3 style="font-size:15px;font-weight:700;color:#fff;margin:0;">Sosialisasi Layanan Digital</h3>
                        <p style="font-size:12px;font-weight:500;color:#fcd34d;margin:4px 0 0;">Bersama Warga Kelurahan Palanro</p>
                    </div>
                </div>

                <!-- Slide 5 -->
                <div class="dev-gallery-card" style="background: #3d091f;" data-index="4">
                    <img src="{{ asset('images/galeri/galeri-5.jpg') }}" alt="" aria-hidden="true" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;filter:blur(18px) brightness(0.45);transform:scale(1.1);">
                    <img src="{{ asset('images/galeri/galeri-5.jpg') }}" alt="Dokumentasi Tim KKNT" style="position:absolute;inset:0;width:100%;height:100%;object-fit:contain;z-index:1;">
                    <span class="dev-gallery-badge" style="z-index:2;">05 / 06</span>
                    <div class="dev-gallery-caption" style="z-index:2;">
                        <h3 style="font-size:15px;font-weight:700;color:#fff;margin:0;">Dokumentasi Tim KKNT</h3>
                        <p style="font-size:12px;font-weight:500;color:#fda4af;margin:4px 0 0;">KKNT UNDIPA Makassar 2026</p>
                    </div>
                </div>

                <!-- Slide 6 -->
                <div class="dev-gallery-card" style="background: #071b33;" data-index="5">
                    <img src="{{ asset('images/galeri/galeri-6.jpg') }}" alt="" aria-hidden="true" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;filter:blur(18px) brightness(0.45);transform:scale(1.1);">
                    <img src="{{ asset('images/galeri/galeri-6.jpg') }}" alt="Kebersamaan Tim KKNT" style="position:absolute;inset:0;width:100%;height:100%;object-fit:contain;z-index:1;">
                    <span class="dev-gallery-badge" style="z-index:2;">06 / 06</span>
                    <div class="dev-gallery-caption" style="z-index:2;">
                        <h3 style="font-size:15px;font-weight:700;color:#fff;margin:0;">Kebersamaan Tim KKNT</h3>
                        <p style="font-size:12px;font-weight:500;color:#7dd3fc;margin:4px 0 0;">KKNT UNDIPA Makassar 2026</p>
                    </div>
                </div>

            </div>

            <!-- Kontrol Navigasi Bawah (< • • • • >) -->
            <div style="margin-top:22px;display:flex;align-items:center;justify-content:center;gap:14px;">
                <button type="button" id="dev-gal-prev" class="dev-gallery-nav-btn" aria-label="Slide sebelumnya">
                    <svg style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                <div id="dev-gal-dots" style="display:flex;align-items:center;gap:8px;">
                    <button type="button" data-dot="0" class="dev-gal-dot active" aria-label="Slide 1"></button>
                    <button type="button" data-dot="1" class="dev-gal-dot" aria-label="Slide 2"></button>
                    <button type="button" data-dot="2" class="dev-gal-dot" aria-label="Slide 3"></button>
                    <button type="button" data-dot="3" class="dev-gal-dot" aria-label="Slide 4"></button>
                    <button type="button" data-dot="4" class="dev-gal-dot" aria-label="Slide 5"></button>
                    <button type="button" data-dot="5" class="dev-gal-dot" aria-label="Slide 6"></button>
                </div>

                <button type="button" id="dev-gal-next" class="dev-gallery-nav-btn" aria-label="Slide berikutnya">
                    <svg style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const cards = Array.from(document.querySelectorAll('.dev-gallery-card'));
    const dots = Array.from(document.querySelectorAll('.dev-gal-dot'));
    const btnPrev = document.getElementById('dev-gal-prev');
    const btnNext = document.getElementById('dev-gal-next');
    const stage = document.getElementById('dev-gallery-stage');
    if (!cards.length) return;

    let activeIdx = 0;
    const total = cards.length;
    let autoPlayTimer = null;

    function updateGallery() {
        const isMobile = window.innerWidth < 640;
        const offsetX = isMobile ? 175 : 390;

        cards.forEach((card, i) => {
            let diff = i - activeIdx;
            if (diff > total / 2) diff -= total;
            if (diff < -total / 2) diff += total;

            if (diff === 0) {
                card.style.transform = 'translateX(0px) scale(1) rotateY(0deg)';
                card.style.zIndex = '30';
                card.style.opacity = '1';
                card.style.pointerEvents = 'auto';
            } else if (diff === -1 || diff === 1) {
                const rot = diff < 0 ? 14 : -14;
                card.style.transform = `translateX(${diff * offsetX}px) scale(0.84) rotateY(${rot}deg)`;
                card.style.zIndex = '20';
                card.style.opacity = '0.72';
                card.style.pointerEvents = 'auto';
            } else {
                const dir = diff < 0 ? -1 : 1;
                card.style.transform = `translateX(${dir * offsetX * 1.5}px) scale(0.7)`;
                card.style.zIndex = '10';
                card.style.opacity = '0';
                card.style.pointerEvents = 'none';
            }
        });

        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === activeIdx);
        });
    }

    function startAutoPlay() {
        stopAutoPlay();
        autoPlayTimer = setInterval(() => {
            activeIdx = (activeIdx + 1) % total;
            updateGallery();
        }, 5000);
    }

    function stopAutoPlay() {
        if (autoPlayTimer) {
            clearInterval(autoPlayTimer);
            autoPlayTimer = null;
        }
    }

    cards.forEach((card, i) => {
        card.addEventListener('click', () => {
            if (i !== activeIdx) {
                activeIdx = i;
                updateGallery();
                startAutoPlay();
            }
        });
    });

    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => {
            activeIdx = i;
            updateGallery();
            startAutoPlay();
        });
    });

    if (btnPrev) btnPrev.addEventListener('click', () => { activeIdx = (activeIdx - 1 + total) % total; updateGallery(); startAutoPlay(); });
    if (btnNext) btnNext.addEventListener('click', () => { activeIdx = (activeIdx + 1) % total; updateGallery(); startAutoPlay(); });

    let touchStartX = 0;
    if (stage) {
        stage.addEventListener('mouseenter', stopAutoPlay);
        stage.addEventListener('mouseleave', startAutoPlay);
        stage.addEventListener('touchstart', (e) => { touchStartX = e.changedTouches[0].screenX; }, { passive: true });
        stage.addEventListener('touchend', (e) => {
            const dx = e.changedTouches[0].screenX - touchStartX;
            if (Math.abs(dx) > 40) {
                activeIdx = dx < 0 ? (activeIdx + 1) % total : (activeIdx - 1 + total) % total;
                updateGallery();
                startAutoPlay();
            }
        }, { passive: true });
    }

    window.addEventListener('resize', updateGallery);
    updateGallery();
    startAutoPlay();
});
</script>

<!-- Pemutar Musik Latar Otomatis Halaman Developer -->
<audio id="dev-bgm-audio" src="{{ asset('storage/' . rawurlencode('Balai-Balai, Kopi, dan Tiga Website (Palanro 2026).mp3')) }}" autoplay loop preload="auto"></audio>

<button type="button" id="dev-bgm-toggle" title="Putar / Jeda Musik Latar"
    style="position:fixed;right:20px;bottom:20px;z-index:50;display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border-radius:9999px;background:rgba(7,21,46,0.92);color:#ffffff;border:1px solid rgba(56,189,248,0.45);box-shadow:0 10px 25px rgba(2,6,23,0.35);font-size:12px;font-weight:700;cursor:pointer;backdrop-filter:blur(8px);transition:transform 0.2s ease,background 0.2s ease;">
    <span id="dev-bgm-icon" style="display:inline-flex;align-items:center;justify-content:center;width:22px;height:22px;border-radius:9999px;background:#0284c7;color:#fff;">
        <svg style="width:12px;height:12px;" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
    </span>
    <span id="dev-bgm-label" style="max-width:190px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">Memutar Musik...</span>
</button>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const audio = document.getElementById('dev-bgm-audio');
    const toggleBtn = document.getElementById('dev-bgm-toggle');
    const iconWrap = document.getElementById('dev-bgm-icon');
    const labelEl = document.getElementById('dev-bgm-label');
    if (!audio || !toggleBtn) return;

    audio.volume = 0.65;
    let userPaused = false;

    const iconPlay = '<svg style="width:12px;height:12px;" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>';
    const iconPause = '<svg style="width:12px;height:12px;" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>';

    function syncBgmUi() {
        const playing = !audio.paused && !audio.ended;
        iconWrap.innerHTML = playing ? iconPause : iconPlay;
        iconWrap.style.background = playing ? '#10b981' : '#0284c7';
        labelEl.textContent = playing ? 'Balai-Balai, Kopi... (Aktif)' : 'Klik untuk Putar Musik';
    }

    function tryPlayAudio() {
        if (userPaused) return;
        const p = audio.play();
        if (p && typeof p.then === 'function') {
            p.then(() => {
                syncBgmUi();
                removeUnlockListeners();
            }).catch(() => {
                syncBgmUi();
            });
        }
    }

    function unlockOnInteraction() {
        if (!userPaused && audio.paused) {
            tryPlayAudio();
        }
    }

    const unlockEvents = ['pointerdown', 'click', 'touchstart', 'keydown'];
    function removeUnlockListeners() {
        unlockEvents.forEach((evt) => document.removeEventListener(evt, unlockOnInteraction, true));
    }
    unlockEvents.forEach((evt) => document.addEventListener(evt, unlockOnInteraction, { capture: true, passive: true }));

    toggleBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        if (audio.paused) {
            userPaused = false;
            tryPlayAudio();
        } else {
            userPaused = true;
            audio.pause();
            syncBgmUi();
        }
    });

    audio.addEventListener('play', syncBgmUi);
    audio.addEventListener('pause', syncBgmUi);

    syncBgmUi();
    tryPlayAudio();
});
</script>
@endsection
