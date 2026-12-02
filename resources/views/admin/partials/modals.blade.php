<!-- ============================================================== -->
<!-- MODAL INPUT DATA RUMAH (SESUAI USE CASE IDENTITAS & FISIK)     -->
<!-- ============================================================== -->
<div id="modal-tambah-warga" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-950/50 backdrop-blur-xs overflow-y-auto">
    <div class="relative w-full max-w-xl rounded-2xl border border-slate-200 bg-white p-6 shadow-xl my-8 max-h-[90vh] overflow-y-auto">
        
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <h3 class="text-sm font-bold text-slate-900">Registrasi Data Rumah Warga Baru</h3>
            <button type="button" id="btn-close-modal-tambah" class="text-slate-400 hover:text-slate-700 text-lg font-bold cursor-pointer">&times;</button>
        </div>

        <form action="{{ route('admin.data-rumah.store') }}" method="POST" enctype="multipart/form-data" id="form-tambah-rumah" class="space-y-4">
            @csrf

            <!-- 1. Data Identitas (Use Case) -->
            <div class="space-y-3">
                <div class="text-xs font-bold text-blue-900 border-b border-slate-100 pb-1">
                    1. Data Identitas Calon Penerima
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kepala Keluarga *</label>
                        <input type="text" name="nama" id="input-nama" required placeholder="Contoh: Daeng Ruslan"
                               class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-blue-600 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">NIK (16 Digit) *</label>
                        <input type="text" name="nik" id="input-nik" required maxlength="16" pattern="\d{16}" placeholder="731102xxxxxxxxxx"
                               class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono focus:border-blue-600 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-end">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor KK (16 Digit) *</label>
                        <input type="text" name="no_kk" required maxlength="16" pattern="\d{16}" placeholder="731102xxxxxxxxxx"
                               class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono focus:border-blue-600 focus:outline-none">
                    </div>
                    <div class="grid grid-cols-2 gap-3 items-end">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1 whitespace-nowrap">RW *</label>
                            <select name="rw" id="input-rw" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono font-bold focus:border-blue-600 focus:outline-none">
                                <option value="01">RW 01</option>
                                <option value="02">RW 02</option>
                                <option value="03">RW 03</option>
                                <option value="04">RW 04</option>
                            </select>
                            <input type="hidden" name="lingkungan" id="input-lingkungan" value="RW 01">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1 whitespace-nowrap">RT *</label>
                            <select name="rt" id="input-rt" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono font-bold focus:border-blue-600 focus:outline-none">
                                <option value="01">RT 01</option>
                                <option value="02">RT 02</option>
                                <option value="03">RT 03</option>
                                <option value="04">RT 04</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggungan Anggota Keluarga *</label>
                        <input type="number" name="jumlah_jiwa" required min="1" max="20" value="4"
                               class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-blue-600 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Survei Lapangan</label>
                        <input type="text" name="catatan" placeholder="Contoh: Survei fisik langsung petugas"
                               class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-blue-600 focus:outline-none">
                    </div>
                </div>

                <!-- Bagian Foto KTP Calon Penerima (Wajib) -->
                <div class="rounded-xl border border-dashed border-rose-300 p-3 bg-rose-50/30 hover:bg-rose-50/50 transition-colors">
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5 flex items-center justify-between">
                        <span class="flex items-center gap-1.5 font-bold text-slate-900">
                            <svg class="h-4 w-4 text-blue-900" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                            </svg>
                            Foto KTP Calon Penerima <span class="text-rose-600 font-extrabold">* (Wajib)</span>
                        </span>
                        <span class="text-[10px] text-slate-400 font-normal">Format JPG, PNG, WebP (Maks 5 MB)</span>
                    </label>
                    <div class="flex items-center gap-3">
                        <div id="preview-box-tambah-ktp" class="hidden h-14 w-20 rounded-lg overflow-hidden border border-slate-200 bg-white shrink-0">
                            <img id="preview-img-tambah-ktp" src="" alt="Preview KTP" class="h-full w-full object-cover">
                        </div>
                        <input type="file" name="foto_ktp" id="input-foto-ktp-tambah" required accept="image/jpeg,image/png,image/webp"
                               class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-900 file:text-white hover:file:bg-blue-800 cursor-pointer">
                    </div>
                </div>

                <!-- Berkas Resmi Wajib Tambahan: KK, Bukti Penguasaan Tanah & 4 Foto Sisi Rumah -->
                <div class="rounded-xl border border-slate-200 p-3.5 bg-slate-50/70 space-y-3">
                    <div class="flex items-center justify-between border-b border-slate-200/80 pb-1.5">
                        <span class="text-xs font-bold text-slate-900">Berkas Resmi Wajib Lainnya (Sesuai /kriteria)</span>
                        <span class="text-[10px] text-slate-400">JPG, PNG, WebP, atau PDF (Maks 5 MB)</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-700 mb-1">2. Kartu Keluarga (KK) <span class="text-rose-600 font-extrabold">* (Wajib)</span></label>
                            <input type="file" name="foto_kk" required accept="image/jpeg,image/png,image/webp,.pdf"
                                   class="block w-full text-[11px] text-slate-500 file:mr-2.5 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-slate-800 file:text-white hover:file:bg-slate-700 cursor-pointer">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-700 mb-1">3. Bukti Penguasaan Tanah (SHM/Girik/SKPT)</label>
                            <input type="file" name="dokumen_tanah" accept="image/jpeg,image/png,image/webp,.pdf"
                                   class="block w-full text-[11px] text-slate-500 file:mr-2.5 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-amber-600 file:text-white hover:file:bg-amber-700 cursor-pointer">
                        </div>
                    </div>
                    <div class="pt-1 border-t border-slate-200/70">
                        <div class="text-[11px] font-semibold text-slate-700 mb-2">4. Foto Faktual 4 Sisi Rumah (Depan, Samping Kiri, Samping Kanan, Belakang)</div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <div>
                                <label class="block text-[10px] text-slate-500 mb-0.5">Tampak Depan</label>
                                <input type="file" name="foto_depan" accept="image/jpeg,image/png,image/webp"
                                       class="block w-full text-[11px] text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-[10px] file:font-semibold file:bg-emerald-700 file:text-white cursor-pointer">
                            </div>
                            <div>
                                <label class="block text-[10px] text-slate-500 mb-0.5">Samping Kiri</label>
                                <input type="file" name="foto_samping_kiri" accept="image/jpeg,image/png,image/webp"
                                       class="block w-full text-[11px] text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-[10px] file:font-semibold file:bg-emerald-700 file:text-white cursor-pointer">
                            </div>
                            <div>
                                <label class="block text-[10px] text-slate-500 mb-0.5">Samping Kanan</label>
                                <input type="file" name="foto_samping_kanan" accept="image/jpeg,image/png,image/webp"
                                       class="block w-full text-[11px] text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-[10px] file:font-semibold file:bg-emerald-700 file:text-white cursor-pointer">
                            </div>
                            <div>
                                <label class="block text-[10px] text-slate-500 mb-0.5">Belakang Rumah</label>
                                <input type="file" name="foto_belakang" accept="image/jpeg,image/png,image/webp"
                                       class="block w-full text-[11px] text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-[10px] file:font-semibold file:bg-emerald-700 file:text-white cursor-pointer">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Data Indikator Fisik (Use Case) -->
            <div class="space-y-3 pt-2 border-t border-slate-100">
                <div class="text-xs font-bold text-blue-900 border-b border-slate-100 pb-1">
                    2. Data Indikator Fisik Hunian
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Kondisi Depan Rumah</label>
                        <select name="depan" class="w-full rounded-xl border border-slate-200 p-2 text-xs focus:border-blue-600 focus:outline-none">
                            <option value="25">Rusak Berat / Lapuk</option>
                            <option value="15">Rusak Sedang / Tambalan</option>
                            <option value="0">Kokoh / Plesteran Rapi</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Kondisi Samping Kiri</label>
                        <select name="samping_kiri" class="w-full rounded-xl border border-slate-200 p-2 text-xs focus:border-blue-600 focus:outline-none">
                            <option value="25">Rusak Berat / Lapuk Terbuka</option>
                            <option value="15">Rusak Sedang / Papan Seng</option>
                            <option value="0">Kokoh / Bata Permanen</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Kondisi Samping Kanan</label>
                        <select name="samping_kanan" class="w-full rounded-xl border border-slate-200 p-2 text-xs focus:border-blue-600 focus:outline-none">
                            <option value="25">Rusak Berat / Retak Parah</option>
                            <option value="15">Rusak Sedang / Papan Sederhana</option>
                            <option value="0">Kokoh / Plesteran</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Kondisi Belakang Rumah</label>
                        <select name="belakang" class="w-full rounded-xl border border-slate-200 p-2 text-xs focus:border-blue-600 focus:outline-none">
                            <option value="25">Rusak Berat / Terbuka</option>
                            <option value="15">Rusak Sedang / Dinding Papan</option>
                            <option value="0">Kokoh / Plesteran Permanen</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Catatan Survei Lapangan -->
            <div class="pt-2 border-t border-slate-100">
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Catatan Survei Lapangan (Opsional)</label>
                <textarea name="catatan" rows="2" placeholder="Catatan kondisi fisik rumah warga di lapangan..."
                          class="w-full rounded-xl border border-slate-200 p-2 text-xs focus:border-blue-600 focus:outline-none"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-3 mt-2">
                <button type="button" id="btn-cancel-modal-tambah" class="inline-flex items-center gap-1 rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">
                    <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>Batal</span>
                </button>
                <button type="submit" id="btn-submit-tambah-warga" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-xs font-semibold shadow-xs cursor-pointer">
                    <svg class="h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Simpan Data Survei</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL EDIT DATA RUMAH WARGA                                    -->
