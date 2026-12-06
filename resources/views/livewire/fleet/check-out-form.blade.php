<div>
    <x-page-heading title="Check-Out {{ $reservation->reservation_number }}" subtitle="Pemeriksaan unit serah terima dan tanda tangan digital customer.">
        <x-slot:actions>
            <a href="{{ route('reservations.show', $reservation) }}" class="btn btn-secondary">Kembali</a>
        </x-slot:actions>
    </x-page-heading>

    <x-form-errors class="mb-5" />

    @if (! $isEligible)
        <div class="alert-warning">Reservasi harus berstatus Confirmed atau On Rent untuk check-out.</div>
    @elseif ($items === [])
        <div class="alert-info">Tidak ada kendaraan yang menunggu serah terima pada reservasi ini.</div>
    @else
        <form wire:submit="post" class="grid gap-6 xl:grid-cols-3">
            <div class="space-y-6 xl:col-span-2">
                <div class="card">
                    <div class="card-header"><h2 class="font-bold text-slate-900">Data Serah Terima</h2></div>
                    <div class="card-body grid gap-4 sm:grid-cols-2">
                        <div>
                            <x-input-label for="checkout-date" value="Tanggal Check-Out" />
                            <x-text-input id="checkout-date" type="date" wire:model="checkOutDate" />
                            @error('checkOutDate') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <x-input-label value="Customer" />
                            <p class="input bg-slate-50 font-medium text-slate-700">{{ $reservation->customer->name }} — {{ $reservation->customer->phone }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <x-input-label for="checkout-notes" value="Catatan" />
                            <textarea id="checkout-notes" rows="2" class="input" wire:model="notes" placeholder="Catatan serah terima…"></textarea>
                        </div>
                    </div>
                </div>

                @foreach ($reservation->items as $item)
                    @continue(! isset($items[$item->id]))
                    <div class="card overflow-hidden">
                        <div class="card-header bg-slate-50/70">
                            <div>
                                <h2 class="font-bold text-slate-900">{{ $item->vehicle->name }}</h2>
                                <p class="text-xs text-slate-500"><span class="font-mono font-semibold text-slate-700">{{ $item->vehicle->plate_number }}</span> · {{ $item->days }} hari</p>
                            </div>
                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-indigo-200 bg-white px-3 py-1.5 text-sm font-semibold text-indigo-700 shadow-2xs select-none">
                                <input type="checkbox" wire:model="items.{{ $item->id }}.selected" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <span>Serahkan Unit</span>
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
                                <x-text-input wire:model="items.{{ $item->id }}.condition_notes" placeholder="Contoh: goresan ringan di spakbor depan…" />
                            </div>
                        </div>
                    </div>
                @endforeach
                @error('items') <div class="alert-error">{{ $message }}</div> @enderror

                <div class="card overflow-hidden">
                    <div class="card-header">
                        <div>
                            <h2 class="font-bold text-slate-900">Tanda Tangan Customer</h2>
                            <p class="text-xs text-slate-500">Minta customer menandatangani area di bawah ini sebelum posting.</p>
                        </div>
                    </div>
                    <div class="card-body">
                        <div wire:ignore x-data="signaturePad" class="space-y-3">
                            <div class="relative overflow-hidden rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50/50 transition-colors focus-within:border-indigo-400">
                                <canvas x-ref="canvas" class="h-44 w-full cursor-crosshair bg-white/80"></canvas>
                                <span class="pointer-events-none absolute bottom-2 right-3 text-[11px] font-medium text-slate-400">Area Tanda Tangan Digital</span>
                            </div>
                            <div class="flex flex-wrap items-center gap-2.5">
                                <button type="button" x-on:click="clear()" class="btn btn-secondary">Hapus Tanda Tangan</button>
                                <button type="button" x-on:click="$wire.postWithSignature(dataUrl())" class="btn btn-primary">Posting Check-Out</button>
                            </div>
                        </div>
                        @error('signature') <p class="mt-2 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="xl:col-span-1">
                <div class="card sticky top-20 overflow-hidden">
                    <div class="bg-gradient-to-r from-slate-900 to-indigo-950 px-5 py-4 text-white">
                        <h2 class="font-bold">Ringkasan Check-Out</h2>
                    </div>
                    <div class="card-body space-y-3 text-sm">
                        <div class="flex justify-between"><span class="text-slate-500">Customer</span><span class="font-semibold text-slate-900">{{ $reservation->customer->name }}</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Periode</span><span class="font-semibold text-xs text-slate-800">{{ $reservation->start_date->format('d/m/Y') }} — {{ $reservation->end_date->format('d/m/Y') }}</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Kendaraan</span><span class="font-semibold text-slate-900 tabular-nums">{{ count($items) }} unit</span></div>
                        <div class="rounded-xl bg-amber-50 p-3 text-xs text-amber-800">
                            Tanda tangan digital wajib diisi sebelum posting Check-Out.
                        </div>
                    </div>
                </div>
            </div>
        </form>
    @endif
</div>
