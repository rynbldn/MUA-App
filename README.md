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

`backup:run` berjalan setiap hari pukul 02.00 WIB lewat scheduler Laravel (butuh cron `php artisan schedule:run` setiap menit, dan `sqlite3` terpasang di server). Backup disimpan di VPS (`storage/app/private/aplikasi-mua`) dan, kalau sudah dipasang, juga di satu folder Google Drive. Backup VPS bisa diunduh dari menu Pengaturan → Backup data. Halaman itu juga menampilkan kapan backup terakhir masuk ke VPS dan ke Google Drive.

Pukul 01.30 WIB, `backup:bersihkan` menghapus backup lama sesuai masa simpan tiap tujuan: VPS 30 hari (`BACKUP_MASA_SIMPAN_LOCAL`), Google Drive 90 hari (`BACKUP_MASA_SIMPAN_GOOGLE`). Backup terbaru di tiap tujuan tidak pernah dihapus, dan hanya file `.zip` di folder `aplikasi-mua` yang disentuh.

Kalau pengiriman ke Google Drive gagal, backup di VPS tetap dibuat. Kalau pengaturan Google Drive di `.env` kosong, backup hanya ke VPS.

### Memasang Google Drive

Backup dikirim ke Google Drive lewat OAuth client milik pengelola aplikasi dan refresh token dari akun Google keluarga yang memiliki folder tujuan. Service account tidak dipakai, karena service account tidak punya kuota penyimpanan di My Drive akun Gmail biasa, jadi upload-nya akan ditolak.

1. **Buat project dan aktifkan Drive API.** Buka [Google Cloud Console](https://console.cloud.google.com/), buat project baru (misalnya "Backup Aplikasi MUA"), lalu di APIs & Services → Library aktifkan **Google Drive API**.
2. **Atur OAuth consent screen.** Di Google Auth Platform (APIs & Services → OAuth consent screen), pilih jenis pengguna **External** dan isi nama aplikasi serta email kontak.
3. **Jadikan aplikasi "In production".** Di bagian Audience, klik **Publish app**. Ini wajib: aplikasi berstatus "Testing" membuat refresh token kedaluwarsa setelah 7 hari, dan backup ke Drive akan diam-diam berhenti. Aplikasi tidak perlu diverifikasi Google karena hanya dipakai keluarga sendiri.
4. **Buat OAuth client.** Di Clients (Credentials), buat OAuth client ID jenis **Web application**, dengan Authorized redirect URI `https://developers.google.com/oauthplayground`. Catat client ID dan client secret.
5. **Ambil refresh token dari akun Google keluarga.**
   1. Buka [OAuth 2.0 Playground](https://developers.google.com/oauthplayground). Klik ikon gerigi, centang **Use your own OAuth credentials**, lalu isi client ID dan client secret tadi.
   2. Di kolom scope, isi `https://www.googleapis.com/auth/drive`, lalu klik **Authorize APIs**.
   3. Masuk dengan akun Google keluarga. Karena aplikasi belum diverifikasi, Google menampilkan peringatan: pilih Advanced → lanjutkan ke aplikasi.
   4. Klik **Exchange authorization code for tokens**, lalu salin **Refresh token**.
6. **Buat folder tujuan.** Di Google Drive akun keluarga, buat folder (misalnya "Backup Aplikasi MUA") dan jangan bagikan ke orang lain, karena isi backup memuat data pribadi Klien. Buka folder itu; ID folder adalah bagian terakhir URL `https://drive.google.com/drive/folders/<ID-folder>`.
7. **Isi `.env` di server.**

   ```dotenv
   BACKUP_DISKS=local,google
   GOOGLE_DRIVE_CLIENT_ID=...
   GOOGLE_DRIVE_CLIENT_SECRET=...
   GOOGLE_DRIVE_REFRESH_TOKEN=...
   GOOGLE_DRIVE_FOLDER_ID=...
   ```

   Kredensial ini hanya boleh ada di `.env` server, jangan pernah masuk repo (repo ini publik). Kalau memakai config cache, jalankan `php artisan config:cache` lagi.
8. **Coba kirim backup.**

   ```bash
   php artisan backup:coba-drive
   ```

   Kalau berhasil, perintah ini menampilkan nama file dan waktu backup yang terlihat di folder Google Drive. Kalau gagal, perintah ini menyebut variabel `.env` yang belum diisi atau langkah perbaikannya (misalnya ambil refresh token baru).

Kalau refresh token perlu diganti (misalnya aksesnya dicabut dari pengaturan akun Google), ulangi langkah 5, perbarui `GOOGLE_DRIVE_REFRESH_TOKEN`, lalu jalankan `php artisan backup:coba-drive` lagi.
