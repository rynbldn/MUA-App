<x-layouts.app judul="Klien">
    <x-slot:aksi>
        <a href="{{ route('klien.create') }}" class="rounded-lg bg-rose-600 px-3 py-1.5 text-sm font-semibold text-white">+ Klien</a>
    </x-slot:aksi>

    <form class="px-5 pt-4">
        <input name="cari" value="{{ $cari }}" placeholder="Cari nama atau nomor WA" class="w-full rounded-xl border border-stone-200 bg-white px-4 py-3">
    </form>

    <div class="mx-5 mt-4 divide-y divide-stone-100 rounded-2xl bg-white shadow-sm ring-1 ring-stone-100">
        @forelse ($klien as $k)
            <a href="{{ route('klien.show', $k) }}" class="flex items-center justify-between gap-3 p-4">
                <div class="min-w-0">
                    <p class="truncate font-medium">{{ $k->nama }}</p>
                    <p class="text-sm text-stone-500">{{ $k->no_wa }}</p>
                </div>
                <span class="shrink-0 text-xs text-stone-400">{{ $k->booking_count }} Booking</span>
            </a>
        @empty
            <p class="p-4 text-sm text-stone-500">Belum ada Klien.</p>
        @endforelse
    </div>
    <div class="px-5 pt-4">{{ $klien->links() }}</div>
</x-layouts.app>
