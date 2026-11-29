@props([
    'title' => null,
    'subtitle' => null,
    'badge' => null,
    'icon' => null,
    'padding' => 'p-6',
])

<div {{ $attributes->merge(['class' => 'rounded-3xl border border-slate-200 bg-white shadow-xs transition-all duration-200']) }}>
    @if($title || $subtitle || isset($headerActions) || $badge || $icon)
        <div class="flex items-center justify-between border-b border-slate-100 bg-white px-6 py-4 rounded-t-3xl">
            <div class="flex items-center gap-3">
                @if($icon)
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600 border border-blue-100">
                        {{ $icon }}
                    </div>
                @endif
                <div>
                    <div class="flex items-center gap-2">
                        <h4 class="text-sm font-bold text-slate-900">{{ $title }}</h4>
                        @if($badge)
                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-700">
                                {{ $badge }}
                            </span>
                        @endif
                    </div>
                    @if($subtitle)
                        <p class="text-xs text-slate-500 mt-0.5">{{ $subtitle }}</p>
                    @endif
                </div>
            </div>

            @if(isset($headerActions))
                <div class="flex items-center gap-2">
                    {{ $headerActions }}
                </div>
            @endif
        </div>
    @endif

    <div class="{{ $padding }}">
        {{ $slot }}
    </div>

    @if(isset($footer))
        <div class="border-t border-slate-100 bg-slate-50/60 px-6 py-3.5 rounded-b-3xl text-xs text-slate-500">
            {{ $footer }}
        </div>
    @endif
</div>

