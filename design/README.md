# Desain UI/UX — Portal Pusat Inovasi dan HKI

Hasil ekspor resmi dari proyek Google Stitch **"Custom Design System"** (`projects/9816710106650672702`, Design System: `assets/canvas_node_node_6276911180297691541`).

## Struktur Folder

```text
design/
├── README.md                 # Indeks & panduan referensi desain
├── design-system.md          # Dokumentasi lengkap Design System (warna, tipografi, layout, komponen)
├── design-tokens.json        # Token desain & identitas brand (JSON terstruktur)
├── design-components.json    # Spesifikasi 5 komponen dasar (Badge, Button, Card, Table, Typography)
├── assets/                   # 6 gambar unik hasil deduplikasi dari HTML ekspor Stitch
│   ├── deteksi-penyakit-padi.jpg
│   ├── iot-kualitas-air.jpg
│   ├── kemasan-serat-bambu.jpg
│   ├── kepala-pusat-inovasi.jpg
│   ├── pengering-tenaga-surya.jpg
│   └── riset-lab-kampus.jpg
└── pages/                    # 8 halaman HTML bersih (gambar terhubung ke ../assets/)
    ├── beranda-desktop.html
    ├── beranda-mobile.html
    ├── katalog-inovasi-desktop.html
    ├── katalog-inovasi-mobile.html
    ├── detail-inovasi-desktop.html
    ├── detail-inovasi-mobile.html
    ├── dashboard-admin-desktop.html
    └── dashboard-admin-mobile.html
```

## Daftar Halaman Hasil Ekspor

| Halaman | Viewport | File HTML | Node Stitch | Ukuran Kanvas | Jumlah Ref. Gambar |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Beranda** | Desktop | [`pages/beranda-desktop.html`](pages/beranda-desktop.html) | `node_7883700629658733240` | 1366 × 3140 | 5 |
| **Beranda** | Mobile | [`pages/beranda-mobile.html`](pages/beranda-mobile.html) | `node_7896596196727840122` | 390 × 2960 | 4 |
| **Katalog Inovasi** | Desktop | [`pages/katalog-inovasi-desktop.html`](pages/katalog-inovasi-desktop.html) | `node_10270777189044439265` | 1366 × 1601 | 6 |
| **Katalog Inovasi** | Mobile | [`pages/katalog-inovasi-mobile.html`](pages/katalog-inovasi-mobile.html) | `node_12562940143700930537` | 390 × 1862 | 3 |
| **Detail Inovasi** | Desktop | [`pages/detail-inovasi-desktop.html`](pages/detail-inovasi-desktop.html) | `node_12562940143700930113` | 1366 × 1231 | 1 |
| **Detail Inovasi** | Mobile | [`pages/detail-inovasi-mobile.html`](pages/detail-inovasi-mobile.html) | `node_13597140241273417236` | 390 × 1147 | 1 |
| **Dashboard Admin** | Desktop | [`pages/dashboard-admin-desktop.html`](pages/dashboard-admin-desktop.html) | `node_10158151324775981251` | 1366 × 1159 | 0 |
| **Dashboard Admin** | Mobile | [`pages/dashboard-admin-mobile.html`](pages/dashboard-admin-mobile.html) | `node_12451364547886338667` | 390 × 1273 | 0 |

> **Catatan Screenshot:** API Stitch tidak menyertakan file screenshot (`screenshot: {}`) pada ke-8 screen di atas. Seluruh HTML dapat dibuka langsung di browser untuk pratinjau visual lengkap (gambar sudah diekstrak ke `design/assets/`).

## Ringkasan Design System

Lihat rincian lengkap di [`design-system.md`](design-system.md) dan [`design-tokens.json`](design-tokens.json).

### Palet Warna Utama (Light Mode)
| Peran | Token | Hex |
| :--- | :--- | :--- |
| Heading / Tinta Utama | `navy-ink` | `#0F172A` |
| Header / Navigasi Institusi | `navy-primary` | `#1E3A8A` |
| Aksen / Tombol Utama | `accent-blue` | `#2563EB` |
| Latar Halaman | `background` / `surface-subtle` | `#F8FAFC` |
| Kartu / Kontainer | `surface-white` | `#FFFFFF` |
| Garis Batas | `border-hairline` | `#E2E8F0` |

### Warna Semantik Status HKI
| Status | Teks / Utama | Latar Badge |
| :--- | :--- | :--- |
| **Terdaftar** | `#006D30` | `#DCFCE7` |
| **Proses** | `#9B4500` | `#FEF3C7` |
| **Diajukan** | `#2151DA` | `#DBEAFE` |
| **Ditolak** | `#BF0715` | `#FFDAD6` |

### Tipografi
- **Heading & Navigasi:** `Plus Jakarta Sans`
- **Isi Teks, Tabel & Form:** `Instrument Sans`
- **Nomor Registrasi HKI & Kode Tabular:** `Spline Sans Mono`

### Grid & Responsivitas
- **Desktop (`1366px`):** Max container `1240px`, 12 kolom, gutter `24px`. Sidebar admin tetap `240px`.
- **Mobile (`360px`):** 4 kolom, margin halaman `16px`, gutter `16px`, tanpa *horizontal scroll*. Navbar berubah menjadi *hamburger drawer*.

## Aset Gambar (`design/assets/`)

Gambar base64 dari HTML asli Stitch telah diekstrak dan dideduplikasi berdasarkan hash SHA-256 (hemat dari ~20 MB menjadi ~4,4 MB):

| File | Kegunaan |
| :--- | :--- |
| `riset-lab-kampus.jpg` | Hero / suasana riset laboratorium kampus |
| `kepala-pusat-inovasi.jpg` | Foto Kepala Pusat Inovasi dan HKI |
| `iot-kualitas-air.jpg` | Sistem Monitoring Kualitas Air Tambak IoT |
| `deteksi-penyakit-padi.jpg` | Aplikasi Deteksi Dini Penyakit Daun Padi |
| `kemasan-serat-bambu.jpg` | Kemasan Pangan Biodegradable Serat Bambu / NusantaraFit |
| `pengering-tenaga-surya.jpg` | Pengering Hasil Pertanian Tenaga Surya Hibrida |

## Catatan Implementasi Laravel Blade
- File HTML pada `design/pages/` menjadi acuan langsung untuk komponen Blade reusable (`navbar`, `footer`, `innovation-card`, badge status HKI, tabel admin).
- Pastikan lebar **360 px** (mobile) dan **1366 px** (desktop) tetap rapi tanpa *horizontal scroll* atau elemen terpotong.
- Status HKI (`Terdaftar`, `Proses`, `Diajukan`, `Ditolak`) selalu dipasangkan dengan teks/ikon yang jelas agar memenuhi kontras WCAG AA (`>= 4.5:1`).
