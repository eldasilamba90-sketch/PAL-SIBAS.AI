<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Panel Administrator - PAL-SIBAS.AI')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        .sidebar-scroll::-webkit-scrollbar { width: 4px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 9999px; }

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

        /* Optimasi Tampilan Cetak Resmi Admin (Print/PDF) */
        @page {
            size: A4 portrait;
            margin: 0mm !important;
        }
        @media print {
            aside,
            header,
            footer,
            nav,
            main,
            .print\:hidden {
                display: none !important;
            }
            body {
                background: #ffffff !important;
                color: #0f172a !important;
                padding: 12mm 14mm !important;
                margin: 0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            #modal-cetak-ba {
                position: static !important;
                background: #ffffff !important;
                padding: 0 !important;
                overflow: visible !important;
            }
            #modal-cetak-ba > div {
                box-shadow: none !important;
                border: none !important;
                max-width: 100% !important;
                max-height: none !important;
                margin: 0 !important;
                padding: 0 !important;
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
            title = 'Pemberitahuan Sistem',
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
            window.alertModal({ title: 'Pemberitahuan Sistem', message: String(msg), type: 'info' });
        };
        window.confirm = function(msg) {
            console.warn('Native confirm intercepted:', msg);
            return true;
        };
    </script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">

    <!-- Master Layout: Flex Desktop -->
    <div class="min-h-screen flex flex-col lg:flex-row bg-slate-50">

        <!-- Komponen Sidebar Admin Konsisten -->
        @include('admin.components.sidebar')

        <!-- Content Wrapper Kanan -->
        <div class="flex-1 flex flex-col min-w-0 min-h-screen">
            
            <!-- Komponen Top Header Navbar Admin Konsisten -->
            @include('admin.components.navbar')

            <!-- Main Work Area (Konten Halaman) -->
            <main class="flex-1 p-6 lg:p-8">
                @yield('content')
            </main>

            <!-- Footer Panel Admin Konsisten -->
            <footer class="h-14 border-t border-slate-200 bg-white px-4 sm:px-6 lg:px-8 flex items-center justify-between text-xs text-slate-400">
                <div>&copy; {{ date('Y') }} PAL-SIBAS.AI - Kelurahan Palanro, Mallusetasi, Barru.</div>
                <div class="font-mono text-[11px]">Panel Admin</div>
            </footer>

        </div>

    </div>

    <!-- JavaScript Navigasi Tab, Sidebar, Hash & Global Search -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const btnOpenSidebar = document.getElementById('btn-open-sidebar');
            const btnCloseSidebar = document.getElementById('btn-close-sidebar');
            const breadcrumbActive = document.getElementById('navbar-breadcrumb-active');
            const globalSearch = document.getElementById('navbar-global-search');

            // Toggle Mobile Sidebar
            function openSidebar() {
                if (sidebar && backdrop) {
                    sidebar.classList.remove('-translate-x-full');
                    backdrop.classList.remove('hidden');
                }
            }

            function closeSidebar() {
                if (sidebar && backdrop) {
                    sidebar.classList.add('-translate-x-full');
                    backdrop.classList.add('hidden');
                }
            }

            if (btnOpenSidebar) btnOpenSidebar.addEventListener('click', openSidebar);
            if (btnCloseSidebar) btnCloseSidebar.addEventListener('click', closeSidebar);
            if (backdrop) backdrop.addEventListener('click', closeSidebar);

            // Menu Item & Breadcrumb Synchronization Sesuai Use Case
            const navItems = document.querySelectorAll('.sidebar-nav-item');
            const sectionTitles = {
                'dashboard': 'Dashboard',
                'warga': 'Data Rumah Warga',
                'prediksi': 'Penilaian Kelayakan',
                'labeling': 'Studio Labeling 4 Desil',
                'training': 'Pelatihan Model (OLS)',
                'monitoring': 'Evaluasi Akurasi Model',
                'kriteria': 'Bobot & Regulasi',
                'faq': 'Kelola Konten FAQ',
                'profile': 'Profil & Keamanan Akun'
            };

            // Fungsi Pergantian Tab / Section Tampilan Use Case
            function switchSection(targetKey) {
                if (!targetKey || !sectionTitles[targetKey]) return;

                // 1. Sembunyikan semua section
                document.querySelectorAll('.admin-section').forEach(sec => {
                    sec.classList.add('hidden');
                });

                // 2. Tampilkan section target
                const targetSec = document.getElementById('section-' + targetKey);
                if (targetSec) {
                    targetSec.classList.remove('hidden');
                }

                // 3. Update styling menu sidebar
                navItems.forEach(i => {
                    if (i.getAttribute('data-section') === targetKey) {
                        i.classList.add('active', 'text-white', 'bg-blue-600', 'font-semibold', 'shadow-xs');
                        i.classList.remove('text-slate-300', 'hover:bg-slate-800/60');
                    } else {
                        i.classList.remove('active', 'text-white', 'bg-blue-600', 'font-semibold', 'shadow-xs');
                        i.classList.add('text-slate-300', 'hover:bg-slate-800/60');
                    }
                });

                // 4. Update teks breadcrumb di navbar
                if (breadcrumbActive && sectionTitles[targetKey]) {
                    breadcrumbActive.textContent = sectionTitles[targetKey];
                }

                // 5. Update URL hash tanpa reload
                if (window.location.hash !== '#' + targetKey) {
                    history.replaceState(null, null, '#' + targetKey);
                }
            }

            window.switchAdminSection = switchSection;

            // Delegasi klik tombol loncat section (.btn-jump-section)
            document.addEventListener('click', (e) => {
                const btnJump = e.target.closest('.btn-jump-section');
                if (btnJump) {
                    const target = btnJump.getAttribute('data-section-target');
                    if (target) {
                        switchSection(target);
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                }
            });

            // Event listener klik tombol sidebar
            navItems.forEach(item => {
                item.addEventListener('click', () => {
                    const target = item.getAttribute('data-section');
                    switchSection(target);
                    if (window.innerWidth < 1024) closeSidebar();
                });
            });

            // Event listener tombol loncat section (.btn-jump-section)
            document.querySelectorAll('.btn-jump-section').forEach(btn => {
                btn.addEventListener('click', () => {
                    const target = btn.getAttribute('data-section-target');
                    if (target) {
                        switchSection(target);
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                });
            });

            // Deteksi awal dari URL Hash jika ada
            const initialHash = window.location.hash.replace('#', '');
            if (initialHash && sectionTitles[initialHash]) {
                switchSection(initialHash);
            }

            // Global Search Integration: Mengarahkan cepat ke modul atau filter data
            if (globalSearch) {
                globalSearch.addEventListener('input', (e) => {
                    const q = e.target.value.toLowerCase().trim();
                    if (!q) return;

                    if (q.includes('prediksi') || q.includes('eksekusi') || q.includes('hitung')) {
                        switchSection('prediksi');
                    } else if (q.includes('training') || q.includes('latih') || q.includes('ols') || q.includes('rumus')) {
                        switchSection('training');
                    } else if (q.includes('monitor') || q.includes('akurasi') || q.includes('evaluasi')) {
                        switchSection('monitoring');
                    } else if (q.includes('bobot') || q.includes('regulasi') || q.includes('kriteria') || q.includes('kemensos')) {
                        switchSection('kriteria');
                    } else if (q.includes('faq') || q.includes('bantuan') || q.includes('tanya')) {
                        switchSection('faq');
                    } else if (q.includes('profil') || q.includes('profile') || q.includes('password') || q.includes('sandi') || q.includes('akun')) {
                        switchSection('profile');
                    } else {
                        // Jika mengetik nama warga / NIK, pindah ke tabel warga dan teruskan kata kunci
                        switchSection('warga');
                        const wargaSearch = document.getElementById('admin-search-warga');
                        if (wargaSearch && wargaSearch.value !== q) {
                            wargaSearch.value = q;
                            wargaSearch.dispatchEvent(new Event('input'));
                        }
                    }
                });
            }

            // Shortcut Keyboard Ctrl/Cmd + K untuk Pencarian
            window.addEventListener('keydown', (e) => {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                    e.preventDefault();
                    if (globalSearch) {
                        globalSearch.focus();
                        globalSearch.select();
                    }
                }
            });

            // Handler Tombol Notifikasi
            const btnNotifikasi = document.getElementById('btn-navbar-notifikasi');
            if (btnNotifikasi) {
                btnNotifikasi.addEventListener('click', () => {
                    if (window.triggerToast) {
                        window.triggerToast('Semua modul sistem dan database Palanro berstatus normal (online).', 'info');
                    } else {
                        const toast = document.getElementById('admin-toast');
                        const toastText = document.getElementById('admin-toast-text');
                        if (toast && toastText) {
                            toastText.textContent = 'Semua modul sistem dan database Palanro berstatus normal (online).';
                            toast.classList.remove('translate-y-24', 'opacity-0');
                            setTimeout(() => toast.classList.add('translate-y-24', 'opacity-0'), 3000);
                        } else {
                            if (window.triggerToast) { triggerToast('Semua modul sistem dan database Palanro berstatus normal (online).', 'info'); }
                        }
                    }
                });
            }
        });
    </script>

    <!-- Reusable Component: Global Loading Screen, Toast & Universal Confirm Modal -->
    <x-loading-screen id="admin-global-loading" title="Memproses Permintaan Admin..." />
    <x-toast position="bottom-right" />
    <x-modal-confirm id="modal-app-confirm" title="Konfirmasi Tindakan Admin" />

    @stack('scripts')
</body>
</html>

