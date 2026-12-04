<?php

use App\Models\User;
use App\Support\Backup;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Storage;

Artisan::command('pemilik:atur {username} {--nama=Pemilik}', function (string $username) {
    $password = $this->secret('Password baru');
    if (strlen((string) $password) < 8) {
        $this->error('Password minimal 8 karakter.');

        return 1;
    }

    $user = User::query()->updateOrCreate(
        ['username' => $username],
        ['name' => $this->option('nama'), 'password' => $password],
    );

    $this->info("Akun {$user->username} siap dipakai.");
})->purpose('Buat akun Pemilik atau reset password-nya');

Artisan::command('backup:bersihkan', function () {
    $kode = 0;
    foreach (Backup::tujuan() as $disk) {
        $hari = config("backup.masa_simpan_hari.{$disk}");
        if (! is_numeric($hari)) {
            $this->warn("Masa simpan untuk disk {$disk} belum diatur di config/backup.php; disk ini dilewati.");

            continue;
        }

        try {
            Backup::file($disk)
                ->skip(1) // backup terbaru tidak pernah dihapus
                ->filter(fn (array $f) => $f['waktu']->lt(now()->subDays((int) $hari)))
                ->each(fn (array $f) => Storage::disk($disk)->delete(Backup::FOLDER.'/'.$f['nama']));
        } catch (Throwable $e) {
            report($e);
            $this->error("Pembersihan {$disk} gagal: {$e->getMessage()}");
            $kode = 1;
        }
    }

    return $kode;
})->purpose('Hapus backup lama sesuai masa simpan tiap tujuan');

Artisan::command('backup:coba-drive', function () {
    if ($kosong = Backup::pengaturanGoogleKosong()) {
        $this->error('Pengaturan Google Drive belum lengkap. Isi variabel berikut di .env: '.implode(', ', $kosong));

        return 1;
    }

    if (! Backup::driveTerpasang()) {
        $this->error('Google Drive belum menjadi tujuan backup. Isi BACKUP_DISKS=local,google di .env.');

        return 1;
    }

    $gagal = function (Throwable $e) {
        $pesan = $e->getMessage();
        $this->error('Google Drive gagal: '.$pesan);
        $this->line(match (true) {
            str_contains($pesan, 'invalid_grant') => 'Refresh token kedaluwarsa atau dicabut. Ambil refresh token baru (lihat README bagian Google Drive) dan pastikan aplikasi OAuth berstatus "In production", bukan "Testing".',
            str_contains($pesan, 'invalid_client'), str_contains($pesan, 'unauthorized_client') => 'Client ID atau client secret salah. Periksa GOOGLE_DRIVE_CLIENT_ID dan GOOGLE_DRIVE_CLIENT_SECRET di .env.',
            str_contains($pesan, '404'), str_contains($pesan, 'notFound'), str_contains($pesan, '403') => 'Akses ke folder ditolak atau folder tidak ditemukan. Pastikan GOOGLE_DRIVE_FOLDER_ID benar dan folder itu milik akun Google yang memberi refresh token.',
            default => 'Periksa pengaturan Google Drive di .env mengikuti README bagian Google Drive.',
        });

        return 1;
    };

    try {
        Storage::disk('google')->files(Backup::FOLDER);
    } catch (Throwable $e) {
        return $gagal($e);
    }

    if ($this->call('backup:run', ['--only-to-disk' => 'google', '--disable-notifications' => true]) !== 0) {
        $this->error('Backup ke Google Drive gagal. Lihat pesan di atas.');
        $this->line('Pastikan folder GOOGLE_DRIVE_FOLDER_ID milik akun Google yang memberi refresh token dan ruang Google Drive-nya masih cukup.');

        return 1;
    }

    try {
        $terbaru = Backup::file('google')->first();
    } catch (Throwable $e) {
        return $gagal($e);
    }

    if (! $terbaru) {
        $this->error('Backup terkirim, tetapi file-nya tidak terlihat di folder Google Drive. Periksa GOOGLE_DRIVE_FOLDER_ID.');

        return 1;
    }

    $this->info("Berhasil. File terbaru di folder Google Drive: {$terbaru['nama']} (".tanggal($terbaru['waktu'], 'j F Y, H.i').' WIB)');
})->purpose('Kirim satu backup percobaan ke Google Drive dan tampilkan hasilnya');

Schedule::command('backup:bersihkan')->dailyAt('01:30');
Schedule::command('backup:run')->dailyAt('02:00');
