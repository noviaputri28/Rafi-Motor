<div>
    <x-page-heading title="Kendaraan" subtitle="Kelola armada mobil dan motor Rafi Motor.">
        <x-slot:actions>
            <x-primary-button wire:click="create">Tambah Kendaraan</x-primary-button>
        </x-slot:actions>
    </x-page-heading>

    <x-form-errors class="mb-4" />

    @if ($showForm)
        <div class="card mb-6">
            <div class="card-header">
                <h2 class="font-semibold text-slate-900">{{ $editingId ? 'Edit Kendaraan' : 'Kendaraan Baru' }}</h2>
                <button type="button" wire:click="resetForm" class="text-sm text-slate-500 hover:text-slate-800">Tutup</button>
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
                    <input id="vehicle-photos" type="file" accept="image/*" multiple wire:model="photos" class="input file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-slate-700">
                    @error('photos.*') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    <div wire:loading wire:target="photos" class="mt-1 text-xs text-slate-500">Mengunggah foto...</div>
                </div>

                @if ($editingVehicle && $editingVehicle->galleries->isNotEmpty())
                    <div class="sm:col-span-3">
                        <p class="label">Foto Saat Ini</p>
                        <div class="flex flex-wrap gap-3">
                            @foreach ($editingVehicle->galleries as $gallery)
                                <div class="w-32 overflow-hidden rounded-lg border border-slate-200">
                                    <img src="{{ $gallery->url() }}" alt="{{ $gallery->caption }}" class="h-20 w-full object-cover">
                                    <button type="button" wire:click="removePhoto({{ $gallery->id }})" wire:confirm="Hapus foto ini?" class="w-full bg-rose-50 px-2 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-100">Hapus</button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="flex items-end gap-2 sm:col-span-3">
                    <x-primary-button>Simpan</x-primary-button>
                    <x-secondary-button wire:click="resetForm">Batal</x-secondary-button>
                </div>
            </form>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h2 class="font-semibold text-slate-900">Daftar Kendaraan</h2>
            <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <x-text-input wire:model.live.debounce.300ms="search" placeholder="Cari nama, merek, plat..." class="sm:w-64" />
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
                <thead class="bg-slate-50">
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
                        <tr>
                            <td class="td">
                                <div class="flex items-center gap-3">
                                    @if ($vehicle->primaryGallery)
                                        <img src="{{ $vehicle->primaryGallery->url() }}" alt="{{ $vehicle->name }}" class="h-12 w-16 rounded-lg object-cover">
                                    @else
                                        <div class="flex h-12 w-16 items-center justify-center rounded-lg bg-slate-100 text-xs text-slate-400">No foto</div>
                                    @endif
                                    <div>
                                        <p class="font-medium text-slate-900">{{ $vehicle->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $vehicle->brand }} · {{ $vehicle->plate_number }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="td">{{ $vehicle->category->name }}</td>
                            <td class="td"><x-money :amount="$vehicle->daily_rate" /></td>
                            <td class="td"><x-status-badge :status="$vehicle->status" /></td>
                            <td class="td">
                                <div class="flex justify-end gap-2">
                                    <button type="button" wire:click="edit({{ $vehicle->id }})" class="btn btn-secondary btn-sm">Edit</button>
                                    <button type="button" wire:click="delete({{ $vehicle->id }})" wire:confirm="Hapus kendaraan ini?" class="btn btn-danger btn-sm">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="td text-center text-slate-500">Tidak ada kendaraan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $vehicles->links() }}</div>
    </div>
</div>
