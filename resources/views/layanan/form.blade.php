<x-layouts.app :judul="$layanan->exists ? 'Ubah Layanan' : 'Layanan Baru'" :kembali="route('layanan.index')">
    <form method="post" action="{{ $layanan->exists ? route('layanan.update', $layanan) : route('layanan.store') }}" class="space-y-4 px-5 pt-4">
        @csrf
        @if ($layanan->exists) @method('put') @endif
        <x-field label="Nama Layanan" name="nama" :value="$layanan->nama" required placeholder="Rias akad" />
        <x-field label="Harga per orang (Rp)" name="harga" type="number" inputmode="numeric" min="0" :value="$layanan->harga" required />
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $layanan->aktif)) class="size-4 accent-rose-600"> Aktif (muncul saat membuat Booking)
        </label>
        <x-tombol>Simpan</x-tombol>
    </form>
    @if ($layanan->exists)
        <form method="post" action="{{ route('layanan.destroy', $layanan) }}" class="px-5 pt-2" onsubmit="return confirm('Hapus Layanan ini? Booking lama tidak terpengaruh.')">
            @csrf @method('delete')
            <button class="min-h-11 w-full rounded-xl text-sm text-red-600 hover:bg-red-50">Hapus Layanan</button>
        </form>
    @endif
</x-layouts.app>
