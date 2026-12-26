# Product Requirements Document (PRD)
## Portal Inovasi & HKI

### 1. Ringkasan Proyek
**Portal Inovasi & HKI** adalah aplikasi web berbasis Laravel 13 yang berfungsi sebagai katalog publik hasil riset, inovasi, dan Hak Kekayaan Intelektual (HKI), sekaligus panel pengelolaan data (dashboard admin) untuk pengelola pusat inovasi.

Aplikasi ini dirancang agar pengunjung dapat mencari, menyaring, dan melihat detail setiap inovasi dengan mudah (baik di desktop maupun mobile), sementara admin dapat mengelola data inovasi secara terstruktur.

---

### 2. Tujuan Produk
- Menyediakan etalase digital terpusat untuk publikasi hasil riset, inovasi teknologi, dan status HKI.
- Memudahkan masyarakat, mitra industri, dan sivitas akademika menemukan inovasi berdasarkan kategori atau kata kunci.
- Memudahkan admin pusat inovasi menambah, memperbarui, dan memantau status HKI dari setiap inovasi.

---

### 3. Target Pengguna
1. **Pengunjung / Publik / Mitra Industri (Guest)**
   - Menjelajahi beranda portal, melihat inovasi unggulan, dan statistik ringkas.
   - Mencari dan memfilter katalog inovasi.
   - Melihat halaman detail inovasi beserta status HKI dan informasi kontaknya.
2. **Administrator (Admin Pusat Inovasi)**
   - Login ke sistem dan mengakses Dashboard Admin.
   - Melihat ringkasan statistik inovasi dan status HKI.
   - Mengelola data inovasi (Tambah, Lihat, Ubah, Hapus / CRUD) beserta gambar dan status publikasinya.

---

### 4. Ruang Lingkup Halaman & Fitur (MVP)

#### A. Halaman Publik
1. **Beranda (`/` — ref: `design/pages/beranda-desktop.html` & `beranda-mobile.html`)**
   - Hero section dengan judul utama dan tombol ajakan menuju katalog inovasi.
   - Ringkasan statistik (jumlah inovasi, HKI terdaftar, mitra/peneliti).
   - Daftar inovasi unggulan yang diambil dari database.
   - Profil singkat pusat inovasi / sambutan kepala pusat inovasi.

2. **Katalog Inovasi (`/katalog` atau `/inovasi` — ref: `design/pages/katalog-inovasi-desktop.html` & `katalog-inovasi-mobile.html`)**
   - Daftar seluruh inovasi yang berstatus terpublikasi dalam format kartu/grid responsif.
   - Fitur pencarian berdasarkan judul atau ringkasan inovasi.
   - Filter berdasarkan kategori dan/atau status HKI.
   - Pagination (jika jumlah data bertambah).

3. **Detail Inovasi (`/inovasi/{slug}` atau `/inovasi/{id}` — ref: `design/pages/detail-inovasi-desktop.html` & `detail-inovasi-mobile.html`)**
   - Gambar utama inovasi, judul, kategori, tahun, dan nama peneliti/tim.
   - Deskripsi lengkap inovasi dan manfaatnya.
   - Status & informasi HKI (misal: Paten, Hak Cipta, Desain Industri, Proses Pengajuan, Terdaftar).
   - Rekomendasi inovasi terkait lainnya.

#### B. Halaman Admin (Memerlukan Autentikasi)
4. **Dashboard Admin (`/admin/dashboard` — ref: `design/pages/dashboard-admin-desktop.html` & `dashboard-admin-mobile.html`)**
   - Kartu statistik ringkas (Total Inovasi, Terdaftar HKI, Dalam Proses, Draft).
   - Tabel daftar inovasi dengan aksi cepat (Edit, Hapus, Lihat Detail).
   - Formulir Tambah & Edit data inovasi (termasuk upload gambar atau pemilihan aset lokal).

---

### 5. Kebutuhan Teknis
- **Framework:** Laravel 13
- **Bahasa / Runtime:** PHP 8.4 (sesuai kebutuhan Laravel 13)
- **Database:** MySQL / MariaDB (`portal_inovasi_hki` via XAMPP)
- **Frontend:** Blade Template + Tailwind CSS (mengikuti token dan komponen dari `design/design-system.md`, `design/design-tokens.json`, dan `design/design-components.json`)
- **Aset Desain:** Menggunakan gambar dari `design/assets/` yang disalin/dikelola di `public/images/` saat implementasi.
- **Locale & Timezone:** `id` (Bahasa Indonesia), `Asia/Jakarta`

---

### 6. Struktur Data Utama (`innovations`)
Menyesuaikan model `app/Models/Innovation.php` dan migrasi yang sudah ada, data inovasi minimal mencakup:
- Identitas inovasi: `id`, `title`, `slug`
- Informasi utama: `summary` / `description`, `category`, `year`, `inventor` / `researcher`
- Status HKI: `hki_type`, `hki_status`, `registration_number` (opsional)
- Media & publikasi: `image_path`, `is_featured`, `status` (published/draft)
- Timestamp: `created_at`, `updated_at`

*(Catatan: Sesuaikan nama kolom persis dengan file migrasi `0001_01_01_000003_create_innovations_table.php` agar tidak bentrok.)*

---

### 7. Batasan & Aturan Pengembangan
- Jangan menghapus atau mengubah isi folder `design/`, `design/docs/`, dan file `AGENTS.md`.
- Semua tampilan Blade harus responsif mengikuti acuan versi desktop dan mobile di `design/pages/`.
- Pastikan validasi input diterapkan di setiap form admin serta halaman admin dilindungi middleware autentikasi.
- Gunakan data awal (*Seeder*) dengan gambar dari `design/assets/` agar tampilan langsung terisi saat diuji:
  - `deteksi-penyakit-padi.jpg`
  - `iot-kualitas-air.jpg`
  - `kemasan-serat-bambu.jpg`
  - `kepala-pusat-inovasi.jpg`
  - `pengering-tenaga-surya.jpg`
  - `riset-lab-kampus.jpg`