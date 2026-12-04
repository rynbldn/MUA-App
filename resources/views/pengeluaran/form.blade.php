<x-layouts.app :judul="$pengeluaran->exists ? 'Ubah Pengeluaran' : 'Catat Pengeluaran'" :kembali="route('pengeluaran.index')">
    <form method="post" action="{{ $pengeluaran->exists ? route('pengeluaran.update', $pengeluaran) : route('pengeluaran.store') }}" class="space-y-4 px-5 pt-4">
        @csrf
        @if ($pengeluaran->exists) @method('put') @endif
        <x-field label="Tanggal" name="tanggal" type="date" :value="$pengeluaran->tanggal?->toDateString()" required />
        <label class="block">
            <span class="text-sm font-medium text-stone-700">Kategori</span>
            <select name="kategori_pengeluaran_id" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-4 py-3" required>
                @foreach ($kategori as $k)
                    <option value="{{ $k->id }}" @selected(old('kategori_pengeluaran_id', $pengeluaran->kategori_pengeluaran_id) == $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>
            <a href="{{ route('kategori-pengeluaran.index') }}" class="mt-1 inline-flex min-h-11 items-center text-sm text-stone-700 underline">Atur kategori</a>
        </label>
        <x-field label="Nominal (Rp)" name="nominal" type="number" inputmode="numeric" min="1" :value="$pengeluaran->nominal" required />
        <x-field label="Catatan" name="catatan" :value="$pengeluaran->catatan" />
        <label class="block">
            <span class="text-sm font-medium text-stone-700">Terkait Booking (opsional)</span>
            <select name="booking_id" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-4 py-3">
                <option value="">Tidak terkait</option>
                @foreach ($daftarBooking as $b)
                    <option value="{{ $b->id }}" @selected(old('booking_id', $pengeluaran->booking_id) == $b->id)>{{ tanggal($b->tanggal, 'j M') }} · {{ $b->klien->nama }}</option>
                @endforeach
            </select>
        </label>
        <x-tombol>Simpan</x-tombol>
    </form>
    @if ($pengeluaran->exists)
        <form method="post" action="{{ route('pengeluaran.destroy', $pengeluaran) }}" class="px-5 pt-2" onsubmit="return confirm('Hapus Pengeluaran ini?')">
            @csrf @method('delete')
            <button class="min-h-11 w-full rounded-xl text-sm text-red-600 hover:bg-red-50">Hapus</button>
        </form>
    @endif
</x-layouts.app>
