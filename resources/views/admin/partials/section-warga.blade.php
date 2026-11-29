<div id="section-warga" class="admin-section hidden space-y-4">
        
        <!-- Filter & Search Toolbar -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-3 shadow-xs">
            <div class="relative w-full sm:max-w-xs">
                <input type="text" id="admin-search-warga" 
                       placeholder="Cari NIK atau nama kepala keluarga..." 
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2 pl-9 pr-3 text-xs font-medium text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-blue-600 focus:outline-none">
                <svg class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                <select id="admin-filter-lingkungan" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-medium text-slate-700 focus:bg-white focus:outline-none">
                    <option value="all">Semua Wilayah RW (4 RW)</option>
                    <option value="RW 01">RW 01</option>
                    <option value="RW 02">RW 02</option>
                    <option value="RW 03">RW 03</option>
                    <option value="RW 04">RW 04</option>
                </select>

                <select id="admin-filter-rekomendasi" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-medium text-slate-700 focus:bg-white focus:outline-none">
                    <option value="all">Semua Rekomendasi</option>
                    <option value="PKH">Desil 1: Program PKH</option>
                    <option value="BPNT">Desil 2: Bansos Pangan BPNT</option>
                    <option value="CPP">Desil 3: Bantuan Beras CPP</option>
                    <option value="Mandiri">Desil 4: Hunian Mandiri</option>
                </select>

                <select id="admin-filter-berkas" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-medium text-slate-700 focus:bg-white focus:outline-none">
                    <option value="all">Semua Berkas Wajib</option>
                    <option value="lengkap">Berkas Lengkap (4/4)</option>
                    <option value="belum">Belum Lengkap</option>
                </select>

                <button type="button" 
                        class="btn-open-modal-tambah inline-flex items-center gap-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white px-3.5 py-2 text-xs font-medium shadow-xs cursor-pointer transition-colors">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Warga</span>
                </button>
            </div>
        </div>

        <!-- Strip Panduan BERKAS RESMI WAJIB (Sesuai /kriteria) -->
        <div class="rounded-2xl border border-rose-200/80 bg-rose-50/40 px-4 py-3 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-2.5 text-xs">
            <div class="flex items-center gap-2 font-bold text-rose-900">
                <span class="rounded bg-rose-600 px-2 py-0.5 text-[10px] font-bold text-white uppercase">Berkas Resmi Wajib</span>
                <span>Standar Kelengkapan Administrasi Penerima Bansos Kelurahan Palanro</span>
            </div>
            <div class="flex flex-wrap items-center gap-1.5 text-[11px] font-medium">
                <span class="rounded-lg bg-white border border-rose-200 px-2 py-0.5 text-rose-900">1. e-KTP</span>
                <span class="rounded-lg bg-white border border-blue-200 px-2 py-0.5 text-blue-900">2. Kartu Keluarga (KK)</span>
                <span class="rounded-lg bg-white border border-amber-200 px-2 py-0.5 text-amber-900">3. Bukti Penguasaan Tanah</span>
                <span class="rounded-lg bg-white border border-emerald-200 px-2 py-0.5 text-emerald-900">4. Foto Faktual 4 Sisi Rumah</span>
            </div>
        </div>

        <!-- Tabel Data Rumah Lengkap -->
        <div class="rounded-2xl border border-slate-200 bg-white shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">Identitas Calon Penerima</th>
                            <th class="px-5 py-3.5">Berkas Resmi Wajib</th>
                            <th class="px-5 py-3.5">Hasil Rekomendasi &amp; Skor</th>
                            <th class="px-5 py-3.5 text-center">Aksi Admin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium" id="admin-table-body">
                        @forelse ($wargaList as $warga)
                            @php
                                $hasKtp = !empty($warga->foto_ktp);
                                $hasKk = !empty($warga->foto_kk);
                                $hasTanah = !empty($warga->dokumen_tanah);
                                $sisiCount = collect(['foto_depan', 'foto_samping_kiri', 'foto_samping_kanan', 'foto_belakang'])
                                    ->filter(fn($col) => !empty($warga->$col))
                                    ->count();
                                $has4Sisi = ($sisiCount === 4);
                                $berkasDone = ($hasKtp ? 1 : 0) + ($hasKk ? 1 : 0) + ($hasTanah ? 1 : 0) + ($has4Sisi ? 1 : 0);
                            @endphp
                            <tr class="hover:bg-slate-50 transition-colors" 
                                data-lingkungan="{{ $warga->lingkungan }}" 
                                data-berkas="{{ $berkasDone === 4 ? 'lengkap' : 'belum' }}"
                                data-rekomendasi="{{ (str_contains($warga->rekomendasi, 'Desil 1') || str_contains($warga->rekomendasi, 'PKH')) ? 'PKH' : (str_contains($warga->rekomendasi, 'BPNT') ? 'BPNT' : (str_contains($warga->rekomendasi, 'CPP') || str_contains($warga->rekomendasi, 'Beras') || str_contains($warga->rekomendasi, 'Desil 3') ? 'CPP' : 'Mandiri')) }}">
                                
                                <td class="px-5 py-4">
                                    <div class="flex items-start gap-3.5">
                                        @if (!empty($warga->foto_ktp))
                                            <a href="{{ str_starts_with($warga->foto_ktp, 'http') ? $warga->foto_ktp : asset('storage/' . $warga->foto_ktp) }}" target="_blank" title="Lihat Foto KTP Asli" class="shrink-0 group relative block mt-0.5">
                                                <img src="{{ str_starts_with($warga->foto_ktp, 'http') ? $warga->foto_ktp : asset('storage/' . $warga->foto_ktp) }}" alt="Foto KTP" class="h-11 w-16 rounded-lg object-cover border border-slate-200 shadow-2xs group-hover:opacity-90 transition">
                                                <span class="absolute bottom-0 inset-x-0 bg-slate-900/70 text-[8px] text-white text-center font-semibold rounded-b-lg py-0.5">KTP</span>
                                            </a>
                                        @else
                                            <div class="h-11 w-16 rounded-lg bg-slate-100 border border-slate-200 shrink-0 flex flex-col items-center justify-center text-slate-400 mt-0.5" title="Foto KTP belum diunggah">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                                                </svg>
                                                <span class="text-[8px] font-mono leading-none mt-0.5">NO KTP</span>
                                            </div>
                                        @endif
                                        <div class="space-y-0.5">
                                            <div class="font-bold text-slate-900 text-sm flex flex-wrap items-center gap-2">
                                                <span>{{ $warga->nama }}</span>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                                    RT {{ str_pad($warga->rt ?? '01', 2, '0', STR_PAD_LEFT) }} / RW {{ str_pad($warga->rw ?? '01', 2, '0', STR_PAD_LEFT) }}
                                                </span>
                                            </div>
                                            <div class="font-mono text-[11px] text-slate-500 flex flex-wrap items-center gap-x-2 gap-y-0.5">
                                                <span>NIK: <strong class="text-slate-700">{{ $warga->nik }}</strong></span>
                                                @if ($warga->no_kk)
                                                    <span class="text-slate-300">/</span>
                                                    <span>KK: <strong class="text-slate-700">{{ $warga->no_kk }}</strong></span>
                                                @endif
                                                <span class="text-slate-300">/</span>
                                                <span class="text-slate-600 font-semibold">{{ $warga->jumlah_jiwa }} Jiwa</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="space-y-1.5">
                                        <div class="flex items-center gap-1.5">
                                            <span class="rounded px-1.5 py-0.5 text-[10px] font-mono font-bold {{ $berkasDone === 4 ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                                {{ $berkasDone }}/4 Berkas
                                            </span>
                                            <span class="text-[10px] text-slate-400">{{ $berkasDone === 4 ? 'Lengkap' : 'Belum Lengkap' }}</span>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-1 text-[10px]">
                                            <span class="rounded px-1.5 py-0.5 border {{ $hasKtp ? 'bg-emerald-50 border-emerald-200 text-emerald-700 font-semibold' : 'bg-slate-50 border-slate-200 text-slate-400' }}">KTP</span>
                                            <span class="rounded px-1.5 py-0.5 border {{ $hasKk ? 'bg-emerald-50 border-emerald-200 text-emerald-700 font-semibold' : 'bg-slate-50 border-slate-200 text-slate-400' }}">KK</span>
                                            <span class="rounded px-1.5 py-0.5 border {{ $hasTanah ? 'bg-emerald-50 border-emerald-200 text-emerald-700 font-semibold' : 'bg-slate-50 border-slate-200 text-slate-400' }}">Tanah</span>
                                            <span class="rounded px-1.5 py-0.5 border {{ $has4Sisi ? 'bg-emerald-50 border-emerald-200 text-emerald-700 font-semibold' : ($sisiCount > 0 ? 'bg-amber-50 border-amber-200 text-amber-700 font-semibold' : 'bg-slate-50 border-slate-200 text-slate-400') }}">4 Sisi ({{ $sisiCount }}/4)</span>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2">
                                            @if (str_contains($warga->rekomendasi, 'Desil 1') || str_contains($warga->rekomendasi, 'PKH'))
                                                <span class="inline-flex items-center rounded-lg bg-rose-50 border border-rose-200 px-2.5 py-1 text-[11px] font-bold text-rose-800">
                                                    {{ $warga->rekomendasi }}
                                                </span>
                                            @elseif (str_contains($warga->rekomendasi, 'BPNT'))
                                                <span class="inline-flex items-center rounded-lg bg-amber-50 border border-amber-200 px-2.5 py-1 text-[11px] font-bold text-amber-800">
                                                    {{ $warga->rekomendasi }}
                                                </span>
                                            @elseif (str_contains($warga->rekomendasi, 'CPP') || str_contains($warga->rekomendasi, 'Beras') || str_contains($warga->rekomendasi, 'Desil 3'))
                                                <span class="inline-flex items-center rounded-lg bg-blue-50 border border-blue-200 px-2.5 py-1 text-[11px] font-bold text-blue-900">
                                                    {{ $warga->rekomendasi }}
                                                </span>
                                            @else
                                                <span class="inline-flex items-center rounded-lg bg-emerald-50 border border-emerald-200 px-2.5 py-1 text-[11px] font-bold text-emerald-800">
                                                    {{ $warga->rekomendasi }}
                                                </span>
                                            @endif
                                            <span class="font-mono font-bold text-xs {{ $warga->skor_ai >= 75 ? 'text-rose-600' : ($warga->skor_ai >= 50 ? 'text-amber-600' : ($warga->skor_ai >= 25 ? 'text-blue-600' : 'text-emerald-600')) }}">
                                                {{ $warga->skor_ai }}/100
                                            </span>
                                        </div>
                                        <div class="text-[11px] text-slate-500">
                                            <span>Status: {{ $warga->status_muskel ?? 'Prioritas Hasil Survei' }}</span>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5 justify-center">
                                        <!-- Detail Profil Button (Icon Only) -->
                                        <button type="button" 
                                                class="btn-lihat-detail-warga p-1.5 rounded-lg border border-slate-200 bg-white hover:bg-indigo-50 hover:border-indigo-200 text-indigo-600 hover:text-indigo-700 shadow-2xs transition-colors cursor-pointer"
                                                title="Lihat Detail Profil Calon Penerima"
                                                data-id="{{ $warga->id ?? $warga->id_rumah }}"
                                                data-nama="{{ $warga->nama ?? $warga->nama_kepala_keluarga }}"
                                                data-nik="{{ $warga->nik ?? '' }}"
                                                data-no-kk="{{ $warga->no_kk ?? '' }}"
                                                data-lingkungan="{{ $warga->lingkungan ?? $warga->alamat_RT_RW }}"
                                                data-rt="{{ $warga->rt ?? '01' }}"
                                                data-rw="{{ $warga->rw ?? '01' }}"
                                                data-rt-rw="RT {{ $warga->rt ?? '01' }} / RW {{ $warga->rw ?? '01' }}"
                                                data-alamat-lengkap="Lingkungan {{ $warga->lingkungan }}, RT {{ $warga->rt ?? '01' }} / RW {{ $warga->rw ?? '01' }}"
                                                data-jiwa="{{ $warga->jumlah_jiwa ?? 4 }}"
                                                data-dinding="{{ $warga->depan ?? ($warga->kondisi_depan ?? ($warga->dinding ?? $warga->kondisi_dinding)) }}"
                                                data-lantai="{{ $warga->samping_kiri ?? ($warga->kondisi_samping_kiri ?? ($warga->lantai ?? $warga->kondisi_lantai)) }}"
                                                data-ruang="{{ $warga->samping_kanan ?? ($warga->kondisi_samping_kanan ?? ($warga->ruang_tamu ?? $warga->kondisi_ruang_tamu)) }}"
                                                data-listrik="{{ $warga->belakang ?? ($warga->kondisi_belakang ?? ($warga->listrik ?? $warga->sumber_daya_listrik)) }}"
                                                data-skor="{{ $warga->skor_ai ?? 0 }}"
                                                data-rekomendasi="{{ $warga->rekomendasi ?? '' }}"
                                                data-status="{{ $warga->status_muskel ?? 'Prioritas Hasil Survei' }}"
                                                data-catatan="{{ $warga->catatan ?? '' }}"
                                                data-ktp="{{ !empty($warga->foto_ktp) ? (str_starts_with($warga->foto_ktp, 'http') ? $warga->foto_ktp : asset('storage/' . $warga->foto_ktp)) : '' }}"
                                                data-kk="{{ !empty($warga->foto_kk) ? (str_starts_with($warga->foto_kk, 'http') ? $warga->foto_kk : asset('storage/' . $warga->foto_kk)) : '' }}"
                                                data-tanah="{{ !empty($warga->dokumen_tanah) ? (str_starts_with($warga->dokumen_tanah, 'http') ? $warga->dokumen_tanah : asset('storage/' . $warga->dokumen_tanah)) : '' }}"
                                                data-foto-depan="{{ !empty($warga->foto_depan) ? asset('storage/' . $warga->foto_depan) : '' }}"
                                                data-foto-kiri="{{ !empty($warga->foto_samping_kiri) ? asset('storage/' . $warga->foto_samping_kiri) : '' }}"
                                                data-foto-kanan="{{ !empty($warga->foto_samping_kanan) ? asset('storage/' . $warga->foto_samping_kanan) : '' }}"
                                                data-foto-belakang="{{ !empty($warga->foto_belakang) ? asset('storage/' . $warga->foto_belakang) : '' }}">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>

                                        <!-- Detail / Cetak BA (Icon Only) -->
                                        <button type="button" 
                                                class="btn-detail-warga p-1.5 rounded-lg border border-slate-200 bg-white hover:bg-blue-50 hover:border-blue-200 text-blue-600 hover:text-blue-700 shadow-2xs transition-colors cursor-pointer"
                                                title="Cetak Berita Acara Rekomendasi"
                                                data-id="{{ $warga->id ?? $warga->id_rumah }}"
                                                data-nama="{{ $warga->nama ?? $warga->nama_kepala_keluarga }}"
                                                data-nik="{{ $warga->nik ?? '' }}"
                                                data-lingkungan="{{ $warga->lingkungan ?? $warga->alamat_RT_RW }}"
                                                data-rt="{{ $warga->rt ?? '01' }}"
                                                data-rw="{{ $warga->rw ?? '01' }}"
                                                data-rt-rw="RT {{ $warga->rt ?? '01' }} / RW {{ $warga->rw ?? '01' }}"
                                                data-alamat-lengkap="Lingkungan {{ $warga->lingkungan }}, RT {{ $warga->rt ?? '01' }} / RW {{ $warga->rw ?? '01' }}"
                                                data-jiwa="{{ $warga->jumlah_jiwa ?? 4 }}"
                                                data-dinding="{{ $warga->depan ?? ($warga->kondisi_depan ?? ($warga->dinding ?? $warga->kondisi_dinding)) }}"
                                                data-lantai="{{ $warga->samping_kiri ?? ($warga->kondisi_samping_kiri ?? ($warga->lantai ?? $warga->kondisi_lantai)) }}"
                                                data-ruang="{{ $warga->samping_kanan ?? ($warga->kondisi_samping_kanan ?? ($warga->ruang_tamu ?? $warga->kondisi_ruang_tamu)) }}"
                                                data-listrik="{{ $warga->belakang ?? ($warga->kondisi_belakang ?? ($warga->listrik ?? $warga->sumber_daya_listrik)) }}"
                                                data-skor="{{ $warga->skor_ai ?? 0 }}"
                                                data-rekomendasi="{{ $warga->rekomendasi ?? '' }}"
                                                data-ktp="{{ !empty($warga->foto_ktp) ? (str_starts_with($warga->foto_ktp, 'http') ? $warga->foto_ktp : asset('storage/' . $warga->foto_ktp)) : '' }}">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                            </svg>
                                        </button>

                                        <!-- Edit Button (Icon Only) -->
                                        <button type="button" 
                                                class="btn-edit-warga-modal p-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 text-slate-600 hover:text-slate-900 shadow-2xs transition-colors cursor-pointer"
                                                title="Edit Data Survei Warga"
                                                data-id="{{ $warga->id ?? $warga->id_rumah }}">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>

                                        <!-- Delete Button (Icon Only) -->
                                        <button type="button" 
                                                class="btn-delete-warga p-1.5 rounded-lg border border-slate-200 hover:border-rose-200 bg-white hover:bg-rose-50 text-slate-400 hover:text-rose-600 shadow-2xs transition-colors cursor-pointer"
                                                title="Hapus Data Survei"
                                                data-id="{{ $warga->id ?? $warga->id_rumah }}"
                                                data-nama="{{ $warga->nama ?? $warga->nama_kepala_keluarga }}">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-slate-500">
                                    Belum ada data survei di database. Silakan klik tombol "Tambah Warga".
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- ============================================================== -->
    <!-- USE CASE 3: MELAKUKAN ANALISA ATAU EKSEKUSI PREDIKSI AI        -->
    <!-- Include: Konversi Kategorikal -> Panggil Parameter Regresi     -->
    <!--          -> Eksekusi Persamaan Linear -> Klasifikasi Skor      -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- USE CASE 3: MELAKUKAN ANALISA ATAU EKSEKUSI PREDIKSI AI        -->
    <!-- Deteksi Citra Komputer Vision & Inferensi Regresi Linear OLS   -->
    <!-- ============================================================== -->
