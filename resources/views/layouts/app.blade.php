<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'PAL-SIBAS.AI - Prediksi Bansos Rumah Palanro')</title>
    <meta name="description" content="Platform Informasi dan Prediksi Kelayakan Bantuan Sosial Rumah Tidak Layak Huni (RTLH) berbasis Kecerdasan Buatan di Kelurahan Palanro, Barru.">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ url('/sitemap.xml') }}">
    <link rel="alternate" type="text/plain" title="LLMs Context" href="{{ url('/llms.txt') }}">
    <link rel="alternate" type="application/json" title="Structured SEO Metadata" href="{{ url('/seo.json') }}">
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "GovernmentService",
        "name": "PAL-SIBAS.AI - Kelurahan Palanro",
        "url": "{{ url('/') }}",
        "serviceType": "Evaluasi Kelayakan Bantuan Sosial Hunian Warga (Beras CPP, BPNT, PKH)",
        "areaServed": "Kelurahan Palanro, Kecamatan Mallusetasi, Kabupaten Barru"
    }
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }
        html, body {
            overflow-x: hidden !important;
            overflow-x: clip !important;
            max-width: 100% !important;
            width: 100% !important;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }

        /* Custom Elegant Select Arrow Styling */
        select,
        .form-select {
            appearance: none !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e") !important;
            background-position: right 0.85rem center !important;
            background-repeat: no-repeat !important;
            background-size: 1.15em 1.15em !important;
            padding-right: 2.75rem !important;
            cursor: pointer;
        }
        select:focus,
        .form-select:focus {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%232563eb' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.75' d='m6 8 4 4 4-4'/%3e%3c/svg%3e") !important;
        }

        /* Optimasi Tampilan Cetak Resmi (Print/PDF) */
        @page {
            size: A4 portrait;
            margin: 0mm !important;
        }
        @media print {
            header,
            footer,
            nav,
            .print\:hidden,
            .no-print {
                display: none !important;
            }

            body {
                background: #ffffff !important;
                color: #0f172a !important;
                padding: 12mm 14mm !important;
                margin: 0 !important;
                font-size: 11pt !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .sticky,
            .lg\:sticky {
                position: static !important;
                top: auto !important;
            }

            .shadow-sm,
            .shadow-md,
            .shadow-lg,
            .shadow-xl,
            .shadow-2xl {
                box-shadow: none !important;
            }

            .rounded-3xl,
            .rounded-2xl {
                border-radius: 8px !important;
                border: 1px solid #cbd5e1 !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }

            /* Hindari pemotongan baris di tengah kartu */
            .page-break-inside-avoid {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
        }
    </style>
    <!-- Favicon Resmi PAL-SIBAS.AI Palanro -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-palanro-symbol.png') }}">

    <!-- Early UI Core Helpers -->
    <script>
        window.openAppModal = window.openAppModal || function(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }
        };

        window.closeAppModal = window.closeAppModal || function(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.add('hidden');
                if (!document.querySelector('.modal-backdrop-container:not(.hidden)')) {
                    document.body.classList.remove('overflow-hidden');
                }
            }
        };

        window.confirmModal = window.confirmModal || function({
            title = 'Konfirmasi Tindakan',
            message = 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
            type = 'danger',
            confirmText = 'Ya, Lanjutkan',
            cancelText = 'Batal'
        } = {}) {
            return new Promise((resolve) => {
                let modal = document.getElementById('modal-app-confirm');
                if (!modal) {
                    modal = document.createElement('div');
                    modal.id = 'modal-app-confirm';
                    modal.className = 'modal-backdrop-container fixed inset-0 z-[9999] hidden overflow-y-auto bg-slate-950/60 backdrop-blur-xs transition-opacity duration-300';
                    modal.setAttribute('role', 'dialog');
                    modal.setAttribute('aria-modal', 'true');
                    modal.innerHTML = `
                        <div class="flex min-h-screen w-full items-center justify-center p-4 py-16 sm:p-6 text-center">
                            <div class="relative w-full max-w-md my-auto transform overflow-hidden rounded-3xl bg-white p-6 sm:p-7 text-left shadow-2xl transition-all duration-300 border border-slate-200" onclick="event.stopPropagation()">
                                <div class="flex items-start gap-4">
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-rose-100 text-rose-600 shadow-xs modal-confirm-icon-box">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-base font-bold text-slate-800 modal-confirm-title">${title}</h3>
                                        <p class="mt-2 text-xs text-slate-500 leading-relaxed modal-confirm-message">${message}</p>
                                    </div>
                                </div>
                                <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5">
                                    <button type="button" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 shadow-xs transition-colors cursor-pointer modal-confirm-cancel-btn">
                                        ${cancelText || 'Batal'}
                                    </button>
                                    <button type="button" class="inline-flex items-center justify-center rounded-xl bg-rose-600 hover:bg-rose-700 text-white px-5 py-2.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer modal-confirm-btn">
                                        ${confirmText}
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                    document.body.appendChild(modal);
                }

                const titleEl = modal.querySelector('.modal-confirm-title');
                const msgEl = modal.querySelector('.modal-confirm-message');
                const btnConfirm = modal.querySelector('.modal-confirm-btn');
                const btnCancel = modal.querySelector('.modal-confirm-cancel-btn');
                const iconBox = modal.querySelector('.modal-confirm-icon-box');

                if (titleEl) titleEl.textContent = title;
                if (msgEl) msgEl.textContent = message;
                if (btnConfirm) btnConfirm.textContent = confirmText;
                if (btnCancel) {
                    btnCancel.textContent = cancelText;
                    btnCancel.style.display = cancelText ? 'inline-block' : 'none';
                }

                if (type === 'danger' || type === 'error') {
                    if (btnConfirm) btnConfirm.className = 'inline-flex items-center justify-center rounded-xl bg-rose-600 hover:bg-rose-700 text-white px-5 py-2.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer modal-confirm-btn';
                    if (iconBox) iconBox.className = 'flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-rose-100 text-rose-600 shadow-xs modal-confirm-icon-box';
                } else if (type === 'warning') {
                    if (btnConfirm) btnConfirm.className = 'inline-flex items-center justify-center rounded-xl bg-amber-600 hover:bg-amber-700 text-white px-5 py-2.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer modal-confirm-btn';
                    if (iconBox) iconBox.className = 'flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-100 text-amber-600 shadow-xs modal-confirm-icon-box';
                } else {
                    if (btnConfirm) btnConfirm.className = 'inline-flex items-center justify-center rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer modal-confirm-btn';
                    if (iconBox) iconBox.className = 'flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-blue-100 text-blue-600 shadow-xs modal-confirm-icon-box';
                }

                const onConfirm = () => { cleanup(); window.closeAppModal('modal-app-confirm'); resolve(true); };
                const onCancel = () => { cleanup(); window.closeAppModal('modal-app-confirm'); resolve(false); };
                function cleanup() {
                    if (btnConfirm) btnConfirm.removeEventListener('click', onConfirm);
                    if (btnCancel) btnCancel.removeEventListener('click', onCancel);
                }
                if (btnConfirm) btnConfirm.addEventListener('click', onConfirm);
                if (btnCancel) btnCancel.addEventListener('click', onCancel);

                window.openAppModal('modal-app-confirm');
            });
        };

        window.alertModal = window.alertModal || function({
            title = 'Pemberitahuan',
            message = '',
            type = 'info',
            okText = 'Mengerti'
        } = {}) {
            return window.confirmModal({
                title,
                message,
                type,
                confirmText: okText,
                cancelText: ''
            });
        };

        // Cegah alert dan confirm bawaan browser
        window.alert = function(msg) {
            window.alertModal({ title: 'Pemberitahuan', message: String(msg), type: 'info' });
        };
        window.confirm = function(msg) {
            console.warn('Native confirm intercepted:', msg);
            return true;
        };
    </script>
</head>
<body class="min-h-screen w-full max-w-full overflow-x-hidden bg-slate-50 text-slate-900 antialiased selection:bg-blue-900 selection:text-white">

    <!-- Subtle Navy & Cyan Background Glow FX -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden print:hidden">
        <div class="absolute -top-40 -left-40 h-[600px] w-[600px] rounded-full bg-blue-600/10 blur-[140px]"></div>
        <div class="absolute top-1/3 -right-40 h-[500px] w-[500px] rounded-full bg-blue-500/10 blur-[130px]"></div>
        <div class="absolute -bottom-40 left-1/3 h-[500px] w-[500px] rounded-full bg-indigo-600/10 blur-[140px]"></div>
    </div>

    <div class="relative z-10 flex min-h-screen w-full max-w-full flex-col justify-between overflow-x-clip">
        <!-- Navigation Component (Navy Blue Style) -->
        @include('layouts.navigation')

        <!-- Main Content Area -->
        <main class="flex-grow w-full max-w-full overflow-x-clip">
            @yield('content')
        </main>

        <!-- Navy Blue Footer -->
        <footer class="mt-20 border-t border-blue-900/40 bg-[#070f26] text-slate-200 print:hidden">
            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-8 md:grid-cols-4">
                    <!-- Brand info -->
                    <div class="md:col-span-2 space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white border border-blue-700/60 p-1 shadow-md shadow-blue-900/30">
                                <img src="{{ asset('images/logo-palanro-symbol.png') }}" alt="Logo PAL-SIBAS.AI Palanro" class="h-full w-auto object-contain drop-shadow">
                            </div>
                            <span class="text-xl font-bold tracking-tight text-white">PAL-SIBAS<span class="text-white">.AI</span></span>
                        </div>
                        <p class="max-w-md text-sm leading-relaxed text-slate-300">
                            Platform Cerdas Pendukung Keputusan Penyaluran Bantuan Sosial (Bansos) & Program Bantuan Stimulan Perumahan Swadaya (BSPS / RTLH) berbasis analisis kondisi fisik rumah warga di wilayah Palanro.
                        </p>
                        <div class="flex flex-wrap gap-2 text-xs">
                            <span class="rounded-md border border-blue-900/70 bg-[#0c183a] px-2.5 py-1 text-white font-medium">Kelurahan Palanro</span>
                            <span class="rounded-md border border-blue-900/70 bg-[#0c183a] px-2.5 py-1 text-white font-medium">Kec. Mallusetasi</span>
                            <span class="rounded-md border border-blue-900/70 bg-[#0c183a] px-2.5 py-1 text-white font-medium">Kab. Barru, Sul-Sel</span>
                        </div>
                    </div>

                    <!-- Menu Navigasi Footer -->
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-white">Menu Layanan</h4>
                        <ul class="mt-4 space-y-2.5 text-sm text-slate-300">
                            <li><a href="{{ route('beranda') }}" class="transition-colors hover:text-white">Beranda & Statistik</a></li>
                            <li><a href="{{ route('prediksi') }}" class="transition-colors hover:text-white">Form Prediksi Kelayakan AI</a></li>
                            <li><a href="{{ route('data-rumah') }}" class="transition-colors hover:text-white">Data Rumah Terdata</a></li>
                            <li><a href="{{ route('kriteria') }}" class="transition-colors hover:text-white">Parameter Kriteria Kemensos</a></li>
                            <li><a href="{{ request()->routeIs('beranda') ? '#section-faq' : route('beranda') . '#section-faq' }}" class="transition-colors hover:text-white">FAQ & Tanya Jawab Bansos</a></li>
                        </ul>
                    </div>

                    <!-- Kriteria Rumah Diuji -->
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-white">Kriteria Fisik Rumah (4 Sisi)</h4>
                        <ul class="mt-4 space-y-2 text-xs text-slate-300">
                            <li>Tampak Depan Rumah (Fasad &amp; Pondasi)</li>
                            <li>Kondisi Sisi Samping Kiri</li>
                            <li>Kondisi Sisi Samping Kanan</li>
                            <li>Kondisi Bagian Belakang Hunian</li>
                            <li>Skala Tingkat Kelayakan 0 - 100%</li>
                        </ul>
                    </div>
                </div>

                <div class="mt-12 flex flex-col items-center justify-center gap-4 border-t border-blue-900/60 pt-8 text-xs text-slate-400 text-center">
                    <p>&copy; {{ date('Y') }} PAL-SIBAS.AI - Pemerintah Kelurahan Palanro &amp; <a href="{{ route('developer') }}" class="text-sky-400 hover:text-white underline decoration-sky-400/50 underline-offset-4 transition-colors font-semibold">KKN-T UNIVERSITAS DIPA MAKASSAR</a>.</p>
                </div>
            </div>
        </footer>
    </div>

    <!-- Reusable Component: Global Loading Screen, Toast & Modal Confirm -->
    <x-loading-screen id="global-loading-screen" />
    <x-toast position="bottom-right" />
    <x-modal-confirm id="modal-app-confirm" />

</body>
</html>