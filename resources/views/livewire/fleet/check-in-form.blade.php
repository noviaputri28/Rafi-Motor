<div>
    <x-page-heading title="Check-In {{ $checkOut->check_out_number }}" subtitle="Pemeriksaan kondisi kendaraan yang dikembalikan customer.">
        <x-slot:actions>
            <a href="{{ route('fleet.checkins.index') }}" class="btn btn-secondary">Kembali</a>
        </x-slot:actions>
    </x-page-heading>

    <x-form-errors class="mb-5" />

    @if (! $isEligible)
        <div class="alert-warning">Check-In hanya dapat dilakukan untuk Check-Out yang sudah diposting.</div>
    @elseif ($items === [])
        <div class="alert-info">Semua kendaraan pada check-out ini sudah dikembalikan.</div>
    @else
        <form wire:submit="post" class="grid gap-6 xl:grid-cols-3">
            <div class="space-y-6 xl:col-span-2">
                <div class="card">
                    <div class="card-header"><h2 class="font-bold text-slate-900">Data Pengembalian</h2></div>
                    <div class="card-body grid gap-4 sm:grid-cols-2">
                        <div>
                            <x-input-label for="return-date" value="Tanggal Kembali" />
                            <x-text-input id="return-date" type="date" wire:model="returnDate" />
                            @error('returnDate') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <x-input-label value="Customer" />
                            <p class="input bg-slate-50 font-medium text-slate-700">{{ $checkOut->reservation->customer->name }} — {{ $checkOut->reservation->customer->phone }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <x-input-label for="checkin-notes" value="Catatan" />
                            <textarea id="checkin-notes" rows="2" class="input" wire:model="notes" placeholder="Catatan pengembalian…"></textarea>
                        </div>
                    </div>
                </div>

                @foreach ($checkOut->items as $item)
                    @continue(! isset($items[$item->id]))
                    <div class="card overflow-hidden">
                        <div class="card-header bg-slate-50/70">
                            <div>
                                <h2 class="font-bold text-slate-900">{{ $item->vehicle->name }}</h2>
                                <p class="font-mono text-xs text-slate-500">{{ $item->vehicle->plate_number }}</p>
                            </div>
                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-indigo-200 bg-white px-3 py-1.5 text-sm font-semibold text-indigo-700 shadow-2xs select-none">
                                <input type="checkbox" wire:model="items.{{ $item->id }}.selected" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span>Kembalikan Unit</span>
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
                                <x-text-input wire:model="items.{{ $item->id }}.condition_notes" placeholder="Catatan hasil inspeksi…" />
                            </div>
                        </div>
                    </div>
                @endforeach
                @error('items') <div class="alert-error">{{ $message }}</div> @enderror

                <div class="flex gap-2.5">
                    <x-primary-button>Posting Check-In</x-primary-button>
                    <a href="{{ route('fleet.checkins.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </div>

            <div class="xl:col-span-1">
                <div class="card sticky top-20 overflow-hidden">
                    <div class="bg-gradient-to-r from-slate-900 to-indigo-950 px-5 py-4 text-white">
                        <h2 class="font-bold">Ringkasan Check-In</h2>
                    </div>
                    <div class="card-body space-y-3 text-sm">
                        <div class="flex justify-between"><span class="text-slate-500">Customer</span><span class="font-semibold text-slate-900">{{ $checkOut->reservation->customer->name }}</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Check-Out</span><span class="font-mono text-xs font-semibold text-slate-800">{{ $checkOut->check_out_number }}</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Kendaraan</span><span class="font-semibold text-slate-900 tabular-nums">{{ count($items) }} unit</span></div>
                        <div class="rounded-xl bg-sky-50 p-3 text-xs text-sky-800">
                            Invoice draft dibuat otomatis setelah check-in diposting.
                        </div>
                    </div>
                </div>
            </div>
        </form>
    @endif
</div>
