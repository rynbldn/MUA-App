@php
    $lunas = ! $booking->batal() && $booking->statusBayar() === \App\Models\Booking::LUNAS;
    $sisa = $booking->sisaTagihan();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice {{ $booking->nomor_invoice }} · {{ $usaha->nama_usaha }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: DejaVu Sans, Helvetica, Arial, sans-serif; font-size: 12px; color: #292524; background: {{ $pdf ? '#fff' : '#fff1f2' }}; }
        .kertas { position: relative; max-width: 560px; margin: {{ $pdf ? '0' : '16px auto' }}; background: #fff; padding: 24px; {{ $pdf ? '' : 'border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,.06);' }} }
        h1 { font-size: 18px; margin: 0; }
        .abu { color: #78716c; }
        .kecil { font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 6px 0; vertical-align: top; }
        th { text-align: left; font-size: 10px; color: #78716c; text-transform: uppercase; border-bottom: 1px solid #e7e5e4; }
        .kanan { text-align: right; }
        .garis td { border-top: 1px solid #e7e5e4; }
        .tebal { font-weight: bold; }
        .cap { position: absolute; top: 90px; right: 24px; transform: rotate(-12deg); border: 3px solid {{ $booking->batal() ? '#dc2626' : '#059669' }}; color: {{ $booking->batal() ? '#dc2626' : '#059669' }}; font-size: 26px; font-weight: bold; padding: 2px 14px; border-radius: 8px; opacity: .85; }
        .kotak { background: #fafaf9; border-radius: 10px; padding: 10px 12px; margin-top: 14px; }
        .tombol { display: block; margin: 0 auto 24px; max-width: 560px; text-align: center; background: #e11d48; color: #fff; text-decoration: none; padding: 12px; border-radius: 12px; font-weight: bold; font-family: system-ui, sans-serif; font-size: 14px; }
        .rinci { display: none; }
        @if (! $pdf)
        /* Layar HP sempit: kolom Harga dan Orang pindah ke bawah nama Layanan. */
        @media (max-width: 420px) { .lebar { width: 0; padding: 0; font-size: 0; } .rinci { display: block; } .jumlah { white-space: nowrap; padding-left: 12px; } }
        @endif
    </style>
</head>
<body>
<div class="kertas">
    @if ($lunas)<div class="cap">LUNAS</div>@elseif ($booking->batal())<div class="cap">BATAL</div>@endif

    <table>
        <tr>
            <td>
                @if ($logo)<img src="{{ $logo }}" alt="" style="height:48px;width:48px;border-radius:50%;object-fit:cover;margin-bottom:6px">@endif
                <h1>{{ $usaha->nama_usaha }}</h1>
                @if ($usaha->alamat)<div class="abu kecil">{{ $usaha->alamat }}</div>@endif
                @if ($usaha->no_wa)<div class="abu kecil">WA {{ $usaha->no_wa }}</div>@endif
            </td>
            <td class="kanan">
                <div class="tebal" style="font-size:16px">INVOICE</div>
                <div class="abu">{{ $booking->nomor_invoice }}</div>
                <div class="abu kecil">Dibuat {{ tanggal($booking->created_at, 'j F Y') }}</div>
            </td>
        </tr>
    </table>

    <div class="kotak">
        <div class="abu kecil">Untuk</div>
        <div class="tebal">{{ $booking->klien->nama }}</div>
        <div class="kecil">{{ $booking->klien->no_wa }}</div>
        <div style="margin-top:6px" class="abu kecil">Acara</div>
        <div>{{ tanggal($booking->tanggal) }}, rias {{ $booking->mulaiRias()->format('H.i') }}–{{ $booking->jamSiap()->format('H.i') }} WIB</div>
        <div class="kecil">{{ $booking->lokasi }}</div>
    </div>

    <table style="margin-top:14px">
        <tr><th>Layanan</th><th class="kanan lebar">Harga</th><th class="kanan lebar">Orang</th><th class="kanan">Jumlah</th></tr>
        @foreach ($booking->layanan as $l)
            <tr><td>{{ $l->nama_layanan }}<div class="abu kecil rinci">{{ rupiah($l->harga) }} × {{ $l->jumlah_orang }} orang</div></td><td class="kanan lebar">{{ rupiah($l->harga) }}</td><td class="kanan lebar">{{ $l->jumlah_orang }}</td><td class="kanan jumlah">{{ rupiah($l->subtotal()) }}</td></tr>
        @endforeach
        @if ($booking->biaya_transport)<tr><td colspan="3">Transport</td><td class="kanan">{{ rupiah($booking->biaya_transport) }}</td></tr>@endif
        @if ($booking->diskon)<tr><td colspan="3">Diskon</td><td class="kanan">−{{ rupiah($booking->diskon) }}</td></tr>@endif
        <tr class="garis tebal"><td colspan="3">Total</td><td class="kanan">{{ rupiah($booking->total()) }}</td></tr>
        @foreach ($booking->pembayaran as $p)
            <tr class="abu"><td colspan="3">{{ $loop->first ? 'DP' : 'Pembayaran' }} {{ tanggal($p->tanggal, 'j M Y') }} ({{ $p->metode }})</td><td class="kanan">−{{ rupiah($p->nominal) }}</td></tr>
        @endforeach
        @unless ($booking->batal())
            <tr class="garis tebal" style="font-size:14px"><td colspan="3">Sisa tagihan</td><td class="kanan">{{ rupiah($sisa) }}</td></tr>
        @endunless
    </table>

    @if ($booking->batal())
        <div class="kotak kecil">Booking dibatalkan pada {{ tanggal($booking->dibatalkan_pada, 'j F Y') }}. DP tidak dikembalikan.
            @foreach ($booking->pengembalianDana as $r) Pengembalian Dana {{ rupiah($r->nominal) }} pada {{ tanggal($r->tanggal, 'j F Y') }}. @endforeach
        </div>
    @elseif ($booking->pembayaran->isEmpty())
        <div class="kotak">Untuk mengunci tanggal, mohon bayar DP minimal <b>{{ rupiah($booking->minimalDp()) }}</b> (50%).
            Pelunasan paling lambat {{ tanggal($booking->jatuhTempoPelunasan(), 'j F Y') }}.</div>
    @elseif ($sisa)
        <div class="kotak">Pelunasan <b>{{ rupiah($sisa) }}</b> paling lambat <b>{{ tanggal($booking->jatuhTempoPelunasan(), 'j F Y') }}</b>.</div>
    @endif

    @if ($usaha->rekening && ! $lunas && ! $booking->batal())
        <div class="kotak"><div class="abu kecil">Pembayaran ke</div><div style="white-space:pre-line">{{ $usaha->rekening }}</div></div>
    @endif

    <p class="abu kecil" style="margin-top:18px;text-align:center">Terima kasih telah mempercayakan riasan Anda kepada {{ $usaha->nama_usaha }}.</p>
</div>
@unless ($pdf)
    <a class="tombol" href="{{ route('invoice.pdf', $booking->token_invoice) }}">Unduh PDF</a>
@endunless
</body>
</html>
