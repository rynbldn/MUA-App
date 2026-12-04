@props(['judul' => 'Beranda', 'kembali' => null])
@php
    $usaha = \App\Models\PengaturanUsaha::sekarang();
    $menu = [
        ['beranda', 'Beranda', '🏠'],
        ['booking.index', 'Booking', '📅'],
        ['klien.index', 'Klien', '👥'],
        ['pengeluaran.index', 'Keuangan', '💸'],
        ['laporan.index', 'Laporan', '📊'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul }} · {{ $usaha->nama_usaha }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-rose-50 text-stone-800 antialiased">
    <div class="mx-auto min-h-dvh max-w-xl pb-28">
        @isset($header)
            {{ $header }}
        @else
            <header class="flex items-center justify-between gap-3 bg-white px-5 py-4 shadow-sm">
                <div class="flex min-w-0 items-center gap-3">
                    @if ($kembali)
                        <a href="{{ $kembali }}" class="text-xl text-stone-500" aria-label="Kembali">←</a>
                    @endif
                    <h1 class="truncate text-lg font-semibold">{{ $judul }}</h1>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    {{ $aksi ?? '' }}
                    <a href="{{ route('pengaturan.edit') }}" class="rounded-lg px-2 py-1 text-xl text-stone-500" aria-label="Pengaturan">⚙️</a>
                </div>
            </header>
        @endisset

        @if (session('pesan'))
            <div class="mx-5 mt-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-800 ring-1 ring-emerald-200">{{ session('pesan') }}</div>
        @endif
        @if (session('peringatan'))
            <div class="mx-5 mt-4 rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-900 ring-1 ring-amber-200">⚠️ {{ session('peringatan') }}</div>
        @endif
        @if ($errors->any())
            <div class="mx-5 mt-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-800 ring-1 ring-red-200">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{ $slot }}
    </div>

    <nav class="fixed inset-x-0 bottom-0 z-20 border-t border-stone-200 bg-white pb-[env(safe-area-inset-bottom)]">
        <div class="mx-auto grid max-w-xl grid-cols-5 pt-2 pb-2 text-center text-[11px] text-stone-500">
            @foreach ($menu as [$rute, $label, $ikon])
                <a href="{{ route($rute) }}" class="{{ request()->routeIs(Str::before($rute, '.').'*') ? 'font-semibold text-rose-600' : '' }}">
                    <span class="block text-lg leading-6">{{ $ikon }}</span>{{ $label }}
                </a>
            @endforeach
        </div>
    </nav>
</body>
</html>
