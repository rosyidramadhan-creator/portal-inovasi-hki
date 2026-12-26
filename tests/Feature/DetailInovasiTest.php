<?php

namespace Tests\Feature;

use Database\Seeders\InnovationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DetailInovasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_detail_menampilkan_informasi_lengkap_dan_rekomendasi_terkait(): void
    {
        $this->seed(InnovationSeeder::class);

        $slug = 'sistem-monitoring-kualitas-air-tambak-berbasis-sensor-iot';

        $response = $this->get(route('inovasi.show', $slug));

        $response->assertStatus(200)
            ->assertSee('Sistem Monitoring Kualitas Air Tambak Berbasis Sensor IoT')
            ->assertSee('Dr. Budi Santoso, M.T.')
            ->assertSee('Teknik Elektro')
            ->assertSee('PAT-2026-00412')
            ->assertSee('12 Januari 2026')
            ->assertSee('Ringkasan Invensi')
            ->assertSee('Inovasi Terkait')
            ->assertSee(route('katalog'));

        $this->assertSame(3, count($response->viewData('relatedInnovations')));
        $this->assertFalse($response->viewData('relatedInnovations')->contains('slug', $slug));
    }

    public function test_tab_manfaat_dan_spesifikasi_terisi_dari_deskripsi(): void
    {
        $this->seed(InnovationSeeder::class);

        $sections = $this->get(route('inovasi.show', 'sistem-monitoring-kualitas-air-tambak-berbasis-sensor-iot'))
            ->assertStatus(200)
            ->assertSee('Menurunkan risiko kematian massal biota tambak')
            ->assertSee('Konektivitas LoRaWAN 920–923 MHz')
            ->viewData('sections');

        $this->assertNotEmpty($sections['deskripsi']);
        $this->assertCount(3, $sections['manfaat']);
        $this->assertCount(3, $sections['spesifikasi']);
    }

    public function test_detail_mengembalikan_404_untuk_slug_tidak_ditemukan(): void
    {
        $this->seed(InnovationSeeder::class);

        $this->get('/inovasi/slug-yang-tidak-ada')->assertStatus(404);
    }
}
