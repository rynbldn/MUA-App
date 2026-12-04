<x-layouts.app judul="Kategori Pengeluaran" :kembali="route('pengaturan.edit')">
    <div class="space-y-3 px-5 pt-4">
        @foreach ($kategori as $k)
            <div class="flex items-center gap-2 rounded-2xl bg-white p-3 ring-1 ring-stone-100">
                <form method="post" action="{{ route('kategori-pengeluaran.update', $k) }}" class="flex flex-1 gap-2">
                    @csrf @method('put')
                    <input name="nama" value="{{ $k->nama }}" class="min-w-0 flex-1 rounded-lg border border-stone-200 px-3 py-2">
                    <button class="rounded-lg px-3 text-sm text-rose-600 ring-1 ring-rose-200">Simpan</button>
                </form>
                @unless ($k->pengeluaran_count)
                    <form method="post" action="{{ route('kategori-pengeluaran.destroy', $k) }}" onsubmit="return confirm('Hapus kategori?')">
                        @csrf @method('delete')
                        <button class="px-2 text-red-600" aria-label="Hapus">✕</button>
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
