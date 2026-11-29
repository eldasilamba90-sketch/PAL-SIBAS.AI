@props([
    'type' => 'info',
    'title' => null,
    'message' => null,
    'dismissible' => true,
])

@php
    $type = strtolower($type);
    if ($type === 'gagal' || $type === 'danger') {
        $type = 'error';
    } elseif ($type === 'berhasil') {
        $type = 'success';
    } elseif ($type === 'peringatan') {
        $type = 'warning';
    }

    $configs = [
        'success' => [
            'border' => 'border-emerald-200',
            'bg' => 'bg-emerald-50/90',
            'text' => 'text-emerald-900',
            'iconBg' => 'bg-emerald-600 text-white',
            'iconColor' => 'text-emerald-600',
            'defaultTitle' => 'Berhasil!',
        ],
        'error' => [
            'border' => 'border-rose-200',
            'bg' => 'bg-rose-50/90',
            'text' => 'text-rose-900',
            'iconBg' => 'bg-rose-600 text-white',
            'iconColor' => 'text-rose-600',
            'defaultTitle' => 'Terjadi Kesalahan!',
        ],
        'warning' => [
            'border' => 'border-amber-200',
            'bg' => 'bg-amber-50/90',
            'text' => 'text-amber-900',
            'iconBg' => 'bg-amber-500 text-white',
            'iconColor' => 'text-amber-600',
            'defaultTitle' => 'Peringatan!',
        ],
        'info' => [
            'border' => 'border-blue-200',
            'bg' => 'bg-blue-50/90',
            'text' => 'text-blue-900',
            'iconBg' => 'bg-blue-600 text-white',
            'iconColor' => 'text-blue-600',
            'defaultTitle' => 'Informasi',
        ],
    ];

    $cfg = $configs[$type] ?? $configs['info'];
    $heading = $title ?? $cfg['defaultTitle'];
@endphp

<div {{ $attributes->merge(['class' => "relative flex items-start gap-3 rounded-2xl border {$cfg['border']} {$cfg['bg']} p-4 {$cfg['text']} shadow-xs backdrop-blur-xs transition-all duration-300 animate-in fade-in slide-in-from-top-1"]) }} role="alert">
    <!-- Icon -->
    <div class="flex-shrink-0 mt-0.5">
        @if($type === 'success')
            <span class="flex h-6 w-6 items-center justify-center rounded-full {{ $cfg['iconBg'] }} shadow-xs">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </span>
        @elseif($type === 'error')
            <span class="flex h-6 w-6 items-center justify-center rounded-full {{ $cfg['iconBg'] }} shadow-xs">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </span>
        @elseif($type === 'warning')
            <span class="flex h-6 w-6 items-center justify-center rounded-full {{ $cfg['iconBg'] }} shadow-xs">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </span>
        @else
            <span class="flex h-6 w-6 items-center justify-center rounded-full {{ $cfg['iconBg'] }} shadow-xs">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </span>
        @endif
    </div>

    <!-- Content Body -->
    <div class="flex-1 min-w-0 pr-6 text-sm">
        @if($heading)
            <h5 class="font-bold tracking-tight text-sm mb-1 leading-snug">{{ $heading }}</h5>
        @endif
        <div class="text-xs leading-relaxed opacity-95">
            {{ $message ?? $slot }}
        </div>
    </div>

    <!-- Dismiss Button -->
    @if($dismissible)
        <button type="button" 
                onclick="this.closest('[role=alert]').remove()" 
                class="absolute right-3 top-3 inline-flex h-6 w-6 items-center justify-center rounded-lg text-slate-400 hover:text-slate-700 hover:bg-black/5 transition-colors cursor-pointer"
                title="Tutup pesan">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    @endif
</div>

