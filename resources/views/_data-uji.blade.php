{{-- Toggle data uji, hanya lokal. Bukan bagian desain. Di halaman form ia ikut mengalir di bawah konten supaya tidak menutupi panel Simpan. --}}
@if (app()->isLocal())
    <nav aria-label="Data uji" style="{{ ($diBawahKonten ?? false) ? 'width:max-content;margin:0 auto 1.5rem;' : 'position:fixed;left:50%;bottom:calc(5rem + env(safe-area-inset-bottom));transform:translateX(-50%);z-index:50;' }}display:flex;gap:2px;padding:3px;border-radius:999px;background:#e5e5e5;font:12px system-ui,sans-serif;box-shadow:0 1px 3px rgb(0 0 0/.15)">
        @foreach (\App\Http\Middleware\DataUji::PILIHAN as $kunci => $label)
            <a href="{{ request()->fullUrlWithQuery(['data' => $kunci]) }}" style="padding:4px 10px;border-radius:999px;color:#171717;text-decoration:none;{{ session('data_uji', 'demo') === $kunci ? 'background:#fff;font-weight:600' : '' }}">{{ $label }}</a>
        @endforeach
    </nav>
@endif
