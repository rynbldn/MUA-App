<?php

namespace App\Http\Controllers;

use App\Models\KategoriPengeluaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriPengeluaranController extends Controller
{
    public function index()
    {
        return view('kategori.index', ['kategori' => KategoriPengeluaran::query()->withCount('pengeluaran')->orderBy('nama')->get()]);
    }

    public function store(Request $request)
    {
        KategoriPengeluaran::create($request->validate(['nama' => ['required', 'string', 'max:50', 'unique:kategori_pengeluaran,nama']]));

        return back()->with('pesan', 'Kategori ditambahkan.');
    }

    public function update(Request $request, KategoriPengeluaran $kategori)
    {
        $kategori->update($request->validate(['nama' => ['required', 'string', 'max:50', Rule::unique('kategori_pengeluaran', 'nama')->ignore($kategori)]]));

        return back()->with('pesan', 'Kategori diubah.');
    }

    public function destroy(KategoriPengeluaran $kategori)
    {
        if ($kategori->pengeluaran()->exists()) {
            return back()->withErrors('Kategori yang sudah dipakai tidak bisa dihapus.');
        }
        $kategori->delete();

        return back()->with('pesan', 'Kategori dihapus.');
    }
}
