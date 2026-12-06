<div>
    <x-page-heading title="Laporan Maintenance" subtitle="Rekap pekerjaan maintenance dan total biaya pada periode terpilih." />

    <div class="card mb-6">
        <div class="card-body grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <x-input-label for="maintenance-from" value="Dari Tanggal" />
                <x-text-input id="maintenance-from" type="date" wire:model.live="from" />
            </div>
            <div>
                <x-input-label for="maintenance-to" value="Sampai Tanggal" />
                <x-text-input id="maintenance-to" type="date" wire:model.live="to" />
            </div>
            <div>
                <x-input-label for="maintenance-status" value="Status" />
                <x-select-input id="maintenance-status" wire:model.live="statusFilter">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </x-select-input>
            </div>
            <div class="rounded-2xl border border-amber-200/70 bg-amber-50/70 p-4">
                <p class="stat-label text-amber-800">Total Biaya</p>
                <p class="stat-value text-amber-950"><x-money :amount="$totalCost" /></p>
                <p class="mt-1 text-xs font-medium text-amber-700">{{ $maintenances->count() }} pekerjaan</p>
            </div>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="card-header"><h2 class="font-bold text-slate-900">Daftar Maintenance</h2></div>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th class="th">Nomor</th>
                        <th class="th">Kendaraan</th>
                        <th class="th">Jenis</th>
                        <th class="th">Periode</th>
                        <th class="th">Item</th>
                        <th class="th">Biaya</th>
                        <th class="th">Status</th>
                        <th class="th">Vehicle Ready</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($maintenances as $maintenance)
                        <tr class="transition-colors hover:bg-slate-50/80">
                            <td class="td font-mono text-xs font-bold text-slate-900">{{ $maintenance->maintenance_number }}</td>
                            <td class="td">
                                <p class="font-semibold text-slate-900">{{ $maintenance->vehicle->name }}</p>
                                <p class="font-mono text-xs text-slate-500">{{ $maintenance->vehicle->plate_number }}</p>
                            </td>
                            <td class="td">{{ $maintenance->type }}</td>
                            <td class="td whitespace-nowrap text-xs text-slate-600">{{ $maintenance->start_date->format('d/m/Y') }} — {{ $maintenance->end_date->format('d/m/Y') }}</td>
                            <td class="td tabular-nums">{{ $maintenance->items->count() }}</td>
                            <td class="td font-bold text-slate-900"><x-money :amount="$maintenance->items->sum('cost')" /></td>
                            <td class="td"><x-status-badge :status="$maintenance->status" /></td>
                            <td class="td text-xs">
                                @if ($maintenance->vehicleReady)
                                    <span class="font-mono font-semibold text-emerald-700">{{ $maintenance->vehicleReady->vehicle_ready_number }}</span>
                                    <p class="text-slate-500">{{ $maintenance->vehicleReady->ready_date?->format('d/m/Y') }}</p>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="td py-10 text-center text-slate-500">Tidak ada data maintenance pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
