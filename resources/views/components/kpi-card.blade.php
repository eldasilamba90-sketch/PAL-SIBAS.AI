@props([
    'title' => 'Metrik',
    'value' => '0',
    'subvalue' => null,
    'variant' => 'primary',
    'trend' => null,
])

@php
    $variants = [
        'primary' => [
            'border' => 'border-blue-100 hover:border-blue-300',
            'iconBg' => 'bg-blue-50 text-blue-600',
            'valueColor' => 'text-slate-900',
            'accent' => 'from-blue-600 to-indigo-600',
        ],
        'danger' => [
            'border' => 'border-rose-100 hover:border-rose-300',
            'iconBg' => 'bg-rose-50 text-rose-600',
            'valueColor' => 'text-rose-900',
            'accent' => 'from-rose-600 to-pink-600',
        ],
        'warning' => [
            'border' => 'border-amber-100 hover:border-amber-300',
            'iconBg' => 'bg-amber-50 text-amber-600',
            'valueColor' => 'text-amber-900',
            'accent' => 'from-amber-500 to-orange-500',
        ],
        'success' => [
            'border' => 'border-emerald-100 hover:border-emerald-300',
            'iconBg' => 'bg-emerald-50 text-emerald-600',
            'valueColor' => 'text-emerald-900',
            'accent' => 'from-emerald-600 to-teal-600',
        ],
        'slate' => [
            'border' => 'border-slate-200 hover:border-slate-300',
            'iconBg' => 'bg-slate-100 text-slate-700',
            'valueColor' => 'text-slate-900',
            'accent' => 'from-slate-700 to-slate-900',
        ],
    ];
    $v = $variants[$variant] ?? $variants['primary'];
@endphp

<div {{ $attributes->merge(['class' => "relative overflow-hidden rounded-3xl border {$v['border']} bg-white p-5 shadow-xs transition-all duration-300 hover:shadow-md hover:-translate-y-0.5 group"]) }}>
    <!-- Top subtle accent bar -->
    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r {{ $v['accent'] }} opacity-80"></div>

    <div class="flex items-center justify-between">
        <span class="text-xs font-semibold text-slate-500 tracking-wide uppercase">{{ $title }}</span>
        <div class="flex h-10 w-10 items-center justify-center rounded-2xl {{ $v['iconBg'] }} transition-transform group-hover:scale-110 shadow-2xs">
            @if(isset($icon))
                {{ $icon }}
            @else
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            @endif
        </div>
    </div>

    <div class="mt-3 flex items-baseline gap-2">
        <span class="text-2xl font-black tracking-tight {{ $v['valueColor'] }} font-mono">{{ $value }}</span>
        @if($subvalue)
            <span class="text-xs font-medium text-slate-400">{{ $subvalue }}</span>
        @endif
    </div>

    @if($trend || $slot->isNotEmpty())
        <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
            @if($trend)
                <span class="font-medium">{{ $trend }}</span>
            @endif
            {{ $slot }}
        </div>
    @endif
</div>