<!-- ============================================================== -->
<div id="modal-edit-warga" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-950/50 backdrop-blur-xs overflow-y-auto">
    <div class="relative w-full max-w-xl rounded-2xl border border-slate-200 bg-white p-6 shadow-xl my-8 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Perbarui Data Rumah Warga</h3>
                <p class="text-[11px] text-slate-400" id="edit-warga-subhead">ID #--</p>
            </div>
            <button type="button" id="btn-close-modal-edit-warga" class="text-slate-400 hover:text-slate-700 text-lg font-bold cursor-pointer">&times;</button>
        </div>

        <form id="form-edit-warga" class="space-y-4">
            <input type="hidden" id="edit-warga-id" name="id">

            <!-- 1. Data Identitas -->
            <div class="space-y-3">
                <div class="text-xs font-bold text-blue-900 border-b border-slate-100 pb-1">
                    1. Data Identitas Calon Penerima
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kepala Keluarga *</label>
                        <input type="text" name="nama" id="edit-input-nama" required
                               class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-blue-600 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">NIK (16 Digit) *</label>
                        <input type="text" name="nik" id="edit-input-nik" required maxlength="16" pattern="\d{16}"
                               class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono focus:border-blue-600 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-end">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor KK (16 Digit) *</label>
                        <input type="text" name="no_kk" id="edit-input-no-kk" required maxlength="16" pattern="\d{16}"
                               class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono focus:border-blue-600 focus:outline-none">
                    </div>
                    <div class="grid grid-cols-2 gap-3 items-end">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1 whitespace-nowrap">RW *</label>
                            <select name="rw" id="edit-input-rw" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono font-bold focus:border-blue-600 focus:outline-none">
                                <option value="01">RW 01</option>
                                <option value="02">RW 02</option>
                                <option value="03">RW 03</option>
                                <option value="04">RW 04</option>
                            </select>
                            <input type="hidden" name="lingkungan" id="edit-input-lingkungan" value="RW 01">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1 whitespace-nowrap">RT *</label>
                            <select name="rt" id="edit-input-rt" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono font-bold focus:border-blue-600 focus:outline-none">
                                <option value="01">RT 01</option>
                                <option value="02">RT 02</option>
                                <option value="03">RT 03</option>
                                <option value="04">RT 04</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggungan Anggota Keluarga *</label>
                        <input type="number" name="jumlah_jiwa" id="edit-input-jumlah-jiwa" required min="1" max="20"
                               class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-blue-600 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Status Musyawarah Kelurahan (Muskel)</label>
                        <select name="status_muskel" id="edit-input-status-muskel" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-blue-600 focus:outline-none">
                            <option value="Verifikasi Lapangan">Verifikasi Lapangan</option>
                            <option value="Disetujui Muskel">Disetujui Muskel</option>
                            <option value="Menunggu Muskel">Menunggu Muskel</option>
                            <option value="Ditangguhkan">Ditangguhkan</option>
                        </select>
                    </div>
                </div>

                <!-- Bagian Foto KTP Calon Penerima -->
                <div class="rounded-xl border border-dashed border-slate-300 p-3 bg-slate-50/60 hover:bg-slate-50 transition-colors">
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5 flex items-center justify-between">
                        <span class="flex items-center gap-1.5 font-bold text-slate-900">
                            <svg class="h-4 w-4 text-blue-900" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                            </svg>
                            Foto KTP Calon Penerima <span class="text-rose-600 font-extrabold">* (Wajib)</span>
                        </span>
                        <span class="text-[10px] text-slate-400 font-normal">Format JPG, PNG, WebP (Maks 5 MB)</span>
                    </label>
                    <div class="flex items-center gap-3">
                        <div id="preview-box-edit-ktp" class="h-14 w-20 rounded-lg overflow-hidden border border-slate-200 bg-white shrink-0 flex items-center justify-center">
                            <img id="preview-img-edit-ktp" src="" alt="Preview KTP" class="h-full w-full object-cover hidden">
                            <span id="no-ktp-edit-text" class="text-[9px] text-slate-400 font-mono text-center px-1">Belum Ada KTP</span>
                        </div>
                        <input type="file" name="foto_ktp" id="input-foto-ktp-edit" accept="image/jpeg,image/png,image/webp"
                               class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-900 file:text-white hover:file:bg-blue-800 cursor-pointer">
                    </div>
                </div>

                <!-- Berkas Resmi Wajib Tambahan pada Form Edit -->
                <div class="rounded-xl border border-slate-200 p-3.5 bg-slate-50/70 space-y-3">
                    <div class="flex items-center justify-between border-b border-slate-200/80 pb-1.5">
                        <span class="text-xs font-bold text-slate-900">Kelengkapan Berkas Resmi Wajib Lainnya</span>
                        <span class="text-[10px] text-slate-400">Kosongkan jika tidak ingin mengganti berkas</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="text-[11px] font-semibold text-slate-700">2. Kartu Keluarga (KK) <span class="text-rose-600 font-extrabold">* (Wajib)</span></label>
                                <span id="edit-status-kk" class="text-[10px] font-mono text-slate-400">Belum ada</span>
                            </div>
                            <input type="file" name="foto_kk" id="input-edit-kk" accept="image/jpeg,image/png,image/webp,.pdf"
                                   class="block w-full text-[11px] text-slate-500 file:mr-2.5 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-slate-800 file:text-white hover:file:bg-slate-700 cursor-pointer">
                        </div>
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="text-[11px] font-semibold text-slate-700">3. Bukti Penguasaan Tanah</label>
                                <span id="edit-status-tanah" class="text-[10px] font-mono text-slate-400">Belum ada</span>
                            </div>
                            <input type="file" name="dokumen_tanah" id="input-edit-tanah" accept="image/jpeg,image/png,image/webp,.pdf"
                                   class="block w-full text-[11px] text-slate-500 file:mr-2.5 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-amber-600 file:text-white hover:file:bg-amber-700 cursor-pointer">
                        </div>
                    </div>
                    <div class="pt-1 border-t border-slate-200/70">
                        <div class="text-[11px] font-semibold text-slate-700 mb-2">4. Foto Faktual 4 Sisi Rumah</div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <div>
                                <div class="flex items-center justify-between mb-0.5">
                                    <label class="text-[10px] text-slate-500">Tampak Depan</label>
                                    <span id="edit-status-foto-depan" class="text-[9px] font-mono text-slate-400">-</span>
                                </div>
                                <input type="file" name="foto_depan" accept="image/jpeg,image/png,image/webp"
                                       class="block w-full text-[11px] text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-[10px] file:font-semibold file:bg-emerald-700 file:text-white cursor-pointer">
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-0.5">
                                    <label class="text-[10px] text-slate-500">Samping Kiri</label>
                                    <span id="edit-status-foto-kiri" class="text-[9px] font-mono text-slate-400">-</span>
                                </div>
                                <input type="file" name="foto_samping_kiri" accept="image/jpeg,image/png,image/webp"
                                       class="block w-full text-[11px] text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-[10px] file:font-semibold file:bg-emerald-700 file:text-white cursor-pointer">
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-0.5">
                                    <label class="text-[10px] text-slate-500">Samping Kanan</label>
                                    <span id="edit-status-foto-kanan" class="text-[9px] font-mono text-slate-400">-</span>
                                </div>
                                <input type="file" name="foto_samping_kanan" accept="image/jpeg,image/png,image/webp"
                                       class="block w-full text-[11px] text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-[10px] file:font-semibold file:bg-emerald-700 file:text-white cursor-pointer">
                            </div>
                            <div>
                                <div class="flex items-center justify-between mb-0.5">
                                    <label class="text-[10px] text-slate-500">Belakang Rumah</label>
                                    <span id="edit-status-foto-belakang" class="text-[9px] font-mono text-slate-400">-</span>
                                </div>
                                <input type="file" name="foto_belakang" accept="image/jpeg,image/png,image/webp"
                                       class="block w-full text-[11px] text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-[10px] file:font-semibold file:bg-emerald-700 file:text-white cursor-pointer">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Data Indikator Fisik -->
            <div class="space-y-3 pt-2 border-t border-slate-100">
                <div class="text-xs font-bold text-blue-900 border-b border-slate-100 pb-1">
                    2. Data Indikator Fisik Hunian
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Kondisi Depan Rumah</label>
                        <select name="depan" id="edit-input-dinding" class="w-full rounded-xl border border-slate-200 p-2 text-xs focus:border-blue-600 focus:outline-none">
                            <option value="25">Rusak Berat / Lapuk</option>
                            <option value="15">Rusak Sedang / Tambalan</option>
                            <option value="0">Kokoh / Plesteran Rapi</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Kondisi Samping Kiri</label>
                        <select name="samping_kiri" id="edit-input-lantai" class="w-full rounded-xl border border-slate-200 p-2 text-xs focus:border-blue-600 focus:outline-none">
                            <option value="25">Rusak Berat / Terbuka</option>
                            <option value="15">Rusak Sedang / Papan Seng</option>
                            <option value="0">Kokoh / Bata Permanen</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Kondisi Samping Kanan</label>
                        <select name="samping_kanan" id="edit-input-ruang-tamu" class="w-full rounded-xl border border-slate-200 p-2 text-xs focus:border-blue-600 focus:outline-none">
                            <option value="25">Rusak Berat / Retak Parah</option>
                            <option value="15">Rusak Sedang / Sederhana</option>
                            <option value="0">Kokoh / Plesteran</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Kondisi Belakang Rumah</label>
                        <select name="belakang" id="edit-input-listrik" class="w-full rounded-xl border border-slate-200 p-2 text-xs focus:border-blue-600 focus:outline-none">
                            <option value="25">Rusak Berat / Terbuka</option>
                            <option value="15">Rusak Sedang / Dinding Papan</option>
                            <option value="0">Kokoh / Plesteran Permanen</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Catatan Survei Lapangan -->
            <div class="pt-2 border-t border-slate-100">
                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Catatan Survei Lapangan</label>
                <textarea name="catatan" id="edit-input-catatan" rows="2" class="w-full rounded-xl border border-slate-200 p-2 text-xs focus:border-blue-600 focus:outline-none"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-3 mt-2">
                <button type="button" id="btn-cancel-modal-edit-warga" class="inline-flex items-center gap-1 rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">
                    <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>Batal</span>
                </button>
                <button type="submit" id="btn-submit-edit-warga" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-xs font-semibold shadow-xs cursor-pointer">
                    <svg class="h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL DETAIL PROFIL CALON PENERIMA BANSOS                      -->
