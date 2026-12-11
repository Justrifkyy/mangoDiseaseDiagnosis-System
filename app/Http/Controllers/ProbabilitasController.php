<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\NilaiProbabilitas;
use App\Models\Penyakit;
use Illuminate\Http\Request;

class ProbabilitasController extends Controller
{
    /**
     * Memperbarui nilai probabilitas suatu gejala terhadap setiap penyakit.
     */
    public function update(Request $request, Gejala $gejala)
    {
        $validated = $request->validate([
            'probabilitas'   => ['required', 'array', 'min:1'],
            'probabilitas.*' => ['required', 'numeric', 'min:0', 'max:1'],
        ], [
            'probabilitas.required'   => 'Data probabilitas wajib diisi.',
            'probabilitas.*.numeric'  => 'Nilai probabilitas harus berupa angka desimal.',
            'probabilitas.*.min'      => 'Nilai probabilitas minimal 0.',
            'probabilitas.*.max'      => 'Nilai probabilitas maksimal 1.',
        ]);

        $validPenyakitIds = Penyakit::pluck('id_penyakit')->map(fn ($id) => (int) $id)->all();

        foreach ($validated['probabilitas'] as $idPenyakit => $nilai) {
            $penyakitId = (int) $idPenyakit;
            if (!in_array($penyakitId, $validPenyakitIds, true)) {
                continue;
            }

            NilaiProbabilitas::updateOrCreate(
                [
                    'id_gejala'   => $gejala->id_gejala,
                    'id_penyakit' => $penyakitId,
                ],
                [
                    'nilai_probabilitas' => (float) $nilai,
                ]
            );
        }

        return redirect()
            ->route('rule-base.index', ['tab' => 'probabilitas', 'prob_page' => $request->input('prob_page', 1)])
            ->with('success', 'Nilai probabilitas untuk gejala ' . $gejala->kode_gejala . ' berhasil diperbarui.');
    }
}
