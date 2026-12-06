<div>
    <x-page-heading title="Kendaraan" subtitle="Kelola armada mobil dan motor Rafi Motor beserta foto dan tarifnya.">
        <x-slot:actions>
            <x-primary-button wire:click="create">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Tambah Kendaraan</span>
            </x-primary-button>
        </x-slot:actions>
    </x-page-heading>

    <x-form-errors class="mb-5" />

    @if ($showForm)
        <div class="card mb-6 overflow-hidden">
            <div class="card-header bg-slate-50/70">
                <h2 class="font-bold text-slate-900">{{ $editingId ? 'Edit Kendaraan' : 'Kendaraan Baru' }}</h2>
                <button type="button" wire:click="resetForm" class="btn btn-secondary btn-sm">Tutup</button>
            </div>
            <form wire:submit="save" class="card-body grid gap-4 sm:grid-cols-3">
                <div>
                    <x-input-label for="vehicle-category" value="Kategori" />
                    <x-select-input id="vehicle-category" wire:model="categoryId">
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </x-select-input>
                    @error('categoryId') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <x-input-label for="vehicle-name" value="Nama Kendaraan" />
                    <x-text-input id="vehicle-name" wire:model="name" />
                    @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <x-input-label for="vehicle-brand" value="Merek" />
                    <x-text-input id="vehicle-brand" wire:model="brand" />
                    @error('brand') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <x-input-label for="vehicle-plate" value="Nomor Polisi" />
                    <x-text-input id="vehicle-plate" wire:model="plateNumber" placeholder="DK 1234 XX" />
                    @error('plateNumber') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <x-input-label for="vehicle-color" value="Warna" />
                    <x-text-input id="vehicle-color" wire:model="color" />
                </div>
                <div>
                    <x-input-label for="vehicle-year" value="Tahun" />
                    <x-text-input id="vehicle-year" type="number" wire:model="year" />
                    @error('year') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <x-input-label for="vehicle-rate" value="Tarif Harian (Rp)" />
                    <x-text-input id="vehicle-rate" type="number" min="0" wire:model="dailyRate" />
                    @error('dailyRate') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <x-input-label for="vehicle-status" value="Status" />
                    <x-select-input id="vehicle-status" wire:model="status">
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </x-select-input>
                </div>
                <div class="sm:col-span-3">
                    <x-input-label for="vehicle-description" value="Deskripsi" />
                    <textarea id="vehicle-description" rows="2" class="input" wire:model="description"></textarea>
                </div>
                <div class="sm:col-span-3">
                    <x-input-label for="vehicle-photos" value="Tambah Foto" />
                    <input id="vehicle-photos" type="file" accept="image/*" multiple wire:model="photos" class="input py-1.5 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
                    @error('photos.*') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    <div wire:loading wire:target="photos" class="mt-1.5 text-xs font-medium text-indigo-600">Mengunggah foto…</div>
                </div>

                @if ($editingVehicle && $editingVehicle->galleries->isNotEmpty())
                    <div class="sm:col-span-3">
                        <p class="label">Foto Saat Ini</p>
                        <div class="flex flex-wrap gap-3">
                            @foreach ($editingVehicle->galleries as $gallery)
                                <div class="w-36 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
                                    <img src="{{ $gallery->url() }}" alt="{{ $gallery->caption }}" class="h-24 w-full object-cover">
                                    <button type="button" wire:click="removePhoto({{ $gallery->id }})" wire:confirm="Hapus foto ini?" class="w-full bg-rose-50 px-2 py-1.5 text-xs font-semibold text-rose-700 transition-colors hover:bg-rose-100">Hapus</button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="flex items-end gap-2.5 sm:col-span-3">
                    <x-primary-button>Simpan</x-primary-button>
                    <x-secondary-button wire:click="resetForm">Batal</x-secondary-button>
                </div>
            </form>
        </div>
    @endif

    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="font-bold text-slate-900">Daftar Kendaraan</h2>
            <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <div class="relative sm:w-64">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                    <x-text-input wire:model.live.debounce.300ms="search" placeholder="Cari nama, merek, plat…" class="pl-9" />
                </div>
                <x-select-input wire:model.live="categoryFilter" class="sm:w-40">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </x-select-input>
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
                        <th class="th">Kendaraan</th>
                        <th class="th">Kategori</th>
                        <th class="th">Tarif/Hari</th>
                        <th class="th">Status</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($vehicles as $vehicle)
                        <tr class="transition-colors hover:bg-slate-50/80">
                            <td class="td">
                                <div class="flex items-center gap-3.5">
                                    @if ($vehicle->primaryGallery)
                                        <img src="{{ $vehicle->primaryGallery->url() }}" alt="{{ $vehicle->name }}" class="h-12 w-16 shrink-0 rounded-xl object-cover ring-1 ring-slate-200">
                                    @else
                                        <div class="flex h-12 w-16 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-[11px] font-medium text-slate-400">No foto</div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $vehicle->name }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">{{ $vehicle->brand }} · <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono font-semibold text-slate-700">{{ $vehicle->plate_number }}</span></p>
                                    </div>
                                </div>
                            </td>
                            <td class="td">{{ $vehicle->category->name }}</td>
                            <td class="td font-bold text-slate-900"><x-money :amount="$vehicle->daily_rate" /></td>
                            <td class="td"><x-status-badge :status="$vehicle->status" /></td>
                            <td class="td">
                                <div class="flex justify-end gap-1.5">
                                    <button type="button" wire:click="edit({{ $vehicle->id }})" class="btn btn-secondary btn-sm">Edit</button>
                                    <button type="button" wire:click="delete({{ $vehicle->id }})" wire:confirm="Hapus kendaraan ini?" class="btn btn-danger btn-sm">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="td py-10 text-center text-slate-500">Tidak ada kendaraan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $vehicles->links() }}</div>
    </div>
</div>
