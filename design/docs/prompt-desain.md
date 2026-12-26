# Prompt Desain UI/UX — Google Stitch
**Proyek:** Portal Pusat Inovasi dan HKI (Project 28)

---

## Prompt Utama (Beranda & Katalog Inovasi)

> Buatkan desain antarmuka web yang modern, profesional, dan responsif (tampilan desktop 1366px dan mobile 360px) untuk **Portal Pusat Inovasi dan HKI** sebuah perguruan tinggi (bahasa Indonesia).
>
> **Gaya Visual:**
> - Tema: Bersih, akademis, dan modern (*clean institutional UI*).
> - Palet Warna: Latar belakang putih bersih (`#FFFFFF`) dan abu-abu sangat terang (`#F8FAFC`), warna utama biru tua/navy (`#0F172A` / `#1E3A8A`), aksen biru cerah (`#2563EB`) untuk tombol aksi.
> - Tipografi: Sans-serif modern yang mudah dibaca (seperti Inter atau Plus Jakarta Sans).
> - Badge Status HKI: Hijau (`Terdaftar`), Kuning/Amber (`Proses`), Biru (`Diajukan`), Merah (`Ditolak`).
>
> **Halaman 1 — Beranda (Landing Page):**
> 1. **Navbar:** Logo "Pusat Inovasi & HKI", menu navigasi (Beranda, Profil, Katalog Inovasi, Berita, Fasilitas), dan tombol "Login Admin" di kanan.
> 2. **Hero Section:** Judul utama "Mendorong Riset dan Perlindungan Inovasi Kampus", subjudul singkat, tombol CTA utama "Jelajahi Katalog Inovasi" dan tombol sekunder "Ajukan Konsultasi HKI", disertai ilustrasi/gambar teknologi atau riset modern di sisi kanan.
> 3. **Statistik Ringkas (4 Kartu):** Total Inovasi, HKI Terdaftar, Dalam Proses, Mitra Industri.
> 4. **Sambutan Kepala Pusat & Visi-Misi:** Tata letak 2 kolom (foto/profil di kiri, teks sambutan serta poin visi-misi di kanan).
> 5. **Preview Katalog Inovasi Terbaru:** Grid 3 kartu inovasi lengkap dengan thumbnail, judul, nama inventor, badge jenis HKI (Paten/Hak Cipta/dll.), badge status HKI, dan tombol "Lihat Semua Inovasi".
> 6. **Berita & Pengumuman:** 2 kolom atau grid kartu berita terbaru dan daftar pengumuman penting dengan tanggal.
> 7. **Program Studi & Fasilitas:** Daftar logo/kartu singkat prodi terkait serta kartu fasilitas (Ruang Inkubasi, Klinik HKI, Lab Prototyping).
> 8. **Footer:** Alamat kampus, kontak email/telepon, tautan cepat, dan hak cipta.
>
> **Halaman 2 — Katalog Inovasi & Status HKI:**
> 1. Header halaman dengan judul "Katalog Inovasi & Status HKI" dan breadcrumb.
> 2. Bar pencarian (*search bar*) di bagian atas serta filter dropdown berdasarkan **Jenis HKI** (Semua, Paten, Hak Cipta, Desain Industri, Merek) dan **Status HKI** (Semua, Terdaftar, Proses, Diajukan, Ditolak).
> 3. Grid 3 kolom (desktop) / 1 kolom (mobile) berisi kartu inovasi dengan foto, badge status HKI berwarna, judul, inventor, prodi, nomor registrasi, dan tombol "Detail".
> 4. Pagination di bagian bawah.
>
> **Halaman 3 — Detail Inovasi:**
> 1. Breadcrumb kembali ke katalog.
> 2. Layout 2 kolom: Gambar besar karya inovasi di kiri; detail lengkap di kanan (Judul, badge Jenis & Status HKI, Nama Inventor, Program Studi, Nomor Permohonan/Sertifikat, Tanggal Pengajuan).
> 3. Tab atau bagian deskripsi lengkap dan manfaat inovasi di bawahnya.

---

## Prompt Revisi (Gunakan untuk memenuhi syarat minimal 2x revisi di Tugas 4)

### Revisi 1 — Penyempurnaan Mobile (360px) & Filter
> "Revisi tampilan pada ukuran mobile 360px: pastikan bar pencarian dan kedua dropdown filter di halaman Katalog Inovasi tersusun vertikal dengan rapi (full-width) tanpa keluar batas layar. Tambahkan menu hamburger pada navbar mobile."

### Revisi 2 — Konsistensi Badge & Kontras Admin
> "Revisi desain kartu inovasi dan tambahkan tampilan halaman Dashboard Admin sederhana dengan sidebar navigasi (Ringkasan, Kelola Inovasi, Berita & Pengumuman, Fasilitas). Tampilkan tabel CRUD `innovations` dengan tombol Tambah, Edit, dan Hapus yang jelas, serta pastikan warna badge status HKI konsisten dengan halaman publik."