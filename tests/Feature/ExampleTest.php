<?php

namespace Tests\Feature;

use Database\Seeders\InnovationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $this->seed(InnovationSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Mendorong Riset dan Perlindungan Inovasi Kampus')
            ->assertSee('Sistem Monitoring Kualitas Air Tambak Berbasis Sensor IoT')
            ->assertSee('PAT-2026-00412');
    }
}
