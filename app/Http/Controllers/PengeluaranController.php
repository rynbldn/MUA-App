<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\KategoriPengeluaran;
use App\Models\Pengeluaran;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        $bulan = CarbonImmutable::parse($request->query('bulan', now()->format('Y-m')).'-01');
        $pengeluaran = Pengeluaran::query()
            ->with(['kategori', 'booking.klien'])
            ->whereRaw('date(tanggal) between ? and ?', [$bulan->startOfMonth()->toDateString(), $bulan->endOfMonth()->toDateString()])
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->get();

        return view('pengeluaran.index', compact('pengeluaran', 'bulan'));
    }

    public function create()
    {
        return view('pengeluaran.form', ['pengeluaran' => new Pengeluaran(['tanggal' => today()])] + $this->pilihan());
    }

    public function store(Request $request)
    {
        Pengeluaran::create($this->validasi($request));

        return redirect()->route('pengeluaran.index')->with('pesan', 'Pengeluaran dicatat.');
    }

    public function edit(Pengeluaran $pengeluaran)
    {
        return view('pengeluaran.form', compact('pengeluaran') + $this->pilihan());
    }

    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $pengeluaran->update($this->validasi($request));

        return redirect()->route('pengeluaran.index', ['bulan' => $pengeluaran->tanggal->format('Y-m')])->with('pesan', 'Pengeluaran diperbarui.');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        $pengeluaran->delete();

        return redirect()->route('pengeluaran.index')->with('pesan', 'Pengeluaran dihapus.');
    }

    private function pilihan(): array
    {
        return [
            'kategori' => KategoriPengeluaran::query()->orderBy('nama')->get(),
            'daftarBooking' => Booking::query()->with('klien')
                ->whereRaw('date(tanggal) between ? and ?', [today()->subDays(60)->toDateString(), today()->addDays(60)->toDateString()])
                ->orderByDesc('tanggal')->get(),
        ];
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'tanggal' => ['required', 'date'],
            'kategori_pengeluaran_id' => ['required', 'exists:kategori_pengeluaran,id'],
            'nominal' => ['required', 'integer', 'min:1'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'booking_id' => ['nullable', 'exists:booking,id'],
        ], [], ['kategori_pengeluaran_id' => 'kategori']);
    }
}
