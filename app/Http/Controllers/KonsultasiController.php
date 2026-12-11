<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\HasilDiagnosis;
use App\Models\Konsultasi;
use App\Services\MesinDiagnosis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KonsultasiController extends Controller
{
    public function index()
    {
        $gejalas = Gejala::orderBy('kode_gejala')->get();

        return view('konsultasi.index', compact('gejalas'));
    }

    public function proses(Request $request, MesinDiagnosis $mesinDiagnosis)
    {
        $validated = $request->validate([
            'nama_pengunjung'   => ['nullable', 'string', 'max:100'],
            'alamat_pengunjung' => ['nullable', 'string', 'max:255'],
            'gejala'            => ['required', 'array', 'min:1'],
            'gejala.*'          => ['integer', 'exists:data_gejala,id_gejala'],
        ], [
            'gejala.required' => 'Pilih minimal satu gejala yang terlihat pada tanaman.',
            'gejala.min'      => 'Pilih minimal satu gejala yang terlihat pada tanaman.',
        ]);

        $selectedIds = $validated['gejala'];
        $diagnosisResult = $mesinDiagnosis->diagnosa($selectedIds);

        $konsultasi = DB::transaction(function () use ($validated, $selectedIds, $diagnosisResult) {
            $konsultasi = Konsultasi::create([
                'id_user'           => Auth::id(),
                'nama_pengunjung'   => $validated['nama_pengunjung'] ?? null,
                'alamat_pengunjung' => $validated['alamat_pengunjung'] ?? null,
                'tanggal'           => now(),
            ]);

            $konsultasi->gejalas()->attach($selectedIds);

            HasilDiagnosis::create([
                'id_konsultasi'      => $konsultasi->id_konsultasi,
                'id_penyakit'        => $diagnosisResult['winner_id'],
                'nilai_probabilitas' => $diagnosisResult['winner_prob'],
                'skor_detail'        => $diagnosisResult,
                'tersimpan_riwayat'  => true,
            ]);

            return $konsultasi;
        });

        return redirect()->route('konsultasi.hasil', $konsultasi->id_konsultasi);
    }

    public function hasil(Konsultasi $konsultasi)
    {
        $konsultasi->load(['gejalas', 'hasilDiagnosis.penyakit.solusi', 'user']);
        $hasil = $konsultasi->hasilDiagnosis;

        return view('konsultasi.hasil', compact('konsultasi', 'hasil'));
    }
}
