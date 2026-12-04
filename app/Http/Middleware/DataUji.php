<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

/**
 * Khusus lokal: tukar database ke data uji lewat ?data=demo|terburuk|kosong (diingat di sesi).
 * Sesi tetap di database utama. Buat file uji-nya dulu, misalnya:
 * touch database/uji-terburuk.sqlite && DB_DATABASE="$PWD/database/uji-terburuk.sqlite" php artisan migrate:fresh --seed --seeder=UjiTerburukSeeder
 * (sama untuk uji-kosong.sqlite dengan UjiKosongSeeder).
 */
class DataUji
{
    public const PILIHAN = ['demo' => 'Demo', 'terburuk' => 'Terburuk', 'kosong' => 'Kosong'];

    public function handle(Request $request, Closure $next): Response
    {
        if (! app()->isLocal()) {
            return $next($request);
        }

        if (array_key_exists((string) $request->query('data'), self::PILIHAN)) {
            $request->session()->put('data_uji', $request->query('data'));
        }

        $file = database_path('uji-'.$request->session()->get('data_uji', 'demo').'.sqlite');
        if ($request->session()->get('data_uji', 'demo') !== 'demo' && file_exists($file)) {
            config(['database.connections.uji' => ['database' => $file] + config('database.connections.sqlite')]);
            DB::setDefaultConnection('uji');
        }

        return $next($request);
    }
}
