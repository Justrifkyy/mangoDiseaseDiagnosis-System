<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PakarSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/dokumentasi_sistem_pakar_mangga.json');
        $seed = json_decode(file_get_contents($path), true)['seedData'];
        $now = now();

        // Admin & contoh akun petani
        DB::table('users')->insert([
            [
                'name'       => 'Administrator',
                'username'   => 'admin',
                'password'   => Hash::make('admin123'),
                'peran'      => 'admin',
                'alamat'     => 'Desa A\'bbulosibatang, Kabupaten Maros',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Petani Mangga',
                'username'   => 'petani',
                'password'   => Hash::make('petani123'),
                'peran'      => 'petani',
                'alamat'     => 'Desa A\'bbulosibatang, Kabupaten Maros',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // Penyakit
        $penyakitId = [];
        foreach ($seed['diseases'] as $d) {
            $penyakitId[$d['kode']] = DB::table('data_penyakit')->insertGetId([
                'kode_penyakit' => $d['kode'],
                'nama_penyakit' => $d['nama'],
                'penyebab'      => $d['penyebab'],
                'deskripsi'     => 'Penyakit pada tanaman mangga harum manis yang disebabkan oleh cendawan ' . $d['penyebab'] . ' (Gejala terkait: ' . $d['gejala'] . ').',
                'nilai_prior'   => $d['prior'],
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);
        }

        // Gejala
        $gejalaId = [];
        foreach ($seed['symptoms'] as $g) {
            $gejalaId[$g['kode']] = DB::table('data_gejala')->insertGetId([
                'kode_gejala' => $g['kode'],
                'nama_gejala' => $g['nama'],
                'deskripsi'   => $g['nama'],
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }

        // Nilai probabilitas P(Xi|H): urutan array = [P01, P02, P03]
        $urutan = ['P01', 'P02', 'P03'];
        foreach ($seed['likelihoods'] as $kodeGejala => $nilai) {
            if (!is_array($nilai)) {
                continue; // lewati kunci "format"
            }
            foreach ($urutan as $i => $kodePenyakit) {
                DB::table('nilai_probabilitas')->insert([
                    'id_gejala'          => $gejalaId[$kodeGejala],
                    'id_penyakit'        => $penyakitId[$kodePenyakit],
                    'nilai_probabilitas' => $nilai[$i],
                    'created_at'         => $now,
                    'updated_at'         => $now,
                ]);
            }
        }

        // Solusi
        foreach ($seed['solutions'] as $s) {
            DB::table('solusi')->insert([
                'kode_solusi'      => $s['kode'],
                'id_penyakit'      => $penyakitId[$s['penyakit']],
                'deskripsi_solusi' => $s['penanganan'],
                'created_at'       => $now,
                'updated_at'       => $now,
            ]);
        }

        // Rule base + detail
        foreach ($seed['rules'] as $r) {
            $idRule = DB::table('rule_base')->insertGetId([
                'kode_rule'   => $r['id'],
                'id_penyakit' => $penyakitId[$r['then']],
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
            foreach ($r['if'] as $kodeGejala) {
                DB::table('detail_rule')->insert([
                    'id_rule'    => $idRule,
                    'id_gejala'  => $gejalaId[$kodeGejala],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
