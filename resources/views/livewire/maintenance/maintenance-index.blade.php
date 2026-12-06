<div>
    <x-page-heading title="Maintenance" subtitle="Jadwalkan servis dan catat kendaraan siap pakai.">
        <x-slot:actions>
            <x-primary-button wire:click="create">Jadwalkan Maintenance</x-primary-button>
        </x-slot:actions>
    </x-page-heading>

    <x-form-errors class="mb-4" />

    @if ($showForm)
        <div class="card mb-6">
            <div class="card-header">
                <h2 class="font-semibold text-slate-900">Jadwal Maintenance Baru</h2>
                <button type="button" wire:click="resetForm" class="text-sm text-slate-500 hover:text-slate-800">Tutup</button>
            </div>
            <form wire:submit="schedule" class="card-body space-y-4">
                @error('schedule') <div class="alert-error">{{ $message }}</div> @enderror

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <x-input-label for="maintenance-vehicle" value="Kendaraan" />
                        <x-select-input id="maintenance-vehicle" wire:model="vehicleId">
                            <option value="">Pilih kendaraan</option>
                            @foreach ($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}">{{ $vehicle->name }} — {{ $vehicle->plate_number }}</option>
                            @endforeach
                        </x-select-input>
                        @error('vehicleId') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <x-input-label for="maintenance-type" value="Jenis" />
                        <x-text-input id="maintenance-type" wire:model="type" placeholder="Servis Rutin" />
                        @error('type') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <x-input-label for="maintenance-start" value="Tanggal Mulai" />
                        <x-text-input id="maintenance-start" type="date" wire:model="startDate" />
                        @error('startDate') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <x-input-label for="maintenance-end" value="Tanggal Selesai" />
                        <x-text-input id="maintenance-end" type="date" wire:model="endDate" />
                        @error('endDate') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <x-input-label for="maintenance-description" value="Deskripsi" />
                        <textarea id="maintenance-description" rows="2" class="input" wire:model="description"></textarea>
                    </div>
                </div>

                <div>
                    <div class="mb-2 flex items-center justify-between">
                        <p class="label mb-0">Rincian Pekerjaan</p>
                        <button type="button" wire:click="addItem" class="btn btn-secondary btn-sm">Tambah Baris</button>
                    </div>
                    <div class="space-y-2">
                        @foreach ($items as $index => $item)
                            <div class="flex flex-col gap-2 sm:flex-row" wire:key="maintenance-item-{{ $index }}">
                                <x-text-input wire:model="items.{{ $index }}.description" placeholder="Deskripsi pekerjaan" class="flex-1" />
                                <x-text-input type="number" min="0" wire:model="items.{{ $index }}.cost" placeholder="Biaya" class="sm:w-40" />
                                <button type="button" wire:click="removeItem({{ $index }})" class="btn btn-danger btn-sm">Hapus</button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex gap-2">
                    <x-primary-button>Simpan Jadwal</x-primary-button>
                    <x-secondary-button wire:click="resetForm">Batal</x-secondary-button>
                </div>
            </form>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h2 class="font-semibold text-slate-900">Daftar Maintenance</h2>
            <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <x-text-input wire:model.live.debounce.300ms="search" placeholder="Cari nomor / kendaraan..." class="sm:w-64" />
                <x-select-input wire:model.live="statusFilter" class="sm:w-44">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </x-select-input>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="table">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="th">Nomor</th>
                        <th class="th">Kendaraan</th>
                        <th class="th">Jenis</th>
                        <th class="th">Periode</th>
                        <th class="th">Biaya</th>
                        <th class="th">Status</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($maintenances as $maintenance)
                        <tr>
                            <td class="td">
                                <p class="font-semibold text-slate-900">{{ $maintenance->maintenance_number }}</p>
                                <p class="text-xs text-slate-500">oleh {{ $maintenance->creator?->name }}</p>
                            </td>
                            <td class="td">
                                <p class="font-medium text-slate-900">{{ $maintenance->vehicle->name }}</p>
                                <p class="text-xs text-slate-500">{{ $maintenance->vehicle->plate_number }}</p>
                            </td>
                            <td class="td">{{ $maintenance->type }}</td>
                            <td class="td text-xs">{{ $maintenance->start_date->format('d/m/Y') }} — {{ $maintenance->end_date->format('d/m/Y') }}</td>
                            <td class="td"><x-money :amount="$maintenance->items->sum('cost')" /></td>
                            <td class="td"><x-status-badge :status="$maintenance->status" /></td>
                            <td class="td">
                                <div class="flex flex-wrap justify-end gap-2">
                                    @if ($maintenance->status === \App\Enums\MaintenanceStatus::Scheduled)
                                        <button type="button" wire:click="start({{ $maintenance->id }})" class="btn btn-primary btn-sm">Mulai</button>
                                    @endif
                                    @if ($maintenance->status === \App\Enums\MaintenanceStatus::InProgress)
                                        <button type="button" wire:click="openComplete({{ $maintenance->id }})" class="btn btn-success btn-sm">Selesai</button>
                                    @endif
                                    @if (in_array($maintenance->status, [\App\Enums\MaintenanceStatus::Draft, \App\Enums\MaintenanceStatus::Scheduled], true))
                                        <button type="button" wire:click="cancel({{ $maintenance->id }})" wire:confirm="Batalkan maintenance ini?" class="btn btn-danger btn-sm">Batal</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @if ($completingId === $maintenance->id)
                            <tr>
                                <td colspan="7" class="bg-slate-50 px-5 py-4">
                                    <form wire:submit="complete" class="grid gap-3 sm:grid-cols-3">
                                        @error('complete') <div class="alert-error sm:col-span-3">{{ $message }}</div> @enderror
                                        <div>
                                            <x-input-label value="Tanggal Siap" />
                                            <x-text-input type="date" wire:model="readyDate" />
                                        </div>
                                        <div class="sm:col-span-2">
                                            <x-input-label value="Catatan" />
                                            <x-text-input wire:model="readyNotes" />
                                        </div>
                                        <div class="flex gap-2 sm:col-span-3">
                                            <x-primary-button>Simpan Vehicle Ready</x-primary-button>
                                            <x-secondary-button wire:click="$set('completingId', null)">Batal</x-secondary-button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr><td colspan="7" class="td text-center text-slate-500">Belum ada maintenance.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $maintenances->links() }}</div>
    </div>
</div>
