<?php

namespace Tests\Feature;

use App\Models\Gejala;
use App\Models\Konsultasi;
use App\Models\NilaiProbabilitas;
use App\Models\Penyakit;
use App\Models\Rule;
use App\Models\Solusi;
use App\Models\User;
use Database\Seeders\PakarSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SistemPakarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PakarSeeder::class);
    }

    /* =====================================================================
     * 1. HALAMAN PUBLIK & NAVIGASI TANPA LOGIN
     * ===================================================================== */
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

        // Analisis Penyakit (pertanyaan gejala + foto Cloudinary + filter ?bagian=buah)
        $this->get('/analisis')
            ->assertOk()
            ->assertSee('Analisis Penyakit Mangga')
            ->assertSee('G01')
            ->assertSee('G18')
            ->assertSee('res.cloudinary.com/ds2mfe74p/image/upload/f_auto,q_auto');

        $this->get('/analisis?bagian=buah')->assertOk();

        // Alias /konsultasi redirect ke /analisis
        $this->get('/konsultasi')->assertRedirect('/analisis');

        // Informasi Penyakit untuk ketiga tab penyakit
        $penyakits = Penyakit::orderBy('kode_penyakit')->get();
        $this->get('/informasi-penyakit')->assertOk()->assertSee('Colletotrichum gloeosporioides');
        $this->get('/informasi-penyakit?id=' . $penyakits[1]->id_penyakit)->assertOk()->assertSee('Oidium mangiferae');
        $this->get('/informasi-penyakit?id=' . $penyakits[2]->id_penyakit)->assertOk()->assertSee('Capnodium mangiferae');

        // Tentang Sistem
        $this->get('/informasi-sistem')
            ->assertOk()
            ->assertSee('Universitas Muslim Indonesia | 2027')
            ->assertSee('85');

        // Halaman Login Admin
        $this->get('/login')->assertOk()->assertSee('Login Admin');
    }

    /* =====================================================================
     * 2. AUTENTIKASI ADMIN & PROTEKSI AKSES GUEST / NON-ADMIN
     * ===================================================================== */
    public function test_auth_validation_and_role_protection(): void
    {
        // Guest tidak boleh mengakses halaman maupun aksi CRUD Admin
        $p1 = Penyakit::first();
        $g1 = Gejala::first();
        $r1 = Rule::first();
        $s1 = Solusi::first();

        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/penyakit')->assertRedirect('/login');
        $this->post('/penyakit', [])->assertRedirect('/login');
        $this->put('/penyakit/' . $p1->id_penyakit, [])->assertRedirect('/login');
        $this->delete('/penyakit/' . $p1->id_penyakit)->assertRedirect('/login');
        $this->get('/gejala')->assertRedirect('/login');
        $this->post('/gejala', [])->assertRedirect('/login');
        $this->get('/rule-base')->assertRedirect('/login');
        $this->put('/probabilitas/' . $g1->id_gejala, [])->assertRedirect('/login');
        $this->get('/solusi')->assertRedirect('/login');
        $this->delete('/solusi/' . $s1->id_solusi)->assertRedirect('/login');
        $this->get('/riwayat')->assertRedirect('/login');

        // Login validasi input kosong
        $this->post('/login', ['username' => '', 'password' => ''])
            ->assertSessionHasErrors(['username', 'password']);

        // Login password salah / username tidak ada
        $this->post('/login', ['username' => 'admin', 'password' => 'salah123'])
            ->assertSessionHasErrors('login');
        $this->post('/login', ['username' => 'tidakada', 'password' => 'admin123'])
            ->assertSessionHasErrors('login');

        // Akun non-admin (peran petani) tidak boleh login ke Panel Admin
        User::create([
            'name'     => 'Petani Uji',
            'username' => 'petani_uji',
            'password' => Hash::make('rahasia123'),
            'peran'    => 'petani',
        ]);
        $this->post('/login', ['username' => 'petani_uji', 'password' => 'rahasia123'])
            ->assertSessionHasErrors('login');
        $this->assertGuest();

        // Login Admin valid (mengarah ke URL intended '/riwayat' yang baru saja dikunjungi)
        $this->post('/login', ['username' => 'admin', 'password' => 'admin123'])
            ->assertRedirect('/riwayat');
        $this->assertAuthenticated();

        // Logout kembali ke Beranda
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        // Login Admin fresh tanpa intended URL langsung menuju /dashboard
        $this->post('/login', ['username' => 'admin', 'password' => 'admin123'])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    /* =====================================================================
     * 3. ANALISIS PENYAKIT PUBLIK (P01, P02, P03, RULE BARU, & FALLBACK)
     * ===================================================================== */
    public function test_guest_diagnosis_all_diseases_validations_and_fallback(): void
    {
        // Validasi: tanpa gejala & gejala palsu
        $this->post('/analisis/proses', ['gejala' => []])
            ->assertSessionHasErrors('gejala');
        $this->post('/analisis/proses', ['gejala' => [999999]])
            ->assertSessionHasErrors('gejala.0');

        // Kasus 1: P01 Antraknosa (G01 + G02 + G04) + Nama & Alamat Pengunjung
        $idsP01 = Gejala::whereIn('kode_gejala', ['G01', 'G02', 'G04'])->pluck('id_gejala')->all();
        $res1 = $this->post('/analisis/proses', [
            'nama_pengunjung'   => 'Pak Rahman',
            'alamat_pengunjung' => "Dusun Bontopanno, A'bbulosibatang",
            'gejala'            => $idsP01,
        ]);
        $k1 = Konsultasi::latest('id_konsultasi')->first();
        $this->assertNull($k1->id_user);
        $this->assertSame('Pak Rahman', $k1->nama_peserta);
        $res1->assertRedirect('/analisis/hasil/' . $k1->id_konsultasi);

        $this->get('/analisis/hasil/' . $k1->id_konsultasi)
            ->assertOk()
            ->assertSee('Antraknosa')
            ->assertSee('Pak Rahman')
            ->assertSee('R1')
            ->assertSee('R2');

        // Kasus 2: P02 Embun Tepung (G07 + G08 + G09) tanpa nama (fallback nama 'Petani / Pengunjung')
        $idsP02 = Gejala::whereIn('kode_gejala', ['G07', 'G08', 'G09'])->pluck('id_gejala')->all();
        $this->post('/analisis/proses', ['gejala' => $idsP02]);
        $k2 = Konsultasi::latest('id_konsultasi')->first();
        $this->assertSame('Petani / Pengunjung', $k2->nama_peserta);
        $this->get('/analisis/hasil/' . $k2->id_konsultasi)
            ->assertOk()
            ->assertSee('Embun Tepung')
            ->assertSee('Oidium mangiferae');

        // Kasus 3: P03 Embun Jelaga (G13 + G14 + G15)
        $idsP03 = Gejala::whereIn('kode_gejala', ['G13', 'G14', 'G15'])->pluck('id_gejala')->all();
        $this->post('/analisis/proses', ['gejala' => $idsP03]);
        $k3 = Konsultasi::latest('id_konsultasi')->first();
        $this->get('/analisis/hasil/' . $k3->id_konsultasi)
            ->assertOk()
            ->assertSee('Embun Jelaga')
            ->assertSee('Capnodium mangiferae');

        // Kasus 4: Rule Baru dari 85 Rule (R6: IF G02 AND G11 THEN P01)
        $idsNew = Gejala::whereIn('kode_gejala', ['G02', 'G11'])->pluck('id_gejala')->all();
        $this->post('/analisis/proses', ['gejala' => $idsNew]);
        $kNew = Konsultasi::latest('id_konsultasi')->first();
        $this->get('/analisis/hasil/' . $kNew->id_konsultasi)
            ->assertOk()
            ->assertSee('Antraknosa')
            ->assertSee('R6');

        // Kasus 5: Fallback tanpa rule cocok penuh (G04 + G03)
        $idsFallback = Gejala::whereIn('kode_gejala', ['G04', 'G03'])->pluck('id_gejala')->all();
        $this->post('/analisis/proses', ['gejala' => $idsFallback]);
        $kFallback = Konsultasi::latest('id_konsultasi')->first();
        $this->get('/analisis/hasil/' . $kFallback->id_konsultasi)
            ->assertOk()
            ->assertSee('fallback')
            ->assertSee('Antraknosa');
    }

    /* =====================================================================
     * 4. CRUD DATA PENYAKIT (CREATE, VALIDATE, EDIT, DELETE + CASCADE)
     * ===================================================================== */
    public function test_admin_crud_penyakit_full_lifecycle(): void
    {
        $admin = User::where('username', 'admin')->first();
        $this->actingAs($admin);

        // Validasi input kosong & prior di luar 0-1
        $this->post('/penyakit', [
            'kode_penyakit' => '',
            'nama_penyakit' => '',
            'penyebab'      => '',
            'nilai_prior'   => 1.5,
        ])->assertSessionHasErrors(['kode_penyakit', 'nama_penyakit', 'penyebab', 'nilai_prior']);

        // Validasi kode duplikat (P01)
        $this->post('/penyakit', [
            'kode_penyakit' => 'P01',
            'nama_penyakit' => 'Duplikat',
            'penyebab'      => 'Test',
        ])->assertSessionHasErrors('kode_penyakit');

        // Create valid P04
        $this->post('/penyakit', [
            'kode_penyakit' => 'P04',
            'nama_penyakit' => 'Bercak Daun',
            'penyebab'      => 'Pestalotiopsis mangiferae',
            'deskripsi'     => 'Deskripsi awal bercak daun',
            'nilai_prior'   => 0.25,
        ])->assertRedirect('/penyakit');

        $p4 = Penyakit::where('kode_penyakit', 'P04')->first();
        $this->assertNotNull($p4);
        // Pastikan otomatis membuat 18 baris nilai_probabilitas = 0
        $this->assertSame(18, NilaiProbabilitas::where('id_penyakit', $p4->id_penyakit)->count());

        // Edit: kode duplikat milik penyakit lain ditolak
        $this->put('/penyakit/' . $p4->id_penyakit, [
            'kode_penyakit' => 'P01',
            'nama_penyakit' => 'Bercak Daun Edit',
            'penyebab'      => 'Pestalotiopsis mangiferae',
        ])->assertSessionHasErrors('kode_penyakit');

        // Edit valid (dengan kode sendiri tetap P04)
        $this->put('/penyakit/' . $p4->id_penyakit, [
            'kode_penyakit' => 'P04',
            'nama_penyakit' => 'Bercak Daun Mangga',
            'penyebab'      => 'Pestalotiopsis sp.',
            'deskripsi'     => 'Deskripsi setelah edit',
            'nilai_prior'   => 0.20,
        ])->assertRedirect('/penyakit');

        $this->assertDatabaseHas('data_penyakit', [
            'id_penyakit'   => $p4->id_penyakit,
            'nama_penyakit' => 'Bercak Daun Mangga',
            'penyebab'      => 'Pestalotiopsis sp.',
        ]);

        // Delete P04 + pastikan cascade menghapus nilai_probabilitas-nya
        $this->delete('/penyakit/' . $p4->id_penyakit)->assertRedirect('/penyakit');
        $this->assertDatabaseMissing('data_penyakit', ['id_penyakit' => $p4->id_penyakit]);
        $this->assertSame(0, NilaiProbabilitas::where('id_penyakit', $p4->id_penyakit)->count());
    }

    /* =====================================================================
     * 5. CRUD DATA GEJALA (+ UPLOAD FOTO VALID/INVALID, EDIT, DELETE)
     * ===================================================================== */
    public function test_admin_crud_gejala_full_lifecycle(): void
    {
        $admin = User::where('username', 'admin')->first();
        $this->actingAs($admin);

        // Validasi kosong, duplikat, dan file bukan gambar
        $this->post('/gejala', [
            'kode_gejala' => '',
            'nama_gejala' => '',
        ])->assertSessionHasErrors(['kode_gejala', 'nama_gejala']);

        $this->post('/gejala', [
            'kode_gejala' => 'G01',
            'nama_gejala' => 'Duplikat gejala',
        ])->assertSessionHasErrors('kode_gejala');

        $this->post('/gejala', [
            'kode_gejala' => 'G19',
            'nama_gejala' => 'Gejala file salah',
            'gambar'      => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('gambar');

        // Create valid G19 + upload gambar JPG (fallback lokal saat testing)
        $fakeImg = UploadedFile::fake()->image('g19_test.jpg', 400, 400);
        $this->post('/gejala', [
            'kode_gejala' => 'G19',
            'nama_gejala' => 'Batang mengeluarkan getah berwarna cokelat',
            'deskripsi'   => 'Catatan tambahan uji',
            'gambar'      => $fakeImg,
        ])->assertRedirect('/gejala');

        $g19 = Gejala::where('kode_gejala', 'G19')->first();
        $this->assertNotNull($g19);
        $this->assertNotNull($g19->gambar);
        $this->assertTrue(File::exists(public_path($g19->gambar)));
        // Otomatis inisialisasi 3 baris probabilitas (P01, P02, P03)
        $this->assertSame(3, NilaiProbabilitas::where('id_gejala', $g19->id_gejala)->count());

        // Edit valid G19 + ganti gambar
        $oldPath = public_path($g19->gambar);
        $this->put('/gejala/' . $g19->id_gejala, [
            'kode_gejala' => 'G19',
            'nama_gejala' => 'Batang pecah dan mengeluarkan getah cokelat',
            'gambar'      => UploadedFile::fake()->image('g19_new.jpg', 300, 300),
        ])->assertRedirect('/gejala');

        $g19->refresh();
        $this->assertSame('Batang pecah dan mengeluarkan getah cokelat', $g19->nama_gejala);
        $this->assertFalse(File::exists($oldPath));
        $this->assertTrue(File::exists(public_path($g19->gambar)));

        // Delete G19 -> hapus record, cascade probabilitas, dan hapus file gambar lokalnya
        $finalImgPath = public_path($g19->gambar);
        $this->delete('/gejala/' . $g19->id_gejala)->assertRedirect('/gejala');
        $this->assertDatabaseMissing('data_gejala', ['id_gejala' => $g19->id_gejala]);
        $this->assertSame(0, NilaiProbabilitas::where('id_gejala', $g19->id_gejala)->count());
        $this->assertFalse(File::exists($finalImgPath));
    }

    /* =====================================================================
     * 6. CRUD RULE BASE & EDIT NILAI PROBABILITAS
     * ===================================================================== */
    public function test_admin_crud_rule_base_and_update_probabilitas(): void
    {
        $admin = User::where('username', 'admin')->first();
        $this->actingAs($admin);

        $p1 = Penyakit::where('kode_penyakit', 'P01')->first();
        $p2 = Penyakit::where('kode_penyakit', 'P02')->first();
        $p3 = Penyakit::where('kode_penyakit', 'P03')->first();
        $g1 = Gejala::where('kode_gejala', 'G01')->first();
        $g2 = Gejala::where('kode_gejala', 'G02')->first();
        $g6 = Gejala::where('kode_gejala', 'G06')->first();
        $g7 = Gejala::where('kode_gejala', 'G07')->first();
        $g8 = Gejala::where('kode_gejala', 'G08')->first();

        // Validasi Rule: kode duplikat (R1), gejala < 2, dan gejala ganda [g1, g1]
        $this->post('/rule-base', [
            'kode_rule'   => 'R1',
            'id_penyakit' => $p1->id_penyakit,
            'gejala'      => [$g1->id_gejala],
        ])->assertSessionHasErrors(['kode_rule', 'gejala']);

        $this->post('/rule-base', [
            'kode_rule'   => 'R86',
            'id_penyakit' => $p1->id_penyakit,
            'gejala'      => [$g1->id_gejala, $g1->id_gejala],
        ])->assertSessionHasErrors('gejala.0');

        // Create Rule valid (R86: G01 AND G02 AND G06 -> P01)
        $this->post('/rule-base', [
            'kode_rule'   => 'R86',
            'id_penyakit' => $p1->id_penyakit,
            'gejala'      => [$g1->id_gejala, $g2->id_gejala, $g6->id_gejala],
        ])->assertRedirect('/rule-base');

        $r86 = Rule::with('gejalas')->where('kode_rule', 'R86')->first();
        $this->assertNotNull($r86);
        $this->assertCount(3, $r86->gejalas);

        // Edit Rule valid (ubah jadi G07 AND G08 -> P02)
        $this->put('/rule-base/' . $r86->id_rule, [
            'kode_rule'   => 'R86',
            'id_penyakit' => $p2->id_penyakit,
            'gejala'      => [$g7->id_gejala, $g8->id_gejala],
        ])->assertRedirect('/rule-base');

        $r86->refresh()->load('gejalas');
        $this->assertSame($p2->id_penyakit, $r86->id_penyakit);
        $this->assertCount(2, $r86->gejalas);

        // Delete Rule R86
        $this->delete('/rule-base/' . $r86->id_rule)->assertRedirect('/rule-base');
        $this->assertDatabaseMissing('rule_base', ['id_rule' => $r86->id_rule]);

        // Validasi Nilai Probabilitas (di luar rentang 0-1 & non-numerik)
        $this->put('/probabilitas/' . $g1->id_gejala, [
            'probabilitas' => [
                $p1->id_penyakit => 1.5,
                $p2->id_penyakit => -0.2,
                $p3->id_penyakit => 'abc',
            ],
        ])->assertSessionHasErrors([
            'probabilitas.' . $p1->id_penyakit,
            'probabilitas.' . $p2->id_penyakit,
            'probabilitas.' . $p3->id_penyakit,
        ]);

        // Update Nilai Probabilitas valid (+ pastikan id_penyakit tidak valid diabaikan dengan aman)
        $this->put('/probabilitas/' . $g1->id_gejala, [
            'prob_page'    => 1,
            'probabilitas' => [
                $p1->id_penyakit => 0.88,
                $p2->id_penyakit => 0.05,
                $p3->id_penyakit => 0.00,
                999999           => 0.50,
            ],
        ])->assertRedirect('/rule-base?tab=probabilitas&prob_page=1');

        $this->assertDatabaseHas('nilai_probabilitas', [
            'id_gejala'          => $g1->id_gejala,
            'id_penyakit'        => $p1->id_penyakit,
            'nilai_probabilitas' => 0.88,
        ]);
        $this->assertDatabaseHas('nilai_probabilitas', [
            'id_gejala'          => $g1->id_gejala,
            'id_penyakit'        => $p2->id_penyakit,
            'nilai_probabilitas' => 0.05,
        ]);
    }

    /* =====================================================================
     * 7. CRUD SOLUSI PENANGANAN
     * ===================================================================== */
    public function test_admin_crud_solusi_full_lifecycle(): void
    {
        $admin = User::where('username', 'admin')->first();
        $this->actingAs($admin);

        $p1 = Penyakit::where('kode_penyakit', 'P01')->first();

        // Validasi kode duplikat & kosong
        $this->post('/solusi', [
            'kode_solusi'      => 'S01',
            'id_penyakit'      => 99999,
            'deskripsi_solusi' => '',
        ])->assertSessionHasErrors(['kode_solusi', 'id_penyakit', 'deskripsi_solusi']);

        // Create valid S04
        $this->post('/solusi', [
            'kode_solusi'      => 'S04',
            'id_penyakit'      => $p1->id_penyakit,
            'deskripsi_solusi' => 'Langkah satu; Langkah dua; Langkah tiga',
        ])->assertRedirect('/solusi');

        $s4 = Solusi::where('kode_solusi', 'S04')->first();
        $this->assertNotNull($s4);
        $this->assertCount(3, $s4->langkah_list);

        // Edit valid S04
        $this->put('/solusi/' . $s4->id_solusi, [
            'kode_solusi'      => 'S04',
            'id_penyakit'      => $p1->id_penyakit,
            'deskripsi_solusi' => "Langkah A\nLangkah B",
        ])->assertRedirect('/solusi');

        $s4->refresh();
        $this->assertCount(2, $s4->langkah_list);

        // Delete S04
        $this->delete('/solusi/' . $s4->id_solusi)->assertRedirect('/solusi');
        $this->assertDatabaseMissing('solusi', ['id_solusi' => $s4->id_solusi]);
    }

    /* =====================================================================
     * 8. DASHBOARD ADMIN & RIWAYAT DIAGNOSA (FILTER, DETAIL, DELETE)
     * ===================================================================== */
    public function test_admin_dashboard_and_riwayat_filter_detail_delete(): void
    {
        // Buat 1 konsultasi dari pengunjung terlebih dahulu
        $ids = Gejala::whereIn('kode_gejala', ['G02', 'G04'])->pluck('id_gejala')->all();
        $this->post('/analisis/proses', [
            'nama_pengunjung'   => 'Ibu Hasna',
            'alamat_pengunjung' => "A'bbulosibatang",
            'gejala'            => $ids,
        ]);
        $konsultasi = Konsultasi::latest('id_konsultasi')->first();

        $admin = User::where('username', 'admin')->first();
        $this->actingAs($admin);

        // Dashboard menampilkan angka 85 rule & riwayat terbaru Ibu Hasna
        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('85')
            ->assertSee('Ibu Hasna');

        // Riwayat tanpa filter menampilkan Ibu Hasna
        $this->get('/riwayat')
            ->assertOk()
            ->assertSee('Ibu Hasna')
            ->assertSee('Antraknosa');

        // Filter tanggal hari ini menampilkan Ibu Hasna
        $today = now()->format('Y-m-d');
        $this->get('/riwayat?tanggal=' . $today)
            ->assertOk()
            ->assertSee('Ibu Hasna');

        // Filter tanggal lampau tidak menampilkan Ibu Hasna
        $this->get('/riwayat?tanggal=2020-01-01')
            ->assertOk()
            ->assertDontSee('Ibu Hasna');

        // Detail Riwayat di Panel Admin
        $this->get('/riwayat/' . $konsultasi->id_konsultasi)
            ->assertOk()
            ->assertSee('Detail Riwayat Diagnosa')
            ->assertSee('Ibu Hasna')
            ->assertSee('Antraknosa');

        // Hapus Riwayat -> cascade ke detail_konsultasi & hasil_diagnosis
        $this->delete('/riwayat/' . $konsultasi->id_konsultasi)
            ->assertRedirect('/riwayat');

        $this->assertDatabaseMissing('konsultasi', ['id_konsultasi' => $konsultasi->id_konsultasi]);
        $this->assertDatabaseMissing('hasil_diagnosis', ['id_konsultasi' => $konsultasi->id_konsultasi]);
    }
}
