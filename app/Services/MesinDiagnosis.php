<?php

namespace App\Services;

use App\Models\Gejala;
use App\Models\NilaiProbabilitas;
use App\Models\Penyakit;
use App\Models\Rule;

class MesinDiagnosis
{
    public const DEFAULT_EPSILON = 0.01;
    public const LOW_CONFIDENCE_THRESHOLD = 0.5;

    /**
     * Menjalankan proses inferensi Forward Chaining dan perhitungan probabilitas Naive Bayes.
     *
     * @param  array<int>  $gejalaIds  Array id_gejala yang dipilih pengguna
     * @param  float       $epsilon    Nilai smoothing untuk mengganti likelihood 0 (default 0.01)
     * @return array{
     *     matched_rules: array<int, string>,
     *     is_fallback: bool,
     *     is_sufficient: bool,
     *     low_confidence: bool,
     *     winner_id: int|null,
     *     winner_prob: float,
     *     winner_percent: float,
     *     candidates: array<int, array<string, mixed>>
     * }
     */
    public function diagnosa(array $gejalaIds, float $epsilon = self::DEFAULT_EPSILON): array
    {
        $selectedIds = array_values(array_unique(array_map('intval', $gejalaIds)));

        if (empty($selectedIds)) {
            return [
                'matched_rules'  => [],
                'is_fallback'    => false,
                'is_sufficient'  => false,
                'low_confidence' => true,
                'winner_id'      => null,
                'winner_prob'    => 0.0,
                'winner_percent' => 0.0,
                'candidates'     => [],
            ];
        }

        $penyakits = Penyakit::with('solusi')->orderBy('kode_penyakit')->get()->keyBy('id_penyakit');
        $gejalas = Gejala::whereIn('id_gejala', $selectedIds)->orderBy('kode_gejala')->get()->keyBy('id_gejala');

        // 1. Forward Chaining: cek rule yang semua kondisi IF-nya termasuk dalam himpunan gejala terpilih S
        $rules = Rule::with('details')->get();
        $matchedRules = [];
        $candidateIds = [];

        foreach ($rules as $rule) {
            $ruleGejalaIds = $rule->details->pluck('id_gejala')->map(fn ($id) => (int) $id)->all();
            if (!empty($ruleGejalaIds) && empty(array_diff($ruleGejalaIds, $selectedIds))) {
                $matchedRules[] = $rule->kode_rule;
                $candidateIds[(int) $rule->id_penyakit] = true;
            }
        }

        // Ambil matriks likelihood P(Xi|H) untuk gejala yang dipilih
        $probRows = NilaiProbabilitas::whereIn('id_gejala', $selectedIds)->get();
        $likelihoodMap = [];
        foreach ($probRows as $row) {
            $likelihoodMap[(int) $row->id_gejala][(int) $row->id_penyakit] = (float) $row->nilai_probabilitas;
        }

        // 2. Fallback bila himpunan kandidat Forward Chaining kosong:
        // Jadikan semua penyakit yang punya likelihood > 0 pada minimal satu gejala di S sebagai kandidat
        $isFallback = false;
        if (empty($candidateIds)) {
            $isFallback = true;
            foreach ($penyakits as $idPenyakit => $penyakit) {
                foreach ($selectedIds as $idGejala) {
                    if (($likelihoodMap[$idGejala][$idPenyakit] ?? 0.0) > 0) {
                        $candidateIds[(int) $idPenyakit] = true;
                        break;
                    }
                }
            }
        }

        // Jika tetap kosong, gejala belum cukup
        if (empty($candidateIds)) {
            return [
                'matched_rules'  => [],
                'is_fallback'    => true,
                'is_sufficient'  => false,
                'low_confidence' => true,
                'winner_id'      => null,
                'winner_prob'    => 0.0,
                'winner_percent' => 0.0,
                'candidates'     => [],
            ];
        }

        // 3. Perhitungan Naive Bayes:
        // Sesuai catatan dokumentasi ("hitung ketiga penyakit sebagai kandidat agar tingkat keyakinan bermakna"),
        // kita menghitung skor untuk semua penyakit di basis pengetahuan agar normalisasi P(H|X) tidak selalu 100% saat hanya 1 kandidat rule yang cocok,
        // sekaligus menandai penyakit mana yang merupakan kandidat Forward Chaining.
        $rawScores = [];
        $stepDetails = [];

        foreach ($penyakits as $idPenyakit => $penyakit) {
            $prior = (float) ($penyakit->nilai_prior > 0 ? $penyakit->nilai_prior : 0.3333);
            $score = $prior;
            $multipliers = [];

            foreach ($selectedIds as $idGejala) {
                $origVal = $likelihoodMap[$idGejala][$idPenyakit] ?? 0.0;
                $usedVal = $origVal > 0 ? $origVal : $epsilon;
                $score *= $usedVal;

                $kodeGejala = $gejalas[$idGejala]->kode_gejala ?? ('G#' . $idGejala);
                $multipliers[$kodeGejala] = [
                    'original' => $origVal,
                    'used'     => $usedVal,
                    'smoothed' => $origVal <= 0,
                ];
            }

            $rawScores[$idPenyakit] = $score;
            $stepDetails[$idPenyakit] = [
                'prior'       => $prior,
                'multipliers' => $multipliers,
            ];
        }

        // Normalisasi P(H|X) = skor(H) / Σ skor(semua penyakit)
        $totalScore = array_sum($rawScores);
        $candidates = [];

        foreach ($penyakits as $idPenyakit => $penyakit) {
            $prob = $totalScore > 0 ? ($rawScores[$idPenyakit] / $totalScore) : 0.0;
            $candidates[$idPenyakit] = [
                'id_penyakit'   => (int) $idPenyakit,
                'kode_penyakit' => $penyakit->kode_penyakit,
                'nama_penyakit' => $penyakit->nama_penyakit,
                'penyebab'      => $penyakit->penyebab,
                'is_fc_candidate' => isset($candidateIds[$idPenyakit]),
                'prior'         => $stepDetails[$idPenyakit]['prior'],
                'multipliers'   => $stepDetails[$idPenyakit]['multipliers'],
                'raw_score'     => $rawScores[$idPenyakit],
                'probability'   => round($prob, 5),
                'percentage'    => round($prob * 100, 2),
            ];
        }

        // Urutkan berdasarkan nilai probabilitas tertinggi
        uasort($candidates, function (array $a, array $b) {
            return $b['raw_score'] <=> $a['raw_score'];
        });

        $winner = reset($candidates);
        $winnerId = $winner ? $winner['id_penyakit'] : null;
        $winnerProb = $winner ? (float) $winner['probability'] : 0.0;

        return [
            'matched_rules'  => $matchedRules,
            'is_fallback'    => $isFallback,
            'is_sufficient'  => !$isFallback,
            'low_confidence' => $winnerProb < self::LOW_CONFIDENCE_THRESHOLD,
            'winner_id'      => $winnerId,
            'winner_prob'    => $winnerProb,
            'winner_percent' => $winner ? (float) $winner['percentage'] : 0.0,
            'candidates'     => array_values($candidates),
        ];
    }
}
