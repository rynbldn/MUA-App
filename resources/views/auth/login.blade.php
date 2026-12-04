@php $usaha = \App\Models\PengaturanUsaha::sekarang(); @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · {{ $usaha->nama_usaha }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-dvh antialiased">
    <main class="flex min-h-dvh items-center justify-center bg-gradient-to-b from-rose-50 via-white to-amber-50 px-5 py-10">
        <div class="w-full max-w-sm">
            @if ($usaha->logo)
                <img src="{{ Storage::url($usaha->logo) }}" alt="" class="mx-auto mb-6 size-16 rounded-full object-cover ring-4 ring-white shadow">
            @else
                <div class="mx-auto mb-6 flex size-16 items-center justify-center rounded-full bg-rose-100 text-2xl font-semibold text-rose-700 ring-4 ring-white shadow">
                    {{ mb_substr($usaha->nama_usaha, 0, 1) }}
                </div>
            @endif
            <h1 class="text-center text-2xl font-semibold text-stone-800">{{ $usaha->nama_usaha }}</h1>
            <p class="mt-1 text-center text-sm text-stone-500">Masuk untuk mengelola Booking</p>

            <form method="post" action="{{ route('login') }}" class="mt-8 space-y-4 rounded-2xl bg-white p-6 shadow-lg shadow-rose-100 ring-1 ring-stone-100">
                @csrf
                @error('username')
                    <p class="rounded-lg bg-red-50 px-3 py-2 text-sm text-red-700">{{ $message }}</p>
                @enderror
                <label class="block">
                    <span class="text-sm font-medium text-stone-700">Username</span>
                    <input name="username" value="{{ old('username') }}" required autofocus autocomplete="username" autocapitalize="none"
                        class="mt-1 w-full rounded-xl border border-stone-200 px-4 py-3 text-base focus:border-rose-400 focus:ring-2 focus:ring-rose-200 focus:outline-none">
                </label>
                <label class="block">
                    <span class="text-sm font-medium text-stone-700">Password</span>
                    <input type="password" name="password" required autocomplete="current-password"
                        class="mt-1 w-full rounded-xl border border-stone-200 px-4 py-3 text-base focus:border-rose-400 focus:ring-2 focus:ring-rose-200 focus:outline-none">
                </label>
                <label class="flex items-center gap-2 text-sm text-stone-600">
                    <input type="checkbox" name="ingat" value="1" checked class="size-4 rounded accent-rose-600">
                    Tetap masuk selama 30 hari
                </label>
                <button class="w-full rounded-xl bg-rose-600 py-3 text-base font-semibold text-white active:bg-rose-700">
                    Masuk
                </button>
            </form>
            <p class="mt-6 text-center text-xs text-stone-400">Lupa password? Minta reset ke pengelola aplikasi.</p>
        </div>
    </main>
</body>
</html>
