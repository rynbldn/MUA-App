<x-layouts.app judul="Backup Data" :kembali="route('pengaturan.edit')">
    <div class="space-y-4 px-5 pt-4">
        <p class="text-sm text-stone-600">Backup otomatis dibuat setiap hari pukul 02.00 dan disimpan 30 hari di server. Unduh salinannya sesekali dan simpan di tempat aman.</p>
        <div class="space-y-2 rounded-2xl bg-white p-4 text-sm ring-1 ring-stone-100">
            <p>Backup terakhir di VPS: <span class="font-medium">{{ $terakhirVps ? tanggal($terakhirVps, 'j F Y, H.i') : 'belum ada' }}</span></p>
            @if (! $driveTerpasang)
                <p class="text-stone-500">Google Drive belum dipasang. Backup hanya tersimpan di VPS.</p>
            @elseif (! $driveTerbaca)
                <p class="rounded-xl bg-amber-50 px-3 py-2 text-amber-900 ring-1 ring-amber-200"><x-ikon nama="peringatan" class="-mt-0.5 inline size-4" /> Status Google Drive tidak bisa dibaca saat ini. Coba buka lagi nanti, atau minta pengelola aplikasi memeriksanya.</p>
            @else
                <p>Backup terakhir di Google Drive: <span class="font-medium">{{ $terakhirDrive ? tanggal($terakhirDrive, 'j F Y, H.i') : 'belum ada' }}</span></p>
                @if (! $terakhirDrive)
                    <p class="rounded-xl bg-amber-50 px-3 py-2 text-amber-900 ring-1 ring-amber-200"><x-ikon nama="peringatan" class="-mt-0.5 inline size-4" /> Belum ada backup yang masuk ke Google Drive. Minta pengelola aplikasi memeriksanya.</p>
                @elseif ($terakhirDrive->lt(now()->subDays(2)))
                    <p class="rounded-xl bg-amber-50 px-3 py-2 text-amber-900 ring-1 ring-amber-200"><x-ikon nama="peringatan" class="-mt-0.5 inline size-4" /> Backup ke Google Drive terakhir berhasil lebih dari 2 hari yang lalu. Minta pengelola aplikasi memeriksanya.</p>
                @endif
            @endif
        </div>
        <form method="post" action="{{ route('backup.store') }}">
            @csrf
            <x-tombol warna="gelap">Buat backup sekarang</x-tombol>
        </form>
        <div class="divide-y divide-stone-100 rounded-2xl bg-white ring-1 ring-stone-100">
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