<!-- ============================================================== -->
<div id="modal-detail-warga" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-950/50 backdrop-blur-xs overflow-y-auto">
    <div class="relative w-full max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-xl my-8 max-h-[90vh] overflow-y-auto">
        <!-- Header Modal -->
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Detail Profil Calon Penerima Bansos</h3>
                <p class="text-[11px] text-slate-400" id="detail-warga-subhead">ID #-- - Nama Calon Penerima</p>
            </div>
            <button type="button" id="btn-close-modal-detail-warga" class="text-slate-400 hover:text-slate-700 text-lg font-bold cursor-pointer">&times;</button>
        </div>

        <div class="space-y-4">
            <!-- Bagian Atas: Foto KTP & Identitas Kependudukan -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
                <!-- Preview KTP -->
                <div class="md:col-span-5 flex flex-col items-center">
                    <div class="w-full rounded-xl border border-slate-200 bg-slate-50 p-2.5 text-center shadow-xs">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5 flex items-center justify-center gap-1">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                            </svg>
                            <span>Dokumen Foto KTP</span>
                        </div>
                        <div id="detail-ktp-box" class="h-36 w-full rounded-lg bg-slate-200/70 border border-slate-300 flex items-center justify-center overflow-hidden relative">
                            <img id="detail-ktp-img" src="" alt="Foto KTP" class="hidden h-full w-full object-contain">
                            <div id="detail-ktp-empty" class="text-center p-3 text-slate-400">
                                <svg class="h-8 w-8 mx-auto mb-1 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="text-[11px]">Foto KTP belum diunggah</span>
                            </div>
                        </div>
                        <div class="mt-2" id="detail-ktp-action">
                            <a id="detail-ktp-link" href="#" target="_blank" class="hidden inline-flex items-center gap-1 text-[11px] font-semibold text-blue-600 hover:text-blue-700">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                                <span>Buka Ukuran Penuh</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Data Kependudukan -->
                <div class="md:col-span-7">
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-3.5 space-y-2 text-xs">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200 pb-1.5">
                            Data Kependudukan
                        </div>
                        <div class="grid grid-cols-3 gap-1">
                            <span class="text-slate-500">Nama Lengkap:</span>
                            <span class="col-span-2 font-bold text-slate-900" id="detail-warga-nama">--</span>
                        </div>
                        <div class="grid grid-cols-3 gap-1">
                            <span class="text-slate-500">NIK:</span>
                            <span class="col-span-2 font-mono font-semibold text-slate-800" id="detail-warga-nik">--</span>
                        </div>
                        <div class="grid grid-cols-3 gap-1">
                            <span class="text-slate-500">Nomor KK:</span>
                            <span class="col-span-2 font-mono text-slate-700" id="detail-warga-no-kk">-</span>
                        </div>
                        <div class="grid grid-cols-3 gap-1">
                            <span class="text-slate-500">Kelurahan:</span>
                            <span class="col-span-2 font-medium text-slate-800">Kelurahan Palanro</span>
                        </div>
                        <div class="grid grid-cols-3 gap-1">
                            <span class="text-slate-500">RT / RW:</span>
                            <span class="col-span-2 font-mono font-bold text-blue-700" id="detail-warga-rt-rw">--</span>
                        </div>
                        <div class="grid grid-cols-3 gap-1">
                            <span class="text-slate-500">Jumlah Jiwa:</span>
                            <span class="col-span-2 font-medium text-slate-800" id="detail-warga-jiwa">-- Jiwa</span>
                        </div>
                        <div class="grid grid-cols-3 gap-1">
                            <span class="text-slate-500">Status Muskel:</span>
                            <span class="col-span-2 font-medium text-slate-800" id="detail-warga-status">--</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4 Indikator Fisik Hunian -->
            <div class="rounded-xl border border-slate-200 bg-white p-3.5 space-y-2 text-xs shadow-2xs">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100 pb-1.5 flex items-center justify-between">
                    <span>4 Indikator Fisik Hunian (Verifikasi Lapangan)</span>
                    <span class="text-[10px] text-slate-400 font-normal">Bobot Standar PAL-SIBAS</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-1">
                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-100 space-y-0.5">
                        <div class="text-[10px] font-bold text-slate-400 uppercase">1. Tampak Depan</div>
                        <div class="font-semibold text-slate-900" id="detail-warga-dinding">--</div>
                    </div>
                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-100 space-y-0.5">
                        <div class="text-[10px] font-bold text-slate-400 uppercase">2. Samping Kiri</div>
                        <div class="font-semibold text-slate-900" id="detail-warga-lantai">--</div>
                    </div>
                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-100 space-y-0.5">
                        <div class="text-[10px] font-bold text-slate-400 uppercase">3. Samping Kanan</div>
                        <div class="font-semibold text-slate-900" id="detail-warga-ruang">--</div>
                    </div>
                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-100 space-y-0.5">
                        <div class="text-[10px] font-bold text-slate-400 uppercase">4. Belakang Rumah</div>
                        <div class="font-semibold text-slate-900" id="detail-warga-listrik">--</div>
                    </div>
                </div>
            </div>

            <!-- Kelengkapan Berkas Resmi Wajib (KK, Tanah, 4 Sisi Foto) -->
            <div class="rounded-xl border border-slate-200 bg-white p-3.5 space-y-3 text-xs shadow-2xs">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100 pb-1.5 flex items-center justify-between">
                    <span>Berkas Resmi Wajib Administrasi &amp; Survei</span>
                    <span id="detail-berkas-summary" class="rounded px-2 py-0.5 text-[10px] font-mono font-bold bg-slate-100 text-slate-700">-- / 4 Berkas</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div class="rounded-lg border border-slate-200 bg-slate-50/70 p-2.5 flex items-center justify-between gap-2">
                        <div>
                            <div class="text-[10px] font-bold text-slate-500 uppercase">2. Kartu Keluarga (KK)</div>
                            <div id="detail-doc-kk-status" class="text-[11px] font-semibold text-slate-700 mt-0.5">Belum diunggah</div>
                        </div>
                        <a id="detail-doc-kk-link" href="#" target="_blank" class="hidden rounded-lg bg-blue-900 hover:bg-blue-800 text-white px-2.5 py-1 text-[10px] font-semibold shrink-0">Lihat KK</a>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-slate-50/70 p-2.5 flex items-center justify-between gap-2">
                        <div>
                            <div class="text-[10px] font-bold text-slate-500 uppercase">3. Bukti Penguasaan Tanah</div>
                            <div id="detail-doc-tanah-status" class="text-[11px] font-semibold text-slate-700 mt-0.5">Belum diunggah</div>
                        </div>
                        <a id="detail-doc-tanah-link" href="#" target="_blank" class="hidden rounded-lg bg-amber-600 hover:bg-amber-700 text-white px-2.5 py-1 text-[10px] font-semibold shrink-0">Lihat Berkas</a>
                    </div>
                </div>
                <div>
                    <div class="text-[10px] font-bold text-slate-500 uppercase mb-1.5">4. Dokumentasi Foto Faktual 4 Sisi Rumah</div>
                    <div id="detail-doc-4sisi-wrap" class="grid grid-cols-2 sm:grid-cols-4 gap-2"></div>
                </div>
            </div>

            <!-- Skor & Rekomendasi Bantuan -->
            <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3.5 space-y-2 text-xs">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200/60 pb-1.5">
                    Hasil Evaluasi Kelayakan &amp; Catatan Survei
                </div>
                <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                    <div class="space-y-0.5">
                        <div class="text-[10px] text-slate-400">Total Skor Kelayakan:</div>
                        <div class="font-mono font-bold text-base text-blue-700" id="detail-warga-skor">-- / 100</div>
                    </div>
                    <div class="space-y-0.5">
                        <div class="text-[10px] text-slate-400">Rekomendasi Bantuan:</div>
                        <div id="detail-warga-rekomendasi-badge">
                            <span class="inline-flex items-center rounded-lg bg-blue-50 border border-blue-200 px-2.5 py-1 text-xs font-bold text-blue-800" id="detail-warga-rekomendasi">--</span>
                        </div>
                    </div>
                </div>
                <div class="pt-2 border-t border-slate-200/50">
                    <div class="text-[10px] text-slate-400 mb-0.5">Catatan Verifikator Lapangan:</div>
                    <div class="text-[11px] text-slate-700 italic bg-white p-2 rounded-lg border border-slate-200" id="detail-warga-catatan">
                        Tidak ada catatan khusus.
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Modal -->
        <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
            <div class="flex items-center gap-1.5">
                <button type="button" id="btn-detail-ke-ba" class="inline-flex items-center gap-1.5 rounded-xl border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-700 px-3.5 py-2 text-xs font-semibold cursor-pointer transition-colors">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak Berita Acara</span>
                </button>
                <button type="button" id="btn-detail-ke-edit" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 px-3.5 py-2 text-xs font-semibold cursor-pointer transition-colors">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span>Edit Data</span>
                </button>
            </div>
            <button type="button" id="btn-close-detail-footer" class="inline-flex items-center gap-1 rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">
                <span>Tutup</span>
            </button>
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL CETAK BERITA ACARA / SURAT REKOMENDASI (RESMI)          -->
<!-- ============================================================== -->
<div id="modal-cetak-ba" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-950/50 backdrop-blur-xs overflow-y-auto">
    <div class="relative w-full max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-xl my-8 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4 print:hidden">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Berita Acara Verifikasi Lapangan</h3>
                <p class="text-[11px] text-slate-400">Format resmi Berita Acara penetapan kelayakan calon penerima bansos.</p>
            </div>
            <button type="button" id="btn-close-modal-ba" class="text-slate-400 hover:text-slate-700 text-lg font-bold cursor-pointer">&times;</button>
        </div>

        <!-- Dokumen Berita Acara Siap Cetak -->
        <div id="ba-print-area" class="space-y-4 text-xs text-slate-800 p-5 border border-slate-200 rounded-xl bg-white print:border-none print:p-0">
            <div class="border-b-[3px] border-slate-950 pb-0.5">
                <div class="border-b border-slate-950 pb-1.5">
                    <div class="flex items-center justify-between gap-3">
                        <img src="{{ asset('images/logo-barru-original.png') }}" alt="Logo Kabupaten Barru" class="h-14 w-auto object-contain shrink-0">
                        <div class="flex-1 text-center leading-tight">
                            <div class="font-semibold text-xs tracking-[0.06em] uppercase text-slate-900">PEMERINTAH KABUPATEN BARRU</div>
                            <div class="font-semibold text-xs tracking-[0.06em] uppercase text-slate-900 mt-0.5">KECAMATAN MALLUSETASI</div>
                            <div class="font-black text-base uppercase text-slate-950 tracking-wide mt-0.5">KELURAHAN PALANRO</div>
                            <div class="text-[10.5px] text-slate-800 font-medium mt-0.5">Jl. Veteran No. 01 Palanro</div>
                        </div>
                        <div class="w-14 shrink-0"></div>
                    </div>
                    <div class="text-right text-[10px] font-bold text-slate-950 mt-0.5">Kode Pos : 90753</div>
                </div>
            </div>

            <div class="text-center my-3">
                <div class="font-bold text-xs uppercase underline tracking-wider">BERITA ACARA HASIL VERIFIKASI SURVEI FISIK BANSOS</div>
                <div class="text-[10px] font-mono text-slate-500 mt-0.5" id="ba-nomor-surat">Nomor: 460/BA-PAL/XI/2026</div>
            </div>

            <p class="leading-relaxed">
                Pada hari ini, bertempat di Kelurahan Palanro, telah dilakukan verifikasi dan validasi data fisik hunian calon penerima bantuan sosial berbasis Sistem PAL-SIBAS.AI dengan rincian sebagai berikut:
            </p>

            <table class="w-full text-left text-xs border border-slate-300">
                <tbody class="divide-y divide-slate-200">
                    <tr><td class="py-1.5 px-3 bg-slate-100 w-1/3 font-semibold">Nama Kepala Keluarga</td><td class="py-1.5 px-3 font-bold" id="ba-nama">--</td></tr>
                    <tr><td class="py-1.5 px-3 bg-slate-100 font-semibold">Nomor Induk Kependudukan (NIK)</td><td class="py-1.5 px-3 font-mono" id="ba-nik">--</td></tr>
                    <tr><td class="py-1.5 px-3 bg-slate-100 font-semibold">Lampiran Foto KTP</td><td class="py-1.5 px-3" id="ba-ktp-cell"><span class="text-slate-400 italic">Tidak terlampir</span></td></tr>
                    <tr><td class="py-1.5 px-3 bg-slate-100 font-semibold">Wilayah Lingkungan / RT RW</td><td class="py-1.5 px-3 font-semibold text-slate-800" id="ba-lingkungan">--</td></tr>
                    <tr><td class="py-1.5 px-3 bg-slate-100 font-semibold">Jumlah Anggota Keluarga</td><td class="py-1.5 px-3" id="ba-jiwa">-- Jiwa</td></tr>
                    <tr><td class="py-1.5 px-3 bg-slate-100 font-semibold">Tampak Depan Rumah (Fasad)</td><td class="py-1.5 px-3" id="ba-dinding">--</td></tr>
                    <tr><td class="py-1.5 px-3 bg-slate-100 font-semibold">Kondisi Samping Kiri</td><td class="py-1.5 px-3" id="ba-lantai">--</td></tr>
                    <tr><td class="py-1.5 px-3 bg-slate-100 font-semibold">Kondisi Samping Kanan</td><td class="py-1.5 px-3" id="ba-ruang">--</td></tr>
                    <tr><td class="py-1.5 px-3 bg-slate-100 font-semibold">Kondisi Belakang Rumah</td><td class="py-1.5 px-3" id="ba-listrik">--</td></tr>
                    <tr><td class="py-1.5 px-3 bg-slate-100 font-semibold">Total Skor Kelayakan</td><td class="py-1.5 px-3 font-bold font-mono text-blue-700" id="ba-skor">-- / 100</td></tr>
                    <tr><td class="py-1.5 px-3 bg-slate-100 font-semibold">Rekomendasi Bantuan</td><td class="py-1.5 px-3 font-bold text-slate-900" id="ba-rekomendasi">--</td></tr>
                </tbody>
            </table>

            <p class="leading-relaxed text-[11px] text-slate-600 mt-2">
                Demikian Berita Acara ini dibuat dengan sebenarnya sesuai hasil survei fisik lapangan dan algoritma estimasi OLS untuk dipergunakan sebagaimana mestinya dalam penetapan Musyawarah Kelurahan (Muskel).
            </p>

            <div class="pt-6 flex items-center justify-between text-center text-xs break-inside-avoid">
                <div>
                    <div>Mengetahui,</div>
                    <div class="font-bold mt-12 underline">Lurah Palanro</div>
                    <div class="text-[10px] text-slate-500">NIP. ........................................</div>
                </div>
                <div>
                    <div>Palanro, {{ date('d F Y') }}</div>
                    <div>Petugas Verifikator,</div>
                    <div class="font-bold mt-12 underline">Administrator Kelurahan Palanro</div>
                    <div class="text-[10px] text-slate-500">Tim Teknis PAL-SIBAS.AI</div>
                </div>
            </div>

            <!-- Footer Resmi Dokumen Cetak -->
            <div class="print-doc-footer mt-6 pt-2.5 border-t border-slate-300 flex items-center justify-between gap-3 text-[8.5px] text-slate-500 break-inside-avoid">
                <div><strong class="text-slate-700">Pemerintah Kelurahan Palanro, Kab. Barru</strong> &mdash; Sistem Evaluasi Kelayakan Bansos (PAL-SIBAS.AI)</div>
                <div class="font-mono shrink-0">Dicetak: {{ date('d/m/Y H:i') }} WITA</div>
            </div>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-end gap-2 print:hidden">
            <button type="button" id="btn-cancel-modal-ba" class="inline-flex items-center gap-1 rounded-xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">
                <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <span>Tutup</span>
            </button>
            <button type="button" id="btn-print-action" class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 text-xs font-semibold cursor-pointer">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Cetak Dokumen</span>
            </button>
        </div>
    </div>
