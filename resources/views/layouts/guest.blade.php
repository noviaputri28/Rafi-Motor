@props(['title' => 'Axima ERP', 'width' => 'max-w-md', 'padded' => true])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} — Rafi Motor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="relative min-h-screen overflow-x-hidden bg-slate-950 antialiased selection:bg-indigo-500 selection:text-white">
    {{-- Atmospheric Background --}}
    <div class="pointer-events-none fixed inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -top-40 left-1/2 h-[520px] w-[780px] -translate-x-1/2 rounded-full bg-indigo-600/20 blur-[120px]"></div>
        <div class="absolute -bottom-32 right-0 h-[420px] w-[520px] rounded-full bg-blue-500/15 blur-[120px]"></div>
        <div class="absolute bottom-1/4 -left-24 h-[340px] w-[340px] rounded-full bg-emerald-500/10 blur-[100px]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(rgba(255,255,255,0.06)_1px,transparent_1px)] [background-size:24px_24px]"></div>
    </div>

    <div class="relative flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <div class="mb-6 flex items-center gap-3.5 text-white">
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 via-blue-600 to-cyan-500 text-xl font-black text-white shadow-lg shadow-indigo-500/30 ring-1 ring-white/20">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xl font-extrabold tracking-tight">Axima ERP</p>
                <p class="text-xs font-medium text-indigo-300/80">Rafi Motor — Rental Kendaraan</p>
            </div>
        </div>

        <div class="w-full {{ $width }} rounded-3xl border border-white/15 bg-white shadow-[0_24px_70px_-15px_rgba(0,0,0,0.6)] {{ $padded ? 'p-6 sm:p-8' : 'overflow-hidden' }}">
            {{ $slot }}
        </div>

        <p class="mt-6 text-xs text-slate-400">&copy; {{ date('Y') }} Rafi Motor. Semua hak dilindungi.</p>
    </div>

    @livewireScripts
</body>
</html>
