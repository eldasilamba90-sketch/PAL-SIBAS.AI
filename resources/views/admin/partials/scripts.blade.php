@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jszip@3.10.1/dist/jszip.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Modal Tambah Warga
        const modalTambah = document.getElementById('modal-tambah-warga');
        const openModalBtns = document.querySelectorAll('.btn-open-modal-tambah');
        const closeModalBtn = document.getElementById('btn-close-modal-tambah');
        const cancelModalBtn = document.getElementById('btn-cancel-modal-tambah');

        function openModal() {
            if (modalTambah) {
                modalTambah.classList.remove('hidden');
                modalTambah.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }
        }

        function closeModal() {
            if (modalTambah) {
                modalTambah.classList.add('hidden');
                modalTambah.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }
        }

        openModalBtns.forEach(btn => btn.addEventListener('click', openModal));
        if (closeModalBtn) closeModalBtn.addEventListener('click', closeModal);
        if (cancelModalBtn) cancelModalBtn.addEventListener('click', closeModal);

        // Mapping Rukun Warga & Rukun Tetangga Kelurahan Palanro:
        // RW 01: RT 01 - RT 04 (4 RT)
        // RW 02: RT 01 - RT 04 (4 RT)
        // RW 03: RT 01 - RT 03 (3 RT)
        // RW 04: RT 01 - RT 03 (3 RT)
        const rwRtPalanro = {
            '01': ['01', '02', '03', '04'],
            '02': ['01', '02', '03', '04'],
            '03': ['01', '02', '03'],
            '04': ['01', '02', '03']
        };

        function populateRtSelectOptions(rwSelectId, rtSelectId, targetRt = null) {
            const rwSelect = document.getElementById(rwSelectId);
            const rtSelect = document.getElementById(rtSelectId);
            if (!rwSelect || !rtSelect) return;

            const rwVal = rwSelect.value;
            const rts = rwRtPalanro[rwVal] || ['01', '02', '03', '04'];
            
            rtSelect.innerHTML = '';
            rts.forEach(rt => {
                const opt = document.createElement('option');
                opt.value = rt;
                opt.textContent = `RT ${rt}`;
                if (targetRt && targetRt === rt) opt.selected = true;
                rtSelect.appendChild(opt);
            });
        }

        // Listener Modal Tambah
        const inputLing = document.getElementById('input-lingkungan');
        const inputRw = document.getElementById('input-rw');
        if (inputRw) {
            inputRw.addEventListener('change', () => {
                if (inputLing) inputLing.value = 'RW ' + inputRw.value;
                populateRtSelectOptions('input-rw', 'input-rt');
            });
            if (inputLing) inputLing.value = 'RW ' + (inputRw.value || '01');
            populateRtSelectOptions('input-rw', 'input-rt');
        }

        // Listener Modal Edit
        const editLing = document.getElementById('edit-input-lingkungan');
        const editRw = document.getElementById('edit-input-rw');
        if (editRw) {
            editRw.addEventListener('change', () => {
                if (editLing) editLing.value = 'RW ' + editRw.value;
                populateRtSelectOptions('edit-input-rw', 'edit-input-rt');
            });
            if (editLing) editLing.value = 'RW ' + (editRw.value || '01');
        }
        if (modalTambah) {
            modalTambah.addEventListener('click', (e) => {
                if (e.target === modalTambah) closeModal();
            });
        }

        const formTambahRumah = document.getElementById('form-tambah-rumah');
        if (formTambahRumah) {
            formTambahRumah.addEventListener('submit', async (e) => {
                e.preventDefault();
                const btnSubmit = document.getElementById('btn-submit-tambah-warga');

                const fotoKtpInput = document.getElementById('input-foto-ktp-tambah');
                if (!fotoKtpInput || !fotoKtpInput.files || fotoKtpInput.files.length === 0) {
                    triggerToast('Peringatan: Foto KTP Calon Penerima wajib diunggah!');
                    if (fotoKtpInput) fotoKtpInput.focus();
                    return;
                }

                if (btnSubmit) {
                    btnSubmit.disabled = true;
                    btnSubmit.textContent = 'Menyimpan...';
                }

                const formData = new FormData(formTambahRumah);

                try {
                    const response = await fetch("{{ route('admin.data-rumah.store') }}", {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                        },
                        body: formData
                    });

                    const res = await response.json();
                    if (!response.ok || !res.success) {
                        const errMsg = res.errors ? Object.values(res.errors).flat().join('\n') : (res.message || 'Gagal menyimpan data.');
                        throw new Error(errMsg);
                    }

                    closeModal();
                    formTambahRumah.reset();
                    const previewBoxTambah = document.getElementById('preview-box-tambah-ktp');
                    if (previewBoxTambah) previewBoxTambah.classList.add('hidden');
                    triggerToast('✓ ' + res.message);
                    window.location.hash = '#warga';
                    setTimeout(() => window.location.reload(), 800);
                } catch (err) {
                    triggerToast('Gagal: ' + err.message);
                } finally {
                    if (btnSubmit) {
                        btnSubmit.disabled = false;
                        btnSubmit.textContent = 'Simpan Data Survei';
                    }
                }
            });
        }

        // Preview Foto KTP Tambah Warga
        const inputKtpTambah = document.getElementById('input-foto-ktp-tambah');
        if (inputKtpTambah) {
            inputKtpTambah.addEventListener('change', (e) => {
                const file = e.target.files[0];
                const previewBox = document.getElementById('preview-box-tambah-ktp');
                const previewImg = document.getElementById('preview-img-tambah-ktp');
                if (file && previewBox && previewImg) {
                    const reader = new FileReader();
                    reader.onload = (re) => {
                        previewImg.src = re.target.result;
                        previewBox.classList.remove('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        // Preview Foto KTP Edit Warga
        const inputKtpEdit = document.getElementById('input-foto-ktp-edit');
        if (inputKtpEdit) {
            inputKtpEdit.addEventListener('change', (e) => {
                const file = e.target.files[0];
                const previewImg = document.getElementById('preview-img-edit-ktp');
                const noKtpText = document.getElementById('no-ktp-edit-text');
                if (file && previewImg) {
                    const reader = new FileReader();
                    reader.onload = (re) => {
                        previewImg.src = re.target.result;
                        previewImg.classList.remove('hidden');
                        if (noKtpText) noKtpText.classList.add('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        // Filter & Search Table Data Rumah
        const searchInput = document.getElementById('admin-search-warga');
        const filterLingkungan = document.getElementById('admin-filter-lingkungan');
        const filterRekomendasi = document.getElementById('admin-filter-rekomendasi');
        const filterBerkas = document.getElementById('admin-filter-berkas');
        const rows = document.querySelectorAll('#admin-table-body tr');

        function filterRows() {
            const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
            const ling = filterLingkungan ? filterLingkungan.value : 'all';
            const rekom = filterRekomendasi ? filterRekomendasi.value : 'all';
            const berkas = filterBerkas ? filterBerkas.value : 'all';

            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                const rowLing = row.getAttribute('data-lingkungan') || '';
                const rowRekom = row.getAttribute('data-rekomendasi') || '';
                const rowBerkas = row.getAttribute('data-berkas') || '';

                const matchQuery = query === '' || text.includes(query);
                const matchLing = ling === 'all' || rowLing === ling;
                const matchRekom = rekom === 'all' || rowRekom === rekom;
                const matchBerkas = berkas === 'all' || rowBerkas === berkas;

                if (matchQuery && matchLing && matchRekom && matchBerkas) {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            });
        }

        if (searchInput) searchInput.addEventListener('input', filterRows);
        if (filterLingkungan) filterLingkungan.addEventListener('change', filterRows);
        if (filterRekomendasi) filterRekomendasi.addEventListener('change', filterRows);
        if (filterBerkas) filterBerkas.addEventListener('change', filterRows);

        // Parameter Model Regresi Linear OLS Aktif (Hasil Pelatihan)
        const activeModelParams = {
            b0: {{ $modelAktif ? (float)$modelAktif->konstanta : 0.0 }},
            b1: {{ $modelAktif && json_decode($modelAktif->koefisien, true) ? (float)(json_decode($modelAktif->koefisien, true)['depan'] ?? (json_decode($modelAktif->koefisien, true)['dinding'] ?? 1.0)) : 1.0 }},
            b2: {{ $modelAktif && json_decode($modelAktif->koefisien, true) ? (float)(json_decode($modelAktif->koefisien, true)['samping_kiri'] ?? (json_decode($modelAktif->koefisien, true)['lantai'] ?? 1.0)) : 1.0 }},
            b3: {{ $modelAktif && json_decode($modelAktif->koefisien, true) ? (float)(json_decode($modelAktif->koefisien, true)['samping_kanan'] ?? (json_decode($modelAktif->koefisien, true)['ruang_tamu'] ?? 1.0)) : 1.0 }},
            b4: {{ $modelAktif && json_decode($modelAktif->koefisien, true) ? (float)(json_decode($modelAktif->koefisien, true)['belakang'] ?? (json_decode($modelAktif->koefisien, true)['listrik'] ?? 1.0)) : 1.0 }},
            id: {{ $modelAktif ? $modelAktif->id_model : '101' }}
        };

        const numDinding = document.getElementById('num-dinding');
        const numLantai = document.getElementById('num-lantai');
        const numRuang = document.getElementById('num-ruang');
        const numListrik = document.getElementById('num-listrik');
        const simScore = document.getElementById('sim-score');
        const simRekom = document.getElementById('sim-rekom');
        const predFormulaDisplay = document.getElementById('pred-formula-display');
        const predStatusKelayakan = document.getElementById('pred-status-kelayakan');
        const valX1 = document.getElementById('val-x1-dinding');
        const valX2 = document.getElementById('val-x2-lantai');
        const valX3 = document.getElementById('val-x3-ruang');
        const valX4 = document.getElementById('val-x4-listrik');

        function calculatePrediction() {
            const hasD = valX1 && valX1.value !== "";
            const hasL = valX2 && valX2.value !== "";
            const hasR = valX3 && valX3.value !== "";
            const hasE = valX4 && valX4.value !== "";

            if (!hasD || !hasL || !hasR || !hasE) {
                if (numDinding) numDinding.textContent = '-';
                if (numLantai) numLantai.textContent = '-';
                if (numRuang) numRuang.textContent = '-';
                if (numListrik) numListrik.textContent = '-';
                if (simScore) {
                    simScore.textContent = '-';
                    simScore.className = 'font-mono text-3xl font-black text-slate-300';
                }
                if (predStatusKelayakan) predStatusKelayakan.textContent = 'Menunggu Unggahan Foto Fisik Hunian';
                if (simRekom) {
                    simRekom.textContent = 'Belum Dievaluasi';
                    simRekom.className = 'rounded-lg bg-slate-100 text-slate-500 font-semibold px-3 py-1 text-xs inline-block mt-0.5';
                }
                if (predFormulaDisplay) {
                    predFormulaDisplay.textContent = '';
                }
                return;
            }

            const d = parseFloat(valX1.value);
            const l = parseFloat(valX2.value);
            const r = parseFloat(valX3.value);
            const e = parseFloat(valX4.value);

            if (numDinding) numDinding.textContent = d;
            if (numLantai) numLantai.textContent = l;
            if (numRuang) numRuang.textContent = r;
            if (numListrik) numListrik.textContent = e;

            // Algoritma Regresi Linear OLS: Y = b0 + b1(X1) + b2(X2) + b3(X3) + b4(X4)
            const yRaw = activeModelParams.b0 
                + (activeModelParams.b1 * d) 
                + (activeModelParams.b2 * l) 
                + (activeModelParams.b3 * r) 
                + (activeModelParams.b4 * e);
            const total = Math.min(100, Math.max(0, Math.round(yRaw * 100) / 100));

            // Tampilkan persamaan matematis aktual dengan substitusi nilai
            if (predFormulaDisplay) {
                predFormulaDisplay.textContent = '';
            }

            if (simScore) {
                const displayTotal = Number.isInteger(total) ? String(total) : total.toFixed(2).replace(/\.?0+$/, '');
                simScore.textContent = displayTotal;
                if (total >= 75) {
                    simScore.className = 'font-mono text-3xl font-black text-rose-600';
                    if (predStatusKelayakan) predStatusKelayakan.textContent = 'Layak Bantuan Sosial (Kondisi Kritis)';
                } else if (total >= 50) {
                    simScore.className = 'font-mono text-3xl font-black text-amber-600';
                    if (predStatusKelayakan) predStatusKelayakan.textContent = 'Layak Bantuan Sosial (Kondisi Rentan)';
                } else if (total >= 25) {
                    simScore.className = 'font-mono text-3xl font-black text-blue-600';
                    if (predStatusKelayakan) predStatusKelayakan.textContent = 'Layak Bantuan Sosial (Kondisi Sedang)';
                } else {
                    simScore.className = 'font-mono text-3xl font-black text-emerald-600';
                    if (predStatusKelayakan) predStatusKelayakan.textContent = 'Mandiri / Tidak Memenuhi Kriteria Bansos';
                }
            }

            if (simRekom) {
                if (total >= 75) {
                    simRekom.textContent = 'Desil 1: Program Keluarga Harapan (PKH)';
                    simRekom.className = 'rounded-lg bg-rose-100 text-rose-800 font-bold px-3 py-1 text-xs inline-block mt-0.5';
                } else if (total >= 50) {
                    simRekom.textContent = 'Desil 2: Bansos Pangan BPNT';
                    simRekom.className = 'rounded-lg bg-amber-100 text-amber-800 font-bold px-3 py-1 text-xs inline-block mt-0.5';
                } else if (total >= 25) {
                    simRekom.textContent = 'Desil 3: Bantuan Beras CPP';
                    simRekom.className = 'rounded-lg bg-blue-100 text-blue-900 font-bold px-3 py-1 text-xs inline-block mt-0.5';
                } else {
                    simRekom.textContent = 'Desil 4: Hunian Mandiri / Layak';
                    simRekom.className = 'rounded-lg bg-emerald-100 text-emerald-800 font-bold px-3 py-1 text-xs inline-block mt-0.5';
                }
            }
        }

        // Pilih Warga Terdaftar -> Isi nama kepala keluarga & reset foto bila target berganti
        const predSelectWarga = document.getElementById('pred-select-warga');
        const predNamaWarga = document.getElementById('pred-nama-warga');
        if (predSelectWarga) {
            predSelectWarga.addEventListener('change', (e) => {
                const opt = e.target.selectedOptions[0];
                if (opt && opt.value) {
                    if (predNamaWarga) predNamaWarga.value = opt.getAttribute('data-nama') || '';
                    
                    // Reset foto dan analisis rumah sebelumnya agar tidak tertukar antar rumah berbeda
                    if (predFotoPath && predFotoPath.value) {
                        if (predPreviewImg) predPreviewImg.src = "";
                        if (predPreviewContainer) predPreviewContainer.classList.add("hidden");
                        if (predDropzonePrompt) predDropzonePrompt.classList.remove("hidden");
                        if (predInputFile) predInputFile.value = "";
                        predFotoPath.value = "";
                        if (predDetectionSummary) predDetectionSummary.classList.add("hidden");
                        triggerToast('Target warga diganti. Foto & hasil analisis sebelumnya direset untuk mencegah pengujian antar rumah yang berbeda.', 'warning');
                    } else {
                        triggerToast('Target warga dipilih: ' + (opt.getAttribute('data-nama') || '') + '. Silakan unggah foto fisik hunian.');
                    }
                }
            });
        }

        // Unggah Foto & Eksekusi Deteksi Komputer Vision AI
        const predInputFile = document.getElementById('pred-input-file');
        const predDropzonePrompt = document.getElementById('pred-dropzone-prompt');
        const predPreviewContainer = document.getElementById('pred-preview-container');
        const predPreviewImg = document.getElementById('pred-preview-img');
        const predScanOverlay = document.getElementById('pred-scan-overlay');
        const btnReselectPhoto = document.getElementById('btn-reselect-photo');
        const btnUseSamplePhoto = document.getElementById('btn-use-sample-photo');
        const predDetectionSummary = document.getElementById('pred-detection-summary');
        const predDetectionText = document.getElementById('pred-detection-text');
        const predFotoPath = document.getElementById('pred-foto-path');

        function compressAdminImage(fileOrBlob, maxDim = 1024, quality = 0.82) {
            return new Promise((resolve) => {
                if (!fileOrBlob || (fileOrBlob.type && !fileOrBlob.type.startsWith('image/'))) {
                    resolve(fileOrBlob);
                    return;
                }
                const img = new Image();
                const url = URL.createObjectURL(fileOrBlob);
                img.onload = () => {
                    URL.revokeObjectURL(url);
                    let w = img.naturalWidth || img.width;
                    let h = img.naturalHeight || img.height;
                    if (w > maxDim || h > maxDim) {
                        if (w >= h) {
                            h = Math.round((h * maxDim) / w);
                            w = maxDim;
                        } else {
                            w = Math.round((w * maxDim) / h);
                            h = maxDim;
                        }
                    }
                    const canvas = document.createElement('canvas');
                    canvas.width = Math.max(1, w);
                    canvas.height = Math.max(1, h);
                    canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
                    canvas.toBlob((blob) => resolve(blob || fileOrBlob), 'image/jpeg', quality);
                };
                img.onerror = () => {
                    URL.revokeObjectURL(url);
                    resolve(fileOrBlob);
                };
                img.src = url;
            });
        }

        async function processPhotoDetection(fileOrBlob, filename = 'foto_rumah.jpg') {
            if (!fileOrBlob) return;

            // Tampilkan preview lokal
            const reader = new FileReader();
            reader.onload = (e) => {
                predPreviewImg.src = e.target.result;
                predDropzonePrompt.classList.add('hidden');
                predPreviewContainer.classList.remove('hidden');
                predScanOverlay.classList.remove('hidden');
            };
            reader.readAsDataURL(fileOrBlob);

            const compressedBlob = await compressAdminImage(fileOrBlob, 1024, 0.82);
            const visionMode = document.getElementById('pred-vision-mode')?.value || 'auto';
            const formData = new FormData();
            formData.append('foto', compressedBlob, filename.replace(/\.[^.]+$/, '') + '.jpg');
            formData.append('vision_mode', visionMode);

            try {
                const response = await fetch('/admin/prediksi/detect', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                    }
                });

                const res = await response.json();
                if (!response.ok || !res.success || res.is_house === false || res.different_house_detected === true) {
                    if (predPreviewImg) predPreviewImg.src = "";
                    if (predPreviewContainer) predPreviewContainer.classList.add("hidden");
                    if (predDropzonePrompt) predDropzonePrompt.classList.remove("hidden");
                    if (predInputFile) predInputFile.value = "";
                    if (predFotoPath) predFotoPath.value = "";

                    const isDiff = res.different_house_detected === true;
                    const failMsg = res.validation_message || res.message || (isDiff
                        ? "Terdeteksi foto dari rumah yang berbeda! Satu sesi asesmen prediksi hanya diperuntukkan untuk 1 objek rumah yang sama."
                        : "Citra yang diunggah tidak terdeteksi sebagai foto fisik rumah warga. Harap unggah foto fisik bangunan yang valid!");

                    if (window.alertModal) {
                        await window.alertModal({
                            title: isDiff ? "Peringatan: Terdeteksi Rumah Berbeda!" : "Peringatan: Bukan Foto Fisik Rumah!",
                            message: failMsg,
                            type: "danger",
                            okText: "Paham, Unggah Ulang"
                        });
                    }
                    throw new Error(failMsg);
                }

                if (predFotoPath) predFotoPath.value = res.foto_path;

                const det = res.detection;
                if (det) {
                    const itemDinding = det.dinding || det.depan;
                    const itemLantai = det.lantai || det.samping_kiri;
                    const itemRuang = det.ruang_tamu || det.samping_kanan;
                    const itemListrik = det.listrik || det.belakang;

                    if (itemDinding) {
                        if (valX1) valX1.value = itemDinding.bobot;
                        const badge = document.getElementById('badge-ai-dinding');
                        if (badge) {
                            badge.textContent = `Terdeteksi (${Math.round(itemDinding.confidence)}%)`;
                            badge.className = 'text-[10px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded';
                        }
                        const valDiv = document.getElementById('val-ai-dinding');
                        if (valDiv) {
                            valDiv.innerHTML = `<span class="font-semibold text-slate-900">${itemDinding.label}</span><span class="font-mono text-xs font-bold text-blue-600 shrink-0">+${itemDinding.bobot} Poin</span>`;
                            valDiv.className = 'p-2.5 rounded-lg bg-white border border-slate-200 text-xs flex items-center justify-between shadow-xs';
                        }
                        const desc = document.getElementById('desc-ai-dinding');
                        if (desc) desc.textContent = itemDinding.keterangan || 'Kondisi fasad tampak depan hunian.';
                    }

                    if (itemLantai) {
                        if (valX2) valX2.value = itemLantai.bobot;
                        const badge = document.getElementById('badge-ai-lantai');
                        if (badge) {
                            badge.textContent = `Terdeteksi (${Math.round(itemLantai.confidence)}%)`;
                            badge.className = 'text-[10px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded';
                        }
                        const valDiv = document.getElementById('val-ai-lantai');
                        if (valDiv) {
                            valDiv.innerHTML = `<span class="font-semibold text-slate-900">${itemLantai.label}</span><span class="font-mono text-xs font-bold text-blue-600 shrink-0">+${itemLantai.bobot} Poin</span>`;
                            valDiv.className = 'p-2.5 rounded-lg bg-white border border-slate-200 text-xs flex items-center justify-between shadow-xs';
                        }
                        const desc = document.getElementById('desc-ai-lantai');
                        if (desc) desc.textContent = itemLantai.keterangan || 'Kondisi penutupan dinding samping kiri.';
                    }

                    if (itemRuang) {
                        if (valX3) valX3.value = itemRuang.bobot;
                        const badge = document.getElementById('badge-ai-ruang');
                        if (badge) {
                            badge.textContent = `Terdeteksi (${Math.round(itemRuang.confidence)}%)`;
                            badge.className = 'text-[10px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded';
                        }
                        const valDiv = document.getElementById('val-ai-ruang');
                        if (valDiv) {
                            valDiv.innerHTML = `<span class="font-semibold text-slate-900">${itemRuang.label}</span><span class="font-mono text-xs font-bold text-blue-600 shrink-0">+${itemRuang.bobot} Poin</span>`;
                            valDiv.className = 'p-2.5 rounded-lg bg-white border border-slate-200 text-xs flex items-center justify-between shadow-xs';
                        }
                        const desc = document.getElementById('desc-ai-ruang');
                        if (desc) desc.textContent = itemRuang.keterangan || 'Kondisi struktur dinding samping kanan.';
                    }

                    if (itemListrik) {
                        if (valX4) valX4.value = itemListrik.bobot;
                        const badge = document.getElementById('badge-ai-listrik');
                        if (badge) {
                            badge.textContent = `Terdeteksi (${Math.round(itemListrik.confidence)}%)`;
                            badge.className = 'text-[10px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded';
                        }
                        const valDiv = document.getElementById('val-ai-listrik');
                        if (valDiv) {
                            valDiv.innerHTML = `<span class="font-semibold text-slate-900">${itemListrik.label}</span><span class="font-mono text-xs font-bold text-blue-600 shrink-0">+${itemListrik.bobot} Poin</span>`;
                            valDiv.className = 'p-2.5 rounded-lg bg-white border border-slate-200 text-xs flex items-center justify-between shadow-xs';
                        }
                        const desc = document.getElementById('desc-ai-listrik');
                        if (desc) desc.textContent = itemListrik.keterangan || 'Kondisi penutupan dinding belakang hunian.';
                    }

                    if (predDetectionSummary && predDetectionText) {
                        const usedEngine = res.vision_model || det.vision_engine || 'Model 1 Vision';
                        const usedBadge = document.getElementById('pred-vision-used-badge');
                        if (usedBadge) usedBadge.textContent = usedEngine;
                        predDetectionText.textContent = det.summary || 'Deteksi citra selesai: Semua 4 indikator fisik hunian telah terisi otomatis.';
                        predDetectionSummary.classList.remove('hidden');
                    }
                }

                // Kalkulasi regresi linear OLS menggunakan model aktif hasil training
                calculatePrediction();
                triggerToast('✓ Pemindaian foto selesai: Semua 4 indikator fisik berhasil terisi otomatis!');

            } catch (err) {
                triggerToast('Gagal memproses citra: ' + err.message);
            } finally {
                predScanOverlay.classList.add('hidden');
            }
        }

        if (predInputFile) {
            predInputFile.addEventListener('change', (e) => {
                if (e.target.files && e.target.files[0]) {
                    processPhotoDetection(e.target.files[0], e.target.files[0].name);
                }
            });
        }

        if (btnReselectPhoto) {
            btnReselectPhoto.addEventListener('click', (e) => {
                e.stopPropagation();
                if (predInputFile) predInputFile.click();
            });
        }

        if (btnUseSamplePhoto) {
            btnUseSamplePhoto.addEventListener('click', async () => {
                try {
                    triggerToast('Memuat berkas contoh foto fisik rumah...');
                    const sampleUrl = '{{ asset("datasets/contoh_foto_rumah_survei.jpg") }}';
                    const response = await fetch(sampleUrl);
                    const blob = await response.blob();
                    processPhotoDetection(blob, 'contoh_foto_rumah_survei.jpg');
                } catch (e) {
                    triggerToast('Gagal memuat contoh foto: ' + e.message);
                }
            });
        }

        // Simpan Prediksi AI ke Database
        const btnSavePrediction = document.getElementById('btn-save-prediction');
        const btnSavePredictionText = document.getElementById('btn-save-prediction-text');

        if (btnSavePrediction) {
            btnSavePrediction.addEventListener('click', async () => {
                if (!valX1 || valX1.value === "" || !predFotoPath || !predFotoPath.value) {
                    triggerToast('Silakan unggah foto fisik hunian terlebih dahulu. Indikator dan skor dianalisis otomatis dari foto.');
                    return;
                }

                const d = valX1.value;
                const l = valX2.value;
                const r = valX3.value;
                const e = valX4.value;
                const nama = document.getElementById('pred-nama-warga')?.value || 'Warga Terdata';
                const rumahId = document.getElementById('pred-select-warga')?.value || null;
                const fotoPath = predFotoPath.value;
                const catatan = document.getElementById('pred-detection-text')?.textContent || '';

                btnSavePrediction.disabled = true;
                if (btnSavePredictionText) btnSavePredictionText.textContent = 'Menyimpan Prediksi...';

                try {
                    const response = await fetch('/admin/prediksi/execute', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            x1_dinding: d,
                            x2_lantai: l,
                            x3_ruang_tamu: r,
                            x4_listrik: e,
                            nama_warga: nama,
                            rumah_id: rumahId,
                            foto_analisa: fotoPath,
                            catatan_analisa: catatan
                        })
                    });

                    const res = await response.json();
                    if (!response.ok || !res.success) {
                        throw new Error(res.message || 'Gagal menyimpan hasil prediksi.');
                    }

                    triggerToast('✓ ' + res.message);

                    // Tambahkan ke baris atas tabel riwayat prediksi
                    const tablePrediksiHistory = document.getElementById('table-prediksi-history');
                    const counterPrediksi = document.getElementById('counter-prediksi-total');
                    if (tablePrediksiHistory && res.data) {
                        const emptyTr = tablePrediksiHistory.querySelector('td[colspan]');
                        if (emptyTr) emptyTr.closest('tr').remove();

                        const p = res.data;
                        const tr = document.createElement('tr');
                        tr.className = 'hover:bg-slate-50/60 transition-colors bg-emerald-50/20';
                        tr.innerHTML = `
                            <td class="py-3 px-3 font-mono font-semibold text-slate-900">#${p.id_prediksi}</td>
                            <td class="py-3 px-3 text-slate-500">${p.tgl_analisa}</td>
                            <td class="py-3 px-3">
                                <div class="flex items-center gap-2">
                                    ${p.foto_url ? `<img src="${p.foto_url}" alt="Foto" class="h-8 w-8 rounded-lg object-cover border border-slate-200">` : `<div class="h-8 w-8 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-[10px] text-slate-400 font-mono">FOTO</div>`}
                                    <div>
                                        <div class="font-medium text-slate-900">${p.nama_warga}</div>
                                        <div class="text-[10px] text-slate-400">Model: #${res.model ? res.model.id_model : '101'}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-3 font-mono text-slate-700">
                                <span class="inline-block bg-slate-100 px-1.5 py-0.5 rounded text-[10px]">Depan:${Math.round(p.x1_depan ?? p.x1_dinding)}</span>
                                <span class="inline-block bg-slate-100 px-1.5 py-0.5 rounded text-[10px]">Kiri:${Math.round(p.x2_samping_kiri ?? p.x2_lantai)}</span>
                                <span class="inline-block bg-slate-100 px-1.5 py-0.5 rounded text-[10px]">Kanan:${Math.round(p.x3_samping_kanan ?? p.x3_ruang_tamu)}</span>
                                <span class="inline-block bg-slate-100 px-1.5 py-0.5 rounded text-[10px]">Belakang:${Math.round(p.x4_belakang ?? p.x4_listrik)}</span>
                            </td>
                            <td class="py-3 px-3 font-mono font-bold text-base ${p.total_skor >= 75 ? 'text-rose-600' : (p.total_skor >= 50 ? 'text-amber-600' : (p.total_skor >= 25 ? 'text-blue-600' : 'text-emerald-600'))}">
                                ${Math.round(p.total_skor)}
                            </td>
                            <td class="py-3 px-3">
                                <div class="font-medium text-slate-800">${p.rekomendasi_program}</div>
                                <span class="inline-block text-[10px] font-semibold ${p.status_kelayakan.includes('Layak') ? 'text-emerald-600' : 'text-slate-500'}">
                                    - ${p.status_kelayakan}
                                </span>
                            </td>
                        `;
                        tablePrediksiHistory.insertBefore(tr, tablePrediksiHistory.firstChild);

                        if (counterPrediksi) {
                            const curTotal = parseInt(counterPrediksi.textContent) || 0;
                            counterPrediksi.textContent = (curTotal + 1) + ' Prediksi';
                        }
                    }

                } catch (err) {
                    triggerToast('Gagal menyimpan: ' + err.message);
                } finally {
                    btnSavePrediction.disabled = false;
                    if (btnSavePredictionText) btnSavePredictionText.textContent = 'Simpan Prediksi ke Database';
                }
            });
        }

        // Inisialisasi perhitungan awal
        calculatePrediction();

        // Toast Helper
        const toast = document.getElementById('admin-toast');
        const toastText = document.getElementById('admin-toast-text');

        function triggerToast(message) {
            if (toast && toastText) {
                toastText.textContent = message;
                toast.classList.remove('translate-y-24', 'opacity-0');
                setTimeout(() => toast.classList.add('translate-y-24', 'opacity-0'), 2500);
            }
        }

        // ==============================================================
        // USE CASE 1 & 2: MANAJEMEN DATA RUMAH WARGA (CRUD, MODAL, CETAK BA, DETAIL)
        // ==============================================================
        const modalDetailWarga = document.getElementById('modal-detail-warga');
        const btnCloseModalDetailWarga = document.getElementById('btn-close-modal-detail-warga');
        const btnCloseDetailFooter = document.getElementById('btn-close-detail-footer');
        const btnDetailKeBa = document.getElementById('btn-detail-ke-ba');
        const btnDetailKeEdit = document.getElementById('btn-detail-ke-edit');

        function openModalDetailWarga() {
            if (modalDetailWarga) {
                modalDetailWarga.classList.remove('hidden');
                modalDetailWarga.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }
        }

        function closeModalDetailWarga() {
            if (modalDetailWarga) {
                modalDetailWarga.classList.add('hidden');
                modalDetailWarga.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }
        }

        if (btnCloseModalDetailWarga) btnCloseModalDetailWarga.addEventListener('click', closeModalDetailWarga);
        if (btnCloseDetailFooter) btnCloseDetailFooter.addEventListener('click', closeModalDetailWarga);
        if (modalDetailWarga) {
            modalDetailWarga.addEventListener('click', (e) => {
                if (e.target === modalDetailWarga) closeModalDetailWarga();
            });
        }

        if (btnDetailKeBa) {
            btnDetailKeBa.addEventListener('click', () => {
                const id = btnDetailKeBa.getAttribute('data-id');
                closeModalDetailWarga();
                if (id) {
                    const trg = document.querySelector(`.btn-detail-warga[data-id="${id}"]`);
                    if (trg) trg.click();
                }
            });
        }

        if (btnDetailKeEdit) {
            btnDetailKeEdit.addEventListener('click', () => {
                const id = btnDetailKeEdit.getAttribute('data-id');
                closeModalDetailWarga();
                if (id) {
                    const trg = document.querySelector(`.btn-edit-warga-modal[data-id="${id}"]`);
                    if (trg) trg.click();
                }
            });
        }

        const modalEditWarga = document.getElementById('modal-edit-warga');
        const btnCloseModalEditWarga = document.getElementById('btn-close-modal-edit-warga');
        const btnCancelModalEditWarga = document.getElementById('btn-cancel-modal-edit-warga');
        const formEditWarga = document.getElementById('form-edit-warga');

        const modalCetakBa = document.getElementById('modal-cetak-ba');
        const btnCloseModalBa = document.getElementById('btn-close-modal-ba');
        const btnCancelModalBa = document.getElementById('btn-cancel-modal-ba');
        const btnPrintAction = document.getElementById('btn-print-action');

        function openModalEditWarga() {
            if (modalEditWarga) {
                modalEditWarga.classList.remove('hidden');
                modalEditWarga.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }
        }

        function closeModalEditWarga() {
            if (modalEditWarga) {
                modalEditWarga.classList.add('hidden');
                modalEditWarga.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }
        }

        function openModalBa() {
            if (modalCetakBa) {
                modalCetakBa.classList.remove('hidden');
                modalCetakBa.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }
        }

        function closeModalBa() {
            if (modalCetakBa) {
                modalCetakBa.classList.add('hidden');
                modalCetakBa.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }
        }

        if (btnCloseModalEditWarga) btnCloseModalEditWarga.addEventListener('click', closeModalEditWarga);
        if (btnCancelModalEditWarga) btnCancelModalEditWarga.addEventListener('click', closeModalEditWarga);
        if (modalEditWarga) {
            modalEditWarga.addEventListener('click', (e) => {
                if (e.target === modalEditWarga) closeModalEditWarga();
            });
        }

        if (btnCloseModalBa) btnCloseModalBa.addEventListener('click', closeModalBa);
        if (btnCancelModalBa) btnCancelModalBa.addEventListener('click', closeModalBa);
        if (modalCetakBa) {
            modalCetakBa.addEventListener('click', (e) => {
                if (e.target === modalCetakBa) closeModalBa();
            });
        }
        if (btnPrintAction) {
            btnPrintAction.addEventListener('click', () => {
                window.print();
            });
        }

        // Delegasi Klik untuk Data Warga: Detail Profil, Edit, Detail Cetak BA, Hapus
        document.addEventListener('click', async (e) => {
            // 0. LIHAT DETAIL PROFIL WARGA
            const btnLihatDetail = e.target.closest('.btn-lihat-detail-warga');
            if (btnLihatDetail) {
                const id = btnLihatDetail.getAttribute('data-id') || '-';
                const nama = btnLihatDetail.getAttribute('data-nama') || '-';
                const nik = btnLihatDetail.getAttribute('data-nik') || '-';
                const noKk = btnLihatDetail.getAttribute('data-no-kk') || '-';
                const lingkungan = btnLihatDetail.getAttribute('data-lingkungan') || '-';
                const jiwa = btnLihatDetail.getAttribute('data-jiwa') || '4';
                const dinding = btnLihatDetail.getAttribute('data-dinding') || '-';
                const lantai = btnLihatDetail.getAttribute('data-lantai') || '-';
                const ruang = btnLihatDetail.getAttribute('data-ruang') || '-';
                const listrik = btnLihatDetail.getAttribute('data-listrik') || '-';
                const skor = btnLihatDetail.getAttribute('data-skor') || '0';
                const rekomendasi = btnLihatDetail.getAttribute('data-rekomendasi') || '-';
                const status = btnLihatDetail.getAttribute('data-status') || 'Prioritas Hasil Survei';
                const catatan = btnLihatDetail.getAttribute('data-catatan') || 'Tidak ada catatan khusus verifikator lapangan.';
                const ktp = btnLihatDetail.getAttribute('data-ktp');

                const subhead = document.getElementById('detail-warga-subhead');
                if (subhead) subhead.textContent = `ID #${id} - ${nama}`;

                const elNama = document.getElementById('detail-warga-nama');
                if (elNama) elNama.textContent = nama;
                const elNik = document.getElementById('detail-warga-nik');
                if (elNik) elNik.textContent = nik;
                const elNoKk = document.getElementById('detail-warga-no-kk');
                if (elNoKk) elNoKk.textContent = noKk && noKk !== '' ? noKk : '-';
                const elLing = document.getElementById('detail-warga-lingkungan');
                if (elLing) elLing.textContent = lingkungan;
                const elRtRw = document.getElementById('detail-warga-rt-rw');
                if (elRtRw) {
                    const rtRwVal = btnLihatDetail.getAttribute('data-rt-rw') || 'RT 01 / RW 01';
                    elRtRw.textContent = rtRwVal;
                }
                const elJiwa = document.getElementById('detail-warga-jiwa');
                if (elJiwa) elJiwa.textContent = jiwa + ' Jiwa';
                const elStatus = document.getElementById('detail-warga-status');
                if (elStatus) elStatus.textContent = status;

                const elDinding = document.getElementById('detail-warga-dinding');
                if (elDinding) elDinding.textContent = dinding;
                const elLantai = document.getElementById('detail-warga-lantai');
                if (elLantai) elLantai.textContent = lantai;
                const elRuang = document.getElementById('detail-warga-ruang');
                if (elRuang) elRuang.textContent = ruang;
                const elListrik = document.getElementById('detail-warga-listrik');
                if (elListrik) elListrik.textContent = listrik;

                const elSkor = document.getElementById('detail-warga-skor');
                if (elSkor) elSkor.textContent = skor + ' / 100';
                const elRekom = document.getElementById('detail-warga-rekomendasi');
                if (elRekom) elRekom.textContent = rekomendasi;
                const elCatatan = document.getElementById('detail-warga-catatan');
                if (elCatatan) elCatatan.textContent = catatan && catatan.trim() !== '' ? catatan : 'Tidak ada catatan khusus verifikator lapangan.';

                const ktpImg = document.getElementById('detail-ktp-img');
                const ktpEmpty = document.getElementById('detail-ktp-empty');
                const ktpLink = document.getElementById('detail-ktp-link');
                if (ktp && ktp.trim() !== '') {
                    if (ktpImg) {
                        ktpImg.src = ktp;
                        ktpImg.classList.remove('hidden');
                    }
                    if (ktpEmpty) ktpEmpty.classList.add('hidden');
                    if (ktpLink) {
                        ktpLink.href = ktp;
                        ktpLink.classList.remove('hidden');
                    }
                } else {
                    if (ktpImg) {
                        ktpImg.src = '';
                        ktpImg.classList.add('hidden');
                    }
                    if (ktpEmpty) ktpEmpty.classList.remove('hidden');
                    if (ktpLink) {
                        ktpLink.href = '#';
                        ktpLink.classList.add('hidden');
                    }
                }

                if (btnDetailKeBa) btnDetailKeBa.setAttribute('data-id', id);
                if (btnDetailKeEdit) btnDetailKeEdit.setAttribute('data-id', id);

                // Populate BERKAS RESMI WAJIB (KK, Tanah, 4 Sisi Foto)
                const kkUrl = btnLihatDetail.getAttribute('data-kk') || '';
                const tanahUrl = btnLihatDetail.getAttribute('data-tanah') || '';
                const sisiItems = [
                    { label: 'Depan', url: btnLihatDetail.getAttribute('data-foto-depan') || '' },
                    { label: 'Samping Kiri', url: btnLihatDetail.getAttribute('data-foto-kiri') || '' },
                    { label: 'Samping Kanan', url: btnLihatDetail.getAttribute('data-foto-kanan') || '' },
                    { label: 'Belakang', url: btnLihatDetail.getAttribute('data-foto-belakang') || '' }
                ];

                const elKkStatus = document.getElementById('detail-doc-kk-status');
                const elKkLink = document.getElementById('detail-doc-kk-link');
                if (elKkStatus && elKkLink) {
                    if (kkUrl) {
                        elKkStatus.textContent = 'Terlampir (Terverifikasi)';
                        elKkStatus.className = 'text-[11px] font-semibold text-emerald-700 mt-0.5';
                        elKkLink.href = kkUrl;
                        elKkLink.classList.remove('hidden');
                    } else {
                        elKkStatus.textContent = 'Belum diunggah';
                        elKkStatus.className = 'text-[11px] font-semibold text-slate-400 mt-0.5';
                        elKkLink.classList.add('hidden');
                    }
                }

                const elTanahStatus = document.getElementById('detail-doc-tanah-status');
                const elTanahLink = document.getElementById('detail-doc-tanah-link');
                if (elTanahStatus && elTanahLink) {
                    if (tanahUrl) {
                        elTanahStatus.textContent = 'Terlampir (SHM/Girik/SKPT)';
                        elTanahStatus.className = 'text-[11px] font-semibold text-emerald-700 mt-0.5';
                        elTanahLink.href = tanahUrl;
                        elTanahLink.classList.remove('hidden');
                    } else {
                        elTanahStatus.textContent = 'Belum diunggah';
                        elTanahStatus.className = 'text-[11px] font-semibold text-slate-400 mt-0.5';
                        elTanahLink.classList.add('hidden');
                    }
                }

                const wrap4Sisi = document.getElementById('detail-doc-4sisi-wrap');
                if (wrap4Sisi) {
                    wrap4Sisi.innerHTML = '';
                    sisiItems.forEach(s => {
                        const card = document.createElement('div');
                        card.className = 'rounded-lg border border-slate-200 bg-slate-50 p-1.5 text-center';
                        if (s.url) {
                            card.innerHTML = `<a href="${s.url}" target="_blank" class="block group"><img src="${s.url}" alt="${s.label}" class="h-16 w-full rounded object-cover border border-slate-200 group-hover:opacity-90"><span class="block text-[9px] font-semibold text-emerald-700 mt-1">${s.label}</span></a>`;
                        } else {
                            card.innerHTML = `<div class="h-16 w-full rounded bg-slate-100 border border-dashed border-slate-300 flex items-center justify-center text-[9px] text-slate-400">Kosong</div><span class="block text-[9px] font-medium text-slate-500 mt-1">${s.label}</span>`;
                        }
                        wrap4Sisi.appendChild(card);
                    });
                }

                const doneCnt = (ktp ? 1 : 0) + (kkUrl ? 1 : 0) + (tanahUrl ? 1 : 0) + (sisiItems.every(x => !!x.url) ? 1 : 0);
                const elBerkasSum = document.getElementById('detail-berkas-summary');
                if (elBerkasSum) {
                    elBerkasSum.textContent = `${doneCnt} / 4 Berkas`;
                    elBerkasSum.className = doneCnt === 4
                        ? 'rounded px-2 py-0.5 text-[10px] font-mono font-bold bg-emerald-100 text-emerald-800'
                        : 'rounded px-2 py-0.5 text-[10px] font-mono font-bold bg-amber-100 text-amber-800';
                }

                openModalDetailWarga();
            }
            // 1. EDIT DATA WARGA
            const btnEdit = e.target.closest('.btn-edit-warga-modal');
            if (btnEdit) {
                const id = btnEdit.getAttribute('data-id');
                if (!id) return;

                btnEdit.disabled = true;
                try {
                    const response = await fetch(`/admin/data-rumah/${id}`, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    const res = await response.json();
                    if (!response.ok || !res.success) {
                        throw new Error(res.message || 'Gagal mengambil data warga.');
                    }

                    const d = res.data;
                    document.getElementById('edit-warga-id').value = d.id;
                    document.getElementById('edit-warga-subhead').textContent = `ID #${d.id} - ${d.nama}`;
                    document.getElementById('edit-input-nama').value = d.nama;
                    document.getElementById('edit-input-nik').value = d.nik;
                    document.getElementById('edit-input-no-kk').value = d.no_kk || '';
                    document.getElementById('edit-input-lingkungan').value = d.lingkungan;
                    if (document.getElementById('edit-input-rt')) {
                        document.getElementById('edit-input-rt').value = d.rt ? String(d.rt).padStart(2, '0') : '01';
                    }
                    if (document.getElementById('edit-input-rw')) {
                        document.getElementById('edit-input-rw').value = d.rw ? String(d.rw).padStart(2, '0') : '01';
                    }
                    document.getElementById('edit-input-jumlah-jiwa').value = d.jumlah_jiwa || 4;
                    document.getElementById('edit-input-dinding').value = d.dinding_bobot !== undefined ? d.dinding_bobot : 30;
                    document.getElementById('edit-input-lantai').value = d.lantai_bobot !== undefined ? d.lantai_bobot : 30;
                    document.getElementById('edit-input-ruang-tamu').value = d.ruang_tamu_bobot !== undefined ? d.ruang_tamu_bobot : 25;
                    document.getElementById('edit-input-listrik').value = d.listrik_bobot !== undefined ? d.listrik_bobot : 15;
                    document.getElementById('edit-input-catatan').value = d.catatan || '';

                    const previewImg = document.getElementById('preview-img-edit-ktp');
                    const noKtpText = document.getElementById('no-ktp-edit-text');
                    const inputKtpEdit = document.getElementById('input-foto-ktp-edit');
                    if (inputKtpEdit) inputKtpEdit.value = '';
                    if (d.foto_ktp_url) {
                        if (previewImg) {
                            previewImg.src = d.foto_ktp_url;
                            previewImg.classList.remove('hidden');
                        }
                        if (noKtpText) noKtpText.classList.add('hidden');
                    } else {
                        if (previewImg) {
                            previewImg.src = '';
                            previewImg.classList.add('hidden');
                        }
                        if (noKtpText) noKtpText.classList.remove('hidden');
                    }

                    const docStatusFields = [
                        { id: 'edit-status-kk', url: d.foto_kk_url, okText: 'Terunggah' },
                        { id: 'edit-status-tanah', url: d.dokumen_tanah_url, okText: 'Terunggah' },
                        { id: 'edit-status-foto-depan', url: d.foto_depan_url, okText: 'Ada' },
                        { id: 'edit-status-foto-kiri', url: d.foto_samping_kiri_url, okText: 'Ada' },
                        { id: 'edit-status-foto-kanan', url: d.foto_samping_kanan_url, okText: 'Ada' },
                        { id: 'edit-status-foto-belakang', url: d.foto_belakang_url, okText: 'Ada' }
                    ];
                    docStatusFields.forEach(item => {
                        const el = document.getElementById(item.id);
                        if (!el) return;
                        if (item.url) {
                            el.innerHTML = `<a href="${item.url}" target="_blank" class="text-emerald-700 font-semibold underline">${item.okText}</a>`;
                        } else {
                            el.textContent = 'Belum ada';
                            el.className = 'text-[9px] font-mono text-slate-400';
                        }
                    });

                    openModalEditWarga();
                } catch (err) {
                    triggerToast('Gagal memuat data: ' + err.message);
                } finally {
                    btnEdit.disabled = false;
                }
            }

            // 2. CETAK BERITA ACARA
            const btnDetailBa = e.target.closest('.btn-detail-warga');
            if (btnDetailBa) {
                const nama = btnDetailBa.getAttribute('data-nama') || '-';
                const nik = btnDetailBa.getAttribute('data-nik') || '-';
                const lingkungan = btnDetailBa.getAttribute('data-lingkungan') || '-';
                const jiwa = btnDetailBa.getAttribute('data-jiwa') || '-';
                const dinding = btnDetailBa.getAttribute('data-dinding') || '-';
                const lantai = btnDetailBa.getAttribute('data-lantai') || '-';
                const ruang = btnDetailBa.getAttribute('data-ruang') || '-';
                const listrik = btnDetailBa.getAttribute('data-listrik') || '-';
                const skor = btnDetailBa.getAttribute('data-skor') || '0';
                const rekomendasi = btnDetailBa.getAttribute('data-rekomendasi') || '-';

                document.getElementById('ba-nama').textContent = nama;
                document.getElementById('ba-nik').textContent = nik;
                const rtRwBa = btnDetailBa.getAttribute('data-rt-rw') || '';
                const baLingkFull = rtRwBa ? `Lingkungan ${lingkungan} (${rtRwBa})` : lingkungan;
                document.getElementById('ba-lingkungan').textContent = baLingkFull;
                document.getElementById('ba-jiwa').textContent = jiwa + ' Jiwa';
                document.getElementById('ba-dinding').textContent = dinding;
                document.getElementById('ba-lantai').textContent = lantai;
                document.getElementById('ba-ruang').textContent = ruang;
                document.getElementById('ba-listrik').textContent = listrik;
                document.getElementById('ba-skor').textContent = skor + ' / 100';
                document.getElementById('ba-rekomendasi').textContent = rekomendasi;

                const ktp = btnDetailBa.getAttribute('data-ktp');
                const cellKtp = document.getElementById('ba-ktp-cell');
                if (cellKtp) {
                    if (ktp) {
                        cellKtp.innerHTML = `<img src="${ktp}" alt="KTP" class="h-16 w-auto rounded border border-slate-300 object-contain shadow-2xs">`;
                    } else {
                        cellKtp.innerHTML = `<span class="text-slate-400 italic">Tidak terlampir</span>`;
                    }
                }

                openModalBa();
            }

            // 3. HAPUS DATA WARGA VIA AJAX
            const btnDelete = e.target.closest('.btn-delete-warga');
            if (btnDelete) {
                const id = btnDelete.getAttribute('data-id');
                const nama = btnDelete.getAttribute('data-nama') || 'warga ini';
                if (!id) return;

                const confirmed = await window.confirmModal({
                    title: 'Hapus Data Survei Warga',
                    message: `Apakah Anda yakin ingin menghapus data survei warga ${nama}? Data akan dihapus permanen dari sistem.`,
                    type: 'danger',
                    confirmText: 'Ya, Hapus Data',
                    cancelText: 'Batal'
                });
                if (!confirmed) return;

                btnDelete.disabled = true;
                try {
                    const response = await fetch(`/admin/data-rumah/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                        }
                    });

                    const res = await response.json();
                    if (!response.ok || !res.success) {
                        throw new Error(res.message || 'Gagal menghapus data warga.');
                    }

                    const row = btnDelete.closest('tr');
                    if (row) {
                        row.style.opacity = '0';
                        row.style.transition = 'opacity 0.3s ease';
                        setTimeout(() => row.remove(), 300);
                    }

                    triggerToast('✓ ' + res.message);
                } catch (err) {
                    triggerToast('Gagal: ' + err.message);
                    btnDelete.disabled = false;
                }
            }
        });

        // Submit Form Edit Warga via AJAX
        if (formEditWarga) {
            formEditWarga.addEventListener('submit', async (e) => {
                e.preventDefault();
                const id = document.getElementById('edit-warga-id')?.value;
                if (!id) return;

                const btnSubmit = document.getElementById('btn-submit-edit-warga');
                btnSubmit.disabled = true;
                btnSubmit.textContent = 'Menyimpan...';

                const formData = new FormData(formEditWarga);
                formData.append('_method', 'PUT');

                try {
                    const response = await fetch(`/admin/data-rumah/${id}`, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                        },
                        body: formData
                    });

                    const res = await response.json();
                    if (!response.ok || !res.success) {
                        throw new Error(res.message || 'Gagal memperbarui data warga.');
                    }

                    closeModalEditWarga();
                    triggerToast('✓ ' + res.message);
                    window.location.hash = '#warga';
                    setTimeout(() => window.location.reload(), 800);
                } catch (err) {
                    triggerToast('Gagal: ' + err.message);
                } finally {
                    btnSubmit.disabled = false;
                    btnSubmit.textContent = 'Simpan Perubahan';
                }
            });
        }

        // ==============================================================
        // CONTROLLER STUDIO PELATIHAN MODEL OLS (MULTI-FORMAT DATASET)
        // ==============================================================
        const formatRadios = document.querySelectorAll('.dataset-format-radio');
        const uploadContainer = document.getElementById('container-upload-file');
        const labelFormatInfo = document.getElementById('label-format-info');
        const fileInput = document.getElementById('input-dataset-file');
        const dropzonePrompt = document.getElementById('dropzone-prompt');
        const dropzoneFileInfo = document.getElementById('dropzone-file-info');
        const fileNameDisplay = document.getElementById('file-name-display');
        const fileSizeDisplay = document.getElementById('file-size-display');
        const fileIconBadge = document.getElementById('file-icon-badge');
        const btnRemoveFile = document.getElementById('btn-remove-file');
        const sessionNameInput = document.getElementById('input-session-name');

        const formatConfigs = {
            database: { showUpload: false },
            gambar: {
                showUpload: true,
                label: 'Koleksi Foto (.JPG, .PNG, .WEBP) atau Arsip .ZIP',
                badge: 'IMG/ZIP',
                accept: '.jpg,.jpeg,.png,.webp,.zip,.rar,.tar,.gz'
            },
            csv: {
                showUpload: true,
                label: 'Spreadsheet .CSV / .XLSX',
                badge: 'CSV',
                accept: '.csv,.xlsx'
            }
        };

        const sampleDownloads = {
            csv: { url: '{{ asset("datasets/contoh_dataset_survei_palanro.csv") }}', text: 'Unduh Contoh Berkas .CSV' },
            gambar: { url: '{{ asset("datasets/contoh_foto_rumah_survei.jpg") }}', text: 'Unduh Contoh Foto .JPG' }
        };

        function updateFormatUI(format) {
            const cfg = formatConfigs[format] || formatConfigs.database;
            const linkSample = document.getElementById('link-download-sample');
            const textSample = document.getElementById('text-download-sample');
            const yoloConfigEl = document.getElementById('container-yolo-config');
            const olsVarsEl = document.getElementById('ols-config-vars');
            const algoCaptionEl = document.getElementById('training-algo-caption');
            const btnTextEl = document.getElementById('btn-training-text');

            if (cfg.showUpload) {
                uploadContainer.classList.remove('hidden');
                labelFormatInfo.textContent = cfg.label;
                fileInput.setAttribute('accept', cfg.accept);

                if (sampleDownloads[format]) {
                    if (linkSample) linkSample.href = sampleDownloads[format].url;
                    if (textSample) textSample.textContent = sampleDownloads[format].text;
                }
            } else {
                uploadContainer.classList.add('hidden');
                clearSelectedFile();
                if (sessionNameInput) {
                    sessionNameInput.value = 'Model-OLS-Palanro-DB-' + new Date().toISOString().slice(0,10);
                }
            }

            const isImageMode = (format === 'gambar');
            if (yoloConfigEl) yoloConfigEl.classList.toggle('hidden', !isImageMode);
            if (olsVarsEl) olsVarsEl.classList.toggle('hidden', isImageMode);

            if (format === 'gambar') {
                if (algoCaptionEl) algoCaptionEl.textContent = 'Algoritma Visual: YOLO11n-cls -> menghasilkan bobot best.pt (4 kelas Palanro vs non-rumah).';
                if (btnTextEl) btnTextEl.textContent = 'Latih YOLO11n-cls (best.pt)';
                if (sessionNameInput && (sessionNameInput.value.startsWith('Model-OLS-') || sessionNameInput.value === '')) {
                    sessionNameInput.value = 'YOLO11n-cls-Palanro-' + new Date().toISOString().slice(0,10);
                }
            } else {
                if (algoCaptionEl) algoCaptionEl.innerHTML = 'Algoritma: Estimasi matriks kuadrat terkecil OLS $\\beta = (X^T X)^{-1} X^T Y$.';
                if (btnTextEl) btnTextEl.textContent = (format === 'database') ? 'Mulai Pelatihan OLS (Database)' : 'Mulai Pelatihan OLS (.CSV)';
                if (sessionNameInput && (sessionNameInput.value.startsWith('YOLO11n-cls-') || sessionNameInput.value === '')) {
                    sessionNameInput.value = 'Model-OLS-' + new Date().toISOString().slice(0,10);
                }
            }
        }

        formatRadios.forEach(radio => {
            radio.addEventListener('change', () => {
                if (radio.checked) updateFormatUI(radio.value);
            });
        });

        function focusTrainingUpload(format = 'csv') {
            const targetRadio = document.querySelector(`.dataset-format-radio[value="${format}"]`);
            if (targetRadio) {
                targetRadio.checked = true;
                updateFormatUI(format);
            }
            const dz = document.getElementById('dropzone-dataset');
            if (dz) {
                dz.scrollIntoView({ behavior: 'smooth', block: 'center' });
                dz.classList.add('ring-2', 'ring-blue-500', 'border-blue-500');
                setTimeout(() => dz.classList.remove('ring-2', 'ring-blue-500', 'border-blue-500'), 2500);
            }
        }

        document.addEventListener('click', (e) => {
            const quickBtn = e.target.closest('.btn-quick-upload-training');
            if (quickBtn) {
                const fmt = quickBtn.getAttribute('data-format') || 'csv';
                focusTrainingUpload(fmt);
            }
        });

        function formatBytes(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
        }

        const MAX_TOTAL_BYTES = 1024 * 1024 * 1024; // Batas Maksimal 1 GB

        function handleFilesSelected(files) {
            if (!files || files.length === 0) return;

            let totalBytes = 0;
            for (let i = 0; i < files.length; i++) {
                totalBytes += files[i].size;
            }

            if (totalBytes > MAX_TOTAL_BYTES) {
                triggerToast('Ukuran berkas melebihi batas maksimal 1 GB (' + formatBytes(totalBytes) + ').');
                clearSelectedFile();
                return;
            }

            dropzonePrompt.classList.add('hidden');
            dropzoneFileInfo.classList.remove('hidden');
            dropzoneFileInfo.classList.add('flex');

            const count = files.length;
            if (count === 1) {
                const file = files[0];
                fileNameDisplay.textContent = file.name;
                const ext = file.name.split('.').pop().toLowerCase();
                const isBigZip = ['zip', 'rar', 'tar', 'gz'].includes(ext) && file.size > 50 * 1024 * 1024;
                fileSizeDisplay.textContent = formatBytes(file.size) + (isBigZip ? ' - Tips: Anda juga bisa langsung memilih file foto (.JPG) agar otomatis dioptimasi cepat (< 10 MB)' : ' - Berkas siap diunggah (Maks 1 GB)');

                if (['zip', 'rar', 'tar', 'gz'].includes(ext)) {
                    fileIconBadge.textContent = 'ZIP';
                    const radioGambar = document.querySelector('input[name="format_dataset"][value="gambar"]');
                    if (radioGambar && !radioGambar.checked) {
                        radioGambar.checked = true;
                        updateFormatUI('gambar');
                    }
                } else if (['jpg', 'jpeg', 'png', 'webp'].includes(ext)) {
                    fileIconBadge.textContent = 'IMG';
                    const radioGambar = document.querySelector('input[name="format_dataset"][value="gambar"]');
                    if (radioGambar && !radioGambar.checked) {
                        radioGambar.checked = true;
                        updateFormatUI('gambar');
                    }
                } else if (['csv', 'xlsx'].includes(ext)) {
                    fileIconBadge.textContent = 'CSV';
                    const radioCsv = document.querySelector('input[name="format_dataset"][value="csv"]');
                    if (radioCsv && !radioCsv.checked) {
                        radioCsv.checked = true;
                        updateFormatUI('csv');
                    }
                } else {
                    fileIconBadge.textContent = 'FILE';
                }

                if (sessionNameInput) {
                    const base = file.name.replace(/\.[^/.]+$/, "").replace(/[^a-zA-Z0-9_-]/g, "_");
                    const isImg = ['jpg', 'jpeg', 'png', 'webp', 'zip', 'rar', 'tar', 'gz'].includes(ext);
                    sessionNameInput.value = (isImg ? 'YOLO11n-cls-' : 'Model-OLS-') + base;
                }
            } else {
                fileNameDisplay.textContent = `${count} Berkas Terpilih`;
                fileSizeDisplay.textContent = `Total: ${formatBytes(totalBytes)} - ${count} berkas siap diunggah & diproses (Maks 1 GB)`;
                fileIconBadge.textContent = `${count}x`;

                const allAreImages = Array.from(files).every(f => {
                    const ext = f.name.split('.').pop().toLowerCase();
                    return ['jpg', 'jpeg', 'png', 'webp'].includes(ext);
                });
                if (allAreImages) {
                    const radioGambar = document.querySelector('input[name="format_dataset"][value="gambar"]');
                    if (radioGambar && !radioGambar.checked) {
                        radioGambar.checked = true;
                        updateFormatUI('gambar');
                    }
                }

                if (sessionNameInput) {
                    const fmtChecked = document.querySelector('input[name="format_dataset"]:checked')?.value || '';
                    sessionNameInput.value = (fmtChecked === 'gambar' || allAreImages ? 'YOLO11n-cls-' : 'Model-OLS-') + `Batch-${count}Files-${new Date().toISOString().slice(0,10)}`;
                }
            }
        }

        function clearSelectedFile() {
            if (fileInput) fileInput.value = '';
            dropzonePrompt.classList.remove('hidden');
            dropzoneFileInfo.classList.add('hidden');
            dropzoneFileInfo.classList.remove('flex');
        }

        if (fileInput) {
            fileInput.addEventListener('change', (e) => {
                if (e.target.files && e.target.files.length > 0) {
                    handleFilesSelected(e.target.files);
                }
            });
        }

        if (btnRemoveFile) {
            btnRemoveFile.addEventListener('click', (e) => {
                e.stopPropagation();
                clearSelectedFile();
            });
        }

        // Drag & Drop visual highlights
        const dropzone = document.getElementById('dropzone-dataset');
        if (dropzone) {
            ['dragenter', 'dragover'].forEach(eventName => {
                dropzone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    dropzone.classList.add('border-slate-900', 'bg-slate-100/60');
                });
            });
            ['dragleave', 'drop'].forEach(eventName => {
                dropzone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    dropzone.classList.remove('border-slate-900', 'bg-slate-100/60');
                });
            });
            dropzone.addEventListener('drop', (e) => {
                const dt = e.dataTransfer;
                if (dt.files && dt.files.length > 0) {
                    fileInput.files = dt.files;
                    handleFilesSelected(dt.files);
                }
            });
        }

        // Form Training Execution & Live Progress Pipeline
        const selectYoloEpochs = document.getElementById('select-yolo-epochs');

        if (selectYoloEpochs) {
            selectYoloEpochs.addEventListener('change', () => {
                selectYoloEpochs.dataset.userEdited = '1';
            });
        }

        const formTraining = document.getElementById('form-training-model');
        const liveContainer = document.getElementById('container-training-live');
        const liveProgressTitle = document.getElementById('live-step-title');
        const liveProgressPct = document.getElementById('live-progress-pct');
        const liveProgressBar = document.getElementById('live-progress-bar');
        const terminalLog = document.getElementById('training-terminal-log');
        const btnStartTraining = document.getElementById('btn-start-training');
        const btnTrainingText = document.getElementById('btn-training-text');

        function appendLog(text, colorClass = 'text-slate-300') {
            if (!terminalLog) return;
            const line = document.createElement('div');
            line.className = colorClass;
            const time = new Date().toTimeString().slice(0, 8);
            line.textContent = `[${time}] ${text}`;
            terminalLog.appendChild(line);
            terminalLog.scrollTop = terminalLog.scrollHeight;
        }

        function setStepPillLabels(isYolo = false) {
            const yoloLabels = ['1. Ingesti', '2. Partisi', '3. Augmentasi', '4. YOLO (CPU)', '5. Evaluasi', '6. best.pt'];
            const olsLabels = ['1. Ingesti', '2. Fitur', '3. Split', '4. OLS (XᵀX)', '5. Evaluasi', '6. Simpan'];
            const labels = isYolo ? yoloLabels : olsLabels;
            for (let i = 1; i <= 6; i++) {
                const pill = document.getElementById(`step-pill-${i}`);
                if (pill) {
                    const titleSpan = pill.querySelector('span:first-child');
                    if (titleSpan) titleSpan.textContent = labels[i - 1];
                }
            }
        }

        function resizeImageToCanvasBlob(file, maxDim = 640) {
            return new Promise((resolve) => {
                const img = new Image();
                const url = URL.createObjectURL(file);
                img.onload = () => {
                    URL.revokeObjectURL(url);
                    let w = img.width;
                    let h = img.height;
                    if (w > maxDim || h > maxDim) {
                        if (w > h) {
                            h = Math.round((h * maxDim) / w);
                            w = maxDim;
                        } else {
                            w = Math.round((w * maxDim) / h);
                            h = maxDim;
                        }
                    }
                    const canvas = document.createElement('canvas');
                    canvas.width = w;
                    canvas.height = h;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, w, h);
                    canvas.toBlob((blob) => {
                        if (blob) {
                            const cleanName = file.name.replace(/\.[^.]+$/, '') + '.jpg';
                            resolve(new File([blob], cleanName, { type: 'image/jpeg' }));
                        } else {
                            resolve(file);
                        }
                    }, 'image/jpeg', 0.85);
                };
                img.onerror = () => {
                    URL.revokeObjectURL(url);
                    resolve(file);
                };
                img.src = url;
            });
        }

        function setStepPill(stepIndex, status) {
            const pill = document.getElementById(`step-pill-${stepIndex}`);
            if (!pill) return;
            const statusSpan = pill.querySelector('.step-status');
            if (status === 'processing') {
                pill.className = 'py-1.5 px-2 rounded-lg border border-slate-900 bg-slate-50 text-center transition-all shadow-xs';
                if (statusSpan) {
                    statusSpan.textContent = 'Proses...';
                    statusSpan.className = 'step-status text-[9px] font-mono text-slate-900 font-semibold animate-pulse';
                }
            } else if (status === 'done') {
                pill.className = 'py-1.5 px-2 rounded-lg border border-emerald-300 bg-emerald-50/50 text-center transition-all';
                if (statusSpan) {
                    statusSpan.textContent = '✓ Selesai';
                    statusSpan.className = 'step-status text-[9px] font-mono text-emerald-700 font-semibold';
                }
            } else if (status === 'error') {
                pill.className = 'py-1.5 px-2 rounded-lg border border-rose-300 bg-rose-50 text-center transition-all';
                if (statusSpan) {
                    statusSpan.textContent = '✗ Gagal';
                    statusSpan.className = 'step-status text-[9px] font-mono text-rose-700 font-semibold';
                }
            } else {
                pill.className = 'py-1.5 px-2 rounded-lg border border-slate-200 bg-white text-center transition-all';
                if (statusSpan) {
                    statusSpan.textContent = 'Antre';
                    statusSpan.className = 'step-status text-[9px] font-mono text-slate-400';
                }
            }
        }

        if (formTraining) {
            formTraining.addEventListener('submit', async (e) => {
                e.preventDefault();

                // 1. Validasi Input Klien
                const selectedFormat = document.querySelector('input[name="format_dataset"]:checked')?.value || 'database';
                const totalWarga = parseInt(formTraining.getAttribute('data-total-warga') || '0', 10);

                if (selectedFormat === 'database' && totalWarga < 2) {
                    liveContainer.classList.remove('hidden');
                    terminalLog.innerHTML = '<div class="text-slate-500">// Konsol Log Training OLS</div>';
                    appendLog('[PERINGATAN] Data survei fisik di database masih kosong (' + totalWarga + ' sampel).', 'text-amber-400 font-bold');
                    appendLog('Minimal dibutuhkan 2 sampel. Silakan upload data training terlebih dahulu (.CSV, .ZIP, atau Koleksi Gambar).', 'text-slate-300');
                    if (window.alertModal) {
                        await window.alertModal({
                            title: 'Upload Data Training Terlebih Dahulu',
                            message: 'Belum ada data survei di database (' + totalWarga + ' data). Silakan upload data training terlebih dahulu (format .CSV, .ZIP, atau Koleksi Gambar) sebelum memulai pelatihan.',
                            type: 'warning',
                            okText: 'Upload Data Training'
                        });
                    } else {
                        triggerToast('Belum ada data. Silakan upload data training terlebih dahulu.');
                    }
                    focusTrainingUpload('csv');
                    return;
                }

                if (selectedFormat !== 'database') {
                    if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
                        if (window.alertModal) {
                            await window.alertModal({
                                title: 'Belum Ada Data Training Diunggah',
                                message: 'Silakan upload berkas data training (' + selectedFormat.toUpperCase() + ') terlebih dahulu pada kotak unggahan sebelum memulai pelatihan.',
                                type: 'warning',
                                okText: 'Pilih Berkas Training'
                            });
                        } else {
                            triggerToast('Silakan upload data training (' + selectedFormat.toUpperCase() + ') terlebih dahulu.');
                        }
                        focusTrainingUpload(selectedFormat);
                        return;
                    }
                    let totalBytes = 0;
                    for (let i = 0; i < fileInput.files.length; i++) {
                        totalBytes += fileInput.files[i].size;
                    }
                    if (totalBytes > 1024 * 1024 * 1024) {
                        triggerToast('Total ukuran berkas melebihi batas maksimal 1 GB (' + formatBytes(totalBytes) + ').');
                        return;
                    }
                }

                btnStartTraining.disabled = true;
                btnTrainingText.textContent = 'Memproses Pelatihan...';
                liveContainer.classList.remove('hidden');
                const isYoloInput = (selectedFormat === 'zip' || selectedFormat === 'gambar' || selectedFormat === 'koleksi_gambar');
                terminalLog.innerHTML = `<div class="text-slate-500">// Konsol Log Pelatihan ${isYoloInput ? 'Visual YOLO11n-cls' : 'Model Regresi OLS'}</div>`;

                // Set judul indikator langkah sesuai mode (YOLO vs OLS)
                setStepPillLabels(isYoloInput);

                const liveEpochLabel = document.getElementById('live-epoch-label');
                const liveEpochPct = document.getElementById('live-epoch-pct');
                const liveEpochBar = document.getElementById('live-epoch-bar');
                const targetEpochs = isYoloInput ? (parseInt(selectYoloEpochs?.value || '3', 10) || 3) : 1;
                if (liveEpochLabel) liveEpochLabel.textContent = isYoloInput ? `Epoch 0 / ${targetEpochs} (Menunggu...)` : 'Iterasi OLS 0 / 1';
                if (liveEpochPct) liveEpochPct.textContent = '0%';
                if (liveEpochBar) liveEpochBar.style.width = '0%';

                // Reset step pills & progress bar
                for (let i = 1; i <= 6; i++) setStepPill(i, 'idle');
                liveProgressBar.className = 'h-full rounded-full bg-slate-900 transition-all duration-300';
                liveProgressBar.style.width = '10%';
                liveProgressPct.textContent = '10%';
                setStepPill(1, 'processing');

                const activeSplitVal = document.getElementById('select-split-ratio')?.value || '10';
                appendLog(`[INISIALISASI] Memulai proses dataset ${selectedFormat.toUpperCase()}...`, 'text-slate-200');
                appendLog(`[LAPTOP ADAPTIF] Kapasitas dipilih: ${activeSplitVal} sampel/kelas.`, 'text-emerald-300');

                // Pra-pemrosesan: Optimasi resolusi & ukuran agar tidak terkena limit 413 LiteSpeed/cPanel
                let filesToUpload = [];
                const activeLimitNum = parseInt(activeSplitVal, 10) || 10;
                if (fileInput && fileInput.files && fileInput.files.length > 0) {
                    const rawFiles = Array.from(fileInput.files);
                    const hasZip = rawFiles.some(f => f.name.toLowerCase().endsWith('.zip') || f.type === 'application/zip');
                    const hasImages = rawFiles.some(f => /\.(jpe?g|png|webp|bmp)$/i.test(f.name));

                    if (hasZip && window.JSZip) {
                        liveProgressTitle.textContent = 'Mengekstrak & mengompres arsip ZIP di browser...';
                        appendLog(`[PRA-PEMROSESAN] Mengekstrak arsip ZIP di browser agar ringan di server...`, 'text-blue-300');
                        const maxZipExtract = Math.min(Math.max(activeLimitNum * 2, 20), 60);
                        for (const zf of rawFiles) {
                            if (!(zf.name.toLowerCase().endsWith('.zip') || zf.type === 'application/zip')) continue;
                            const zipObj = await window.JSZip.loadAsync(zf);
                            const entries = Object.values(zipObj.files).filter(e => !e.dir && !e.name.includes('__MACOSX') && /\.(jpe?g|png|webp|bmp)$/i.test(e.name));
                            const step = Math.max(1, Math.floor(entries.length / maxZipExtract));
                            for (let zi = 0; zi < entries.length && filesToUpload.length < maxZipExtract; zi += step) {
                                const entry = entries[zi];
                                const rawBlob = await entry.async('blob');
                                const typedBlob = new Blob([rawBlob], { type: 'image/jpeg' });
                                const safeName = entry.name.replace(/[\\/]+/g, '_').replace(/\.[^.]+$/, '') + '.jpg';
                                const fileObj = new File([typedBlob], safeName, { type: 'image/jpeg' });
                                filesToUpload.push(await resizeImageToCanvasBlob(fileObj, 320));
                            }
                        }
                        appendLog(`[PRA-PEMROSESAN] Selesai: ${filesToUpload.length} foto sampel siap latih (< 2 MB).`, 'text-emerald-300');
                    } else if (hasImages && isYoloInput) {
                        const maxUploadCount = Math.min(rawFiles.length, Math.max(activeLimitNum, 40));
                        const selectedSlice = rawFiles.slice(0, maxUploadCount);
                        liveProgressTitle.textContent = `Mengoptimasi ${selectedSlice.length} foto untuk pelatihan cepat...`;
                        appendLog(`[PRA-PEMROSESAN] Mengoptimasi ${selectedSlice.length} foto ke resolusi 320px...`, 'text-blue-300');
                        filesToUpload = await Promise.all(selectedSlice.map(f => {
                            if (/\.(jpe?g|png|webp|bmp)$/i.test(f.name)) {
                                return resizeImageToCanvasBlob(f, 320);
                            }
                            return f;
                        }));
                        const origBytes = selectedSlice.reduce((acc, f) => acc + f.size, 0);
                        const optBytes = filesToUpload.reduce((acc, f) => acc + f.size, 0);
                        appendLog(`[PRA-PEMROSESAN] Selesai: Ukuran data ditekan dari ${formatBytes(origBytes)} menjadi ${formatBytes(optBytes)}.`, 'text-emerald-300');
                    } else {
                        filesToUpload = rawFiles;
                    }
                }

                const formData = new FormData(formTraining);
                if (filesToUpload.length > 0) {
                    formData.delete('file_dataset[]');
                    for (const f of filesToUpload) {
                        formData.append('file_dataset[]', f);
                    }
                }

                let uploadFinished = false;
                let elapsedAfterUpload = 0;

                liveProgressTitle.textContent = 'Mengunggah berkas ke server...';

                // Timer animasi cerdas (hanya menjalankan langkah komputasi setelah upload 100% selesai)
                const liveInterval = setInterval(() => {
                    if (!uploadFinished) {
                        return; // Jangan jalankan langkah komputasi jika transfer data belum selesai
                    }

                    elapsedAfterUpload++;
                    const mm = String(Math.floor(elapsedAfterUpload / 60)).padStart(2, '0');
                    const ss = String(elapsedAfterUpload % 60).padStart(2, '0');
                    const timeStr = `${mm}:${ss}`;

                    if (isYoloInput) {
                        const epochSpanSec = Math.max(4, Math.round(28 / targetEpochs));
                        const currentEpoch = Math.min(targetEpochs, Math.max(1, Math.ceil(Math.max(1, elapsedAfterUpload - 6) / epochSpanSec)));
                        const epochPct = Math.min(95, Math.round((elapsedAfterUpload / Math.max(20, targetEpochs * epochSpanSec + 6)) * 100));
                        if (elapsedAfterUpload > 6) {
                            if (liveEpochLabel) liveEpochLabel.textContent = `Epoch ${currentEpoch} / ${targetEpochs} (Training Aktif)`;
                            if (liveEpochPct) liveEpochPct.textContent = `${epochPct}%`;
                            if (liveEpochBar) liveEpochBar.style.width = `${epochPct}%`;
                        }
                        if (elapsedAfterUpload <= 6) {
                            setStepPill(1, 'done');
                            setStepPill(2, 'processing');
                            liveProgressBar.style.width = '35%';
                            liveProgressPct.textContent = '35%';
                            liveProgressTitle.textContent = `Langkah 2/6: Partisi 4 kelas citra Palanro (${timeStr})...`;
                            if (elapsedAfterUpload === 2) appendLog(`[INGESTI] Menyiapkan partisi data train dan validasi ke memori...`, 'text-blue-300');
                        } else if (elapsedAfterUpload <= 14) {
                            setStepPill(2, 'done');
                            setStepPill(3, 'processing');
                            liveProgressBar.style.width = '55%';
                            liveProgressPct.textContent = '55%';
                            liveProgressTitle.textContent = `Langkah 3/6: Penyeimbangan augmentasi data (${timeStr})...`;
                            if (elapsedAfterUpload === 8) appendLog(`[AUGMENTASI] Menyeimbangkan distribusi sampel 4 kelas...`, 'text-blue-300');
                        } else if (elapsedAfterUpload <= 32) {
                            setStepPill(3, 'done');
                            setStepPill(4, 'processing');
                            liveProgressBar.style.width = '75%';
                            liveProgressPct.textContent = '75%';
                            liveProgressTitle.textContent = `Langkah 4/6: Melatih jaringan visual YOLO11n-cls di CPU (${timeStr})...`;
                            if (elapsedAfterUpload === 15) appendLog(`[PELATIHAN] Iterasi epoch forward/backward pass sedang berjalan aktif di CPU...`, 'text-amber-300');
                            if (elapsedAfterUpload === 24) appendLog(`[OPTIMASI] Memperbarui bobot tensor konvolusi & mengurangi loss...`, 'text-slate-300');
                        } else {
                            setStepPill(4, 'done');
                            setStepPill(5, 'processing');
                            const dynamicPct = Math.min(96, 75 + Math.floor((elapsedAfterUpload - 32) * 0.7));
                            liveProgressBar.style.width = dynamicPct + '%';
                            liveProgressPct.textContent = dynamicPct + '%';
                            liveProgressTitle.textContent = `Langkah 5/6: Validasi akurasi Top-1 & kompilasi best.pt (${timeStr})...`;
                            if (elapsedAfterUpload === 34) appendLog(`[EVALUASI] Menghitung akurasi klasifikasi dan matriks validasi...`, 'text-purple-300');
                            if (elapsedAfterUpload === 45) appendLog(`[KOMPILASI] Menguji bobot tensor terbaik best.pt dan sinkronisasi model...`, 'text-emerald-300');
                        }
                    } else {
                        if (elapsedAfterUpload <= 3) {
                            liveProgressBar.style.width = '50%';
                            liveProgressPct.textContent = '50%';
                            setStepPill(1, 'done');
                            setStepPill(2, 'processing');
                            liveProgressTitle.textContent = `Langkah 2/6: Inversi matriks normal equation (${timeStr})...`;
                        } else {
                            liveProgressBar.style.width = '85%';
                            liveProgressPct.textContent = '85%';
                            setStepPill(2, 'done');
                            setStepPill(3, 'processing');
                            liveProgressTitle.textContent = `Langkah 3-5/6: Menghitung skor R² dan koefisien model (${timeStr})...`;
                        }
                    }
                }, 1000);

                const postUrl = formTraining.getAttribute('action') || '/admin/training';

                try {
                    const data = await new Promise((resolve, reject) => {
                        const xhr = new XMLHttpRequest();
                        xhr.open('POST', postUrl, true);
                        xhr.timeout = 1800000; // 30 menit batas waktu aman untuk pelatihan visual CPU
                        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                        xhr.setRequestHeader('Accept', 'application/json');

                        if (xhr.upload) {
                            xhr.upload.onprogress = (e) => {
                                if (e.lengthComputable && e.total > 0) {
                                    const pct = Math.round((e.loaded / e.total) * 100);
                                    liveProgressBar.style.width = Math.min(25, Math.round(pct * 0.25)) + '%';
                                    liveProgressPct.textContent = pct + '%';
                                    liveProgressTitle.textContent = `Mengunggah berkas: ${formatBytes(e.loaded)} / ${formatBytes(e.total)} (${pct}%)...`;
                                }
                            };
                            xhr.upload.onload = () => {
                                uploadFinished = true;
                                liveProgressBar.style.width = '25%';
                                liveProgressPct.textContent = '25%';
                                liveProgressTitle.textContent = 'Berkas 100% terunggah ke server. Memulai komputasi & pelatihan model di CPU...';
                                appendLog('[UNGGAHAN] Berkas 100% diterima server. Memulai komputasi...', 'text-slate-200');
                            };
                        }

                        xhr.onload = () => {
                            try {
                                let text = (xhr.responseText || '').trim();
                                const firstBrace = text.indexOf('{');
                                const lastBrace = text.lastIndexOf('}');
                                if (firstBrace !== -1 && lastBrace !== -1 && lastBrace > firstBrace) {
                                    text = text.substring(firstBrace, lastBrace + 1);
                                }
                                const json = JSON.parse(text);
                                if (xhr.status >= 200 && xhr.status < 300 && json.success) {
                                    resolve(json);
                                } else {
                                    reject(new Error(json.message || `Server mengembalikan status HTTP ${xhr.status}`));
                                }
                            } catch (err) {
                                console.error('Raw Server Response Error:', xhr.responseText);
                                const msg = xhr.status === 413
                                    ? 'Ukuran berkas terlalu besar untuk batas server (HTTP 413). Gunakan opsi ★ 10 atau kurangi jumlah foto.'
                                    : `Server mengembalikan status HTTP ${xhr.status} (${xhr.statusText || 'Error'}).`;
                                reject(new Error(msg));
                            }
                        };

                        xhr.onerror = () => reject(new Error('Koneksi jaringan terputus saat mengunggah berkas ke server.'));
                        xhr.ontimeout = () => reject(new Error('Batas waktu maksimal transfer tercapai. Silakan coba kembali atau gunakan foto langsung (.JPG).'));

                        xhr.send(formData);
                    });

                    clearInterval(liveInterval);

                    if (!data || !data.success) {
                        throw new Error((data && data.message) ? data.message : 'Server mengembalikan respon tidak valid.');
                    }

                    const isYoloMode = (data.mode === 'yolo');
                    for (let i = 1; i <= 6; i++) setStepPill(i, 'done');
                    liveProgressBar.style.width = '100%';
                    liveProgressPct.textContent = '100%';
                    if (liveEpochLabel) liveEpochLabel.textContent = isYoloMode ? `Epoch ${targetEpochs} / ${targetEpochs} (Selesai)` : 'Iterasi OLS 1 / 1 (Selesai)';
                    if (liveEpochPct) liveEpochPct.textContent = '100%';
                    if (liveEpochBar) liveEpochBar.style.width = '100%';
                    liveProgressTitle.textContent = isYoloMode
                        ? '✓ Pelatihan Visual YOLO11n-cls (best.pt) Selesai & Aktif!'
                        : '✓ Pelatihan Model OLS Selesai & Berhasil Diaktifkan!';

                    // Cetak log riil dari backend
                    if (data.logs && Array.isArray(data.logs)) {
                        data.logs.forEach(msg => appendLog(msg, 'text-slate-300'));
                    }
                    appendLog('[BERHASIL] ' + data.message, 'text-emerald-400 font-bold');
                    appendLog(
                        isYoloMode
                            ? 'Model Visual YOLO11n-cls (best.pt) Berhasil Dilatih & Diperbarui'
                            : 'Model Regresi OLS Berhasil Dilatih & Divalidasi',
                        'text-white font-bold'
                    );

                    if (isYoloMode && data.yolo) {
                        const accPct = ((parseFloat(data.yolo.top1_accuracy) || 0) * 100).toFixed(1) + '%';
                        const totalImgs = (parseInt(data.yolo.total_train_images || 0, 10) + parseInt(data.yolo.total_val_images || 0, 10));

                        const badgeYoloStatus = document.getElementById('badge-yolo-status');
                        if (badgeYoloStatus) {
                            badgeYoloStatus.className = 'inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-800 px-2.5 py-1 text-xs font-medium';
                            badgeYoloStatus.innerHTML = `<span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span><span>YOLO11n-cls: best.pt (${accPct})</span>`;
                        }
                        const yBadge = document.getElementById('yolo-res-badge');
                        if (yBadge) {
                            yBadge.className = 'inline-flex items-center gap-1 rounded-md bg-emerald-100 border-emerald-200 text-emerald-800 border px-2 py-0.5 text-[10px] font-semibold w-fit';
                            yBadge.innerHTML = '<span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> best.pt Aktif di Ekstraksi Foto';
                        }
                        const predVHeader = document.getElementById('pred-vision-header-badge');
                        if (predVHeader) predVHeader.textContent = 'Vision: YOLO11n-cls (best.pt)';
                        const predVStatus = document.getElementById('pred-vision-status-badge');
                        if (predVStatus) predVStatus.textContent = 'YOLO11n-cls (best.pt)';
                        const predVDesc = document.getElementById('pred-vision-status-desc');
                        if (predVDesc) predVDesc.textContent = 'Dataset foto Palanro terlatih (best.pt aktif otomatis)';
                        const monVision = document.getElementById('mon-badge-vision');
                        if (monVision) monVision.textContent = 'Vision: YOLO11n-cls (best.pt)';
                        const monYoloAcc = document.getElementById('mon-yolo-acc');
                        if (monYoloAcc) monYoloAcc.textContent = accPct;
                        const monYoloSamples = document.getElementById('mon-yolo-samples');
                        if (monYoloSamples) monYoloSamples.textContent = totalImgs + ' Foto';
                        const yAcc = document.getElementById('yolo-res-acc');
                        if (yAcc) yAcc.textContent = accPct;
                        const ySamples = document.getElementById('yolo-res-samples');
                        if (ySamples) ySamples.textContent = totalImgs + ' Foto';
                        const yTime = document.getElementById('yolo-res-time');
                        if (yTime) yTime.textContent = data.yolo.trained_at || 'Baru saja';

                        triggerToast('YOLO11n-cls (best.pt) selesai: Top-1 Akurasi ' + accPct);
                    } else {
                        // Update tampilan Hasil Parameter Riil OLS
                        const resFormula = document.getElementById('res-persamaan-model');
                        const resR2 = document.getElementById('res-r2');
                        const resMse = document.getElementById('res-mse');
                        const resRmse = document.getElementById('res-rmse');
                        const resMae = document.getElementById('res-mae');
                        const resB1 = document.getElementById('res-b1');
                        const resB2 = document.getElementById('res-b2');
                        const resB3 = document.getElementById('res-b3');
                        const resB4 = document.getElementById('res-b4');
                        const badgeModelAktif = document.getElementById('badge-model-aktif');
                        const badgeModelR2 = document.getElementById('badge-model-r2');
                        const badgeStatusHasil = document.getElementById('badge-status-hasil');

                        if (resFormula) resFormula.textContent = '';
                        if (resR2) resR2.textContent = (data.training.r_squared * 100).toFixed(1) + '%';
                        if (resMse) resMse.textContent = parseFloat(data.training.mean_squared_error ?? 0).toFixed(4);
                        if (resRmse) resRmse.textContent = parseFloat(data.training.root_mean_squared_error ?? 0).toFixed(4);
                        if (resMae) resMae.textContent = parseFloat(data.training.mean_absolute_error ?? 0).toFixed(4);
                        if (resB1) resB1.textContent = parseFloat(data.training.koefisien_x1_dinding ?? 1).toFixed(4);
                        if (resB2) resB2.textContent = parseFloat(data.training.koefisien_x2_lantai ?? 1).toFixed(4);
                        if (resB3) resB3.textContent = parseFloat(data.training.koefisien_x3_ruang_tamu ?? 1).toFixed(4);
                        if (resB4) resB4.textContent = parseFloat(data.training.koefisien_x4_listrik ?? 1).toFixed(4);
                        if (badgeModelAktif && data.model) badgeModelAktif.textContent = 'OLS: #' + data.model.id_model;
                        if (badgeModelR2) badgeModelR2.textContent = 'R² ' + (data.training.r_squared * 100).toFixed(1) + '%';
                        if (badgeStatusHasil) {
                            badgeStatusHasil.className = 'inline-flex items-center gap-1 rounded-md bg-emerald-50 border border-emerald-200 px-2 py-0.5 text-[10px] font-semibold text-emerald-700 w-fit';
                            badgeStatusHasil.innerHTML = '<span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Aktif';
                        }

                        // Sinkronisasi parameter model baru ke modul prediksi live
                        if (data.model && data.training) {
                            activeModelParams.b0 = parseFloat(data.training.konstanta) || 0.0;
                            activeModelParams.b1 = parseFloat(data.training.koefisien_x1_dinding) || 1.0;
                            activeModelParams.b2 = parseFloat(data.training.koefisien_x2_lantai) || 1.0;
                            activeModelParams.b3 = parseFloat(data.training.koefisien_x3_ruang_tamu) || 1.0;
                            activeModelParams.b4 = parseFloat(data.training.koefisien_x4_listrik) || 1.0;
                            activeModelParams.id = data.model.id_model;

                            const predModelBadge = document.getElementById('pred-model-badge');
                            if (predModelBadge) predModelBadge.textContent = 'OLS: #' + data.model.id_model;
                            const predOlsStatus = document.getElementById('pred-ols-status-badge');
                            if (predOlsStatus) predOlsStatus.textContent = 'OLS #' + data.model.id_model;

                            const monBadge = document.getElementById('mon-badge-model-id');
                            if (monBadge) monBadge.textContent = 'Model Aktif: #' + data.model.id_model;
                            const monR2 = document.getElementById('mon-val-r2');
                            if (monR2) monR2.textContent = (data.training.r_squared * 100).toFixed(1) + '%';
                            const monSubR2 = document.getElementById('mon-sub-r2');
                            if (monSubR2) monSubR2.textContent = parseFloat(data.training.r_squared).toFixed(4) + ' koefisien determinasi';
                            const monMae = document.getElementById('mon-val-mae');
                            if (monMae) monMae.textContent = parseFloat(data.training.mean_absolute_error).toFixed(4);
                            const monSubMae = document.getElementById('mon-sub-mae');
                            if (monSubMae) monSubMae.textContent = 'MSE: ' + parseFloat(data.training.mean_squared_error).toFixed(4) + ' residual';
                            const monSampel = document.getElementById('mon-val-sampel');
                            if (monSampel) monSampel.textContent = data.training.jumlah_sampel + ' Baris';
                            const monSubSampel = document.getElementById('mon-sub-sampel');
                            if (monSubSampel) monSubSampel.textContent = 'Split ' + (data.training.split_ratio || '80:20') + ' - Format: ' + (data.training.format_dataset || 'DATABASE').toUpperCase();
                            const monFormula = document.getElementById('mon-formula-text');
                            if (monFormula) monFormula.textContent = '';
                            const monVersi = document.getElementById('mon-badge-versi');
                            if (monVersi) monVersi.textContent = 'Model #' + data.model.id_model;

                            const b0El = document.getElementById('mon-b0');
                            if (b0El) b0El.textContent = parseFloat(data.training.konstanta).toFixed(4);
                            const b1El = document.getElementById('mon-b1');
                            if (b1El) b1El.textContent = parseFloat(data.training.koefisien_x1_dinding).toFixed(4);
                            const b2El = document.getElementById('mon-b2');
                            if (b2El) b2El.textContent = parseFloat(data.training.koefisien_x2_lantai).toFixed(4);
                            const b3El = document.getElementById('mon-b3');
                            if (b3El) b3El.textContent = parseFloat(data.training.koefisien_x3_ruang_tamu).toFixed(4);
                            const b4El = document.getElementById('mon-b4');
                            if (b4El) b4El.textContent = parseFloat(data.training.koefisien_x4_listrik).toFixed(4);

                            if (typeof calculatePrediction === 'function' && valX1 && valX1.value !== '') {
                                calculatePrediction();
                            }
                        }

                        // Render Hasil Evaluasi Bab 3.5 & 3.6 (Data Testing, Confusion Matrix & Metrik 4 Desil)
                        if (data.evaluation) {
                            const ev = data.evaluation;
                            const evalAcc = document.getElementById('eval-val-accuracy');
                            const evalPrec = document.getElementById('eval-val-precision');
                            const evalRec = document.getElementById('eval-val-recall');
                            const evalF1 = document.getElementById('eval-val-f1');
                            const evalBadge = document.getElementById('eval-badge-status');
                            const evalSplitLabel = document.getElementById('eval-split-label');
                            const evalTotalSplitBadge = document.getElementById('eval-total-split-badge');

                            if (evalAcc) evalAcc.textContent = ev.overall_accuracy_pct || '-';
                            if (evalPrec) evalPrec.textContent = ev.macro_precision_pct || '-';
                            if (evalRec) evalRec.textContent = ev.macro_recall_pct || '-';
                            if (evalF1) evalF1.textContent = ev.macro_f1_pct || '-';
                            if (evalBadge) {
                                evalBadge.textContent = 'Tervalidasi Data Uji (' + (ev.test_count || 0) + ' Sampel)';
                                evalBadge.className = 'rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-mono font-semibold text-emerald-800';
                            }
                            if (evalSplitLabel) evalSplitLabel.textContent = (data.training.split_ratio || '80:20');
                            if (evalTotalSplitBadge) evalTotalSplitBadge.textContent = (ev.train_count || 0) + ' Train : ' + (ev.test_count || 0) + ' Test';

                            // 1. Render Tabel Distribusi Latih vs Uji
                            const tbodyDist = document.getElementById('eval-table-distribution-body');
                            if (tbodyDist && ev.desil_distribution) {
                                const titles = {
                                    desil_1: 'Desil 1 (PKH / ≥ 75)',
                                    desil_2: 'Desil 2 (BPNT / 50–74)',
                                    desil_3: 'Desil 3 (Beras CPP / 25–49)',
                                    desil_4: 'Desil 4 (Mandiri / 0–24)'
                                };
                                tbodyDist.innerHTML = Object.keys(titles).map(k => {
                                    const row = ev.desil_distribution[k] || {};
                                    return `<tr class="hover:bg-slate-50/50">
                                        <td class="py-2 px-3 font-medium text-slate-800 font-sans">${titles[k]}</td>
                                        <td class="py-2 px-3 text-center text-blue-700 font-bold">${row.train_count || 0}</td>
                                        <td class="py-2 px-3 text-center text-amber-700 font-bold">${row.test_count || 0}</td>
                                        <td class="py-2 px-3 text-center text-slate-900 font-bold">${row.total_count || 0}</td>
                                    </tr>`;
                                }).join('');
                            }

                            // 2. Render Tabel Confusion Matrix 4x4
                            const tbodyCm = document.getElementById('eval-table-confusion-body');
                            if (tbodyCm && ev.confusion_matrix) {
                                const cm = ev.confusion_matrix;
                                const labels = {
                                    desil_1: 'A: Desil 1',
                                    desil_2: 'A: Desil 2',
                                    desil_3: 'A: Desil 3',
                                    desil_4: 'A: Desil 4'
                                };
                                tbodyCm.innerHTML = Object.keys(labels).map(k => {
                                    const r = cm[k] || {};
                                    const d1Style = k === 'desil_1' ? 'bg-rose-100/70 text-rose-900 ring-1 ring-inset ring-rose-300 font-bold' : 'text-slate-600 font-semibold';
                                    const d2Style = k === 'desil_2' ? 'bg-amber-100/70 text-amber-900 ring-1 ring-inset ring-amber-300 font-bold' : 'text-slate-600 font-semibold';
                                    const d3Style = k === 'desil_3' ? 'bg-blue-100/70 text-blue-900 ring-1 ring-inset ring-blue-300 font-bold' : 'text-slate-600 font-semibold';
                                    const d4Style = k === 'desil_4' ? 'bg-emerald-100/70 text-emerald-900 ring-1 ring-inset ring-emerald-300 font-bold' : 'text-slate-600 font-semibold';

                                    return `<tr>
                                        <td class="py-2 px-2 text-left font-sans font-semibold text-slate-700 bg-slate-50/30">${labels[k]}</td>
                                        <td class="py-2 px-2 ${d1Style}">${r.desil_1 || 0}</td>
                                        <td class="py-2 px-2 ${d2Style}">${r.desil_2 || 0}</td>
                                        <td class="py-2 px-2 ${d3Style}">${r.desil_3 || 0}</td>
                                        <td class="py-2 px-2 ${d4Style}">${r.desil_4 || 0}</td>
                                    </tr>`;
                                }).join('');
                            }

                            // 3. Render Tabel Metrik Evaluasi per Desil
                            const tbodyMet = document.getElementById('eval-table-metrics-body');
                            if (tbodyMet && ev.metrics_per_desil) {
                                tbodyMet.innerHTML = Object.keys(ev.metrics_per_desil).map(k => {
                                    const m = ev.metrics_per_desil[k];
                                    return `<tr class="hover:bg-slate-50/50">
                                        <td class="py-2 px-3 font-medium text-slate-900 font-sans">
                                            <span class="inline-flex items-center gap-1.5">
                                                <span class="h-2 w-2 rounded-full bg-${m.warna}-500"></span>
                                                <strong>${m.nama}</strong>
                                            </span>
                                        </td>
                                        <td class="py-2 px-3 font-sans text-slate-600">${m.program}</td>
                                        <td class="py-2 px-3 text-center text-slate-800 font-bold">${m.support}</td>
                                        <td class="py-2 px-3 text-center text-blue-700 font-bold">${m.precision_pct}</td>
                                        <td class="py-2 px-3 text-center text-amber-700 font-bold">${m.recall_pct}</td>
                                        <td class="py-2 px-3 text-center text-emerald-700 font-bold">${m.f1_pct}</td>
                                        <td class="py-2 px-3 text-center text-slate-900 font-bold">${m.accuracy_pct}</td>
                                    </tr>`;
                                }).join('');
                            }
                        }

                        triggerToast('Model OLS berhasil dilatih: R² = ' + (data.training.r_squared * 100).toFixed(1) + '%');
                    }

                    const trainingEmptyAlert = document.getElementById('training-empty-alert');
                    if (trainingEmptyAlert) trainingEmptyAlert.classList.add('hidden');

                    // Tambahkan baris baru ke tabel histori secara real-time
                    const tableHistory = document.getElementById('table-training-history');
                    if (tableHistory && data.training) {
                        const emptyRow = document.getElementById('empty-training-row') || tableHistory.querySelector('td[colspan]');
                        if (emptyRow) emptyRow.closest('tr')?.remove();

                        if (!isYoloMode) {
                            // Set baris OLS lama menjadi Tersimpan di UI
                            tableHistory.querySelectorAll('.training-row').forEach(row => {
                                const badge = row.querySelector('.badge-status-item');
                                if (badge && badge.textContent.trim() === 'Aktif') {
                                    badge.className = 'badge-status-item rounded px-2 py-0.5 text-[10px] font-medium bg-slate-50 text-slate-600 border border-slate-200';
                                    badge.textContent = 'Tersimpan';
                                    const actBtn = row.querySelector('.btn-activate-training');
                                    if (actBtn) {
                                        actBtn.disabled = false;
                                        actBtn.className = 'btn-activate-training p-1.5 rounded-lg border border-slate-200 hover:bg-emerald-50 hover:border-emerald-300 text-slate-600 hover:text-emerald-700 cursor-pointer transition-colors';
                                        actBtn.title = 'Jadikan Model Aktif untuk Prediksi';
                                    }
                                }
                            });
                        }

                        const unitLabel = isYoloMode ? 'Citra' : 'Baris';
                        const engineTag = isYoloMode ? ' (YOLO11n-cls best.pt)' : ' (OLS)';
                        const badgeLabel = isYoloMode ? 'best.pt' : 'Aktif';
                        const tr = document.createElement('tr');
                        tr.className = 'hover:bg-slate-50/60 transition-colors bg-emerald-50/20 training-row';
                        tr.setAttribute('data-id', data.training.id_training);
                        tr.setAttribute('data-format', (data.training.format_dataset || 'database').toLowerCase());
                        tr.setAttribute('data-name', (data.training.nama_dataset || '').toLowerCase());
                        tr.innerHTML = `
                            <td class="py-3 px-3 font-mono font-semibold text-slate-900">#${data.training.id_training}</td>
                            <td class="py-3 px-3 text-slate-500">Baru saja</td>
                            <td class="py-3 px-3">
                                <div class="font-medium text-slate-800">${data.training.nama_dataset}</div>
                                <div class="text-[10px] text-slate-400 uppercase font-mono">${data.training.format_dataset}${engineTag}</div>
                            </td>
                            <td class="py-3 px-3 font-mono">
                                <div>${data.training.jumlah_sampel} ${unitLabel}</div>
                                <div class="text-[10px] text-slate-400">${data.training.ukuran_file || 'Internal DB'}</div>
                            </td>
                            <td class="py-3 px-3 font-mono text-slate-500">${data.training.split_ratio || '80:20'}</td>
                            <td class="py-3 px-3 font-mono font-semibold text-emerald-600">${(data.training.r_squared * 100).toFixed(1)}%</td>
                            <td class="py-3 px-3">
                                <span class="badge-status-item rounded px-2 py-0.5 text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">${badgeLabel}</span>
                            </td>
                            <td class="py-3 px-3 text-right">
                                <div class="inline-flex items-center gap-1.5 justify-end">
                                    <button type="button" class="btn-detail-training p-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 text-slate-600 hover:text-slate-900 transition-colors cursor-pointer" title="Lihat Detail Sesi Pelatihan" data-id="${data.training.id_training}">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                    <button type="button" class="btn-activate-training p-1.5 rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-700 opacity-60 cursor-default transition-colors" title="${isYoloMode ? 'Bobot visual best.pt aktif otomatis di ekstraksi foto' : 'Model Ini Sedang Aktif'}" data-id="${data.training.id_training}" disabled>
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </button>
                                    <button type="button" class="btn-delete-training p-1.5 rounded-lg border border-slate-200 hover:bg-rose-50 hover:border-rose-300 text-slate-400 hover:text-rose-600 transition-colors cursor-pointer" title="Hapus Riwayat Sesi" data-id="${data.training.id_training}" data-name="${data.training.nama_dataset}">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        `;
                        tableHistory.insertBefore(tr, tableHistory.firstChild);

                        const countBadge = document.getElementById('training-count-badge');
                        if (countBadge) {
                            const curTotal = tableHistory.querySelectorAll('.training-row').length;
                            countBadge.textContent = curTotal + ' Sesi';
                        }
                    }

                } catch (err) {
                    setStepPill(1, 'error');
                    liveProgressBar.className = 'h-full rounded-full bg-rose-500 transition-all duration-300';
                    const errorMsg = err.message || 'Terjadi kesalahan saat memproses pelatihan.';
                    liveProgressTitle.textContent = 'Gagal: ' + errorMsg;
                    appendLog('[GAGAL] ' + errorMsg, 'text-rose-400 font-bold');
                    triggerToast('Gagal memproses: ' + errorMsg);
                } finally {
                    if (typeof liveInterval !== 'undefined' && liveInterval) clearInterval(liveInterval);
                    btnStartTraining.disabled = false;
                    const curFmt = document.querySelector('input[name="format_dataset"]:checked')?.value || 'database';
                    updateFormatUI(curFmt);
                }
            });
        }

        // ==============================================================
        // MANAJEMEN RIWAYAT PELATIHAN MODEL AI (SEARCH, DETAIL, AKTIFKAN, HAPUS)
        // ==============================================================
        const searchTraining = document.getElementById('search-training-history');
        const filterFormat = document.getElementById('filter-training-format');
        const getTrainingRows = () => document.querySelectorAll('#table-training-history .training-row');

        function applyTrainingFilter() {
            const query = (searchTraining?.value || '').toLowerCase().trim();
            const format = filterFormat?.value || 'all';

            let visibleCount = 0;
            getTrainingRows().forEach(row => {
                const name = row.getAttribute('data-name') || '';
                const id = row.getAttribute('data-id') || '';
                const rowFormat = row.getAttribute('data-format') || '';

                const matchesQuery = !query || name.includes(query) || id.includes(query);
                const matchesFormat = format === 'all' || rowFormat === format;

                if (matchesQuery && matchesFormat) {
                    row.classList.remove('hidden');
                    visibleCount++;
                } else {
                    row.classList.add('hidden');
                }
            });

            const countBadge = document.getElementById('training-count-badge');
            if (countBadge) {
                countBadge.textContent = visibleCount + ' Sesi';
            }
        }

        if (searchTraining) searchTraining.addEventListener('input', applyTrainingFilter);
        if (filterFormat) filterFormat.addEventListener('change', applyTrainingFilter);

        // Modal Detail Training Sesi
        const modalDetailTraining = document.getElementById('modal-detail-training');
        const btnCloseDetailTraining = document.getElementById('btn-close-modal-detail-training');
        const btnCloseTrainingDetailFooter = document.getElementById('btn-close-detail-modal-footer');
        const btnActivateFromDetail = document.getElementById('btn-activate-from-detail');

        function openDetailModal() {
            if (modalDetailTraining) {
                modalDetailTraining.classList.remove('hidden');
                modalDetailTraining.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }
        }

        function closeDetailModal() {
            if (modalDetailTraining) {
                modalDetailTraining.classList.add('hidden');
                modalDetailTraining.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }
        }

        if (btnCloseDetailTraining) btnCloseDetailTraining.addEventListener('click', closeDetailModal);
        if (btnCloseTrainingDetailFooter) btnCloseTrainingDetailFooter.addEventListener('click', closeDetailModal);
        if (modalDetailTraining) {
            modalDetailTraining.addEventListener('click', (e) => {
                if (e.target === modalDetailTraining) closeDetailModal();
            });
        }

        // Delegasi Event untuk Riwayat Training (Detail, Aktifkan, Hapus)
        document.addEventListener('click', async (e) => {
            // 1. DETAIL SESI TRAINING
            const btnDetail = e.target.closest('.btn-detail-training');
            if (btnDetail) {
                const id = btnDetail.getAttribute('data-id');
                if (!id) return;

                btnDetail.disabled = true;
                try {
                    const response = await fetch(`/admin/training/${id}`, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    const res = await response.json();
                    if (!response.ok || !res.success) {
                        throw new Error(res.message || 'Gagal memuat detail training.');
                    }

                    const d = res.data;
                    const elTitle = document.getElementById('detail-training-title');
                    const elSubtitle = document.getElementById('detail-training-subtitle');
                    const elFormula = document.getElementById('detail-formula');
                    const elB0 = document.getElementById('detail-b0');
                    const elB1 = document.getElementById('detail-b1');
                    const elB2 = document.getElementById('detail-b2');
                    const elB3 = document.getElementById('detail-b3');
                    const elB4 = document.getElementById('detail-b4');
                    const elR2 = document.getElementById('detail-r2');
                    const elAdjR2 = document.getElementById('detail-adj-r2');
                    const elMse = document.getElementById('detail-mse');
                    const elRmse = document.getElementById('detail-rmse');
                    const elMae = document.getElementById('detail-mae');
                    const elFormat = document.getElementById('detail-format');
                    const elSampel = document.getElementById('detail-sampel');
                    const elSplit = document.getElementById('detail-split');
                    const elWaktu = document.getElementById('detail-waktu');
                    const elDurasi = document.getElementById('detail-durasi');
                    const elOperator = document.getElementById('detail-operator');
                    const elCatatan = document.getElementById('detail-catatan');

                    if (elTitle) elTitle.textContent = d.nama_dataset;
                    if (elSubtitle) elSubtitle.textContent = `ID Training #${d.id_training} - Waktu: ${d.tgl_training}`;
                    if (elFormula) elFormula.textContent = '';

                    const isYoloSession = d.is_yolo || (d.format_dataset === 'GAMBAR') || (d.nama_dataset && d.nama_dataset.includes('YOLO'));
                    const wrapOls = document.getElementById('detail-ols-table-wrapper');
                    const wrapYolo = document.getElementById('detail-yolo-wrapper');

                    if (isYoloSession) {
                        if (wrapOls) wrapOls.classList.add('hidden');
                        if (wrapYolo) wrapYolo.classList.remove('hidden');

                        const elYoloTop1 = document.getElementById('detail-yolo-top1');
                        const elYoloEpochs = document.getElementById('detail-yolo-epochs');
                        if (elYoloTop1) elYoloTop1.textContent = (d.model.r_squared * 100).toFixed(1) + '%';
                        if (elYoloEpochs) {
                            elYoloEpochs.textContent = (d.yolo_meta && d.yolo_meta.epochs) ? (d.yolo_meta.epochs + ' Epochs') : '3 Epochs';
                        }
                    } else {
                        if (wrapOls) wrapOls.classList.remove('hidden');
                        if (wrapYolo) wrapYolo.classList.add('hidden');

                        if (elB0) elB0.textContent = parseFloat(d.model.konstanta).toFixed(4);
                        if (elB1) elB1.textContent = parseFloat(d.model.koefisien_x1_dinding).toFixed(4);
                        if (elB2) elB2.textContent = parseFloat(d.model.koefisien_x2_lantai).toFixed(4);
                        if (elB3) elB3.textContent = parseFloat(d.model.koefisien_x3_ruang_tamu).toFixed(4);
                        if (elB4) elB4.textContent = parseFloat(d.model.koefisien_x4_listrik).toFixed(4);
                        
                        if (elR2) elR2.textContent = (d.model.r_squared * 100).toFixed(1) + '%';
                        if (elAdjR2) elAdjR2.textContent = 'Adj: ' + (d.model.adjusted_r_squared ? (d.model.adjusted_r_squared * 100).toFixed(1) + '%' : '-');
                        if (elMse) elMse.textContent = d.model.mean_squared_error !== null ? parseFloat(d.model.mean_squared_error).toFixed(4) : '-';
                        if (elRmse) elRmse.textContent = d.model.root_mean_squared_error !== null ? parseFloat(d.model.root_mean_squared_error).toFixed(4) : '-';
                        if (elMae) elMae.textContent = d.model.mean_absolute_error !== null ? parseFloat(d.model.mean_absolute_error).toFixed(4) : '-';
                    }

                    if (elFormat) elFormat.textContent = d.format_dataset;
                    if (elSampel) elSampel.textContent = d.jumlah_sampel + (isYoloSession ? ' Foto' : ' Baris');
                    if (elSplit) elSplit.textContent = d.split_ratio;
                    if (elWaktu) elWaktu.textContent = d.tgl_training;
                    if (elDurasi) elDurasi.textContent = d.durasi_detik + ' detik';
                    if (elOperator) elOperator.textContent = d.operator;
                    if (elCatatan) elCatatan.textContent = d.catatan || (isYoloSession ? 'Pelatihan visual YOLO11n-cls selesai: bobot visual best.pt aktif otomatis.' : 'Sesi komputasi regresi linear OLS berhasil diselesaikan.');

                    const statusBadge = document.getElementById('detail-model-status-badge');
                    if (statusBadge) {
                        if (isYoloSession) {
                            statusBadge.className = 'inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-semibold bg-emerald-50 border border-emerald-200 text-emerald-700';
                            statusBadge.innerHTML = '<span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Bobot Visual best.pt Aktif Otomatis';
                            if (btnActivateFromDetail) {
                                btnActivateFromDetail.classList.add('hidden');
                            }
                        } else if (d.model.is_active) {
                            statusBadge.className = 'inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-semibold bg-emerald-50 border border-emerald-200 text-emerald-700';
                            statusBadge.innerHTML = '<span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Model OLS Sedang Aktif';
                            if (btnActivateFromDetail) {
                                btnActivateFromDetail.classList.add('hidden');
                            }
                        } else {
                            statusBadge.className = 'inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-medium bg-slate-100 border border-slate-200 text-slate-600';
                            statusBadge.innerHTML = '<span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span> Riwayat OLS Tersimpan';
                            if (btnActivateFromDetail) {
                                btnActivateFromDetail.classList.remove('hidden');
                                btnActivateFromDetail.setAttribute('data-id', d.id_training);
                            }
                        }
                    }

                    openDetailModal();
                } catch (err) {
                    triggerToast('Gagal: ' + err.message);
                } finally {
                    btnDetail.disabled = false;
                }
            }

            // 2. AKTIFKAN MODEL TRAINING
            const btnActivate = e.target.closest('.btn-activate-training') || (e.target.closest('#btn-activate-from-detail'));
            if (btnActivate) {
                const id = btnActivate.getAttribute('data-id');
                if (!id) return;

                btnActivate.disabled = true;
                const originalText = btnActivate.innerHTML;
                btnActivate.innerHTML = '<span class="inline-block animate-spin mr-1">⟳</span> Mengaktifkan...';

                try {
                    const response = await fetch(`/admin/training/${id}/activate`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                        }
                    });

                    const res = await response.json();
                    if (!response.ok || !res.success) {
                        throw new Error(res.message || 'Gagal mengaktifkan model.');
                    }

                    // Sinkronisasi status di seluruh baris tabel training
                    document.querySelectorAll('#table-training-history .training-row').forEach(row => {
                        const rowId = row.getAttribute('data-id');
                        const badge = row.querySelector('.badge-status-item');
                        const actBtn = row.querySelector('.btn-activate-training');

                        if (rowId === String(id)) {
                            row.classList.add('bg-emerald-50/20');
                            if (badge) {
                                badge.className = 'badge-status-item rounded px-2 py-0.5 text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200';
                                badge.textContent = 'Aktif';
                            }
                            if (actBtn) {
                                actBtn.disabled = true;
                                actBtn.className = 'btn-activate-training p-1.5 rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-700 opacity-60 cursor-default transition-colors';
                                actBtn.title = 'Model Ini Sedang Aktif';
                            }
                        } else {
                            row.classList.remove('bg-emerald-50/20');
                            if (badge) {
                                badge.className = 'badge-status-item rounded px-2 py-0.5 text-[10px] font-medium bg-slate-50 text-slate-600 border border-slate-200';
                                badge.textContent = 'Tersimpan';
                            }
                            if (actBtn) {
                                actBtn.disabled = false;
                                actBtn.className = 'btn-activate-training p-1.5 rounded-lg border border-slate-200 hover:bg-emerald-50 hover:border-emerald-300 text-slate-600 hover:text-emerald-700 cursor-pointer transition-colors';
                                actBtn.title = 'Jadikan Model Aktif untuk Prediksi';
                            }
                        }
                    });

                    // Update Kartu Parameter di bagian atas modul Training
                    const resFormula = document.getElementById('res-persamaan-model');
                    const resR2 = document.getElementById('res-r2');
                    const resMse = document.getElementById('res-mse');
                    const resRmse = document.getElementById('res-rmse');
                    const resMae = document.getElementById('res-mae');
                    const resB1 = document.getElementById('res-b1');
                    const resB2 = document.getElementById('res-b2');
                    const resB3 = document.getElementById('res-b3');
                    const resB4 = document.getElementById('res-b4');
                    const badgeModelAktif = document.getElementById('badge-model-aktif');
                    const badgeModelR2 = document.getElementById('badge-model-r2');

                    if (resFormula && res.training) resFormula.textContent = '';
                    if (resR2 && res.training) resR2.textContent = (res.training.r_squared * 100).toFixed(1) + '%';
                    if (resMse && res.training) resMse.textContent = parseFloat(res.training.mean_squared_error).toFixed(4);
                    if (resRmse && res.training) resRmse.textContent = parseFloat(res.training.root_mean_squared_error).toFixed(4);
                    if (resMae && res.training) resMae.textContent = parseFloat(res.training.mean_absolute_error).toFixed(4);
                    if (resB1 && res.training) resB1.textContent = parseFloat(res.training.koefisien_x1_dinding).toFixed(4);
                    if (resB2 && res.training) resB2.textContent = parseFloat(res.training.koefisien_x2_lantai).toFixed(4);
                    if (resB3 && res.training) resB3.textContent = parseFloat(res.training.koefisien_x3_ruang_tamu).toFixed(4);
                    if (resB4 && res.training) resB4.textContent = parseFloat(res.training.koefisien_x4_listrik).toFixed(4);
                    if (badgeModelAktif && res.model) badgeModelAktif.textContent = 'Model: #' + res.model.id_model;
                    if (badgeModelR2 && res.model) badgeModelR2.textContent = 'R² ' + (res.model.akurasi_r_squared * 100).toFixed(1) + '%';

                    // Update modul Prediksi Bansos
                    if (res.model && res.training) {
                        activeModelParams.b0 = parseFloat(res.training.konstanta) || 0.0;
                        activeModelParams.b1 = parseFloat(res.training.koefisien_x1_dinding) || 1.0;
                        activeModelParams.b2 = parseFloat(res.training.koefisien_x2_lantai) || 1.0;
                        activeModelParams.b3 = parseFloat(res.training.koefisien_x3_ruang_tamu) || 1.0;
                        activeModelParams.b4 = parseFloat(res.training.koefisien_x4_listrik) || 1.0;
                        activeModelParams.id = res.model.id_model;

                        const predModelBadge = document.getElementById('pred-model-badge');
                        if (predModelBadge) predModelBadge.textContent = 'OLS: #' + res.model.id_model;
                        const predOlsStatus = document.getElementById('pred-ols-status-badge');
                        if (predOlsStatus) predOlsStatus.textContent = 'OLS #' + res.model.id_model;

                        if (typeof calculatePrediction === 'function' && valX1 && valX1.value !== '') {
                            calculatePrediction();
                        }
                    }

                    closeDetailModal();
                    triggerToast('✓ ' + res.message);
                } catch (err) {
                    triggerToast('Gagal: ' + err.message);
                } finally {
                    btnActivate.disabled = false;
                    btnActivate.innerHTML = originalText;
                }
            }

            // 3. HAPUS SESI TRAINING
            const btnDelete = e.target.closest('.btn-delete-training');
            if (btnDelete) {
                const id = btnDelete.getAttribute('data-id');
                const name = btnDelete.getAttribute('data-name') || 'dataset ini';
                if (!id) return;

                const confirmed = await window.confirmModal({
                    title: 'Hapus Riwayat Sesi Training',
                    message: `Apakah Anda yakin ingin menghapus riwayat sesi training #${id} (${name})? Data yang dihapus tidak dapat dipulihkan.`,
                    type: 'danger',
                    confirmText: 'Ya, Hapus Training',
                    cancelText: 'Batal'
                });
                if (!confirmed) return;

                btnDelete.disabled = true;
                try {
                    const response = await fetch(`/admin/training/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                        }
                    });

                    const res = await response.json();
                    if (!response.ok || !res.success) {
                        throw new Error(res.message || 'Gagal menghapus riwayat training.');
                    }

                    const row = btnDelete.closest('tr');
                    if (row) {
                        row.style.opacity = '0';
                        row.style.transition = 'opacity 0.3s ease';
                        setTimeout(() => {
                            row.remove();
                            const remaining = document.querySelectorAll('#table-training-history .training-row').length;
                            const countBadge = document.getElementById('training-count-badge');
                            if (countBadge) countBadge.textContent = remaining + ' Sesi';

                            if (remaining === 0) {
                                const tbody = document.getElementById('table-training-history');
                                if (tbody) {
                                    tbody.innerHTML = `
                                        <tr id="empty-training-row">
                                            <td colspan="8" class="py-10 px-4 text-center">
                                                <div class="mx-auto max-w-md space-y-2.5">
                                                    <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 border border-amber-200 text-amber-600">
                                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                                        </svg>
                                                    </div>
                                                    <div class="text-xs font-bold text-slate-900">Belum Ada Data Pelatihan Tersimpan</div>
                                                    <p class="text-[11px] text-slate-500 leading-relaxed">
                                                        Silakan upload data training terlebih dahulu (format .CSV, .ZIP, atau Koleksi Gambar) pada formulir di atas untuk melatih model.
                                                    </p>
                                                    <div class="pt-1">
                                                        <button type="button" data-format="csv" class="btn-quick-upload-training inline-flex items-center gap-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 text-xs font-semibold transition-colors cursor-pointer">
                                                            <span>Upload Data Training Dulu</span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>`;
                                }
                                const trainingEmptyAlert = document.getElementById('training-empty-alert');
                                if (trainingEmptyAlert) trainingEmptyAlert.classList.remove('hidden');
                            }
                        }, 300);
                    }

                    triggerToast('✓ ' + res.message);
                } catch (err) {
                    triggerToast('Gagal: ' + err.message);
                    btnDelete.disabled = false;
                }
            }
        });

        // Handler Reset & Bersihkan Semua Hasil Training
        const btnResetAllTraining = document.getElementById('btn-reset-all-training');
        if (btnResetAllTraining) {
            btnResetAllTraining.addEventListener('click', async function() {
                const confirmed = await window.confirmModal({
                    title: 'Reset & Bersihkan Semua Hasil Training',
                    message: 'Apakah Anda yakin ingin menghapus SEMUA riwayat training, model OLS, dan bobot visual YOLO (best.pt)? Sistem akan kembali ke status awal (Model 1 Vision: YOLOv8s-worldv2 bawaan, Model 2: Menunggu training OLS baru).',
                    type: 'danger',
                    confirmText: 'Ya, Bersihkan Semua',
                    cancelText: 'Batal'
                });
                if (!confirmed) return;

                btnResetAllTraining.disabled = true;
                btnResetAllTraining.innerHTML = '<span>Membersihkan...</span>';

                try {
                    const response = await fetch('/admin/training/reset-all', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                        }
                    });
                    const res = await response.json();
                    if (!response.ok || !res.success) {
                        throw new Error(res.message || 'Gagal mereset data training.');
                    }

                    triggerToast('✓ ' + res.message);
                    setTimeout(() => window.location.reload(), 1200);
                } catch (err) {
                    triggerToast('Gagal: ' + err.message);
                    btnResetAllTraining.disabled = false;
                    btnResetAllTraining.innerHTML = `
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        <span>Reset Training</span>`;
                }
            });
        }

        // ==============================================================
        // USE CASE 5: LOGIKA MONITORING & EVALUASI MODEL AI LIVE
        // ==============================================================
        const btnRunBenchmark = document.getElementById('btn-run-live-benchmark');
        const benchContainer = document.getElementById('mon-benchmark-container');

        if (btnRunBenchmark) {
            btnRunBenchmark.addEventListener('click', async () => {
                btnRunBenchmark.disabled = true;
                const origText = btnRunBenchmark.innerHTML;
                btnRunBenchmark.innerHTML = '<span class="inline-block animate-spin mr-1">⟳</span> Menguji...';

                try {
                    const response = await fetch('/admin/monitoring/evaluate', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                        }
                    });

                    const res = await response.json();
                    if (!response.ok || !res.success) {
                        throw new Error(res.message || 'Gagal menjalankan evaluasi.');
                    }

                    if (res.yolo_vision) {
                        const yAccEl = document.getElementById('mon-yolo-acc');
                        if (yAccEl && res.yolo_vision.top1_accuracy !== null) {
                            yAccEl.textContent = (parseFloat(res.yolo_vision.top1_accuracy) * 100).toFixed(1) + '%';
                        }
                        const ySampEl = document.getElementById('mon-yolo-samples');
                        if (ySampEl) {
                            const tot = (res.yolo_vision.total_train_images || 0) + (res.yolo_vision.total_val_images || 0);
                            ySampEl.textContent = tot + ' Foto';
                        }
                        const monVisionBadge = document.getElementById('mon-badge-vision');
                        if (monVisionBadge && res.yolo_vision.active_engine) {
                            monVisionBadge.textContent = 'Vision: ' + res.yolo_vision.active_engine;
                        }
                    }

                    if (benchContainer && res.benchmark) {
                        benchContainer.classList.remove('hidden');
                        const bench = res.benchmark;
                        const elSampel = document.getElementById('bench-sampel');
                        const elAcc = document.getElementById('bench-acc');
                        const elPrec = document.getElementById('bench-prec');
                        const elRec = document.getElementById('bench-rec');
                        const elF1 = document.getElementById('bench-f1');
                        const elR2 = document.getElementById('bench-r2');
                        const elRmse = document.getElementById('bench-rmse');
                        const elMae = document.getElementById('bench-mae');
                        const elTime = document.getElementById('mon-benchmark-time');
                        const elRows = document.getElementById('mon-benchmark-rows');
                        const elCmRows = document.getElementById('bench-cm-rows');
                        const elMetricsRows = document.getElementById('bench-metrics-rows');

                        if (elSampel) elSampel.textContent = bench.total_sampel + ' Rumah';
                        if (elAcc) elAcc.textContent = bench.overall_accuracy_pct || '-';
                        if (elPrec) elPrec.textContent = bench.macro_precision_pct || '-';
                        if (elRec) elRec.textContent = bench.macro_recall_pct || '-';
                        if (elF1) elF1.textContent = bench.macro_f1_pct || '-';
                        if (elR2) elR2.textContent = bench.r_squared_pct;
                        if (elRmse) elRmse.textContent = bench.root_mean_squared_error;
                        if (elMae) elMae.textContent = bench.mean_absolute_error;
                        if (elTime) elTime.textContent = bench.waktu_pengujian;

                        // 1. Render Confusion Matrix 4x4
                        if (elCmRows && bench.confusion_matrix) {
                            const cm = bench.confusion_matrix;
                            const dKeys = ['desil_1', 'desil_2', 'desil_3', 'desil_4'];
                            const labels = {
                                'desil_1': { name: 'Desil 1 (PKH)', color: 'text-rose-700' },
                                'desil_2': { name: 'Desil 2 (BPNT)', color: 'text-amber-700' },
                                'desil_3': { name: 'Desil 3 (CPP)', color: 'text-blue-700' },
                                'desil_4': { name: 'Desil 4 (Mandiri)', color: 'text-emerald-700' }
                            };
                            elCmRows.innerHTML = dKeys.map(actKey => {
                                const row = cm[actKey] || {};
                                return `
                                <tr>
                                    <td class="py-1.5 px-2 text-left font-bold ${labels[actKey].color}">${labels[actKey].name}</td>
                                    ${dKeys.map(predKey => {
                                        const count = row[predKey] || 0;
                                        const isDiag = actKey === predKey;
                                        return `<td class="py-1.5 px-2 ${isDiag ? (count > 0 ? 'bg-emerald-50 text-emerald-700 font-bold' : 'font-semibold text-slate-700') : (count > 0 ? 'bg-rose-50 text-rose-600 font-semibold' : 'text-slate-300')}">${count}</td>`;
                                    }).join('')}
                                </tr>`;
                            }).join('');
                        }

                        // 2. Render Tabel Metrik Performa per Desil
                        if (elMetricsRows && bench.metrics_per_desil) {
                            const mData = bench.metrics_per_desil;
                            const dKeys = ['desil_1', 'desil_2', 'desil_3', 'desil_4'];
                            elMetricsRows.innerHTML = dKeys.map(k => {
                                const item = mData[k];
                                if (!item) return '';
                                return `
                                <tr class="hover:bg-slate-50">
                                    <td class="py-1.5 px-2 font-medium text-slate-900">${item.nama || k}</td>
                                    <td class="py-1.5 px-2 text-center text-slate-600">${item.support || item.support_test || 0}</td>
                                    <td class="py-1.5 px-2 text-center font-bold text-emerald-600">${item.precision_pct || '-'}</td>
                                    <td class="py-1.5 px-2 text-center font-bold text-purple-600">${item.recall_pct || '-'}</td>
                                    <td class="py-1.5 px-2 text-center font-bold text-blue-600">${item.f1_pct || '-'}</td>
                                </tr>`;
                            }).join('');
                        }

                        // 3. Render Tabel Sampel Komparasi Residu
                        if (elRows && bench.sampel_komparasi) {
                            elRows.innerHTML = '';
                            const desilBadges = {
                                'desil_1': '<span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Desil 1 (PKH)</span>',
                                'desil_2': '<span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Desil 2 (BPNT)</span>',
                                'desil_3': '<span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-blue-50 text-blue-700 border border-blue-200">Desil 3 (CPP)</span>',
                                'desil_4': '<span class="px-1.5 py-0.5 rounded text-[9px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Desil 4 (Mandiri)</span>',
                            };

                            bench.sampel_komparasi.forEach(s => {
                                const tr = document.createElement('tr');
                                tr.className = 'hover:bg-slate-50 transition-colors';
                                const bAct = desilBadges[s.actual_desil] || s.actual_desil;
                                const bPred = desilBadges[s.predicted_desil] || s.predicted_desil;
                                const isMatch = s.status === 'Tepat Desil';

                                tr.innerHTML = `
                                    <td class="py-2 px-3 font-sans font-medium text-slate-800">${s.nama}</td>
                                    <td class="py-2 px-3 text-slate-500">${s.vektor}</td>
                                    <td class="py-2 px-3 font-semibold text-slate-900">${s.actual}</td>
                                    <td class="py-2 px-3 font-semibold text-blue-600">${s.predicted}</td>
                                    <td class="py-2 px-3">${bAct}</td>
                                    <td class="py-2 px-3">${bPred}</td>
                                    <td class="py-2 px-3 ${s.residual === 0 ? 'text-slate-400' : (s.residual > 0 ? 'text-emerald-600' : 'text-amber-600')}">${s.residual > 0 ? '+' : ''}${s.residual}</td>
                                    <td class="py-2 px-3">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold ${isMatch ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-amber-100 text-amber-800 border border-amber-300'}">
                                            ${isMatch ? '✓ Tepat Desil' : '⚠ Selisih Desil'}
                                        </span>
                                    </td>
                                `;
                                elRows.appendChild(tr);
                            });
                        }
                    }

                    triggerToast('✓ ' + res.message);

                } catch (err) {
                    triggerToast('Gagal evaluasi live: ' + err.message);
                } finally {
                    btnRunBenchmark.disabled = false;
                    btnRunBenchmark.innerHTML = origText;
                }
            });
        }

        // Delegasi Event untuk Tombol "Aktifkan Model" di Tabel Monitoring
        document.addEventListener('click', async (e) => {
            const btnSwitch = e.target.closest('.btn-switch-model');
            if (!btnSwitch) return;

            const modelId = btnSwitch.getAttribute('data-model-id');
            if (!modelId) return;

            btnSwitch.disabled = true;
            btnSwitch.textContent = 'Mengaktifkan...';

            try {
                const response = await fetch(`/admin/monitoring/switch/${modelId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                    }
                });

                const res = await response.json();
                if (!response.ok || !res.success) {
                    throw new Error(res.message || 'Gagal mengubah model.');
                }

                triggerToast('✓ ' + res.message);

                // Update UI Monitoring
                const badgeModel = document.getElementById('mon-badge-model-id');
                if (badgeModel) badgeModel.textContent = 'OLS Aktif: #' + res.model.id_model;

                const valR2 = document.getElementById('mon-val-r2');
                if (valR2) valR2.textContent = (res.model.akurasi_r_squared * 100).toFixed(1) + '%';

                const subR2 = document.getElementById('mon-sub-r2');
                if (subR2) subR2.textContent = parseFloat(res.model.akurasi_r_squared).toFixed(4) + ' koefisien determinasi';

                const badgeVersi = document.getElementById('mon-badge-versi');
                if (badgeVersi) badgeVersi.textContent = 'Model #' + res.model.id_model;

                if (res.training) {
                    const valMae = document.getElementById('mon-val-mae');
                    if (valMae && res.training.mean_absolute_error !== null) {
                        valMae.textContent = parseFloat(res.training.mean_absolute_error).toFixed(4);
                    }
                    const subMae = document.getElementById('mon-sub-mae');
                    if (subMae && res.training.mean_squared_error !== null) {
                        subMae.textContent = 'MSE: ' + parseFloat(res.training.mean_squared_error).toFixed(4) + ' residual';
                    }
                    const valSampel = document.getElementById('mon-val-sampel');
                    if (valSampel) valSampel.textContent = res.training.jumlah_sampel + ' Baris';

                    const subSampel = document.getElementById('mon-sub-sampel');
                    if (subSampel) subSampel.textContent = 'Split ' + (res.training.split_ratio || '80:20') + ' - Format: ' + (res.training.format_dataset || 'DATABASE').toUpperCase();

                    const formulaText = document.getElementById('mon-formula-text');
                    if (formulaText) formulaText.textContent = '';
                }

                // Update koefisien breakdown di monitoring
                const b0El = document.getElementById('mon-b0');
                if (b0El) b0El.textContent = parseFloat(res.model.konstanta).toFixed(4);

                let koef = {};
                try {
                    koef = typeof res.model.koefisien === 'string' ? JSON.parse(res.model.koefisien) : (res.model.koefisien || {});
                } catch (ignore) {}

                const b1El = document.getElementById('mon-b1');
                if (b1El) b1El.textContent = parseFloat(koef.depan ?? (koef.dinding ?? 1.0)).toFixed(4);
                const b2El = document.getElementById('mon-b2');
                if (b2El) b2El.textContent = parseFloat(koef.samping_kiri ?? (koef.lantai ?? 1.0)).toFixed(4);
                const b3El = document.getElementById('mon-b3');
                if (b3El) b3El.textContent = parseFloat(koef.samping_kanan ?? (koef.ruang_tamu ?? 1.0)).toFixed(4);
                const b4El = document.getElementById('mon-b4');
                if (b4El) b4El.textContent = parseFloat(koef.belakang ?? (koef.listrik ?? 1.0)).toFixed(4);

                // Sinkronisasi activeModelParams ke modul Prediksi
                activeModelParams.b0 = parseFloat(res.model.konstanta) || 0.0;
                activeModelParams.b1 = parseFloat(koef.depan ?? (koef.dinding ?? 1.0)) || 1.0;
                activeModelParams.b2 = parseFloat(koef.samping_kiri ?? (koef.lantai ?? 1.0)) || 1.0;
                activeModelParams.b3 = parseFloat(koef.samping_kanan ?? (koef.ruang_tamu ?? 1.0)) || 1.0;
                activeModelParams.b4 = parseFloat(koef.belakang ?? (koef.listrik ?? 1.0)) || 1.0;
                activeModelParams.id = res.model.id_model;

                const predModelBadge = document.getElementById('pred-model-badge');
                if (predModelBadge) predModelBadge.textContent = 'OLS: #' + res.model.id_model;
                const predOlsStatus = document.getElementById('pred-ols-status-badge');
                if (predOlsStatus) predOlsStatus.textContent = 'OLS #' + res.model.id_model;

                if (typeof calculatePrediction === 'function' && valX1 && valX1.value !== '') {
                    calculatePrediction();
                }

                // Update styling baris tabel
                const tableBody = document.getElementById('mon-table-body');
                if (tableBody) {
                    tableBody.querySelectorAll('tr').forEach(row => {
                        row.classList.remove('bg-emerald-50/20');
                        const statusCell = row.cells[5];
                        const actionCell = row.cells[6];
                        const idInRow = row.querySelector('td:first-child .font-mono')?.textContent?.replace('#', '').trim();

                        if (idInRow === String(res.model.id_model)) {
                            row.classList.add('bg-emerald-50/20');
                            if (statusCell) {
                                statusCell.innerHTML = '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-bold border border-emerald-200"><span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span> Aktif Digunakan</span>';
                            }
                            if (actionCell) {
                                actionCell.innerHTML = '<span class="text-[11px] text-emerald-600 font-semibold font-mono">Model Utama</span>';
                            }
                        } else {
                            if (statusCell && !statusCell.textContent.includes('Arsip')) {
                                statusCell.innerHTML = '<span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-semibold">Arsip Histori</span>';
                            }
                            if (actionCell && idInRow && !actionCell.querySelector('button')) {
                                actionCell.innerHTML = `<button type="button" data-model-id="${idInRow}" class="btn-switch-model px-2.5 py-1 text-[11px] font-medium rounded-lg bg-white border border-slate-300 hover:border-slate-900 text-slate-700 hover:text-slate-900 transition-colors shadow-2xs cursor-pointer">Aktifkan Model</button>`;
                            }
                        }
                    });
                }

            } catch (err) {
                triggerToast('Gagal mengaktifkan model: ' + err.message);
                btnSwitch.disabled = false;
                btnSwitch.textContent = 'Aktifkan Model';
            }
        });

        // ==============================================================
        // USE CASE 6: MANAJEMEN KRITERIA, BOBOT POIN & REGULASI
        // ==============================================================
        const filterKriteriaKategori = document.getElementById('filter-kriteria-kategori');
        const modalEditKriteria = document.getElementById('modal-edit-kriteria');
        const modalTambahKriteria = document.getElementById('modal-tambah-kriteria');
        const modalBatchIndikator = document.getElementById('modal-batch-indikator');

        // Filter Tabel Kriteria
        if (filterKriteriaKategori) {
            filterKriteriaKategori.addEventListener('change', () => {
                const val = filterKriteriaKategori.value;
                const rows = document.querySelectorAll('#table-kriteria-body .kriteria-row');
                let visible = 0;
                rows.forEach(r => {
                    const kat = r.getAttribute('data-kategori');
                    if (val === 'all' || kat === val) {
                        r.classList.remove('hidden');
                        visible++;
                    } else {
                        r.classList.add('hidden');
                    }
                });
                const countBadge = document.getElementById('kriteria-total-count');
                if (countBadge) countBadge.textContent = visible + ' Pilihan';
            });
        }

        // Helper fungsi sinkronisasi kartu indikator di atas
        function refreshCardIndikator(namaIndikator) {
            const card = document.querySelector(`.card-indikator[data-indikator="${namaIndikator}"]`);
            if (!card) return;

            const rows = document.querySelectorAll(`#table-kriteria-body .kriteria-row[data-kategori="${namaIndikator}"]`);
            let maxPoin = 0;
            const subList = card.querySelector('.sub-items-list');
            if (subList) subList.innerHTML = '';

            rows.forEach(r => {
                const id = r.getAttribute('data-id');
                const kondisi = r.querySelector('.col-sub-kondisi')?.textContent?.trim() || '';
                const bobotText = r.querySelector('.col-bobot-poin')?.textContent?.trim() || '0';
                const poin = parseInt(bobotText.replace(/[^0-9]/g, ''), 10) || 0;
                if (poin > maxPoin) maxPoin = poin;

                if (subList) {
                    const li = document.createElement('li');
                    li.className = 'flex items-center justify-between py-0.5 border-b border-slate-200/50 last:border-none';
                    li.setAttribute('data-id', id);
                    li.innerHTML = `
                        <span class="truncate pr-1 text-slate-600 sub-kondisi-label" title="${kondisi}">${kondisi}</span>
                        <span class="font-mono font-semibold text-slate-900 shrink-0 sub-bobot-label">${poin} Poin</span>
                    `;
                    subList.appendChild(li);
                }
            });

            const maxText = card.querySelector('.max-bobot-text');
            if (maxText) maxText.textContent = maxPoin + ' Poin';

            const countText = card.querySelector('.sub-count-label');
            if (countText) countText.textContent = rows.length + ' Pilihan';
        }

        // 1. TAMBAH PARAMETER KRITERIA
        const btnOpenTambahKriteria = document.getElementById('btn-tambah-kriteria-modal');
        const btnCloseTambahKriteria = document.getElementById('btn-close-modal-tambah-kriteria');
        const btnCancelTambahKriteria = document.getElementById('btn-cancel-tambah-kriteria');
        const formTambahKriteria = document.getElementById('form-tambah-kriteria');

        function openModalTambahKriteria() {
            if (modalTambahKriteria) {
                modalTambahKriteria.classList.remove('hidden');
                modalTambahKriteria.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }
        }

        function closeModalTambahKriteria() {
            if (modalTambahKriteria) {
                modalTambahKriteria.classList.add('hidden');
                modalTambahKriteria.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }
        }

        if (btnOpenTambahKriteria) btnOpenTambahKriteria.addEventListener('click', openModalTambahKriteria);
        if (btnCloseTambahKriteria) btnCloseTambahKriteria.addEventListener('click', closeModalTambahKriteria);
        if (btnCancelTambahKriteria) btnCancelTambahKriteria.addEventListener('click', closeModalTambahKriteria);
        if (modalTambahKriteria) {
            modalTambahKriteria.addEventListener('click', (e) => {
                if (e.target === modalTambahKriteria) closeModalTambahKriteria();
            });
        }

        if (formTambahKriteria) {
            formTambahKriteria.addEventListener('submit', async (e) => {
                e.preventDefault();
                const btnSave = document.getElementById('btn-save-tambah-kriteria');
                btnSave.disabled = true;
                btnSave.textContent = 'Menyimpan...';

                const formData = new FormData(formTambahKriteria);
                const payload = Object.fromEntries(formData.entries());

                try {
                    const response = await fetch('/admin/kriteria', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                        },
                        body: JSON.stringify(payload)
                    });

                    const res = await response.json();
                    if (!response.ok || !res.success) {
                        throw new Error(res.message || 'Gagal menambahkan parameter kriteria.');
                    }

                    const tbody = document.getElementById('table-kriteria-body');
                    const emptyRow = document.getElementById('empty-kriteria-row');
                    if (emptyRow) emptyRow.remove();

                    const tr = document.createElement('tr');
                    tr.className = 'hover:bg-slate-50/60 transition-colors kriteria-row bg-emerald-50/20';
                    tr.setAttribute('data-id', res.data.id_kriteria);
                    tr.setAttribute('data-kategori', res.data.nama_indikator);

                    const katColor = res.data.nama_indikator.includes('Dinding') ? 'bg-amber-50 text-amber-700 border border-amber-200' :
                        (res.data.nama_indikator.includes('Lantai') ? 'bg-blue-50 text-blue-700 border border-blue-200' :
                        (res.data.nama_indikator.includes('Ruang') ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-purple-50 text-purple-700 border border-purple-200'));

                    tr.innerHTML = `
                        <td class="py-3 px-3 font-mono text-slate-500">#${res.data.id_kriteria}</td>
                        <td class="py-3 px-3">
                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-semibold ${katColor}">
                                ${res.data.nama_indikator}
                            </span>
                        </td>
                        <td class="py-3 px-3 font-medium text-slate-900 col-sub-kondisi">${res.data.sub_kondisi}</td>
                        <td class="py-3 px-3 font-mono font-bold text-slate-900 text-sm col-bobot-poin">
                            +${parseInt(res.data.bobot_poin)} Poin
                        </td>
                        <td class="py-3 px-3 text-right">
                            <div class="inline-flex items-center gap-1.5 justify-end">
                                <button type="button" class="btn-edit-kriteria p-1.5 rounded-lg border border-slate-200 hover:bg-slate-100 text-slate-600 hover:text-slate-900 transition-colors cursor-pointer"
                                        title="Ubah Parameter Ini"
                                        data-id="${res.data.id_kriteria}"
                                        data-indikator="${res.data.nama_indikator}"
                                        data-kondisi="${res.data.sub_kondisi}"
                                        data-bobot="${parseInt(res.data.bobot_poin)}">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </button>
                                <button type="button" class="btn-delete-kriteria p-1.5 rounded-lg border border-slate-200 hover:bg-rose-50 hover:border-rose-300 text-slate-400 hover:text-rose-600 transition-colors cursor-pointer"
                                        title="Hapus Parameter"
                                        data-id="${res.data.id_kriteria}"
                                        data-kondisi="${res.data.sub_kondisi}">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    `;
                    tbody.appendChild(tr);

                    refreshCardIndikator(res.data.nama_indikator);
                    const countBadge = document.getElementById('kriteria-total-count');
                    if (countBadge) {
                        const totalRows = document.querySelectorAll('#table-kriteria-body .kriteria-row').length;
                        countBadge.textContent = totalRows + ' Pilihan';
                    }

                    formTambahKriteria.reset();
                    closeModalTambahKriteria();
                    triggerToast('✓ ' + res.message);
                } catch (err) {
                    triggerToast('Gagal: ' + err.message);
                } finally {
                    btnSave.disabled = false;
                    btnSave.textContent = 'Simpan Parameter Baru';
                }
            });
        }

        // 2. MODAL EDIT KRITERIA (TUNGGAL)
        const btnCloseEditKriteria = document.getElementById('btn-close-modal-edit-kriteria');
        const btnCancelEditKriteria = document.getElementById('btn-cancel-edit-kriteria');
        const formEditKriteria = document.getElementById('form-edit-kriteria');

        function openModalEditKriteria() {
            if (modalEditKriteria) {
                modalEditKriteria.classList.remove('hidden');
                modalEditKriteria.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }
        }

        function closeModalEditKriteria() {
            if (modalEditKriteria) {
                modalEditKriteria.classList.add('hidden');
                modalEditKriteria.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }
        }

        if (btnCloseEditKriteria) btnCloseEditKriteria.addEventListener('click', closeModalEditKriteria);
        if (btnCancelEditKriteria) btnCancelEditKriteria.addEventListener('click', closeModalEditKriteria);
        if (modalEditKriteria) {
            modalEditKriteria.addEventListener('click', (e) => {
                if (e.target === modalEditKriteria) closeModalEditKriteria();
            });
        }

        if (formEditKriteria) {
            formEditKriteria.addEventListener('submit', async (e) => {
                e.preventDefault();
                const id = document.getElementById('edit-kriteria-id')?.value;
                if (!id) return;

                const btnSave = document.getElementById('btn-save-edit-kriteria');
                btnSave.disabled = true;
                btnSave.textContent = 'Menyimpan...';

                const formData = new FormData(formEditKriteria);
                const payload = Object.fromEntries(formData.entries());

                try {
                    const response = await fetch(`/admin/kriteria/${id}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                        },
                        body: JSON.stringify(payload)
                    });

                    const res = await response.json();
                    if (!response.ok || !res.success) {
                        throw new Error(res.message || 'Gagal memperbarui parameter kriteria.');
                    }

                    const row = document.querySelector(`#table-kriteria-body .kriteria-row[data-id="${id}"]`);
                    if (row) {
                        row.setAttribute('data-kategori', res.data.nama_indikator);
                        const colKondisi = row.querySelector('.col-sub-kondisi');
                        const colBobot = row.querySelector('.col-bobot-poin');
                        const editBtn = row.querySelector('.btn-edit-kriteria');

                        if (colKondisi) colKondisi.textContent = res.data.sub_kondisi;
                        if (colBobot) colBobot.textContent = '+' + parseInt(res.data.bobot_poin) + ' Poin';
                        if (editBtn) {
                            editBtn.setAttribute('data-kondisi', res.data.sub_kondisi);
                            editBtn.setAttribute('data-bobot', parseInt(res.data.bobot_poin));
                            editBtn.setAttribute('data-indikator', res.data.nama_indikator);
                        }
                    }

                    refreshCardIndikator(res.data.nama_indikator);
                    closeModalEditKriteria();
                    triggerToast('✓ ' + res.message);
                } catch (err) {
                    triggerToast('Gagal: ' + err.message);
                } finally {
                    btnSave.disabled = false;
                    btnSave.textContent = 'Simpan Perubahan';
                }
            });
        }

        // 3. MODAL KELOLA BOBOT INDIKATOR MASSAL (BATCH)
        const btnCloseBatch = document.getElementById('btn-close-modal-batch');
        const btnCancelBatch = document.getElementById('btn-cancel-batch');
        const formBatchKriteria = document.getElementById('form-batch-kriteria');

        function openModalBatch() {
            if (modalBatchIndikator) {
                modalBatchIndikator.classList.remove('hidden');
                modalBatchIndikator.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }
        }

        function closeModalBatch() {
            if (modalBatchIndikator) {
                modalBatchIndikator.classList.add('hidden');
                modalBatchIndikator.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }
        }

        if (btnCloseBatch) btnCloseBatch.addEventListener('click', closeModalBatch);
        if (btnCancelBatch) btnCancelBatch.addEventListener('click', closeModalBatch);
        if (modalBatchIndikator) {
            modalBatchIndikator.addEventListener('click', (e) => {
                if (e.target === modalBatchIndikator) closeModalBatch();
            });
        }

        if (formBatchKriteria) {
            formBatchKriteria.addEventListener('submit', async (e) => {
                e.preventDefault();
                const btnSave = document.getElementById('btn-save-batch');
                btnSave.disabled = true;
                btnSave.textContent = 'Menyimpan...';

                const inputs = formBatchKriteria.querySelectorAll('.batch-item-row');
                const items = [];
                let indikatorName = '';

                inputs.forEach(row => {
                    const id = row.getAttribute('data-id');
                    const kondisi = row.querySelector('.batch-kondisi-input')?.value || '';
                    const bobot = row.querySelector('.batch-bobot-input')?.value || 0;
                    indikatorName = row.getAttribute('data-indikator') || indikatorName;
                    items.push({
                        id_kriteria: parseInt(id),
                        sub_kondisi: kondisi,
                        bobot_poin: parseFloat(bobot)
                    });
                });

                try {
                    const response = await fetch('/admin/kriteria/batch', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ items })
                    });

                    const res = await response.json();
                    if (!response.ok || !res.success) {
                        throw new Error(res.message || 'Gagal menyimpan batch bobot.');
                    }

                    // Sinkronisasi tabel
                    items.forEach(it => {
                        const tr = document.querySelector(`#table-kriteria-body .kriteria-row[data-id="${it.id_kriteria}"]`);
                        if (tr) {
                            const colKondisi = tr.querySelector('.col-sub-kondisi');
                            const colBobot = tr.querySelector('.col-bobot-poin');
                            const editBtn = tr.querySelector('.btn-edit-kriteria');
                            if (colKondisi) colKondisi.textContent = it.sub_kondisi;
                            if (colBobot) colBobot.textContent = '+' + parseInt(it.bobot_poin) + ' Poin';
                            if (editBtn) {
                                editBtn.setAttribute('data-kondisi', it.sub_kondisi);
                                editBtn.setAttribute('data-bobot', parseInt(it.bobot_poin));
                            }
                        }
                    });

                    if (indikatorName) refreshCardIndikator(indikatorName);
                    closeModalBatch();
                    triggerToast('✓ ' + res.message);
                } catch (err) {
                    triggerToast('Gagal: ' + err.message);
                } finally {
                    btnSave.disabled = false;
                    btnSave.textContent = 'Simpan Semua Bobot';
                }
            });
        }

        // Delegasi Klik Tombol Kriteria: Edit, Hapus, Kelola Batch Card
        document.addEventListener('click', async (e) => {
            // A. Klik Edit Parameter Tunggal
            const btnEdit = e.target.closest('.btn-edit-kriteria');
            if (btnEdit) {
                const id = btnEdit.getAttribute('data-id');
                const indikator = btnEdit.getAttribute('data-indikator');
                const kondisi = btnEdit.getAttribute('data-kondisi');
                const bobot = btnEdit.getAttribute('data-bobot');

                document.getElementById('edit-kriteria-id').value = id;
                document.getElementById('edit-kriteria-id-label').textContent = `ID Parameter #${id}`;
                document.getElementById('edit-kriteria-indikator').value = indikator;
                document.getElementById('edit-kriteria-kondisi').value = kondisi;
                document.getElementById('edit-kriteria-bobot').value = bobot;

                openModalEditKriteria();
            }

            // B. Klik Hapus Parameter
            const btnDelete = e.target.closest('.btn-delete-kriteria');
            if (btnDelete) {
                const id = btnDelete.getAttribute('data-id');
                const kondisi = btnDelete.getAttribute('data-kondisi') || 'parameter ini';

                const confirmed = await window.confirmModal({
                    title: 'Hapus Parameter Kriteria',
                    message: `Apakah Anda yakin ingin menghapus parameter '${kondisi}'? Perubahan akan mempengaruhi bobot kalkulasi bansos.`,
                    type: 'danger',
                    confirmText: 'Ya, Hapus Parameter',
                    cancelText: 'Batal'
                });
                if (!confirmed) return;

                btnDelete.disabled = true;
                try {
                    const response = await fetch(`/admin/kriteria/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                        }
                    });

                    const res = await response.json();
                    if (!response.ok || !res.success) {
                        throw new Error(res.message || 'Gagal menghapus parameter.');
                    }

                    const row = btnDelete.closest('tr');
                    const kategori = row?.getAttribute('data-kategori');
                    if (row) {
                        row.remove();
                        if (kategori) refreshCardIndikator(kategori);

                        const remaining = document.querySelectorAll('#table-kriteria-body .kriteria-row').length;
                        const countBadge = document.getElementById('kriteria-total-count');
                        if (countBadge) countBadge.textContent = remaining + ' Pilihan';

                        if (remaining === 0) {
                            const tbody = document.getElementById('table-kriteria-body');
                            if (tbody) {
                                tbody.innerHTML = '<tr id="empty-kriteria-row"><td colspan="5" class="py-6 text-center text-slate-400">Belum ada data kriteria yang tersimpan.</td></tr>';
                            }
                        }
                    }

                    triggerToast('✓ ' + res.message);
                } catch (err) {
                    triggerToast('Gagal: ' + err.message);
                    btnDelete.disabled = false;
                }
            }

            // C. Klik Kelola Indikator Massal (Dari Card di Bagian Atas)
            const btnKelola = e.target.closest('.btn-kelola-indikator');
            if (btnKelola) {
                const indikator = btnKelola.getAttribute('data-indikator');
                if (!indikator) return;

                const rows = document.querySelectorAll(`#table-kriteria-body .kriteria-row[data-kategori="${indikator}"]`);
                const container = document.getElementById('batch-items-container');
                const title = document.getElementById('batch-modal-title');
                if (title) title.textContent = `Kelola Bobot: ${indikator}`;
                if (container) container.innerHTML = '';

                let maxPoin = 0;
                rows.forEach(r => {
                    const id = r.getAttribute('data-id');
                    const kondisi = r.querySelector('.col-sub-kondisi')?.textContent?.trim() || '';
                    const bobotText = r.querySelector('.col-bobot-poin')?.textContent?.trim() || '0';
                    const poin = parseInt(bobotText.replace(/[^0-9]/g, ''), 10) || 0;
                    if (poin > maxPoin) maxPoin = poin;

                    if (container) {
                        const itemDiv = document.createElement('div');
                        itemDiv.className = 'batch-item-row p-3 rounded-xl border border-slate-200 bg-slate-50/70 space-y-2';
                        itemDiv.setAttribute('data-id', id);
                        itemDiv.setAttribute('data-indikator', indikator);
                        itemDiv.innerHTML = `
                            <div class="flex items-center justify-between text-xs font-semibold text-slate-800">
                                <span class="font-mono text-slate-400 text-[10px]">#${id}</span>
                                <span class="text-[10px] text-slate-500">Kategori: ${indikator}</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                <div class="sm:col-span-2">
                                    <label class="block text-[10px] text-slate-500 mb-0.5">Deskripsi Kondisi</label>
                                    <input type="text" class="batch-kondisi-input w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs bg-white" value="${kondisi}" required>
                                </div>
                                <div>
                                    <label class="block text-[10px] text-slate-500 mb-0.5">Bobot Poin</label>
                                    <div class="relative">
                                        <input type="number" min="0" max="100" class="batch-bobot-input w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-xs font-mono font-bold bg-white" value="${poin}" required>
                                        <span class="absolute right-2 top-1.5 text-[10px] text-slate-400 font-mono">Poin</span>
                                    </div>
                                </div>
                            </div>
                        `;
                        container.appendChild(itemDiv);
                    }
                });

                const totalPreview = document.getElementById('batch-total-preview');
                if (totalPreview) totalPreview.textContent = `Poin Tertinggi Saat Ini: ${maxPoin} Poin`;

                openModalBatch();
            }
        });

        // 4. MANAJEMEN 3 KARTU DESIL (LANDASAN HUKUM & PENYALURAN RESMI -> /kriteria)
        const modalRegulasiDesil = document.getElementById('modal-regulasi-desil');
        const btnTambahRegulasi = document.getElementById('btn-tambah-regulasi-modal');
        const btnCloseRegulasi = document.getElementById('btn-close-modal-regulasi');
        const btnCancelRegulasi = document.getElementById('btn-cancel-regulasi');
        const formRegulasiDesil = document.getElementById('form-regulasi-desil');

        const regulasiThemeMap = {
            rose: { bar: 'bg-rose-500', badge: 'bg-rose-600 text-white', box: 'bg-rose-50/70 border-rose-100 text-rose-800' },
            amber: { bar: 'bg-amber-500', badge: 'bg-amber-600 text-white', box: 'bg-amber-50/70 border-amber-100 text-amber-800' },
            blue: { bar: 'bg-blue-700', badge: 'bg-blue-900 text-white', box: 'bg-blue-50/70 border-blue-100 text-blue-900' },
            emerald: { bar: 'bg-emerald-600', badge: 'bg-emerald-700 text-white', box: 'bg-emerald-50/70 border-emerald-100 text-emerald-800' },
            indigo: { bar: 'bg-indigo-600', badge: 'bg-indigo-700 text-white', box: 'bg-indigo-50/70 border-indigo-100 text-indigo-800' }
        };

        function openModalRegulasi() {
            if (modalRegulasiDesil) {
                modalRegulasiDesil.classList.remove('hidden');
                modalRegulasiDesil.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }
        }

        function closeModalRegulasi() {
            if (modalRegulasiDesil) {
                modalRegulasiDesil.classList.add('hidden');
                modalRegulasiDesil.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }
        }

        if (btnCloseRegulasi) btnCloseRegulasi.addEventListener('click', closeModalRegulasi);
        if (btnCancelRegulasi) btnCancelRegulasi.addEventListener('click', closeModalRegulasi);
        if (modalRegulasiDesil) {
            modalRegulasiDesil.addEventListener('click', (e) => {
                if (e.target === modalRegulasiDesil) closeModalRegulasi();
            });
        }

        if (btnTambahRegulasi) {
            btnTambahRegulasi.addEventListener('click', () => {
                document.getElementById('regulasi-modal-title').textContent = 'Tambah Kartu Desil & Penyaluran Resmi';
                document.getElementById('reg-id').value = '';
                document.getElementById('reg-kode').value = 'desil_' + (document.querySelectorAll('.regulasi-desil-card').length + 1);
                document.getElementById('reg-kode').readOnly = false;
                document.getElementById('reg-urutan').value = document.querySelectorAll('.regulasi-desil-card').length + 1;
                document.getElementById('reg-warna').value = 'rose';
                document.getElementById('reg-badge').value = '';
                document.getElementById('reg-lembaga').value = '';
                document.getElementById('reg-judul').value = '';
                document.getElementById('reg-label-alokasi').value = '';
                document.getElementById('reg-nilai-alokasi').value = '';
                document.getElementById('reg-satuan-alokasi').value = '/ Bulan';
                document.getElementById('reg-deskripsi').value = '';
                document.getElementById('reg-dasar-hukum').value = '';
                document.getElementById('reg-aktif').checked = true;
                openModalRegulasi();
            });
        }

        function renderOrUpdateRegulasiCard(reg, isNew = false) {
            const container = document.getElementById('cards-regulasi-desil-container');
            if (!container) return;
            const theme = regulasiThemeMap[reg.warna] || regulasiThemeMap.rose;
            let cardEl = container.querySelector(`.regulasi-desil-card[data-id="${reg.id}"]`);

            if (!cardEl && isNew) {
                cardEl = document.createElement('div');
                cardEl.className = 'relative rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs flex flex-col justify-between overflow-hidden regulasi-desil-card';
                cardEl.setAttribute('data-id', reg.id);
                container.appendChild(cardEl);
            }
            if (!cardEl) return;

            const satuanHtml = reg.satuan_alokasi ? `<span class="font-semibold opacity-80">${reg.satuan_alokasi}</span>` : '';
            cardEl.innerHTML = `
                <div class="absolute top-0 left-0 right-0 h-1 ${theme.bar} card-reg-bar"></div>
                <div class="pt-1 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[10px] font-bold ${theme.badge} card-reg-badge">${reg.badge_desil}</span>
                        <span class="inline-flex items-center rounded-md border border-slate-200 bg-slate-50 px-2 py-0.5 text-[10px] font-semibold text-slate-700 card-reg-lembaga">${reg.lembaga}</span>
                    </div>
                    <h4 class="text-xs font-bold text-slate-900 leading-snug card-reg-judul">${reg.judul}</h4>
                    <div class="rounded-xl border p-2.5 flex items-center justify-between text-[11px] ${theme.box} card-reg-alokasi-box">
                        <span class="font-bold uppercase tracking-wide card-reg-label-alokasi">${reg.label_alokasi}</span>
                        <span class="font-extrabold card-reg-nilai-wrap">${reg.nilai_alokasi} ${satuanHtml}</span>
                    </div>
                    <p class="text-[11px] text-slate-600 leading-relaxed card-reg-deskripsi">${reg.deskripsi}</p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 space-y-2.5">
                    <div class="text-[10px] text-slate-500 truncate card-reg-dasar">
                        <strong class="text-slate-700">Dasar Hukum:</strong> ${reg.dasar_hukum}
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1 rounded px-2 py-0.5 text-[10px] font-semibold card-reg-status ${reg.status_aktif ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-500 border border-slate-200'}">
                            ${reg.status_aktif ? 'Tampil di /kriteria' : 'Nonaktif'}
                        </span>
                        <div class="inline-flex items-center gap-1.5">
                            <button type="button" class="btn-edit-regulasi-desil p-1.5 rounded-lg border border-slate-200 bg-white hover:bg-blue-50 hover:border-blue-200 text-blue-600 transition-colors cursor-pointer" title="Edit Kartu Desil"></button>
                            <button type="button" class="btn-delete-regulasi-desil p-1.5 rounded-lg border border-slate-200 bg-white hover:bg-rose-50 hover:border-rose-300 text-slate-400 hover:text-rose-600 transition-colors cursor-pointer" title="Hapus Kartu Desil"></button>
                        </div>
                    </div>
                </div>
            `;

            const eBtn = cardEl.querySelector('.btn-edit-regulasi-desil');
            if (eBtn) {
                eBtn.innerHTML = '<svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>';
                eBtn.setAttribute('data-id', reg.id);
                eBtn.setAttribute('data-kode', reg.kode_desil || '');
                eBtn.setAttribute('data-urutan', reg.urutan || 1);
                eBtn.setAttribute('data-badge', reg.badge_desil || '');
                eBtn.setAttribute('data-lembaga', reg.lembaga || '');
                eBtn.setAttribute('data-judul', reg.judul || '');
                eBtn.setAttribute('data-label-alokasi', reg.label_alokasi || '');
                eBtn.setAttribute('data-nilai-alokasi', reg.nilai_alokasi || '');
                eBtn.setAttribute('data-satuan-alokasi', reg.satuan_alokasi || '');
                eBtn.setAttribute('data-deskripsi', reg.deskripsi || '');
                eBtn.setAttribute('data-dasar-hukum', reg.dasar_hukum || '');
                eBtn.setAttribute('data-warna', reg.warna || 'rose');
                eBtn.setAttribute('data-aktif', reg.status_aktif ? '1' : '0');
            }
            const dBtn = cardEl.querySelector('.btn-delete-regulasi-desil');
            if (dBtn) {
                dBtn.innerHTML = '<svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>';
                dBtn.setAttribute('data-id', reg.id);
                dBtn.setAttribute('data-badge', reg.badge_desil || '');
            }
        }

        document.addEventListener('click', async (e) => {
            const btnEditReg = e.target.closest('.btn-edit-regulasi-desil');
            if (btnEditReg) {
                document.getElementById('regulasi-modal-title').textContent = 'Edit Kartu Desil & Penyaluran Resmi';
                document.getElementById('reg-id').value = btnEditReg.getAttribute('data-id') || '';
                document.getElementById('reg-kode').value = btnEditReg.getAttribute('data-kode') || '';
                document.getElementById('reg-kode').readOnly = true;
                document.getElementById('reg-urutan').value = btnEditReg.getAttribute('data-urutan') || '1';
                document.getElementById('reg-warna').value = btnEditReg.getAttribute('data-warna') || 'rose';
                document.getElementById('reg-badge').value = btnEditReg.getAttribute('data-badge') || '';
                document.getElementById('reg-lembaga').value = btnEditReg.getAttribute('data-lembaga') || '';
                document.getElementById('reg-judul').value = btnEditReg.getAttribute('data-judul') || '';
                document.getElementById('reg-label-alokasi').value = btnEditReg.getAttribute('data-label-alokasi') || '';
                document.getElementById('reg-nilai-alokasi').value = btnEditReg.getAttribute('data-nilai-alokasi') || '';
                document.getElementById('reg-satuan-alokasi').value = btnEditReg.getAttribute('data-satuan-alokasi') || '';
                document.getElementById('reg-deskripsi').value = btnEditReg.getAttribute('data-deskripsi') || '';
                document.getElementById('reg-dasar-hukum').value = btnEditReg.getAttribute('data-dasar-hukum') || '';
                document.getElementById('reg-aktif').checked = btnEditReg.getAttribute('data-aktif') === '1';
                openModalRegulasi();
                return;
            }

            const btnDelReg = e.target.closest('.btn-delete-regulasi-desil');
            if (btnDelReg) {
                const id = btnDelReg.getAttribute('data-id');
                const badge = btnDelReg.getAttribute('data-badge') || 'kartu ini';
                const ok = await window.confirmModal({
                    title: 'Hapus Kartu Desil',
                    message: `Yakin ingin menghapus kartu '${badge}'? Kartu ini juga akan hilang dari halaman /kriteria.`,
                    type: 'danger',
                    confirmText: 'Ya, Hapus',
                    cancelText: 'Batal'
                });
                if (!ok) return;

                try {
                    const response = await fetch(`/admin/kriteria/regulasi/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                        }
                    });
                    const res = await response.json();
                    if (!response.ok || !res.success) throw new Error(res.message || 'Gagal menghapus kartu.');
                    btnDelReg.closest('.regulasi-desil-card')?.remove();
                    triggerToast('✓ ' + res.message);
                } catch (err) {
                    triggerToast('Gagal: ' + err.message);
                }
            }
        });

        if (formRegulasiDesil) {
            formRegulasiDesil.addEventListener('submit', async (e) => {
                e.preventDefault();
                const id = document.getElementById('reg-id')?.value;
                const isEdit = !!id;
                const btnSave = document.getElementById('btn-save-regulasi');
                btnSave.disabled = true;
                btnSave.textContent = 'Menyimpan...';

                const payload = {
                    kode_desil: document.getElementById('reg-kode')?.value || '',
                    urutan: parseInt(document.getElementById('reg-urutan')?.value || '1', 10),
                    warna: document.getElementById('reg-warna')?.value || 'rose',
                    badge_desil: document.getElementById('reg-badge')?.value || '',
                    lembaga: document.getElementById('reg-lembaga')?.value || '',
                    judul: document.getElementById('reg-judul')?.value || '',
                    label_alokasi: document.getElementById('reg-label-alokasi')?.value || '',
                    nilai_alokasi: document.getElementById('reg-nilai-alokasi')?.value || '',
                    satuan_alokasi: document.getElementById('reg-satuan-alokasi')?.value || '',
                    deskripsi: document.getElementById('reg-deskripsi')?.value || '',
                    dasar_hukum: document.getElementById('reg-dasar-hukum')?.value || '',
                    status_aktif: document.getElementById('reg-aktif')?.checked ? 1 : 0
                };

                try {
                    const url = isEdit ? `/admin/kriteria/regulasi/${id}` : '/admin/kriteria/regulasi';
                    const response = await fetch(url, {
                        method: isEdit ? 'PUT' : 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                        },
                        body: JSON.stringify(payload)
                    });
                    const res = await response.json();
                    if (!response.ok || !res.success) throw new Error(res.message || 'Gagal menyimpan kartu Desil.');

                    renderOrUpdateRegulasiCard(res.data, !isEdit);
                    closeModalRegulasi();
                    triggerToast('✓ ' + res.message);
                } catch (err) {
                    triggerToast('Gagal: ' + err.message);
                } finally {
                    btnSave.disabled = false;
                    btnSave.textContent = 'Simpan Kartu Desil';
                }
            });
        }

        // ==============================================================
        // USE CASE 7: KELOLA KONTEN FAQ (TAMBAH, EDIT, HAPUS)
        // ==============================================================
        const modalTambahFaq = document.getElementById('modal-tambah-faq');
        const btnOpenTambahFaq = document.getElementById('btn-tambah-faq-modal');
        const btnCloseTambahFaq = document.getElementById('btn-close-modal-tambah-faq');
        const btnCancelTambahFaq = document.getElementById('btn-cancel-tambah-faq');
        const formTambahFaq = document.getElementById('form-tambah-faq');

        const modalEditFaq = document.getElementById('modal-edit-faq');
        const btnCloseEditFaq = document.getElementById('btn-close-modal-edit-faq');
        const btnCancelEditFaq = document.getElementById('btn-cancel-edit-faq');
        const formEditFaq = document.getElementById('form-edit-faq');

        function openModalTambahFaq() {
            if (modalTambahFaq) {
                modalTambahFaq.classList.remove('hidden');
                modalTambahFaq.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }
        }
        function closeModalTambahFaq() {
            if (modalTambahFaq) {
                modalTambahFaq.classList.add('hidden');
                modalTambahFaq.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }
        }
        function openModalEditFaq() {
            if (modalEditFaq) {
                modalEditFaq.classList.remove('hidden');
                modalEditFaq.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }
        }
        function closeModalEditFaq() {
            if (modalEditFaq) {
                modalEditFaq.classList.add('hidden');
                modalEditFaq.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }
        }

        if (btnOpenTambahFaq) btnOpenTambahFaq.addEventListener('click', openModalTambahFaq);
        if (btnCloseTambahFaq) btnCloseTambahFaq.addEventListener('click', closeModalTambahFaq);
        if (btnCancelTambahFaq) btnCancelTambahFaq.addEventListener('click', closeModalTambahFaq);
        if (modalTambahFaq) {
            modalTambahFaq.addEventListener('click', (e) => {
                if (e.target === modalTambahFaq) closeModalTambahFaq();
            });
        }

        if (btnCloseEditFaq) btnCloseEditFaq.addEventListener('click', closeModalEditFaq);
        if (btnCancelEditFaq) btnCancelEditFaq.addEventListener('click', closeModalEditFaq);
        if (modalEditFaq) {
            modalEditFaq.addEventListener('click', (e) => {
                if (e.target === modalEditFaq) closeModalEditFaq();
            });
        }

        // Simpan FAQ Baru ke Backend Database
        if (formTambahFaq) {
            formTambahFaq.addEventListener('submit', async (e) => {
                e.preventDefault();
                const kat = document.getElementById('faq-tambah-kategori').value;
                const tanya = document.getElementById('faq-tambah-pertanyaan').value.trim();
                const jawab = document.getElementById('faq-tambah-jawaban').value.trim();
                if (!tanya || !jawab) return;

                const submitBtn = document.getElementById('btn-submit-tambah-faq');
                if (submitBtn) submitBtn.disabled = true;

                try {
                    const response = await fetch('/admin/faq', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}',
                        },
                        body: JSON.stringify({
                            pertanyaan: tanya,
                            jawaban: jawab,
                            kategori: kat,
                            nama_kategori: kat,
                        })
                    });

                    const res = await response.json();
                    if (res.success && res.data) {
                        const container = document.getElementById('faq-list-container');
                        const emptyPlaceholder = document.getElementById('empty-faq-placeholder');
                        if (emptyPlaceholder) emptyPlaceholder.remove();

                        const katColor = kat.includes('RTLH') ? 'bg-rose-50 text-rose-700 border-rose-200' :
                            (kat.includes('BPNT') ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-blue-50 text-blue-700 border-blue-200');

                        const newCard = document.createElement('div');
                        newCard.className = 'faq-item rounded-xl border border-slate-200 p-4 hover:border-slate-300 transition-colors';
                        newCard.setAttribute('data-id', res.data.id);
                        newCard.setAttribute('data-kategori', res.data.kategori);
                        newCard.setAttribute('data-nama-kategori', res.data.nama_kategori || kat);
                        newCard.setAttribute('data-regulasi', res.data.dasar_regulasi || '');
                        newCard.innerHTML = `
                            <div class="flex items-center justify-between">
                                <span class="faq-kategori text-[10px] font-bold uppercase px-2 py-0.5 rounded border ${katColor}">${res.data.nama_kategori || kat}</span>
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" class="btn-edit-faq p-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 text-slate-600 hover:text-blue-600 shadow-2xs transition-colors cursor-pointer" title="Edit Konten FAQ" data-id="${res.data.id}">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <button type="button" class="btn-delete-faq p-1.5 rounded-lg border border-slate-200 hover:border-rose-200 bg-white hover:bg-rose-50 text-slate-400 hover:text-rose-600 shadow-2xs transition-colors cursor-pointer" title="Hapus Pertanyaan FAQ" data-id="${res.data.id}">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="faq-pertanyaan font-bold text-xs text-slate-900 mt-2">${res.data.pertanyaan}</div>
                            <div class="faq-jawaban text-xs text-slate-600 mt-1 leading-relaxed">${res.data.jawaban}</div>
                            ${res.data.dasar_regulasi ? `<div class="mt-2 text-[10px] text-slate-400 font-medium faq-regulasi"><strong>Dasar Regulasi:</strong> ${res.data.dasar_regulasi}</div>` : ''}
                        `;
                        if (container) container.prepend(newCard);
                        formTambahFaq.reset();
                        closeModalTambahFaq();
                        triggerToast(res.message || '✓ Pertanyaan FAQ baru berhasil ditambahkan ke database');
                    } else {
                        triggerToast(res.message || 'Gagal menyimpan FAQ', 'error');
                    }
                } catch (err) {
                    triggerToast('Koneksi gagal saat menyimpan FAQ: ' + err.message, 'error');
                } finally {
                    if (submitBtn) submitBtn.disabled = false;
                }
            });
        }

        // Delegasi Edit & Hapus FAQ Terhubung ke Backend Database
        document.addEventListener('click', async (e) => {
            const btnEdit = e.target.closest('.btn-edit-faq');
            if (btnEdit) {
                const card = btnEdit.closest('.faq-item');
                if (!card) return;
                const id = btnEdit.getAttribute('data-id') || card.getAttribute('data-id') || '1';
                const kat = card.getAttribute('data-nama-kategori') || card.querySelector('.faq-kategori')?.textContent?.trim() || 'Umum';
                const tanya = card.querySelector('.faq-pertanyaan')?.textContent?.trim() || '';
                // Ambil text jawaban asli (hilangkan tag HTML jika ada)
                const jawabEl = card.querySelector('.faq-jawaban');
                const jawab = jawabEl ? (jawabEl.innerText || jawabEl.textContent || '').trim() : '';

                document.getElementById('faq-edit-id').value = id;
                const selKat = document.getElementById('faq-edit-kategori');
                if (selKat) {
                    let matched = false;
                    for (let opt of selKat.options) {
                        if (opt.value === kat || kat.includes(opt.value)) {
                            selKat.value = opt.value;
                            matched = true;
                            break;
                        }
                    }
                    if (!matched) selKat.value = 'Umum';
                }

                document.getElementById('faq-edit-pertanyaan').value = tanya;
                document.getElementById('faq-edit-jawaban').value = jawab;
                document.getElementById('edit-faq-subhead').textContent = `ID #${id}`;

                openModalEditFaq();
            }

            const btnDel = e.target.closest('.btn-delete-faq');
            if (btnDel) {
                const card = btnDel.closest('.faq-item');
                if (!card) return;
                const id = btnDel.getAttribute('data-id') || card.getAttribute('data-id');
                const tanya = card.querySelector('.faq-pertanyaan')?.textContent?.trim() || 'FAQ ini';
                const confirmed = await window.confirmModal({
                    title: 'Hapus Pertanyaan FAQ',
                    message: `Apakah Anda yakin ingin menghapus pertanyaan FAQ: "${tanya}" dari database?`,
                    type: 'danger',
                    confirmText: 'Ya, Hapus FAQ',
                    cancelText: 'Batal'
                });
                if (!confirmed) return;

                btnDel.disabled = true;
                try {
                    const response = await fetch(`/admin/faq/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}',
                        }
                    });

                    const res = await response.json();
                    if (res.success) {
                        card.style.opacity = '0';
                        card.style.transform = 'scale(0.95)';
                        card.style.transition = 'all 0.25s ease';
                        setTimeout(() => {
                            card.remove();
                            triggerToast(res.message || '✓ Pertanyaan FAQ berhasil dihapus dari database');
                        }, 250);
                    } else {
                        triggerToast(res.message || 'Gagal menghapus FAQ', 'error');
                        btnDel.disabled = false;
                    }
                } catch (err) {
                    triggerToast('Koneksi gagal saat menghapus FAQ: ' + err.message, 'error');
                    btnDel.disabled = false;
                }
            }
        });

        // Simpan Perubahan Edit FAQ ke Backend Database
        if (formEditFaq) {
            formEditFaq.addEventListener('submit', async (e) => {
                e.preventDefault();
                const id = document.getElementById('faq-edit-id').value;
                const kat = document.getElementById('faq-edit-kategori').value;
                const tanya = document.getElementById('faq-edit-pertanyaan').value.trim();
                const jawab = document.getElementById('faq-edit-jawaban').value.trim();

                const submitBtn = document.getElementById('btn-submit-edit-faq');
                if (submitBtn) submitBtn.disabled = true;

                try {
                    const response = await fetch(`/admin/faq/${id}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}',
                        },
                        body: JSON.stringify({
                            pertanyaan: tanya,
                            jawaban: jawab,
                            kategori: kat,
                            nama_kategori: kat,
                        })
                    });

                    const res = await response.json();
                    if (res.success && res.data) {
                        const card = document.querySelector(`.faq-item[data-id="${id}"]`);
                        if (card) {
                            card.setAttribute('data-nama-kategori', res.data.nama_kategori || kat);
                            const elKat = card.querySelector('.faq-kategori');
                            const elTanya = card.querySelector('.faq-pertanyaan');
                            const elJawab = card.querySelector('.faq-jawaban');

                            if (elKat) {
                                elKat.textContent = res.data.nama_kategori || kat;
                                const katColor = kat.includes('RTLH') ? 'bg-rose-50 text-rose-700 border-rose-200' :
                                    (kat.includes('BPNT') ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-blue-50 text-blue-700 border-blue-200');
                                elKat.className = `faq-kategori text-[10px] font-bold uppercase px-2 py-0.5 rounded border ${katColor}`;
                            }
                            if (elTanya) elTanya.textContent = res.data.pertanyaan;
                            if (elJawab) elJawab.innerHTML = res.data.jawaban;
                        }

                        closeModalEditFaq();
                        triggerToast(res.message || '✓ Konten FAQ berhasil diperbarui di database');
                    } else {
                        triggerToast(res.message || 'Gagal memperbarui FAQ', 'error');
                    }
                } catch (err) {
                    triggerToast('Koneksi gagal saat memperbarui FAQ: ' + err.message, 'error');
                } finally {
                    if (submitBtn) submitBtn.disabled = false;
                }
            });
        }

        // =========================================================================
        // MODUL STUDIO LABELING 4 DESIL PALANRO
        // =========================================================================
        let labelingItems = [];
        let labelingIndex = 0;
        let labelingActiveFilter = 'all';
        let labelingGridLimit = 16;
        const labelingSelected = new Set();

        const labelingBadges = {
            'desil_1': { text: 'Desil 1: PKH', class: 'bg-rose-100 text-rose-800 border-rose-200' },
            'desil_2': { text: 'Desil 2: BPNT', class: 'bg-orange-100 text-orange-800 border-orange-200' },
            'desil_3': { text: 'Desil 3: Beras CPP', class: 'bg-blue-100 text-blue-800 border-blue-200' },
            'desil_4': { text: 'Desil 4: Mandiri', class: 'bg-emerald-100 text-emerald-800 border-emerald-200' },
            'bukan_rumah': { text: 'Bukan Rumah', class: 'bg-slate-200 text-slate-800 border-slate-300' },
            'unlabeled': { text: 'Belum Dilabeli', class: 'bg-amber-100 text-amber-800 border-amber-200' },
        };

        async function fetchLabelingData() {
            try {
                const res = await fetch("{{ route('admin.labeling.index') }}", {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.success) {
                    labelingItems = data.items || [];
                    updateLabelingStats(data.stats || {});
                    renderFastLabelView();
                    renderLabelingGrid();
                    updateSelectedCounter();
                }
            } catch (e) {
                console.error("Gagal memuat dataset labeling:", e);
            }
        }

        function updateLabelingStats(stats) {
            const elTotal = document.getElementById('stat-total');
            const elUnlabeled = document.getElementById('stat-unlabeled');
            const elD1 = document.getElementById('stat-desil-1');
            const elD2 = document.getElementById('stat-desil-2');
            const elD3 = document.getElementById('stat-desil-3');
            const elD4 = document.getElementById('stat-desil-4');
            const elNon = document.getElementById('stat-bukan-rumah');

            const total = parseInt(stats.total || 0, 10);
            const unl = parseInt(stats.unlabeled || 0, 10);
            const d1 = parseInt(stats.desil_1 || 0, 10);
            const d2 = parseInt(stats.desil_2 || 0, 10);
            const d3 = parseInt(stats.desil_3 || 0, 10);
            const d4 = parseInt(stats.desil_4 || 0, 10);
            const non = parseInt(stats.bukan_rumah || 0, 10);

            if (elTotal) elTotal.textContent = total;
            if (elUnlabeled) elUnlabeled.textContent = unl;
            if (elD1) elD1.textContent = d1;
            if (elD2) elD2.textContent = d2;
            if (elD3) elD3.textContent = d3;
            if (elD4) elD4.textContent = d4;
            if (elNon) elNon.textContent = non;

            // Hitung persentase dan lebar bilah distribusi dataset secara proporsional
            const calcPct = (v) => total > 0 ? ((v / total) * 100).toFixed(1) + '%' : '0%';
            const categories = [
                { key: 'unlabeled', val: unl, label: 'Belum Dilabel' },
                { key: 'desil-1', val: d1, label: 'Desil 1 (PKH)' },
                { key: 'desil-2', val: d2, label: 'Desil 2 (BPNT)' },
                { key: 'desil-3', val: d3, label: 'Desil 3 (CPP)' },
                { key: 'desil-4', val: d4, label: 'Desil 4 (Mandiri)' },
                { key: 'bukan-rumah', val: non, label: 'Bukan Rumah' }
            ];

            categories.forEach(cat => {
                const pctEl = document.getElementById(`pct-${cat.key}`);
                const barEl = document.getElementById(`bar-${cat.key}`);
                const pctStr = calcPct(cat.val);
                if (pctEl) pctEl.textContent = pctStr;
                if (barEl) {
                    barEl.style.width = pctStr;
                    barEl.title = `${cat.label}: ${cat.val} berkas (${pctStr})`;
                }
            });
        }

        function getFilteredLabelingItems() {
            if (labelingActiveFilter === 'all') return labelingItems;
            if (labelingActiveFilter === 'unlabeled') return labelingItems.filter(i => !i.label || i.label === 'unlabeled');
            return labelingItems.filter(i => i.label === labelingActiveFilter);
        }

        function renderFastLabelView() {
            const list = getFilteredLabelingItems();
            const previewImg = document.getElementById('fast-preview-img');
            const boxesLayer = document.getElementById('fast-roboflow-boxes');
            const rfSummary = document.getElementById('fast-roboflow-summary');
            const confBadge = document.getElementById('fast-confidence-badge');
            const emptyBox = document.getElementById('fast-preview-empty');
            const counter = document.getElementById('fast-label-counter');
            const filenameEl = document.getElementById('fast-filename');
            const badgeEl = document.getElementById('fast-preview-badge');

            if (!list || list.length === 0) {
                if (previewImg) previewImg.classList.add('hidden');
                if (boxesLayer) boxesLayer.innerHTML = '';
                if (rfSummary) rfSummary.classList.add('hidden');
                if (confBadge) confBadge.classList.add('hidden');
                if (emptyBox) emptyBox.classList.remove('hidden');
                if (counter) counter.textContent = 'Foto 0 / 0';
                if (filenameEl) filenameEl.textContent = '-';
                if (badgeEl) badgeEl.textContent = 'Kosong';
                return;
            }

            if (labelingIndex >= list.length) labelingIndex = 0;
            if (labelingIndex < 0) labelingIndex = list.length - 1;

            const item = list[labelingIndex];
            if (previewImg) {
                previewImg.src = item.url;
                previewImg.classList.remove('hidden');
            }
            if (emptyBox) emptyBox.classList.add('hidden');
            if (counter) counter.textContent = `Foto ${labelingIndex + 1} / ${list.length}`;
            if (filenameEl) filenameEl.textContent = item.filename;

            const labelKey = item.label || 'unlabeled';
            const badgeMeta = labelingBadges[labelKey] || labelingBadges['unlabeled'];
            if (badgeEl) {
                badgeEl.textContent = badgeMeta.text;
                badgeEl.className = `px-2 py-0.5 rounded text-[11px] font-bold border backdrop-blur-xs ${badgeMeta.class}`;
            }

            if (confBadge) {
                if (item.confidence !== null && item.confidence !== undefined) {
                    confBadge.textContent = `${Number(item.confidence).toFixed(1)}%`;
                    confBadge.classList.remove('hidden');
                } else {
                    confBadge.classList.add('hidden');
                }
            }

            // Render Roboflow-style bounding boxes
            if (boxesLayer) {
                boxesLayer.innerHTML = '';
                const preds = (item.roboflow && Array.isArray(item.roboflow.predictions)) ? item.roboflow.predictions : [];
                const boxColors = ['#a855f7', '#06b6d4', '#10b981', '#f59e0b', '#ec4899'];
                preds.forEach((p, idx) => {
                    if (p.width_pct === undefined || p.height_pct === undefined) return;
                    const color = boxColors[idx % boxColors.length];
                    const box = document.createElement('div');
                    box.style.cssText = `position:absolute;left:${p.left_pct}%;top:${p.top_pct}%;width:${p.width_pct}%;height:${p.height_pct}%;border:2px solid ${color};background:${color}1a;border-radius:4px;`;
                    const tag = document.createElement('span');
                    tag.style.cssText = `position:absolute;top:-18px;left:-2px;background:${color};color:#fff;font-size:10px;font-weight:700;padding:1px 5px;border-radius:4px 4px 4px 0;white-space:nowrap;font-family:ui-monospace,monospace;`;
                    tag.textContent = `${p.class} ${Math.round((p.confidence || 0) * 100)}%`;
                    box.appendChild(tag);
                    boxesLayer.appendChild(box);
                });
            }

            if (rfSummary) {
                const preds = (item.roboflow && Array.isArray(item.roboflow.predictions)) ? item.roboflow.predictions : [];
                if (item.roboflow && item.roboflow.used) {
                    const tagsHtml = preds.length > 0
                        ? preds.slice(0, 5).map(p => `<span class="px-2 py-0.5 rounded-md bg-white border border-purple-200 font-mono text-[10px] font-bold text-purple-800">${p.class} ${Math.round((p.confidence || 0) * 100)}%</span>`).join('')
                        : `<span class="text-purple-700 font-medium">Tidak ada objek non-rumah terdeteksi (struktur hunian bersih).</span>`;
                    rfSummary.innerHTML = `<span class="font-bold text-purple-950 mr-1">Roboflow (${item.roboflow.model_id || 'rfdetr-base'}):</span> ${tagsHtml}`;
                    rfSummary.classList.remove('hidden');
                } else {
                    rfSummary.classList.add('hidden');
                }
            }
        }

        async function submitSingleLabel(labelVal) {
            const list = getFilteredLabelingItems();
            if (!list || list.length === 0) return;
            const item = list[labelingIndex];
            if (!item) return;

            try {
                const response = await fetch("{{ route('admin.labeling.update') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        filename: item.filename,
                        label: labelVal
                    })
                });

                const res = await response.json();
                if (res.success) {
                    item.label = labelVal;
                    const matchedGlobal = labelingItems.find(i => i.filename === item.filename);
                    if (matchedGlobal) matchedGlobal.label = labelVal;

                    if (res.stats) updateLabelingStats(res.stats);
                    triggerToast(`✓ Label ${labelingBadges[labelVal]?.text || labelVal} tersimpan`);

                    // Otomatis geser ke foto berikutnya
                    labelingIndex++;
                    renderFastLabelView();
                    renderLabelingGrid();
                } else {
                    triggerToast(res.message || 'Gagal menyimpan label', 'error');
                }
            } catch (err) {
                triggerToast('Terjadi kesalahan koneksi: ' + err.message, 'error');
            }
        }

        function renderLabelingGrid() {
            const container = document.getElementById('labeling-grid-container');
            if (!container) return;

            const list = getFilteredLabelingItems();
            if (list.length === 0) {
                container.innerHTML = `
                    <div class="col-span-full py-12 text-center text-slate-400">
                        <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <p class="text-xs font-semibold">Tidak ada foto dalam kategori ini</p>
                    </div>`;
                return;
            }

            const visibleItems = list.slice(0, labelingGridLimit);
            let htmlGrid = visibleItems.map(item => {
                const labelKey = item.label || 'unlabeled';
                const badge = labelingBadges[labelKey] || labelingBadges['unlabeled'];
                const isChecked = labelingSelected.has(item.filename) ? 'checked' : '';

                return `
                <div class="relative group rounded-2xl border border-slate-200/90 bg-white p-2.5 flex flex-col justify-between hover:border-blue-400 hover:shadow-md transition-all duration-200" data-filename="${item.filename}">
                    <div class="relative w-full aspect-square rounded-xl overflow-hidden bg-slate-950 mb-2.5 shadow-2xs">
                        <img data-src="${item.url}" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="${item.filename}" class="labeling-lazy-img w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                        
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-black/20 pointer-events-none"></div>

                        <label class="absolute top-2 left-2 p-1 rounded-lg bg-white/90 backdrop-blur-xs shadow-xs cursor-pointer hover:bg-white transition-colors">
                            <input type="checkbox" class="check-item-labeling rounded border-slate-300 text-blue-600 focus:ring-blue-500 w-3.5 h-3.5" data-filename="${item.filename}" ${isChecked}>
                        </label>

                        <button type="button" class="btn-grid-delete absolute top-2 right-2 p-1.5 rounded-lg bg-rose-600 text-white hover:bg-rose-700 opacity-0 group-hover:opacity-100 transition-all cursor-pointer shadow-md" data-filename="${item.filename}" title="Hapus Foto">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>

                        <span class="absolute bottom-2 left-2 px-2 py-0.5 rounded-md text-[9px] font-bold border backdrop-blur-md shadow-xs ${badge.class}">
                            ${badge.text}
                        </span>
                    </div>

                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-[10px]">
                            <p class="font-mono text-slate-700 truncate max-w-[110px]" title="${item.filename}">${item.filename}</p>
                            <span class="text-slate-400 font-mono text-[9px]">${(item.size / 1024).toFixed(0)} KB</span>
                        </div>
                        
                        <select class="grid-select-label w-full text-[11px] rounded-xl border-slate-200 py-1.5 px-2 bg-slate-50 hover:bg-white focus:bg-white focus:ring-2 focus:ring-blue-500 transition-colors" data-filename="${item.filename}">
                            <option value="unlabeled" ${labelKey === 'unlabeled' ? 'selected' : ''}>-- Belum Label --</option>
                            <option value="desil_1" ${labelKey === 'desil_1' ? 'selected' : ''}>Desil 1: PKH</option>
                            <option value="desil_2" ${labelKey === 'desil_2' ? 'selected' : ''}>Desil 2: BPNT</option>
                            <option value="desil_3" ${labelKey === 'desil_3' ? 'selected' : ''}>Desil 3: Beras CPP</option>
                            <option value="desil_4" ${labelKey === 'desil_4' ? 'selected' : ''}>Desil 4: Mandiri</option>
                            <option value="bukan_rumah" ${labelKey === 'bukan_rumah' ? 'selected' : ''}>Bukan Rumah</option>
                        </select>
                    </div>
                </div>`;
            }).join('');

            if (list.length > labelingGridLimit) {
                htmlGrid += `
                <div class="col-span-full py-6 text-center">
                    <button type="button" id="btn-load-more-labeling" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 hover:border-slate-300 font-semibold text-xs shadow-xs transition-all cursor-pointer">
                        <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                        <span>Tampilkan 60 Foto Berikutnya (Menampilkan ${visibleItems.length} dari ${list.length} Foto)</span>
                    </button>
                </div>`;
            }

            container.innerHTML = htmlGrid;

            // Muat gambar grid maksimal 3 paralel agar tidak memicu limit koneksi server (503)
            (function loadLabelingImagesBatched() {
                const imgs = Array.from(container.querySelectorAll('img.labeling-lazy-img[data-src]'));
                if (!imgs.length) return;
                let idx = 0;
                const concurrency = 3;
                function next() {
                    if (idx >= imgs.length) return;
                    const img = imgs[idx++];
                    const url = img.getAttribute('data-src');
                    img.removeAttribute('data-src');
                    if (!url) { next(); return; }
                    img.onload = next;
                    img.onerror = next;
                    img.src = url;
                }
                for (let i = 0; i < Math.min(concurrency, imgs.length); i++) next();
            })();

            // Attach Grid Listeners
            container.querySelectorAll('.grid-select-label').forEach(sel => {
                sel.addEventListener('change', async (e) => {
                    const fname = e.target.getAttribute('data-filename');
                    const nlabel = e.target.value;
                    try {
                        const r = await fetch("{{ route('admin.labeling.update') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ filename: fname, label: nlabel })
                        });
                        const res = await r.json();
                        if (res.success) {
                            const found = labelingItems.find(i => i.filename === fname);
                            if (found) found.label = nlabel;
                            if (res.stats) updateLabelingStats(res.stats);
                            renderFastLabelView();
                            renderLabelingGrid();
                            triggerToast('✓ Label diperbarui');
                        }
                    } catch (err) {
                        triggerToast('Gagal update label: ' + err.message, 'error');
                    }
                });
            });

            container.querySelectorAll('.btn-grid-delete').forEach(btn => {
                btn.addEventListener('click', async (e) => {
                    const fname = btn.getAttribute('data-filename');
                    if (!confirm(`Hapus foto ${fname} dari dataset?`)) return;
                    try {
                        const r = await fetch("{{ route('admin.labeling.delete') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ filename: fname })
                        });
                        const res = await r.json();
                        if (res.success) {
                            labelingItems = labelingItems.filter(i => i.filename !== fname);
                            labelingSelected.delete(fname);
                            if (res.stats) updateLabelingStats(res.stats);
                            renderFastLabelView();
                            renderLabelingGrid();
                            triggerToast('✓ Foto berhasil dihapus');
                        }
                    } catch (err) {
                        triggerToast('Gagal menghapus: ' + err.message, 'error');
                    }
                });
            });

            container.querySelectorAll('.check-item-labeling').forEach(chk => {
                chk.addEventListener('change', (e) => {
                    const fname = e.target.getAttribute('data-filename');
                    if (e.target.checked) labelingSelected.add(fname);
                    else labelingSelected.delete(fname);
                    updateSelectedCounter();
                });
            });

            const btnLoadMore = document.getElementById('btn-load-more-labeling');
            if (btnLoadMore) {
                btnLoadMore.addEventListener('click', () => {
                    labelingGridLimit += 60;
                    renderLabelingGrid();
                });
            }
        }

        function updateSelectedCounter() {
            const cnt = document.getElementById('selected-counter');
            if (cnt) cnt.textContent = `(${labelingSelected.size} foto terpilih)`;

            const btnDeselect = document.getElementById('btn-deselect-all');
            if (btnDeselect) {
                if (labelingSelected.size > 0) btnDeselect.classList.remove('hidden');
                else btnDeselect.classList.add('hidden');
            }

            const btnDelText = document.getElementById('btn-delete-selected-text');
            if (btnDelText) {
                btnDelText.textContent = labelingSelected.size > 0 
                    ? `Hapus Terpilih (${labelingSelected.size})` 
                    : 'Hapus Terpilih';
            }

            const totalFilteredEl = document.getElementById('total-filtered-count');
            if (totalFilteredEl) {
                const totalFiltered = getFilteredLabelingItems().length;
                totalFilteredEl.textContent = totalFiltered;
            }
        }

        // Fast Labeling Buttons Click
        document.querySelectorAll('.btn-fast-tag').forEach(btn => {
            btn.addEventListener('click', () => {
                const lval = btn.getAttribute('data-label-val');
                submitSingleLabel(lval);
            });
        });

        const fastBtnPrev = document.getElementById('fast-btn-prev');
        if (fastBtnPrev) {
            fastBtnPrev.addEventListener('click', () => {
                labelingIndex--;
                renderFastLabelView();
            });
        }

        const fastBtnNext = document.getElementById('fast-btn-next');
        if (fastBtnNext) {
            fastBtnNext.addEventListener('click', () => {
                labelingIndex++;
                renderFastLabelView();
            });
        }

        const fastBtnDelete = document.getElementById('fast-btn-delete');
        if (fastBtnDelete) {
            fastBtnDelete.addEventListener('click', async () => {
                const list = getFilteredLabelingItems();
                if (!list || list.length === 0) return;
                const item = list[labelingIndex];
                if (!item || !confirm(`Hapus foto ${item.filename}?`)) return;

                try {
                    const r = await fetch("{{ route('admin.labeling.delete') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ filename: item.filename })
                    });
                    const res = await r.json();
                    if (res.success) {
                        labelingItems = labelingItems.filter(i => i.filename !== item.filename);
                        if (res.stats) updateLabelingStats(res.stats);
                        renderFastLabelView();
                        renderLabelingGrid();
                        triggerToast('✓ Foto berhasil dihapus');
                    }
                } catch (err) {
                    triggerToast('Gagal menghapus: ' + err.message, 'error');
                }
            });
        }

        // Keyboard Shortcut untuk Fast Labeling (1, 2, 3, 4, X, Arrow Left, Arrow Right)
        window.addEventListener('keydown', (e) => {
            const secLabeling = document.getElementById('section-labeling');
            if (!secLabeling || secLabeling.classList.contains('hidden')) return;

            // Abaikan jika fokus sedang di input form atau select
            const tag = document.activeElement ? document.activeElement.tagName.toLowerCase() : '';
            if (tag === 'input' || tag === 'textarea' || tag === 'select') return;

            if (e.key === '1') {
                e.preventDefault();
                submitSingleLabel('desil_1');
            } else if (e.key === '2') {
                e.preventDefault();
                submitSingleLabel('desil_2');
            } else if (e.key === '3') {
                e.preventDefault();
                submitSingleLabel('desil_3');
            } else if (e.key === '4') {
                e.preventDefault();
                submitSingleLabel('desil_4');
            } else if (e.key === 'x' || e.key === 'X') {
                e.preventDefault();
                submitSingleLabel('bukan_rumah');
            } else if (e.key === 'ArrowLeft') {
                e.preventDefault();
                labelingIndex--;
                renderFastLabelView();
            } else if (e.key === 'ArrowRight') {
                e.preventDefault();
                labelingIndex++;
                renderFastLabelView();
            }
        });

        // Filter Tabs
        document.querySelectorAll('.label-tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.label-tab-btn').forEach(b => {
                    b.classList.remove('active', 'bg-blue-600', 'text-white', 'shadow-xs');
                    b.classList.add('bg-transparent', 'text-slate-600');
                });
                btn.classList.add('active', 'bg-blue-600', 'text-white', 'shadow-xs');
                btn.classList.remove('bg-transparent', 'text-slate-600');

                labelingActiveFilter = btn.getAttribute('data-filter') || 'all';
                labelingIndex = 0;
                labelingGridLimit = 60;
                renderFastLabelView();
                renderLabelingGrid();
                updateSelectedCounter();
            });
        });

        // Check All Tampilan Saat Ini
        const chkSelectAll = document.getElementById('check-select-all');
        if (chkSelectAll) {
            chkSelectAll.addEventListener('change', (e) => {
                const list = getFilteredLabelingItems();
                const visible = list.slice(0, labelingGridLimit);
                if (e.target.checked) {
                    visible.forEach(i => labelingSelected.add(i.filename));
                } else {
                    visible.forEach(i => labelingSelected.delete(i.filename));
                }
                updateSelectedCounter();
                renderLabelingGrid();
            });
        }

        // Pilih Semua Foto di Kategori/Filter Ini Sekaligus
        const btnSelectAllFiltered = document.getElementById('btn-select-all-filtered');
        if (btnSelectAllFiltered) {
            btnSelectAllFiltered.addEventListener('click', () => {
                const list = getFilteredLabelingItems();
                if (list.length === 0) {
                    triggerToast('Tidak ada foto dalam kategori ini.', 'error');
                    return;
                }
                list.forEach(i => labelingSelected.add(i.filename));
                if (chkSelectAll) chkSelectAll.checked = true;
                updateSelectedCounter();
                renderLabelingGrid();
                triggerToast(`✓ Seluruh ${list.length} foto dalam kategori ini telah dipilih`);
            });
        }

        // Batalkan Semua Pilihan Foto
        const btnDeselectAll = document.getElementById('btn-deselect-all');
        if (btnDeselectAll) {
            btnDeselectAll.addEventListener('click', () => {
                labelingSelected.clear();
                if (chkSelectAll) chkSelectAll.checked = false;
                updateSelectedCounter();
                renderLabelingGrid();
                triggerToast('Pilihan foto dibatalkan');
            });
        }

        // Hapus Massal Foto Terpilih
        const btnDeleteSelected = document.getElementById('btn-delete-selected');
        if (btnDeleteSelected) {
            btnDeleteSelected.addEventListener('click', async () => {
                if (labelingSelected.size === 0) {
                    triggerToast('Pilih minimal satu foto untuk dihapus massal.', 'error');
                    return;
                }
                const count = labelingSelected.size;
                if (!confirm(`Hapus permanen ${count} foto yang Anda pilih dari dataset? Tindakan ini tidak dapat dibatalkan.`)) {
                    return;
                }

                try {
                    btnDeleteSelected.disabled = true;
                    btnDeleteSelected.innerHTML = `<svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> <span>Menghapus...</span>`;

                    const r = await fetch("{{ route('admin.labeling.batch_delete') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            filenames: Array.from(labelingSelected)
                        })
                    });
                    const res = await r.json();
                    if (res.success) {
                        const deletedSet = new Set(labelingSelected);
                        labelingItems = labelingItems.filter(i => !deletedSet.has(i.filename));
                        labelingSelected.clear();
                        if (chkSelectAll) chkSelectAll.checked = false;
                        updateSelectedCounter();
                        if (res.stats) updateLabelingStats(res.stats);
                        renderFastLabelView();
                        renderLabelingGrid();
                        triggerToast(`✓ ${res.message || count + ' foto berhasil dihapus'}`);
                    } else {
                        triggerToast(res.message || 'Gagal menghapus foto terpilih.', 'error');
                    }
                } catch (err) {
                    triggerToast('Kesalahan koneksi saat menghapus massal: ' + err.message, 'error');
                } finally {
                    btnDeleteSelected.disabled = false;
                    btnDeleteSelected.innerHTML = `<svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg> <span id="btn-delete-selected-text">Hapus Terpilih</span>`;
                    updateSelectedCounter();
                }
            });
        }

        // Apply Bulk
        const btnApplyBulk = document.getElementById('btn-apply-bulk');
        if (btnApplyBulk) {
            btnApplyBulk.addEventListener('click', async () => {
                if (labelingSelected.size === 0) {
                    triggerToast('Pilih minimal satu foto untuk ubah massal.', 'error');
                    return;
                }
                const targetLabel = document.getElementById('bulk-target-label')?.value || 'desil_1';
                try {
                    btnApplyBulk.disabled = true;
                    btnApplyBulk.textContent = 'Memproses...';

                    const r = await fetch("{{ route('admin.labeling.batch') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            filenames: Array.from(labelingSelected),
                            label: targetLabel
                        })
                    });
                    const res = await r.json();
                    if (res.success) {
                        labelingSelected.forEach(fn => {
                            const found = labelingItems.find(i => i.filename === fn);
                            if (found) found.label = targetLabel;
                        });
                        labelingSelected.clear();
                        if (chkSelectAll) chkSelectAll.checked = false;
                        updateSelectedCounter();
                        if (res.stats) updateLabelingStats(res.stats);
                        renderFastLabelView();
                        renderLabelingGrid();
                        triggerToast(`✓ ${res.message || 'Massal label berhasil diperbarui'}`);
                    }
                } catch (err) {
                    triggerToast('Gagal memproses massal: ' + err.message, 'error');
                } finally {
                    btnApplyBulk.disabled = false;
                    btnApplyBulk.textContent = 'Terapkan';
                }
            });
        }

        // Upload Form Labeling & Interactive Dropzone
        const formLabelingUpload = document.getElementById('form-labeling-upload');
        const labelingFileInput = document.getElementById('labeling-file-input');
        const labelingDropzone = document.getElementById('labeling-dropzone');
        const labelingDzEmpty = document.getElementById('labeling-dz-empty');
        const labelingDzFilled = document.getElementById('labeling-dz-filled');
        const labelingSelectedText = document.getElementById('labeling-selected-text');
        const labelingSelectedSub = document.getElementById('labeling-selected-sub');

        function updateLabelingDropzoneState(files) {
            if (!labelingDzEmpty || !labelingDzFilled) return;
            if (files && files.length > 0) {
                let totalBytes = 0;
                for (let i = 0; i < files.length; i++) {
                    totalBytes += files[i].size;
                }
                const formattedSize = totalBytes > 1024 * 1024 
                    ? (totalBytes / (1024 * 1024)).toFixed(2) + ' MB'
                    : (totalBytes / 1024).toFixed(1) + ' KB';

                if (files.length === 1) {
                    labelingSelectedText.textContent = `${files[0].name} (${formattedSize})`;
                } else {
                    labelingSelectedText.textContent = `${files.length} berkas citra dipilih (${formattedSize})`;
                }
                labelingDzEmpty.classList.add('hidden');
                labelingDzFilled.classList.remove('hidden');
                labelingDzFilled.classList.add('flex');
                if (labelingDropzone) {
                    labelingDropzone.classList.add('border-emerald-400', 'bg-emerald-50/40');
                    labelingDropzone.classList.remove('border-slate-300');
                }
            } else {
                labelingDzEmpty.classList.remove('hidden');
                labelingDzFilled.classList.add('hidden');
                labelingDzFilled.classList.remove('flex');
                if (labelingDropzone) {
                    labelingDropzone.classList.remove('border-emerald-400', 'bg-emerald-50/40', 'border-blue-500', 'bg-blue-50/50');
                    labelingDropzone.classList.add('border-slate-300');
                }
            }
        }

        if (labelingFileInput) {
            labelingFileInput.addEventListener('change', (e) => {
                updateLabelingDropzoneState(e.target.files);
            });
        }

        // Tombol Batal & Keyboard Esc untuk Reset Pilihan Berkas
        const btnCancelUpload = document.getElementById('btn-cancel-upload');
        if (btnCancelUpload) {
            btnCancelUpload.addEventListener('click', () => {
                if (formLabelingUpload) formLabelingUpload.reset();
                updateLabelingDropzoneState(null);
                triggerToast('Pilihan berkas dibatalkan.', 'info');
            });
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' || e.key === 'Esc') {
                if (labelingFileInput && labelingFileInput.files && labelingFileInput.files.length > 0) {
                    if (formLabelingUpload) formLabelingUpload.reset();
                    updateLabelingDropzoneState(null);
                    triggerToast('Pilihan berkas dibatalkan.', 'info');
                }
            }
        });

        if (labelingDropzone) {
            ['dragenter', 'dragover'].forEach(evt => {
                labelingDropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    labelingDropzone.classList.add('border-blue-500', 'bg-blue-50/50');
                });
            });
            ['dragleave', 'drop'].forEach(evt => {
                labelingDropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    labelingDropzone.classList.remove('border-blue-500', 'bg-blue-50/50');
                });
            });
        }

        if (formLabelingUpload) {
            formLabelingUpload.addEventListener('submit', async (e) => {
                e.preventDefault();
                const btnSubmit = document.getElementById('btn-submit-upload');
                const fileInput = document.getElementById('labeling-file-input');
                const defaultLabel = document.getElementById('labeling-default-label')?.value || '';

                const progressWrap = document.getElementById('labeling-upload-progress-wrap');
                const progressBar = document.getElementById('labeling-upload-progress-bar');
                const progressPct = document.getElementById('labeling-upload-progress-pct');
                const progressText = document.getElementById('labeling-upload-progress-text');

                if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
                    triggerToast('Pilih setidaknya satu file gambar atau berkas ZIP.', 'error');
                    return;
                }

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || document.querySelector('input[name="_token"]')?.value || '{{ csrf_token() }}';

                if (btnSubmit) {
                    btnSubmit.disabled = true;
                    btnSubmit.innerHTML = `<svg class="w-4 h-4 animate-spin inline shrink-0" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> <span>Memproses...</span>`;
                }

                if (progressWrap) progressWrap.classList.remove('hidden');
                if (progressBar) progressBar.style.width = '0%';
                if (progressPct) progressPct.textContent = '0%';
                if (progressText) progressText.innerHTML = `<span>Menyiapkan ${fileInput.files.length} berkas...</span>`;

                const sendBatch = (batchItems) => new Promise((resolve, reject) => {
                    const formData = new FormData();
                    formData.append('_token', csrfToken);
                    if (defaultLabel) {
                        formData.append('default_label', defaultLabel);
                    }
                    batchItems.forEach((item) => {
                        formData.append('files[]', item.blob, item.filename);
                        if (item.relPath) {
                            formData.append('relative_paths[]', item.relPath);
                        }
                    });

                    const xhr = new XMLHttpRequest();
                    xhr.open('POST', "{{ route('admin.labeling.upload') }}", true);
                    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                    xhr.setRequestHeader('Accept', 'application/json');
                    xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);

                    xhr.onload = () => {
                        if (xhr.status === 419) {
                            triggerToast('Sesi kedaluwarsa (419). Memperbarui halaman...', 'warning');
                            setTimeout(() => window.location.reload(), 1200);
                            reject(new Error('Sesi kedaluwarsa (HTTP 419). Memperbarui halaman...'));
                            return;
                        }
                        try {
                            const data = JSON.parse(xhr.responseText);
                            if (xhr.status >= 200 && xhr.status < 300 && data.success) {
                                resolve(data);
                            } else {
                                reject(new Error(data.message || `Server mengembalikan status HTTP ${xhr.status}`));
                            }
                        } catch (err) {
                            reject(new Error('Gagal memproses respon server: ' + (xhr.statusText || 'HTTP ' + xhr.status)));
                        }
                    };
                    xhr.onerror = () => reject(new Error('Koneksi terputus saat mengunggah dataset ke server.'));
                    xhr.ontimeout = () => reject(new Error('Waktu tunggu unggah habis. Silakan coba kembali.'));
                    xhr.send(formData);
                });

                try {
                    const uploadQueue = [];
                    const selectedFiles = Array.from(fileInput.files);

                    for (const f of selectedFiles) {
                        const isZip = f.name.toLowerCase().endsWith('.zip') || f.type === 'application/zip';
                        if (isZip && window.JSZip) {
                            if (progressText) progressText.innerHTML = `<span>Mengekstrak arsip ZIP "${f.name}" di browser...</span>`;
                            const zipObj = await window.JSZip.loadAsync(f);
                            const entries = Object.values(zipObj.files);
                            for (const entry of entries) {
                                if (entry.dir) continue;
                                const norm = entry.name.replace(/\\/g, '/');
                                if (norm.includes('__MACOSX') || norm.includes('.DS_Store') || norm.includes('Thumbs.db')) continue;
                                if (!/\.(jpg|jpeg|png|webp|bmp)$/i.test(norm)) continue;

                                const rawBlob = await entry.async('blob');
                                const extMatch = norm.match(/\.([a-z0-9]+)$/i);
                                const ext = extMatch ? extMatch[1].toLowerCase() : 'jpg';
                                const mime = ext === 'png' ? 'image/png' : (ext === 'webp' ? 'image/webp' : 'image/jpeg');
                                const typedBlob = new Blob([rawBlob], { type: mime });
                                const compressed = await compressAdminImage(typedBlob, 1024, 0.85);
                                const baseName = norm.split('/').pop() || 'img.jpg';
                                uploadQueue.push({
                                    blob: compressed,
                                    filename: baseName.replace(/\.[^.]+$/, '') + '.jpg',
                                    relPath: norm
                                });
                            }
                        } else if (isZip) {
                            uploadQueue.push({ blob: f, filename: f.name, relPath: '' });
                        } else if (/\.(jpg|jpeg|png|webp|bmp)$/i.test(f.name) || (f.type && f.type.startsWith('image/'))) {
                            const compressed = await compressAdminImage(f, 1024, 0.85);
                            uploadQueue.push({
                                blob: compressed,
                                filename: f.name.replace(/\.[^.]+$/, '') + '.jpg',
                                relPath: ''
                            });
                        }
                    }

                    if (uploadQueue.length === 0) {
                        throw new Error('Tidak ada file gambar (JPG, PNG, WEBP) yang ditemukan di dalam unggahan / ZIP.');
                    }

                    const BATCH_SIZE = 10;
                    let totalUploaded = 0;
                    const totalItems = uploadQueue.length;
                    let res = { message: '', count: 0 };

                    for (let i = 0; i < totalItems; i += BATCH_SIZE) {
                        const batch = uploadQueue.slice(i, i + BATCH_SIZE);
                        const doneBefore = i;
                        const pct = Math.min(99, Math.round((doneBefore / totalItems) * 100));
                        if (progressBar) progressBar.style.width = pct + '%';
                        if (progressPct) progressPct.textContent = pct + '%';
                        if (progressText) {
                            progressText.innerHTML = `<svg class="w-3.5 h-3.5 animate-spin inline shrink-0 text-indigo-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> <span class="text-indigo-700 font-bold">Mengunggah batch ${Math.min(i + BATCH_SIZE, totalItems)} / ${totalItems} foto ke Studio...</span>`;
                        }
                        res = await sendBatch(batch);
                        totalUploaded += (res.uploaded_count || res.count || batch.length);
                    }

                    if (progressBar) progressBar.style.width = '100%';
                    if (progressPct) progressPct.textContent = '100%';
                    res.message = `Berhasil mengunggah ${totalUploaded} foto citra ke Studio Labeling.`;
                    res.count = totalUploaded;

                    formLabelingUpload.reset();
                    updateLabelingDropzoneState(null);
                    triggerToast(`✓ ${res.message || ('Berhasil menambahkan ' + (res.count || 0) + ' foto ke Studio!')}`);
                    await fetchLabelingData();
                } catch (err) {
                    triggerToast('Gagal mengunggah dataset: ' + err.message, 'error');
                } finally {
                    if (progressWrap) {
                        setTimeout(() => progressWrap.classList.add('hidden'), 2000);
                    }
                    if (btnSubmit) {
                        btnSubmit.disabled = false;
                        btnSubmit.innerHTML = `<svg class="w-4 h-4 text-white shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg> <span id="btn-submit-upload-text">Mulai Unggah &amp; Masukkan ke Studio</span>`;
                    }
                }
            });
        }

        // Dropdown Menu Toggle (••• Opsi Dataset) di Header Studio Labeling
        const btnMoreToggle = document.getElementById('btn-labeling-more-toggle');
        const menuMore = document.getElementById('labeling-more-menu');
        if (btnMoreToggle && menuMore) {
            btnMoreToggle.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                menuMore.classList.toggle('hidden');
            });
            document.addEventListener('click', (e) => {
                if (!menuMore.classList.contains('hidden') && !menuMore.contains(e.target) && e.target !== btnMoreToggle) {
                    menuMore.classList.add('hidden');
                }
            });
        }

        // Export ZIP
        const btnExportZip = document.getElementById('btn-export-zip');
        if (btnExportZip) {
            btnExportZip.addEventListener('click', () => {
                if (menuMore) menuMore.classList.add('hidden');
                window.location.href = "{{ route('admin.labeling.export') }}";
            });
        }

        // Ekstraksi Citra & Auto-Label AI Seluruh Foto Dataset
        const btnAutoExtractAll = document.getElementById('btn-auto-extract-all');
        if (btnAutoExtractAll) {
            btnAutoExtractAll.addEventListener('click', async () => {
                if (!confirm("Jalankan pemindaian fitur citra visual AI (Roboflow rfdetr-base) untuk seluruh foto di dataset?")) {
                    return;
                }

                try {
                    btnAutoExtractAll.disabled = true;
                    triggerToast('Memulai auto-labeling Roboflow API secara bertahap...', 'info');

                    let offset = 0;
                    const limit = 10;
                    let hasMore = true;
                    let lastRes = null;

                    while (hasMore) {
                        btnAutoExtractAll.innerHTML = `<svg class="w-3.5 h-3.5 animate-spin inline mr-1" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> <span>Memproses (${offset}...)</span>`;

                        const r = await fetch("{{ route('admin.labeling.auto_extract') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ offset, limit })
                        });

                        const res = await r.json();
                        if (!r.ok || !res.success) {
                            throw new Error(res.message || `HTTP ${r.status}`);
                        }
                        lastRes = res;
                        hasMore = Boolean(res.has_more);
                        offset = Number(res.next_offset || (offset + limit));
                        if (res.total) {
                            btnAutoExtractAll.innerHTML = `<svg class="w-3.5 h-3.5 animate-spin inline mr-1" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> <span>${Math.min(offset, res.total)} / ${res.total}</span>`;
                        }
                    }

                    triggerToast(`✓ ${(lastRes && lastRes.message) || 'Auto-labeling Roboflow selesai!'}`);
                    await fetchLabelingData();
                } catch (err) {
                    triggerToast('Kesalahan ekstraksi: ' + err.message, 'error');
                } finally {
                    btnAutoExtractAll.disabled = false;
                    btnAutoExtractAll.innerHTML = `<svg class="w-3.5 h-3.5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" /></svg> <span>Auto-Label Roboflow</span>`;
                }
            });
        }

        // Hapus Semua Foto di Studio Labeling
        const btnClearAllLabeling = document.getElementById('btn-clear-all-labeling');
        if (btnClearAllLabeling) {
            btnClearAllLabeling.addEventListener('click', async () => {
                if (menuMore) menuMore.classList.add('hidden');
                if (!confirm("Apakah Anda yakin ingin MENGHAPUS SEMUA FOTO dari Studio Labeling? Tindakan ini tidak dapat dibatalkan.")) {
                    return;
                }

                try {
                    btnClearAllLabeling.disabled = true;
                    const r = await fetch("{{ route('admin.labeling.clear_all') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                        }
                    });
                    const res = await r.json();
                    if (res.success) {
                        triggerToast(`✓ ${res.message || 'Semua foto di Studio Labeling berhasil dihapus!'}`);
                        await fetchLabelingData();
                    } else {
                        triggerToast(res.message || 'Gagal menghapus foto.', 'error');
                    }
                } catch (err) {
                    triggerToast('Kesalahan: ' + err.message, 'error');
                } finally {
                    btnClearAllLabeling.disabled = false;
                }
            });
        }

        // Latih Model Visual Sekarang dari Studio Labeling
        const btnTrainFromLabeling = document.getElementById('btn-train-from-labeling');
        if (btnTrainFromLabeling) {
            btnTrainFromLabeling.addEventListener('click', async () => {
                if (!confirm("Sinkronkan seluruh dataset berlabel ini dan mulai pelatihan model visual YOLO11n-cls sekarang?")) {
                    return;
                }

                try {
                    btnTrainFromLabeling.disabled = true;
                    btnTrainFromLabeling.innerHTML = `<svg class="w-4 h-4 animate-spin inline mr-1" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg> Menyiapkan Pelatihan...`;

                    const r = await fetch("{{ route('admin.labeling.train_now') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                        }
                    });
                    const res = await r.json();
                    if (res.success) {
                        triggerToast(`✓ ${res.message || 'Dataset berhasil disiapkan untuk training!'}`);
                        // Loncat ke section training
                        const navTraining = document.querySelector('.sidebar-nav-item[data-section="training"]');
                        if (navTraining) navTraining.click();
                    } else {
                        triggerToast(res.message || 'Gagal memulai pelatihan.', 'error');
                    }
                } catch (err) {
                    triggerToast('Kesalahan: ' + err.message, 'error');
                } finally {
                    btnTrainFromLabeling.disabled = false;
                    btnTrainFromLabeling.innerHTML = `<svg class="w-4 h-4 text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg> <span>Latih Model Visual Sekarang</span>`;
                }
            });
        }

        // Panggil fetchLabelingData saat halaman siap
        fetchLabelingData();
    });
</script>
@endpush
