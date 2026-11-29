@props([
    'position' => 'bottom-right',
])

@php
    $positions = [
        'bottom-right' => 'bottom-5 right-5',
        'bottom-left' => 'bottom-5 left-5',
        'top-right' => 'top-5 right-5',
        'top-center' => 'top-5 left-1/2 -translate-x-1/2',
    ];
    $posClass = $positions[$position] ?? 'bottom-5 right-5';
@endphp

<div id="toast-container" class="fixed {{ $posClass }} z-[9999] flex flex-col gap-2.5 pointer-events-none max-w-sm w-full px-4"></div>

@once
<script>
    window.triggerToast = function(message, type = 'success', duration = 3500) {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = 'pointer-events-auto flex items-center gap-3 rounded-2xl border p-4 shadow-xl backdrop-blur-md transition-all duration-300 transform translate-y-3 opacity-0';

        let iconSvg = '';
        let colorClasses = '';

        if (type === 'error' || type === 'danger' || type === 'gagal') {
            colorClasses = 'border-rose-200 bg-rose-50/95 text-rose-900';
            iconSvg = `<span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-rose-600 text-white shadow-xs">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </span>`;
        } else if (type === 'warning' || type === 'peringatan') {
            colorClasses = 'border-amber-200 bg-amber-50/95 text-amber-900';
            iconSvg = `<span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-amber-500 text-white shadow-xs">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </span>`;
        } else if (type === 'info') {
            colorClasses = 'border-blue-200 bg-blue-50/95 text-blue-900';
            iconSvg = `<span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-blue-600 text-white shadow-xs">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>`;
        } else {
            colorClasses = 'border-emerald-200 bg-emerald-50/95 text-emerald-900';
            iconSvg = `<span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white shadow-xs">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </span>`;
        }

        toast.className += ` ${colorClasses}`;
        toast.innerHTML = `
            ${iconSvg}
            <div class="flex-1 text-xs font-semibold leading-snug">${message}</div>
            <button type="button" class="text-slate-400 hover:text-slate-700 transition-colors cursor-pointer" onclick="this.parentElement.remove()">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        `;

        container.appendChild(toast);

        // Animate in
        requestAnimationFrame(() => {
            toast.classList.remove('translate-y-3', 'opacity-0');
            toast.classList.add('translate-y-0', 'opacity-100');
        });

        // Auto dismiss
        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 300);
        }, duration);
    };
</script>
@endonce

