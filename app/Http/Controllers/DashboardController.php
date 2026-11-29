<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\Konsultasi;
use App\Models\Penyakit;
use App\Models\Rule;
use App\Models\Solusi;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'total_penyakit' => Penyakit::count(),
            'total_gejala'   => Gejala::count(),
            'total_rule'     => Rule::count(),
            'total_solusi'   => Solusi::count(),
        ];

        $totalKonsultasiSaya = Konsultasi::where('id_user', $user->id)->count();
        $diagnosisTerakhir = Konsultasi::with('hasilDiagnosis.penyakit')
            ->where('id_user', $user->id)
            ->latest('tanggal')
            ->first();

        $riwayatTerbaru = Konsultasi::with(['user', 'hasilDiagnosis.penyakit'])
            ->when(!$user->isAdmin(), fn ($q) => $q->where('id_user', $user->id))
            ->latest('tanggal')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'user',
            'stats',
            'totalKonsultasiSaya',
            'diagnosisTerakhir',
            'riwayatTerbaru'
        ));
    }
}
