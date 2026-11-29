@props([
    'id' => 'modal-confirm-' . uniqid(),
    'title' => 'Konfirmasi Tindakan',
    'message' => 'Apakah Anda yakin ingin melanjutkan tindakan ini? Data yang telah diubah atau dihapus mungkin tidak dapat dikembalikan.',
    'type' => 'danger',
    'confirmText' => 'Ya, Lanjutkan',
    'cancelText' => 'Batal',
    'formAction' => null,
    'formMethod' => 'POST',
    'formId' => null,
    'confirmButtonId' => null,
])

@php
    $type = strtolower($type);
    $themes = [
        'danger' => [
            'iconBg' => 'bg-rose-100 text-rose-600',
            'btnBg' => 'bg-rose-600 hover:bg-rose-700 text-white',
            'border' => 'border-rose-100',
        ],
        'warning' => [
            'iconBg' => 'bg-amber-100 text-amber-600',
            'btnBg' => 'bg-amber-600 hover:bg-amber-700 text-white',
            'border' => 'border-amber-100',
        ],
        'info' => [
            'iconBg' => 'bg-blue-100 text-blue-600',
            'btnBg' => 'bg-blue-600 hover:bg-blue-700 text-white',
            'border' => 'border-blue-100',
        ],
        'success' => [
            'iconBg' => 'bg-emerald-100 text-emerald-600',
            'btnBg' => 'bg-emerald-600 hover:bg-emerald-700 text-white',
            'border' => 'border-emerald-100',
        ],
    ];
    $theme = $themes[$type] ?? $themes['danger'];
@endphp

<div id="{{ $id }}" 
     class="modal-backdrop-container fixed inset-0 z-[9999] hidden overflow-y-auto bg-slate-950/60 backdrop-blur-xs transition-opacity duration-300" 
     role="dialog" 
     aria-modal="true" 
     data-modal-id="{{ $id }}">
     
    <div class="flex min-h-screen w-full items-center justify-center p-4 py-16 sm:p-6 text-center">
        <div class="relative w-full max-w-md my-auto transform overflow-hidden rounded-3xl bg-white p-6 sm:p-7 text-left shadow-2xl transition-all duration-300 border border-slate-200 animate-in fade-in zoom-in-95"
             onclick="event.stopPropagation()">
            
            <div class="flex items-start gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl {{ $theme['iconBg'] }} shadow-xs modal-confirm-icon-box">
                    <svg class="h-6 w-6 modal-confirm-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>

                <div class="flex-1">
                    <h4 class="text-base font-bold text-slate-900 leading-snug modal-confirm-title">{{ $title }}</h4>
                    <p class="mt-2 text-xs text-slate-600 leading-relaxed modal-confirm-message">
                        {{ $message }}
                    </p>
                    {{ $slot }}
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                <button type="button" 
                        onclick="window.closeAppModal('{{ $id }}')" 
                        class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 shadow-2xs hover:bg-slate-50 transition-colors cursor-pointer modal-confirm-cancel-btn">
                    {{ $cancelText }}
                </button>

                @if($formAction || $formId)
                    <form id="{{ $formId }}" action="{{ $formAction }}" method="POST" class="inline">
                        @csrf
                        @if(strtoupper($formMethod) !== 'POST')
                            @method($formMethod)
                        @endif
                        <button type="submit" 
                                id="{{ $confirmButtonId }}"
                                class="inline-flex items-center justify-center rounded-xl {{ $theme['btnBg'] }} px-5 py-2.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer modal-confirm-btn">
                            {{ $confirmText }}
                        </button>
                    </form>
                @else
                    <button type="button" 
                            id="{{ $confirmButtonId }}"
                            class="inline-flex items-center justify-center rounded-xl {{ $theme['btnBg'] }} px-5 py-2.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer modal-confirm-btn">
                        {{ $confirmText }}
                    </button>
                @endif
            </div>

        </div>
    </div>
</div>

