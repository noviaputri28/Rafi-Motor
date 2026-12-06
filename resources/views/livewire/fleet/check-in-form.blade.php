<div>
    <x-page-heading title="Check-In {{ $checkOut->check_out_number }}" subtitle="Pemeriksaan kendaraan yang dikembalikan customer.">
        <x-slot:actions>
            <a href="{{ route('fleet.checkins.index') }}" class="btn btn-secondary">Kembali</a>
        </x-slot:actions>
    </x-page-heading>

    <x-form-errors class="mb-4" />

    @if (! $isEligible)
        <div class="alert-warning">Check-In hanya dapat dilakukan untuk Check-Out yang sudah diposting.</div>
    @elseif ($items === [])
        <div class="alert-info">Semua kendaraan pada check-out ini sudah dikembalikan.</div>
    @else
        <form wire:submit="post" class="grid gap-6 xl:grid-cols-3">
            <div class="space-y-6 xl:col-span-2">
                <div class="card">
                    <div class="card-header"><h2 class="font-semibold text-slate-900">Data Pengembalian</h2></div>
                    <div class="card-body grid gap-4 sm:grid-cols-2">
                        <div>
                            <x-input-label for="return-date" value="Tanggal Kembali" />
                            <x-text-input id="return-date" type="date" wire:model="returnDate" />
                            @error('returnDate') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <x-input-label value="Customer" />
                            <p class="input bg-slate-50">{{ $checkOut->reservation->customer->name }} — {{ $checkOut->reservation->customer->phone }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <x-input-label for="checkin-notes" value="Catatan" />
                            <textarea id="checkin-notes" rows="2" class="input" wire:model="notes"></textarea>
                        </div>
                    </div>
                </div>

                @foreach ($checkOut->items as $item)
                    @continue(! isset($items[$item->id]))
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h2 class="font-semibold text-slate-900">{{ $item->vehicle->name }}</h2>
                                <p class="text-xs text-slate-500">{{ $item->vehicle->plate_number }}</p>
                            </div>
                            <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                <input type="checkbox" wire:model="items.{{ $item->id }}.selected" class="rounded border-slate-300 text-slate-900 focus:ring-slate-400">
                                Kembalikan
                            </label>
                        </div>
                        <div class="card-body grid gap-4 sm:grid-cols-2">
                            @foreach (['body' => 'Body', 'lights' => 'Lampu', 'tires' => 'Ban', 'brake' => 'Rem'] as $key => $label)
                                <div>
                                    <x-input-label value="{{ $label }}" />
                                    <x-select-input wire:model="items.{{ $item->id }}.checklist.{{ $key }}">
                                        <option value="baik">Baik</option>
                                        <option value="rusak ringan">Rusak Ringan</option>
                                        <option value="rusak berat">Rusak Berat</option>
                                    </x-select-input>
                                </div>
                            @endforeach
                            <div>
                                <x-input-label value="Bahan Bakar" />
                                <x-select-input wire:model="items.{{ $item->id }}.checklist.fuel_level">
                                    <option value="penuh">Penuh</option>
                                    <option value="tiga per empat">3/4</option>
                                    <option value="setengah">1/2</option>
                                    <option value="seperempat">1/4</option>
                                    <option value="kosong">Kosong</option>
                                </x-select-input>
                            </div>
                            <div>
                                <x-input-label value="Hasil Pemeriksaan" />
                                <x-select-input wire:model="items.{{ $item->id }}.result_status">
                                    @foreach ($resultOptions as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </x-select-input>
                            </div>
                            <div>
                                <x-input-label value="Denda Keterlambatan (Rp)" />
                                <x-text-input type="number" min="0" wire:model="items.{{ $item->id }}.late_fee" />
                                @error('items.'.$item->id.'.late_fee') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <x-input-label value="Biaya Kerusakan (Rp)" />
                                <x-text-input type="number" min="0" wire:model="items.{{ $item->id }}.damage_fee" />
                                @error('items.'.$item->id.'.damage_fee') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div class="sm:col-span-2">
                                <x-input-label value="Catatan Kondisi" />
                                <x-text-input wire:model="items.{{ $item->id }}.condition_notes" />
                            </div>
                        </div>
                    </div>
                @endforeach
                @error('items') <div class="alert-error">{{ $message }}</div> @enderror

                <div class="flex gap-2">
                    <x-primary-button>Posting Check-In</x-primary-button>
                    <a href="{{ route('fleet.checkins.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </div>

            <div class="xl:col-span-1">
                <div class="card sticky top-6">
                    <div class="card-header"><h2 class="font-semibold text-slate-900">Ringkasan</h2></div>
                    <div class="card-body space-y-2 text-sm">
                        <div class="flex justify-between"><span class="text-slate-500">Customer</span><span class="font-semibold">{{ $checkOut->reservation->customer->name }}</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Check-Out</span><span class="font-semibold">{{ $checkOut->check_out_number }}</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Kendaraan</span><span class="font-semibold">{{ count($items) }} unit</span></div>
                        <p class="pt-2 text-xs text-slate-500">Invoice draft dibuat otomatis setelah check-in diposting.</p>
                    </div>
                </div>
            </div>
        </form>
    @endif
</div>
