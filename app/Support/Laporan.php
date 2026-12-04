<?php

namespace App\Support;

use App\Models\Booking;
use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use App\Models\PengembalianDana;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/** Laporan keuangan suatu periode. Uang dihitung menurut tanggal diterima atau dikeluarkan (ADR 0002). */
class Laporan
{
    public readonly Collection $pembayaran;

    public readonly Collection $pengembalian;

    public readonly Collection $pengeluaran;

    public readonly Collection $booking;

    public function __construct(
        public readonly CarbonImmutable $dari,
        public readonly CarbonImmutable $sampai,
        public readonly string $jenis = 'rentang',
    ) {
        $rentang = [$dari->toDateString(), $sampai->toDateString()];

        $this->pembayaran = Pembayaran::query()->with('booking.klien')->whereRaw('date(tanggal) between ? and ?', $rentang)->orderBy('tanggal')->get();
        $this->pengembalian = PengembalianDana::query()->with('booking.klien')->whereRaw('date(tanggal) between ? and ?', $rentang)->orderBy('tanggal')->get();
        $this->pengeluaran = Pengeluaran::query()->with(['kategori', 'booking.klien'])->whereRaw('date(tanggal) between ? and ?', $rentang)->orderBy('tanggal')->get();
        $this->booking = Booking::query()->with(['klien', 'layanan', 'pembayaran'])->whereRaw('date(tanggal) between ? and ?', $rentang)->orderBy('tanggal')->get();
    }

    public static function dariRequest(Request $request): self
    {
        $jenis = $request->query('jenis', 'bulanan');
        $acuan = CarbonImmutable::parse($request->query('tanggal', today()->toDateString()));

        return match ($jenis) {
            'harian' => new self($acuan->startOfDay(), $acuan->startOfDay(), $jenis),
            'mingguan' => new self($acuan->startOfWeek(), $acuan->endOfWeek()->startOfDay(), $jenis),
            'rentang' => new self(
                CarbonImmutable::parse($request->query('dari', today()->startOfMonth()->toDateString())),
                CarbonImmutable::parse($request->query('sampai', today()->toDateString())),
                $jenis,
            ),
            default => new self($acuan->startOfMonth(), $acuan->endOfMonth()->startOfDay(), 'bulanan'),
        };
    }

    public function judul(): string
    {
        return match ($this->jenis) {
            'harian' => tanggal($this->dari),
            'bulanan' => tanggal($this->dari, 'F Y'),
            default => tanggal($this->dari, 'j M Y').' – '.tanggal($this->sampai, 'j M Y'),
        };
    }

    public function totalPemasukan(): int
    {
        return (int) $this->pembayaran->sum('nominal');
    }

    public function totalPengembalian(): int
    {
        return (int) $this->pengembalian->sum('nominal');
    }

    public function totalPengeluaran(): int
    {
        return (int) $this->pengeluaran->sum('nominal');
    }

    public function laba(): int
    {
        return $this->totalPemasukan() - $this->totalPengembalian() - $this->totalPengeluaran();
    }

    /** Jumlah Booking yang acaranya jatuh di periode ini, per Status Acara. */
    public function jumlahBooking(): Collection
    {
        return $this->booking->countBy(fn (Booking $b) => $b->statusAcara());
    }

    public function pengeluaranPerKategori(): Collection
    {
        return $this->pengeluaran->groupBy(fn ($p) => $p->kategori->nama)->map->sum('nominal')->sortDesc();
    }

    /** Semua Booking aktif yang masih punya sisa tagihan, per hari ini. */
    public function belumLunas(): Collection
    {
        return Booking::query()->aktif()->with(['klien', 'layanan', 'pembayaran'])->orderBy('tanggal')->get()
            ->filter(fn (Booking $b) => $b->sisaTagihan() > 0)
            ->values();
    }
}
