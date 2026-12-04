<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Klien;
use App\Models\Layanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/** Temuan audit tampilan 001 yang bisa diuji lewat HTTP. */
class TampilanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-04 10:00:00');
    }

    public function test_instalasi_baru_menampilkan_nama_usaha_default_di_login(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('<title>Masuk · MUA</title>', false);
    }

    public function test_beranda_tanpa_layanan_mengarahkan_ke_daftar_layanan(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('beranda'))
            ->assertSee('Mulai dari Daftar Layanan')
            ->assertSee(route('layanan.create'));
    }

    public function test_daftar_booking_kosong_menyebut_langkah_berikutnya(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('booking.index'))
            ->assertSee('Belum ada Booking yang akan datang.');
    }

    public function test_laporan_tanpa_booking_tidak_menulis_semua_sudah_lunas(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('laporan.index'))->assertDontSee('Semua sudah lunas.');

        $layanan = Layanan::create(['nama' => 'Rias akad', 'harga' => 1_000_000, 'aktif' => true]);
        $booking = Booking::create([
            'klien_id' => Klien::create(['nama' => 'Rina', 'no_wa' => '081234567890'])->id,
            'tanggal' => '2026-12-20', 'jam_mulai' => '05:00', 'jam_siap' => '07:00',
            'lama_perjalanan_menit' => 60, 'lokasi' => 'Bekasi',
        ]);
        $booking->layanan()->create(['layanan_id' => $layanan->id, 'nama_layanan' => 'Rias akad', 'harga' => 1_000_000, 'jumlah_orang' => 1]);
        $booking->pembayaran()->create(['tanggal' => '2026-12-04', 'nominal' => 1_000_000, 'metode' => 'Transfer']);

        $this->get(route('laporan.index'))->assertSee('Semua sudah lunas.');
    }

    public function test_pagination_menampilkan_halaman_dari_total(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (range(1, 31) as $i) {
            Klien::create(['nama' => "Klien $i", 'no_wa' => '0812'.$i]);
        }

        $this->get(route('klien.index'))->assertSee('Halaman 1 dari 2');
    }

    public function test_rupiah_negatif_memakai_minus_di_depan(): void
    {
        $this->assertSame('−Rp39.125.000', rupiah(-39_125_000));
        $this->assertSame('Rp1.600.000', rupiah(1_600_000));
    }

    public function test_daftar_klien_menampilkan_jumlah_total(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (range(1, 1_291) as $i) {
            Klien::create(['nama' => "Klien $i", 'no_wa' => '0812'.$i]);
        }

        $this->get(route('klien.index'))->assertSee('1.291 Klien');
    }
}
