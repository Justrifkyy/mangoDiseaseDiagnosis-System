<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\NilaiProbabilitas;
use App\Models\Penyakit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule as ValidationRule;

class PenyakitController extends Controller
{
    public function index()
    {
        $penyakits = Penyakit::orderBy('kode_penyakit')->paginate(10);

        return view('penyakit.index', compact('penyakits'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_penyakit' => ['required', 'string', 'max:10', 'unique:data_penyakit,kode_penyakit'],
            'nama_penyakit' => ['required', 'string', 'max:100'],
            'penyebab'      => ['required', 'string'],
            'deskripsi'     => ['nullable', 'string'],
            'nilai_prior'   => ['nullable', 'numeric', 'min:0', 'max:1'],
        ], [
            'kode_penyakit.required' => 'Kode penyakit wajib diisi.',
            'kode_penyakit.unique'   => 'Kode penyakit sudah terdaftar.',
            'nama_penyakit.required' => 'Nama penyakit wajib diisi.',
            'penyebab.required'      => 'Penyebab (nama ilmiah) wajib diisi.',
        ]);

        $validated['nilai_prior'] = $validated['nilai_prior'] ?? 0.3333;

        $penyakit = Penyakit::create($validated);

        // Inisialisasi baris nilai_probabilitas = 0 untuk seluruh gejala yang sudah ada
        $gejalaIds = Gejala::pluck('id_gejala');
        $now = now();
        $rows = [];
        foreach ($gejalaIds as $idGejala) {
            $rows[] = [
                'id_gejala'          => $idGejala,
                'id_penyakit'        => $penyakit->id_penyakit,
                'nilai_probabilitas' => 0,
                'created_at'         => $now,
                'updated_at'         => $now,
            ];
        }
        if (!empty($rows)) {
            NilaiProbabilitas::insertOrIgnore($rows);
        }

        return redirect()->route('penyakit.index')->with('success', 'Data penyakit berhasil ditambahkan.');
    }

    public function update(Request $request, Penyakit $penyakit)
    {
        $validated = $request->validate([
            'kode_penyakit' => [
                'required',
                'string',
                'max:10',
                ValidationRule::unique('data_penyakit', 'kode_penyakit')->ignore($penyakit->id_penyakit, 'id_penyakit'),
            ],
            'nama_penyakit' => ['required', 'string', 'max:100'],
            'penyebab'      => ['required', 'string'],
            'deskripsi'     => ['nullable', 'string'],
            'nilai_prior'   => ['nullable', 'numeric', 'min:0', 'max:1'],
        ], [
            'kode_penyakit.required' => 'Kode penyakit wajib diisi.',
            'kode_penyakit.unique'   => 'Kode penyakit sudah digunakan.',
            'nama_penyakit.required' => 'Nama penyakit wajib diisi.',
            'penyebab.required'      => 'Penyebab (nama ilmiah) wajib diisi.',
        ]);

        $validated['nilai_prior'] = $validated['nilai_prior'] ?? $penyakit->nilai_prior;

        $penyakit->update($validated);

        return redirect()->route('penyakit.index')->with('success', 'Data penyakit berhasil diperbarui.');
    }

    public function destroy(Penyakit $penyakit)
    {
        $penyakit->delete();

        return redirect()->route('penyakit.index')->with('success', 'Data penyakit berhasil dihapus.');
    }
}