</div>

<!-- MODAL DETAIL SESI PELATIHAN MODEL AI (OLS) -->
<div id="modal-detail-training" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-950/50 backdrop-blur-xs overflow-y-auto">
    <div class="relative w-full max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-xl my-8 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <div>
                <h3 class="text-sm font-bold text-slate-900" id="detail-training-title">Detail Sesi Pelatihan Model</h3>
                <p class="text-[11px] text-slate-400" id="detail-training-subtitle">ID Training #--</p>
            </div>
            <button type="button" id="btn-close-modal-detail-training" class="text-slate-400 hover:text-slate-700 text-lg font-bold cursor-pointer">&times;</button>
        </div>

        <div class="space-y-4">
            <div id="detail-formula" class="hidden"></div>

            <!-- TAMPILAN KHUSUS 1: TABEL PARAMETER OLS & METRIK ERROR (FORMAT CSV / DATABASE) -->
            <div id="detail-ols-table-wrapper" class="space-y-4">
                <!-- Tabel Parameter Koefisien Regresi (Beta 0..4) -->
                <div class="rounded-xl border border-slate-200/80 overflow-hidden">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-[11px] font-semibold text-slate-600 border-b border-slate-200">
                            <tr>
                                <th class="py-2 px-3">Koefisien</th>
                                <th class="py-2 px-3">Indikator Terkait</th>
                                <th class="py-2 px-3">Nilai Estimasi (Slope)</th>
                                <th class="py-2 px-3">Interpretasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700 font-mono text-[11px]">
                            <tr>
                                <td class="py-2 px-3 font-bold text-slate-900">Nilai Dasar (Intercept)</td>
                                <td class="py-2 px-3 font-sans text-slate-500">Nilai Dasar (Intercept)</td>
                                <td class="py-2 px-3 font-bold text-slate-900" id="detail-b0">0.0000</td>
                                <td class="py-2 px-3 font-sans text-slate-500">Skor default tanpa faktor fisik</td>
                            </tr>
                            <tr>
                                <td class="py-2 px-3 font-bold text-slate-900">Kondisi Depan Rumah</td>
                                <td class="py-2 px-3 font-sans text-slate-500">Kondisi Depan Rumah</td>
                                <td class="py-2 px-3 font-bold text-blue-600" id="detail-b1">1.0000</td>
                                <td class="py-2 px-3 font-sans text-slate-500">Pengaruh kondisi tampak depan</td>
                            </tr>
                            <tr>
                                <td class="py-2 px-3 font-bold text-slate-900">Kondisi Samping Kiri</td>
                                <td class="py-2 px-3 font-sans text-slate-500">Kondisi Samping Kiri</td>
                                <td class="py-2 px-3 font-bold text-blue-600" id="detail-b2">1.0000</td>
                                <td class="py-2 px-3 font-sans text-slate-500">Pengaruh kerapuhan dinding samping kiri</td>
                            </tr>
                            <tr>
                                <td class="py-2 px-3 font-bold text-slate-900">Kondisi Samping Kanan</td>
                                <td class="py-2 px-3 font-sans text-slate-500">Kondisi Samping Kanan</td>
                                <td class="py-2 px-3 font-bold text-blue-600" id="detail-b3">1.0000</td>
                                <td class="py-2 px-3 font-sans text-slate-500">Pengaruh dinding samping kanan</td>
                            </tr>
                            <tr>
                                <td class="py-2 px-3 font-bold text-slate-900">Kondisi Belakang Rumah</td>
                                <td class="py-2 px-3 font-sans text-slate-500">Kondisi Belakang Rumah</td>
                                <td class="py-2 px-3 font-bold text-blue-600" id="detail-b4">1.0000</td>
                                <td class="py-2 px-3 font-sans text-slate-500">Pengaruh dinding belakang rumah</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Grid 4 Metrik Evaluasi Error & Akurasi OLS -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-2.5">
                        <span class="text-[10px] text-slate-400 block">Determinasi (R²)</span>
                        <span class="text-sm font-bold font-mono text-emerald-600" id="detail-r2">--%</span>
                        <span class="text-[9px] text-slate-400 block" id="detail-adj-r2">Adj: --</span>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-2.5">
                        <span class="text-[10px] text-slate-400 block">Mean Squared Error</span>
                        <span class="text-sm font-bold font-mono text-slate-800" id="detail-mse">--</span>
                        <span class="text-[9px] text-slate-400 block">Residual MSE</span>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-2.5">
                        <span class="text-[10px] text-slate-400 block">Root MSE</span>
                        <span class="text-sm font-bold font-mono text-slate-800" id="detail-rmse">--</span>
                        <span class="text-[9px] text-slate-400 block">Standar Deviasi</span>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-2.5">
                        <span class="text-[10px] text-slate-400 block">Mean Absolute Error</span>
                        <span class="text-sm font-bold font-mono text-slate-800" id="detail-mae">--</span>
                        <span class="text-[9px] text-slate-400 block">Rata-rata Selisih</span>
                    </div>
                </div>
            </div>

            <!-- TAMPILAN KHUSUS 2: SPESIFIKASI MODEL VISUAL DEEP LEARNING (FORMAT GAMBAR / YOLO11n-cls) -->
            <div id="detail-yolo-wrapper" class="hidden space-y-4">
                <!-- Tabel 5 Kelas Visual Palanro (YOLO11n-cls) -->
                <div class="rounded-xl border border-slate-200/80 overflow-hidden">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-[11px] font-semibold text-slate-600 border-b border-slate-200">
                            <tr>
                                <th class="py-2 px-3">Kelas Citra</th>
                                <th class="py-2 px-3">Label Target Visual</th>
                                <th class="py-2 px-3 text-center">Bobot Penilaian</th>
                                <th class="py-2 px-3">Peran di Pipeline AI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700 font-mono text-[11px]">
                            <tr>
                                <td class="py-2 px-3 font-bold text-rose-700">desil_1/</td>
                                <td class="py-2 px-3 font-sans text-slate-900 font-medium">Desil 1: Program Keluarga Harapan (PKH)</td>
                                <td class="py-2 px-3 text-center font-bold text-rose-700">Skor 25 (Rusak Berat)</td>
                                <td class="py-2 px-3 font-sans text-slate-500">Deteksi Rumah Panggung Kayu Lapuk</td>
                            </tr>
                            <tr>
                                <td class="py-2 px-3 font-bold text-amber-700">desil_2/</td>
                                <td class="py-2 px-3 font-sans text-slate-900 font-medium">Desil 2: Sembako BPNT</td>
                                <td class="py-2 px-3 text-center font-bold text-amber-700">Skor 15 (Rusak Sedang)</td>
                                <td class="py-2 px-3 font-sans text-slate-500">Deteksi Dinding Papan / Seng Campuran</td>
                            </tr>
                            <tr>
                                <td class="py-2 px-3 font-bold text-blue-700">desil_3/</td>
                                <td class="py-2 px-3 font-sans text-slate-900 font-medium">Desil 3: Bantuan Beras CPP</td>
                                <td class="py-2 px-3 text-center font-bold text-blue-700">Skor 10 (Rusak Ringan)</td>
                                <td class="py-2 px-3 font-sans text-slate-500">Deteksi Dinding Plesteran Retak Ringan</td>
                            </tr>
                            <tr>
                                <td class="py-2 px-3 font-bold text-emerald-700">desil_4/</td>
                                <td class="py-2 px-3 font-sans text-slate-900 font-medium">Desil 4: Mandiri / Non-Bansos</td>
                                <td class="py-2 px-3 text-center font-bold text-emerald-700">Skor 0 (Layak Huni)</td>
                                <td class="py-2 px-3 font-sans text-slate-500">Deteksi Tembok Bata Permanen Kokoh</td>
                            </tr>
                            <tr>
                                <td class="py-2 px-3 font-bold text-slate-600">bukan_rumah/</td>
                                <td class="py-2 px-3 font-sans text-slate-900 font-medium">Bukan Rumah (Non-Objek)</td>
                                <td class="py-2 px-3 text-center font-bold text-slate-500">Eliminasi Citra</td>
                                <td class="py-2 px-3 font-sans text-slate-500">Filter Orang, Kendaraan, Screenshot, Jalan</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Grid 4 Metrik Evaluasi Visual YOLO11n-cls -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    <div class="rounded-xl border border-blue-200 bg-blue-50/50 p-2.5">
                        <span class="text-[10px] text-blue-700 font-semibold uppercase block">Top-1 Akurasi</span>
                        <span class="text-base font-bold font-mono text-blue-900" id="detail-yolo-top1">--%</span>
                        <span class="text-[9px] text-slate-500 block">Validasi Visual</span>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-2.5">
                        <span class="text-[10px] text-slate-500 font-semibold uppercase block">Arsitektur</span>
                        <span class="text-sm font-bold font-mono text-slate-800" id="detail-yolo-arch">YOLO11n-cls</span>
                        <span class="text-[9px] text-slate-500 block">Ultralytics Backbone</span>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-2.5">
                        <span class="text-[10px] text-slate-500 font-semibold uppercase block">Jumlah Epoch</span>
                        <span class="text-sm font-bold font-mono text-slate-800" id="detail-yolo-epochs">3 Epochs</span>
                        <span class="text-[9px] text-slate-500 block">Fine-tuning Bobot</span>
                    </div>
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50/50 p-2.5">
                        <span class="text-[10px] text-emerald-800 font-semibold uppercase block">File Bobot Aktif</span>
                        <span class="text-xs font-bold font-mono text-emerald-800 truncate block">best.pt</span>
                        <span class="text-[9px] text-emerald-700 block">Aktif di Ekstraksi AI</span>
                    </div>
                </div>
            </div>

            <!-- Metadata Training Detail -->
            <div class="rounded-xl border border-slate-200/80 bg-white p-3 space-y-2 text-xs">
                <div class="text-[11px] font-semibold text-slate-800 border-b border-slate-100 pb-1.5">Informasi Dataset & Eksekusi</div>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-slate-600">
                    <div>
                        <span class="text-[10px] text-slate-400 block">Format Dataset</span>
                        <span class="font-medium font-mono text-slate-800" id="detail-format">--</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 block">Jumlah Sampel</span>
                        <span class="font-medium font-mono text-slate-800" id="detail-sampel">-- Baris</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 block">Split Ratio</span>
                        <span class="font-medium font-mono text-slate-800" id="detail-split">--</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 block">Waktu Sesi</span>
                        <span class="font-medium text-slate-800" id="detail-waktu">--</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 block">Durasi Komputasi</span>
                        <span class="font-medium font-mono text-slate-800" id="detail-durasi">-- detik</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 block">Operator Sesi</span>
                        <span class="font-medium text-slate-800" id="detail-operator">--</span>
                    </div>
                </div>
                <div id="detail-catatan-wrapper" class="pt-1">
                    <span class="text-[10px] text-slate-400 block">Catatan Sesi:</span>
                    <p class="text-[11px] text-slate-600 bg-slate-50 p-2 rounded-lg border border-slate-100 italic" id="detail-catatan">--</p>
                </div>
            </div>
        </div>

        <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between">
            <span id="detail-model-status-badge" class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-semibold">
                <!-- Status Badge -->
            </span>
            <div class="flex items-center gap-2">
                <button type="button" id="btn-activate-from-detail" class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white px-3.5 py-2 text-xs font-semibold transition-colors cursor-pointer" data-id="">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Jadikan Model Aktif</span>
                </button>
                <button type="button" id="btn-close-detail-modal-footer" class="inline-flex items-center gap-1 rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50 transition-colors cursor-pointer">
                    <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>Tutup</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL EDIT PARAMETER KRITERIA (TUNGGAL)                        -->
