<?php

namespace Database\Seeders;

use App\Models\Innovation;
use Illuminate\Database\Seeder;

class InnovationSeeder extends Seeder
{
    public function run(): void
    {
        $innovations = [
            [
                'title' => 'Sistem Monitoring Kualitas Air Tambak Berbasis Sensor IoT',
                'slug' => 'sistem-monitoring-kualitas-air-tambak-berbasis-sensor-iot',
                'inventor_name' => 'Dr. Budi Santoso, M.T.',
                'study_program' => 'Teknik Elektro',
                'ip_type' => 'Paten',
                'ip_status' => 'Terdaftar',
                'registration_number' => 'PAT-2026-00412',
                'submission_date' => '2026-01-12',
                'description' => "Perangkat pelampung sensor berbasis Internet of Things (IoT) ini dirancang khusus untuk memantau parameter kritis kualitas air tambak budidaya udang dan ikan secara real-time, meliputi kadar oksigen terlarut (DO), derajat keasaman (pH), salinitas, dan suhu air.\n\nData pengukuran dikirimkan secara nirkabel melalui jaringan LoRaWAN menuju dasbor pemantauan terpusat dan aplikasi seluler pembudidaya, lengkap dengan peringatan dini otomatis apabila parameter melewati ambang batas aman.\n\nManfaat: menurunkan risiko kematian massal biota tambak akibat fluktuasi oksigen terlarut pada malam hari, menghemat biaya operasional pakan dan aerator hingga 25% melalui aktivasi kincir air otomatis, serta siap diproduksi secara lokal dengan tingkat komponen dalam negeri (TKDN) di atas 60%.\n\nSpesifikasi teknis: konektivitas LoRaWAN 920–923 MHz dengan jangkauan hingga 5 km di area terbuka; daya dari panel surya terintegrasi 10W dan baterai LiFePO4 tahan hingga 7 hari tanpa sinar matahari; casing dengan standar proteksi air IP68 tahan korosi air payau.",
                'thumbnail' => 'images/iot-kualitas-air.jpg',
            ],
            [
                'title' => 'Aplikasi Deteksi Dini Penyakit Daun Padi Berbasis Visi Komputer',
                'slug' => 'aplikasi-deteksi-dini-penyakit-daun-padi-berbasis-visi-komputer',
                'inventor_name' => 'Dr. Siti Aminah, M.Kom.',
                'study_program' => 'Teknik Informatika',
                'ip_type' => 'Hak Cipta',
                'ip_status' => 'Proses',
                'registration_number' => 'EC00202604819',
                'submission_date' => '2026-02-18',
                'description' => 'Aplikasi seluler dan sistem visi komputer yang mampu mengidentifikasi penyakit daun padi seperti hawar daun, blast, dan bercak coklat dari citra foto yang diambil langsung di lahan sawah. Model machine learning terlatih pada ribuan citra daun lokal memberikan rekomendasi penanganan awal beserta estimasi tingkat keparahan dalam hitungan detik.',
                'thumbnail' => 'images/deteksi-penyakit-padi.jpg',
            ],
            [
                'title' => 'Kemasan Pangan Biodegradable Berbasis Serat Bambu',
                'slug' => 'kemasan-pangan-biodegradable-berbasis-serat-bambu',
                'inventor_name' => 'Ir. Rina Kusuma, M.T.',
                'study_program' => 'Teknologi Pertanian',
                'ip_type' => 'Desain Industri',
                'ip_status' => 'Diajukan',
                'registration_number' => 'DI-2026-00185',
                'submission_date' => '2026-03-05',
                'description' => 'Desain kemasan pangan ramah lingkungan yang dibuat dari komposit serat bambu dan pati jagung tanpa lapisan plastik. Struktur kemasan dirancang kokoh untuk melindungi produk selama distribusi, tahan kelembapan sedang, serta terdegradasi secara alami dalam waktu singkat setelah dibuang.',
                'thumbnail' => 'images/kemasan-serat-bambu.jpg',
            ],
            [
                'title' => 'Pengering Hasil Pertanian Tenaga Surya Hibrida Otomatis',
                'slug' => 'pengering-hasil-pertanian-tenaga-surya-hibrida-otomatis',
                'inventor_name' => 'Dr. Ahmad Fauzi, S.T., M.T.',
                'study_program' => 'Teknik Mesin',
                'ip_type' => 'Paten',
                'ip_status' => 'Terdaftar',
                'registration_number' => 'PAT-2025-01944',
                'submission_date' => '2025-08-21',
                'description' => 'Ruang pengering hasil pertanian yang memanfaatkan energi surya sebagai sumber utama dengan pemanas cadangan biomassa dan sistem kontrol kelembapan otomatis. Alat ini menjaga suhu pengeringan tetap stabil, mempersingkat waktu pengeringan gabah dan cabai, serta menekan penggunaan bahan bakar fosil bagi pelaku usaha tani.',
                'thumbnail' => 'images/pengering-tenaga-surya.jpg',
            ],
            [
                'title' => 'Merek Produk Minuman Herbal Terstandar NusantaraFit',
                'slug' => 'merek-produk-minuman-herbal-terstandar-nusantarafit',
                'inventor_name' => 'apt. Dewi Lestari, M.Farm.',
                'study_program' => 'Farmasi',
                'ip_type' => 'Merek',
                'ip_status' => 'Ditolak',
                'registration_number' => 'MRK-2026-00073',
                'submission_date' => '2026-02-02',
                'description' => 'Identitas merek untuk lini minuman herbal terstandar berbasis rempah Nusantara yang dikembangkan bersama laboratorium farmasi kampus. Pengajuan merek ditolak karena kesamaan dengan pendaftaran sebelumnya dan saat ini sedang dalam proses penyesuaian identitas visual.',
                'thumbnail' => 'images/kemasan-serat-bambu.jpg',
            ],
            [
                'title' => 'Perangkat Lunak Simulasi Jaringan Mikrokontroler Virtual',
                'slug' => 'perangkat-lunak-simulasi-jaringan-mikrokontroler-virtual',
                'inventor_name' => 'Ir. Bagus Pratama, M.Cs.',
                'study_program' => 'Teknik Informatika',
                'ip_type' => 'Hak Cipta',
                'ip_status' => 'Terdaftar',
                'registration_number' => 'EC00202601124',
                'submission_date' => '2026-01-26',
                'description' => 'Platform simulasi berbasis web untuk memodelkan jaringan beberapa mikrokontroler secara virtual, lengkap dengan debugger langkah-demi-langkah, visualisasi sinyal digital, dan ekspor konfigurasi langsung ke papan pengembangan. Digunakan sebagai media pembelajaran praktikum sistem tertanam tanpa memerlukan perangkat keras fisik dalam jumlah besar.',
                'thumbnail' => 'images/riset-lab-kampus.jpg',
            ],
        ];

        foreach ($innovations as $innovation) {
            Innovation::updateOrCreate(
                ['slug' => $innovation['slug']],
                $innovation
            );
        }
    }
}
