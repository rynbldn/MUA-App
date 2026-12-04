@php
    $dp = $booking->dp()?->nominal ?? 0;
    $kembali = max(0, $booking->totalDibayar() - $dp - $booking->totalDikembalikan());
@endphp
<x-layouts.app judul="Batalkan Booking" :kembali="route('booking.show', $booking)">
    <div class="space-y-4 px-5 pt-4">
        <x-kartu class="space-y-2 text-sm">
            <p class="font-semibold">{{ $booking->klien->nama }} · {{ tanggal($booking->tanggal) }}</p>
            <div class="flex justify-between"><span>Sudah dibayar</span><span>{{ rupiah($booking->totalDibayar()) }}</span></div>
            <div class="flex justify-between text-red-700"><span>DP hangus</span><span>{{ rupiah($dp) }}</span></div>
            <div class="flex justify-between font-semibold"><span>Dikembalikan ke Klien</span><span>{{ rupiah($kembali) }}</span></div>
            @if ($kembali)
                <p class="text-xs text-stone-500">Pengembalian Dana {{ rupiah($kembali) }} akan dicatat hari ini. Pastikan uangnya ditransfer ke Klien.</p>
            @endif
        </x-kartu>
        <form method="post" class="space-y-4" onsubmit="return confirm('Batalkan Booking ini? Tindakan ini tidak bisa dibatalkan.')">
            @csrf
            <label class="block">
                <span class="text-sm font-medium text-stone-700">Alasan</span>
                <select name="alasan" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-4 py-3">
                    @foreach (\App\Models\Booking::ALASAN_BATAL as $alasan)
                        <option>{{ $alasan }}</option>
                    @endforeach
                </select>
            </label>
            <x-tombol warna="merah">Batalkan Booking</x-tombol>
        </form>
    </div>
</x-layouts.app>