<!-- ============================================================== -->
<div id="modal-edit-kriteria" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-950/50 backdrop-blur-xs overflow-y-auto">
    <div class="relative w-full max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-xl my-8">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Ubah Parameter Kriteria &amp; Bobot</h3>
                <p class="text-[11px] text-slate-400" id="edit-kriteria-id-label">ID Parameter #--</p>
            </div>
            <button type="button" id="btn-close-modal-edit-kriteria" class="text-slate-400 hover:text-slate-700 text-lg font-bold cursor-pointer">&times;</button>
        </div>

        <form id="form-edit-kriteria" class="space-y-4">
            <input type="hidden" id="edit-kriteria-id" name="id_kriteria">

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori Indikator *</label>
                <select id="edit-kriteria-indikator" name="nama_indikator" required
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-slate-900 focus:outline-none">
                    <option value="Kondisi Depan Rumah">Kondisi Depan Rumah</option>
                    <option value="Kondisi Samping Kiri">Kondisi Samping Kiri</option>
                    <option value="Kondisi Samping Kanan">Kondisi Samping Kanan</option>
                    <option value="Kondisi Belakang Rumah">Kondisi Belakang Rumah</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Sub-Kondisi / Parameter Fisik *</label>
                <input type="text" id="edit-kriteria-kondisi" name="sub_kondisi" required
                       placeholder="Contoh: Anyaman Bambu Lapuk / Kayu Lapuk"
                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-slate-900 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Bobot Poin (0 - 100) *</label>
                <div class="relative">
                    <input type="number" id="edit-kriteria-bobot" name="bobot_poin" required min="0" max="100" step="1"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono font-bold focus:border-slate-900 focus:outline-none">
                    <span class="absolute right-3 top-2 text-xs text-slate-400 font-mono">Poin</span>
                </div>
                <p class="text-[10px] text-slate-400 mt-1">Poin ini berkontribusi langsung pada perhitungan skor agregasi kelayakan bansos.</p>
            </div>

            <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" id="btn-cancel-edit-kriteria" class="inline-flex items-center gap-1 rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50 transition-colors cursor-pointer">
                    <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>Batal</span>
                </button>
                <button type="submit" id="btn-save-edit-kriteria" class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 text-xs font-semibold transition-colors cursor-pointer">
                    <svg class="h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL TAMBAH PARAMETER KRITERIA BARU                           -->
