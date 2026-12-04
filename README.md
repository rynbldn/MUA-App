# Aplikasi MUA

Aplikasi web untuk mengelola usaha rias (MUA): Booking, Pembayaran (DP dan Pelunasan), Invoice, Pengeluaran, dan Laporan yang bisa diekspor ke Excel atau PDF. Istilah domain ada di [GLOSSARY.md](GLOSSARY.md), keputusan desain di [docs/adr/](docs/adr/).

Stack: Laravel 13 (PHP 8.3+) dan SQLite. Aset tampilan dibangun dengan `bun`.

## Menjalankan di komputer lokal

```bash
composer setup
php artisan migrate:fresh --seed
php artisan serve
```

`--seed` mengisi data contoh dan akun lokal (lihat `database/seeders/DatabaseSeeder.php`). Jangan jalankan seeder di production.

Saat mengubah tampilan, jalankan `bun run dev` (atau `bun run build` sekali).

## Test

```bash
php artisan test
```

## Akun Pemilik di server

Buat akun atau reset password:

```bash
php artisan pemilik:atur <username> --nama="Nama Pemilik"
```

## Backup

`backup:run` berjalan setiap hari pukul 02.00 lewat scheduler Laravel (butuh cron `php artisan schedule:run` setiap menit, dan `sqlite3` terpasang di server). Backup disimpan 30 hari di `storage/app/private/aplikasi-mua` dan bisa diunduh dari menu Pengaturan → Backup data.
