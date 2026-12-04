<?php

namespace App\Http\Controllers;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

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

        return view('backup.index', compact('file'));
    }

    public function store()
    {
        $kode = Artisan::call('backup:run', ['--only-to-disk' => 'local']);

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
