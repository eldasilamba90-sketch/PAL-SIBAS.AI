@props([
    'id' => 'global-loading-screen',
    'title' => 'Memproses Permintaan...',
    'subtitle' => 'PAL-SIBAS.AI sedang melakukan kalkulasi data. Mohon tunggu...',
    'fullscreen' => true,
])

<div id="{{ $id }}" 
     class="{{ $fullscreen ? 'fixed inset-0 z-[9999] hidden' : 'relative py-8' }} flex items-center justify-center bg-slate-900/60 backdrop-blur-md transition-all duration-300"
     aria-live="polite">
    
    <div class="relative flex flex-col items-center justify-center rounded-3xl bg-white p-8 shadow-2xl border border-slate-200 text-center max-w-sm mx-4 animate-in fade-in zoom-in-95">
        
        <!-- Animated Ring / Spinner with Brand Dot -->
        <div class="relative flex items-center justify-center mb-5">
            <!-- Outer spinning gradient border -->
            <div class="h-16 w-16 animate-spin rounded-full border-4 border-slate-100 border-t-blue-600 border-r-blue-400"></div>
            
            <!-- Inner Glowing Pulse Logo / Icon -->
            <div class="absolute flex h-9 w-9 items-center justify-center rounded-full bg-blue-50 text-blue-600">
                <svg class="h-5 w-5 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
        </div>

        <h4 id="{{ $id }}-title" class="text-base font-extrabold text-slate-900 tracking-tight">{{ $title }}</h4>
        <p id="{{ $id }}-subtitle" class="text-xs text-slate-500 mt-1.5 leading-relaxed">{{ $subtitle }}</p>

        <!-- Progress bar line -->
        <div class="w-full bg-slate-100 h-1.5 rounded-full mt-5 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 via-indigo-500 to-cyan-400 h-full w-1/3 rounded-full animate-indeterminate"></div>
        </div>

    </div>
</div>

<style>
    @keyframes indeterminate {
        0% { transform: translateX(-100%); width: 30%; }
        50% { transform: translateX(100%); width: 60%; }
        100% { transform: translateX(300%); width: 30%; }
    }
    .animate-indeterminate {
        animation: indeterminate 1.8s infinite ease-in-out;
    }
</style>

@once
<script>
    window.showLoading = function(title = 'Memproses Permintaan...', subtitle = 'PAL-SIBAS.AI sedang melakukan kalkulasi data. Mohon tunggu...') {
        const loader = document.getElementById('{{ $id }}');
        if (loader) {
            const elTitle = document.getElementById('{{ $id }}-title');
            const elSubtitle = document.getElementById('{{ $id }}-subtitle');
            if (elTitle) elTitle.textContent = title;
            if (elSubtitle) elSubtitle.textContent = subtitle;
            loader.classList.remove('hidden');
        }
    };

    window.hideLoading = function() {
        const loader = document.getElementById('{{ $id }}');
        if (loader) {
            loader.classList.add('hidden');
        }
    };
</script>
@endonce

