@extends('layouts.app')

@section('content')
<!-- Ringkasan Statistik -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs text-slate-500 uppercase font-semibold">Total Alternatif Daerah</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($totalData, 0, ',', '.') }} <span class="text-sm font-normal text-slate-500">Kab./Kota</span></p>
        <p class="text-xs text-emerald-600 mt-1">CR AHP: {{ number_format($ahp['cr'], 4, ',', '.') }} ({{ $ahp['is_valid'] ? 'Konsisten' : 'Tidak Konsisten' }})</p>
    </div>
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs text-slate-500 uppercase font-semibold">Prioritas #1 Nasional</p>
        <p class="text-lg font-bold text-blue-900 mt-1">{{ $ranked->first()['model']->kab_kota ?? '-' }}</p>
        <p class="text-xs text-slate-600 mt-1">Nilai Preferensi Ci: <span class="font-bold text-emerald-700">{{ isset($ranked->first()['ci']) ? number_format($ranked->first()['ci'], 4, ',', '.') : '-' }}</span></p>
    </div>
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs text-slate-500 uppercase font-semibold">Total Timbulan Sampah</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($totalTimbulan, 0, ',', '.') }} <span class="text-sm font-normal text-slate-500">ton/hari</span></p>
        <p class="text-xs text-slate-500 mt-1">Bobot C1: {{ number_format($ahp['weights'][0]*100, 2, ',', '.') }}%</p>
    </div>
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs text-slate-500 uppercase font-semibold">Infrastruktur Bank Sampah</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($totalBsu, 0, ',', '.') }} <span class="text-xs font-normal text-slate-500">BSU</span> / {{ number_format($totalBsi, 0, ',', '.') }} <span class="text-xs font-normal text-slate-500">BSI</span></p>
        <p class="text-xs text-slate-500 mt-1">Atribut Cost (C3 & C4)</p>
    </div>
</div>

