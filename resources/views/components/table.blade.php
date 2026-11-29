@props([
    'id' => 'table-' . uniqid(),
    'title' => null,
    'subtitle' => null,
    'badge' => null,
    'headers' => [],
    'empty' => false,
    'emptyMessage' => 'Belum Ada Data Tersedia',
    'emptyDescription' => 'Data belum tercatat di dalam basis data atau tidak ada hasil yang sesuai dengan kriteria pencarian.',
])

<div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xs">
    @if($title || isset($headerActions) || $badge)
        <div class="flex flex-col gap-3 border-b border-slate-100 bg-white px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <div>
                    <div class="flex items-center gap-2">
                        <h4 class="text-sm font-bold text-slate-900">{{ $title }}</h4>
                        @if($badge)
                            <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-0.5 text-[10px] font-bold text-blue-700 border border-blue-100">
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
                <div class="flex flex-wrap items-center gap-2">
                    {{ $headerActions }}
                </div>
            @endif
        </div>
    @endif

    <div class="overflow-x-auto">
        <table id="{{ $id }}" class="w-full text-left text-xs text-slate-600">
            @if(count($headers) > 0)
                <thead class="border-b border-slate-200 bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        @foreach($headers as $th)
                            <th scope="col" class="px-6 py-3.5">{{ $th }}</th>
                        @endforeach
                    </tr>
                </thead>
            @endif

            <tbody class="divide-y divide-slate-100 bg-white">
                @if($empty)
                    <tr>
                        <td colspan="{{ max(1, count($headers)) }}" class="px-6 py-12 text-center">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-50 text-slate-400 mb-3 border border-slate-100">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <h5 class="text-sm font-bold text-slate-800">{{ $emptyMessage }}</h5>
                            <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">{{ $emptyDescription }}</p>
                        </td>
                    </tr>
                @else
                    {{ $slot }}
                @endif
            </tbody>
        </table>
    </div>

    @if(isset($pagination))
        <div class="border-t border-slate-100 bg-slate-50/50 px-6 py-3.5">
            {{ $pagination }}
        </div>
    @endif
</div>

