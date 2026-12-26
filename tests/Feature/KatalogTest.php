<?php

namespace Tests\Feature;

use App\Models\Innovation;
use Database\Seeders\InnovationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_katalog_menampilkan_daftar_inovasi_dan_terhubung_dari_beranda(): void
    {
        $this->seed(InnovationSeeder::class);

        $response = $this->get(route('katalog'));

        $response->assertStatus(200)
            ->assertSee('Katalog Inovasi &amp; Status HKI', false)
            ->assertSee('Menampilkan 6 inovasi')
            ->assertSee(route('inovasi.show', 'sistem-monitoring-kualitas-air-tambak-berbasis-sensor-iot'))
            ->assertSee('PAT-2026-00412');

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee(route('katalog'))
            ->assertSee(route('inovasi.show', 'sistem-monitoring-kualitas-air-tambak-berbasis-sensor-iot'));
    }

    public function test_katalog_dapat_mencari_berdasarkan_judul_inventor_dan_nomor_registrasi(): void
    {
        $this->seed(InnovationSeeder::class);

        $this->get(route('katalog', ['q' => 'IoT']))
            ->assertStatus(200)
            ->assertSee('Sistem Monitoring Kualitas Air Tambak Berbasis Sensor IoT')
            ->assertDontSee('Merek Produk Minuman Herbal Terstandar NusantaraFit');

        $this->get(route('katalog', ['q' => 'Budi Santoso']))
            ->assertStatus(200)
            ->assertSee('PAT-2026-00412')
            ->assertDontSee('PAT-2025-01944');

        $this->get(route('katalog', ['q' => 'PAT-2025-01944']))
            ->assertStatus(200)
            ->assertSee('Pengering Hasil Pertanian Tenaga Surya Hibrida Otomatis')
            ->assertDontSee('DI-2026-00185');
    }

    public function test_katalog_dapat_memfilter_jenis_dan_status_hki(): void
    {
        $this->seed(InnovationSeeder::class);

        $this->get(route('katalog', ['ip_type' => 'Paten', 'ip_status' => 'Terdaftar']))
            ->assertStatus(200)
            ->assertSee('Menampilkan 2 inovasi')
            ->assertSee('PAT-2026-00412')
            ->assertSee('PAT-2025-01944')
            ->assertDontSee('EC00202604819')
            ->assertDontSee('MRK-2026-00073');

        $this->get(route('katalog', ['ip_status' => 'Ditolak']))
            ->assertStatus(200)
            ->assertSee('Menampilkan 1 inovasi')
            ->assertSee('MRK-2026-00073')
            ->assertDontSee('PAT-2026-00412');

        $this->get(route('katalog', ['ip_type' => 'Tidak Valid']))
            ->assertRedirect();
    }

    public function test_katalog_menampilkan_state_kosong_untuk_pencarian_tidak_cocok(): void
    {
        $this->seed(InnovationSeeder::class);

        $this->get(route('katalog', ['q' => 'inovasi-yang-tidak-ada']))
            ->assertStatus(200)
            ->assertSee('Tidak ada inovasi yang ditemukan')
            ->assertSee('Reset Filter');
    }

    public function test_katalog_paginasi_berfungsi_dan_mempertahankan_filter(): void
    {
        $this->seed(InnovationSeeder::class);

        foreach (range(1, 3) as $suffix) {
            Innovation::create([
                'title' => 'Inovasi Tambahan '.$suffix,
                'slug' => 'inovasi-tambahan-'.$suffix,
                'inventor_name' => 'Dr. Peneliti '.$suffix,
                'study_program' => 'Teknik Informatika',
                'ip_type' => 'Paten',
                'ip_status' => 'Terdaftar',
                'registration_number' => 'PAT-2026-009'.$suffix,
                'submission_date' => '2025-01-0'.$suffix,
                'description' => 'Deskripsi inovasi tambahan '.$suffix,
                'thumbnail' => 'images/riset-lab-kampus.jpg',
            ]);
        }

        $this->get(route('katalog'))
            ->assertStatus(200)
            ->assertSee('Halaman 1 dari 2')
            ->assertSee('Menampilkan 9 inovasi')
            ->assertSee(route('katalog', ['page' => 2]))
            ->assertDontSee('Inovasi Tambahan 1');

        $this->get(route('katalog', ['page' => 2]))
            ->assertStatus(200)
            ->assertSee('Halaman 2 dari 2')
            ->assertSee('Inovasi Tambahan 1')
            ->assertSee('Inovasi Tambahan 3')
            ->assertSee(route('katalog'));

        $this->get(route('katalog', ['ip_type' => 'Paten', 'page' => 2]))
            ->assertStatus(200)
            ->assertSee('ip_type=Paten')
            ->assertSee('Menampilkan 5 inovasi');
    }

    public function test_alias_rute_inovasi_menampilkan_katalog(): void
    {
        $this->seed(InnovationSeeder::class);

        $this->get('/inovasi')
            ->assertStatus(200)
            ->assertSee('Katalog Inovasi &amp; Status HKI', false);
    }
}
