@php $q = request()->query(); @endphp
<x-layouts.app judul="Laporan">
    <form class="space-y-3 px-5 pt-4" data-form-laporan>
        <div class="grid grid-cols-4 rounded-xl bg-white p-1 text-center text-sm ring-1 ring-stone-100">
            @foreach (['harian' => 'Harian', 'mingguan' => 'Mingguan', 'bulanan' => 'Bulanan', 'rentang' => 'Rentang'] as $kunci => $label)
                <label class="cursor-pointer rounded-lg py-2 has-checked:bg-rose-600 has-checked:font-semibold has-checked:text-white">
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
        <button class="w-full rounded-xl bg-stone-900 py-2.5 text-sm font-semibold text-white">Tampilkan</button>
    </form>

    <div class="space-y-4 px-5 pt-4">
        <p class="text-center font-semibold">{{ $laporan->judul() }}</p>
        <div class="grid grid-cols-2 gap-2 text-center">
            <div class="rounded-xl bg-emerald-50 p-3"><p class="text-xs text-emerald-700">Pemasukan</p><p class="font-semibold">{{ rupiah($laporan->totalPemasukan()) }}</p></div>
            <div class="rounded-xl bg-amber-50 p-3"><p class="text-xs text-amber-700">Pengeluaran</p><p class="font-semibold">{{ rupiah($laporan->totalPengeluaran()) }}</p></div>
            <div class="rounded-xl bg-red-50 p-3"><p class="text-xs text-red-700">Pengembalian Dana</p><p class="font-semibold">{{ rupiah($laporan->totalPengembalian()) }}</p></div>
            <div class="rounded-xl bg-rose-100 p-3"><p class="text-xs text-rose-700">Laba</p><p class="font-semibold">{{ rupiah($laporan->laba()) }}</p></div>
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
                <a href="{{ route('booking.show', $p->booking) }}" class="flex justify-between gap-3 py-1"><span class="truncate">{{ tanggal($p->tanggal, 'j M') }} · {{ $p->booking->klien->nama }} · {{ $p->metode }}</span><span class="shrink-0">{{ rupiah($p->nominal) }}</span></a>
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
                <a href="{{ route('booking.show', $b) }}" class="flex justify-between gap-3 py-1"><span class="truncate">{{ tanggal($b->tanggal, 'j M') }} · {{ $b->klien->nama }}</span><span class="shrink-0">{{ rupiah($b->sisaTagihan()) }}</span></a>
            @empty
                <p class="text-stone-500">Semua sudah lunas.</p>
            @endforelse
        </x-kartu>
    </div>
</x-layouts.app>
