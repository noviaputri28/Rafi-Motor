<div>
    <x-page-heading title="Dashboard Fleet" subtitle="Serah terima kendaraan dan pengembalian unit armada.">
        <x-slot:actions>
            <a href="{{ route('fleet.checkouts.index') }}" class="btn btn-primary">Check-Out</a>
            <a href="{{ route('fleet.checkins.index') }}" class="btn btn-secondary">Check-In</a>
        </x-slot:actions>
    </x-page-heading>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card card-hover card-body">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="stat-label">Kendaraan Disewa</p>
                    <p class="stat-value">{{ $stats['vehicles_rented'] }}</p>
                </div>
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 ring-1 ring-blue-100" aria-hidden="true">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" /></svg>
                </div>
            </div>
        </div>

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
        </div>

        <div class="card card-hover card-body">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="stat-label">Menunggu Pengembalian</p>
                    <p class="stat-value">{{ $pendingReturns->count() }}</p>
                </div>
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 ring-1 ring-amber-100" aria-hidden="true">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
            </div>
        </div>

        <div class="card card-hover card-body">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="stat-label">Check-In Hari Ini</p>
                    <p class="stat-value">{{ $todayCheckIns }}</p>
                </div>
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100" aria-hidden="true">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" /></svg>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="card overflow-hidden">
            <div class="card-header">
                <h2 class="font-bold text-slate-900">Siap Check-Out</h2>
                <span class="badge bg-indigo-50 text-indigo-700">{{ $readyReservations->count() }} antrean</span>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($readyReservations as $reservation)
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
                        <a href="{{ route('fleet.checkouts.create', $reservation) }}" class="btn btn-primary btn-sm shrink-0">Check-Out</a>
                    </div>
                @empty
                    <div class="px-5 py-10 text-center text-sm text-slate-500">Tidak ada reservasi siap serah terima.</div>
                @endforelse
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="card-header">
                <h2 class="font-bold text-slate-900">Menunggu Check-In</h2>
                <span class="badge bg-amber-50 text-amber-700">{{ $pendingReturns->count() }} unit</span>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($pendingReturns as $checkOut)
                    <div class="flex items-center justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-slate-50/80">
                        <div class="min-w-0">
                            <p class="inline-flex rounded-lg bg-slate-100 px-2 py-0.5 font-mono text-xs font-semibold text-slate-900">{{ $checkOut->check_out_number }}</p>
                            <p class="mt-1 truncate text-xs text-slate-500">
                                <span class="font-medium text-slate-700">{{ $checkOut->reservation->customer->name }}</span>
                                · {{ $checkOut->items->pluck('vehicle.name')->join(', ') }}
                            </p>
                        </div>
                        <a href="{{ route('fleet.checkins.create', $checkOut) }}" class="btn btn-secondary btn-sm shrink-0">Check-In</a>
                    </div>
                @empty
                    <div class="px-5 py-10 text-center text-sm text-slate-500">Semua kendaraan sudah kembali.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
