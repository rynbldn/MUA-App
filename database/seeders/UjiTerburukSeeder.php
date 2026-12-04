<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\KategoriPengeluaran;
use App\Models\Klien;
use App\Models\Layanan;
use App\Models\PengaturanUsaha;
use App\Models\Pengeluaran;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Data uji tampilan: nilai terpanjang/terbesar yang masih realistis atau batas validasi.
 * Hanya untuk lokal (toggle ?data=terburuk). Jangan dijalankan di production.
 */
class UjiTerburukSeeder extends Seeder
{
    public function run(): void
    {
        // Akun lokal sama dengan DatabaseSeeder supaya sesi tetap berlaku saat toggle.
        User::factory()->create(['name' => 'Raden Ajeng Kusumawardhani Prawirodirdjo', 'username' => 'demo', 'password' => 'demo12345']);

        PengaturanUsaha::sekarang()->update([
            // Mendekati batas validasi nama_usaha (100 karakter).
            'nama_usaha' => 'Sanggar Rias Pengantin Ayu Kusumawardhani Wedding Organizer dan Makeup Artist Jabodetabek',
            'no_wa' => '+62 812-3456-7890',
            'alamat' => 'Perumahan Taman Kebon Jeruk Indah Blok C-12 No. 7A, RT.008/RW.011, Kelurahan Meruya Utara, Kecamatan Kembangan, Jakarta Barat 11620 (studio di lantai 2, masuk lewat pintu samping garasi)',
            'rekening' => "BCA 5270-1234-5678 a.n. Ayu Kusumawardhani\nMandiri 123-00-0987654-3 a.n. Ayu Kusumawardhani\nBSI 7123456789 a.n. Sanggar Rias Ayu Kusumawardhani",
        ]);

        $paes = Layanan::create(['nama' => 'Paket Rias Pengantin Adat Jawa Solo Basahan lengkap: Paes Ageng, Sanggul Melati, Siraman', 'harga' => 35_000_000]);
        $keluarga = Layanan::create(['nama' => 'Rias keluarga', 'harga' => 750_000]);
        $hijab = Layanan::create(['nama' => 'Hijab do', 'harga' => 100_000]);
        $wisuda = Layanan::create(['nama' => 'Rias wisuda on location (termasuk retouch sampai sesi foto selesai)', 'harga' => 650_000]);
        $bonus = Layanan::create(['nama' => 'Bonus touch-up', 'harga' => 0]);
        Layanan::create(['nama' => 'Rias prewedding outdoor dua lokasi dengan tiga kali ganti look dan hair do', 'harga' => 4_250_000, 'aktif' => false]);

        $lighting = KategoriPengeluaran::create(['nama' => 'Sewa Peralatan Lighting dan Ring Light Studio Foto']);

        $klien = fn (string $nama, string $wa = '081234567890', array $lain = []) => Klien::create(['nama' => $nama, 'no_wa' => $wa] + $lain);
        $hari = fn (int $n) => today()->addDays($n)->toDateString();
        $buat = function (Klien $k, string $tanggal, string $mulai, string $siap, int $perjalanan, string $lokasi, array $layanan, array $lain = []) {
            $booking = Booking::create(['klien_id' => $k->id, 'tanggal' => $tanggal, 'jam_mulai' => $mulai, 'jam_siap' => $siap, 'lama_perjalanan_menit' => $perjalanan, 'lokasi' => $lokasi] + $lain);
            foreach ($layanan as [$l, $orang]) {
                $booking->layanan()->create(['layanan_id' => $l->id, 'nama_layanan' => $l->nama, 'harga' => $l->harga, 'jumlah_orang' => $orang]);
            }

            return $booking->load('layanan');
        };

        $panjang = $klien('Raden Roro Ayu Kusumaningtyas Prawirohardjo binti Raden Mas Haryo Suryokusumo Adiningrat', '+62 812-3456-7890-12', [
            'alamat' => 'Jl. Kyai Haji Zainul Arifin Gg. Masjid Al-Ikhlas No. 27B, RT.004/RW.009, Kelurahan Krukut, Kecamatan Taman Sari, Jakarta Barat',
            'catatan' => "Kulit sensitif, alergi produk berbahan alkohol & parfum.\nIbu pengantin minta foundation shade lebih terang.\n<b>Penting:</b> jangan pakai bulu mata tebal.",
        ]);
        $yo = $klien('Yo', '0812345678');
        $bali = $klien('Ni Luh Putu Ayu Saraswati Wulandari Dewi');
        $hajah = $klien('Hj. Siti Nurhaliza Rahmawati, S.Kom., M.M.');
        $cut = $klien('Cut Nyak Meutia Rahmadhani');
        $viet = $klien('Đặng Thị Ngọc Hân', '+84 912 345 678');
        $tini = $klien('Bu Tini (tetangga Bu RT)');

        $alamatPanjang = 'Gedung Serbaguna Masjid Agung Al-Azhar Kebayoran Baru, Jl. Sisingamangaraja No. 1, RT.2/RW.1, Selong, Kec. Kebayoran Baru, Kota Jakarta Selatan, DKI Jakarta 12110 (masuk lewat gerbang samping, parkir basement B2, ruang rias di lantai 3 dekat lift barang)';
        $linkMaps = 'https://maps.example.com/place/Gedung+Serbaguna+Masjid+Agung+Al-Azhar/@-6.2349,106.7990,17z/data=!3m1!4b1!4m6!3m5';

        // Hari ini: tiga Booking saling Bentrok, satu berangkat tengah malam.
        $b1 = $buat($panjang, $hari(0), '03:00', '07:30', 180, $alamatPanjang, [[$paes, 1], [$keluarga, 12], [$hijab, 8], [$wisuda, 2], [$bonus, 1]], [
            'biaya_transport' => 1_500_000, 'diskon' => 2_750_000,
            'catatan' => "Akad jam 08.00, resepsi lanjut jam 11.00 di tempat yang sama.\nTim: 3 asisten + 1 hairdo.\nBawa cadangan melati 2 ronce.",
        ]);
        $b1->pembayaran()->create(['tanggal' => $hari(-60), 'nominal' => 25_000_000, 'metode' => 'Transfer', 'catatan' => 'Transfer dari rekening ayah pengantin, Bapak Raden Mas Haryo Suryokusumo Adiningrat, via BCA']);
        $b1->pembayaran()->create(['tanggal' => $hari(-30), 'nominal' => 5_000_000, 'metode' => 'QRIS']);
        $b1->pembayaran()->create(['tanggal' => $hari(-3), 'nominal' => 1_250_000, 'metode' => 'Tunai']);
        $buat($yo, $hari(0), '05:00', '06:00', 30, $linkMaps, [[$wisuda, 1]]);
        $b3 = $buat($bali, $hari(0), '06:00', '09:00', 45, 'Rumah', [[$keluarga, 3]]);
        $b3->pembayaran()->create(['tanggal' => $hari(-5), 'nominal' => 2_250_000, 'metode' => 'Transfer']);

        // Besok: nominal sembilan digit.
        $b4 = $buat($hajah, $hari(1), '04:00', '08:00', 90, 'Hotel Mulia Senayan, Grand Ballroom', [[$paes, 4], [$keluarga, 9]]);
        $b4->pembayaran()->create(['tanggal' => $hari(0), 'nominal' => 74_125_000, 'metode' => 'Transfer']);

        // Sudah lewat dan masih Tentatif (perlu ditinjau).
        $buat($cut, $hari(-2), '13:00', '14:00', 30, 'Studio', [[$hijab, 1]]);

        // Batal dengan Pengembalian Dana.
        $b6 = $buat($viet, $hari(20), '07:00', '10:00', 60, 'Ritz-Carlton Pacific Place', [[$paes, 1]]);
        $b6->pembayaran()->create(['tanggal' => $hari(-15), 'nominal' => 17_500_000, 'metode' => 'Transfer']);
        $b6->pembayaran()->create(['tanggal' => $hari(-1), 'nominal' => 17_500_000, 'metode' => 'Transfer']);
        $b6->load(['pembayaran', 'pengembalianDana'])->batalkan('Gagal pindah jadwal');

        // Pindah Jadwal berkali-kali.
        $b7 = $buat($tini, $hari(3), '08:00', '09:00', 15, 'Rumah Bu Tini', [[$hijab, 1]]);
        $b7->pembayaran()->create(['tanggal' => $hari(-4), 'nominal' => 100_000, 'metode' => 'Tunai']);
        foreach ([5, 6, 8, 10] as $n) {
            $b7->pindahkan($hari($n), '08:00', '09:00');
        }

        // Lebih dari satu halaman (30 per halaman) Booking akan datang dan Klien.
        $depan = ['Siti', 'Dewi', 'Rina', 'Ayu', 'Putri', 'Nur', 'Lestari', 'Indah', 'Fitri', 'Wulan'];
        $belakang = ['Rahmawati', 'Kusumaningrum', 'Wijayanti', 'Handayani', 'Permatasari', 'Susanti', 'Anggraini'];
        for ($i = 0; $i < 1_284; $i++) {
            $k = $klien($depan[$i % 10].' '.$belakang[$i % 7], '0813'.str_pad((string) $i, 8, '0', STR_PAD_LEFT));
            if ($i < 40) {
                $buat($k, $hari(4 + $i), '07:00', '09:00', 60, 'Bekasi', [[$keluarga, 2]]);
            }
        }

        // Pengeluaran bulan ini, termasuk hari ini (Laporan Harian hari ini jadi rugi).
        foreach (range(1, 15) as $n) {
            Pengeluaran::create([
                'tanggal' => today()->startOfMonth()->addDays($n % today()->day)->toDateString(),
                'kategori_pengeluaran_id' => $n % 2 ? $lighting->id : 1,
                'nominal' => $n * 850_000,
                'catatan' => $n === 1 ? str_repeat('Belanja kosmetik grosir di Pasar Pagi Asemka untuk persiapan musim nikah, termasuk ', 5) : null,
                'booking_id' => $n === 2 ? $b1->id : null,
            ]);
        }
        Pengeluaran::create(['tanggal' => $hari(0), 'kategori_pengeluaran_id' => $lighting->id, 'nominal' => 12_500_000, 'catatan' => 'DP sewa lighting resepsi']);
    }
}