@once
<script>
    window.openAppModal = window.openAppModal || function(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
    };

    window.closeAppModal = window.closeAppModal || function(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.add('hidden');
            if (!document.querySelector('.modal-backdrop-container:not(.hidden)')) {
                document.body.classList.remove('overflow-hidden');
            }
        }
    };

    // Close on ESC and backdrop
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const openModals = document.querySelectorAll('.modal-backdrop-container:not(.hidden)');
            openModals.forEach(m => window.closeAppModal(m.id));
        }
    });

    document.addEventListener('click', (e) => {
        if (e.target.classList && e.target.classList.contains('modal-backdrop-container')) {
            window.closeAppModal(e.target.id);
        }
    });

    window.confirmModal = function({
        title = 'Konfirmasi Tindakan',
        message = 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
        type = 'danger',
        confirmText = 'Ya, Lanjutkan',
        cancelText = 'Batal'
    } = {}) {
        return new Promise((resolve) => {
            let modal = document.getElementById('modal-app-confirm');
            if (!modal) {
                // Buat elemen modal secara dinamis jika belum ada di DOM
                modal = document.createElement('div');
                modal.id = 'modal-app-confirm';
                modal.className = 'modal-backdrop-container fixed inset-0 z-[9999] hidden overflow-y-auto bg-slate-950/60 backdrop-blur-xs transition-opacity duration-300';
                modal.setAttribute('role', 'dialog');
                modal.setAttribute('aria-modal', 'true');
                modal.setAttribute('data-modal-id', 'modal-app-confirm');
                modal.innerHTML = `
                    <div class="flex min-h-screen w-full items-center justify-center p-4 py-16 sm:p-6 text-center">
                        <div class="relative w-full max-w-md my-auto transform overflow-hidden rounded-3xl bg-white p-6 sm:p-7 text-left shadow-2xl transition-all duration-300 border border-slate-200 animate-in fade-in zoom-in-95" onclick="event.stopPropagation()">
                            <div class="flex items-start gap-4">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-rose-100 text-rose-600 shadow-xs modal-confirm-icon-box">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-base font-bold text-slate-800 modal-confirm-title">${title}</h3>
                                    <p class="mt-2 text-xs text-slate-500 leading-relaxed modal-confirm-message">${message}</p>
                                </div>
                            </div>
                            <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5">
                                <button type="button" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 shadow-xs transition-colors cursor-pointer modal-confirm-cancel-btn">
                                    ${cancelText || 'Batal'}
                                </button>
                                <button type="button" class="inline-flex items-center justify-center rounded-xl bg-rose-600 hover:bg-rose-700 text-white px-5 py-2.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer modal-confirm-btn">
                                    ${confirmText}
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                document.body.appendChild(modal);
            }

            const titleEl = modal.querySelector('.modal-confirm-title');
            const msgEl = modal.querySelector('.modal-confirm-message');
            const btnConfirm = modal.querySelector('.modal-confirm-btn');
            const btnCancel = modal.querySelector('.modal-confirm-cancel-btn');
            const iconBox = modal.querySelector('.modal-confirm-icon-box');

            if (titleEl) titleEl.textContent = title;
            if (msgEl) msgEl.textContent = message;
            if (btnConfirm) btnConfirm.textContent = confirmText;
            if (btnCancel) {
                btnCancel.textContent = cancelText;
                btnCancel.style.display = cancelText ? 'inline-block' : 'none';
            }

            // Terapkan varian warna
            if (type === 'danger' || type === 'error' || type === 'gagal') {
                if (btnConfirm) btnConfirm.className = 'inline-flex items-center justify-center rounded-xl bg-rose-600 hover:bg-rose-700 text-white px-5 py-2.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer modal-confirm-btn';
                if (iconBox) iconBox.className = 'flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-rose-100 text-rose-600 shadow-xs modal-confirm-icon-box';
            } else if (type === 'warning' || type === 'peringatan') {
                if (btnConfirm) btnConfirm.className = 'inline-flex items-center justify-center rounded-xl bg-amber-600 hover:bg-amber-700 text-white px-5 py-2.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer modal-confirm-btn';
                if (iconBox) iconBox.className = 'flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-100 text-amber-600 shadow-xs modal-confirm-icon-box';
            } else if (type === 'success' || type === 'berhasil') {
                if (btnConfirm) btnConfirm.className = 'inline-flex items-center justify-center rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer modal-confirm-btn';
                if (iconBox) iconBox.className = 'flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600 shadow-xs modal-confirm-icon-box';
            } else {
                if (btnConfirm) btnConfirm.className = 'inline-flex items-center justify-center rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 text-xs font-semibold shadow-xs transition-colors cursor-pointer modal-confirm-btn';
                if (iconBox) iconBox.className = 'flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-blue-100 text-blue-600 shadow-xs modal-confirm-icon-box';
            }

            const onConfirm = () => {
                cleanup();
                window.closeAppModal('modal-app-confirm');
                resolve(true);
            };

            const onCancel = () => {
                cleanup();
                window.closeAppModal('modal-app-confirm');
                resolve(false);
            };

            function cleanup() {
                if (btnConfirm) btnConfirm.removeEventListener('click', onConfirm);
                if (btnCancel) btnCancel.removeEventListener('click', onCancel);
            }

            if (btnConfirm) btnConfirm.addEventListener('click', onConfirm);
            if (btnCancel) btnCancel.addEventListener('click', onCancel);

            window.openAppModal('modal-app-confirm');
        });
    };

    window.alertModal = function({
        title = 'Pemberitahuan',
        message = '',
        type = 'info',
        okText = 'Mengerti'
    } = {}) {
        return window.confirmModal({
            title,
            message,
            type,
            confirmText: okText,
            cancelText: ''
        });
    };

    // Cegah semua alert browser bawaan secara global
    window.alert = function(msg) {
        if (typeof window.alertModal === 'function') {
            window.alertModal({
                title: 'Pemberitahuan',
                message: typeof msg === 'object' ? JSON.stringify(msg) : String(msg),
                type: 'info'
            });
        }
    };
</script>
@endonce
