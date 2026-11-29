<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Konsultasi::with(['user', 'hasilDiagnosis.penyakit', 'gejalas'])
            ->whereHas('hasilDiagnosis')
            ->latest('tanggal');

        if (!$user->isAdmin()) {
            $query->where('id_user', $user->id);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->input('tanggal'));
        }

        $riwayats = $query->paginate(10)->withQueryString();

        return view('riwayat.index', compact('riwayats'));
    }

    public function show(Konsultasi $konsultasi)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && $konsultasi->id_user !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke riwayat ini.');
        }

        $konsultasi->load(['gejalas', 'hasilDiagnosis.penyakit.solusi', 'user']);
        $hasil = $konsultasi->hasilDiagnosis;
        $isReadOnlyRiwayat = true;

        return view('konsultasi.hasil', compact('konsultasi', 'hasil', 'isReadOnlyRiwayat'));
    }

    public function destroy(Konsultasi $konsultasi)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && $konsultasi->id_user !== $user->id) {
            abort(403);
        }

        $konsultasi->delete();

        return redirect()->route('riwayat.index')->with('success', 'Riwayat diagnosis berhasil dihapus.');
    }
}