<!-- ============================================================== -->
<div id="modal-tambah-kriteria" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-950/50 backdrop-blur-xs overflow-y-auto">
    <div class="relative w-full max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-xl my-8">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Tambah Parameter Kriteria Baru</h3>
                <p class="text-[11px] text-slate-400">Tambahkan opsi klasifikasi fisik dan bobot poin baru ke sistem.</p>
            </div>
            <button type="button" id="btn-close-modal-tambah-kriteria" class="text-slate-400 hover:text-slate-700 text-lg font-bold cursor-pointer">&times;</button>
        </div>

        <form id="form-tambah-kriteria" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori Indikator *</label>
                <select id="tambah-kriteria-indikator" name="nama_indikator" required
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-slate-900 focus:outline-none">
                    <option value="Kondisi Depan Rumah">Kondisi Depan Rumah</option>
                    <option value="Kondisi Samping Kiri">Kondisi Samping Kiri</option>
                    <option value="Kondisi Samping Kanan">Kondisi Samping Kanan</option>
                    <option value="Kondisi Belakang Rumah">Kondisi Belakang Rumah</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Sub-Kondisi / Parameter Fisik *</label>
                <input type="text" id="tambah-kriteria-kondisi" name="sub_kondisi" required
                       placeholder="Contoh: Seng Berkarat / Dinding Papan Bolong"
                       class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-slate-900 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Bobot Poin (0 - 100) *</label>
                <div class="relative">
                    <input type="number" id="tambah-kriteria-bobot" name="bobot_poin" required min="0" max="100" step="1" value="10"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono font-bold focus:border-slate-900 focus:outline-none">
                    <span class="absolute right-3 top-2 text-xs text-slate-400 font-mono">Poin</span>
                </div>
            </div>

            <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" id="btn-cancel-tambah-kriteria" class="inline-flex items-center gap-1 rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50 transition-colors cursor-pointer">
                    <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>Batal</span>
                </button>
                <button type="submit" id="btn-save-tambah-kriteria" class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 text-xs font-semibold transition-colors cursor-pointer">
                    <svg class="h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Simpan Parameter Baru</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL KELOLA BOBOT INDIKATOR MASSAL (BATCH)                    -->
