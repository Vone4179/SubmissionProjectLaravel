<?php

namespace App\Services;

use App\Models\AhpComparison;
use App\Models\Alternatif;
use App\Models\Kriteria;

class AhpTopsisService
{
    public function hitungAhp(): array
    {
        $kriterias = Kriteria::orderBy('id')->get();
        $n = $kriterias->count();
        $comparisons = AhpComparison::all()->keyBy(fn($item) => $item->kriteria_row_id . '_' . $item->kriteria_col_id);

        $matrix = [];
        $colSums = array_fill(0, $n, 0.0);

        foreach ($kriterias as $i => $krRow) {
            foreach ($kriterias as $j => $krCol) {
                $val = (float) ($comparisons[$krRow->id . '_' . $krCol->id]->nilai ?? ($i === $j ? 1.0 : 0.0));
                $matrix[$i][$j] = $val;
                $colSums[$j] += $val;
            }
        }

        // Normalisasi matriks & hitung bobot prioritas (rata-rata baris)
        $normMatrix = [];
        $weights = [];
        foreach ($kriterias as $i => $kr) {
            $rowSum = 0.0;
            for ($j = 0; $j < $n; $j++) {
                $normVal = $colSums[$j] > 0 ? $matrix[$i][$j] / $colSums[$j] : 0.0;
                $normMatrix[$i][$j] = $normVal;
                $rowSum += $normVal;
            }
            $w = $rowSum / $n;
            $weights[$i] = $w;
            $kr->update(['bobot' => $w]);
        }

        // Uji Konsistensi (Lambda Max, CI, CR)
        $lambdaVec = [];
        for ($i = 0; $i < $n; $i++) {
            $weightedSum = 0.0;
            for ($j = 0; $j < $n; $j++) {
                $weightedSum += $matrix[$i][$j] * $weights[$j];
            }
            $lambdaVec[$i] = $weights[$i] > 0 ? $weightedSum / $weights[$i] : 0.0;
        }

        $lambdaMax = array_sum($lambdaVec) / $n;
$ci = $n > 1 ? ($lambdaMax - $n) / ($n - 1) : 0.0;
$riTable = [1 => 0.0, 2 => 0.0, 3 => 0.58, 4 => 0.90, 5 => 1.12, 6 => 1.24, 7 => 1.32, 8 => 1.41, 9 => 1.45];
$ri = $riTable[$n] ?? 1.12;
$cr = ($ri > 0 && $n > 2) ? $ci / $ri : 0.0;

        return [
            'kriterias'   => $kriterias->fresh(),
            'matrix'      => $matrix,
            'col_sums'    => $colSums,
            'norm_matrix' => $normMatrix,
            'weights'     => $weights,
            'lambda_max'  => $lambdaMax,
            'ci'          => $ci,
            'ri'          => $ri,
            'cr'          => $cr,
            'is_valid'    => $cr <= 0.10,
        ];
    }

    public function hitungTopsis(): array
    {
        $ahp = $this->hitungAhp();
        $kriterias = $ahp['kriterias'];
        $weights = $ahp['weights'];
        $alternatifs = Alternatif::orderBy('id')->get();

        if ($alternatifs->isEmpty()) {
            return ['ahp' => $ahp, 'ranked' => collect(), 'pembagi' => [], 'a_pos' => [], 'a_neg' => []];
        }

        $cols = ['c1_timbulan', 'c2_belum_terkelola', 'c3_bsu', 'c4_bsi', 'c5_rips'];

        // 1. Pembagi Normalisasi Vektor
        $sumSq = array_fill(0, 5, 0.0);
        foreach ($alternatifs as $alt) {
            foreach ($cols as $j => $col) {
                $sumSq[$j] += pow((float) $alt->$col, 2);
            }
        }
        $pembagi = array_map(fn($s) => sqrt($s), $sumSq);

        // 2. Matriks R (Normalisasi) dan Y (Terbobot)
        $data = [];
        $yCols = array_fill(0, 5, []);

        foreach ($alternatifs as $idx => $alt) {
            $r = [];
            $y = [];
            foreach ($cols as $j => $col) {
                $r[$j] = $pembagi[$j] > 0 ? ((float) $alt->$col / $pembagi[$j]) : 0.0;
                $y[$j] = $r[$j] * $weights[$j];
                $yCols[$j][] = $y[$j];
            }
            $data[$idx] = [
                'model' => $alt,
                'r'     => $r,
                'y'     => $y,
            ];
        }

        // 3. Solusi Ideal Positif (A+) dan Negatif (A-)
        $aPos = [];
        $aNeg = [];
        foreach ($kriterias as $j => $kr) {
            if ($kr->atribut === 'benefit') {
                $aPos[$j] = max($yCols[$j]);
                $aNeg[$j] = min($yCols[$j]);
            } else {
                $aPos[$j] = min($yCols[$j]);
                $aNeg[$j] = max($yCols[$j]);
            }
        }

        // 4. Jarak Euclidean (D+ dan D-) & Closeness Coefficient (Ci)
        foreach ($data as $idx => $row) {
            $dPosSq = 0.0;
            $dNegSq = 0.0;
            for ($j = 0; $j < 5; $j++) {
                $dPosSq += pow($row['y'][$j] - $aPos[$j], 2);
                $dNegSq += pow($row['y'][$j] - $aNeg[$j], 2);
            }
            $dPos = sqrt($dPosSq);
            $dNeg = sqrt($dNegSq);
            $ci = ($dPos + $dNeg) > 0 ? ($dNeg / ($dPos + $dNeg)) : 0.0;

            $data[$idx]['d_pos'] = $dPos;
            $data[$idx]['d_neg'] = $dNeg;
            $data[$idx]['ci'] = $ci;
        }

        // 5. Urutkan dari Ci tertinggi ke terendah
        usort($data, fn($a, $b) => $b['ci'] <=> $a['ci']);
        foreach ($data as $rankIdx => &$item) {
            $item['rank'] = $rankIdx + 1;
        }

        return [
            'ahp'     => $ahp,
            'ranked'  => collect($data),
            'pembagi' => $pembagi,
            'a_pos'   => $aPos,
            'a_neg'   => $aNeg,
        ];
    }
}