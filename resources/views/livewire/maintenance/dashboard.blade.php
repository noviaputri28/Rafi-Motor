<div>
    <x-page-heading title="Dashboard Maintenance" subtitle="Jadwal servis dan kesiapan armada.">
        <x-slot:actions>
            <a href="{{ route('maintenance.index') }}" class="btn btn-primary">Kelola Maintenance</a>
        </x-slot:actions>
    </x-page-heading>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card card-body">
            <p class="stat-label">Maintenance Aktif</p>
            <p class="stat-value">{{ $activeCount }}</p>
        </div>
        <div class="card card-body">
            <p class="stat-label">Dijadwalkan</p>
            <p class="stat-value">{{ $scheduledCount }}</p>
        </div>
        <div class="card card-body">
            <p class="stat-label">Sedang Dikerjakan</p>
            <p class="stat-value">{{ $inProgressCount }}</p>
        </div>
        <div class="card card-body">
            <p class="stat-label">Selesai Bulan Ini</p>
            <p class="stat-value">{{ $completedThisMonth }}</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="card">
            <div class="card-header"><h2 class="font-semibold text-slate-900">Maintenance Aktif</h2></div>
            <div class="divide-y divide-slate-100">
                @forelse ($activeMaintenances as $maintenance)
                    <div class="flex items-center justify-between gap-3 px-5 py-3">
                        <div>
                            <p class="font-semibold text-slate-900">{{ $maintenance->vehicle->name }}</p>
                            <p class="text-xs text-slate-500">{{ $maintenance->maintenance_number }} · {{ $maintenance->start_date->format('d/m/Y') }} — {{ $maintenance->end_date->format('d/m/Y') }}</p>
                        </div>
                        <x-status-badge :status="$maintenance->status" />
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-slate-500">Tidak ada maintenance aktif.</div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2 class="font-semibold text-slate-900">Kendaraan Perlu Maintenance</h2></div>
            <div class="divide-y divide-slate-100">
                @forelse ($needsMaintenance as $vehicle)
                    <div class="flex items-center justify-between gap-3 px-5 py-3">
                        <div>
                            <p class="font-semibold text-slate-900">{{ $vehicle->name }}</p>
                            <p class="text-xs text-slate-500">{{ $vehicle->plate_number }} · {{ $vehicle->category->name }}</p>
                        </div>
                        <x-status-badge :status="$vehicle->status" />
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-slate-500">Semua kendaraan dalam kondisi baik.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