<!-- ============================================================== -->
<div id="modal-batch-indikator" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-950/50 backdrop-blur-xs overflow-y-auto">
    <div class="relative w-full max-w-xl rounded-2xl border border-slate-200 bg-white p-6 shadow-xl my-8">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <div>
                <h3 class="text-sm font-bold text-slate-900" id="batch-modal-title">Kelola Bobot Poin Indikator</h3>
                <p class="text-[11px] text-slate-400">Sesuaikan poin seluruh parameter sub-kondisi di bawah ini secara bersamaan.</p>
            </div>
            <button type="button" id="btn-close-modal-batch" class="text-slate-400 hover:text-slate-700 text-lg font-bold cursor-pointer">&times;</button>
        </div>

        <form id="form-batch-kriteria" class="space-y-4">
            <div id="batch-items-container" class="space-y-3 max-h-[60vh] overflow-y-auto pr-1">
                <!-- Rendered dynamically by JavaScript -->
            </div>

            <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between">
                <span class="text-[11px] text-slate-500 font-mono" id="batch-total-preview">Total Poin Maksimal: --</span>
                <div class="flex items-center gap-2">
                    <button type="button" id="btn-cancel-batch" class="inline-flex items-center gap-1 rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50 transition-colors cursor-pointer">
                        <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span>Batal</span>
                    </button>
                    <button type="submit" id="btn-save-batch" class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 text-xs font-semibold transition-colors cursor-pointer">
                        <svg class="h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Simpan Semua Bobot</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL KELOLA KARTU DESIL (LANDASAN HUKUM & PENYALURAN RESMI)   -->
