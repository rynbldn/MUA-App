<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\KategoriPengeluaran;
use App\Models\Klien;
use App\Models\Layanan;
use App\Models\Pengeluaran;
use App\Models\User;
use App\Support\Laporan;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AturanBookingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-04 10:00:00');
        $this->actingAs(User::factory()->create());
    }

    private function booking(array $atribut = [], int $harga = 1_000_000, int $orang = 2): Booking
    {
        $layanan = Layanan::create(['nama' => 'Rias akad', 'harga' => $harga, 'aktif' => true]);
        $booking = Booking::create($atribut + [
            'klien_id' => Klien::create(['nama' => 'Rina', 'no_wa' => '081234567890'])->id,
            'tanggal' => '2026-12-20',
            'jam_mulai' => '05:00',
            'jam_siap' => '07:00',
            'lama_perjalanan_menit' => 60,
            'lokasi' => 'Bekasi',
        ]);
        $booking->layanan()->create(['layanan_id' => $layanan->id, 'nama_layanan' => $layanan->nama, 'harga' => $harga, 'jumlah_orang' => $orang]);

        return $booking->fresh();
    }

    private function bayar(Booking $booking, int $nominal, string $tanggal = '2026-12-04')
    {
        return $this->post(route('pembayaran.store', $booking), ['nominal' => $nominal, 'tanggal' => $tanggal, 'metode' => 'Transfer']);
    }

    public function test_dp_kurang_dari_50_persen_ditolak(): void
    {
        $booking = $this->booking(); // total 2.000.000

        $this->bayar($booking, 999_999)->assertSessionHasErrors('nominal');
        $this->assertSame(Booking::TENTATIF, $booking->fresh()->statusAcara());
    }

    public function test_dp_50_persen_mengunci_tanggal(): void
    {
        $booking = $this->booking();

        $this->bayar($booking, 1_000_000)->assertSessionHasNoErrors();
        $booking = $booking->fresh();

        $this->assertSame(Booking::TERKONFIRMASI, $booking->statusAcara());
        $this->assertSame(Booking::SUDAH_DP, $booking->statusBayar());
        $this->assertSame(1_000_000, $booking->sisaTagihan());
    }

    public function test_dp_boleh_lebih_dari_50_persen_sampai_lunas(): void
    {
        $booking = $this->booking();

        $this->bayar($booking, 2_000_000)->assertSessionHasNoErrors();
        $this->assertSame(Booking::LUNAS, $booking->fresh()->statusBayar());
        $this->bayar($booking, 1)->assertSessionHasErrors('nominal');
    }

    public function test_pelunasan_jatuh_tempo_h_minus_1_atau_hari_booking_dibuat(): void
    {
        $this->assertSame('2026-12-19', $this->booking()->jatuhTempoPelunasan()->toDateString());
        $this->assertSame('2026-12-04', $this->booking(['tanggal' => '2026-12-04'])->jatuhTempoPelunasan()->toDateString());
    }

    public function test_bentrok_menghitung_waktu_perjalanan(): void
    {
        $pertama = $this->booking(['jam_mulai' => '05:00', 'jam_siap' => '07:00', 'lama_perjalanan_menit' => 0]);
        // Rias 08.00, perjalanan 90 menit: berangkat 06.30, tumpang tindih dengan 05.00–07.00.
        $kedua = $this->booking(['jam_mulai' => '08:00', 'jam_siap' => '09:00', 'lama_perjalanan_menit' => 90]);
        // Rias 10.00, perjalanan 30 menit: berangkat 09.30, tidak Bentrok.
        $ketiga = $this->booking(['tanggal' => '2026-12-20', 'jam_mulai' => '10:00', 'jam_siap' => '11:00', 'lama_perjalanan_menit' => 30]);

        $this->assertTrue($kedua->bentrok()->contains($pertama));
        $this->assertFalse($ketiga->bentrok()->contains($pertama));
    }

    public function test_booking_batal_tidak_dihitung_bentrok(): void
    {
        $pertama = $this->booking();
        $pertama->batalkan('Dibatalkan klien');

        $this->assertTrue($this->booking()->bentrok()->isEmpty());
    }

    public function test_pembatalan_dp_hangus_kelebihan_dikembalikan(): void
    {
        $booking = $this->booking();
        $this->bayar($booking, 1_200_000);
        $this->bayar($booking, 500_000);

        $this->post(route('booking.batal', $booking), ['alasan' => 'Dibatalkan klien'])->assertRedirect();
        $booking = $booking->fresh();

        $this->assertSame(Booking::BATAL, $booking->statusAcara());
        $this->assertSame(500_000, $booking->totalDikembalikan());
        $this->assertSame(0, $booking->sisaTagihan());
        $this->bayar($booking, 300_000)->assertForbidden();
    }

    public function test_pindah_jadwal_menyimpan_riwayat(): void
    {
        $booking = $this->booking();
        $this->bayar($booking, 1_000_000);

        $this->post(route('booking.pindah-jadwal', $booking), ['tanggal' => '2026-12-27', 'jam_mulai' => '06:00', 'jam_siap' => '08:00'])->assertRedirect();
        $booking = $booking->fresh();

        $this->assertSame('2026-12-27', $booking->tanggal->toDateString());
        $this->assertSame('2026-12-20', $booking->pindahJadwal->first()->tanggal_lama->toDateString());
        $this->assertSame(Booking::TERKONFIRMASI, $booking->statusAcara());
    }

    public function test_booking_lewat_tanpa_dp_perlu_ditinjau_dan_dengan_dp_selesai(): void
    {
        $tentatif = $this->booking(['tanggal' => '2026-12-01']);
        $selesai = $this->booking(['tanggal' => '2026-12-01']);
        $selesai->pembayaran()->create(['tanggal' => '2026-11-20', 'nominal' => 1_000_000, 'metode' => 'Tunai']);

        $this->assertTrue($tentatif->perluDitinjau());
        $this->assertSame(Booking::SELESAI, $selesai->fresh()->statusAcara());
    }

    public function test_laporan_menghitung_uang_saat_diterima(): void
    {
        $booking = $this->booking(); // acara Desember
        $booking->pembayaran()->create(['tanggal' => '2026-11-15', 'nominal' => 1_000_000, 'metode' => 'Transfer']);
        $booking->pembayaran()->create(['tanggal' => '2026-12-19', 'nominal' => 1_000_000, 'metode' => 'Transfer']);
        // Hari terakhir periode tetap terhitung.
        Pengeluaran::create(['tanggal' => '2026-12-31', 'kategori_pengeluaran_id' => KategoriPengeluaran::first()->id, 'nominal' => 100_000]);
        Pengeluaran::create(['tanggal' => '2026-12-10', 'kategori_pengeluaran_id' => KategoriPengeluaran::first()->id, 'nominal' => 300_000]);

        $november = new Laporan(CarbonImmutable::parse('2026-11-01'), CarbonImmutable::parse('2026-11-30'));
        $desember = new Laporan(CarbonImmutable::parse('2026-12-01'), CarbonImmutable::parse('2026-12-31'));

        $this->assertSame(1_000_000, $november->totalPemasukan());
        $this->assertSame(1_000_000, $desember->totalPemasukan());
        $this->assertSame(600_000, $desember->laba());
    }

    public function test_harga_layanan_berubah_tidak_mengubah_booking_lama(): void
    {
        $layanan = Layanan::create(['nama' => 'Rias wisuda', 'harga' => 500_000, 'aktif' => true]);

        $this->post(route('booking.store'), [
            'klien_nama' => 'Dewi', 'klien_wa' => '0812 1111 2222',
            'tanggal' => '2026-12-15', 'jam_mulai' => '09:00', 'jam_siap' => '10:00',
            'lama_perjalanan_menit' => 30, 'lokasi' => 'Kemang',
            'layanan' => [['layanan_id' => $layanan->id, 'harga' => 500_000, 'jumlah_orang' => 1]],
        ])->assertSessionHasNoErrors();

        $layanan->update(['harga' => 750_000]);

        $booking = Booking::latest('id')->first();
        $this->assertSame(500_000, $booking->total());
        $this->assertSame('Dewi', $booking->klien->nama);
        $this->assertSame('INV/2026/12/001', $booking->nomor_invoice);
    }

    public function test_invoice_bisa_dibuka_klien_tanpa_login(): void
    {
        $booking = $this->booking();
        auth()->logout();

        $this->get(route('invoice.show', $booking->token_invoice))->assertOk()->assertSee($booking->nomor_invoice);
        $this->get(route('invoice.pdf', $booking->token_invoice))->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->get(route('invoice.show', 'token-salah'))->assertNotFound();
        $this->get(route('beranda'))->assertRedirect(route('login'));
    }

    public function test_semua_halaman_utama_tampil(): void
    {
        $booking = $this->booking(['tanggal' => '2026-12-05']);
        $this->bayar($booking, 1_000_000);

        foreach ([
            route('beranda'), route('booking.index'), route('booking.create'), route('booking.show', $booking),
            route('booking.edit', $booking), route('booking.pindah-jadwal', $booking), route('booking.batal', $booking),
            route('pembayaran.create', $booking), route('klien.index'), route('klien.show', $booking->klien),
            route('layanan.index'), route('pengeluaran.index'), route('pengeluaran.create'),
            route('kategori-pengeluaran.index'), route('laporan.index'), route('laporan.index', ['jenis' => 'harian']),
            route('pengaturan.edit'), route('backup.index'),
        ] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get(route('laporan.excel'))->assertOk();
        $this->get(route('laporan.pdf'))->assertOk();
        $this->get(route('beranda'))->assertSee('Rina')->assertSee('Pelunasan jatuh tempo');

        $besok = $this->booking(['tanggal' => '2026-12-05', 'jam_mulai' => '13:00', 'jam_siap' => '14:00']);
        $besok->klien->update(['nama' => 'Sari Besok']);
        $this->get(route('beranda'))->assertSee('Sari Besok');
    }

    public function test_login_dengan_username(): void
    {
        auth()->logout();
        User::factory()->create(['username' => 'ayu', 'password' => 'rahasia123']);

        $this->post(route('login'), ['username' => 'ayu', 'password' => 'salah'])->assertSessionHasErrors('username');
        $this->post(route('login'), ['username' => 'ayu', 'password' => 'rahasia123', 'ingat' => '1'])->assertRedirect(route('beranda'));
        $this->assertAuthenticated();
    }
}
