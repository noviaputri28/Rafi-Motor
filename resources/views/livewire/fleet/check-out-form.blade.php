<div>
    <x-page-heading title="Check-Out {{ $reservation->reservation_number }}" subtitle="Serah terima kendaraan dan tanda tangan customer.">
        <x-slot:actions>
            <a href="{{ route('reservations.show', $reservation) }}" class="btn btn-secondary">Kembali</a>
        </x-slot:actions>
    </x-page-heading>

    <x-form-errors class="mb-4" />

    @if (! $isEligible)
        <div class="alert-warning">Reservasi harus berstatus Confirmed atau On Rent untuk check-out.</div>
    @elseif ($items === [])
        <div class="alert-info">Tidak ada kendaraan yang menunggu serah terima pada reservasi ini.</div>
    @else
        <form wire:submit="post" class="grid gap-6 xl:grid-cols-3">
            <div class="space-y-6 xl:col-span-2">
                <div class="card">
                    <div class="card-header"><h2 class="font-semibold text-slate-900">Data Serah Terima</h2></div>
                    <div class="card-body grid gap-4 sm:grid-cols-2">
                        <div>
                            <x-input-label for="checkout-date" value="Tanggal Check-Out" />
                            <x-text-input id="checkout-date" type="date" wire:model="checkOutDate" />
                            @error('checkOutDate') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <x-input-label value="Customer" />
                            <p class="input bg-slate-50">{{ $reservation->customer->name }} — {{ $reservation->customer->phone }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <x-input-label for="checkout-notes" value="Catatan" />
                            <textarea id="checkout-notes" rows="2" class="input" wire:model="notes"></textarea>
                        </div>
                    </div>
                </div>

                @foreach ($reservation->items as $item)
                    @continue(! isset($items[$item->id]))
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h2 class="font-semibold text-slate-900">{{ $item->vehicle->name }}</h2>
                                <p class="text-xs text-slate-500">{{ $item->vehicle->plate_number }} · {{ $item->days }} hari</p>
                            </div>
                            <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
                                <input type="checkbox" wire:model="items.{{ $item->id }}.selected" class="rounded border-slate-300 text-slate-900 focus:ring-slate-400">
                                Serahkan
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
                            <div class="sm:col-span-2">
                                <x-input-label value="Catatan Kondisi" />
                                <x-text-input wire:model="items.{{ $item->id }}.condition_notes" />
                            </div>
                        </div>
                    </div>
                @endforeach
                @error('items') <div class="alert-error">{{ $message }}</div> @enderror

                <div class="card">
                    <div class="card-header"><h2 class="font-semibold text-slate-900">Tanda Tangan Customer</h2></div>
                    <div class="card-body">
                        <div wire:ignore x-data="signaturePad" class="space-y-3">
                            <canvas x-ref="canvas" class="h-40 w-full rounded-lg border border-slate-300 bg-white"></canvas>
                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button" x-on:click="clear()" class="btn btn-secondary">Hapus Tanda Tangan</button>
                                <button type="button" x-on:click="$wire.postWithSignature(dataUrl())" class="btn btn-primary">Posting Check-Out</button>
                            </div>
                        </div>
                        @error('signature') <p class="mt-2 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="xl:col-span-1">
                <div class="card sticky top-6">
                    <div class="card-header"><h2 class="font-semibold text-slate-900">Ringkasan</h2></div>
                    <div class="card-body space-y-2 text-sm">
                        <div class="flex justify-between"><span class="text-slate-500">Customer</span><span class="font-semibold">{{ $reservation->customer->name }}</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Periode</span><span class="font-semibold text-xs">{{ $reservation->start_date->format('d/m/Y') }} — {{ $reservation->end_date->format('d/m/Y') }}</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Kendaraan</span><span class="font-semibold">{{ count($items) }} unit</span></div>
                        <p class="pt-2 text-xs text-slate-500">Tanda tangan digital wajib diisi sebelum posting.</p>
                    </div>
                </div>
            </div>
        </form>
    @endif
</div>