<!-- Parameter Solusi Ideal TOPSIS (A+ dan A-) -->
<div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm mb-6">
    <h2 class="text-sm font-bold text-slate-800 mb-3">Parameter Perhitungan TOPSIS (Solusi Ideal Positif A+ & Negatif A−)</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left border-collapse">
            <thead>
                <tr class="bg-slate-100 text-slate-700 border-b">
                    <th class="py-2 px-3">Kriteria</th>
                    <th class="py-2 px-3">Atribut</th>
                    <th class="py-2 px-3 text-right">Bobot AHP</th>
                    <th class="py-2 px-3 text-right">Pembagi Vektor</th>
                    <th class="py-2 px-3 text-right">Solusi Ideal Positif (A+)</th>
                    <th class="py-2 px-3 text-right">Solusi Ideal Negatif (A−)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($ahp['kriterias'] as $j => $kr)
                <tr>
                    <td class="py-2 px-3 font-medium">{{ $kr->kode }} — {{ $kr->nama }}</td>
                    <td class="py-2 px-3 uppercase">{{ $kr->atribut }}</td>
                    <td class="py-2 px-3 text-right font-mono">{{ number_format($kr->bobot * 100, 2, ',', '.') }}%</td>
                    <td class="py-2 px-3 text-right font-mono">{{ number_format($pembagi[$j] ?? 0, 4, ',', '.') }}</td>
                    <td class="py-2 px-3 text-right font-mono text-emerald-700 font-semibold">{{ number_format($aPos[$j] ?? 0, 6, ',', '.') }}</td>
                    <td class="py-2 px-3 text-right font-mono text-rose-700 font-semibold">{{ number_format($aNeg[$j] ?? 0, 6, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Filter & Tambah Daerah -->
<div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm mb-6">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <form method="GET" action="{{ route('spk.dashboard') }}" class="flex flex-wrap items-center gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari Kabupaten/Kota atau Kode..."
                   class="border border-slate-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            <select name="provinsi" class="border border-slate-300 rounded-lg px-3 py-1.5 text-sm">
                <option value="">Semua Provinsi ({{ $provinsiList->count() }})</option>
                @foreach($provinsiList as $prov)
                    <option value="{{ $prov }}" {{ request('provinsi') === $prov ? 'selected' : '' }}>{{ $prov }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-blue-900 text-white px-4 py-1.5 rounded-lg text-sm font-medium hover:bg-blue-800">Filter</button>
            @if(request()->hasAny(['q', 'provinsi']))
                <a href="{{ route('spk.dashboard') }}" class="text-xs text-slate-500 underline ml-1">Reset</a>
            @endif
        </form>

        <button onclick="document.getElementById('modalTambah').classList.toggle('hidden')"
                class="bg-emerald-700 text-white px-4 py-1.5 rounded-lg text-sm font-medium hover:bg-emerald-600">
            + Tambah Daerah Baru
        </button>
    </div>

    <!-- Form Tambah Daerah (Collapsible) -->
    <div id="modalTambah" class="hidden mb-4 p-4 bg-slate-50 rounded-lg border border-slate-200">
        <form method="POST" action="{{ route('spk.alternatif.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3 text-sm">
            @csrf
            <input type="text" name="kode" placeholder="Kode (mis. A511)" required class="border rounded px-2.5 py-1.5">
            <input type="text" name="provinsi" placeholder="Provinsi" required class="border rounded px-2.5 py-1.5">
            <input type="text" name="kab_kota" placeholder="Kabupaten/Kota" required class="border rounded px-2.5 py-1.5 md:col-span-2">
            <input type="text" inputmode="decimal" name="c1_timbulan" placeholder="C1 Timbulan (mis. 2.663 atau 2663)" required class="border rounded px-2.5 py-1.5">
<input type="text" inputmode="decimal" name="c2_belum_terkelola" placeholder="C2 % Belum Terkelola (mis. 95,62)" required class="border rounded px-2.5 py-1.5">
<input type="text" inputmode="numeric" name="c3_bsu" placeholder="C3 Jumlah BSU (mis. 1.250)" required class="border rounded px-2.5 py-1.5">
<input type="text" inputmode="numeric" name="c4_bsi" placeholder="C4 Jumlah BSI (mis. 10)" required class="border rounded px-2.5 py-1.5">
            <select name="c5_rips" required class="border rounded px-2.5 py-1.5">
                <option value="5">C5 RIPS: 5 (Ada & Disahkan)</option>
                <option value="4">C5 RIPS: 4 (Ada, Belum Disahkan)</option>
                <option value="3">C5 RIPS: 3 (Draft)</option>
                <option value="2">C5 RIPS: 2 (Perencanaan)</option>
                <option value="1">C5 RIPS: 1 (Tidak Ada)</option>
            </select>
            <button type="submit" class="bg-blue-900 text-white rounded px-4 py-1.5 font-medium md:col-span-3">Simpan & Hitung Ulang Ranking</button>
        </form>
    </div>

    <!-- Tabel Hasil Perankingan TOPSIS -->
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left border-collapse">
            <thead>
                <tr class="bg-blue-950 text-white">
                    <th class="py-2.5 px-2.5 text-center">Rank</th>
                    <th class="py-2.5 px-2.5">Kode</th>
                    <th class="py-2.5 px-2.5">Kabupaten/Kota</th>
                    <th class="py-2.5 px-2.5">Provinsi</th>
                    <th class="py-2.5 px-2.5 text-right">C1 (Ton/Hr)</th>
                    <th class="py-2.5 px-2.5 text-right">C2 (%)</th>
                    <th class="py-2.5 px-2.5 text-right">C3 BSU</th>
                    <th class="py-2.5 px-2.5 text-right">C4 BSI</th>
                    <th class="py-2.5 px-2.5 text-center">C5 RIPS</th>
                    <th class="py-2.5 px-2.5 text-right">Jarak D+</th>
                    <th class="py-2.5 px-2.5 text-right">Jarak D−</th>
                    <th class="py-2.5 px-2.5 text-right">Nilai Ci</th>
                    <th class="py-2.5 px-2.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach($ranked as $item)
                @php $m = $item['model']; @endphp
                <tr class="hover:bg-slate-50">
                    <td class="py-2 px-2.5 text-center font-bold {{ $item['rank'] <= 10 ? 'text-emerald-700' : 'text-slate-700' }}">
                        #{{ $item['rank'] }}
                    </td>
                    <td class="py-2 px-2.5 font-mono">{{ $m->kode }}</td>
                    <td class="py-2 px-2.5 font-semibold text-slate-900">{{ $m->kab_kota }}</td>
                    <td class="py-2 px-2.5 text-slate-600">{{ $m->provinsi }}</td>
                    <td class="py-2 px-2.5 text-right font-mono">{{ number_format($m->c1_timbulan, 0, ',', '.') }}</td>
                    <td class="py-2 px-2.5 text-right font-mono">{{ number_format($m->c2_belum_terkelola, 2, ',', '.') }}%</td>
                    <td class="py-2 px-2.5 text-right font-mono">{{ number_format($m->c3_bsu, 0, ',', '.') }}</td>
                    <td class="py-2 px-2.5 text-right font-mono">{{ number_format($m->c4_bsi, 0, ',', '.') }}</td>
                    <td class="py-2 px-2.5 text-center font-mono">{{ $m->c5_rips }}</td>
                    <td class="py-2 px-2.5 text-right font-mono text-slate-600">{{ number_format($item['d_pos'], 6, ',', '.') }}</td>
                    <td class="py-2 px-2.5 text-right font-mono text-slate-600">{{ number_format($item['d_neg'], 6, ',', '.') }}</td>
                    <td class="py-2 px-2.5 text-right font-mono font-bold text-blue-900">{{ number_format($item['ci'], 4, ',', '.') }}</td>
                    <td class="py-2 px-2.5 text-center">
                        <form method="POST" action="{{ route('spk.alternatif.destroy', $m) }}" onsubmit="return confirm('Hapus {{ $m->kab_kota }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection