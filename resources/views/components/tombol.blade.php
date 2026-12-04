@props(['warna' => 'rose'])
@php
    // Tombol sedikit mengecil saat ditekan supaya terasa responsif; dimatikan untuk pengguna yang mengurangi gerak.
    $tekan = 'transition-transform duration-150 ease-[cubic-bezier(0.23,1,0.32,1)] active:scale-[0.97] motion-reduce:transition-none motion-reduce:active:scale-100';
    $gaya = [
        'rose' => 'bg-rose-600 text-white hover:bg-rose-700 active:bg-rose-800',
        'gelap' => 'bg-stone-900 text-white hover:bg-stone-800 active:bg-stone-700',
        'putih' => 'bg-white text-stone-700 ring-1 ring-stone-200 hover:bg-stone-50 active:bg-stone-100',
        'merah' => 'bg-red-600 text-white hover:bg-red-700 active:bg-red-800',
        'hijau' => 'bg-emerald-700 text-white hover:bg-emerald-800 active:bg-emerald-900',
    ][$warna];
@endphp
@if ($attributes->has('href'))
    <a {{ $attributes->merge(['class' => "block rounded-xl px-4 py-3 text-center text-base font-semibold $gaya $tekan"]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['class' => "w-full rounded-xl px-4 py-3 text-base font-semibold $gaya $tekan"]) }}>{{ $slot }}</button>
@endif
