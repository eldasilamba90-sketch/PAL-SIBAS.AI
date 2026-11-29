<div id="section-profile" class="admin-section hidden space-y-6">
    <!-- Header Section Profil -->
    <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 border border-blue-200 px-3 py-1 text-xs font-bold text-blue-900 mb-2">
                <svg class="h-3.5 w-3.5 text-blue-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span>Pusat Kendali Akun Administrator</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-black text-slate-950">Profil Pengguna &amp; Keamanan Akun</h2>
            <p class="text-xs text-slate-500 font-medium mt-1">
                Kelola identitas resmi, alamat email dinas, nomor kontak, serta pembaharuan kata sandi akun administrator Kelurahan Palanro.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <span class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-2 text-xs font-bold text-emerald-800">
                <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Akun Aktif Terverifikasi</span>
            </span>
        </div>
    </div>

    <!-- Grid 2 Kolom: Profil & Ganti Password -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- KOLOM 1: Form Ubah Profil Admin -->
        <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-4 mb-5 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="admin-avatar-container flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-blue-900 text-white font-mono font-black text-lg shadow-sm overflow-hidden">
                            @if(Auth::user()->foto_url)
                                <img src="{{ Auth::user()->foto_url }}" alt="{{ Auth::user()->name }}" class="admin-avatar-img h-full w-full object-cover">
                            @else
                                <span class="admin-avatar-initial">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</span>
                            @endif
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Data Diri Administrator</h3>
                            <p class="text-xs text-slate-500">Perbarui nama lengkap, foto profil, email, dan nomor dinas</p>
                        </div>
                    </div>
                    <span class="rounded-lg bg-blue-50 text-blue-900 border border-blue-200 px-2.5 py-1 text-[11px] font-bold">
                        Role: {{ ucfirst(Auth::user()->role ?? 'Admin') }}
                    </span>
                </div>

                <form id="form-update-profile" action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <!-- Upload Foto Profil Administrator -->
                    <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-3.5 flex flex-col sm:flex-row items-center gap-4">
                        <div class="relative group shrink-0">
                            <div id="profile-card-avatar" class="admin-avatar-container flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-900 text-white font-mono font-black text-xl shadow-md overflow-hidden border-2 border-white ring-2 ring-blue-100">
                                @if(Auth::user()->foto_url)
                                    <img src="{{ Auth::user()->foto_url }}" alt="{{ Auth::user()->name }}" class="admin-avatar-img h-full w-full object-cover">
                                @else
                                    <span class="admin-avatar-initial">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</span>
                                @endif
                            </div>
                            <label for="profile-foto" class="absolute -bottom-1 -right-1 flex h-7 w-7 items-center justify-center rounded-xl bg-blue-600 hover:bg-blue-700 text-white shadow-md cursor-pointer transition-transform hover:scale-110 active:scale-95" title="Pilih Foto Profil Baru">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </label>
                            <input type="file" name="foto" id="profile-foto" accept="image/png,image/jpeg,image/webp,image/jpg" class="hidden">
                        </div>
                        <div class="flex-1 text-center sm:text-left min-w-0">
                            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                                <label for="profile-foto" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-100 hover:text-blue-900 transition-colors shadow-2xs cursor-pointer">
                                    <svg class="h-3.5 w-3.5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span>Pilih Foto Baru</span>
                                </label>
                                <span id="profile-foto-status" class="text-[11px] text-slate-500 font-medium">JPG, PNG, atau WEBP (Maks. 3MB)</span>
                            </div>
                            <p class="text-[10px] text-slate-400 mt-1">Foto otomatis disinkronkan ke navbar, sidebar, dan header admin.</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Nama Lengkap Petugas <span class="text-rose-600">*</span>
                        </label>
                        <input type="text" name="nama_lengkap" id="profile-nama" required 
                               value="{{ old('nama_lengkap', Auth::user()->nama_lengkap ?? Auth::user()->name) }}" 
                               placeholder="Nama lengkap petugas dinas..."
                               class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-semibold text-slate-900 focus:border-blue-700 focus:outline-none focus:ring-1 focus:ring-blue-100 transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Alamat Email Dinas <span class="text-rose-600">*</span>
                        </label>
                        <input type="email" name="email" id="profile-email" required 
                               value="{{ old('email', Auth::user()->email) }}" 
                               placeholder="admin@palanro.barrukab.go.id"
                               class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-semibold text-slate-900 focus:border-blue-700 focus:outline-none focus:ring-1 focus:ring-blue-100 transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Nomor WhatsApp / HP Kontak
                        </label>
                        <input type="text" name="no_hp" id="profile-hp" 
                               value="{{ old('no_hp', Auth::user()->no_hp) }}" 
                               placeholder="Contoh: 081234567890"
                               class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-mono font-medium text-slate-900 focus:border-blue-700 focus:outline-none focus:ring-1 focus:ring-blue-100 transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Hak Akses Otoritas
                        </label>
                        <input type="text" disabled readonly 
                               value="Administrator Kelurahan (Akses Penuh Basis Data Bansos Palanro)"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs font-semibold text-slate-600 cursor-not-allowed">
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end">
                        <button type="submit" id="btn-save-profile" 
                                class="inline-flex items-center gap-2 rounded-xl bg-blue-900 hover:bg-blue-800 text-white font-bold py-2.5 px-5 text-xs shadow-sm transition-all cursor-pointer active:scale-95">
                            <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Simpan Perubahan Profil</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- KOLOM 2: Form Ganti Kata Sandi -->
        <div class="rounded-2xl border border-slate-200/90 bg-white p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-4 mb-5 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-500 text-white font-mono font-black text-lg shadow-sm">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Ubah Kata Sandi (Password)</h3>
                            <p class="text-xs text-slate-500">Perbarui kata sandi akun untuk menjaga keamanan akses sistem</p>
                        </div>
                    </div>
                    <span class="rounded-lg bg-amber-50 text-amber-900 border border-amber-200 px-2.5 py-1 text-[11px] font-bold">
                        Enkripsi Bcrypt
                    </span>
                </div>

                <form id="form-update-password" action="{{ route('admin.password.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Password Saat Ini (Lama) <span class="text-rose-600">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="current_password" id="input-current-password" required 
                                   placeholder="Masukkan kata sandi lama Anda..."
                                   class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 pr-10 text-xs font-medium text-slate-900 focus:border-amber-600 focus:outline-none focus:ring-1 focus:ring-amber-100 transition-all">
                            <button type="button" onclick="togglePasswordVisibility('input-current-password', this)" 
                                    class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600 cursor-pointer">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Password Baru (Minimal 8 Karakter) <span class="text-rose-600">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="password" id="input-new-password" required minlength="8" 
                                   placeholder="Kombinasi minimal 8 karakter..."
                                   class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 pr-10 text-xs font-medium text-slate-900 focus:border-amber-600 focus:outline-none focus:ring-1 focus:ring-amber-100 transition-all">
                            <button type="button" onclick="togglePasswordVisibility('input-new-password', this)" 
                                    class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600 cursor-pointer">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Ulangi Password Baru <span class="text-rose-600">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="password_confirmation" id="input-confirm-password" required minlength="8" 
                                   placeholder="Ketik ulang password baru Anda..."
                                   class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 pr-10 text-xs font-medium text-slate-900 focus:border-amber-600 focus:outline-none focus:ring-1 focus:ring-amber-100 transition-all">
                            <button type="button" onclick="togglePasswordVisibility('input-confirm-password', this)" 
                                    class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600 cursor-pointer">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end">
                        <button type="submit" id="btn-save-password" 
                                class="inline-flex items-center gap-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold py-2.5 px-5 text-xs shadow-sm transition-all cursor-pointer active:scale-95">
                            <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            <span>Perbarui Password</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- Panel Informasi Status Keamanan Sesi -->
    <div class="rounded-2xl border border-slate-200/90 bg-slate-50/80 p-5 sm:p-6 shadow-2xs">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
            <div class="flex items-center gap-3 bg-white p-3.5 rounded-xl border border-slate-200/80">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-900 font-bold">
                    ID
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 uppercase font-bold block">ID Petugas Terdaftar</span>
                    <span class="font-mono font-bold text-slate-800">#{{ Auth::user()->id_user }}</span>
                </div>
            </div>

            <div class="flex items-center gap-3 bg-white p-3.5 rounded-xl border border-slate-200/80">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-800 font-bold">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 uppercase font-bold block">Protokol Keamanan</span>
                    <span class="font-semibold text-slate-800">Bcrypt Salt + CSRF Guard</span>
                </div>
            </div>

            <div class="flex items-center gap-3 bg-white p-3.5 rounded-xl border border-slate-200/80">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-purple-100 text-purple-900 font-bold">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 uppercase font-bold block">Status Sesi Login</span>
                    <span class="font-semibold text-slate-800">Aktif - Kelurahan Palanro</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Toggle Visibility Password
    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        
        // Update Icon
        btn.innerHTML = isPassword 
            ? `<svg class="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
               </svg>`
            : `<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
               </svg>`;
    }

    // Fungsi sinkronisasi avatar di seluruh dashboard
    function updateAllAdminAvatars(photoUrl) {
        if (!photoUrl) return;
        document.querySelectorAll('.admin-avatar-container').forEach(container => {
            let img = container.querySelector('.admin-avatar-img');
            const initial = container.querySelector('.admin-avatar-initial');
            if (img) {
                img.src = photoUrl;
            } else {
                if (initial) initial.remove();
                img = document.createElement('img');
                img.src = photoUrl;
                img.alt = 'Admin Avatar';
                img.className = 'admin-avatar-img h-full w-full object-cover';
                container.appendChild(img);
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Preview Foto Profil Real-time
        const inputFoto = document.getElementById('profile-foto');
        const fotoStatus = document.getElementById('profile-foto-status');
        if (inputFoto) {
            inputFoto.addEventListener('change', function(e) {
                const file = e.target.files && e.target.files[0];
                if (file) {
                    if (file.size > 3 * 1024 * 1024) {
                        if (window.triggerToast) {
                            window.triggerToast('Ukuran foto terlalu besar! Maksimal 3MB.', 'warning');
                        } else {
                            alert('Ukuran foto terlalu besar! Maksimal 3MB.');
                        }
                        inputFoto.value = '';
                        return;
                    }
                    if (fotoStatus) {
                        fotoStatus.textContent = file.name + ' (' + (file.size / 1024).toFixed(0) + ' KB)';
                        fotoStatus.className = 'text-[11px] text-blue-700 font-bold';
                    }
                    const reader = new FileReader();
                    reader.onload = function(evt) {
                        updateAllAdminAvatars(evt.target.result);
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        // Form Update Profile Handler AJAX
        const formProfile = document.getElementById('form-update-profile');
        if (formProfile) {
            formProfile.addEventListener('submit', async (e) => {
                e.preventDefault();
                const btn = document.getElementById('btn-save-profile');
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = `<span class="inline-block animate-spin mr-1.5">⏳</span> Menyimpan...`;
                }

                try {
                    const formData = new FormData(formProfile);
                    const response = await fetch(formProfile.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                        },
                        body: formData
                    });

                    const res = await response.json();
                    if (response.ok && res.success) {
                        if (window.triggerToast) {
                            window.triggerToast('✓ ' + res.message, 'success');
                        } else {
                            alert(res.message);
                        }
                        
                        // Update nama di navbar & sidebar
                        const newName = res.data?.nama_lengkap;
                        if (newName) {
                            document.querySelectorAll('.admin-profile-name').forEach(el => el.textContent = newName);
                        }

                        // Update avatar foto di navbar, sidebar, dan header profil
                        if (res.data?.foto_url) {
                            updateAllAdminAvatars(res.data.foto_url);
                        }

                        // Reset input file dan label
                        if (inputFoto) inputFoto.value = '';
                        if (fotoStatus) {
                            fotoStatus.textContent = 'Foto profil tersimpan.';
                            fotoStatus.className = 'text-[11px] text-emerald-600 font-bold';
                        }
                    } else {
                        const errMsg = res.errors ? Object.values(res.errors).flat().join('<br>') : (res.message || 'Gagal memperbarui profil.');
                        if (window.triggerToast) {
                            window.triggerToast('Gagal: ' + errMsg, 'danger');
                        } else {
                            alert(errMsg);
                        }
                    }
                } catch (err) {
                    if (window.triggerToast) {
                        window.triggerToast('Terjadi kesalahan jaringan: ' + err.message, 'danger');
                    } else {
                        alert('Error: ' + err.message);
                    }
                } finally {
                    if (btn) {
                        btn.disabled = false;
                        btn.innerHTML = `<svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg><span>Simpan Perubahan Profil</span>`;
                    }
                }
            });
        }

        // Form Update Password Handler AJAX
        const formPassword = document.getElementById('form-update-password');
        if (formPassword) {
            formPassword.addEventListener('submit', async (e) => {
                e.preventDefault();
                const btn = document.getElementById('btn-save-password');
                const newPass = document.getElementById('input-new-password')?.value;
                const confPass = document.getElementById('input-confirm-password')?.value;

                if (newPass !== confPass) {
                    if (window.triggerToast) {
                        window.triggerToast('Konfirmasi kata sandi baru tidak cocok!', 'warning');
                    } else {
                        alert('Konfirmasi kata sandi baru tidak cocok!');
                    }
                    return;
                }

                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = `<span class="inline-block animate-spin mr-1.5">⏳</span> Memperbarui...`;
                }

                try {
                    const formData = new FormData(formPassword);
                    const response = await fetch(formPassword.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                        },
                        body: formData
                    });

                    const res = await response.json();
                    if (response.ok && res.success) {
                        if (window.triggerToast) {
                            window.triggerToast('✓ ' + res.message, 'success');
                        } else {
                            alert(res.message);
                        }
                        formPassword.reset();
                    } else {
                        const errMsg = res.errors ? Object.values(res.errors).flat().join('<br>') : (res.message || 'Gagal memperbarui kata sandi.');
                        if (window.triggerToast) {
                            window.triggerToast('Gagal: ' + errMsg, 'danger');
                        } else {
                            alert(errMsg);
                        }
                    }
                } catch (err) {
                    if (window.triggerToast) {
                        window.triggerToast('Terjadi kesalahan jaringan: ' + err.message, 'danger');
                    } else {
                        alert('Error: ' + err.message);
                    }
                } finally {
                    if (btn) {
                        btn.disabled = false;
                        btn.innerHTML = `<svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg><span>Perbarui Password</span>`;
                    }
                }
            });
        }
    });
</script>
