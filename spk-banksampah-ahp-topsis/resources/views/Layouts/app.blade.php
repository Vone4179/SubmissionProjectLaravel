<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Bank Sampah AHP–TOPSIS | SIPSN 2026</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <nav class="bg-slate-900 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="font-bold text-base tracking-wide">SPK PRIORITAS BANK SAMPAH (AHP–TOPSIS)</span>
                <span class="ml-2 text-xs bg-emerald-600 px-2 py-0.5 rounded">SIPSN 2026 • 510 Kab./Kota</span>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('spk.dashboard') }}" class="hover:text-emerald-300 {{ request()->routeIs('spk.dashboard') ? 'text-emerald-400 font-semibold' : '' }}">
                    Dashboard & Ranking TOPSIS
                </a>
                <a href="{{ route('spk.ahp') }}" class="hover:text-emerald-300 {{ request()->routeIs('spk.ahp') ? 'text-emerald-400 font-semibold' : '' }}">
                    Pembobotan Kriteria AHP
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-6">
        @if(session('success'))
            <div class="mb-4 p-3.5 rounded-lg bg-emerald-50 border border-emerald-300 text-emerald-800 text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if(session('warning'))
            <div class="mb-4 p-3.5 rounded-lg bg-amber-50 border border-amber-300 text-amber-800 text-sm">
                {{ session('warning') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>