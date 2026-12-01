<?php

namespace App\Http\Controllers;

use App\Models\AhpComparison;
use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Services\AhpTopsisService;
use Illuminate\Http\Request;

class SpkController extends Controller
{
    public function __construct(protected AhpTopsisService $spkService) {}

    public function dashboard(Request $request)
    {
        $hasil = $this->spkService->hitungTopsis();
        $ranked = $hasil['ranked'];

        $provinsiList = Alternatif::select('provinsi')->distinct()->orderBy('provinsi')->pluck('provinsi');

        if ($request->filled('provinsi')) {
            $ranked = $ranked->filter(fn($r) => $r['model']->provinsi === $request->provinsi);
        }
        if ($request->filled('q')) {
            $q = strtolower($request->q);
            $ranked = $ranked->filter(fn($r) =>
                str_contains(strtolower($r['model']->kab_kota), $q) ||
                str_contains(strtolower($r['model']->kode), $q)
            );
        }

        return view('spk.dashboard', [
            'ahp'          => $hasil['ahp'],
            'pembagi'      => $hasil['pembagi'],
            'aPos'         => $hasil['a_pos'],
            'aNeg'         => $hasil['a_neg'],
            'ranked'       => $ranked->values(),
            'totalData'    => Alternatif::count(),
            'totalTimbulan'=> Alternatif::sum('c1_timbulan'),
            'totalBsu'     => Alternatif::sum('c3_bsu'),
            'totalBsi'     => Alternatif::sum('c4_bsi'),
            'provinsiList' => $provinsiList,
        ]);
    }

    public function ahpIndex()
    {
        $ahp = $this->spkService->hitungAhp();
        return view('spk.ahp', compact('ahp'));
    }

    public function ahpUpdate(Request $request)
    {
        $kriterias = Kriteria::orderBy('id')->get();
        $values = $request->input('matrix', []);

        foreach ($kriterias as $i => $krRow) {
            foreach ($kriterias as $j => $krCol) {
                if ($i === $j) {
                    $val = 1.0;
                } elseif ($i < $j) {
                    $val = max(0.111111, (float) ($values[$i][$j] ?? 1.0));
                } else {
                    $upper = max(0.111111, (float) ($values[$j][$i] ?? 1.0));
                    $val = 1.0 / $upper;
                }

                AhpComparison::updateOrCreate(
                    ['kriteria_row_id' => $krRow->id, 'kriteria_col_id' => $krCol->id],
                    ['nilai' => $val]
                );
            }
        }

        $ahp = $this->spkService->hitungAhp();
        $msg = $ahp['is_valid']
            ? 'Matriks AHP diperbarui dan KONSISTEN (CR = ' . number_format($ahp['cr'], 4, ',', '.') . ').'
            : 'Matriks AHP diperbarui namun TIDAK KONSISTEN (CR = ' . number_format($ahp['cr'], 4, ',', '.') . ' > 0,10). Harap revisi nilai perbandingan.';

        return redirect()->route('spk.ahp')->with($ahp['is_valid'] ? 'success' : 'warning', $msg);
    }

    public function alternatifStore(Request $request)
    {
        $request->merge([
            'c1_timbulan'        => $this->parseAngkaIndonesia($request->c1_timbulan),
            'c2_belum_terkelola' => $this->parseAngkaIndonesia($request->c2_belum_terkelola),
            'c3_bsu'             => $this->parseAngkaIndonesia($request->c3_bsu),
            'c4_bsi'             => $this->parseAngkaIndonesia($request->c4_bsi),
        ]);

        $validated = $request->validate([
            'kode'               => 'required|string|max:10|unique:alternatifs,kode',
            'provinsi'           => 'required|string|max:100',
            'kab_kota'           => 'required|string|max:150',
            'c1_timbulan'        => 'required|numeric|min:0',
            'c2_belum_terkelola' => 'required|numeric|min:0|max:100',
            'c3_bsu'             => 'required|integer|min:0',
            'c4_bsi'             => 'required|integer|min:0',
            'c5_rips'            => 'required|integer|min:1|max:5',
        ]);

        Alternatif::create($validated);
        return back()->with('success', 'Data Kabupaten/Kota berhasil ditambahkan dan ranking TOPSIS otomatis diperbarui.');
    }

    public function alternatifUpdate(Request $request, Alternatif $alternatif)
    {
        $request->merge([
            'c1_timbulan'        => $this->parseAngkaIndonesia($request->c1_timbulan),
            'c2_belum_terkelola' => $this->parseAngkaIndonesia($request->c2_belum_terkelola),
            'c3_bsu'             => $this->parseAngkaIndonesia($request->c3_bsu),
            'c4_bsi'             => $this->parseAngkaIndonesia($request->c4_bsi),
        ]);

        $validated = $request->validate([
            'provinsi'           => 'required|string|max:100',
            'kab_kota'           => 'required|string|max:150',
            'c1_timbulan'        => 'required|numeric|min:0',
            'c2_belum_terkelola' => 'required|numeric|min:0|max:100',
            'c3_bsu'             => 'required|integer|min:0',
            'c4_bsi'             => 'required|integer|min:0',
            'c5_rips'            => 'required|integer|min:1|max:5',
        ]);

        $alternatif->update($validated);
        return back()->with('success', 'Data ' . $alternatif->kab_kota . ' berhasil diperbarui.');
    }

    public function alternatifDestroy(Alternatif $alternatif)
    {
        $alternatif->delete();
        return back()->with('success', 'Data alternatif berhasil dihapus.');
    }

    private function parseAngkaIndonesia(mixed $value): float|int|null
    {
        if ($value === null || $value === '') {
            return null;
        }

        $str = trim((string) $value);

        // Jika mengandung koma (misal: "2.663,50" atau "95,62") -> hapus titik ribuan, ganti koma jadi titik desimal
        if (str_contains($str, ',')) {
            $str = str_replace('.', '', $str);
            $str = str_replace(',', '.', $str);
        } elseif (preg_match('/^\d{1,3}(\.\d{3})+$/', $str)) {
            // Jika format ribuan dengan titik tanpa koma (misal: "2.663" atau "12.500") -> hapus titik ribuan
            $str = str_replace('.', '', $str);
        }

        return is_numeric($str) ? (float) $str : null;
    }
}