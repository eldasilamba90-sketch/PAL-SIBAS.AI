<header class="sticky top-0 z-50 w-full border-b border-blue-900/60 bg-[#070f26]/95 shadow-lg shadow-black/25 backdrop-blur-xl transition-colors duration-200 print:hidden">
    <!-- Baris 1: Header Atas (Deep Navy, Logo, & Quick Actions) -->
    <div class="mx-auto max-w-7xl px-3 py-2.5 sm:px-6 sm:py-3 lg:px-8">
        <div class="flex items-center justify-between gap-2 sm:gap-4">
            <!-- Sisi Kiri: Logo & Nama Branding Navy -->
            <a href="{{ route('beranda') }}" class="group flex items-center gap-2 sm:gap-3.5 transition-transform hover:scale-[1.01] shrink min-w-0 overflow-hidden" id="brand-logo">
                <!-- Icon Logo Palanro AI -->
                <div class="relative flex h-8 w-8 sm:h-11 sm:w-11 flex-shrink-0 items-center justify-center rounded-xl bg-white border border-blue-600/40 p-1 shadow-md shadow-blue-900/30 ring-1 ring-white/20 transition-all duration-300 group-hover:scale-105 group-hover:border-blue-400">
                    <img src="{{ asset('images/logo-palanro-symbol.png') }}" alt="Logo PAL-SIBAS.AI Palanro" class="h-full w-auto object-contain drop-shadow-md">
                </div>

                <!-- Text Branding Clean Navy -->
                <div class="flex flex-col min-w-0">
                    <div class="flex items-center gap-1 sm:gap-2 flex-wrap">
                        <span class="text-sm sm:text-xl font-black tracking-tight text-white whitespace-nowrap">
                            PAL-SIBAS<span class="text-white">.AI</span>
                        </span>
                        <span class="inline-flex items-center rounded-full bg-blue-900/60 border border-blue-700/80 px-1.5 sm:px-2 py-0.5 text-[8px] sm:text-[10px] font-bold tracking-wider text-white whitespace-nowrap uppercase">
                            Palanro
                        </span>
                    </div>
                    <p class="hidden sm:block text-[11px] font-medium text-slate-300 whitespace-nowrap">
                        Prediksi Kelayakan <span class="text-white font-semibold">Bantuan Sosial</span> Rumah Warga
                    </p>
                </div>
            </a>

            <!-- Sisi Kanan Desktop: Tombol Aksi Navy -->
            <div class="hidden items-center gap-3 md:flex">
                <!-- Tombol CTA Utama Navy Cyan -->
                <a href="{{ route('prediksi') }}" 
                   class="inline-flex items-center gap-2 rounded-xl bg-blue-800 hover:bg-blue-900 text-white border border-blue-700/60 px-4.5 py-2 text-xs font-bold uppercase tracking-wider text-white shadow-md shadow-blue-600/30 transition-all duration-200 hover:shadow-lg hover:shadow-cyan-500/30 hover:brightness-110 whitespace-nowrap"
                   id="cta-mulai-prediksi">
                    <svg class="h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    <span>Cek Kelayakan Rumah</span>
                </a>
            </div>

            <!-- Mobile Hamburger Button Navy -->
            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0 md:hidden">
                <a href="{{ route('prediksi') }}" class="rounded-lg bg-blue-700 px-2.5 py-1.5 text-[11px] sm:text-xs font-bold text-white shadow-xs whitespace-nowrap">
                    Cek Bansos
                </a>
                <button type="button" 
                        id="mobile-menu-toggle"
                        class="inline-flex items-center justify-center rounded-xl border border-blue-800/80 bg-[#0c183a] p-1.5 sm:p-2 text-slate-200 transition-colors hover:bg-[#132759] hover:text-white focus:outline-none" 
                        aria-expanded="false" 
                        aria-label="Buka menu navigasi">
                    <svg id="hamburger-icon" class="h-5 w-5 block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg id="close-icon" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Baris 2: Navigasi Kedua (Deep Navy Menu Bar) -->
    <nav class="hidden border-t border-blue-900/50 bg-[#050b1e]/90 backdrop-blur-md md:block" aria-label="Navigasi Menu Utama">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <!-- Menu Utama Horizontal Navy -->
            <div class="flex items-center gap-1 py-1.5">
                <!-- 1. Beranda -->
                <a href="{{ route('beranda') }}" 
                   class="inline-flex items-center gap-2 rounded-xl px-3.5 py-1.5 text-xs font-semibold whitespace-nowrap transition-all {{ request()->routeIs('beranda') ? 'bg-[#0f214d] text-white shadow-xs border border-blue-700/80 font-bold' : 'text-slate-300 hover:text-white hover:bg-[#0c183a]/90' }}"
                   id="nav-beranda">
                    <svg class="h-4 w-4 {{ request()->routeIs('beranda') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Beranda</span>
                </a>

                <!-- 2. Prediksi Bansos AI -->
                <a href="{{ route('prediksi') }}" 
                   class="inline-flex items-center gap-2 rounded-xl px-3.5 py-1.5 text-xs font-semibold whitespace-nowrap transition-all {{ request()->routeIs('prediksi') ? 'bg-[#0f214d] text-white shadow-xs border border-blue-700/80 font-bold' : 'text-slate-300 hover:text-white hover:bg-[#0c183a]/90' }}"
                   id="nav-prediksi">
                    <svg class="h-4 w-4 {{ request()->routeIs('prediksi') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    <span>Prediksi Kelayakan Bansos</span>
                </a>

                <!-- 3. Data Rumah Warga -->
                <a href="{{ route('data-rumah') }}" 
                   class="inline-flex items-center gap-2 rounded-xl px-3.5 py-1.5 text-xs font-semibold whitespace-nowrap transition-all {{ request()->routeIs('data-rumah') ? 'bg-[#0f214d] text-white shadow-xs border border-blue-700/80 font-bold' : 'text-slate-300 hover:text-white hover:bg-[#0c183a]/90' }}"
                   id="nav-data-rumah">
                    <svg class="h-4 w-4 {{ request()->routeIs('data-rumah') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <span>Data Rumah Warga</span>
                </a>

                <!-- 4. Kriteria & Regulasi -->
                <a href="{{ request()->routeIs('beranda') ? '#section-kriteria-regulasi' : route('kriteria') }}" 
                   class="inline-flex items-center gap-2 rounded-xl px-3.5 py-1.5 text-xs font-semibold whitespace-nowrap transition-all {{ request()->routeIs('kriteria') ? 'bg-[#0f214d] text-white shadow-xs border border-blue-700/80 font-bold' : 'text-slate-300 hover:text-white hover:bg-[#0c183a]/90' }}"
                   id="nav-kriteria">
                    <svg class="h-4 w-4 {{ request()->routeIs('kriteria') ? 'text-white' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Kriteria & Regulasi Bansos</span>
                </a>

                <!-- 5. FAQ Bansos -->
                <a href="{{ request()->routeIs('beranda') ? '#section-faq' : route('beranda') . '#section-faq' }}" 
                   class="inline-flex items-center gap-2 rounded-xl px-3.5 py-1.5 text-xs font-semibold whitespace-nowrap transition-all text-slate-300 hover:text-white hover:bg-[#0c183a]/90"
                   id="nav-faq">
                    <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>FAQ Bansos</span>
                </a>
            </div>

            <!-- Info Lokasi di Ujung Kanan Baris Kedua Navy -->
            <div class="hidden items-center gap-1.5 text-[11px] font-medium text-slate-400 lg:flex whitespace-nowrap">
                <svg class="h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>Kel. Palanro, Kec. Mallusetasi, Kab. Barru</span>
            </div>
        </div>
    </nav>

    <!-- Mobile Drawer Menu Clean Navy -->
    <div id="mobile-menu" class="hidden border-b border-blue-900/80 bg-[#070f26] px-4 pt-3 pb-6 md:hidden shadow-2xl">
        <!-- Info Wilayah Mobile Navy -->
        <div class="mb-3 rounded-xl border border-blue-900/80 bg-[#0c183a] p-3 text-xs text-slate-300">
            <div class="font-bold text-white">
                <span>Pusat Data Bantuan Sosial Palanro</span>
            </div>
            <p class="mt-0.5 text-[11px] text-slate-400">Kec. Mallusetasi, Kab. Barru, Prov. Sulawesi Selatan</p>
        </div>

        <!-- Daftar Menu Mobile Navy -->
        <div class="space-y-1">
            <a href="{{ route('beranda') }}" 
               class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold {{ request()->routeIs('beranda') ? 'bg-[#0f214d] text-white border border-blue-700/80' : 'text-slate-300 hover:bg-[#0c183a] hover:text-white' }}">
                <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>Beranda & Ringkasan</span>
            </a>

            <a href="{{ route('prediksi') }}" 
               class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold {{ request()->routeIs('prediksi') ? 'bg-[#0f214d] text-white border border-blue-700/80' : 'text-slate-300 hover:bg-[#0c183a] hover:text-white' }}">
                <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                <span>Prediksi Kelayakan Bansos</span>
            </a>

            <a href="{{ route('data-rumah') }}" 
               class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold {{ request()->routeIs('data-rumah') ? 'bg-[#0f214d] text-white border border-blue-700/80' : 'text-slate-300 hover:bg-[#0c183a] hover:text-white' }}">
                <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <span>Data Rumah Warga</span>
            </a>

            <a href="{{ request()->routeIs('beranda') ? '#section-kriteria-regulasi' : route('kriteria') }}" 
               class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold {{ request()->routeIs('kriteria') ? 'bg-[#0f214d] text-white border border-blue-700/80' : 'text-slate-300 hover:bg-[#0c183a] hover:text-white' }}">
                <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Kriteria & Regulasi Kemensos</span>
            </a>
            <a href="{{ request()->routeIs('beranda') ? '#section-faq' : route('beranda') . '#section-faq' }}" 
               class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-300 hover:bg-[#0c183a] hover:text-white">
                <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>FAQ & Tanya Jawab</span>
            </a>
        </div>

        <div class="mt-5 border-t border-blue-900/60 pt-4 space-y-2.5">
            <a href="{{ route('prediksi') }}" 
               class="flex w-full items-center justify-center gap-2 rounded-xl bg-blue-800 hover:bg-blue-900 text-white border border-blue-700/60 py-3 text-center text-sm font-bold text-white shadow-md">
                <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                <span>Cek Kelayakan Rumah Warga</span>
            </a>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggleBtn = document.getElementById('mobile-menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        const hamburgerIcon = document.getElementById('hamburger-icon');
        const closeIcon = document.getElementById('close-icon');

        if (toggleBtn && mobileMenu) {
            toggleBtn.addEventListener('click', () => {
                const isExpanded = toggleBtn.getAttribute('aria-expanded') === 'true';
                toggleBtn.setAttribute('aria-expanded', !isExpanded);
                mobileMenu.classList.toggle('hidden');
                hamburgerIcon.classList.toggle('hidden');
                closeIcon.classList.toggle('hidden');
            });
        }
    });
</script>
