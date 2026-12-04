<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        return view('layanan.index', ['layanan' => Layanan::query()->orderByDesc('aktif')->orderBy('nama')->get()]);
    }

    public function create()
    {
        return view('layanan.form', ['layanan' => new Layanan(['aktif' => true])]);
    }

    public function store(Request $request)
    {
        Layanan::create($this->validasi($request));

        return redirect()->route('layanan.index')->with('pesan', 'Layanan disimpan.');
    }

    public function edit(Layanan $layanan)
    {
        return view('layanan.form', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $layanan->update($this->validasi($request));

        return redirect()->route('layanan.index')->with('pesan', 'Layanan diperbarui. Booking lama tetap memakai harga lamanya.');
    }

    public function destroy(Layanan $layanan)
    {
        $layanan->delete();

        return redirect()->route('layanan.index')->with('pesan', 'Layanan dihapus.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'integer', 'min:0'],
        ]);

        return $data + ['aktif' => $request->boolean('aktif')];
    }
}
