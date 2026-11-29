@props([
    'id' => 'modal-' . uniqid(),
    'title' => 'Formulir Input Data',
    'subtitle' => null,
    'maxWidth' => 'xl',
    'formId' => null,
    'formAction' => null,
    'formMethod' => 'POST',
    'formEnctype' => null,
])

@php
    $widths = [
        'sm' => 'max-w-md',
        'md' => 'max-w-lg',
        'lg' => 'max-w-2xl',
        'xl' => 'max-w-4xl',
        '2xl' => 'max-w-5xl',
        'full' => 'max-w-6xl',
    ];
    $widthClass = $widths[$maxWidth] ?? 'max-w-2xl';
@endphp

<div id="{{ $id }}" 
     class="modal-backdrop-container fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 p-4 backdrop-blur-xs transition-opacity duration-300 sm:p-6" 
     role="dialog" 
     aria-modal="true" 
     aria-labelledby="{{ $id }}-title"
     data-modal-id="{{ $id }}">
     
    <div class="flex min-h-full items-center justify-center p-2 text-center sm:p-0">
        <!-- Modal Card Dialog -->
        <div class="relative w-full {{ $widthClass }} transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all duration-300 border border-slate-200 animate-in fade-in zoom-in-95"
             onclick="event.stopPropagation()">
            
            <!-- Modal Header -->
            <div class="flex items-start justify-between border-b border-slate-100 bg-slate-50/80 px-6 py-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-white shadow-xs">
                        @if(isset($icon))
                            {{ $icon }}
                        @else
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        @endif
                    </div>
                    <div>
                        <h3 id="{{ $id }}-title" class="text-base font-bold text-slate-900">{{ $title }}</h3>
                        @if($subtitle)
                            <p class="text-xs text-slate-500 mt-0.5">{{ $subtitle }}</p>
                        @endif
                    </div>
                </div>

                <button type="button" 
                        onclick="window.closeAppModal('{{ $id }}')" 
                        class="rounded-xl p-1.5 text-slate-400 hover:bg-slate-200 hover:text-slate-700 transition-colors cursor-pointer"
                        title="Tutup Modal">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            @if($formAction || $formId)
                <form id="{{ $formId }}" action="{{ $formAction }}" method="{{ strtolower($formMethod) === 'get' ? 'GET' : 'POST' }}" {!! $formEnctype ? 'enctype="' . $formEnctype . '"' : '' !!}>
                    @if(strtolower($formMethod) !== 'get')
                        @csrf
                        @if(!in_array(strtoupper($formMethod), ['POST', 'GET']))
                            @method($formMethod)
                        @endif
                    @endif
            @endif

            <!-- Modal Body Slot -->
            <div class="px-6 py-5 max-h-[75vh] overflow-y-auto space-y-4">
                {{ $slot }}
            </div>

            <!-- Modal Footer -->
            <div class="flex items-center justify-end gap-3 border-t border-slate-100 bg-slate-50/80 px-6 py-4">
                @if(isset($footer))
                    {{ $footer }}
                @else
                    <button type="button" 
                            onclick="window.closeAppModal('{{ $id }}')" 
                            class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-2xs hover:bg-slate-50 transition-colors cursor-pointer">
                        Batal
                    </button>
                    @if($formAction || $formId)
                        <button type="submit" 
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2 text-xs font-semibold text-white shadow-xs hover:bg-blue-700 transition-colors cursor-pointer">
                            <span>Simpan Data</span>
                        </button>
                    @endif
                @endif
            </div>

            @if($formAction || $formId)
                </form>
            @endif

        </div>
    </div>
</div>

@once
<script>
    window.openAppModal = function(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
    };

    window.closeAppModal = function(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.add('hidden');
            // If no other modal is open, restore body scrolling
            if (!document.querySelector('.modal-backdrop-container:not(.hidden)')) {
                document.body.classList.remove('overflow-hidden');
            }
        }
    };

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const openModals = document.querySelectorAll('.modal-backdrop-container:not(.hidden)');
            openModals.forEach(modal => {
                window.closeAppModal(modal.id);
            });
        }
    });

    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('modal-backdrop-container')) {
            window.closeAppModal(e.target.id);
        }
    });
</script>
@endonce

