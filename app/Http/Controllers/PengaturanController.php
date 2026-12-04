<?php

namespace App\Http\Controllers;

use App\Models\PengaturanUsaha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    public function edit()
    {
        return view('pengaturan.edit', ['usaha' => PengaturanUsaha::sekarang()]);
    }

    public function update(Request $request)
    {
        $usaha = PengaturanUsaha::sekarang();
        $data = $request->validate([
            'nama_usaha' => ['required', 'string', 'max:100'],
            'no_wa' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'rekening' => ['nullable', 'string', 'max:1000'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            if ($usaha->logo) {
                Storage::disk('public')->delete($usaha->logo);
            }
            $data['logo'] = $request->file('logo')->store('logo', 'public');
        } else {
            unset($data['logo']);
        }

        $usaha->update($data);

        return back()->with('pesan', 'Pengaturan disimpan.');
    }
}
