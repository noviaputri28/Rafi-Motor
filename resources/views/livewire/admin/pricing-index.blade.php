<div>
    <x-page-heading title="Paket & Add-on" subtitle="Atur diskon paket sewa dan tarif layanan tambahan." />

    <x-form-errors class="mb-5" />

    <div class="grid gap-6 xl:grid-cols-2">
        <div class="card overflow-hidden">
            <div class="card-header">
                <h2 class="font-bold text-slate-900">Paket Rental</h2>
                <x-primary-button wire:click="createPackage" class="btn-sm">Tambah Paket</x-primary-button>
            </div>

            @if ($showPackageForm)
                <form wire:submit="savePackage" class="grid gap-4 border-b border-slate-100 bg-slate-50/70 p-5 sm:grid-cols-2">
                    <div>
                        <x-input-label for="package-name" value="Nama Paket" />
                        <x-text-input id="package-name" wire:model="packageName" />
                        @error('packageName') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <x-input-label for="package-min-days" value="Minimal Hari" />
                        <x-text-input id="package-min-days" type="number" min="1" wire:model="minDays" />
                        @error('minDays') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <x-input-label for="package-discount" value="Diskon (%)" />
                        <x-text-input id="package-discount" type="number" step="0.01" min="0" max="100" wire:model="discountPercent" />
                        @error('discountPercent') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <label class="inline-flex cursor-pointer items-center gap-2 self-end pb-2 text-sm font-medium text-slate-700 select-none">
                        <input type="checkbox" wire:model="packageActive" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <span>Aktif</span>
                    </label>
                    <div class="flex gap-2 sm:col-span-2">
                        <x-primary-button>Simpan Paket</x-primary-button>
                        <x-secondary-button wire:click="resetPackageForm">Batal</x-secondary-button>
                    </div>
                </form>
            @endif

            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="th">Paket</th>
                            <th class="th">Min. Hari</th>
                            <th class="th">Diskon</th>
                            <th class="th">Status</th>
                            <th class="th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($packages as $package)
                            <tr class="transition-colors hover:bg-slate-50/80">
                                <td class="td font-semibold text-slate-900">{{ $package->name }}</td>
                                <td class="td tabular-nums">{{ $package->min_days }} hari</td>
                                <td class="td font-bold text-emerald-700 tabular-nums">{{ rtrim(rtrim((string) $package->discount_percent, '0'), '.') }}%</td>
                                <td class="td">
                                    <span class="badge {{ $package->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current opacity-80" aria-hidden="true"></span>
                                        {{ $package->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="td">
                                    <div class="flex justify-end gap-1.5">
                                        <button type="button" wire:click="editPackage({{ $package->id }})" class="btn btn-secondary btn-sm">Edit</button>
                                        <button type="button" wire:click="togglePackage({{ $package->id }})" class="btn btn-secondary btn-sm">
                                            {{ $package->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="card-header">
                <h2 class="font-bold text-slate-900">Add-on</h2>
                <x-primary-button wire:click="createAddon" class="btn-sm">Tambah Add-on</x-primary-button>
            </div>

            @if ($showAddonForm)
                <form wire:submit="saveAddon" class="grid gap-4 border-b border-slate-100 bg-slate-50/70 p-5 sm:grid-cols-2">
                    <div>
                        <x-input-label for="addon-name" value="Nama Add-on" />
                        <x-text-input id="addon-name" wire:model="addonName" />
                        @error('addonName') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <x-input-label for="addon-price" value="Harga per Hari (Rp)" />
                        <x-text-input id="addon-price" type="number" min="0" wire:model="pricePerDay" />
                        @error('pricePerDay') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <x-input-label for="addon-description" value="Deskripsi" />
                        <x-text-input id="addon-description" wire:model="addonDescription" />
                    </div>
                    <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-slate-700 select-none">
                        <input type="checkbox" wire:model="addonActive" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <span>Aktif</span>
                    </label>
                    <div class="flex gap-2 sm:col-span-2">
                        <x-primary-button>Simpan Add-on</x-primary-button>
                        <x-secondary-button wire:click="resetAddonForm">Batal</x-secondary-button>
                    </div>
                </form>
            @endif

            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="th">Add-on</th>
                            <th class="th">Harga/Hari</th>
                            <th class="th">Status</th>
                            <th class="th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($addons as $addon)
                            <tr class="transition-colors hover:bg-slate-50/80">
                                <td class="td">
                                    <p class="font-semibold text-slate-900">{{ $addon->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $addon->description ?? '-' }}</p>
                                </td>
                                <td class="td font-bold text-slate-900"><x-money :amount="$addon->price_per_day" /></td>
                                <td class="td">
                                    <span class="badge {{ $addon->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current opacity-80" aria-hidden="true"></span>
                                        {{ $addon->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="td">
                                    <div class="flex justify-end gap-1.5">
                                        <button type="button" wire:click="editAddon({{ $addon->id }})" class="btn btn-secondary btn-sm">Edit</button>
                                        <button type="button" wire:click="toggleAddon({{ $addon->id }})" class="btn btn-secondary btn-sm">
                                            {{ $addon->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
