# PAL-SIBAS.AI
**Sistem Informasi Bantuan Sosial & Kelayakan Hunian Berbasis AI Kelurahan Palanro**

PAL-SIBAS.AI adalah platform digital cerdas berbasis web yang dirancang khusus untuk Pemerintah Kelurahan Palanro, Kecamatan Mallusetasi, Kabupaten Barru. Sistem ini mengintegrasikan kecerdasan buatan (*Artificial Intelligence*) multi-modal untuk melakukan verifikasi, validasi, dan penentuan kelayakan penerima bantuan sosial (Bansos) secara transparan, objektif, dan presisi.

---

## 🚀 Fitur Utama

1. **Dual-Model AI Architecture**:
   - **Model 1 (Computer Vision Engine)**: Ekstraksi fitur visual citra hunian menggunakan YOLO11n-cls & Zero-Shot semantic vision untuk mendeteksi kondisi fisik dinding, lantai, ruang tamu, dan penutup belakang, serta memvalidasi keaslian foto fisik rumah dan memfilter citra non-objek.
   - **Model 2 (OLS Multiple Linear Regression)**: Komputasi skor kelayakan desil secara matematis berdasarkan kombinasi 4 indikator fisik dan kriteria sosial ekonomi warga.
2. **Studio Labeling 4 Desil Palanro**:
   - Modul anotasi dataset visual citra rumah warga ke dalam 4 desil bansos (Desil 1 PKH, Desil 2 BPNT, Desil 3 CPP, Desil 4 Mandiri).
   - Fitur *Auto-Label AI*, inspeksi distribusi keseimbangan kelas (*class balance*), dan ekspor arsip dataset `.ZIP`.
3. **Training & Evaluasi Model Interaktif**:
   - Pelatihan model visual dan regresi secara berkala langsung dari dashboard admin.
   - Monitoring metrik akurasi ($R^2$, MAE, RMSE, dan matriks konfusi).
4. **Portal Pelayanan Publik Warga**:
   - Pengecekan mandiri kelayakan bansos dengan pengunggahan multi-foto hunian (1–4 sisi).
   - Transparansi kriteria dan regulasi penilaian desil.
5. **Dashboard Administrasi Kelurahan**:
   - Manajemen data rumah dan verifikasi berkas survei lapangan.
   - Ekspor laporan dan integrasi cetak dokumen resmi.

---

## 🛠️ Tech Stack

- **Backend**: Laravel 12, PHP 8.4
- **Frontend**: Blade Templating, Tailwind CSS, Vite
- **Database**: MySQL / MariaDB
- **AI & Computer Vision**: Python 3.10+, PyTorch, Ultralytics YOLO11, OpenCV, NumPy, Pillow, Scikit-learn
- **Local Environment**: Laragon / Nginx / Apache

---

## ⚙️ Persyaratan Sistem

- PHP >= 8.2 (disarankan PHP 8.4) dengan ekstensi `pdo`, `mbstring`, `openssl`, `curl`, `gd`, `fileinfo`
- Composer >= 2.x
- Node.js >= 18.x & NPM
- Python >= 3.10 dengan pip
- MySQL / MariaDB

---

## 📦 Panduan Instalasi

1. **Clone Repositori**:
   ```bash
   git clone <url-repository>
   cd PAL-SIBAS.AI
   ```

2. **Instal Dependensi PHP & JavaScript**:
   ```bash
   composer install --optimize-autoloader --no-dev
   npm install
   npm run build
   ```

3. **Konfigurasi Lingkungan (`.env`)**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) dan `APP_URL`.

4. **Migrasi Database & Seeder**:
   ```bash
   php artisan migrate --seed
   ```

5. **Hubungkan Storage Publik**:
   ```bash
   php artisan storage:link
   ```

6. **Instal Dependensi Python AI Engine**:
   ```bash
   pip install torch torchvision ultralytics opencv-python pillow numpy scikit-learn
   ```

7. **Jalankan Aplikasi**:
   ```bash
   php artisan serve
   ```
   Akses sistem melalui peramban di `http://127.0.0.1:8000`.

---

## 🔒 Hak Cipta & Lisensi

Dikembangkan untuk **Pemerintah Kelurahan Palanro**, Kecamatan Mallusetasi, Kabupaten Barru, Sulawesi Selatan.  
Seluruh hak cipta dilindungi undang-undang.
