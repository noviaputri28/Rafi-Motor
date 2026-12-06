<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Axima ERP' }} — Rafi Motor</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-slate-900 antialiased">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <div class="mb-6 flex items-center gap-3 text-white">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-xl font-black text-slate-900">A</div>
            <div>
                <p class="text-xl font-bold tracking-tight">Axima ERP</p>
                <p class="text-xs text-slate-400">Rafi Motor — Rental Kendaraan</p>
            </div>
        </div>

        <div class="w-full {{ $width ?? 'max-w-md' }} rounded-2xl bg-white p-6 shadow-2xl lg:p-8">
            {{ $slot }}
        </div>

        <p class="mt-6 text-xs text-slate-500">&copy; {{ date('Y') }} Rafi Motor. Semua hak dilindungi.</p>
    </div>

    @livewireScripts
</body>
</html>
