@php $tampilKlien ??= true; @endphp
<a href="{{ route('booking.show', $b) }}" class="block rounded-2xl bg-white p-4 shadow-sm ring-1 ring-stone-100">
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="truncate font-semibold">{{ $tampilKlien ? $b->klien->nama : tanggal($b->tanggal) }}</p>
            <p class="truncate text-sm text-stone-500">{{ $b->layanan->map(fn ($l) => $l->nama_layanan.($l->jumlah_orang > 1 ? ' ×'.$l->jumlah_orang : ''))->join(', ') }}</p>
        </div>
        <div class="flex shrink-0 flex-col items-end gap-1">
            @if ($b->batal())
                <x-lencana-acara status="Batal" />
            @else
                <x-lencana-bayar :status="$b->statusBayar()" />
            @endif
        </div>
    </div>
    <p class="mt-3 text-sm">
        @if ($tampilKlien)<span class="text-stone-500">{{ tanggal($b->tanggal, 'D, j M Y') }} ·</span>@endif
        <span class="font-semibold text-rose-600">Berangkat {{ $b->jamBerangkat()->format('H.i') }}</span>
        · rias {{ $b->mulaiRias()->format('H.i') }}–{{ $b->jamSiap()->format('H.i') }}
    </p>
    <p class="truncate text-sm text-stone-500">📍 {{ $b->lokasi }}</p>
</a>
