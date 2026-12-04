<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Klien;
use App\Models\Layanan;
use App\Models\PengaturanUsaha;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Data contoh untuk mencoba aplikasi di komputer lokal. Jangan dijalankan di production. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun lokal untuk mencoba: username "demo", password "demo12345".
        User::factory()->create(['name' => 'Ayu', 'username' => 'demo', 'password' => 'demo12345']);

        PengaturanUsaha::sekarang()->update([
            'nama_usaha' => 'Ayu MUA',
            'no_wa' => '081234567890',
            'rekening' => "BCA 1234567890\na.n. Ayu Lestari",
        ]);

        $akad = Layanan::create(['nama' => 'Rias akad', 'harga' => 2_500_000]);
        $keluarga = Layanan::create(['nama' => 'Rias keluarga', 'harga' => 350_000]);
        $wisuda = Layanan::create(['nama' => 'Rias wisuda', 'harga' => 450_000]);
        Layanan::create(['nama' => 'Hijab do', 'harga' => 100_000]);

        $buat = function (string $klien, string $tanggal, string $mulai, string $siap, int $perjalanan, string $lokasi, array $layanan, array $bayar = []) {
            $booking = Booking::create([
                'klien_id' => Klien::create(['nama' => $klien, 'no_wa' => '0812'.random_int(10000000, 99999999)])->id,
                'tanggal' => $tanggal, 'jam_mulai' => $mulai, 'jam_siap' => $siap,
                'lama_perjalanan_menit' => $perjalanan, 'lokasi' => $lokasi,
            ]);
            foreach ($layanan as [$l, $orang]) {
                $booking->layanan()->create(['layanan_id' => $l->id, 'nama_layanan' => $l->nama, 'harga' => $l->harga, 'jumlah_orang' => $orang]);
            }
            foreach ($bayar as [$tgl, $nominal]) {
                $booking->pembayaran()->create(['tanggal' => $tgl, 'nominal' => $nominal, 'metode' => 'Transfer']);
            }
        };

        $hari = fn (int $n) => today()->addDays($n)->toDateString();

        $buat('Rina Kartika', $hari(0), '04:30', '07:00', 60, 'Gedung Serbaguna, Bekasi', [[$akad, 1], [$keluarga, 2]], [[$hari(-20), 1_600_000], [$hari(-1), 1_600_000]]);
        $buat('Dewi Lestari', $hari(0), '10:00', '11:00', 45, 'Jl. Kemang Raya 12, Jakarta Selatan', [[$wisuda, 2]], [[$hari(-10), 450_000]]);
        $buat('Sari Wulandari', $hari(1), '07:00', '09:00', 60, 'Perum Griya Asri B4, Depok', [[$akad, 1]], [[$hari(-30), 1_250_000]]);
        $buat('Maya Putri', $hari(-2), '13:00', '14:00', 30, 'Studio Foto Senja, Jakarta Timur', [[$wisuda, 1]]);
        $buat('Lina Marlina', $hari(9), '05:00', '07:30', 90, 'Masjid Raya, Bogor', [[$akad, 1], [$keluarga, 4]]);
    }
}
