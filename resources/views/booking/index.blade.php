<x-layouts.app judul="Booking">
    <x-slot:aksi>
        <a href="{{ route('booking.create') }}" class="flex min-h-11 items-center rounded-lg bg-rose-600 px-3 text-sm font-semibold text-white hover:bg-rose-700">+ Booking</a>
    </x-slot:aksi>

    <div class="mx-5 mt-4 grid grid-cols-3 rounded-xl bg-white p-1 text-center text-sm ring-1 ring-stone-100">
        @foreach (['akan-datang' => 'Akan datang', 'lewat' => 'Sudah lewat', 'batal' => 'Batal'] as $kunci => $label)
            <a href="{{ route('booking.index', ['tampil' => $kunci]) }}" class="flex min-h-11 items-center justify-center rounded-lg {{ $tampil === $kunci ? 'bg-stone-800 font-semibold text-white' : 'text-stone-500 hover:text-stone-800' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="space-y-3 px-5 pt-4">
        @forelse ($booking as $b)
            @include('booking._kartu', ['b' => $b])
        @empty
            <p class="text-sm text-stone-600">{{ ['akan-datang' => 'Belum ada Booking yang akan datang. Buat lewat tombol + Booking.', 'lewat' => 'Belum ada Booking yang sudah lewat.', 'batal' => 'Tidak ada Booking yang Batal.'][$tampil] ?? 'Tidak ada Booking.' }}</p>
        @endforelse
        {{ $booking->links('pagination') }}
    </div>
</x-layouts.app>
