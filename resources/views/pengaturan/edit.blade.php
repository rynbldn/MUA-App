<x-layouts.app judul="Pengaturan">
    <div class="space-y-6 px-5 pt-4">
        <div class="divide-y divide-stone-100 rounded-2xl bg-white shadow-sm ring-1 ring-stone-100">
            <a href="{{ route('layanan.index') }}" class="flex justify-between p-4"><span>Daftar Layanan dan harga</span><span class="text-stone-400">→</span></a>
            <a href="{{ route('kategori-pengeluaran.index') }}" class="flex justify-between p-4"><span>Kategori Pengeluaran</span><span class="text-stone-400">→</span></a>
            <a href="{{ route('backup.index') }}" class="flex justify-between p-4"><span>Backup data</span><span class="text-stone-400">→</span></a>
        </div>

        <form method="post" action="{{ route('pengaturan.update') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('put')
            <x-judul-bagian>Identitas usaha (tampil di Invoice)</x-judul-bagian>
            <x-field label="Nama usaha" name="nama_usaha" :value="$usaha->nama_usaha" required />
            <x-field label="Nomor WhatsApp usaha" name="no_wa" type="tel" :value="$usaha->no_wa" />
            <x-field label="Alamat" name="alamat" type="textarea" :value="$usaha->alamat" />
            <x-field label="Rekening pembayaran" name="rekening" type="textarea" :value="$usaha->rekening" placeholder="BCA 1234567890 a.n. Nama" />
            <label class="block">
                <span class="text-sm font-medium text-stone-700">Logo</span>
                @if ($usaha->logo)<img src="{{ Storage::url($usaha->logo) }}" alt="" class="my-2 size-16 rounded-full object-cover">@endif
                <input type="file" name="logo" accept="image/*" class="mt-1 block w-full text-sm">
            </label>
            <x-tombol>Simpan</x-tombol>
        </form>

        <form method="post" action="{{ route('logout') }}">
            @csrf
            <x-tombol warna="putih">Keluar</x-tombol>
        </form>
    </div>
</x-layouts.app>
