<x-layouts.app :judul="$klien->exists ? 'Ubah Klien' : 'Klien Baru'" :kembali="$klien->exists ? route('klien.show', $klien) : route('klien.index')">
    <form method="post" action="{{ $klien->exists ? route('klien.update', $klien) : route('klien.store') }}" class="space-y-4 px-5 pt-4">
        @csrf
        @if ($klien->exists) @method('put') @endif
        <x-field label="Nama" name="nama" :value="$klien->nama" required />
        <x-field label="Nomor WhatsApp" name="no_wa" type="tel" :value="$klien->no_wa" required placeholder="08…" />
        <x-field label="Alamat" name="alamat" type="textarea" :value="$klien->alamat" />
        <x-field label="Catatan" name="catatan" type="textarea" :value="$klien->catatan" bantuan="Misalnya jenis kulit, alergi, atau preferensi." />
        <x-tombol>Simpan</x-tombol>
    </form>
</x-layouts.app>
