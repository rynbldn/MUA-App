<x-layouts.app judul="Pengeluaran">
    <x-slot:aksi>
        <a href="{{ route('pengeluaran.create') }}" class="rounded-lg bg-rose-600 px-3 py-1.5 text-sm font-semibold text-white">+ Catat</a>
    </x-slot:aksi>
    <div class="flex items-center justify-between px-5 pt-4">
        <a href="{{ route('pengeluaran.index', ['bulan' => $bulan->subMonth()->format('Y-m')]) }}" class="rounded-lg px-3 py-2 ring-1 ring-stone-200">←</a>
        <div class="text-center">
            <p class="font-semibold">{{ tanggal($bulan, 'F Y') }}</p>
            <p class="text-sm text-stone-500">Total {{ rupiah($pengeluaran->sum('nominal')) }}</p>
        </div>
        <a href="{{ route('pengeluaran.index', ['bulan' => $bulan->addMonth()->format('Y-m')]) }}" class="rounded-lg px-3 py-2 ring-1 ring-stone-200">→</a>
    </div>
    <div class="mx-5 mt-4 divide-y divide-stone-100 rounded-2xl bg-white shadow-sm ring-1 ring-stone-100">
        @forelse ($pengeluaran as $p)
            <a href="{{ route('pengeluaran.edit', $p) }}" class="flex items-center justify-between gap-3 p-4">
                <div class="min-w-0">
                    <p class="font-medium">{{ $p->kategori->nama }}</p>
                    <p class="truncate text-sm text-stone-500">{{ tanggal($p->tanggal, 'j M') }}@if ($p->catatan) · {{ $p->catatan }}@endif @if ($p->booking) · {{ $p->booking->klien->nama }}@endif</p>
                </div>
                <span class="shrink-0 text-sm font-medium">{{ rupiah($p->nominal) }}</span>
            </a>
        @empty
            <p class="p-4 text-sm text-stone-500">Belum ada Pengeluaran bulan ini.</p>
        @endforelse
    </div>
</x-layouts.app>
