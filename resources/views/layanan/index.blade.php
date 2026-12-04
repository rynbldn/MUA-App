<x-layouts.app judul="Daftar Layanan" :kembali="route('pengaturan.edit')">
    <x-slot:aksi>
        <a href="{{ route('layanan.create') }}" class="flex min-h-11 items-center rounded-lg bg-rose-600 px-3 text-sm font-semibold text-white hover:bg-rose-700">+ Layanan</a>
    </x-slot:aksi>
    <div class="mx-5 mt-4 divide-y divide-stone-100 rounded-2xl bg-white ring-1 ring-stone-100">
        @forelse ($layanan as $l)
            <a href="{{ route('layanan.edit', $l) }}" class="flex items-center justify-between gap-3 p-4 {{ $l->aktif ? '' : 'opacity-50' }}">
                <span class="font-medium">{{ $l->nama }} @unless ($l->aktif)<span class="text-xs font-normal">(nonaktif)</span>@endunless</span>
                <span class="text-sm text-stone-600">{{ rupiah($l->harga) }}</span>
            </a>
        @empty
            <p class="p-4 text-sm text-stone-500">Belum ada Layanan. Tambahkan daftar harga dulu.</p>
        @endforelse
    </div>
</x-layouts.app>
