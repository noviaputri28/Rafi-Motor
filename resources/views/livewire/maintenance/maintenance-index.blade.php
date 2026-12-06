<div>
    <x-page-heading title="Maintenance" subtitle="Jadwalkan servis berkala dan catat kendaraan siap pakai.">
        <x-slot:actions>
            <x-primary-button wire:click="create">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Jadwalkan Maintenance</span>
            </x-primary-button>
        </x-slot:actions>
    </x-page-heading>

    <x-form-errors class="mb-5" />

    @if ($showForm)
        <div class="card mb-6 overflow-hidden">
            <div class="card-header bg-slate-50/70">
                <h2 class="font-bold text-slate-900">Jadwal Maintenance Baru</h2>
                <button type="button" wire:click="resetForm" class="btn btn-secondary btn-sm">Tutup</button>
            </div>
            <form wire:submit="schedule" class="card-body space-y-5">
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

                <div class="rounded-2xl border border-slate-200/80 bg-slate-50/70 p-4">
                    <div class="mb-3 flex items-center justify-between">
                        <p class="label mb-0">Rincian Pekerjaan</p>
                        <button type="button" wire:click="addItem" class="btn btn-secondary btn-sm">Tambah Baris</button>
                    </div>
                    <div class="space-y-2.5">
                        @foreach ($items as $index => $item)
                            <div class="flex flex-col gap-2 sm:flex-row" wire:key="maintenance-item-{{ $index }}">
                                <x-text-input wire:model="items.{{ $index }}.description" placeholder="Deskripsi pekerjaan" class="flex-1" />
                                <x-text-input type="number" min="0" wire:model="items.{{ $index }}.cost" placeholder="Biaya" class="sm:w-44" />
                                <button type="button" wire:click="removeItem({{ $index }})" class="btn btn-danger btn-sm">Hapus</button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex gap-2.5">
                    <x-primary-button>Simpan Jadwal</x-primary-button>
                    <x-secondary-button wire:click="resetForm">Batal</x-secondary-button>
                </div>
            </form>
        </div>
    @endif

    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="font-bold text-slate-900">Daftar Maintenance</h2>
            <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <div class="relative sm:w-64">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                    <x-text-input wire:model.live.debounce.300ms="search" placeholder="Cari nomor / kendaraan…" class="pl-9" />
                </div>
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
                <thead>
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
                        <tr class="transition-colors hover:bg-slate-50/80">
                            <td class="td">
                                <p class="font-mono text-xs font-bold text-slate-900">{{ $maintenance->maintenance_number }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">oleh {{ $maintenance->creator?->name }}</p>
                            </td>
                            <td class="td">
                                <p class="font-semibold text-slate-900">{{ $maintenance->vehicle->name }}</p>
                                <p class="font-mono text-xs text-slate-500">{{ $maintenance->vehicle->plate_number }}</p>
                            </td>
                            <td class="td">{{ $maintenance->type }}</td>
                            <td class="td whitespace-nowrap text-xs text-slate-600">{{ $maintenance->start_date->format('d/m/Y') }} — {{ $maintenance->end_date->format('d/m/Y') }}</td>
                            <td class="td font-semibold text-slate-900"><x-money :amount="$maintenance->items->sum('cost')" /></td>
                            <td class="td"><x-status-badge :status="$maintenance->status" /></td>
                            <td class="td">
                                <div class="flex flex-wrap justify-end gap-1.5">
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
                                <td colspan="7" class="bg-indigo-50/60 px-5 py-4">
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
                        <tr><td colspan="7" class="td py-10 text-center text-slate-500">Belum ada maintenance.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $maintenances->links() }}</div>
    </div>
</div>
