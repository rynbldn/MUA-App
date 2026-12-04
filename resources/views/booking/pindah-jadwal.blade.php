<x-layouts.app judul="Pindah Jadwal" :kembali="route('booking.show', $booking)">
    <div class="space-y-4 px-5 pt-4">
        <x-kartu class="text-sm">
            <p class="font-semibold">{{ $booking->klien->nama }}</p>
            <p class="text-stone-500">Sekarang: {{ tanggal($booking->tanggal) }}, rias {{ $booking->mulaiRias()->format('H.i') }}–{{ $booking->jamSiap()->format('H.i') }}</p>
            <p class="mt-2 text-stone-500">DP tetap berlaku. Kalau tanggal baru Bentrok, aplikasi akan memberi peringatan setelah disimpan.
                Kalau tidak ada tanggal pengganti, gunakan <a href="{{ route('booking.batal', $booking) }}" class="text-red-600 underline">Pembatalan</a> dengan alasan "Gagal pindah jadwal".</p>
        </x-kartu>
        <form method="post" class="space-y-4">
            @csrf
            <x-field label="Tanggal baru" name="tanggal" type="date" :value="$booking->tanggal->toDateString()" required />
            <div class="grid grid-cols-2 gap-3">
                <x-field label="Jam mulai rias" name="jam_mulai" type="time" :value="substr($booking->jam_mulai, 0, 5)" required />
                <x-field label="Jam siap" name="jam_siap" type="time" :value="substr($booking->jam_siap, 0, 5)" required />
            </div>
            <x-tombol>Pindahkan</x-tombol>
        </form>
    </div>
</x-layouts.app>
