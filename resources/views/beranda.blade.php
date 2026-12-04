<x-layouts.app judul="Beranda">
    <x-slot:header>
        <header class="bg-white px-5 pb-5 pt-6">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-stone-500">{{ tanggal($hariIni) }}</p>
                    <h1 class="text-xl font-semibold">Halo, {{ auth()->user()->name }}</h1>
                </div>
                <a href="{{ route('pengaturan.edit') }}" class="-mr-2 -mt-2 flex size-11 shrink-0 items-center justify-center rounded-lg text-xl text-stone-500 hover:bg-stone-100" aria-label="Pengaturan"><x-ikon nama="pengaturan" class="size-6" /></a>
            </div>
            {{-- Laba jadi angka utama selebar penuh supaya tidak terpotong di layar 320px. --}}
            <a href="{{ route('laporan.index') }}" class="mt-4 block space-y-2 tabular-nums">
                <div class="rounded-xl bg-rose-100 px-4 py-3"><p class="text-xs text-rose-700">Laba {{ tanggal($hariIni, 'F Y') }}</p><p class="text-2xl font-semibold whitespace-nowrap {{ $bulanIni->laba() < 0 ? 'text-red-700' : '' }}">{{ rupiah($bulanIni->laba()) }}</p></div>
                <div class="grid gap-2 min-[360px]:grid-cols-2">
                    <div class="min-w-0 rounded-xl bg-emerald-50 px-3 py-2"><p class="text-xs text-emerald-700">Pemasukan</p><p class="text-sm font-semibold whitespace-nowrap">{{ rupiah($bulanIni->totalPemasukan() - $bulanIni->totalPengembalian()) }}</p></div>
                    <div class="min-w-0 rounded-xl bg-amber-50 px-3 py-2"><p class="text-xs text-amber-700">Pengeluaran</p><p class="text-sm font-semibold whitespace-nowrap">{{ rupiah($bulanIni->totalPengeluaran()) }}</p></div>
                </div>
            </a>
            <p class="mt-2 text-center text-xs text-stone-500">{{ $bulanIni->booking->reject->batal()->count() }} Booking bulan ini</p>
        </header>
    </x-slot:header>

    @unless (\App\Models\Layanan::query()->exists())
        <section class="px-5 pt-6">
            <a href="{{ route('layanan.create') }}" class="block rounded-2xl bg-white p-4 ring-1 ring-rose-200 hover:bg-rose-50">
                <p class="font-semibold">Mulai dari Daftar Layanan</p>
                <p class="text-sm text-stone-600">Isi jenis rias dan harganya dulu, lalu buat Booking pertama.</p>
            </a>
        </section>
    @endunless

    @foreach (['Hari ini', 'Besok'] as $judul)
        <section class="px-5 pt-6">
            <x-judul-bagian>{{ $judul }}</x-judul-bagian>
            <div class="space-y-3">
                @forelse ($jadwal[$judul] ?? [] as $b)
                    @include('booking._kartu', ['b' => $b])
                @empty
                    <p class="text-sm text-stone-600">Tidak ada jadwal {{ $judul === 'Besok' ? 'besok' : 'hari ini' }}.</p>
                @endforelse
            </div>
        </section>
    @endforeach

    @if ($pelunasan->isNotEmpty())
        <section class="px-5 pt-6">
            <x-judul-bagian>Pelunasan jatuh tempo</x-judul-bagian>
            <div class="divide-y divide-stone-100 rounded-2xl bg-white ring-1 ring-stone-100">
                @foreach ($pelunasan as $b)
                    @php
                        $terlambat = $b->jatuhTempoPelunasan()->isBefore($hariIni);
                        $pesan = "Halo Kak {$b->klien->nama}, mengingatkan sisa Pelunasan ".rupiah($b->sisaTagihan())." untuk acara ".tanggal($b->tanggal).", jatuh tempo ".tanggal($b->jatuhTempoPelunasan()).". Invoice: ".route('invoice.show', $b->token_invoice)."\nTerima kasih 🙏";
                    @endphp
                    <div class="flex items-center justify-between gap-3 p-4">
                        <a href="{{ route('booking.show', $b) }}" class="min-w-0">
                            <p class="truncate font-medium">{{ $b->klien->nama }} <span class="text-sm font-normal text-stone-500">· {{ tanggal($b->tanggal, 'j M') }}</span></p>
                            <p class="text-sm {{ $terlambat ? 'text-red-600' : 'text-stone-500' }}">{{ rupiah($b->sisaTagihan()) }} · <span class="whitespace-nowrap">jatuh tempo {{ $terlambat ? tanggal($b->jatuhTempoPelunasan(), 'j M') : ($b->jatuhTempoPelunasan()->isSameDay($hariIni) ? 'hari ini' : 'besok') }}</span></p>
                        </a>
                        <a href="{{ link_wa($b->klien->no_wa, $pesan) }}" class="flex min-h-11 shrink-0 items-center rounded-lg bg-emerald-700 px-3 text-sm font-medium text-white hover:bg-emerald-800">Ingatkan</a>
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
