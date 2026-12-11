<?php

namespace Tests\Feature;

use Database\Seeders\PakarSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_renders_public_beranda_without_login(): void
    {
        $this->seed(PakarSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSeeText('Sistem Pakar Diagnosis Penyakit Mangga Harum Manis');
    }
}
