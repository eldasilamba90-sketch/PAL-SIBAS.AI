@php
    $currentStep = $activeStep ?? 'dashboard';
@endphp

<!-- Pipeline Alur Terpadu 5 Modul PAL-SIBAS.AI -->
<div class="rounded-2xl sm:rounded-3xl border border-slate-200/90 bg-white p-3.5 sm:p-4 shadow-xs">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <!-- Brand & Info Title -->
        <div class="flex items-center gap-2.5 min-w-0">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white shadow-xs">
                <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="text-xs font-black tracking-tight text-slate-900 uppercase">Pipeline AI Terpadu Kelurahan</span>
                    <span class="inline-flex items-center rounded-full bg-blue-50 border border-blue-200 px-2 py-0.5 text-[10px] font-bold text-blue-700">
                        Dual-Model OLS &amp; YOLO
                    </span>
                </div>
                <p class="text-[11px] text-slate-500 truncate">
                    Sinkronisasi &amp; alur kerja 5 modul terhubung: Labeling &bull; Training &bull; Monitoring &bull; Prediksi Admin &bull; Portal Publik
                </p>
            </div>
        </div>

        <!-- Action Pills Pipeline -->
        <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 shrink-0">
            <!-- 1. Studio Labeling -->
            <button type="button" 
                    data-section-target="labeling" 
                    class="btn-jump-section inline-flex items-center gap-1.5 px-3 py-1.5 sm:py-2 rounded-xl text-xs font-bold transition-all cursor-pointer {{ $currentStep === 'labeling' ? 'bg-blue-600 text-white shadow-sm ring-2 ring-blue-500/20' : 'bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200' }}">
                <span class="flex h-4 w-4 items-center justify-center rounded-full {{ $currentStep === 'labeling' ? 'bg-white text-blue-600' : 'bg-slate-200 text-slate-700' }} text-[10px] font-black">1</span>
                <span>Studio Labeling</span>
            </button>

            <!-- 2. Pelatihan Model -->
            <button type="button" 
                    data-section-target="training" 
                    class="btn-jump-section inline-flex items-center gap-1.5 px-3 py-1.5 sm:py-2 rounded-xl text-xs font-bold transition-all cursor-pointer {{ $currentStep === 'training' ? 'bg-blue-600 text-white shadow-sm ring-2 ring-blue-500/20' : 'bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200' }}">
                <span class="flex h-4 w-4 items-center justify-center rounded-full {{ $currentStep === 'training' ? 'bg-white text-blue-600' : 'bg-slate-200 text-slate-700' }} text-[10px] font-black">2</span>
                <span>Pelatihan Model</span>
            </button>

            <!-- 3. Monitoring Evaluasi -->
            <button type="button" 
                    data-section-target="monitoring" 
                    class="btn-jump-section inline-flex items-center gap-1.5 px-3 py-1.5 sm:py-2 rounded-xl text-xs font-bold transition-all cursor-pointer {{ $currentStep === 'monitoring' ? 'bg-blue-600 text-white shadow-sm ring-2 ring-blue-500/20' : 'bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200' }}">
                <span class="flex h-4 w-4 items-center justify-center rounded-full {{ $currentStep === 'monitoring' ? 'bg-white text-blue-600' : 'bg-slate-200 text-slate-700' }} text-[10px] font-black">3</span>
                <span>Monitoring &amp; Evaluasi</span>
            </button>

            <!-- 4. Uji Prediksi Admin -->
            <button type="button" 
                    data-section-target="prediksi" 
                    class="btn-jump-section inline-flex items-center gap-1.5 px-3 py-1.5 sm:py-2 rounded-xl text-xs font-bold transition-all cursor-pointer {{ $currentStep === 'prediksi' ? 'bg-blue-600 text-white shadow-sm ring-2 ring-blue-500/20' : 'bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200' }}">
                <span class="flex h-4 w-4 items-center justify-center rounded-full {{ $currentStep === 'prediksi' ? 'bg-white text-blue-600' : 'bg-slate-200 text-slate-700' }} text-[10px] font-black">4</span>
                <span>Uji Prediksi Admin</span>
            </button>

            <!-- 5. Form Prediksi Publik -->
            <a href="{{ route('prediksi') }}" 
               target="_blank" 
               class="inline-flex items-center gap-1.5 px-3 py-1.5 sm:py-2 rounded-xl text-xs font-bold transition-all bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 shadow-2xs" 
               title="Buka Form Prediksi Bansos AI Publik di Tab Baru">
                <span class="flex h-4 w-4 items-center justify-center rounded-full bg-emerald-600 text-white text-[10px] font-black">5</span>
                <span>Form Publik</span>
                <svg class="h-3.5 w-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
            </a>
        </div>
    </div>
</div>
