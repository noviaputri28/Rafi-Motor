<div>
    <x-page-heading title="Dashboard Rental" subtitle="Pantau reservasi, ketersediaan unit, dan jadwal serah terima kendaraan.">
        <x-slot:actions>
            <a href="{{ route('rental.search') }}" class="btn btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                <span>Cari &amp; Booking</span>
            </a>
            <a href="{{ route('rental.reservations.create') }}" class="btn btn-secondary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Reservasi Baru</span>
            </a>
        </x-slot:actions>
    </x-page-heading>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card card-hover card-body">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="stat-label">Kendaraan Tersedia</p>
                    <p class="stat-value">{{ $stats['vehicles_available'] }}</p>
                </div>
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100" aria-hidden="true">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-500">dari <span class="font-semibold text-slate-700">{{ $stats['vehicles_total'] }}</span> unit armada</p>
        </div>

        <div class="card card-hover card-body">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="stat-label">Reservasi Aktif</p>
                    <p class="stat-value">{{ $stats['reservations_confirmed'] + $stats['reservations_on_rent'] }}</p>
                </div>
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100" aria-hidden="true">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-500"><span class="font-semibold text-amber-700">{{ $stats['reservations_draft'] }}</span> draft menunggu konfirmasi</p>
        </div>

        <div class="card card-hover card-body">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="stat-label">Sedang Disewa</p>
                    <p class="stat-value">{{ $stats['vehicles_rented'] }}</p>
                </div>
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 ring-1 ring-blue-100" aria-hidden="true">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" /></svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-500"><span class="font-semibold text-amber-700">{{ $stats['vehicles_needs_maintenance'] }}</span> perlu maintenance</p>
        </div>

        <div class="card card-hover card-body">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="stat-label">Invoice Belum Lunas</p>
                    <p class="stat-value">{{ $stats['invoices_unpaid'] }}</p>
                </div>
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-rose-50 text-rose-600 ring-1 ring-rose-100" aria-hidden="true">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-500"><span class="font-semibold text-slate-700">{{ $stats['invoices_draft'] }}</span> invoice draft</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="card overflow-hidden">
            <div class="card-header">
                <h2 class="font-bold text-slate-900">Draft Menunggu Konfirmasi</h2>
                <a href="{{ route('rental.reservations.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:text-indigo-700">
                    <span>Lihat semua</span>
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                </a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($pendingConfirmations as $reservation)
                    <div class="flex items-center justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-slate-50/80">
                        <div class="min-w-0">
                            <a href="{{ route('reservations.show', $reservation) }}" class="inline-flex rounded-lg bg-slate-100 px-2 py-0.5 font-mono text-xs font-semibold text-slate-900 hover:bg-indigo-50 hover:text-indigo-700">
                                {{ $reservation->reservation_number }}
                            </a>
                            <p class="mt-1 truncate text-xs text-slate-500">
                                <span class="font-medium text-slate-700">{{ $reservation->customer->name }}</span>
                                · {{ $reservation->start_date->format('d/m/Y') }} — {{ $reservation->end_date->format('d/m/Y') }}
                            </p>
                        </div>
                        <a href="{{ route('reservations.show', $reservation) }}" class="btn btn-secondary btn-sm shrink-0">Detail</a>
                    </div>
                @empty
                    <div class="px-5 py-10 text-center text-sm text-slate-500">Tidak ada draft menunggu konfirmasi.</div>
                @endforelse
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="card-header">
                <h2 class="font-bold text-slate-900">Reservasi Aktif</h2>
                <a href="{{ route('rental.reservations.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:text-indigo-700">
                    <span>Lihat semua</span>
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                </a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($activeReservations as $reservation)
                    <div class="flex items-center justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-slate-50/80">
                        <div class="min-w-0">
                            <a href="{{ route('reservations.show', $reservation) }}" class="inline-flex rounded-lg bg-slate-100 px-2 py-0.5 font-mono text-xs font-semibold text-slate-900 hover:bg-indigo-50 hover:text-indigo-700">
                                {{ $reservation->reservation_number }}
                            </a>
                            <p class="mt-1 truncate text-xs text-slate-500">
                                <span class="font-medium text-slate-700">{{ $reservation->customer->name }}</span>
                                · {{ $reservation->items->pluck('vehicle.name')->join(', ') }}
                            </p>
                        </div>
                        <x-status-badge :status="$reservation->status" class="shrink-0" />
                    </div>
                @empty
                    <div class="px-5 py-10 text-center text-sm text-slate-500">Belum ada reservasi aktif.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
