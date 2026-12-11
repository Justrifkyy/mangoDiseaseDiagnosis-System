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
            'total_penyakit'   => Penyakit::count(),
            'total_gejala'     => Gejala::count(),
            'total_rule'       => Rule::count(),
            'total_solusi'     => Solusi::count(),
            'total_konsultasi' => Konsultasi::count(),
        ];

        $riwayatTerbaru = Konsultasi::with(['user', 'hasilDiagnosis.penyakit'])
            ->latest('tanggal')
            ->limit(6)
            ->get();

        return view('dashboard.index', compact(
            'user',
            'stats',
            'riwayatTerbaru'
        ));
    }
}
