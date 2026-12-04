<x-layouts.app :judul="$klien->nama" :kembali="route('klien.index')">
    <x-slot:aksi>
        <a href="{{ route('klien.edit', $klien) }}" class="flex min-h-11 items-center rounded-lg px-3 text-sm text-stone-700 ring-1 ring-stone-200 hover:bg-stone-50">Ubah</a>
    </x-slot:aksi>

    <div class="space-y-4 px-5 pt-4">
        <x-kartu class="space-y-1 text-sm">
            <p><span class="text-stone-500">WhatsApp:</span> <a class="whitespace-nowrap text-emerald-700 underline" href="{{ link_wa($klien->no_wa) }}">{{ $klien->no_wa }}</a></p>
            @if ($klien->alamat)<p><span class="text-stone-500">Alamat:</span> {{ $klien->alamat }}</p>@endif
            @if ($klien->catatan)<p class="whitespace-pre-line"><span class="text-stone-500">Catatan:</span> {{ $klien->catatan }}</p>@endif
        </x-kartu>

        <x-tombol warna="gelap" :href="route('booking.create', ['klien_id' => $klien->id])">+ Booking untuk {{ $klien->nama }}</x-tombol>

        <div>
            <x-judul-bagian>Riwayat Booking</x-judul-bagian>
            <div class="space-y-3">
                @forelse ($booking as $b)
                    @include('booking._kartu', ['b' => $b, 'tampilKlien' => false])
                @empty
                    <p class="text-sm text-stone-600">Belum ada Booking.</p>
                @endforelse
            </div>
        </div>

        @unless ($booking->count())
            <form method="post" action="{{ route('klien.destroy', $klien) }}" onsubmit="return confirm('Hapus Klien ini?')">
                @csrf @method('delete')
                <button class="min-h-11 w-full rounded-xl text-sm text-red-600 hover:bg-red-50">Hapus Klien</button>
            </form>
        @endunless
    </div>
</x-layouts.app>
