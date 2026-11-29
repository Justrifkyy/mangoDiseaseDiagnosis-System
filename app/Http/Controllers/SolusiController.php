<?php

namespace App\Http\Controllers;

use App\Models\Penyakit;
use App\Models\Solusi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule as ValidationRule;

class SolusiController extends Controller
{
    public function index()
    {
        $solusis = Solusi::with('penyakit')->orderBy('kode_solusi')->paginate(10);
        $penyakits = Penyakit::orderBy('kode_penyakit')->get();

        return view('solusi.index', compact('solusis', 'penyakits'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_solusi'      => ['required', 'string', 'max:10', 'unique:solusi,kode_solusi'],
            'id_penyakit'      => ['required', 'exists:data_penyakit,id_penyakit'],
            'deskripsi_solusi' => ['required', 'string'],
        ], [
            'kode_solusi.required'      => 'Kode solusi wajib diisi.',
            'kode_solusi.unique'        => 'Kode solusi sudah terdaftar.',
            'id_penyakit.required'      => 'Penyakit wajib dipilih.',
            'deskripsi_solusi.required' => 'Deskripsi solusi penanganan wajib diisi.',
        ]);

        Solusi::create($validated);

        return redirect()->route('solusi.index')->with('success', 'Data solusi penanganan berhasil ditambahkan.');
    }

    public function update(Request $request, Solusi $solusi)
    {
        $validated = $request->validate([
            'kode_solusi' => [
                'required',
                'string',
                'max:10',
                ValidationRule::unique('solusi', 'kode_solusi')->ignore($solusi->id_solusi, 'id_solusi'),
            ],
            'id_penyakit'      => ['required', 'exists:data_penyakit,id_penyakit'],
            'deskripsi_solusi' => ['required', 'string'],
        ], [
            'kode_solusi.required'      => 'Kode solusi wajib diisi.',
            'kode_solusi.unique'        => 'Kode solusi sudah digunakan.',
            'id_penyakit.required'      => 'Penyakit wajib dipilih.',
            'deskripsi_solusi.required' => 'Deskripsi solusi penanganan wajib diisi.',
        ]);

        $solusi->update($validated);

        return redirect()->route('solusi.index')->with('success', 'Data solusi penanganan berhasil diperbarui.');
    }

    public function destroy(Solusi $solusi)
    {
        $solusi->delete();

        return redirect()->route('solusi.index')->with('success', 'Data solusi penanganan berhasil dihapus.');
    }
}
