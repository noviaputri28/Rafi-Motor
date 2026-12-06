<div>
    <x-page-heading title="Dashboard Rental" subtitle="Pantau reservasi, ketersediaan, dan serah terima kendaraan.">
        <x-slot:actions>
            <a href="{{ route('rental.search') }}" class="btn btn-primary">Cari & Booking</a>
            <a href="{{ route('rental.reservations.create') }}" class="btn btn-secondary">Reservasi Baru</a>
        </x-slot:actions>
    </x-page-heading>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card card-body">
            <p class="stat-label">Kendaraan Tersedia</p>
            <p class="stat-value">{{ $stats['vehicles_available'] }}</p>
            <p class="mt-1 text-xs text-slate-500">dari {{ $stats['vehicles_total'] }} unit</p>
        </div>
        <div class="card card-body">
            <p class="stat-label">Reservasi Aktif</p>
            <p class="stat-value">{{ $stats['reservations_confirmed'] + $stats['reservations_on_rent'] }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $stats['reservations_draft'] }} draft menunggu konfirmasi</p>
        </div>
        <div class="card card-body">
            <p class="stat-label">Sedang Disewa</p>
            <p class="stat-value">{{ $stats['vehicles_rented'] }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $stats['vehicles_needs_maintenance'] }} perlu maintenance</p>
        </div>
        <div class="card card-body">
            <p class="stat-label">Invoice Belum Lunas</p>
            <p class="stat-value">{{ $stats['invoices_unpaid'] }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $stats['invoices_draft'] }} invoice draft</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="card">
            <div class="card-header">
                <h2 class="font-semibold text-slate-900">Draft Menunggu Konfirmasi</h2>
                <a href="{{ route('rental.reservations.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">Lihat semua</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($pendingConfirmations as $reservation)
                    <div class="flex items-center justify-between gap-3 px-5 py-3">
                        <div>
                            <a href="{{ route('reservations.show', $reservation) }}" class="font-semibold text-slate-900">{{ $reservation->reservation_number }}</a>
                            <p class="text-xs text-slate-500">{{ $reservation->customer->name }} · {{ $reservation->start_date->format('d/m/Y') }} — {{ $reservation->end_date->format('d/m/Y') }}</p>
                        </div>
                        <a href="{{ route('reservations.show', $reservation) }}" class="btn btn-secondary btn-sm">Detail</a>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-slate-500">Tidak ada draft.</div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="font-semibold text-slate-900">Reservasi Aktif</h2>
                <a href="{{ route('rental.reservations.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">Lihat semua</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($activeReservations as $reservation)
                    <div class="flex items-center justify-between gap-3 px-5 py-3">
                        <div>
                            <a href="{{ route('reservations.show', $reservation) }}" class="font-semibold text-slate-900">{{ $reservation->reservation_number }}</a>
                            <p class="text-xs text-slate-500">{{ $reservation->customer->name }} · {{ $reservation->items->pluck('vehicle.name')->join(', ') }}</p>
                        </div>
                        <x-status-badge :status="$reservation->status" />
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-slate-500">Belum ada reservasi aktif.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
