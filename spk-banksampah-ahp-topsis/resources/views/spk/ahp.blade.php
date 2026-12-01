@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
    <h1 class="text-lg font-bold text-slate-900 mb-1">Matriks Perbandingan Berpasangan AHP (Skala Saaty 1–9)</h1>
    <p class="text-xs text-slate-500 mb-4">Ubah nilai segitiga atas matriks untuk menguji sensitivitas bobot kriteria. Nilai resiprokal bawah otomatis dihitung.</p>

    <form method="POST" action="{{ route('spk.ahp.update') }}">
        @csrf
        <div class="overflow-x-auto mb-4">
            <table class="w-full text-xs border-collapse border border-slate-200">
                <thead>
                    <tr class="bg-blue-950 text-white">
                        <th class="p-2.5 text-left">Kriteria</th>
                        @foreach($ahp['kriterias'] as $kr)
                            <th class="p-2.5 text-center">{{ $kr->kode }}</th>
                        @endforeach
                        <th class="p-2.5 text-right bg-emerald-800">Bobot Prioritas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ahp['kriterias'] as $i => $krRow)
                    <tr class="border-b border-slate-200">
                        <td class="p-2.5 font-semibold bg-slate-50">{{ $krRow->kode }} — {{ $krRow->nama }}</td>
                        @foreach($ahp['kriterias'] as $j => $krCol)
                        <td class="p-2 text-center">
                            @if($i === $j)
                                <span class="font-mono font-bold text-slate-500">1,0000</span>
                            @elseif($i < $j)
                                <input type="number" step="0.0001" min="0.1111" max="9"
                                       name="matrix[{{ $i }}][{{ $j }}]"
                                       value="{{ round($ahp['matrix'][$i][$j], 4) }}"
                                       class="w-20 border border-slate-300 rounded px-2 py-1 text-right font-mono">
                            @else
                                <span class="font-mono text-slate-500">{{ number_format($ahp['matrix'][$i][$j], 4, ',', '.') }}</span>
                            @endif
                        </td>
                        @endforeach
                        <td class="p-2.5 text-right font-mono font-bold text-emerald-800 bg-emerald-50">
                            {{ number_format($ahp['weights'][$i] * 100, 2, ',', '.') }}%
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="text-xs space-x-4 bg-slate-100 px-4 py-2.5 rounded-lg">
                <span><strong>λ maks:</strong> {{ number_format($ahp['lambda_max'], 4, ',', '.') }}</span>
                <span><strong>CI:</strong> {{ number_format($ahp['ci'], 4, ',', '.') }}</span>
                <span><strong>RI (n=5):</strong> {{ number_format($ahp['ri'], 2, ',', '.') }}</span>
                <span class="{{ $ahp['is_valid'] ? 'text-emerald-700 font-bold' : 'text-rose-700 font-bold' }}">
                    <strong>CR:</strong> {{ number_format($ahp['cr'], 4, ',', '.') }} ({{ $ahp['is_valid'] ? 'VALID ≤ 0,10' : 'TIDAK KONSISTEN' }})
                </span>
            </div>
            <button type="submit" class="bg-blue-900 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-blue-800">
                Simpan & Hitung Ulang AHP–TOPSIS
            </button>
        </div>
    </form>
</div>
@endsection