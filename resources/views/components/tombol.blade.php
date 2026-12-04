@props(['warna' => 'rose'])
@php
    $gaya = [
        'rose' => 'bg-rose-600 text-white active:bg-rose-700',
        'gelap' => 'bg-stone-900 text-white active:bg-stone-700',
        'putih' => 'bg-white text-stone-700 ring-1 ring-stone-200 active:bg-stone-50',
        'merah' => 'bg-red-600 text-white active:bg-red-700',
        'hijau' => 'bg-emerald-600 text-white active:bg-emerald-700',
    ][$warna];
@endphp
@if ($attributes->has('href'))
    <a {{ $attributes->merge(['class' => "block rounded-xl px-4 py-3 text-center text-base font-semibold $gaya"]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['class' => "w-full rounded-xl px-4 py-3 text-base font-semibold $gaya"]) }}>{{ $slot }}</button>
@endif
