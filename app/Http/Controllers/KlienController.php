<?php

namespace App\Http\Controllers;

use App\Models\Klien;
use Illuminate\Http\Request;

class KlienController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));
        $klien = Klien::query()
            ->when($cari !== '', fn ($q) => $q->where(fn ($q) => $q->where('nama', 'like', "%{$cari}%")->orWhere('no_wa', 'like', "%{$cari}%")))
            ->withCount('booking')
            ->orderBy('nama')
            ->paginate(30)
            ->withQueryString();

        return view('klien.index', compact('klien', 'cari'));
    }

    public function create()
    {
        return view('klien.form', ['klien' => new Klien]);
    }

    public function store(Request $request)
    {
        $klien = Klien::create($this->validasi($request));

        return redirect()->route('klien.show', $klien)->with('pesan', 'Klien disimpan.');
    }

    public function show(Klien $klien)
    {
        $booking = $klien->booking()->with(['layanan', 'pembayaran'])->latest('tanggal')->get();

        return view('klien.show', compact('klien', 'booking'));
    }

    public function edit(Klien $klien)
    {
        return view('klien.form', compact('klien'));
    }

    public function update(Request $request, Klien $klien)
    {
        $klien->update($this->validasi($request));

        return redirect()->route('klien.show', $klien)->with('pesan', 'Klien diperbarui.');
    }

    public function destroy(Klien $klien)
    {
        if ($klien->booking()->exists()) {
            return back()->withErrors('Klien yang punya Booking tidak bisa dihapus.');
        }
        $klien->delete();

        return redirect()->route('klien.index')->with('pesan', 'Klien dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_wa' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
