<!-- ============================================== -->
<!-- TOP HEADER NAVBAR ADMIN KONSISTEN              -->
<!-- ============================================== -->
<header class="sticky top-0 z-30 h-16 border-b border-slate-200 bg-white/95 backdrop-blur-sm px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
    
    <!-- Sisi Kiri: Toggle Mobile & Breadcrumbs -->
    <div class="flex items-center gap-3 min-w-0">
        <!-- Tombol Hamburger Mobile -->
        <button type="button" id="btn-open-sidebar" 
                class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors cursor-pointer shrink-0"
                aria-label="Buka Menu Sidebar">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <!-- Breadcrumb Navigasi Konsisten -->
        <nav class="flex items-center gap-1.5 text-xs text-slate-500 font-medium truncate" aria-label="Breadcrumb">
            <div class="flex items-center gap-1.5 text-slate-400 hover:text-slate-600">
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>Admin</span>
            </div>
            <span class="text-slate-300">/</span>
            <span id="navbar-breadcrumb-active" class="font-bold text-slate-900 truncate">
                Dashboard
            </span>
        </nav>
    </div>

    <!-- Sisi Tengah: Global Search Bar -->
    <div class="hidden md:flex items-center flex-1 max-w-md mx-4">
        <div class="relative w-full">
            <input type="text" id="navbar-global-search" 
                   placeholder="Cari data warga, NIK, atau modul..." 
                   class="w-full bg-slate-50 border border-slate-200 rounded-xl py-2 pl-9 pr-9 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-blue-600 focus:outline-none transition-all">
            <svg class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <div class="pointer-events-none absolute right-2.5 top-2 text-[10px] font-mono text-slate-400 bg-white border border-slate-200 px-1.5 py-0.5 rounded shadow-2xs">
                ⌘K
            </div>
        </div>
    </div>

    <!-- Sisi Kanan: Notifikasi & Profil Admin -->
    <div class="flex items-center gap-3 shrink-0">
        
        <!-- Tombol Notifikasi -->
        <button type="button" 
                id="btn-navbar-notifikasi"
                class="p-2 rounded-xl border border-slate-200 bg-white text-slate-500 hover:text-slate-900 hover:bg-slate-50 transition-colors cursor-pointer relative"
                title="Notifikasi">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
        </button>

        <!-- Garis Pemisah Vertikal -->
        <div class="h-6 w-px bg-slate-200"></div>

        <!-- Profil Akun Singkat -->
        <div class="flex items-center gap-2.5 cursor-pointer hover:opacity-85 transition-opacity" onclick="window.switchAdminSection && window.switchAdminSection('profile')" title="Buka Profil &amp; Pengaturan Akun">
            <div class="admin-avatar-container flex h-8 w-8 items-center justify-center rounded-xl bg-blue-600 text-xs font-bold text-white shadow-xs overflow-hidden">
                @if(Auth::user()->foto_url)
                    <img src="{{ Auth::user()->foto_url }}" alt="{{ Auth::user()->name }}" class="admin-avatar-img h-full w-full object-cover">
                @else
                    <span class="admin-avatar-initial">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</span>
                @endif
            </div>
            <div class="hidden xl:block text-left">
                <div class="text-xs font-bold text-slate-800 leading-none truncate max-w-[120px] admin-profile-name">{{ Auth::user()->name ?? 'Administrator' }}</div>
                <div class="text-[10px] text-slate-400 font-medium leading-none mt-1">Admin Kelurahan</div>
            </div>
        </div>

    </div>

</header>
