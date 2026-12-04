@props(['status'])
@php
    $gaya = [
        'Lunas' => 'bg-emerald-100 text-emerald-700',
        'Sudah DP' => 'bg-amber-100 text-amber-700',
        'Belum Bayar' => 'bg-stone-100 text-stone-600',
    ][$status] ?? 'bg-stone-100 text-stone-600';
@endphp
<span class="shrink-0 rounded-full px-2 py-0.5 text-xs {{ $gaya }}">{{ $status }}</span>
