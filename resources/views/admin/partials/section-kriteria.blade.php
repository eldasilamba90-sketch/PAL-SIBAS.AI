<div id="section-kriteria" class="admin-section hidden space-y-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <!-- Header Section -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-5 mb-6">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-amber-700 bg-amber-50 px-2 py-0.5 rounded border border-amber-200">
                        Regulasi &amp; Parameter
                    </span>
                    <h2 class="text-base font-bold text-slate-900 mt-1">Kriteria, Bobot Poin &amp; Regulasi Bantuan Sosial</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Konfigurasi bobot poin variabel fisik dan sinkronisasi regulasi Kemensos RI / PUPR BSPS.</p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" id="btn-tambah-kriteria-modal"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white px-3.5 py-2 text-xs font-semibold shadow-xs transition-colors cursor-pointer">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Tambah Parameter</span>
                    </button>
                </div>
            </div>

            <!-- Tab 1: Kartu Parameter Indikator Fisik Dinamis -->
            <div class="space-y-4 mb-8">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <span class="text-xs font-bold text-slate-800">1. Data Parameter &amp; Bobot Poin Indikator Fisik</span>
                    <span class="text-[11px] text-slate-400">Total {{ $kriteriaGrouped->count() }} Kategori Indikator Fisik Standar</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" id="cards-kriteria-container">
                    @php
                        $colorPalettes = [
                            0 => ['kode' => '', 'color' => 'rose'],
                            1 => ['kode' => '', 'color' => 'amber'],
                            2 => ['kode' => '', 'color' => 'blue'],
                            3 => ['kode' => '', 'color' => 'teal'],
                            4 => ['kode' => 'X₅', 'color' => 'emerald'],
                            5 => ['kode' => 'X₆', 'color' => 'indigo'],
                        ];
                    @endphp

                    @foreach($kriteriaGrouped as $key => $subItems)
                        @php
                            $loopIndex = $loop->index;
                            $meta = $colorPalettes[$loopIndex % count($colorPalettes)];
                            $maxBobot = $subItems->max('bobot_poin') ?? 0;
                        @endphp
                        <div class="rounded-xl border border-slate-200 p-4 bg-slate-50/70 hover:bg-slate-50 transition-all flex flex-col justify-between card-indikator" data-indikator="{{ $key }}">
                            <div>
                                <div class="flex items-center justify-between">
                                    <div class="text-xs font-bold text-slate-700">{{ ($loopIndex + 1) . '. ' . $key }}</div>
                                    
                                </div>
                                <div class="text-2xl font-black text-slate-900 mt-1 max-bobot-text">{{ (int)$maxBobot }} Poin</div>
                                <ul class="text-[11px] text-slate-600 mt-3 space-y-1.5 sub-items-list">
                                    @foreach($subItems as $sub)
                                        <li class="flex items-center justify-between py-0.5 border-b border-slate-200/50 last:border-none" data-id="{{ $sub->id_kriteria }}">
                                            <span class="truncate pr-1 text-slate-600 sub-kondisi-label" title="{{ $sub->sub_kondisi }}">{{ $sub->sub_kondisi }}</span>
                                            <span class="font-mono font-semibold text-slate-900 shrink-0 sub-bobot-label">{{ (int)$sub->bobot_poin }} Poin</span>
                                        </li>
                                    @endforeach
                                    @if($subItems->isEmpty())
                                        <li class="text-slate-400 italic">Belum ada parameter.</li>
                                    @endif
                                </ul>
                            </div>
                            <div class="mt-4 pt-3 border-t border-slate-200/60 flex items-center justify-between">
                                <span class="text-[10px] text-slate-400 sub-count-label">{{ $subItems->count() }} Pilihan</span>
                                <button type="button" class="btn-kelola-indikator p-1.5 rounded-lg border border-slate-200 bg-white hover:bg-blue-50 hover:border-blue-200 text-blue-600 hover:text-blue-700 transition-colors shadow-2xs cursor-pointer inline-flex items-center justify-center" title="Kelola / Ubah Bobot Parameter" data-indikator="{{ $key }}">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Tab 2: Tabel Seluruh Parameter Kriteria (CRUD Lengkap) -->
            <div class="space-y-4 mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
                    <div>
                        <div class="text-xs font-bold text-slate-800">2. Tabel Manajemen Seluruh Parameter Kriteria &amp; Bobot Poin</div>
                        <p class="text-[11px] text-slate-400">Variabel bobot fisik yang digunakan dalam asesmen kelayakan bantuan sosial.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <!-- Filter Kategori Indikator -->
                        <select id="filter-kriteria-kategori" class="rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-xs text-slate-700 focus:border-slate-900 focus:outline-none cursor-pointer">
                            <option value="all">Semua Indikator</option>
                            @foreach($kriteriaGrouped->keys() as $kat)
                                <option value="{{ $kat }}">{{ $kat }}</option>
                            @endforeach
                        </select>
                        <span id="kriteria-total-count" class="text-xs font-mono text-slate-500 bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-1 whitespace-nowrap">
                            {{ isset($kriteriaList) ? $kriteriaList->count() : 0 }} Pilihan
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            <tr>
                                <th class="py-2.5 px-3">ID</th>
                                <th class="py-2.5 px-3">Kategori Indikator</th>
                                <th class="py-2.5 px-3">Parameter / Sub-Kondisi Fisik</th>
                                <th class="py-2.5 px-3">Bobot Poin</th>
                                <th class="py-2.5 px-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="table-kriteria-body" class="divide-y divide-slate-100">
                            @if(isset($kriteriaList) && $kriteriaList->count() > 0)
                                @foreach($kriteriaList as $k)
                                    <tr class="hover:bg-slate-50/60 transition-colors kriteria-row" data-id="{{ $k->id_kriteria }}" data-kategori="{{ $k->nama_indikator }}">
                                        <td class="py-3 px-3 font-mono text-slate-500">#{{ $k->id_kriteria }}</td>
                                        <td class="py-3 px-3">
                                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                                {{ $k->nama_indikator }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-3 font-medium text-slate-900 col-sub-kondisi">{{ $k->sub_kondisi }}</td>
                                        <td class="py-3 px-3 font-mono font-bold text-slate-900 text-sm col-bobot-poin">
                                            +{{ (int)$k->bobot_poin }} Poin
                                        </td>
                                        <td class="py-3 px-3 text-right">
                                            <div class="inline-flex items-center gap-1.5 justify-end">
                                                <button type="button" class="btn-edit-kriteria p-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 text-slate-600 hover:text-slate-900 transition-colors cursor-pointer"
                                                        title="Ubah Parameter Ini"
                                                        data-id="{{ $k->id_kriteria }}"
                                                        data-indikator="{{ $k->nama_indikator }}"
                                                        data-kondisi="{{ $k->sub_kondisi }}"
                                                        data-bobot="{{ (int)$k->bobot_poin }}">
                                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                    </svg>
                                                </button>
                                                <button type="button" class="btn-delete-kriteria p-1.5 rounded-lg border border-slate-200 hover:bg-rose-50 hover:border-rose-300 text-slate-400 hover:text-rose-600 transition-colors cursor-pointer"
                                                        title="Hapus Parameter"
                                                        data-id="{{ $k->id_kriteria }}"
                                                        data-kondisi="{{ $k->sub_kondisi }}">
                                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr id="empty-kriteria-row">
                                    <td colspan="5" class="py-6 text-center text-slate-400">Belum ada data kriteria yang tersimpan.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab 3: Manajemen 3 Kartu Desil (Landasan Hukum & Penyaluran Resmi Halaman /kriteria) -->
            <div class="space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <div>
                        <div class="text-xs font-bold text-slate-800">3. Manajemen Kartu Desil — Landasan Hukum &amp; Penyaluran Resmi (/kriteria)</div>
                        <p class="text-[11px] text-slate-400">Kelola 4 kartu Desil (Desil 1 PKH, Desil 2 BPNT, Desil 3 Beras CPP, Desil 4 Mandiri) beserta alokasi, deskripsi, dan dasar hukum yang tampil di halaman publik.</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('kriteria') }}" target="_blank" class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 px-3 py-1.5 text-xs font-semibold transition-colors">
                            <span>Lihat di /kriteria</span>
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </a>
                        <button type="button" id="btn-tambah-regulasi-modal" class="inline-flex items-center gap-1 rounded-xl bg-slate-900 hover:bg-slate-800 text-white px-3 py-1.5 text-xs font-semibold transition-colors cursor-pointer">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            <span>Tambah Kartu Desil</span>
                        </button>
                    </div>
                </div>

                @php
                    $desilThemes = [
                        'rose' => ['bar' => 'bg-rose-500', 'badge' => 'bg-rose-600 text-white', 'box' => 'bg-rose-50/70 border-rose-100 text-rose-800'],
                        'amber' => ['bar' => 'bg-amber-500', 'badge' => 'bg-amber-600 text-white', 'box' => 'bg-amber-50/70 border-amber-100 text-amber-800'],
                        'blue' => ['bar' => 'bg-blue-700', 'badge' => 'bg-blue-900 text-white', 'box' => 'bg-blue-50/70 border-blue-100 text-blue-900'],
                        'emerald' => ['bar' => 'bg-emerald-600', 'badge' => 'bg-emerald-700 text-white', 'box' => 'bg-emerald-50/70 border-emerald-100 text-emerald-800'],
                        'indigo' => ['bar' => 'bg-indigo-600', 'badge' => 'bg-indigo-700 text-white', 'box' => 'bg-indigo-50/70 border-indigo-100 text-indigo-800'],
                    ];
                @endphp

                <div id="cards-regulasi-desil-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    @if(isset($regulasiDesilList) && $regulasiDesilList->count() > 0)
                        @foreach($regulasiDesilList as $reg)
                            @php
                                $theme = $desilThemes[$reg->warna] ?? $desilThemes['rose'];
                            @endphp
                            <div class="relative rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs flex flex-col justify-between overflow-hidden regulasi-desil-card" data-id="{{ $reg->id }}">
                                <div class="absolute top-0 left-0 right-0 h-1 {{ $theme['bar'] }} card-reg-bar"></div>
                                <div class="pt-1 space-y-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $theme['badge'] }} card-reg-badge">{{ $reg->badge_desil }}</span>
                                        <span class="inline-flex items-center rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10px] font-semibold text-slate-700 card-reg-lembaga">{{ $reg->lembaga }}</span>
                                    </div>
                                    <h4 class="text-xs font-bold text-slate-900 leading-snug card-reg-judul">{{ $reg->judul }}</h4>
                                    <div class="rounded-xl border p-2.5 flex items-center justify-between text-[11px] {{ $theme['box'] }} card-reg-alokasi-box">
                                        <span class="font-bold uppercase tracking-wide card-reg-label-alokasi">{{ $reg->label_alokasi }}</span>
                                        <span class="font-extrabold card-reg-nilai-wrap">{{ $reg->nilai_alokasi }} <span class="font-semibold opacity-80">{{ $reg->satuan_alokasi }}</span></span>
                                    </div>
                                    <p class="text-[11px] text-slate-600 leading-relaxed card-reg-deskripsi">{{ $reg->deskripsi }}</p>
                                </div>
                                <div class="mt-4 pt-3 border-t border-slate-100 space-y-2.5">
                                    <div class="text-[10px] text-slate-500 truncate card-reg-dasar">
                                        <strong class="text-slate-700">Dasar Hukum:</strong> {{ $reg->dasar_hukum }}
                                    </div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center gap-1 rounded px-2 py-0.5 text-[10px] font-semibold card-reg-status {{ $reg->status_aktif ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-500 border border-slate-200' }}">
                                            {{ $reg->status_aktif ? 'Tampil di /kriteria' : 'Nonaktif' }}
                                        </span>
                                        <div class="inline-flex items-center gap-1.5">
                                            <button type="button"
                                                    class="btn-edit-regulasi-desil p-1.5 rounded-lg border border-slate-200 bg-white hover:bg-blue-50 hover:border-blue-200 text-blue-600 transition-colors cursor-pointer"
                                                    title="Edit Kartu Desil"
                                                    data-id="{{ $reg->id }}"
                                                    data-kode="{{ $reg->kode_desil }}"
                                                    data-urutan="{{ $reg->urutan }}"
                                                    data-badge="{{ $reg->badge_desil }}"
                                                    data-lembaga="{{ $reg->lembaga }}"
                                                    data-judul="{{ $reg->judul }}"
                                                    data-label-alokasi="{{ $reg->label_alokasi }}"
                                                    data-nilai-alokasi="{{ $reg->nilai_alokasi }}"
                                                    data-satuan-alokasi="{{ $reg->satuan_alokasi }}"
                                                    data-deskripsi="{{ $reg->deskripsi }}"
                                                    data-dasar-hukum="{{ $reg->dasar_hukum }}"
                                                    data-warna="{{ $reg->warna }}"
                                                    data-aktif="{{ $reg->status_aktif ? '1' : '0' }}">
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                            <button type="button"
                                                    class="btn-delete-regulasi-desil p-1.5 rounded-lg border border-slate-200 bg-white hover:bg-rose-50 hover:border-rose-300 text-slate-400 hover:text-rose-600 transition-colors cursor-pointer"
                                                    title="Hapus Kartu Desil"
                                                    data-id="{{ $reg->id }}"
                                                    data-badge="{{ $reg->badge_desil }}">
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="md:col-span-3 rounded-xl border border-dashed border-slate-200 p-6 text-center text-xs text-slate-400">
                            Belum ada kartu regulasi Desil tersimpan.
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    <!-- ============================================================== -->
    <!-- USE CASE 7: MENGELOLA KONTEN FAQ                               -->
    <!-- ============================================================== -->