<x-layouts.app judul="Booking">
    <x-slot:aksi>
        <a href="{{ route('booking.create') }}" class="rounded-lg bg-rose-600 px-3 py-1.5 text-sm font-semibold text-white">+ Booking</a>
    </x-slot:aksi>

    <div class="mx-5 mt-4 grid grid-cols-3 rounded-xl bg-white p-1 text-center text-sm ring-1 ring-stone-100">
        @foreach (['akan-datang' => 'Akan datang', 'lewat' => 'Sudah lewat', 'batal' => 'Batal'] as $kunci => $label)
            <a href="{{ route('booking.index', ['tampil' => $kunci]) }}" class="rounded-lg py-2 {{ $tampil === $kunci ? 'bg-rose-600 font-semibold text-white' : 'text-stone-500' }}">{{ $label }}</a>
        @endforeach
    </div>

    <div class="space-y-3 px-5 pt-4">
        @forelse ($booking as $b)
            @include('booking._kartu', ['b' => $b])
        @empty
            <p class="text-sm text-stone-500">Tidak ada Booking.</p>
        @endforelse
        {{ $booking->links() }}
    </div>
</x-layouts.app>
