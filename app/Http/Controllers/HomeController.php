<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\Konsultasi;
use App\Models\Penyakit;
use App\Models\Rule;
use App\Models\Solusi;

class HomeController extends Controller
{
    public function index()
    {
        $penyakits = Penyakit::with(['solusi', 'nilaiProbabilitas' => function ($q) {
            $q->where('nilai_probabilitas', '>', 0)->with('gejala');
        }])->orderBy('kode_penyakit')->get();

        $gejalas = Gejala::orderBy('kode_gejala')->get();

        $stats = [
            'total_penyakit'   => Penyakit::count(),
            'total_gejala'     => $gejalas->count(),
            'total_rule'       => Rule::count(),
            'total_solusi'     => Solusi::count(),
            'total_konsultasi' => Konsultasi::count(),
        ];

        return view('beranda.index', compact('penyakits', 'gejalas', 'stats'));
    }
}
