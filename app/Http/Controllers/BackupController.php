<?php

namespace App\Http\Controllers;

use App\Support\Backup;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Throwable;

class BackupController extends Controller
{
    private const FOLDER = 'aplikasi-mua';

    public function index()
    {
        $file = collect(Storage::disk('local')->files(self::FOLDER))
            ->filter(fn (string $f) => str_ends_with($f, '.zip'))
            ->map(fn (string $f) => [
                'nama' => basename($f),
                'ukuran' => Storage::disk('local')->size($f),
                'waktu' => CarbonImmutable::createFromTimestamp(Storage::disk('local')->lastModified($f), config('app.timezone')),
            ])
            ->sortByDesc('waktu')
            ->values();

        $terakhirVps = $file->first()['waktu'] ?? null;
        $driveTerpasang = Backup::driveTerpasang();
        $driveTerbaca = true;
        $terakhirDrive = null;
        if ($driveTerpasang) {
            try {
                $terakhirDrive = Backup::file('google')->first()['waktu'] ?? null;
            } catch (Throwable $e) {
                report($e);
                $driveTerbaca = false;
            }
        }

        return view('backup.index', compact('file', 'terakhirVps', 'driveTerpasang', 'driveTerbaca', 'terakhirDrive'));
    }

    public function store()
    {
        $kode = Artisan::call('backup:run');

        return back()->with($kode === 0 ? 'pesan' : 'peringatan', $kode === 0 ? 'Backup dibuat.' : 'Backup gagal: '.trim(Artisan::output()));
    }

    public function unduh(string $nama)
    {
        abort_unless(preg_match('/^[\w\-]+\.zip$/', $nama), 404);
        $path = self::FOLDER.'/'.$nama;
        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path);
    }
}
