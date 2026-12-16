<?php

namespace App\Http\Controllers;

use App\Models\Konsultasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Satu query gabungan untuk semua statistik dashboard (jauh lebih cepat di TiDB Cloud)
        $counts = DB::selectOne('SELECT
            (SELECT COUNT(*) FROM data_penyakit) AS total_penyakit,
            (SELECT COUNT(*) FROM data_gejala) AS total_gejala,
            (SELECT COUNT(*) FROM rule_base) AS total_rule,
            (SELECT COUNT(*) FROM solusi) AS total_solusi,
            (SELECT COUNT(*) FROM konsultasi) AS total_konsultasi');

        $stats = [
            'total_penyakit'   => (int) ($counts->total_penyakit ?? 0),
            'total_gejala'     => (int) ($counts->total_gejala ?? 0),
            'total_rule'       => (int) ($counts->total_rule ?? 0),
            'total_solusi'     => (int) ($counts->total_solusi ?? 0),
            'total_konsultasi' => (int) ($counts->total_konsultasi ?? 0),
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
