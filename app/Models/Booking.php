<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Table('booking')]
#[Fillable([
    'klien_id', 'tanggal', 'jam_mulai', 'jam_siap', 'lama_perjalanan_menit',
    'lokasi', 'biaya_transport', 'diskon', 'catatan',
])]
class Booking extends Model
{
    public const TENTATIF = 'Tentatif';

    public const TERKONFIRMASI = 'Terkonfirmasi';

    public const SELESAI = 'Selesai';

    public const BATAL = 'Batal';

    public const BELUM_BAYAR = 'Belum Bayar';

    public const SUDAH_DP = 'Sudah DP';

    public const LUNAS = 'Lunas';

    public const ALASAN_BATAL = ['Dibatalkan klien', 'Gagal pindah jadwal', 'Lainnya'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'immutable_date',
            'dibatalkan_pada' => 'immutable_date',
            'lama_perjalanan_menit' => 'integer',
            'biaya_transport' => 'integer',
            'diskon' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Booking $booking) {
            $booking->nomor_invoice ??= static::nomorInvoiceBerikutnya();
            $booking->token_invoice ??= Str::random(40);
        });
    }

    /** Nomor Invoice INV/YYYY/MM/NNN, urut ulang setiap bulan pembuatan Booking. */
    public static function nomorInvoiceBerikutnya(): string
    {
        $awalan = 'INV/'.now()->format('Y/m').'/';
        $terakhir = static::query()->where('nomor_invoice', 'like', $awalan.'%')->max('nomor_invoice');
        $urut = $terakhir ? (int) Str::afterLast($terakhir, '/') + 1 : 1;

        return $awalan.str_pad((string) $urut, 3, '0', STR_PAD_LEFT);
    }

    public function klien(): BelongsTo
    {
        return $this->belongsTo(Klien::class);
    }

    public function layanan(): HasMany
    {
        return $this->hasMany(BookingLayanan::class);
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class)->orderBy('tanggal')->orderBy('id');
    }

    public function pengembalianDana(): HasMany
    {
        return $this->hasMany(PengembalianDana::class);
    }

    public function pindahJadwal(): HasMany
    {
        return $this->hasMany(PindahJadwal::class)->latest('id');
    }

    public function scopeAktif(Builder $query): void
    {
        $query->whereNull('dibatalkan_pada');
    }

    public function total(): int
    {
        $layanan = $this->layanan->sum(fn (BookingLayanan $item) => $item->subtotal());

        return max(0, $layanan + $this->biaya_transport - $this->diskon);
    }

    public function minimalDp(): int
    {
        return (int) ceil($this->total() / 2);
    }

    public function totalDibayar(): int
    {
        return (int) $this->pembayaran->sum('nominal');
    }

    public function totalDikembalikan(): int
    {
        return (int) $this->pengembalianDana->sum('nominal');
    }

    public function sisaTagihan(): int
    {
        return $this->batal() ? 0 : max(0, $this->total() - $this->totalDibayar());
    }

    public function dp(): ?Pembayaran
    {
        return $this->pembayaran->first();
    }

    public function batal(): bool
    {
        return $this->dibatalkan_pada !== null;
    }

    public function statusBayar(): string
    {
        $dibayar = $this->totalDibayar();

        return match (true) {
            $dibayar === 0 => self::BELUM_BAYAR,
            $dibayar >= $this->total() => self::LUNAS,
            default => self::SUDAH_DP,
        };
    }

    public function statusAcara(): string
    {
        return match (true) {
            $this->batal() => self::BATAL,
            $this->pembayaran->isEmpty() => self::TENTATIF,
            $this->tanggal->isBefore(today()) => self::SELESAI,
            default => self::TERKONFIRMASI,
        };
    }

    /** Booking Tentatif yang tanggal acaranya sudah lewat. */
    public function perluDitinjau(): bool
    {
        return $this->statusAcara() === self::TENTATIF && $this->tanggal->isBefore(today());
    }

    /** H-1 sebelum acara, atau hari Booking dibuat kalau H-1 sudah lewat. */
    public function jatuhTempoPelunasan(): CarbonImmutable
    {
        $hMinSatu = $this->tanggal->subDay();
        $dibuat = CarbonImmutable::parse($this->created_at ?? now())->startOfDay();

        return $hMinSatu->isBefore($dibuat) ? $dibuat : $hMinSatu;
    }

    public function jamBerangkat(): CarbonImmutable
    {
        return $this->mulaiRias()->subMinutes($this->lama_perjalanan_menit);
    }

    public function mulaiRias(): CarbonImmutable
    {
        return $this->tanggal->setTimeFromTimeString($this->jam_mulai);
    }

    public function jamSiap(): CarbonImmutable
    {
        return $this->tanggal->setTimeFromTimeString($this->jam_siap);
    }

    /** Booking aktif lain yang Waktu Sibuk-nya tumpang tindih dengan Booking ini. */
    public function bentrok(): Collection
    {
        $mulai = $this->jamBerangkat();
        $selesai = $this->jamSiap();

        return static::query()
            ->aktif()
            ->with('klien')
            ->when($this->exists, fn (Builder $q) => $q->whereKeyNot($this->getKey()))
            ->whereRaw('date(tanggal) between ? and ?', [$this->tanggal->subDay()->toDateString(), $this->tanggal->addDay()->toDateString()])
            ->get()
            ->filter(fn (Booking $lain) => $lain->jamBerangkat()->lt($selesai) && $lain->jamSiap()->gt($mulai))
            ->values();
    }

    /** Batalkan Booking: DP hangus, Pembayaran setelah DP dikembalikan lewat Pengembalian Dana. */
    public function batalkan(string $alasan, ?CarbonImmutable $tanggal = null): void
    {
        $tanggal ??= CarbonImmutable::today();
        $kelebihan = $this->totalDibayar() - ($this->dp()?->nominal ?? 0) - $this->totalDikembalikan();

        $this->forceFill(['dibatalkan_pada' => $tanggal, 'alasan_batal' => $alasan])->save();

        if ($kelebihan > 0) {
            $this->pengembalianDana()->create([
                'tanggal' => $tanggal,
                'nominal' => $kelebihan,
                'catatan' => 'Pembayaran di atas DP saat Pembatalan',
            ]);
        }
    }

    public function pindahkan(string $tanggal, string $jamMulai, string $jamSiap): void
    {
        $this->pindahJadwal()->create([
            'tanggal_lama' => $this->tanggal,
            'jam_mulai_lama' => $this->jam_mulai,
            'jam_siap_lama' => $this->jam_siap,
            'tanggal_baru' => $tanggal,
            'jam_mulai_baru' => $jamMulai,
            'jam_siap_baru' => $jamSiap,
        ]);

        $this->update(['tanggal' => $tanggal, 'jam_mulai' => $jamMulai, 'jam_siap' => $jamSiap]);
    }
}
