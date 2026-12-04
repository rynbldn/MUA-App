<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class BackupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-04 10:00:00');
        Storage::fake('local');
        Storage::fake('google');
        $this->aturPengaturan(['backup.backup.destination.disks' => ['local', 'google']] + $this->pengaturanDrive());
    }

    /** @return array<string, string> */
    private function pengaturanDrive(string $isi = 'contoh'): array
    {
        return [
            'filesystems.disks.google.clientId' => $isi,
            'filesystems.disks.google.clientSecret' => $isi,
            'filesystems.disks.google.refreshToken' => $isi,
            'filesystems.disks.google.folderId' => $isi,
        ];
    }

    /**
     * Ubah pengaturan seperti mengubah .env. Perintah Artisan dibangun ulang supaya
     * membaca pengaturan baru, sama seperti proses scheduler yang selalu baru.
     */
    private function aturPengaturan(array $pengaturan): void
    {
        config($pengaturan);
        $this->app->forgetScopedInstances();
        $this->app->make(Kernel::class)->setArtisan(null);
    }

    /** @return list<string> */
    private function zip(string $disk): array
    {
        return array_values(array_filter(Storage::disk($disk)->files('aplikasi-mua'), fn ($f) => str_ends_with($f, '.zip')));
    }

    public function test_backup_harian_menghasilkan_zip_di_local_dan_google(): void
    {
        $this->artisan('backup:run')->assertSuccessful();

        $this->assertSame(['aplikasi-mua/2026-12-04-10-00-00.zip'], $this->zip('local'));
        $this->assertSame(['aplikasi-mua/2026-12-04-10-00-00.zip'], $this->zip('google'));
    }

    public function test_kalau_google_gagal_zip_di_local_tetap_ada_apa_pun_urutan_tujuannya(): void
    {
        $this->aturPengaturan(['backup.backup.destination.disks' => ['google', 'local']]);
        $this->driveGagal();

        $this->artisan('backup:run');

        $this->assertSame(['aplikasi-mua/2026-12-04-10-00-00.zip'], $this->zip('local'));
    }

    public function test_kalau_pengaturan_google_kosong_backup_hanya_ke_local_tanpa_error(): void
    {
        $this->aturPengaturan($this->pengaturanDrive(''));
        $this->driveGagal();

        $this->artisan('backup:run')->doesntExpectOutputToContain('failed')->assertSuccessful();

        $this->assertSame(['aplikasi-mua/2026-12-04-10-00-00.zip'], $this->zip('local'));
    }

    public function test_tombol_buat_backup_sekarang_mengirim_ke_semua_tujuan(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('backup.store'))->assertSessionHas('pesan', 'Backup dibuat.');

        $this->assertSame(['aplikasi-mua/2026-12-04-10-00-00.zip'], $this->zip('local'));
        $this->assertSame(['aplikasi-mua/2026-12-04-10-00-00.zip'], $this->zip('google'));
    }

    /** Taruh file backup yang dibuat $hari hari lalu. */
    private function backupBerumur(string $disk, int $hari, ?string $path = null): string
    {
        $waktu = now()->subDays($hari);
        $path ??= 'aplikasi-mua/'.$waktu->format('Y-m-d-H-i-s').'.zip';
        Storage::disk($disk)->put($path, 'isi');
        touch(Storage::disk($disk)->path($path), $waktu->getTimestamp());

        return $path;
    }

    public function test_pembersihan_menghapus_backup_vps_di_atas_30_hari(): void
    {
        $lama = $this->backupBerumur('local', 31);
        $masihDisimpan = $this->backupBerumur('local', 29);
        $terbaru = $this->backupBerumur('local', 0);

        $this->artisan('backup:bersihkan')->assertSuccessful();

        Storage::disk('local')->assertMissing($lama);
        Storage::disk('local')->assertExists([$masihDisimpan, $terbaru]);
    }

    public function test_pembersihan_menghapus_backup_drive_di_atas_90_hari(): void
    {
        $lama = $this->backupBerumur('google', 91);
        $masihDisimpan = $this->backupBerumur('google', 89);
        $terbaru = $this->backupBerumur('google', 0);

        $this->artisan('backup:bersihkan')->assertSuccessful();

        Storage::disk('google')->assertMissing($lama);
        Storage::disk('google')->assertExists([$masihDisimpan, $terbaru]);
    }

    public function test_pembersihan_tidak_menghapus_backup_terbaru_walaupun_sudah_lewat_masa_simpan(): void
    {
        $lebihLama = $this->backupBerumur('local', 45);
        $terbaruLocal = $this->backupBerumur('local', 40);
        $terbaruDrive = $this->backupBerumur('google', 120);

        $this->artisan('backup:bersihkan')->assertSuccessful();

        Storage::disk('local')->assertMissing($lebihLama);
        Storage::disk('local')->assertExists($terbaruLocal);
        Storage::disk('google')->assertExists($terbaruDrive);
    }

    public function test_pembersihan_tidak_menyentuh_file_selain_zip_backup_aplikasi(): void
    {
        $this->backupBerumur('google', 0);
        $lain = [
            $this->backupBerumur('google', 200, 'aplikasi-mua/catatan.txt'),
            $this->backupBerumur('google', 200, 'foto-keluarga/2026-01-01-00-00-00.zip'),
            $this->backupBerumur('google', 200, 'arsip.zip'),
        ];

        $this->artisan('backup:bersihkan')->assertSuccessful();

        Storage::disk('google')->assertExists($lain);
    }

    public function test_pembersihan_melewati_drive_yang_belum_dipasang(): void
    {
        $this->aturPengaturan($this->pengaturanDrive(''));
        $this->driveGagal();
        $lama = $this->backupBerumur('local', 31);
        $this->backupBerumur('local', 0);

        $this->artisan('backup:bersihkan')->assertSuccessful();

        Storage::disk('local')->assertMissing($lama);
    }

    public function test_pembersihan_tetap_membersihkan_vps_kalau_drive_error(): void
    {
        $this->aturPengaturan(['backup.backup.destination.disks' => ['google', 'local']]);
        $this->driveGagal();
        $lama = $this->backupBerumur('local', 31);
        $this->backupBerumur('local', 0);

        $this->artisan('backup:bersihkan')
            ->expectsOutputToContain('Pembersihan google gagal')
            ->assertFailed();

        Storage::disk('local')->assertMissing($lama);
    }

    public function test_pembersihan_melewati_disk_tanpa_masa_simpan(): void
    {
        Storage::fake('cadangan');
        $this->aturPengaturan(['backup.backup.destination.disks' => ['local', 'cadangan']]);
        $lama = $this->backupBerumur('cadangan', 400);
        $this->backupBerumur('cadangan', 0);

        $this->artisan('backup:bersihkan')
            ->expectsOutputToContain('Masa simpan untuk disk cadangan belum diatur')
            ->assertSuccessful();

        Storage::disk('cadangan')->assertExists($lama);
    }

    public function test_jadwal_pembersihan_0130_dan_backup_0200(): void
    {
        $this->artisan('schedule:list')
            ->expectsOutputToContain('30 1 * * *  php artisan backup:bersihkan')
            ->expectsOutputToContain('0  2 * * *  php artisan backup:run')
            ->doesntExpectOutputToContain('backup:clean')
            ->assertSuccessful();
    }

    public function test_halaman_backup_menampilkan_waktu_backup_terakhir_per_tujuan(): void
    {
        $this->actingAs(User::factory()->create());
        $this->backupBerumur('local', 3);
        $this->backupBerumur('local', 0);
        $this->backupBerumur('google', 1);

        $this->get(route('backup.index'))
            ->assertOk()
            ->assertSeeInOrder(['Backup terakhir di VPS', '4 Desember 2026, 10.00'])
            ->assertSeeInOrder(['Backup terakhir di Google Drive', '3 Desember 2026, 10.00'])
            ->assertDontSee('Google Drive belum dipasang')
            ->assertDontSee('lebih dari 2 hari');
    }

    public function test_halaman_backup_memperingatkan_kalau_backup_drive_lebih_dari_2_hari(): void
    {
        $this->actingAs(User::factory()->create());
        $this->backupBerumur('local', 0);
        $this->backupBerumur('google', 3);

        $this->get(route('backup.index'))
            ->assertSeeInOrder(['Backup terakhir di Google Drive', '1 Desember 2026, 10.00'])
            ->assertSee('Backup ke Google Drive terakhir berhasil lebih dari 2 hari yang lalu');
    }

    public function test_halaman_backup_memperingatkan_kalau_drive_terpasang_tapi_belum_ada_backup(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('backup.index'))
            ->assertSeeInOrder(['Backup terakhir di Google Drive', 'belum ada'])
            ->assertSee('Belum ada backup yang masuk ke Google Drive');
    }

    public function test_halaman_backup_memberi_tahu_kalau_drive_belum_dipasang(): void
    {
        $this->actingAs(User::factory()->create());
        $this->aturPengaturan($this->pengaturanDrive(''));
        $this->driveGagal();
        $this->backupBerumur('local', 0);

        $this->get(route('backup.index'))
            ->assertOk()
            ->assertSeeInOrder(['Backup terakhir di VPS', '4 Desember 2026, 10.00'])
            ->assertSee('Google Drive belum dipasang')
            ->assertDontSee('Belum ada backup yang masuk ke Google Drive');
    }

    public function test_halaman_backup_tetap_tampil_kalau_drive_tidak_bisa_dihubungi(): void
    {
        $this->actingAs(User::factory()->create());
        $this->driveGagal();
        $this->backupBerumur('local', 0);

        $this->get(route('backup.index'))
            ->assertOk()
            ->assertSeeInOrder(['Backup terakhir di VPS', '4 Desember 2026, 10.00'])
            ->assertSee('Status Google Drive tidak bisa dibaca')
            ->assertSee('2026-12-04-10-00-00.zip');
    }

    public function test_daftar_backup_vps_dan_unduhnya_tetap_berfungsi(): void
    {
        $this->actingAs(User::factory()->create());
        $this->backupBerumur('local', 0);
        $this->backupBerumur('google', 0, 'aplikasi-mua/hanya-di-drive.zip');

        $this->get(route('backup.index'))
            ->assertSee(route('backup.unduh', '2026-12-04-10-00-00.zip'))
            ->assertDontSee('hanya-di-drive.zip');
        $this->get(route('backup.unduh', '2026-12-04-10-00-00.zip'))->assertDownload('2026-12-04-10-00-00.zip');
    }

    public function test_perintah_coba_drive_menyebut_variabel_env_yang_belum_diisi(): void
    {
        $this->aturPengaturan([
            'filesystems.disks.google.refreshToken' => '',
            'filesystems.disks.google.folderId' => null,
        ]);

        $this->artisan('backup:coba-drive')
            ->expectsOutputToContain('GOOGLE_DRIVE_REFRESH_TOKEN, GOOGLE_DRIVE_FOLDER_ID')
            ->doesntExpectOutputToContain('GOOGLE_DRIVE_CLIENT_ID')
            ->assertFailed();

        $this->assertSame([], $this->zip('local'));
    }

    public function test_perintah_coba_drive_mengirim_backup_dan_menampilkan_file_di_drive(): void
    {
        $this->artisan('backup:coba-drive')
            ->expectsOutputToContain('Berhasil. File terbaru di folder Google Drive: 2026-12-04-10-00-00.zip')
            ->assertSuccessful();

        $this->assertSame(['aplikasi-mua/2026-12-04-10-00-00.zip'], $this->zip('google'));
        $this->assertSame([], $this->zip('local'));
    }

    private function driveGagal(): void
    {
        Storage::forgetDisk('google');
        Storage::extend('google', fn () => throw new RuntimeException('Google menolak akses: invalid_grant'));
    }
}
