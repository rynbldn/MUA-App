<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

/** Tujuan backup (disk) dan file backup di dalamnya. */
class Backup
{
    /** Folder backup di setiap disk, sama dengan nama backup di config/backup.php. */
    public const FOLDER = 'aplikasi-mua';

    /** Pengaturan disk `google` beserta nama variabel .env-nya. */
    public const PENGATURAN_GOOGLE = [
        'clientId' => 'GOOGLE_DRIVE_CLIENT_ID',
        'clientSecret' => 'GOOGLE_DRIVE_CLIENT_SECRET',
        'refreshToken' => 'GOOGLE_DRIVE_REFRESH_TOKEN',
        'folderId' => 'GOOGLE_DRIVE_FOLDER_ID',
    ];

    /** @return list<string> Nama variabel .env Google Drive yang belum diisi. */
    public static function pengaturanGoogleKosong(): array
    {
        return array_values(array_filter(
            self::PENGATURAN_GOOGLE,
            fn (string $variabel, string $kunci) => blank(config("filesystems.disks.google.{$kunci}")),
            ARRAY_FILTER_USE_BOTH,
        ));
    }

    /**
     * Disk tujuan backup dari BACKUP_DISKS. `google` dilewati kalau pengaturannya belum lengkap.
     *
     * @return list<string>
     */
    public static function tujuan(): array
    {
        return array_values(array_filter(
            array_map('trim', (array) config('backup.backup.destination.disks')),
            fn (string $disk) => $disk !== 'google' || self::pengaturanGoogleKosong() === [],
        ));
    }

    public static function driveTerpasang(): bool
    {
        return in_array('google', self::tujuan(), true);
    }

    /**
     * File zip backup di satu disk, terbaru lebih dulu.
     *
     * @return Collection<int, array{nama: string, waktu: CarbonImmutable}>
     */
    public static function file(string $disk): Collection
    {
        $penyimpanan = Storage::disk($disk);

        return collect($penyimpanan->files(self::FOLDER))
            ->filter(fn (string $f) => str_ends_with($f, '.zip'))
            ->map(fn (string $f) => [
                'nama' => basename($f),
                'waktu' => CarbonImmutable::createFromTimestamp($penyimpanan->lastModified($f), config('app.timezone')),
            ])
            ->sortByDesc('waktu')
            ->values();
    }
}
