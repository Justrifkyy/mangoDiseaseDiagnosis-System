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
            'gejala'   => ['required', 'array', 'min:1'],
            'gejala.*' => ['integer', 'exists:data_gejala,id_gejala'],
        ], [
            'gejala.required' => 'Pilih minimal satu gejala.',
            'gejala.min'      => 'Pilih minimal satu gejala.',
        ]);

        $selectedIds = $validated['gejala'];
        $diagnosisResult = $mesinDiagnosis->diagnosa($selectedIds);

        $konsultasi = DB::transaction(function () use ($selectedIds, $diagnosisResult) {
            $konsultasi = Konsultasi::create([
                'id_user' => Auth::id(),
                'tanggal' => now(),
            ]);

            $konsultasi->gejalas()->attach($selectedIds);

            HasilDiagnosis::create([
                'id_konsultasi'      => $konsultasi->id_konsultasi,
                'id_penyakit'        => $diagnosisResult['winner_id'],
                'nilai_probabilitas' => $diagnosisResult['winner_prob'],
                'skor_detail'        => $diagnosisResult,
                'tersimpan_riwayat'  => false,
            ]);

            return $konsultasi;
        });

        return redirect()->route('konsultasi.hasil', $konsultasi->id_konsultasi);
    }

    public function hasil(Konsultasi $konsultasi)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && $konsultasi->id_user !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke hasil konsultasi ini.');
        }

        $konsultasi->load(['gejalas', 'hasilDiagnosis.penyakit.solusi', 'user']);
        $hasil = $konsultasi->hasilDiagnosis;

        return view('konsultasi.hasil', compact('konsultasi', 'hasil'));
    }

    public function simpanRiwayat(Konsultasi $konsultasi)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && $konsultasi->id_user !== $user->id) {
            abort(403);
        }

        if ($konsultasi->hasilDiagnosis) {
            $konsultasi->hasilDiagnosis->update([
                'tersimpan_riwayat' => true,
            ]);
        }

        return redirect()
            ->route('konsultasi.hasil', $konsultasi->id_konsultasi)
            ->with('success', 'Hasil diagnosis berhasil disimpan ke riwayat.');
    }
}
