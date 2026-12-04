@php
    $statusAcara = $booking->statusAcara();
    $sisa = $booking->sisaTagihan();
    $linkInvoice = route('invoice.show', $booking->token_invoice);
    $pesanInvoice = "Halo Kak {$booking->klien->nama}, berikut Invoice {$booking->nomor_invoice} untuk acara ".tanggal($booking->tanggal).":\n{$linkInvoice}";
    $pesanPengingat = "Halo Kak {$booking->klien->nama}, mengingatkan sisa Pelunasan ".rupiah($sisa)." untuk acara ".tanggal($booking->tanggal).", jatuh tempo ".tanggal($booking->jatuhTempoPelunasan()).". Invoice: {$linkInvoice}\nTerima kasih 🙏";
@endphp
<x-layouts.app :judul="$booking->klien->nama" :kembali="route('booking.index')">
    <x-slot:aksi>
        @unless ($booking->batal())
            <a href="{{ route('booking.edit', $booking) }}" class="flex min-h-11 items-center rounded-lg px-3 text-sm text-stone-700 ring-1 ring-stone-200 hover:bg-stone-50">Ubah</a>
        @endunless
    </x-slot:aksi>

    <div class="space-y-4 px-5 pt-4">
        @if ($bentrok->isNotEmpty())
            <div class="rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-900 ring-1 ring-amber-200">
                <x-ikon nama="peringatan" class="-mt-0.5 inline size-4" /> Bentrok dengan:
                @foreach ($bentrok as $lain)
                    <a href="{{ route('booking.show', $lain) }}" class="underline">{{ $lain->klien->nama }} <span class="whitespace-nowrap">({{ $lain->jamBerangkat()->format('H.i') }}–{{ $lain->jamSiap()->format('H.i') }})</span></a>@if (! $loop->last), @endif
                @endforeach
            </div>
        @endif

        <x-kartu>
            <div class="flex flex-wrap items-center gap-2">
                <x-lencana-acara :status="$statusAcara" />
                @unless ($booking->batal())<x-lencana-bayar :status="$booking->statusBayar()" />@endunless
                <span class="ml-auto text-xs text-stone-500">{{ $booking->nomor_invoice }}</span>
            </div>
            @if ($booking->perluDitinjau())
                <p class="mt-2 text-sm text-amber-700">Tanggal sudah lewat tapi Booking masih Tentatif. Batalkan atau catat Pembayarannya.</p>
            @endif
            @if ($booking->batal())
                <p class="mt-2 text-sm text-red-700">Batal {{ tanggal($booking->dibatalkan_pada) }} · {{ $booking->alasan_batal }}</p>
            @endif
            <p class="mt-3 font-semibold">{{ tanggal($booking->tanggal) }}</p>
            <p class="text-sm"><span class="font-semibold whitespace-nowrap text-rose-600">Berangkat {{ $booking->jamBerangkat()->format('H.i') }}</span>
                ({{ $booking->lama_perjalanan_menit }} menit) · <span class="whitespace-nowrap">rias {{ $booking->mulaiRias()->format('H.i') }}–{{ $booking->jamSiap()->format('H.i') }}</span></p>
            <p class="mt-1 text-sm text-stone-600"><x-ikon nama="lokasi" class="-mt-0.5 inline size-4" /> {{ $booking->lokasi }}</p>
            <p class="mt-1 text-sm"><a href="{{ route('klien.show', $booking->klien) }}" class="underline">{{ $booking->klien->nama }}</a> ·
                <a href="{{ link_wa($booking->klien->no_wa) }}" class="whitespace-nowrap text-emerald-700 underline">{{ $booking->klien->no_wa }}</a></p>
            @if ($booking->catatan)<p class="mt-2 text-sm whitespace-pre-line text-stone-500">{{ $booking->catatan }}</p>@endif
        </x-kartu>

        <x-kartu class="text-sm">
            <x-judul-bagian>Rincian</x-judul-bagian>
            @foreach ($booking->layanan as $l)
                <div class="flex justify-between gap-3 py-1"><span>{{ $l->nama_layanan }} × {{ $l->jumlah_orang }}</span><span>{{ rupiah($l->subtotal()) }}</span></div>
            @endforeach
            @if ($booking->biaya_transport)<div class="flex justify-between py-1"><span>Transport</span><span>{{ rupiah($booking->biaya_transport) }}</span></div>@endif
            @if ($booking->diskon)<div class="flex justify-between py-1 text-emerald-700"><span>Diskon</span><span>−{{ rupiah($booking->diskon) }}</span></div>@endif
            <div class="mt-2 flex justify-between border-t border-stone-100 pt-2 font-semibold"><span>Total</span><span>{{ rupiah($booking->total()) }}</span></div>
            <div class="flex justify-between py-1"><span>Sudah dibayar</span><span>{{ rupiah($booking->totalDibayar()) }}</span></div>
            @unless ($booking->batal())
                <div class="flex justify-between py-1 font-semibold {{ $sisa ? 'text-stone-900' : 'text-emerald-700' }}"><span>Sisa tagihan</span><span>{{ rupiah($sisa) }}</span></div>
                @if ($sisa && $booking->pembayaran->isNotEmpty())
                    <p class="text-xs text-stone-500">Jatuh tempo Pelunasan {{ tanggal($booking->jatuhTempoPelunasan()) }}</p>
                @elseif ($booking->pembayaran->isEmpty())
                    <p class="text-xs text-stone-500">DP minimal {{ rupiah($booking->minimalDp()) }} untuk mengunci tanggal.</p>
                @endif
            @endunless
        </x-kartu>

        <x-kartu class="text-sm">
            <x-judul-bagian>Pembayaran</x-judul-bagian>
            @forelse ($booking->pembayaran as $p)
                <div class="flex items-center justify-between gap-3 py-1.5">
                    <div>
                        <p>{{ $loop->first ? 'DP' : 'Pembayaran' }} · {{ rupiah($p->nominal) }}</p>
                        <p class="text-xs text-stone-500">{{ tanggal($p->tanggal, 'j M Y') }} · {{ $p->metode }}
                            @if ($p->bukti) · <a href="{{ route('pembayaran.bukti', $p) }}" class="underline">bukti</a>@endif
                            @if ($p->catatan) · {{ $p->catatan }}@endif
                        </p>
                    </div>
                    @if ($loop->last && ! $booking->batal())
                        <form method="post" action="{{ route('pembayaran.destroy', $p) }}" onsubmit="return confirm('Hapus Pembayaran ini?')">
                            @csrf @method('delete')
                            <button class="min-h-11 rounded-lg px-3 text-sm text-red-600 hover:bg-red-50">Hapus</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-stone-500">Belum ada Pembayaran.</p>
            @endforelse
            @foreach ($booking->pengembalianDana as $r)
                <div class="py-1.5 text-red-700">Pengembalian Dana · −{{ rupiah($r->nominal) }} <span class="text-xs">({{ tanggal($r->tanggal, 'j M Y') }})</span></div>
            @endforeach
        </x-kartu>

        @unless ($booking->batal())
            <div class="grid gap-3">
                @if ($sisa)
                    <x-tombol :href="route('pembayaran.create', $booking)">{{ $booking->pembayaran->isEmpty() ? 'Catat DP' : 'Catat Pembayaran' }}</x-tombol>
                @endif
                <x-tombol warna="hijau" :href="link_wa($booking->klien->no_wa, $pesanInvoice)">Kirim Invoice lewat WhatsApp</x-tombol>
                @if ($sisa && $booking->pembayaran->isNotEmpty())
                    <x-tombol warna="putih" :href="link_wa($booking->klien->no_wa, $pesanPengingat)">Ingatkan Pelunasan</x-tombol>
                @endif
                <div class="grid grid-cols-2 gap-3">
                    <x-tombol warna="putih" :href="$linkInvoice" target="_blank">Lihat Invoice</x-tombol>
                    <x-tombol warna="putih" :href="route('booking.pindah-jadwal', $booking)">Pindah Jadwal</x-tombol>
                </div>
                <a href="{{ route('booking.batal', $booking) }}" class="flex min-h-11 items-center justify-center rounded-xl text-sm text-red-600 hover:bg-red-50">Batalkan Booking</a>
                @if ($booking->pembayaran->isEmpty())
                    <form method="post" action="{{ route('booking.destroy', $booking) }}" onsubmit="return confirm('Hapus Booking ini? Hanya untuk Booking yang salah input.')">
                        @csrf @method('delete')
                        <button class="min-h-11 w-full rounded-xl text-sm text-stone-500 hover:bg-stone-100">Hapus (salah input)</button>
                    </form>
                @endif
            </div>
        @else
            <x-tombol warna="putih" :href="$linkInvoice" target="_blank">Lihat Invoice</x-tombol>
        @endunless

        @if ($booking->pindahJadwal->isNotEmpty())
            <x-kartu class="text-sm">
                <x-judul-bagian>Riwayat Pindah Jadwal</x-judul-bagian>
                @foreach ($booking->pindahJadwal as $p)
                    <p class="py-1 text-stone-600">{{ tanggal($p->tanggal_lama, 'j M Y') }} {{ substr($p->jam_mulai_lama, 0, 5) }} → {{ tanggal($p->tanggal_baru, 'j M Y') }} {{ substr($p->jam_mulai_baru, 0, 5) }}
                        <span class="text-xs text-stone-500">(diubah {{ tanggal($p->created_at, 'j M') }})</span></p>
                @endforeach
            </x-kartu>
        @endif
    </div>
</x-layouts.app>
