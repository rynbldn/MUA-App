<x-layouts.app judul="Backup Data" :kembali="route('pengaturan.edit')">
    <div class="space-y-4 px-5 pt-4">
        <p class="text-sm text-stone-600">Backup otomatis dibuat setiap hari pukul 02.00 dan disimpan 30 hari di server. Unduh salinannya sesekali dan simpan di tempat aman.</p>
        <form method="post" action="{{ route('backup.store') }}">
            @csrf
            <x-tombol warna="gelap">Buat backup sekarang</x-tombol>
        </form>
        <div class="divide-y divide-stone-100 rounded-2xl bg-white shadow-sm ring-1 ring-stone-100">
            @forelse ($file as $f)
                <div class="flex items-center justify-between gap-3 p-4 text-sm">
                    <div>
                        <p class="font-medium">{{ tanggal($f['waktu'], 'j M Y, H.i') }}</p>
                        <p class="text-xs text-stone-500">{{ number_format($f['ukuran'] / 1024, 0, ',', '.') }} KB</p>
                    </div>
                    <a href="{{ route('backup.unduh', $f['nama']) }}" class="rounded-lg px-3 py-2 text-rose-600 ring-1 ring-rose-200">Unduh</a>
                </div>
            @empty
                <p class="p-4 text-sm text-stone-500">Belum ada backup.</p>
            @endforelse
        </div>
    </div>
</x-layouts.app>
