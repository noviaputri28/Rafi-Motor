<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Axima ERP — Rafi Motor</title>
    <style>[x-cloak]{display:none!important}</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
    @php
        $user = auth()->user();
        $role = $user?->role?->code;
        $navClass = fn (bool $active) => 'flex items-center rounded-lg px-3 py-2 text-sm transition '
            .($active ? 'bg-white/10 font-semibold text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white');
        $isInternal = $user?->isInternal();
    @endphp

    <div x-data="{ open: false }" class="min-h-screen lg:flex">
        <div class="flex items-center justify-between bg-slate-900 px-4 py-3 lg:hidden">
            <div>
                <p class="text-lg font-bold tracking-tight text-white">Axima</p>
                <p class="text-xs text-slate-400">Rafi Motor</p>
            </div>
            <button type="button" @click="open = ! open" class="rounded-lg border border-slate-700 px-3 py-1.5 text-sm font-semibold text-slate-200">
                Menu
            </button>
        </div>

        <aside :class="open ? 'block' : 'hidden lg:block'" class="w-full shrink-0 bg-slate-900 px-4 py-6 text-slate-100 lg:min-h-screen lg:w-64">
            <div class="hidden items-center gap-3 px-2 lg:flex">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-lg font-black text-slate-900">A</div>
                <div>
                    <p class="text-lg font-bold tracking-tight text-white">Axima ERP</p>
                    <p class="text-xs text-slate-400">Rafi Motor</p>
                </div>
            </div>

            <nav class="mt-4 space-y-1 lg:mt-8">
                @if ($role === 'admin')
                    <p class="nav-section">Utama</p>
                    <a href="{{ route('admin.dashboard') }}" class="{{ $navClass(request()->routeIs('admin.dashboard')) }}">Dashboard</a>
                    <p class="nav-section">Master Data</p>
                    <a href="{{ route('admin.users') }}" class="{{ $navClass(request()->routeIs('admin.users')) }}">Pengguna</a>
                    <a href="{{ route('admin.customers') }}" class="{{ $navClass(request()->routeIs('admin.customers')) }}">Customer</a>
                    <a href="{{ route('admin.categories') }}" class="{{ $navClass(request()->routeIs('admin.categories')) }}">Kategori</a>
                    <a href="{{ route('admin.vehicles') }}" class="{{ $navClass(request()->routeIs('admin.vehicles')) }}">Kendaraan</a>
                    <a href="{{ route('admin.payment-methods') }}" class="{{ $navClass(request()->routeIs('admin.payment-methods')) }}">Metode Pembayaran</a>
                    <a href="{{ route('admin.pricing') }}" class="{{ $navClass(request()->routeIs('admin.pricing')) }}">Paket & Add-on</a>
                    <p class="nav-section">Operasional</p>
                    <a href="{{ route('rental.search') }}" class="{{ $navClass(request()->routeIs('rental.search')) }}">Cari Kendaraan</a>
                    <a href="{{ route('rental.reservations.index') }}" class="{{ $navClass(request()->routeIs('rental.reservations.*')) }}">Reservasi</a>
                    <a href="{{ route('fleet.checkouts.index') }}" class="{{ $navClass(request()->routeIs('fleet.checkouts.*')) }}">Check-Out</a>
                    <a href="{{ route('fleet.checkins.index') }}" class="{{ $navClass(request()->routeIs('fleet.checkins.*')) }}">Check-In</a>
                    <a href="{{ route('maintenance.index') }}" class="{{ $navClass(request()->routeIs('maintenance.index')) }}">Maintenance</a>
                    <a href="{{ route('finance.invoices.index') }}" class="{{ $navClass(request()->routeIs('finance.invoices.*')) }}">Invoice</a>
                    <a href="{{ route('finance.payments.index') }}" class="{{ $navClass(request()->routeIs('finance.payments.*')) }}">Pembayaran</a>
                    <a href="{{ route('finance.deposits.index') }}" class="{{ $navClass(request()->routeIs('finance.deposits.*')) }}">Deposit</a>
                    <a href="{{ route('admin.activity-log') }}" class="{{ $navClass(request()->routeIs('admin.activity-log')) }}">Activity Log</a>
                @elseif ($role === 'rental')
                    <p class="nav-section">Rental</p>
                    <a href="{{ route('rental.dashboard') }}" class="{{ $navClass(request()->routeIs('rental.dashboard')) }}">Dashboard</a>
                    <a href="{{ route('rental.search') }}" class="{{ $navClass(request()->routeIs('rental.search')) }}">Cari Kendaraan</a>
                    <a href="{{ route('rental.reservations.index') }}" class="{{ $navClass(request()->routeIs('rental.reservations.*')) }}">Reservasi</a>
                    <a href="{{ route('rental.customers') }}" class="{{ $navClass(request()->routeIs('rental.customers')) }}">Customer</a>
                @elseif ($role === 'fleet')
                    <p class="nav-section">Fleet</p>
                    <a href="{{ route('fleet.dashboard') }}" class="{{ $navClass(request()->routeIs('fleet.dashboard')) }}">Dashboard</a>
                    <a href="{{ route('fleet.checkouts.index') }}" class="{{ $navClass(request()->routeIs('fleet.checkouts.*')) }}">Check-Out</a>
                    <a href="{{ route('fleet.checkins.index') }}" class="{{ $navClass(request()->routeIs('fleet.checkins.*')) }}">Check-In</a>
                @elseif ($role === 'maintenance')
                    <p class="nav-section">Maintenance</p>
                    <a href="{{ route('maintenance.dashboard') }}" class="{{ $navClass(request()->routeIs('maintenance.dashboard')) }}">Dashboard</a>
                    <a href="{{ route('maintenance.index') }}" class="{{ $navClass(request()->routeIs('maintenance.index')) }}">Catatan Maintenance</a>
                @elseif ($role === 'finance')
                    <p class="nav-section">Finance</p>
                    <a href="{{ route('finance.dashboard') }}" class="{{ $navClass(request()->routeIs('finance.dashboard')) }}">Dashboard</a>
                    <a href="{{ route('finance.invoices.index') }}" class="{{ $navClass(request()->routeIs('finance.invoices.*')) }}">Invoice</a>
                    <a href="{{ route('finance.payments.index') }}" class="{{ $navClass(request()->routeIs('finance.payments.*')) }}">Pembayaran</a>
                    <a href="{{ route('finance.deposits.index') }}" class="{{ $navClass(request()->routeIs('finance.deposits.*')) }}">Deposit</a>
                    <a href="{{ route('finance.revenue') }}" class="{{ $navClass(request()->routeIs('finance.revenue')) }}">Revenue Report</a>
                @elseif ($role === 'customer')
                    <p class="nav-section">Portal Customer</p>
                    <a href="{{ route('portal.dashboard') }}" class="{{ $navClass(request()->routeIs('portal.dashboard')) }}">Dashboard</a>
                    <a href="{{ route('portal.search') }}" class="{{ $navClass(request()->routeIs('portal.search')) }}">Cari Kendaraan</a>
                    <a href="{{ route('portal.reservations') }}" class="{{ $navClass(request()->routeIs('portal.reservations')) }}">Reservasi Saya</a>
                @endif

                @if ($isInternal)
                    <p class="nav-section">Laporan</p>
                    <a href="{{ route('reports.availability') }}" class="{{ $navClass(request()->routeIs('reports.availability')) }}">Ketersediaan</a>
                    <a href="{{ route('reports.maintenance') }}" class="{{ $navClass(request()->routeIs('reports.maintenance')) }}">Maintenance</a>
                    <a href="{{ route('reports.revenue') }}" class="{{ $navClass(request()->routeIs('reports.revenue')) }}">Revenue</a>
                    <a href="{{ route('reports.tracking') }}" class="{{ $navClass(request()->routeIs('reports.tracking')) }}">Tracking Transaksi</a>
                @endif
            </nav>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 py-3 lg:px-8">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">{{ now()->translatedFormat('l, d F Y') }}</p>
                    <p class="text-sm text-slate-600">Selamat datang, <span class="font-semibold text-slate-900">{{ $user?->name }}</span></p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="badge bg-slate-100 text-slate-700">{{ $user?->role?->name ?? '-' }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm">Keluar</button>
                    </form>
                </div>
            </header>

            <main class="mx-auto max-w-7xl px-4 py-6 lg:px-8">
                <x-flash />
                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>
