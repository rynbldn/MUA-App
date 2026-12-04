<?php

namespace App\Providers;

use App\Support\Backup;
use Google\Client;
use Google\Service\Drive;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use League\Flysystem\Filesystem;
use Masbug\Flysystem\GoogleDriveAdapter;
use RuntimeException;
use Spatie\Backup\Config\Config;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Tujuan backup: BACKUP_DISKS, tanpa `google` kalau pengaturan Google Drive belum diisi.
        $this->app->scoped(Config::class, function (): Config {
            $config = config('backup');
            $config['backup']['destination']['disks'] = Backup::tujuan();

            return Config::fromArray($config);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Storage::extend('google', function ($app, array $config) {
            $client = new Client;
            $client->setClientId($config['clientId']);
            $client->setClientSecret($config['clientSecret']);
            $token = $client->fetchAccessTokenWithRefreshToken($config['refreshToken']);
            if (isset($token['error'])) {
                throw new RuntimeException('Google menolak akses: '.$token['error'].' '.($token['error_description'] ?? ''));
            }

            $adapter = new GoogleDriveAdapter(new Drive($client), '/', ['sharedFolderId' => $config['folderId']]);

            return new FilesystemAdapter(new Filesystem($adapter), $adapter, $config);
        });
    }
}
