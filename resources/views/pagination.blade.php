{{-- Pagination sendiri: selalu terang, warna palet aplikasi, tanpa tombol yang tidak berlaku. --}}
@if ($paginator->hasPages())
    <nav aria-label="Navigasi halaman" class="space-y-2 text-sm">
        <p class="text-center text-stone-600">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</p>
        <div class="grid grid-cols-2 gap-2">
            @if ($paginator->onFirstPage())
                <span></span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="flex min-h-11 items-center justify-center gap-1 rounded-xl bg-white px-3 text-stone-700 ring-1 ring-stone-200 hover:bg-stone-50"><span aria-hidden="true">←</span> Sebelumnya</a>
            @endif
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="flex min-h-11 items-center justify-center gap-1 rounded-xl bg-white px-3 text-stone-700 ring-1 ring-stone-200 hover:bg-stone-50">Berikutnya <span aria-hidden="true">→</span></a>
            @endif
        </div>
    </nav>
@endif
