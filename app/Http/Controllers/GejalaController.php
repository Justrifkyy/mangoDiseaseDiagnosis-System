<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\NilaiProbabilitas;
use App\Models\Penyakit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule as ValidationRule;

class GejalaController extends Controller
{
    public function index()
    {
        $gejalas = Gejala::orderBy('kode_gejala')->paginate(10);

        return view('gejala.index', compact('gejalas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_gejala' => ['required', 'string', 'max:10', 'unique:data_gejala,kode_gejala'],
            'nama_gejala' => ['required', 'string', 'max:255'],
            'deskripsi'   => ['nullable', 'string'],
        ], [
            'kode_gejala.required' => 'Kode gejala wajib diisi.',
            'kode_gejala.unique'   => 'Kode gejala sudah terdaftar.',
            'nama_gejala.required' => 'Nama gejala wajib diisi.',
        ]);

        $gejala = Gejala::create($validated);

        // Inisialisasi baris nilai_probabilitas = 0 untuk seluruh penyakit yang ada
        $penyakitIds = Penyakit::pluck('id_penyakit');
        $now = now();
        $rows = [];
        foreach ($penyakitIds as $idPenyakit) {
            $rows[] = [
                'id_gejala'          => $gejala->id_gejala,
                'id_penyakit'        => $idPenyakit,
                'nilai_probabilitas' => 0,
                'created_at'         => $now,
                'updated_at'         => $now,
            ];
        }
        if (!empty($rows)) {
            NilaiProbabilitas::insertOrIgnore($rows);
        }

        return redirect()->route('gejala.index')->with('success', 'Data gejala berhasil ditambahkan.');
    }

    public function update(Request $request, Gejala $gejala)
    {
        $validated = $request->validate([
            'kode_gejala' => [
                'required',
                'string',
                'max:10',
                ValidationRule::unique('data_gejala', 'kode_gejala')->ignore($gejala->id_gejala, 'id_gejala'),
            ],
            'nama_gejala' => ['required', 'string', 'max:255'],
            'deskripsi'   => ['nullable', 'string'],
        ], [
            'kode_gejala.required' => 'Kode gejala wajib diisi.',
            'kode_gejala.unique'   => 'Kode gejala sudah digunakan.',
            'nama_gejala.required' => 'Nama gejala wajib diisi.',
        ]);

        $gejala->update($validated);

        return redirect()->route('gejala.index')->with('success', 'Data gejala berhasil diperbarui.');
    }

    public function destroy(Gejala $gejala)
    {
        $gejala->delete();

        return redirect()->route('gejala.index')->with('success', 'Data gejala berhasil dihapus.');
    }
}
