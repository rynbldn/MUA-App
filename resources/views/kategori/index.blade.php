<x-layouts.app judul="Kategori Pengeluaran" :kembali="route('pengaturan.edit')">
    <div class="space-y-3 px-5 pt-4">
        @foreach ($kategori as $k)
            <div class="flex items-center gap-2 rounded-2xl bg-white p-3 ring-1 ring-stone-100">
                <form method="post" action="{{ route('kategori-pengeluaran.update', $k) }}" class="flex min-w-0 flex-1 gap-2">
                    @csrf @method('put')
                    <input name="nama" value="{{ $k->nama }}" aria-label="Nama kategori" class="min-w-0 flex-1 rounded-lg border border-stone-200 px-3 py-2">
                    <button class="min-h-11 shrink-0 rounded-lg px-3 text-sm text-stone-700 ring-1 ring-stone-200 hover:bg-stone-50">Simpan</button>
                </form>
                @unless ($k->pengeluaran_count)
                    <form method="post" action="{{ route('kategori-pengeluaran.destroy', $k) }}" onsubmit="return confirm('Hapus kategori?')">
                        @csrf @method('delete')
                        <button class="size-11 shrink-0 rounded-lg text-red-600 hover:bg-red-50" aria-label="Hapus kategori {{ $k->nama }}"><span aria-hidden="true">✕</span></button>
                    </form>
                @endunless
            </div>
        @endforeach
        <form method="post" action="{{ route('kategori-pengeluaran.store') }}" class="flex gap-2">
            @csrf
            <input name="nama" placeholder="Kategori baru" class="min-w-0 flex-1 rounded-xl border border-stone-200 bg-white px-4 py-3">
            <button class="rounded-xl bg-rose-600 px-4 font-semibold text-white">Tambah</button>
        </form>
    </div>
</x-layouts.app>
