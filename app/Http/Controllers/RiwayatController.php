<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $query = Konsultasi::with(['user', 'hasilDiagnosis.penyakit', 'gejalas'])
            ->whereHas('hasilDiagnosis')
            ->latest('tanggal');

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->input('tanggal'));
        }

        $riwayats = $query->paginate(10)->withQueryString();

        return view('riwayat.index', compact('riwayats'));
    }

    public function show(Konsultasi $konsultasi)
    {
        $konsultasi->load(['gejalas', 'hasilDiagnosis.penyakit.solusi', 'user']);
        $hasil = $konsultasi->hasilDiagnosis;
        $isAdminDetail = true;

        return view('konsultasi.hasil', compact('konsultasi', 'hasil', 'isAdminDetail'));
    }

    public function destroy(Konsultasi $konsultasi)
    {
        $konsultasi->delete();

        return redirect()->route('riwayat.index')->with('success', 'Riwayat diagnosa berhasil dihapus.');
    }
}
