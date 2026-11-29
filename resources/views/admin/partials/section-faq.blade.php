<div id="section-faq" class="admin-section hidden space-y-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-6">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-blue-600 bg-blue-50 px-2 py-0.5 rounded border border-blue-200">
                        Pusat Bantuan &amp; FAQ
                    </span>
                    <h2 class="text-base font-bold text-slate-900 mt-1">Kelola Konten FAQ Bantuan Sosial</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Daftar pertanyaan dan jawaban yang ditampilkan kepada masyarakat pada modul FAQ web publik.</p>
                </div>
                <button type="button" id="btn-tambah-faq-modal" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-3.5 py-2 text-xs font-semibold shadow-xs transition-colors cursor-pointer">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah FAQ Baru</span>
                </button>
            </div>

            <div class="space-y-3" id="faq-list-container">
                @forelse($faqList ?? [] as $faq)
                    @php
                        $katColor = str_contains(strtolower($faq->kategori), 'kriteria') || str_contains($faq->nama_kategori ?? '', 'RTLH')
                            ? 'bg-rose-50 text-rose-700 border-rose-200'
                            : (str_contains(strtolower($faq->kategori), 'prosedur') || str_contains($faq->nama_kategori ?? '', 'BPNT')
                                ? 'bg-amber-50 text-amber-700 border-amber-200'
                                : 'bg-blue-50 text-blue-700 border-blue-200');
                    @endphp
                    <div class="faq-item rounded-xl border border-slate-200 p-4 hover:border-slate-300 transition-colors" data-id="{{ $faq->id }}" data-kategori="{{ $faq->kategori }}" data-nama-kategori="{{ $faq->nama_kategori }}" data-regulasi="{{ $faq->dasar_regulasi }}">
                        <div class="flex items-center justify-between">
                            <span class="faq-kategori text-[10px] font-bold uppercase px-2 py-0.5 rounded border {{ $katColor }}">
                                {{ $faq->nama_kategori ?? ucfirst($faq->kategori) }}
                            </span>
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button" class="btn-edit-faq p-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 text-slate-600 hover:text-blue-600 shadow-2xs transition-colors cursor-pointer" title="Edit Konten FAQ" data-id="{{ $faq->id }}">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <button type="button" class="btn-delete-faq p-1.5 rounded-lg border border-slate-200 hover:border-rose-200 bg-white hover:bg-rose-50 text-slate-400 hover:text-rose-600 shadow-2xs transition-colors cursor-pointer" title="Hapus Pertanyaan FAQ" data-id="{{ $faq->id }}">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="faq-pertanyaan font-bold text-xs text-slate-900 mt-2">{{ $faq->pertanyaan }}</div>
                        <div class="faq-jawaban text-xs text-slate-600 mt-1 leading-relaxed">{!! $faq->jawaban !!}</div>
                        @if(!empty($faq->dasar_regulasi))
                            <div class="mt-2 text-[10px] text-slate-400 font-medium faq-regulasi">
                                <strong>Dasar Regulasi:</strong> {{ $faq->dasar_regulasi }}
                            </div>
                        @endif
                    </div>
                @empty
                    <div id="empty-faq-placeholder" class="text-center rounded-xl border border-dashed border-slate-200 p-8 text-slate-400 text-xs">
                        Belum ada konten FAQ tersimpan di database. Klik tombol "Tambah FAQ Baru" untuk membuat pertanyaan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
