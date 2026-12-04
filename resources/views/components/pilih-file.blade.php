{{-- Pengganti tampilan input file bawaan browser (teksnya berbahasa Inggris). Dipakai di dalam <label>. --}}
@props(['name', 'kosong' => 'Belum ada foto dipilih'])
<span class="mt-1 flex items-center gap-3">
    <input type="file" name="{{ $name }}" {{ $attributes }} class="peer sr-only"
        onchange="this.parentElement.querySelector('[data-nama-file]').textContent = this.files[0]?.name ?? @js($kosong)">
    <span class="flex min-h-11 shrink-0 items-center rounded-lg bg-white px-3 text-sm font-medium text-stone-700 ring-1 ring-stone-200 hover:bg-stone-50 peer-focus-visible:ring-2 peer-focus-visible:ring-rose-400">Pilih foto</span>
    <span class="min-w-0 truncate text-sm text-stone-600" data-nama-file>{{ $kosong }}</span>
</span>
