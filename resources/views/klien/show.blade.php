<x-layouts.app :judul="$klien->nama" :kembali="route('klien.index')">
    <x-slot:aksi>
        <a href="{{ route('klien.edit', $klien) }}" class="rounded-lg px-3 py-1.5 text-sm text-rose-600 ring-1 ring-rose-200">Ubah</a>
    </x-slot:aksi>

    <div class="space-y-4 px-5 pt-4">
        <x-kartu class="space-y-1 text-sm">
            <p><span class="text-stone-500">WhatsApp:</span> <a class="text-emerald-700 underline" href="{{ link_wa($klien->no_wa) }}">{{ $klien->no_wa }}</a></p>
            @if ($klien->alamat)<p><span class="text-stone-500">Alamat:</span> {{ $klien->alamat }}</p>@endif
            @if ($klien->catatan)<p><span class="text-stone-500">Catatan:</span> {{ $klien->catatan }}</p>@endif
        </x-kartu>

        <x-tombol warna="gelap" :href="route('booking.create', ['klien_id' => $klien->id])">+ Booking untuk {{ $klien->nama }}</x-tombol>

        <div>
            <x-judul-bagian>Riwayat Booking</x-judul-bagian>
            <div class="space-y-3">
                @forelse ($booking as $b)
                    @include('booking._kartu', ['b' => $b, 'tampilKlien' => false])
                @empty
                    <p class="text-sm text-stone-500">Belum ada Booking.</p>
                @endforelse
            </div>
        </div>

        @unless ($booking->count())
            <form method="post" action="{{ route('klien.destroy', $klien) }}" onsubmit="return confirm('Hapus Klien ini?')">
                @csrf @method('delete')
                <button class="w-full py-2 text-sm text-red-600">Hapus Klien</button>
            </form>
        @endunless
    </div>
</x-layouts.app>
