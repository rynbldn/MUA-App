<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Support\Laporan;
use Carbon\CarbonImmutable;

class BerandaController extends Controller
{
    public function __invoke()
    {
        $hariIni = CarbonImmutable::today();
        $besok = $hariIni->addDay();
        $bulanIni = new Laporan($hariIni->startOfMonth(), $hariIni->endOfMonth()->startOfDay(), 'bulanan');

        $jadwal = Booking::query()->aktif()->with(['klien', 'layanan', 'pembayaran'])
            ->whereRaw('date(tanggal) between ? and ?', [$hariIni->toDateString(), $besok->toDateString()])
            ->orderBy('tanggal')->orderBy('jam_mulai')->get()
            ->groupBy(fn (Booking $b) => $b->tanggal->isSameDay($hariIni) ? 'Hari ini' : 'Besok');

        $aktif = Booking::query()->aktif()->with(['klien', 'layanan', 'pembayaran'])->orderBy('tanggal')->get();

        $pelunasan = $aktif
            ->filter(fn (Booking $b) => $b->statusBayar() === Booking::SUDAH_DP && $b->jatuhTempoPelunasan()->lte($besok))
            ->sortBy(fn (Booking $b) => $b->jatuhTempoPelunasan())
            ->values();

        $ditinjau = $aktif->filter(fn (Booking $b) => $b->perluDitinjau())->values();

        return view('beranda', compact('hariIni', 'bulanIni', 'jadwal', 'pelunasan', 'ditinjau'));
    }
}
