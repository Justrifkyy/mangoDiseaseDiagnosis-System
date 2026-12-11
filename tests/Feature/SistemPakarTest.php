<?php

namespace Tests\Feature;

use App\Models\Gejala;
use App\Models\Konsultasi;
use App\Models\User;
use Database\Seeders\PakarSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SistemPakarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PakarSeeder::class);
    }

    public function test_public_pages_accessible_without_login(): void
    {
        // Beranda
        $this->get('/')
            ->assertOk()
            ->assertSeeText('Sistem Pakar Diagnosis Penyakit Mangga Harum Manis')
            ->assertSee('Antraknosa')
            ->assertSee('Embun Tepung')
            ->assertSee('Embun Jelaga')
            ->assertSee('Login Admin');

        // Analisis Penyakit (pertanyaan gejala + foto Cloudinary)
        $this->get('/analisis')
            ->assertOk()
            ->assertSee('Analisis Penyakit Mangga')
            ->assertSee('G01')
            ->assertSee('G18')
            ->assertSee('res.cloudinary.com/ds2mfe74p/image/upload/f_auto,q_auto');

        // Alias /konsultasi redirect ke /analisis
        $this->get('/konsultasi')->assertRedirect('/analisis');

        // Informasi Penyakit & Tentang Sistem
        $this->get('/informasi-penyakit')
            ->assertOk()
            ->assertSee('Colletotrichum gloeosporioides');

        $this->get('/informasi-sistem')
            ->assertOk()
            ->assertSee('Universitas Muslim Indonesia | 2027');

        // Halaman Login Admin
        $this->get('/login')
            ->assertOk()
            ->assertSee('Login Admin');
    }

    public function test_guest_farmer_can_run_diagnosis_without_login(): void
    {
        // Validasi tanpa gejala
        $this->post('/analisis/proses', ['gejala' => []])
            ->assertSessionHasErrors('gejala');

        // Analisis dengan G02 + G04 -> Antraknosa (Rule R1)
        $ids = Gejala::whereIn('kode_gejala', ['G02', 'G04'])->pluck('id_gejala')->all();

        $response = $this->post('/analisis/proses', [
            'nama_pengunjung'   => 'Pak Rahman',
            'alamat_pengunjung' => "Dusun Bontopanno, A'bbulosibatang",
            'gejala'            => $ids,
        ]);

        $konsultasi = Konsultasi::latest('id_konsultasi')->first();
        $this->assertNotNull($konsultasi);
        $this->assertNull($konsultasi->id_user);
        $this->assertSame('Pak Rahman', $konsultasi->nama_pengunjung);

        $response->assertRedirect('/analisis/hasil/' . $konsultasi->id_konsultasi);

        $this->get('/analisis/hasil/' . $konsultasi->id_konsultasi)
            ->assertOk()
            ->assertSee('Antraknosa')
            ->assertSee('Pak Rahman')
            ->assertSee('R1');

        // Uji salah satu rule baru dari 85 rule (R6: IF G02 AND G11 THEN P01)
        $newRuleIds = Gejala::whereIn('kode_gejala', ['G02', 'G11'])->pluck('id_gejala')->all();
        $this->post('/analisis/proses', ['gejala' => $newRuleIds]);
        $kNew = Konsultasi::latest('id_konsultasi')->first();

        $this->get('/analisis/hasil/' . $kNew->id_konsultasi)
            ->assertOk()
            ->assertSee('Antraknosa')
            ->assertSee('R6');

        // Analisis fallback (G04 + G03 tanpa rule penuh)
        $fallbackIds = Gejala::whereIn('kode_gejala', ['G04', 'G03'])->pluck('id_gejala')->all();
        $this->post('/analisis/proses', ['gejala' => $fallbackIds]);
        $k2 = Konsultasi::latest('id_konsultasi')->first();

        $this->get('/analisis/hasil/' . $k2->id_konsultasi)
            ->assertOk()
            ->assertSee('fallback');
    }

    public function test_guest_blocked_from_admin_routes(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/penyakit')->assertRedirect('/login');
        $this->get('/gejala')->assertRedirect('/login');
        $this->get('/rule-base')->assertRedirect('/login');
        $this->get('/solusi')->assertRedirect('/login');
        $this->get('/riwayat')->assertRedirect('/login');
    }

    public function test_admin_login_panel_crud_and_logout(): void
    {
        // Login salah
        $this->post('/login', [
            'username' => 'admin',
            'password' => 'salah123',
        ])->assertSessionHasErrors('login');

        // Login benar (admin saja, tanpa field peran)
        $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();

        // Semua halaman panel admin render OK (85 rule base baru)
        $this->get('/dashboard')->assertOk()->assertSee('85');
        $this->get('/penyakit')->assertOk()->assertSee('Antraknosa');
        $this->get('/gejala')->assertOk()->assertSee('G01');
        $this->get('/rule-base')->assertOk()->assertSee('R1');
        $this->get('/rule-base?tab=probabilitas')->assertOk()->assertSee('0,85');
        $this->get('/solusi')->assertOk()->assertSee('S01');
        $this->get('/riwayat')->assertOk();

        // CRUD Penyakit & cek duplikat
        $this->post('/penyakit', [
            'kode_penyakit' => 'P04',
            'nama_penyakit' => 'Bercak Daun',
            'penyebab'      => 'Pestalotiopsis mangiferae',
            'nilai_prior'   => 0.25,
        ])->assertRedirect('/penyakit');

        $this->assertDatabaseHas('data_penyakit', ['kode_penyakit' => 'P04']);

        $this->post('/penyakit', [
            'kode_penyakit' => 'P01',
            'nama_penyakit' => 'Duplikat',
            'penyebab'      => 'Test',
        ])->assertSessionHasErrors('kode_penyakit');

        // Logout kembali ke Beranda
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }
}
