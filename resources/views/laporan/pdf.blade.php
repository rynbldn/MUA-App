@php $usaha = \App\Models\PengaturanUsaha::sekarang(); @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #292524; }
        h1 { font-size: 16px; margin: 0; } h2 { font-size: 12px; margin: 18px 0 6px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 4px 6px; border-bottom: 1px solid #e7e5e4; text-align: left; }
        th { background: #fafaf9; } .kanan { text-align: right; } .tebal { font-weight: bold; }
    </style>
</head>
<body>
    <h1>Laporan {{ $usaha->nama_usaha }}</h1>
    <p>Periode {{ $laporan->judul() }} · dicetak {{ tanggal(now(), 'j F Y H.i') }}</p>

    <h2>Ringkasan</h2>
    <table>
        <tr><td>Pemasukan (Pembayaran diterima)</td><td class="kanan">{{ rupiah($laporan->totalPemasukan()) }}</td></tr>
        <tr><td>Pengembalian Dana</td><td class="kanan">{{ rupiah($laporan->totalPengembalian()) }}</td></tr>
        <tr><td>Pengeluaran</td><td class="kanan">{{ rupiah($laporan->totalPengeluaran()) }}</td></tr>
        <tr class="tebal"><td>Laba</td><td class="kanan">{{ rupiah($laporan->laba()) }}</td></tr>
        <tr><td>Booking di periode ini</td><td class="kanan">{{ $laporan->booking->count() }} ({{ $laporan->jumlahBooking()->map(fn ($n, $s) => "$s $n")->join(', ') ?: '-' }})</td></tr>
    </table>

    <h2>Pembayaran diterima</h2>
    <table>
        <tr><th>Tanggal</th><th>Klien</th><th>Invoice</th><th>Metode</th><th class="kanan">Nominal</th></tr>
        @forelse ($laporan->pembayaran as $p)
            <tr><td>{{ tanggal($p->tanggal, 'j M Y') }}</td><td>{{ $p->booking->klien->nama }}</td><td>{{ $p->booking->nomor_invoice }}</td><td>{{ $p->metode }}</td><td class="kanan">{{ rupiah($p->nominal) }}</td></tr>
        @empty
            <tr><td colspan="5">Tidak ada.</td></tr>
        @endforelse
    </table>

    @if ($laporan->pengembalian->isNotEmpty())
        <h2>Pengembalian Dana</h2>
        <table>
            <tr><th>Tanggal</th><th>Klien</th><th>Invoice</th><th class="kanan">Nominal</th></tr>
            @foreach ($laporan->pengembalian as $p)
                <tr><td>{{ tanggal($p->tanggal, 'j M Y') }}</td><td>{{ $p->booking->klien->nama }}</td><td>{{ $p->booking->nomor_invoice }}</td><td class="kanan">{{ rupiah($p->nominal) }}</td></tr>
            @endforeach
        </table>
    @endif

    <h2>Pengeluaran</h2>
    <table>
        <tr><th>Tanggal</th><th>Kategori</th><th>Catatan</th><th class="kanan">Nominal</th></tr>
        @forelse ($laporan->pengeluaran as $p)
            <tr><td>{{ tanggal($p->tanggal, 'j M Y') }}</td><td>{{ $p->kategori->nama }}</td><td>{{ $p->catatan }}</td><td class="kanan">{{ rupiah($p->nominal) }}</td></tr>
        @empty
            <tr><td colspan="4">Tidak ada.</td></tr>
        @endforelse
    </table>

    <h2>Belum lunas (per {{ tanggal(today(), 'j M Y') }})</h2>
    <table>
        <tr><th>Tanggal acara</th><th>Klien</th><th>Invoice</th><th class="kanan">Sisa</th></tr>
        @forelse ($laporan->belumLunas() as $b)
            <tr><td>{{ tanggal($b->tanggal, 'j M Y') }}</td><td>{{ $b->klien->nama }}</td><td>{{ $b->nomor_invoice }}</td><td class="kanan">{{ rupiah($b->sisaTagihan()) }}</td></tr>
        @empty
            <tr><td colspan="4">Semua sudah lunas.</td></tr>
        @endforelse
    </table>
</body>
</html>
