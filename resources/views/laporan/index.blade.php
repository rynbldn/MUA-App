@php $q = request()->query(); @endphp
<x-layouts.app judul="Laporan">
    <form class="space-y-3 px-5 pt-4" data-form-laporan>
        <div class="grid grid-cols-4 rounded-xl bg-white p-1 text-center text-sm ring-1 ring-stone-100">
            @foreach (['harian' => 'Harian', 'mingguan' => 'Mingguan', 'bulanan' => 'Bulanan', 'rentang' => 'Rentang'] as $kunci => $label)
                <label class="flex min-h-11 cursor-pointer items-center justify-center rounded-lg has-checked:bg-stone-800 has-checked:font-semibold has-checked:text-white">
                    <input type="radio" name="jenis" value="{{ $kunci }}" class="sr-only" @checked($laporan->jenis === $kunci) onchange="this.form.submit()">{{ $label }}
                </label>
            @endforeach
        </div>
        @if ($laporan->jenis === 'rentang')
            <div class="grid grid-cols-2 gap-2">
                <input type="date" name="dari" value="{{ $laporan->dari->toDateString() }}" class="rounded-xl border border-stone-200 bg-white px-3 py-3">
                <input type="date" name="sampai" value="{{ $laporan->sampai->toDateString() }}" class="rounded-xl border border-stone-200 bg-white px-3 py-3">
            </div>
        @else
            <input type="{{ $laporan->jenis === 'bulanan' ? 'month' : 'date' }}" name="tanggal"
                value="{{ $laporan->jenis === 'bulanan' ? $laporan->dari->format('Y-m') : request('tanggal', $laporan->dari->toDateString()) }}"
                class="w-full rounded-xl border border-stone-200 bg-white px-3 py-3" onchange="if (this.type === 'month') this.value += ''; this.form.submit()">
        @endif
        <button class="min-h-11 w-full rounded-xl bg-stone-900 text-sm font-semibold text-white hover:bg-stone-800">Tampilkan</button>
    </form>

    <div class="space-y-4 px-5 pt-4">
        <p class="text-center font-semibold">{{ $laporan->judul() }}</p>
        {{-- Kotak putih; warna hanya untuk Laba negatif. --}}
        <div class="grid grid-cols-2 gap-2 text-center tabular-nums">
            @foreach (['Pemasukan' => $laporan->totalPemasukan(), 'Pengeluaran' => $laporan->totalPengeluaran(), 'Pengembalian Dana' => $laporan->totalPengembalian(), 'Laba' => $laporan->laba()] as $label => $nominal)
                <div class="rounded-xl bg-white p-3 ring-1 ring-stone-100"><p class="text-xs text-stone-600">{{ $label }}</p><p class="text-sm font-semibold whitespace-nowrap min-[360px]:text-base {{ $nominal < 0 ? 'text-red-700' : '' }}">{{ rupiah($nominal) }}</p></div>
            @endforeach
        </div>

        <div class="grid grid-cols-2 gap-3">
            <x-tombol warna="hijau" :href="route('laporan.excel', $q)">Ekspor Excel</x-tombol>
            <x-tombol warna="gelap" :href="route('laporan.pdf', $q)">Ekspor PDF</x-tombol>
        </div>

        <x-kartu class="text-sm">
            <x-judul-bagian>Booking ({{ $laporan->booking->count() }})</x-judul-bagian>
            @forelse ($laporan->jumlahBooking() as $status => $jumlah)
                <div class="flex justify-between py-0.5"><span>{{ $status }}</span><span>{{ $jumlah }}</span></div>
            @empty
                <p class="text-stone-500">Tidak ada acara di periode ini.</p>
            @endforelse
        </x-kartu>

        <x-kartu class="text-sm">
            <x-judul-bagian>Pembayaran diterima ({{ $laporan->pembayaran->count() }})</x-judul-bagian>
            @forelse ($laporan->pembayaran as $p)
                <a href="{{ route('booking.show', $p->booking) }}" class="-mx-2 flex min-h-11 items-center justify-between gap-3 rounded-lg px-2 hover:bg-stone-50"><span class="truncate">{{ tanggal($p->tanggal, 'j M') }} · {{ $p->booking->klien->nama }} · {{ $p->metode }}</span><span class="shrink-0">{{ rupiah($p->nominal) }}</span></a>
            @empty
                <p class="text-stone-500">Belum ada.</p>
            @endforelse
        </x-kartu>

        @if ($laporan->pengembalian->isNotEmpty())
            <x-kartu class="text-sm">
                <x-judul-bagian>Pengembalian Dana</x-judul-bagian>
                @foreach ($laporan->pengembalian as $p)
                    <div class="flex justify-between gap-3 py-1"><span>{{ tanggal($p->tanggal, 'j M') }} · {{ $p->booking->klien->nama }}</span><span>{{ rupiah($p->nominal) }}</span></div>
                @endforeach
            </x-kartu>
        @endif

        <x-kartu class="text-sm">
            <x-judul-bagian>Pengeluaran per kategori</x-judul-bagian>
            @forelse ($laporan->pengeluaranPerKategori() as $kategori => $nominal)
                <div class="flex justify-between py-0.5"><span>{{ $kategori }}</span><span>{{ rupiah($nominal) }}</span></div>
            @empty
                <p class="text-stone-500">Belum ada.</p>
            @endforelse
        </x-kartu>

        <x-kartu class="text-sm">
            <x-judul-bagian>Belum lunas (per hari ini)</x-judul-bagian>
            @forelse ($laporan->belumLunas() as $b)
                <a href="{{ route('booking.show', $b) }}" class="-mx-2 flex min-h-11 items-center justify-between gap-3 rounded-lg px-2 hover:bg-stone-50"><span class="truncate">{{ tanggal($b->tanggal, 'j M') }} · {{ $b->klien->nama }}</span><span class="shrink-0">{{ rupiah($b->sisaTagihan()) }}</span></a>
            @empty
                <p class="text-stone-500">{{ \App\Models\Booking::query()->aktif()->exists() ? 'Semua sudah lunas.' : 'Belum ada Booking.' }}</p>
            @endforelse
        </x-kartu>
    </div>
</x-layouts.app>
