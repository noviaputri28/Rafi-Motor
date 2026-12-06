<div>
    <x-page-heading title="Dashboard Maintenance" subtitle="Jadwal servis berkala, perbaikan, dan kesiapan armada.">
        <x-slot:actions>
            <a href="{{ route('maintenance.index') }}" class="btn btn-primary">Kelola Maintenance</a>
        </x-slot:actions>
    </x-page-heading>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card card-hover card-body">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="stat-label">Maintenance Aktif</p>
                    <p class="stat-value">{{ $activeCount }}</p>
                </div>
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100" aria-hidden="true">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085" /></svg>
                </div>
            </div>
        </div>

        <div class="card card-hover card-body">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="stat-label">Dijadwalkan</p>
                    <p class="stat-value">{{ $scheduledCount }}</p>
                </div>
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 ring-1 ring-amber-100" aria-hidden="true">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75" /></svg>
                </div>
            </div>
        </div>

        <div class="card card-hover card-body">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="stat-label">Sedang Dikerjakan</p>
                    <p class="stat-value">{{ $inProgressCount }}</p>
                </div>
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-orange-50 text-orange-600 ring-1 ring-orange-100" aria-hidden="true">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
            </div>
        </div>

        <div class="card card-hover card-body">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="stat-label">Selesai Bulan Ini</p>
                    <p class="stat-value">{{ $completedThisMonth }}</p>
                </div>
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100" aria-hidden="true">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="card overflow-hidden">
            <div class="card-header">
                <h2 class="font-bold text-slate-900">Maintenance Aktif</h2>
                <a href="{{ route('maintenance.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">Kelola semua</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($activeMaintenances as $maintenance)
                    <div class="flex items-center justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-slate-50/80">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-slate-900">{{ $maintenance->vehicle->name }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">
                                <span class="font-mono font-semibold text-slate-700">{{ $maintenance->maintenance_number }}</span>
                                · {{ $maintenance->start_date->format('d/m/Y') }} — {{ $maintenance->end_date->format('d/m/Y') }}
                            </p>
                        </div>
                        <x-status-badge :status="$maintenance->status" class="shrink-0" />
                    </div>
                @empty
                    <div class="px-5 py-10 text-center text-sm text-slate-500">Tidak ada maintenance aktif.</div>
                @endforelse
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="card-header">
                <h2 class="font-bold text-slate-900">Kendaraan Perlu Maintenance</h2>
                <span class="badge bg-amber-50 text-amber-700">{{ $needsMaintenance->count() }} unit</span>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($needsMaintenance as $vehicle)
                    <div class="flex items-center justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-slate-50/80">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-slate-900">{{ $vehicle->name }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">
                                <span class="font-mono">{{ $vehicle->plate_number }}</span> · {{ $vehicle->category->name }}
                            </p>
                        </div>
                        <x-status-badge :status="$vehicle->status" class="shrink-0" />
                    </div>
                @empty
                    <div class="px-5 py-10 text-center text-sm text-slate-500">Semua kendaraan dalam kondisi baik.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
