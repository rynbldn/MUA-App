<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Klien;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $tampil = $request->query('tampil', 'akan-datang');

        $booking = Booking::query()
            ->with(['klien', 'layanan', 'pembayaran'])
            ->when($tampil === 'akan-datang', fn ($q) => $q->aktif()->whereDate('tanggal', '>=', today())->orderBy('tanggal')->orderBy('jam_mulai'))
            ->when($tampil === 'lewat', fn ($q) => $q->aktif()->whereDate('tanggal', '<', today())->orderByDesc('tanggal'))
            ->when($tampil === 'batal', fn ($q) => $q->whereNotNull('dibatalkan_pada')->orderByDesc('tanggal'))
            ->paginate(30)
            ->withQueryString();

        return view('booking.index', compact('booking', 'tampil'));
    }

    public function create(Request $request)
    {
        return view('booking.form', [
            'booking' => new Booking(['klien_id' => $request->integer('klien_id') ?: null, 'tanggal' => $request->query('tanggal')]),
            'daftarKlien' => Klien::query()->orderBy('nama')->get(['id', 'nama', 'no_wa']),
            'daftarLayanan' => Layanan::query()->where('aktif', true)->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request, new Booking);

        $booking = DB::transaction(function () use ($data) {
            $klienId = $data['klien_id'] ?? Klien::create(['nama' => $data['klien_nama'], 'no_wa' => $data['klien_wa']])->id;
            $booking = Booking::create(['klien_id' => $klienId] + $data);
            $this->simpanLayanan($booking, $data['layanan']);

            return $booking;
        });

        return $this->keDetail($booking, 'Booking disimpan dengan Invoice '.$booking->nomor_invoice.'.');
    }

    public function show(Booking $booking)
    {
        $booking->load(['klien', 'layanan', 'pembayaran', 'pengembalianDana', 'pindahJadwal']);

        return view('booking.show', [
            'booking' => $booking,
            'bentrok' => $booking->batal() ? collect() : $booking->bentrok(),
        ]);
    }

    public function edit(Booking $booking)
    {
        abort_if($booking->batal(), 403, 'Booking yang Batal tidak bisa diubah.');
        $booking->load('layanan');

        return view('booking.form', [
            'booking' => $booking,
            'daftarKlien' => Klien::query()->orderBy('nama')->get(['id', 'nama', 'no_wa']),
            'daftarLayanan' => Layanan::query()->where('aktif', true)->orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Booking $booking)
    {
        abort_if($booking->batal(), 403, 'Booking yang Batal tidak bisa diubah.');
        $data = $this->validasi($request, $booking);

        DB::transaction(function () use ($booking, $data) {
            $booking->update(collect($data)->only(['klien_id', 'lama_perjalanan_menit', 'lokasi', 'biaya_transport', 'diskon', 'catatan'])->all());
            $booking->layanan()->delete();
            $this->simpanLayanan($booking, $data['layanan']);
        });

        return $this->keDetail($booking, 'Booking diperbarui.');
    }

    public function destroy(Booking $booking)
    {
        if ($booking->pembayaran()->exists()) {
            return back()->withErrors('Booking yang sudah ada Pembayaran tidak bisa dihapus. Gunakan Pembatalan.');
        }
        $booking->delete();

        return redirect()->route('booking.index')->with('pesan', 'Booking dihapus.');
    }

    public function pindahJadwalForm(Booking $booking)
    {
        abort_if($booking->batal(), 403, 'Booking yang Batal tidak bisa dipindah.');

        return view('booking.pindah-jadwal', ['booking' => $booking->load('klien')]);
    }

    public function pindahJadwal(Request $request, Booking $booking)
    {
        abort_if($booking->batal(), 403, 'Booking yang Batal tidak bisa dipindah.');
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_siap' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ]);

        $booking->pindahkan($data['tanggal'], $data['jam_mulai'], $data['jam_siap']);

        return $this->keDetail($booking, 'Jadwal dipindah ke '.tanggal($booking->tanggal).'.');
    }

    public function batalForm(Booking $booking)
    {
        abort_if($booking->batal(), 403, 'Booking ini sudah Batal.');

        return view('booking.batal', ['booking' => $booking->load(['klien', 'layanan', 'pembayaran', 'pengembalianDana'])]);
    }

    public function batal(Request $request, Booking $booking)
    {
        abort_if($booking->batal(), 403, 'Booking ini sudah Batal.');
        $data = $request->validate(['alasan' => ['required', Rule::in(Booking::ALASAN_BATAL)]]);

        $booking->load(['layanan', 'pembayaran', 'pengembalianDana'])->batalkan($data['alasan']);

        return redirect()->route('booking.show', $booking)->with('pesan', 'Booking dibatalkan.');
    }

    private function validasi(Request $request, Booking $booking): array
    {
        $baru = ! $booking->exists;

        $data = $request->validate([
            'klien_id' => ['nullable', 'exists:klien,id'],
            'klien_nama' => ['required_without:klien_id', 'nullable', 'string', 'max:100'],
            'klien_wa' => ['required_without:klien_id', 'nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'tanggal' => [Rule::requiredIf($baru), 'date'],
            'jam_mulai' => [Rule::requiredIf($baru), 'date_format:H:i'],
            'jam_siap' => [Rule::requiredIf($baru), 'date_format:H:i', 'after:jam_mulai'],
            'lama_perjalanan_menit' => ['required', 'integer', 'min:0', 'max:720'],
            'lokasi' => ['required', 'string', 'max:500'],
            'biaya_transport' => ['nullable', 'integer', 'min:0'],
            'diskon' => ['nullable', 'integer', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:2000'],
            'layanan' => ['required', 'array', 'min:1'],
            'layanan.*.layanan_id' => ['required', 'exists:layanan,id'],
            'layanan.*.harga' => ['required', 'integer', 'min:0'],
            'layanan.*.jumlah_orang' => ['required', 'integer', 'min:1', 'max:100'],
        ], [], [
            'klien_nama' => 'nama Klien',
            'klien_wa' => 'nomor WA Klien',
            'layanan' => 'Layanan',
            'layanan.*.layanan_id' => 'Layanan',
            'layanan.*.harga' => 'harga Layanan',
            'layanan.*.jumlah_orang' => 'jumlah orang',
        ]);

        $data['biaya_transport'] = (int) ($data['biaya_transport'] ?? 0);
        $data['diskon'] = (int) ($data['diskon'] ?? 0);

        $total = collect($data['layanan'])->sum(fn ($i) => $i['harga'] * $i['jumlah_orang']) + $data['biaya_transport'] - $data['diskon'];
        $dibayar = $booking->exists ? $booking->totalDibayar() : 0;
        if ($total < max(0, $dibayar)) {
            back()->withErrors('Total baru tidak boleh lebih kecil dari yang sudah dibayar ('.rupiah($dibayar).').')->withInput()->throwResponse();
        }

        return $data;
    }

    private function simpanLayanan(Booking $booking, array $daftar): void
    {
        $nama = Layanan::query()->whereKey(collect($daftar)->pluck('layanan_id'))->pluck('nama', 'id');

        foreach ($daftar as $item) {
            $booking->layanan()->create([
                'layanan_id' => $item['layanan_id'],
                'nama_layanan' => $nama[$item['layanan_id']],
                'harga' => $item['harga'],
                'jumlah_orang' => $item['jumlah_orang'],
            ]);
        }
    }

    private function keDetail(Booking $booking, string $pesan)
    {
        // Peringatan Bentrok ditampilkan di halaman detail Booking.
        return redirect()->route('booking.show', $booking)->with('pesan', $pesan);
    }
}
