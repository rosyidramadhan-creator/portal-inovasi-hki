# AGENTS.md — Panduan Pengembangan Portal Pusat Inovasi dan HKI

## 1. Konteks Proyek
* **Nama Proyek:** Portal Pusat Inovasi dan HKI (Project 28)
* **Pengembang:** Rosyid Ramadhan (NIM: C030325137) — D3 Teknik Informatika Poliban
* **Acuan Utama:** Lihat `docs/PRD.md` untuk rincian fitur, hak akses, dan skema tabel.

## 2. Tech Stack & Batasan Teknis
* **Backend:** Laravel 13
* **Frontend:** Blade Templates, Tailwind CSS, Alpine.js
* **Database:** MySQL (lokal via XAMPP) dan PostgreSQL (Supabase untuk produksi/Vercel)
* **Responsivitas Wajib:** Semua halaman harus tampil rapi tanpa horizontal scroll atau elemen terpotong pada lebar **360 px** (mobile) dan **1366 px** (desktop).

## 3. Aturan Desain & Antarmuka (UI/UX)
* Ikuti hasil ekspor desain dari Google Stitch yang berada di folder `design/`.
* Gunakan palet warna institusi yang profesional dan bersih (dominasi putih/abu-abu terang, aksen biru tua/navy untuk header/tombol utama, serta warna status HKI yang jelas: hijau untuk *Terdaftar*, kuning/oranye untuk *Proses*, biru untuk *Diajukan*, merah untuk *Ditolak*).
* Gunakan komponen Blade yang dapat digunakan ulang (seperti `navbar`, `footer`, dan `innovation-card`).

## 4. Aturan Database & Kode
* **Tabel Utama:** `innovations` (kolom: `id`, `title`, `slug`, `inventor_name`, `study_program`, `ip_type`, `ip_status`, `registration_number`, `submission_date`, `description`, `thumbnail`, `timestamps`).
* **Keamanan:** Dilarang menulis API key, password database, atau kredensial rahasia langsung di dalam kode (*hardcode*). Jangan pernah mengunggah file `.env` ke GitHub.
* Gunakan *Eloquent ORM* dan validasi Laravel pada setiap form CRUD admin.
* Pastikan semua rute publik (Beranda, Berita, Pengumuman, Katalog Inovasi, Detail Inovasi) dapat diakses tanpa login.