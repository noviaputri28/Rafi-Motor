<div>
    <x-page-heading title="Dashboard Fleet" subtitle="Serah terima kendaraan dan pengembalian unit.">
        <x-slot:actions>
            <a href="{{ route('fleet.checkouts.index') }}" class="btn btn-primary">Check-Out</a>
            <a href="{{ route('fleet.checkins.index') }}" class="btn btn-secondary">Check-In</a>
        </x-slot:actions>
    </x-page-heading>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card card-body">
            <p class="stat-label">Kendaraan Disewa</p>
            <p class="stat-value">{{ $stats['vehicles_rented'] }}</p>
        </div>
        <div class="card card-body">
            <p class="stat-label">Kendaraan Tersedia</p>
            <p class="stat-value">{{ $stats['vehicles_available'] }}</p>
        </div>
        <div class="card card-body">
            <p class="stat-label">Menunggu Pengembalian</p>
            <p class="stat-value">{{ $pendingReturns->count() }}</p>
        </div>
        <div class="card card-body">
            <p class="stat-label">Check-In Hari Ini</p>
            <p class="stat-value">{{ $todayCheckIns }}</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="card">
            <div class="card-header"><h2 class="font-semibold text-slate-900">Siap Check-Out</h2></div>
            <div class="divide-y divide-slate-100">
                @forelse ($readyReservations as $reservation)
                    <div class="flex items-center justify-between gap-3 px-5 py-3">
                        <div>
                            <a href="{{ route('reservations.show', $reservation) }}" class="font-semibold text-slate-900">{{ $reservation->reservation_number }}</a>
                            <p class="text-xs text-slate-500">{{ $reservation->customer->name }} · {{ $reservation->items->pluck('vehicle.name')->join(', ') }}</p>
                        </div>
                        <a href="{{ route('fleet.checkouts.create', $reservation) }}" class="btn btn-primary btn-sm">Check-Out</a>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-slate-500">Tidak ada reservasi siap serah terima.</div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2 class="font-semibold text-slate-900">Menunggu Check-In</h2></div>
            <div class="divide-y divide-slate-100">
                @forelse ($pendingReturns as $checkOut)
                    <div class="flex items-center justify-between gap-3 px-5 py-3">
                        <div>
                            <p class="font-semibold text-slate-900">{{ $checkOut->check_out_number }}</p>
                            <p class="text-xs text-slate-500">{{ $checkOut->reservation->customer->name }} · {{ $checkOut->items->pluck('vehicle.name')->join(', ') }}</p>
                        </div>
                        <a href="{{ route('fleet.checkins.create', $checkOut) }}" class="btn btn-secondary btn-sm">Check-In</a>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-slate-500">Semua kendaraan sudah kembali.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
