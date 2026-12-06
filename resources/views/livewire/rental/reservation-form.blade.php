<div>
    <x-page-heading
        title="{{ $reservation ? 'Edit Reservasi '.$reservation->reservation_number : 'Reservasi Baru' }}"
        subtitle="Lengkapi data sewa, pilih kendaraan, dan periksa estimasi biaya."
    />

    <x-form-errors class="mb-4" />

    <form wire:submit="save" class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <div class="card">
                <div class="card-header"><h2 class="font-semibold text-slate-900">Data Sewa</h2></div>
                <div class="card-body grid gap-4 sm:grid-cols-2">
                    @if (! $isCustomer)
                        <div class="sm:col-span-2">
                            <x-input-label for="reservation-customer" value="Customer" />
                            <x-select-input id="reservation-customer" wire:model="customerId">
                                <option value="">Pilih customer</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }} — {{ $customer->phone }}</option>
                                @endforeach
                            </x-select-input>
                            @error('customerId') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    @endif
                    <div>
                        <x-input-label for="reservation-start" value="Tanggal Mulai" />
                        <x-text-input id="reservation-start" type="date" wire:model.live="startDate" />
                        @error('startDate') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <x-input-label for="reservation-end" value="Tanggal Selesai" />
                        <x-text-input id="reservation-end" type="date" wire:model.live="endDate" />
                        @error('endDate') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <x-input-label for="reservation-package" value="Paket Sewa" />
                        <x-select-input id="reservation-package" wire:model.live="packageId">
                            <option value="">Tanpa paket</option>
                            @foreach ($packages as $package)
                                <option value="{{ $package->id }}">{{ $package->label() }}</option>
                            @endforeach
                        </x-select-input>
                        @error('package_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <x-input-label for="reservation-deposit" value="Deposit Jaminan (Rp)" />
                        <x-text-input id="reservation-deposit" type="number" min="0" wire:model="depositAmount" />
                        @error('depositAmount') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <x-input-label for="reservation-notes" value="Catatan" />
                        <textarea id="reservation-notes" rows="2" class="input" wire:model="notes"></textarea>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="font-semibold text-slate-900">Pilih Kendaraan</h2>
                    <x-select-input wire:model.live="categoryFilter" class="w-40">
                        <option value="">Semua kategori</option>
                        @foreach (\App\Models\Category::orderBy('name')->get() as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </x-select-input>
                </div>
                <div class="overflow-x-auto">
                    <table class="table">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="th w-12"></th>
                                <th class="th">Kendaraan</th>
                                <th class="th">Kategori</th>
                                <th class="th">Tarif/Hari</th>
                                <th class="th">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($availableVehicles as $vehicle)
                                <tr>
                                    <td class="td">
                                        <input type="checkbox" value="{{ $vehicle->id }}" wire:model.live="selectedVehicleIds" class="rounded border-slate-300 text-slate-900 focus:ring-slate-400">
                                    </td>
                                    <td class="td">
                                        <p class="font-medium text-slate-900">{{ $vehicle->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $vehicle->brand }} · {{ $vehicle->plate_number }}</p>
                                    </td>
                                    <td class="td">{{ $vehicle->category->name }}</td>
                                    <td class="td"><x-money :amount="$vehicle->daily_rate" /></td>
                                    <td class="td"><x-status-badge :status="$vehicle->status" /></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="td text-center text-slate-500">Tidak ada kendaraan tersedia pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @error('selectedVehicleIds') <p class="px-5 py-3 text-xs text-rose-600">{{ $message }}</p> @enderror

                @if ($selectedVehicles->isNotEmpty())
                    <div class="border-t border-slate-100 bg-slate-50 px-5 py-3">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Kendaraan terpilih</p>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach ($selectedVehicles as $vehicle)
                                <span class="badge bg-white text-slate-700 ring-1 ring-slate-200">{{ $vehicle->displayName() }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="card">
                <div class="card-header"><h2 class="font-semibold text-slate-900">Add-on</h2></div>
                <div class="card-body grid gap-3 sm:grid-cols-2">
                    @foreach ($addons as $addon)
                        <div class="flex items-center justify-between gap-3 rounded-lg border border-slate-200 px-3 py-2">
                            <div>
                                <p class="text-sm font-medium text-slate-900">{{ $addon->name }}</p>
                                <p class="text-xs text-slate-500"><x-money :amount="$addon->price_per_day" /> / hari</p>
                            </div>
                            <input type="number" min="0" wire:model.live="addonQuantities.{{ $addon->id }}" class="input w-20 text-center">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="xl:col-span-1">
            <div class="card sticky top-6">
                <div class="card-header"><h2 class="font-semibold text-slate-900">Ringkasan Biaya</h2></div>
                <div class="card-body space-y-3 text-sm">
                    @if ($quoteError)
                        <div class="alert-warning">{{ $quoteError }}</div>
                    @endif

                    @if ($quote)
                        <div class="flex justify-between"><span class="text-slate-500">Durasi</span><span class="font-semibold">{{ $quote['days'] }} hari</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Subtotal sewa</span><span class="font-semibold"><x-money :amount="$quote['subtotal']" /></span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Diskon paket</span><span class="font-semibold text-emerald-700">- <x-money :amount="$quote['discount_total']" /></span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Add-on</span><span class="font-semibold"><x-money :amount="$quote['addon_total']" /></span></div>
                        <div class="border-t border-slate-200 pt-3">
                            <div class="flex justify-between text-base"><span class="font-semibold text-slate-900">Total</span><span class="font-bold text-slate-900"><x-money :amount="$quote['total_amount']" /></span></div>
                            <div class="mt-1 flex justify-between text-xs text-slate-500"><span>Deposit (terpisah)</span><span><x-money :amount="$depositAmount ?: 0" /></span></div>
                        </div>
                    @else
                        <p class="text-slate-500">Pilih kendaraan dan periode untuk melihat estimasi.</p>
                    @endif

                    <div class="space-y-2 pt-3">
                        <button type="submit" class="btn btn-primary w-full">{{ $reservation ? 'Simpan Perubahan' : 'Simpan sebagai Draft' }}</button>
                        <a href="{{ $reservation ? route('reservations.show', $reservation) : ($isCustomer ? route('portal.reservations') : route('rental.reservations.index')) }}" class="btn btn-secondary w-full">Batal</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
