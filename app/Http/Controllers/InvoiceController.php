<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\PengaturanUsaha;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class InvoiceController extends Controller
{
    public function show(string $token)
    {
        return view('invoice.dokumen', $this->data($token) + ['pdf' => false]);
    }

    public function pdf(string $token)
    {
        $data = $this->data($token);

        return Pdf::loadView('invoice.dokumen', $data + ['pdf' => true])
            ->setPaper('a5')
            ->download(Str::slug($data['booking']->nomor_invoice).'.pdf');
    }

    private function data(string $token): array
    {
        $booking = Booking::query()
            ->where('token_invoice', $token)
            ->with(['klien', 'layanan', 'pembayaran', 'pengembalianDana'])
            ->firstOrFail();

        $usaha = PengaturanUsaha::sekarang();
        $logo = null;
        if ($usaha->logo && is_file($path = storage_path('app/public/'.$usaha->logo))) {
            $logo = 'data:'.mime_content_type($path).';base64,'.base64_encode(file_get_contents($path));
        }

        return compact('booking', 'usaha', 'logo');
    }
}