<!-- ============================================================== -->
<div id="modal-regulasi-desil" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-950/50 backdrop-blur-xs overflow-y-auto">
    <div class="relative w-full max-w-xl rounded-2xl border border-slate-200 bg-white p-6 shadow-xl my-8">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <div>
                <h3 class="text-sm font-bold text-slate-900" id="regulasi-modal-title">Edit Kartu Desil &amp; Penyaluran Resmi</h3>
                <p class="text-[11px] text-slate-400">Perubahan akan langsung tersinkron ke bagian Landasan Hukum &amp; Penyaluran Resmi di halaman /kriteria.</p>
            </div>
            <button type="button" id="btn-close-modal-regulasi" class="text-slate-400 hover:text-slate-700 text-lg font-bold cursor-pointer">&times;</button>
        </div>

        <form id="form-regulasi-desil" class="space-y-3.5">
            <input type="hidden" id="reg-id" value="">

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Desil *</label>
                    <input type="text" id="reg-kode" required placeholder="Contoh: desil_1" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-mono focus:border-blue-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Urutan Tampil</label>
                    <input type="number" id="reg-urutan" min="1" max="99" value="1" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-blue-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tema Warna Card</label>
                    <select id="reg-warna" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-blue-600 focus:outline-none">
                        <option value="rose">Merah (Rose - Desil 1)</option>
                        <option value="amber">Oranye (Amber - Desil 2)</option>
                        <option value="blue">Biru (Blue - Desil 3)</option>
                        <option value="emerald">Hijau (Emerald)</option>
                        <option value="indigo">Indigo (Indigo)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Badge Desil &amp; Rentang Skor *</label>
                    <input type="text" id="reg-badge" required placeholder="Contoh: Desil 1 (Skor ≥ 75)" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-blue-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Lembaga Penyalur *</label>
                    <input type="text" id="reg-lembaga" required placeholder="Contoh: Kemensos RI" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-blue-600 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Program Bantuan *</label>
                <input type="text" id="reg-judul" required placeholder="Contoh: Desil 1: Program Keluarga Harapan (PKH)" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-blue-600 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Label Alokasi *</label>
                    <input type="text" id="reg-label-alokasi" required placeholder="Alokasi Bantuan" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-blue-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nilai Alokasi *</label>
                    <input type="text" id="reg-nilai-alokasi" required placeholder="Dana Tunai" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-blue-600 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Satuan</label>
                    <input type="text" id="reg-satuan-alokasi" placeholder="/ Bulan" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-blue-600 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Program *</label>
                <textarea id="reg-deskripsi" rows="3" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-blue-600 focus:outline-none"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-center">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Dasar Hukum Resmi *</label>
                    <input type="text" id="reg-dasar-hukum" required placeholder="Perpres No. 125/2022 & Bapanas RI" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-blue-600 focus:outline-none">
                </div>
                <div class="pt-4">
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700 cursor-pointer">
                        <input type="checkbox" id="reg-aktif" checked class="rounded border-slate-300 text-slate-900">
                        <span>Tampilkan kartu di halaman publik /kriteria</span>
                    </label>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" id="btn-cancel-regulasi" class="inline-flex items-center gap-1 rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50 transition-colors cursor-pointer">Batal</button>
                <button type="submit" id="btn-save-regulasi" class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 text-xs font-semibold transition-colors cursor-pointer">Simpan Kartu Desil</button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL TAMBAH KONTEN FAQ                                        -->
<!-- ============================================================== -->
<div id="modal-tambah-faq" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-950/50 backdrop-blur-xs overflow-y-auto">
    <div class="relative w-full max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-xl my-8">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Tambah Pertanyaan &amp; Jawaban FAQ</h3>
                <p class="text-[11px] text-slate-400">Konten ini akan langsung tersedia pada pusat bantuan web publik.</p>
            </div>
            <button type="button" id="btn-close-modal-tambah-faq" class="text-slate-400 hover:text-slate-700 text-lg font-bold cursor-pointer">&times;</button>
        </div>

        <form id="form-tambah-faq" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori Program / Topik *</label>
                <select id="faq-tambah-kategori" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-blue-600 focus:outline-none">
                    <option value="Program Beras CPP">Program Beras CPP</option>
                    <option value="BPNT & PKH">BPNT &amp; PKH</option>
                    <option value="Simulasi Mandiri">Simulasi Mandiri</option>
                    <option value="Prosedur Bansos">Prosedur Bansos</option>
                    <option value="Umum">Umum</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Pertanyaan FAQ *</label>
                <textarea id="faq-tambah-pertanyaan" required rows="2" placeholder="Contoh: Bagaimana mekanisme penetapan kuota penerima Beras CPP?" class="w-full rounded-xl border border-slate-200 p-2.5 text-xs focus:border-blue-600 focus:outline-none"></textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jawaban Lengkap *</label>
                <textarea id="faq-tambah-jawaban" required rows="3" placeholder="Tuliskan jawaban yang jelas dan informatif bagi warga..." class="w-full rounded-xl border border-slate-200 p-2.5 text-xs focus:border-blue-600 focus:outline-none"></textarea>
            </div>

            <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" id="btn-cancel-tambah-faq" class="inline-flex items-center gap-1 rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50 transition-colors cursor-pointer">
                    <span>Batal</span>
                </button>
                <button type="submit" id="btn-submit-tambah-faq" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-xs font-semibold transition-colors cursor-pointer shadow-xs">
                    <span>Simpan FAQ</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL EDIT KONTEN FAQ                                          -->
<!-- ============================================================== -->
<div id="modal-edit-faq" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-950/50 backdrop-blur-xs overflow-y-auto">
    <div class="relative w-full max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-xl my-8">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Perbarui Konten FAQ</h3>
                <p class="text-[11px] text-slate-400" id="edit-faq-subhead">Perbarui pertanyaan &amp; jawaban</p>
            </div>
            <button type="button" id="btn-close-modal-edit-faq" class="text-slate-400 hover:text-slate-700 text-lg font-bold cursor-pointer">&times;</button>
        </div>

        <form id="form-edit-faq" class="space-y-4">
            <input type="hidden" id="faq-edit-id">

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori Program / Topik *</label>
                <select id="faq-edit-kategori" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-blue-600 focus:outline-none">
                    <option value="Program Beras CPP">Program Beras CPP</option>
                    <option value="BPNT & PKH">BPNT &amp; PKH</option>
                    <option value="Simulasi Mandiri">Simulasi Mandiri</option>
                    <option value="Prosedur Bansos">Prosedur Bansos</option>
                    <option value="Umum">Umum</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Pertanyaan FAQ *</label>
                <textarea id="faq-edit-pertanyaan" required rows="2" class="w-full rounded-xl border border-slate-200 p-2.5 text-xs focus:border-blue-600 focus:outline-none"></textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jawaban Lengkap *</label>
                <textarea id="faq-edit-jawaban" required rows="3" class="w-full rounded-xl border border-slate-200 p-2.5 text-xs focus:border-blue-600 focus:outline-none"></textarea>
            </div>

            <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" id="btn-cancel-edit-faq" class="inline-flex items-center gap-1 rounded-xl border border-slate-200 px-3.5 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50 transition-colors cursor-pointer">
                    <span>Batal</span>
                </button>
                <button type="submit" id="btn-submit-edit-faq" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-xs font-semibold transition-colors cursor-pointer shadow-xs">
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Toast Notifikasi Ringkas -->
<div id="admin-toast" class="fixed bottom-6 right-6 z-50 transform translate-y-24 opacity-0 transition-all duration-200 pointer-events-none">
    <div class="flex items-center gap-2 rounded-xl bg-slate-900 text-white px-4 py-2.5 shadow-lg text-xs font-semibold" id="admin-toast-text">
        Berita acara disiapkan...
    </div>
</div>
