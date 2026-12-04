<x-layouts.app judul="Beranda">
    <x-slot:header>
        <header class="bg-white px-5 pb-5 pt-6 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-stone-500">{{ tanggal($hariIni) }}</p>
                    <h1 class="text-xl font-semibold">Halo, {{ auth()->user()->name }} 👋</h1>
                </div>
                <a href="{{ route('pengaturan.edit') }}" class="text-xl text-stone-500" aria-label="Pengaturan">⚙️</a>
            </div>
            <a href="{{ route('laporan.index') }}" class="mt-4 grid grid-cols-3 gap-2 text-center">
                <div class="rounded-xl bg-emerald-50 p-3"><p class="text-[11px] text-emerald-700">Pemasukan</p><p class="text-sm font-semibold">{{ rupiah($bulanIni->totalPemasukan() - $bulanIni->totalPengembalian()) }}</p></div>
                <div class="rounded-xl bg-amber-50 p-3"><p class="text-[11px] text-amber-700">Pengeluaran</p><p class="text-sm font-semibold">{{ rupiah($bulanIni->totalPengeluaran()) }}</p></div>
                <div class="rounded-xl bg-rose-100 p-3"><p class="text-[11px] text-rose-700">Laba</p><p class="text-sm font-semibold">{{ rupiah($bulanIni->laba()) }}</p></div>
            </a>
            <p class="mt-2 text-center text-xs text-stone-400">{{ tanggal($hariIni, 'F Y') }} · {{ $bulanIni->booking->reject->batal()->count() }} Booking</p>
        </header>
    </x-slot:header>

    @foreach (['Hari ini', 'Besok'] as $judul)
        <section class="px-5 pt-6">
            <x-judul-bagian>{{ $judul }}</x-judul-bagian>
            <div class="space-y-3">
                @forelse ($jadwal[$judul] ?? [] as $b)
                    @include('booking._kartu', ['b' => $b])
                @empty
                    <p class="text-sm text-stone-400">Tidak ada jadwal.</p>
                @endforelse
            </div>
        </section>
    @endforeach

    @if ($pelunasan->isNotEmpty())
        <section class="px-5 pt-6">
            <x-judul-bagian>Pelunasan jatuh tempo</x-judul-bagian>
            <div class="divide-y divide-stone-100 rounded-2xl bg-white shadow-sm ring-1 ring-stone-100">
                @foreach ($pelunasan as $b)
                    @php
                        $terlambat = $b->jatuhTempoPelunasan()->isBefore($hariIni);
                        $pesan = "Halo Kak {$b->klien->nama}, mengingatkan sisa Pelunasan ".rupiah($b->sisaTagihan())." untuk acara ".tanggal($b->tanggal).", jatuh tempo ".tanggal($b->jatuhTempoPelunasan()).". Invoice: ".route('invoice.show', $b->token_invoice)."\nTerima kasih 🙏";
                    @endphp
                    <div class="flex items-center justify-between gap-3 p-4">
                        <a href="{{ route('booking.show', $b) }}" class="min-w-0">
                            <p class="truncate font-medium">{{ $b->klien->nama }} <span class="text-sm font-normal text-stone-500">· {{ tanggal($b->tanggal, 'j M') }}</span></p>
                            <p class="text-sm {{ $terlambat ? 'text-red-600' : 'text-stone-500' }}">{{ rupiah($b->sisaTagihan()) }} · jatuh tempo {{ $terlambat ? tanggal($b->jatuhTempoPelunasan(), 'j M') : ($b->jatuhTempoPelunasan()->isSameDay($hariIni) ? 'hari ini' : 'besok') }}</p>
                        </a>
                        <a href="{{ link_wa($b->klien->no_wa, $pesan) }}" class="shrink-0 rounded-lg bg-emerald-600 px-3 py-2 text-sm font-medium text-white">Ingatkan</a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if ($ditinjau->isNotEmpty())
        <section class="px-5 pt-6">
            <x-judul-bagian>Perlu ditinjau</x-judul-bagian>
            <div class="space-y-2">
                @foreach ($ditinjau as $b)
                    <a href="{{ route('booking.show', $b) }}" class="block rounded-2xl border border-dashed border-stone-300 bg-white p-4">
                        <p class="font-medium">{{ $b->klien->nama }}</p>
                        <p class="text-sm text-stone-500">{{ tanggal($b->tanggal, 'j M Y') }} · masih Tentatif, tanggal sudah lewat</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <div class="px-5 pt-6">
        <x-tombol :href="route('booking.create')">+ Booking baru</x-tombol>
    </div>
</x-layouts.app>
