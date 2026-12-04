@props(['status'])
@php
    $gaya = [
        'Tentatif' => 'bg-stone-100 text-stone-600',
        'Terkonfirmasi' => 'bg-sky-100 text-sky-700',
        'Selesai' => 'bg-emerald-100 text-emerald-700',
        'Batal' => 'bg-red-100 text-red-700',
    ][$status] ?? 'bg-stone-100 text-stone-600';
@endphp
<span class="shrink-0 rounded-full px-2 py-0.5 text-xs {{ $gaya }}">{{ $status }}</span>
