<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Kode OTP - PAL-SIBAS.AI</title>
    <meta name="description" content="Verifikasi Kode OTP Pemulihan Kata Sandi Administrator Kelurahan Palanro.">
    <!-- Favicon Resmi PAL-SIBAS.AI Palanro -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-palanro-symbol.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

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
                    <span class="block text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Verifikasi Keamanan</span>
                </div>
            </a>
        </div>

        <h2 class="mt-6 text-center text-xl font-bold tracking-tight text-white">
            Verifikasi Kode OTP
        </h2>
        <p class="mt-1 text-center text-xs text-slate-400 max-w-sm mx-auto leading-relaxed">
            Masukkan 6 digit kode OTP yang telah dikirimkan ke:
            <span class="block font-mono font-semibold text-blue-300 mt-0.5">{{ $email }}</span>
        </p>
    </div>

    <div class="mt-6 sm:mx-auto sm:w-full sm:max-w-md relative z-10 px-4 sm:px-0">
        <div class="rounded-3xl border border-blue-900/60 bg-[#070f26]/90 p-6 sm:p-8 shadow-2xl backdrop-blur-xl">
            
            <!-- Notifikasi Kode OTP Demo / Simulasi -->
            @if (session('demo_otp'))
                <div class="mb-5 rounded-2xl border border-amber-500/50 bg-amber-950/60 p-4 text-xs text-amber-200">
                    <div class="flex items-center justify-between mb-1">
                        <span class="font-bold text-amber-300 flex items-center gap-1.5">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Kode OTP Administrator:
                        </span>
                        <span class="text-[10px] font-mono uppercase bg-amber-900/80 px-2 py-0.5 rounded border border-amber-700/60">Aktif (10 Menit)</span>
                    </div>
                    <div class="mt-2 flex items-center justify-between bg-[#081230] p-2.5 rounded-xl border border-amber-600/40">
                        <span class="text-slate-400 text-[11px]">Kode 6-Digit:</span>
                        <span class="font-mono text-xl font-black text-amber-300 tracking-widest cursor-pointer select-all" id="demo-otp-code">{{ session('demo_otp') }}</span>
                    </div>
                </div>
            @endif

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
                        <span>Verifikasi Gagal:</span>
                    </div>
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('password.otp.verify') }}" method="POST" id="form-verify-otp" class="space-y-5">
                @csrf

                <!-- Hidden Input untuk Nilai OTP Lengkap -->
                <input type="hidden" name="otp" id="otp-hidden" value="{{ old('otp', '') }}">

                <!-- 6 Kotak Input Digit OTP Interaktif -->
                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-2.5 text-center">
                        Masukkan 6 Digit Kode OTP
                    </label>
                    <div class="flex items-center justify-center gap-2 sm:gap-2.5" id="otp-inputs-container">
                        <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="otp-digit h-12 w-11 sm:h-13 sm:w-12 text-center text-lg sm:text-xl font-mono font-bold rounded-xl border border-blue-900/80 bg-[#0c183a] text-white focus:border-blue-400 focus:ring-2 focus:ring-blue-500/30 focus:outline-none transition-all" autofocus>
                        <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="otp-digit h-12 w-11 sm:h-13 sm:w-12 text-center text-lg sm:text-xl font-mono font-bold rounded-xl border border-blue-900/80 bg-[#0c183a] text-white focus:border-blue-400 focus:ring-2 focus:ring-blue-500/30 focus:outline-none transition-all">
                        <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="otp-digit h-12 w-11 sm:h-13 sm:w-12 text-center text-lg sm:text-xl font-mono font-bold rounded-xl border border-blue-900/80 bg-[#0c183a] text-white focus:border-blue-400 focus:ring-2 focus:ring-blue-500/30 focus:outline-none transition-all">
                        <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="otp-digit h-12 w-11 sm:h-13 sm:w-12 text-center text-lg sm:text-xl font-mono font-bold rounded-xl border border-blue-900/80 bg-[#0c183a] text-white focus:border-blue-400 focus:ring-2 focus:ring-blue-500/30 focus:outline-none transition-all">
                        <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="otp-digit h-12 w-11 sm:h-13 sm:w-12 text-center text-lg sm:text-xl font-mono font-bold rounded-xl border border-blue-900/80 bg-[#0c183a] text-white focus:border-blue-400 focus:ring-2 focus:ring-blue-500/30 focus:outline-none transition-all">
                        <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="otp-digit h-12 w-11 sm:h-13 sm:w-12 text-center text-lg sm:text-xl font-mono font-bold rounded-xl border border-blue-900/80 bg-[#0c183a] text-white focus:border-blue-400 focus:ring-2 focus:ring-blue-500/30 focus:outline-none transition-all">
                    </div>
                </div>

                <!-- Indikator Waktu Kedaluwarsa & Tombol Kirim Ulang -->
                <div class="flex items-center justify-between text-xs pt-1">
                    <div class="flex items-center gap-1.5 text-slate-400">
                        <svg class="h-3.5 w-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Kedaluwarsa: <strong id="otp-timer" class="font-mono text-blue-400 font-bold">10:00</strong></span>
                    </div>

                    <!-- Tombol Kirim Ulang -->
                    <button type="submit" form="form-resend-otp" id="btn-resend-otp" class="text-[11px] font-semibold text-blue-400 hover:text-blue-300 underline cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                        Kirim Ulang Kode OTP
                    </button>
                </div>

                <!-- Tombol Submit Verifikasi -->
                <button type="submit" id="btn-submit-otp"
                        class="w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 px-4 text-xs shadow-lg shadow-blue-900/30 transition-all active:scale-95 cursor-pointer">
                    <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Verifikasi &amp; Lanjutkan</span>
                </button>
            </form>

            <!-- Form Tersembunyi untuk Kirim Ulang OTP -->
            <form id="form-resend-otp" action="{{ route('password.otp.resend') }}" method="POST" class="hidden">
                @csrf
            </form>

            <!-- Navigasi Kembali -->
            <div class="mt-6 text-center border-t border-blue-900/50 pt-4 flex items-center justify-between">
                <a href="{{ route('password.request') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-400 hover:text-white transition-colors">
                    <span>&larr;</span>
                    <span>Ganti Alamat Email</span>
                </a>
                <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-400 hover:text-white transition-colors">
                    Batal
                </a>
            </div>

        </div>
    </div>

    <!-- Script Interaktif Kotak OTP & Countdown Timer -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const digits = document.querySelectorAll('.otp-digit');
            const hiddenInput = document.getElementById('otp-hidden');
            const form = document.getElementById('form-verify-otp');
            const timerEl = document.getElementById('otp-timer');
            const btnResend = document.getElementById('btn-resend-otp');

            // 1. Sinkronisasi nilai jika ada old value
            if (hiddenInput && hiddenInput.value) {
                const chars = hiddenInput.value.split('');
                digits.forEach((input, i) => {
                    if (chars[i]) input.value = chars[i];
                });
            }

            function updateHiddenInput() {
                let code = '';
                digits.forEach(d => { code += d.value; });
                if (hiddenInput) hiddenInput.value = code;
                return code;
            }

            // 2. Keyboard Navigation Auto-Advance & Backspace
            digits.forEach((input, index) => {
                input.addEventListener('input', (e) => {
                    const val = e.target.value.replace(/[^0-9]/g, '');
                    e.target.value = val ? val[val.length - 1] : '';

                    const fullCode = updateHiddenInput();

                    if (e.target.value && index < digits.length - 1) {
                        digits[index + 1].focus();
                    }

                    // Auto-submit saat 6 digit lengkap
                    if (fullCode.length === 6 && form) {
                        form.submit();
                    }
                });

                input.addEventListener('keydown', (e) => {
                    if (e.key === 'Backspace' && !input.value && index > 0) {
                        digits[index - 1].focus();
                        digits[index - 1].value = '';
                        updateHiddenInput();
                    }
                });

                // Support Paste 6-digit sekaligus
                input.addEventListener('paste', (e) => {
                    e.preventDefault();
                    const pasted = (e.clipboardData || window.clipboardData).getData('text').trim();
                    const numeric = pasted.replace(/[^0-9]/g, '').slice(0, 6);
                    if (numeric.length > 0) {
                        numeric.split('').forEach((char, i) => {
                            if (digits[i]) digits[i].value = char;
                        });
                        const full = updateHiddenInput();
                        if (digits[Math.min(numeric.length, 5)]) {
                            digits[Math.min(numeric.length, 5)].focus();
                        }
                        if (full.length === 6 && form) {
                            form.submit();
                        }
                    }
                });
            });

            // 3. Countdown Timer (10 Menit = 600 Detik)
            let remainingSeconds = 600;
            const timerInterval = setInterval(() => {
                if (remainingSeconds <= 0) {
                    clearInterval(timerInterval);
                    if (timerEl) {
                        timerEl.textContent = 'Kedaluwarsa';
                        timerEl.classList.remove('text-blue-400');
                        timerEl.classList.add('text-rose-400');
                    }
                    return;
                }
                remainingSeconds--;
                const minutes = Math.floor(remainingSeconds / 60);
                const seconds = remainingSeconds % 60;
                if (timerEl) {
                    timerEl.textContent = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
                }
            }, 1000);
        });
    </script>

</body>
</html>
