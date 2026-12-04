<x-layouts.app judul="Pengeluaran">
    <x-slot:aksi>
        <a href="{{ route('pengeluaran.create') }}" class="flex min-h-11 items-center rounded-lg bg-rose-600 px-3 text-sm font-semibold text-white hover:bg-rose-700">+ Catat</a>
    </x-slot:aksi>
    <div class="flex items-center justify-between px-5 pt-4">
        <a href="{{ route('pengeluaran.index', ['bulan' => $bulan->subMonth()->format('Y-m')]) }}" class="flex size-11 items-center justify-center rounded-lg ring-1 ring-stone-200 hover:bg-white" aria-label="Bulan sebelumnya"><span aria-hidden="true">←</span></a>
        <div class="text-center">
            <p class="font-semibold">{{ tanggal($bulan, 'F Y') }}</p>
            <p class="text-sm text-stone-600">Total {{ rupiah($pengeluaran->sum('nominal')) }}</p>
        </div>
        <a href="{{ route('pengeluaran.index', ['bulan' => $bulan->addMonth()->format('Y-m')]) }}" class="flex size-11 items-center justify-center rounded-lg ring-1 ring-stone-200 hover:bg-white" aria-label="Bulan berikutnya"><span aria-hidden="true">→</span></a>
    </div>
    <div class="mx-5 mt-4 divide-y divide-stone-100 rounded-2xl bg-white ring-1 ring-stone-100">
        @forelse ($pengeluaran as $p)
            <a href="{{ route('pengeluaran.edit', $p) }}" class="flex items-center justify-between gap-3 p-4">
                <div class="min-w-0">
                    <p class="font-medium">{{ $p->kategori->nama }}</p>
                    <p class="truncate text-sm text-stone-500">{{ tanggal($p->tanggal, 'j M') }}@if ($p->catatan) · {{ $p->catatan }}@endif</p>
                    @if ($p->booking)<p class="truncate text-sm text-stone-500">Untuk Booking {{ tanggal($p->booking->tanggal, 'j M') }} · {{ $p->booking->klien->nama }}</p>@endif
                </div>
                <span class="shrink-0 text-sm font-medium">{{ rupiah($p->nominal) }}</span>
            </a>
        @empty
            <p class="p-4 text-sm text-stone-500">Belum ada Pengeluaran bulan ini. Catat lewat tombol + Catat.</p>
        @endforelse
    </div>
</x-layouts.app>
