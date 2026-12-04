<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    public function create(Booking $booking)
    {
        abort_if($booking->batal(), 403, 'Booking yang Batal tidak bisa menerima Pembayaran.');
        $booking->load(['klien', 'layanan', 'pembayaran']);

        return view('pembayaran.form', compact('booking'));
    }

    public function store(Request $request, Booking $booking)
    {
        abort_if($booking->batal(), 403, 'Booking yang Batal tidak bisa menerima Pembayaran.');
        $booking->load(['layanan', 'pembayaran']);

        $sisa = $booking->sisaTagihan();
        $minimal = $booking->pembayaran->isEmpty() ? $booking->minimalDp() : 1;

        $data = $request->validate([
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'nominal' => ['required', 'integer', "min:{$minimal}", "max:{$sisa}"],
            'metode' => ['required', Rule::in(Pembayaran::METODE)],
            'bukti' => ['nullable', 'image', 'max:5120'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'nominal.min' => $booking->pembayaran->isEmpty()
                ? 'DP minimal 50% dari total, yaitu '.rupiah($minimal).', dibayar sekaligus.'
                : 'Nominal minimal Rp1.',
            'nominal.max' => 'Nominal tidak boleh melebihi sisa tagihan '.rupiah($sisa).'.',
        ]);

        if ($request->hasFile('bukti')) {
            $data['bukti'] = $request->file('bukti')->store('bukti');
        }

        $booking->pembayaran()->create($data);

        return redirect()->route('booking.show', $booking)->with('pesan', 'Pembayaran '.rupiah($data['nominal']).' dicatat.');
    }

    public function destroy(Pembayaran $pembayaran)
    {
        $booking = $pembayaran->booking->load('pembayaran');
        abort_if($booking->batal(), 403, 'Pembayaran pada Booking yang Batal tidak bisa dihapus.');
        abort_unless($booking->pembayaran->last()->is($pembayaran), 403, 'Hanya Pembayaran terakhir yang bisa dihapus.');

        if ($pembayaran->bukti) {
            Storage::delete($pembayaran->bukti);
        }
        $pembayaran->delete();

        return redirect()->route('booking.show', $booking)->with('pesan', 'Pembayaran dihapus.');
    }

    public function bukti(Pembayaran $pembayaran)
    {
        abort_unless($pembayaran->bukti && Storage::exists($pembayaran->bukti), 404);

        return Storage::response($pembayaran->bukti);
    }
}
