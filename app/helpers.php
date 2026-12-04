<?php

use Carbon\CarbonInterface;

if (! function_exists('rupiah')) {
    function rupiah(int|float|null $nominal): string
    {
        // Minus di depan "Rp" (−Rp39.125.000), bukan "Rp-39.125.000".
        return ($nominal < 0 ? '−' : '').'Rp'.number_format(abs((int) $nominal), 0, ',', '.');
    }
}

if (! function_exists('tanggal')) {
    /** Tanggal dalam bahasa Indonesia, misalnya "Jumat, 4 Desember 2026". */
    function tanggal(?CarbonInterface $waktu, string $format = 'l, j F Y'): string
    {
        return $waktu ? $waktu->locale('id')->translatedFormat($format) : '-';
    }
}

if (! function_exists('link_wa')) {
    /** Link wa.me ke nomor Indonesia (08… atau +62…), dengan pesan yang sudah terisi. */
    function link_wa(?string $nomor, string $pesan = ''): string
    {
        $angka = preg_replace('/\D/', '', (string) $nomor);
        if (str_starts_with($angka, '0')) {
            $angka = '62'.substr($angka, 1);
        }

        return 'https://wa.me/'.$angka.($pesan !== '' ? '?text='.rawurlencode($pesan) : '');
    }
}
