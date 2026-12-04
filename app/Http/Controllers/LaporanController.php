<?php

namespace App\Http\Controllers;

use App\Support\Laporan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        return view('laporan.index', ['laporan' => Laporan::dariRequest($request)]);
    }

    public function pdf(Request $request)
    {
        $laporan = Laporan::dariRequest($request);

        return Pdf::loadView('laporan.pdf', compact('laporan'))
            ->setPaper('a4')
            ->download($this->namaFile($laporan).'.pdf');
    }

    public function excel(Request $request)
    {
        $laporan = Laporan::dariRequest($request);
        $buku = new Spreadsheet;

        $this->lembar($buku->getActiveSheet(), 'Ringkasan', ['Keterangan', 'Nominal (Rp)'], [
            ['Periode', $laporan->judul()],
            ['Pemasukan (Pembayaran diterima)', $laporan->totalPemasukan()],
            ['Pengembalian Dana', $laporan->totalPengembalian()],
            ['Pengeluaran', $laporan->totalPengeluaran()],
            ['Laba', $laporan->laba()],
            [],
            ['Booking di periode ini', $laporan->booking->count()],
            ...$laporan->jumlahBooking()->map(fn ($n, $status) => ['  '.$status, $n])->values(),
            [],
            ['Pengeluaran per kategori', ''],
            ...$laporan->pengeluaranPerKategori()->map(fn ($n, $kategori) => ['  '.$kategori, $n])->values(),
        ]);

        $this->lembar($buku->createSheet(), 'Pembayaran', ['Tanggal', 'Klien', 'Invoice', 'Metode', 'Nominal (Rp)', 'Catatan'],
            $laporan->pembayaran->map(fn ($p) => [$p->tanggal->format('Y-m-d'), $p->booking->klien->nama, $p->booking->nomor_invoice, $p->metode, $p->nominal, $p->catatan]));

        $this->lembar($buku->createSheet(), 'Pengembalian Dana', ['Tanggal', 'Klien', 'Invoice', 'Nominal (Rp)', 'Catatan'],
            $laporan->pengembalian->map(fn ($p) => [$p->tanggal->format('Y-m-d'), $p->booking->klien->nama, $p->booking->nomor_invoice, $p->nominal, $p->catatan]));

        $this->lembar($buku->createSheet(), 'Pengeluaran', ['Tanggal', 'Kategori', 'Nominal (Rp)', 'Catatan', 'Booking'],
            $laporan->pengeluaran->map(fn ($p) => [$p->tanggal->format('Y-m-d'), $p->kategori->nama, $p->nominal, $p->catatan, $p->booking?->klien->nama]));

        $this->lembar($buku->createSheet(), 'Booking', ['Tanggal acara', 'Klien', 'Invoice', 'Status Acara', 'Status Bayar', 'Total (Rp)', 'Dibayar (Rp)', 'Sisa (Rp)'],
            $laporan->booking->map(fn ($b) => [$b->tanggal->format('Y-m-d'), $b->klien->nama, $b->nomor_invoice, $b->statusAcara(), $b->batal() ? '-' : $b->statusBayar(), $b->total(), $b->totalDibayar(), $b->sisaTagihan()]));

        $this->lembar($buku->createSheet(), 'Belum Lunas', ['Tanggal acara', 'Klien', 'Invoice', 'Jatuh tempo', 'Sisa (Rp)'],
            $laporan->belumLunas()->map(fn ($b) => [$b->tanggal->format('Y-m-d'), $b->klien->nama, $b->nomor_invoice, $b->pembayaran->isEmpty() ? 'Belum DP' : $b->jatuhTempoPelunasan()->format('Y-m-d'), $b->sisaTagihan()]));

        $buku->setActiveSheetIndex(0);

        return response()->streamDownload(fn () => (new Xlsx($buku))->save('php://output'), $this->namaFile($laporan).'.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function lembar($sheet, string $judul, array $kepala, iterable $baris): void
    {
        $sheet->setTitle($judul);
        $sheet->fromArray([$kepala, ...collect($baris)->map(fn ($b) => array_values((array) $b))->all()]);
        $sheet->getStyle('1:1')->getFont()->setBold(true);
        foreach (range('A', chr(ord('A') + count($kepala) - 1)) as $kolom) {
            $sheet->getColumnDimension($kolom)->setAutoSize(true);
        }
    }

    private function namaFile(Laporan $laporan): string
    {
        return 'laporan-'.Str::slug($laporan->dari->toDateString().'-'.$laporan->sampai->toDateString());
    }
}
