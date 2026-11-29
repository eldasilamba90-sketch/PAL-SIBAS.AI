<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Kata Sandi Baru - PAL-SIBAS.AI</title>
    <meta name="description" content="Perbarui Kata Sandi Administrator Kelurahan Palanro.">
    <!-- Favicon Resmi PAL-SIBAS.AI Palanro -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-palanro-symbol.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
    </style>
</head>
<body class="h-full flex flex-col justify-center py-12 sm:px-6 lg:px-8 bg-slate-900 text-slate-100 relative overflow-hidden">

    <!-- Ambient Lighting Effects -->
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute -top-32 left-1/3 h-[500px] w-[500px] rounded-full bg-blue-700/20 blur-[130px]"></div>
        <div class="absolute -bottom-20 right-1/4 h-[450px] w-[450px] rounded-full bg-indigo-600/15 blur-[140px]"></div>
    </div>

    <div class="sm:mx-auto sm:w-full sm:max-w-md relative z-10">
        <!-- Logo Brand -->
        <div class="flex justify-center">
            <a href="{{ route('beranda') }}" class="group flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white border border-blue-700/80 p-1.5 shadow-xl shadow-blue-950/40">
                    <img src="{{ asset('images/logo-palanro-symbol.png') }}" alt="Logo PAL-SIBAS.AI Palanro" class="h-full w-auto object-contain">
                </div>
                <div>
                    <span class="text-2xl font-black tracking-tight text-white">PAL-SIBAS<span class="text-blue-400">.AI</span></span>
                    <span class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Keamanan Akun</span>
                </div>
            </a>
        </div>

        <h2 class="mt-6 text-center text-xl font-bold tracking-tight text-white">
            Ganti Kata Sandi Baru
        </h2>
        <p class="mt-1 text-center text-xs text-slate-400 max-w-sm mx-auto leading-relaxed">
            Tentukan kata sandi baru untuk akun:
            <span class="block font-mono font-semibold text-blue-300 mt-0.5">{{ $email }}</span>
        </p>
    </div>

    <div class="mt-6 sm:mx-auto sm:w-full sm:max-w-md relative z-10 px-4 sm:px-0">
        <div class="rounded-3xl border border-blue-900/60 bg-[#070f26]/90 p-6 sm:p-8 shadow-2xl backdrop-blur-xl">
            
            <!-- Notifikasi Alert Sukses / Error -->
            @if (session('success'))
                <div class="mb-5 rounded-2xl border border-emerald-500/50 bg-emerald-950/50 p-3.5 text-xs text-emerald-200 flex items-center gap-2.5">
                    <svg class="h-4 w-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (isset($errors) && $errors->any())
                <div class="mb-5 rounded-2xl border border-rose-500/50 bg-rose-950/50 p-3.5 text-xs text-rose-200">
                    <div class="font-bold mb-1 flex items-center gap-1.5">
                        <svg class="h-4 w-4 text-rose-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span>Gagal Memperbarui Kata Sandi:</span>
                    </div>
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Input Kata Sandi Baru -->
                <div>
                    <label for="password" class="block text-xs font-bold text-slate-300 mb-1.5">
                        Kata Sandi Baru <span class="text-rose-400">*</span>
                    </label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input type="password" name="password" id="password" required autofocus minlength="8"
                               placeholder="Minimal 8 karakter..."
                               class="w-full rounded-2xl border border-blue-900/80 bg-[#0c183a] py-3 pl-10 pr-10 text-xs font-medium text-white placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all font-mono">
                        <button type="button" class="btn-toggle-pass absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-white" data-target="password">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Input Konfirmasi Kata Sandi Baru -->
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-slate-300 mb-1.5">
                        Ulangi Kata Sandi Baru <span class="text-rose-400">*</span>
                    </label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <input type="password" name="password_confirmation" id="password_confirmation" required minlength="8"
                               placeholder="Ulangi kata sandi baru..."
                               class="w-full rounded-2xl border border-blue-900/80 bg-[#0c183a] py-3 pl-10 pr-10 text-xs font-medium text-white placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all font-mono">
                        <button type="button" class="btn-toggle-pass absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-white" data-target="password_confirmation">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Petunjuk Keamanan -->
                <div class="rounded-xl bg-[#09153a] border border-blue-900/50 p-3 text-[11px] text-slate-400 space-y-1">
                    <span class="font-semibold text-slate-300 block">Kriteria Keamanan:</span>
                    <ul class="space-y-1 text-slate-400">
                        <li>Gunakan minimal 8 karakter.</li>
                        <li>Kombinasikan huruf, angka, dan karakter simbol untuk keamanan maksimal.</li>
                    </ul>
                </div>

                <!-- Tombol Simpan Kata Sandi -->
                <button type="submit" 
                        class="w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 px-4 text-xs shadow-lg shadow-blue-900/30 transition-all active:scale-95 cursor-pointer">
                    <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Simpan Kata Sandi Baru &amp; Masuk</span>
                </button>
            </form>

            <!-- Navigasi Batal -->
            <div class="mt-6 text-center border-t border-blue-900/50 pt-4 flex items-center justify-between">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-400 hover:text-white transition-colors">
                    <span>&larr;</span>
                    <span>Kembali ke Halaman Login</span>
                </a>
                <span class="text-[11px] text-slate-500">Kelurahan Palanro</span>
            </div>

        </div>
    </div>

    <!-- Toggle Password Visibility Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggleButtons = document.querySelectorAll('.btn-toggle-pass');
            toggleButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    const targetId = btn.getAttribute('data-target');
                    const input = document.getElementById(targetId);
                    if (input) {
                        const isPass = input.getAttribute('type') === 'password';
                        input.setAttribute('type', isPass ? 'text' : 'password');
                    }
                });
            });
        });
    </script>

</body>
</html>
