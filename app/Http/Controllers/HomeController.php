<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\Penyakit;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil semua gejala sekaligus sekali query lalu indeks berdasarkan id_gejala (hindari query berulang)
        $gejalas = Gejala::orderBy('kode_gejala')->get();
        $gejalaById = $gejalas->keyBy('id_gejala');

        $penyakits = Penyakit::with(['nilaiProbabilitas' => function ($q) {
            $q->where('nilai_probabilitas', '>', 0);
        }])->orderBy('kode_penyakit')->get();

        // Pasangkan relasi gejala dari memori tanpa query tambahan ke TiDB
        foreach ($penyakits as $penyakit) {
            foreach ($penyakit->nilaiProbabilitas as $np) {
                $np->setRelation('gejala', $gejalaById->get($np->id_gejala));
            }
        }

        // Satu query gabungan untuk total rule & solusi
        $counts = DB::selectOne('SELECT (SELECT COUNT(*) FROM rule_base) AS total_rule, (SELECT COUNT(*) FROM solusi) AS total_solusi');

        $stats = [
            'total_penyakit' => $penyakits->count(),
            'total_gejala'   => $gejalas->count(),
            'total_rule'     => (int) ($counts->total_rule ?? 0),
            'total_solusi'   => (int) ($counts->total_solusi ?? 0),
        ];

        return view('beranda.index', compact('penyakits', 'gejalas', 'stats'));
    }
}
