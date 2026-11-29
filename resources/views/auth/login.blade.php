<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Portal Admin - PAL-SIBAS.AI</title>
    <meta name="description" content="Portal Masuk Administrator Bantuan Sosial Kelurahan Palanro.">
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
                    <span class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Portal Admin</span>
                </div>
            </a>
        </div>

        <h2 class="mt-6 text-center text-xl font-bold tracking-tight text-white">
            Masuk ke Panel Kelurahan Palanro
        </h2>
        <p class="mt-1 text-center text-xs text-slate-400">
            Evaluasi &amp; Penilaian Kelayakan Bantuan Sosial Hunian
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
                        <span>Autentikasi Gagal:</span>
                    </div>
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Input Email -->
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-300 mb-1.5">
                        Alamat Email Admin
                    </label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                            </svg>
                        </div>
                        <input type="email" name="email" id="email" required
                               value="{{ old('email', 'admin@palanro.go.id') }}"
                               placeholder="admin@palanro.go.id"
                               class="w-full rounded-2xl border border-blue-900/80 bg-[#0c183a] py-3 pl-10 pr-4 text-xs font-medium text-white placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all">
                    </div>
                </div>

                <!-- Input Password -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-xs font-bold text-slate-300">
                            Kata Sandi
                        </label>
                        <a href="{{ route('password.request') }}" class="text-[11px] font-semibold text-blue-400 hover:text-blue-300 hover:underline transition-colors" title="Pulihkan kata sandi via kode OTP">
                            Lupa Kata Sandi?
                        </a>
                    </div>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input type="password" name="password" id="password" required
                               value="adminpalanro2026"
                               placeholder="Masukkan kata sandi..."
                               class="w-full rounded-2xl border border-blue-900/80 bg-[#0c183a] py-3 pl-10 pr-10 text-xs font-medium text-white placeholder:text-slate-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all font-mono">
                        <button type="button" id="toggle-password" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-white">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Remember Me & Info -->
                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" checked class="h-4 w-4 rounded border-slate-700 bg-[#0c183a] text-blue-600 focus:ring-blue-500">
                        <span class="text-slate-300 font-medium">Ingat Sesi Saya</span>
                    </label>
                    <span class="text-[11px] text-slate-400">Kelurahan Palanro</span>
                </div>

                <!-- Tombol Submit Login -->
                <button type="submit" 
                        class="w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 px-4 text-xs shadow-lg shadow-blue-900/30 transition-all active:scale-95">
                    <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                    <span>Masuk ke Panel Admin</span>
                </button>
            </form>

            <!-- Tombol Kembali ke Website Publik -->
            <div class="mt-6 text-center border-t border-blue-900/50 pt-4">
                <a href="{{ route('beranda') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-400 hover:text-white transition-colors">
                    <span>&larr;</span>
                    <span>Kembali ke Halaman Beranda Publik</span>
                </a>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggleBtn = document.getElementById('toggle-password');
            const passInput = document.getElementById('password');

            if (toggleBtn && passInput) {
                toggleBtn.addEventListener('click', () => {
                    const type = passInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passInput.setAttribute('type', type);
                });
            }
        });
    </script>
</body>
</html>
