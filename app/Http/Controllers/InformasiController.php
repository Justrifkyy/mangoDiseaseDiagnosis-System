<?php

namespace App\Http\Controllers;

use App\Models\Penyakit;
use Illuminate\Http\Request;

class InformasiController extends Controller
{
    public function penyakit(Request $request)
    {
        $penyakits = Penyakit::with(['solusi', 'nilaiProbabilitas' => function ($q) {
            $q->where('nilai_probabilitas', '>', 0)->with('gejala');
        }])->orderBy('kode_penyakit')->get();

        $activeId = $request->query('id', optional($penyakits->first())->id_penyakit);

        return view('informasi.penyakit', compact('penyakits', 'activeId'));
    }

    public function sistem()
    {
        return view('informasi.sistem');
    }
}
