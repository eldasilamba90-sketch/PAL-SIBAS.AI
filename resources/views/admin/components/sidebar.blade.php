<!-- Backdrop Mobile Overlay -->
<div id="sidebar-backdrop" class="fixed inset-0 z-40 bg-slate-950/50 backdrop-blur-xs lg:hidden hidden transition-opacity duration-200"></div>

<!-- ============================================== -->
<!-- SIDEBAR ADMIN NAVIGASI                         -->
<!-- ============================================== -->
<aside id="admin-sidebar" 
       class="fixed inset-y-0 left-0 z-50 w-72 bg-[#090e1f] border-r border-slate-800 flex flex-col justify-between transition-transform duration-200 ease-in-out -translate-x-full lg:translate-x-0 lg:static lg:inset-auto lg:h-screen lg:sticky lg:top-0 lg:shrink-0 shadow-xl lg:shadow-none"
       style="width: 17.5rem; min-width: 17.5rem;">
    
    <div class="flex flex-col flex-1 min-h-0">
        
        <!-- Brand & Header Sidebar -->
        <div class="h-16 px-5 border-b border-slate-800/80 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white border border-slate-700/80 p-1 shadow-xs">
                    <img src="{{ asset('images/logo-palanro-symbol.png') }}" alt="Logo PAL-SIBAS.AI Palanro" class="h-full w-auto object-contain">
                </div>
                <div>
                    <div class="flex items-center gap-1.5">
                        <span class="text-sm font-black tracking-tight text-white">PAL-SIBAS<span class="text-blue-400">.AI</span></span>
                        <span class="text-[9px] font-extrabold uppercase px-1.5 py-0.5 rounded bg-blue-950 text-blue-300 border border-blue-800">Admin</span>
                    </div>
                    <span class="block text-[10px] text-slate-400 font-medium leading-none mt-0.5">Kelurahan Palanro, Barru</span>
                </div>
            </a>

            <!-- Tombol Tutup Sidebar Mobile -->
            <button type="button" id="btn-close-sidebar" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 cursor-pointer">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Navigasi Utama Sidebar -->
        <nav class="flex-1 overflow-y-auto sidebar-scroll px-3 py-4 space-y-6" aria-label="Menu Admin">
            
            <!-- Kategori 1: Menu Utama -->
            <div class="space-y-1">
                <div class="px-3 pb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    Menu Utama
                </div>

                <!-- 1. Dashboard -->
                <button type="button" data-section="dashboard" 
                        class="sidebar-nav-item active w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold transition-all text-white bg-blue-600 shadow-xs cursor-pointer">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span>Dashboard</span>
                    </div>
                </button>

                <!-- 2. Data Rumah Warga -->
                <button type="button" data-section="warga" 
                        class="sidebar-nav-item w-full flex items-center px-3 py-2 rounded-xl text-xs font-medium transition-all text-slate-300 hover:text-white hover:bg-slate-800/60 cursor-pointer">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <span>Data Rumah Warga</span>
                    </div>
                </button>
            </div>

            <!-- Kategori 2: Analisis & Penilaian Kelayakan -->
            <div class="space-y-1">
                <div class="px-3 pb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    Analisis &amp; Penilaian
                </div>

                <!-- 3. Penilaian Kelayakan -->
                <button type="button" data-section="prediksi" 
                        class="sidebar-nav-item w-full flex items-center px-3 py-2 rounded-xl text-xs font-medium transition-all text-slate-300 hover:text-white hover:bg-slate-800/60 cursor-pointer">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <span>Penilaian Kelayakan</span>
                    </div>
                </button>

                <!-- 3.1 Studio Labeling 4 Desil -->
                <button type="button" data-section="labeling" 
                        class="sidebar-nav-item w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium transition-all text-slate-300 hover:text-white hover:bg-slate-800/60 cursor-pointer">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-4 w-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        <span>Studio Labeling 4 Desil</span>
                    </div>
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">Baru</span>
                </button>

                <!-- 4. Pelatihan Model (OLS) -->
                <button type="button" data-section="training" 
                        class="sidebar-nav-item w-full flex items-center px-3 py-2 rounded-xl text-xs font-medium transition-all text-slate-300 hover:text-white hover:bg-slate-800/60 cursor-pointer">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                        <span>Pelatihan Model (OLS)</span>
                    </div>
                </button>

                <!-- 5. Evaluasi Akurasi Model -->
                <button type="button" data-section="monitoring" 
                        class="sidebar-nav-item w-full flex items-center px-3 py-2 rounded-xl text-xs font-medium transition-all text-slate-300 hover:text-white hover:bg-slate-800/60 cursor-pointer">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span>Evaluasi Akurasi Model</span>
                    </div>
                </button>
            </div>

            <!-- Kategori 3: Konfigurasi & Konten -->
            <div class="space-y-1">
                <div class="px-3 pb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    Konfigurasi &amp; Konten
                </div>

                <!-- 6. Bobot & Regulasi -->
                <button type="button" data-section="kriteria" 
                        class="sidebar-nav-item w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium transition-all text-slate-300 hover:text-white hover:bg-slate-800/60 cursor-pointer">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                        </svg>
                        <span>Bobot &amp; Regulasi</span>
                    </div>
                </button>

                <!-- 7. Kelola Konten FAQ -->
                <button type="button" data-section="faq" 
                        class="sidebar-nav-item w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium transition-all text-slate-300 hover:text-white hover:bg-slate-800/60 cursor-pointer">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Kelola Konten FAQ</span>
                    </div>
                </button>

                <!-- 8. Profil & Keamanan Akun -->
                <button type="button" data-section="profile" 
                        class="sidebar-nav-item w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium transition-all text-slate-300 hover:text-white hover:bg-slate-800/60 cursor-pointer">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>Profil &amp; Keamanan</span>
                    </div>
                </button>
            </div>

            <!-- Kategori 4: Akses Eksternal -->
            <div class="space-y-1 pt-2 border-t border-slate-800/80">
                <a href="{{ route('beranda') }}" target="_blank"
                   class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium text-slate-400 hover:text-white hover:bg-slate-800/60 transition-all">
                    <div class="flex items-center gap-2.5">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                        <span>Halaman Web Publik</span>
                    </div>
                    <span class="text-slate-500 text-[10px]">&nearr;</span>
                </a>
            </div>

        </nav>

    </div>

    <!-- Footer Sidebar: Akun Admin & Logout -->
    <div class="p-3 border-t border-slate-800 bg-[#070b18]">
        <div class="flex items-center justify-between gap-2.5 px-1 py-1">
            <div class="flex items-center gap-2.5 min-w-0 cursor-pointer hover:opacity-85 transition-opacity" onclick="window.switchAdminSection && window.switchAdminSection('profile')" title="Buka Profil &amp; Pengaturan Akun">
                <div class="admin-avatar-container flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-600 text-xs font-bold text-white overflow-hidden">
                    @if(Auth::user()->foto_url)
                        <img src="{{ Auth::user()->foto_url }}" alt="{{ Auth::user()->name }}" class="admin-avatar-img h-full w-full object-cover">
                    @else
                        <span class="admin-avatar-initial">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</span>
                    @endif
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-semibold text-white truncate admin-profile-name">{{ Auth::user()->name ?? 'Administrator' }}</div>
                    <div class="text-[10px] text-slate-400 truncate">Petugas Kelurahan</div>
                </div>
            </div>

            <form id="form-admin-logout" action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="button" 
                        onclick="handleAdminLogout(event)"
                        class="p-1.5 rounded-lg border border-slate-700 hover:border-rose-900 bg-slate-800 hover:bg-rose-950/60 text-slate-400 hover:text-rose-300 transition-colors cursor-pointer"
                        title="Keluar">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>
            <script>
                async function handleAdminLogout(e) {
                    e.preventDefault();
                    if (window.confirmModal) {
                        const confirmed = await window.confirmModal({
                            title: 'Keluar dari Panel Admin?',
                            message: 'Sesi administrasi Anda akan diakhiri dan dialihkan ke halaman login.',
                            type: 'warning',
                            confirmText: 'Ya, Keluar',
                            cancelText: 'Tetap di Sini'
                        });
                        if (confirmed) {
                            document.getElementById('form-admin-logout').submit();
                        }
                    } else {
                        document.getElementById('form-admin-logout').submit();
                    }
                }
            </script>
        </div>
    </div>

</aside>

