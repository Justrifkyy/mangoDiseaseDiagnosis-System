<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\Penyakit;
use App\Models\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule as ValidationRule;

class RuleController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'rule');

        $penyakits = Penyakit::orderBy('kode_penyakit')->get();
        $allGejalas = Gejala::orderBy('kode_gejala')->get();

        // Tab 1: Rule Base (10 per halaman)
        $rules = Rule::with(['penyakit', 'gejalas'])
            ->orderByRaw('CAST(SUBSTRING(kode_rule, 2) AS UNSIGNED) ASC, kode_rule ASC')
            ->paginate(10, ['*'], 'rule_page')
            ->withQueryString();

        // Tab 2: Nilai Probabilitas pivot per gejala (5 per halaman sesuai mockup)
        $gejalaProbs = Gejala::with('nilaiProbabilitas')
            ->orderBy('kode_gejala')
            ->paginate(5, ['*'], 'prob_page')
            ->withQueryString();

        return view('rule-base.index', compact(
            'tab',
            'rules',
            'gejalaProbs',
            'penyakits',
            'allGejalas'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_rule'   => ['required', 'string', 'max:10', 'unique:rule_base,kode_rule'],
            'id_penyakit' => ['required', 'exists:data_penyakit,id_penyakit'],
            'gejala'      => ['required', 'array', 'min:2'],
            'gejala.*'    => ['integer', 'exists:data_gejala,id_gejala'],
        ], [
            'kode_rule.required'   => 'Kode rule wajib diisi.',
            'kode_rule.unique'     => 'Kode rule sudah terdaftar.',
            'id_penyakit.required' => 'Penyakit kesimpulan (THEN) wajib dipilih.',
            'gejala.required'      => 'Pilih minimal 2 gejala untuk kondisi (IF).',
            'gejala.min'           => 'Kondisi (IF) minimal terdiri dari 2 gejala.',
        ]);

        DB::transaction(function () use ($validated) {
            $rule = Rule::create([
                'kode_rule'   => $validated['kode_rule'],
                'id_penyakit' => $validated['id_penyakit'],
            ]);

            $rule->gejalas()->sync($validated['gejala']);
        });

        return redirect()->route('rule-base.index')->with('success', 'Rule baru berhasil ditambahkan.');
    }

    public function update(Request $request, Rule $rule)
    {
        $validated = $request->validate([
            'kode_rule' => [
                'required',
                'string',
                'max:10',
                ValidationRule::unique('rule_base', 'kode_rule')->ignore($rule->id_rule, 'id_rule'),
            ],
            'id_penyakit' => ['required', 'exists:data_penyakit,id_penyakit'],
            'gejala'      => ['required', 'array', 'min:2'],
            'gejala.*'    => ['integer', 'exists:data_gejala,id_gejala'],
        ], [
            'kode_rule.required'   => 'Kode rule wajib diisi.',
            'kode_rule.unique'     => 'Kode rule sudah digunakan.',
            'id_penyakit.required' => 'Penyakit kesimpulan (THEN) wajib dipilih.',
            'gejala.required'      => 'Pilih minimal 2 gejala untuk kondisi (IF).',
            'gejala.min'           => 'Kondisi (IF) minimal terdiri dari 2 gejala.',
        ]);

        DB::transaction(function () use ($rule, $validated) {
            $rule->update([
                'kode_rule'   => $validated['kode_rule'],
                'id_penyakit' => $validated['id_penyakit'],
            ]);

            $rule->gejalas()->sync($validated['gejala']);
        });

        return redirect()->route('rule-base.index')->with('success', 'Rule berhasil diperbarui.');
    }

    public function destroy(Rule $rule)
    {
        $rule->delete();

        return redirect()->route('rule-base.index')->with('success', 'Rule berhasil dihapus.');
    }
}
