@php
    $pertama = $booking->pembayaran->isEmpty();
    $sisa = $booking->sisaTagihan();
@endphp
<x-layouts.app :judul="$pertama ? 'Catat DP' : 'Catat Pembayaran'" :kembali="route('booking.show', $booking)">
    <div class="space-y-4 px-5 pt-4">
        <x-kartu class="space-y-1 text-sm">
            <p class="font-semibold">{{ $booking->klien->nama }} · {{ tanggal($booking->tanggal, 'j M Y') }}</p>
            <div class="flex justify-between"><span>Total</span><span>{{ rupiah($booking->total()) }}</span></div>
            <div class="flex justify-between"><span>Sisa tagihan</span><span class="font-semibold">{{ rupiah($sisa) }}</span></div>
            @if ($pertama)
                <p class="pt-1 text-xs text-stone-500">DP minimal {{ rupiah($booking->minimalDp()) }} (50%), dibayar sekaligus. Boleh lebih, sampai lunas.</p>
            @endif
        </x-kartu>

        <form method="post" action="{{ route('pembayaran.store', $booking) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <x-field label="Nominal (Rp)" name="nominal" type="number" inputmode="numeric"
                :min="$pertama ? $booking->minimalDp() : 1" :max="$sisa" :value="$pertama ? $booking->minimalDp() : $sisa" required />
            <div class="grid grid-cols-2 gap-2 text-sm">
                @if ($pertama)
                    <button type="button" onclick="this.form.nominal.value={{ $booking->minimalDp() }}" class="min-h-11 rounded-lg ring-1 ring-stone-200 hover:bg-stone-50">DP 50%</button>
                @endif
                <button type="button" onclick="this.form.nominal.value={{ $sisa }}" class="min-h-11 rounded-lg ring-1 ring-stone-200 hover:bg-stone-50">Lunas</button>
            </div>
            <x-field label="Tanggal diterima" name="tanggal" type="date" :value="today()->toDateString()" :max="today()->toDateString()" required />
            <label class="block">
                <span class="text-sm font-medium text-stone-700">Metode</span>
                <select name="metode" class="mt-1 w-full rounded-xl border border-stone-200 bg-white px-4 py-3">
                    @foreach (\App\Models\Pembayaran::METODE as $m)
                        <option @selected(old('metode') === $m)>{{ $m }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="text-sm font-medium text-stone-700">Bukti transfer (opsional)</span>
                <x-pilih-file name="bukti" accept="image/*" />
            </label>
            <x-field label="Catatan" name="catatan" />
            <x-tombol>Simpan Pembayaran</x-tombol>
        </form>
    </div>
</x-layouts.app>
