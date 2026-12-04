@php
    $baru = ! $booking->exists;
    $baris = old('layanan', $booking->layanan?->map(fn ($l) => [
        'layanan_id' => $l->layanan_id,
        'harga' => $l->harga,
        'jumlah_orang' => $l->jumlah_orang,
    ])->all() ?: [['layanan_id' => '', 'harga' => '', 'jumlah_orang' => 1]]);
    $kelasInput = 'mt-1 w-full rounded-xl border border-stone-200 bg-white px-3 py-3 text-base focus:border-rose-400 focus:ring-2 focus:ring-rose-200 focus:outline-none';
@endphp
<x-layouts.app :judul="$baru ? 'Booking Baru' : 'Ubah Booking'" :kembali="$baru ? route('booking.index') : route('booking.show', $booking)">
    <form method="post" action="{{ $baru ? route('booking.store') : route('booking.update', $booking) }}" class="space-y-6 px-5 pt-4" data-form-booking>
        @csrf
        @unless ($baru) @method('put') @endunless

        <section class="space-y-3">
            <x-judul-bagian>Klien</x-judul-bagian>
            <select name="klien_id" class="{{ $kelasInput }}" data-pilih-klien>
                <option value="">+ Klien baru</option>
                @foreach ($daftarKlien as $k)
                    <option value="{{ $k->id }}" @selected(old('klien_id', $booking->klien_id) == $k->id)>{{ $k->nama }} · {{ $k->no_wa }}</option>
                @endforeach
            </select>
            <div class="space-y-3" data-klien-baru>
                <x-field label="Nama Klien" name="klien_nama" />
                <x-field label="Nomor WhatsApp" name="klien_wa" type="tel" placeholder="08…" />
            </div>
        </section>

        <section class="space-y-3">
            <x-judul-bagian>Jadwal</x-judul-bagian>
            @if ($baru)
                <x-field label="Tanggal acara" name="tanggal" type="date" :value="$booking->tanggal" required />
                <div class="grid grid-cols-2 gap-3">
                    <x-field label="Jam mulai rias" name="jam_mulai" type="time" required />
                    <x-field label="Jam siap" name="jam_siap" type="time" required />
                </div>
            @else
                <p class="rounded-xl bg-white p-3 text-sm ring-1 ring-stone-100">
                    {{ tanggal($booking->tanggal) }}, rias {{ $booking->mulaiRias()->format('H.i') }}–{{ $booking->jamSiap()->format('H.i') }}.
                    <a href="{{ route('booking.pindah-jadwal', $booking) }}" class="text-stone-700 underline">Pindah Jadwal</a>
                </p>
            @endif
            <x-field label="Lama perjalanan ke lokasi (menit)" name="lama_perjalanan_menit" type="number" inputmode="numeric" min="0"
                :value="$booking->lama_perjalanan_menit ?? 0" required bantuan="Dipakai untuk menghitung jam berangkat dan cek Bentrok." />
            <x-field label="Lokasi acara" name="lokasi" type="textarea" :value="$booking->lokasi" required />
        </section>

        <section class="space-y-3">
            <x-judul-bagian>Layanan</x-judul-bagian>
            <div class="space-y-3" data-daftar-layanan>
                @foreach ($baris as $i => $item)
                    <div class="rounded-2xl bg-white p-3 ring-1 ring-stone-100" data-baris-layanan>
                        <select name="layanan[{{ $i }}][layanan_id]" class="{{ $kelasInput }}" data-pilih-layanan required>
                            <option value="">Pilih Layanan…</option>
                            @foreach ($daftarLayanan as $l)
                                <option value="{{ $l->id }}" data-harga="{{ $l->harga }}" @selected($item['layanan_id'] == $l->id)>{{ $l->nama }} ({{ rupiah($l->harga) }})</option>
                            @endforeach
                        </select>
                        <div class="mt-2 grid grid-cols-[1fr_6rem_auto] items-end gap-2">
                            <label class="text-xs text-stone-500">Harga/orang
                                <input type="number" inputmode="numeric" min="0" name="layanan[{{ $i }}][harga]" value="{{ $item['harga'] }}" class="{{ $kelasInput }}" data-input-harga required>
                            </label>
                            <label class="text-xs text-stone-500">Orang
                                <input type="number" inputmode="numeric" min="1" name="layanan[{{ $i }}][jumlah_orang]" value="{{ $item['jumlah_orang'] }}" class="{{ $kelasInput }}" data-jumlah required>
                            </label>
                            <button type="button" class="mb-1 size-11 rounded-lg text-red-600 hover:bg-red-50" data-hapus-baris aria-label="Hapus baris">✕</button>
                        </div>
                    </div>
                @endforeach
            </div>
            @if ($daftarLayanan->isEmpty())
                <p class="text-sm text-amber-700">Daftar Layanan masih kosong. <a href="{{ route('layanan.create') }}" class="underline">Tambahkan Layanan</a> dulu.</p>
            @endif
            <button type="button" class="w-full rounded-xl border border-dashed border-stone-300 py-3 text-sm text-stone-600" data-tambah-baris>+ Tambah Layanan</button>
        </section>

        <section class="space-y-3">
            <x-judul-bagian>Biaya lain</x-judul-bagian>
            <div class="grid grid-cols-2 gap-3">
                <x-field label="Transport (Rp)" name="biaya_transport" type="number" inputmode="numeric" min="0" :value="$booking->biaya_transport ?? 0" data-transport />
                <x-field label="Diskon (Rp)" name="diskon" type="number" inputmode="numeric" min="0" :value="$booking->diskon ?? 0" data-diskon />
            </div>
            <x-field label="Catatan" name="catatan" type="textarea" :value="$booking->catatan" />
        </section>

        {{-- Satu baris di layar >=360px supaya kolom yang sedang diisi tetap terlihat; di layar lebih sempit tombol turun ke bawah. --}}
        <div class="sticky bottom-[calc(1rem+env(safe-area-inset-bottom))] flex flex-wrap items-center gap-x-3 gap-y-2 rounded-2xl bg-stone-900 p-3 text-white shadow-lg">
            <div class="min-w-0 flex-[1_1_10rem]">
                <p class="text-xs text-stone-300">Total</p>
                <p class="text-lg leading-6 font-semibold whitespace-nowrap tabular-nums" data-total>Rp0</p>
                <p class="text-xs whitespace-nowrap text-stone-300">DP min. 50% <span data-dp>Rp0</span></p>
            </div>
            <button class="min-h-11 flex-[1_0_auto] rounded-xl bg-rose-600 px-5 font-semibold hover:bg-rose-700 active:bg-rose-800">Simpan</button>
        </div>
    </form>
</x-layouts.app>
