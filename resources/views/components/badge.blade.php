@props([
    'type' => 'default',
    'text' => null,
    'dot' => true,
    'size' => 'xs',
])

@php
    $typeLower = strtolower($type);

    if (str_contains($typeLower, 'rtlh') || str_contains($typeLower, 'bsps') || str_contains($typeLower, 'beras') || str_contains($typeLower, 'cpp')) {
        $badgeClass = 'bg-rose-50 text-rose-700 border-rose-200 ring-rose-500/10';
        $dotClass = 'bg-rose-500';
        $defaultText = 'Beras CPP';
    } elseif (str_contains($typeLower, 'bpnt')) {
        $badgeClass = 'bg-amber-50 text-amber-700 border-amber-200 ring-amber-500/10';
        $dotClass = 'bg-amber-500';
        $defaultText = 'BPNT';
    } elseif (str_contains($typeLower, 'pkh')) {
        $badgeClass = 'bg-blue-50 text-blue-700 border-blue-200 ring-blue-500/10';
        $dotClass = 'bg-blue-500';
        $defaultText = 'PKH';
    } elseif (str_contains($typeLower, 'mandiri') || str_contains($typeLower, 'layak')) {
        $badgeClass = 'bg-emerald-50 text-emerald-700 border-emerald-200 ring-emerald-500/10';
        $dotClass = 'bg-emerald-500';
        $defaultText = 'Mandiri';
    } elseif (str_contains($typeLower, 'aktif') || $typeLower === 'success') {
        $badgeClass = 'bg-emerald-50 text-emerald-700 border-emerald-200 ring-emerald-500/10';
        $dotClass = 'bg-emerald-500';
        $defaultText = 'Aktif';
    } elseif (str_contains($typeLower, 'non') || $typeLower === 'danger' || $typeLower === 'error') {
        $badgeClass = 'bg-rose-50 text-rose-700 border-rose-200 ring-rose-500/10';
        $dotClass = 'bg-rose-500';
        $defaultText = 'Non-Aktif';
    } elseif ($typeLower === 'warning') {
        $badgeClass = 'bg-amber-50 text-amber-700 border-amber-200 ring-amber-500/10';
        $dotClass = 'bg-amber-500';
        $defaultText = 'Peringatan';
    } else {
        $badgeClass = 'bg-slate-100 text-slate-700 border-slate-200 ring-slate-500/10';
        $dotClass = 'bg-slate-400';
        $defaultText = $type;
    }

    $sizes = [
        'xs' => 'text-[10px] px-2.5 py-0.5 gap-1.5',
        'sm' => 'text-xs px-3 py-1 gap-2',
        'md' => 'text-sm px-3.5 py-1.5 gap-2',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['xs'];
    $displayText = $text ?? ($slot->isNotEmpty() ? $slot : $defaultText);
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full font-bold uppercase tracking-wider border shadow-2xs {$badgeClass} {$sizeClass} ring-1"]) }}>
    @if($dot)
        <span class="h-1.5 w-1.5 rounded-full {{ $dotClass }} animate-pulse"></span>
    @endif
    <span>{{ $displayText }}</span>
</span>

