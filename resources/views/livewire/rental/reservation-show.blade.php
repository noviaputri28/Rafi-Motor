<div>
    <x-page-heading title="Reservasi {{ $reservation->reservation_number }}" subtitle="Detail reservasi, serah terima, dan tagihan.">
        <x-slot:actions>
            @if ($canEdit)
                <a href="{{ route('rental.reservations.edit', $reservation) }}" class="btn btn-secondary">Edit Draft</a>
            @endif
            @if ($canConfirm)
                <button type="button" wire:click="confirm" wire:confirm="Konfirmasi reservasi ini?" class="btn btn-success">Konfirmasi</button>
            @endif
            @if ($canCancel)
                <button type="button" wire:click="cancel" wire:confirm="Batalkan reservasi ini?" class="btn btn-danger">Batalkan</button>
            @endif
            @if (auth()->user()->hasRole('admin') || auth()->user()->hasRole('fleet'))
                @if (in_array($reservation->status, [\App\Enums\ReservationStatus::Confirmed, \App\Enums\ReservationStatus::OnRent], true))
                    <a href="{{ route('fleet.checkouts.create', $reservation) }}" class="btn btn-primary">Check-Out</a>
                @endif
            @endif
        </x-slot:actions>
    </x-page-heading>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <div class="card">
                <div class="card-header">
                    <h2 class="font-semibold text-slate-900">Informasi Reservasi</h2>
                    <x-status-badge :status="$reservation->status" />
                </div>
                <div class="card-body grid gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-500">Customer</p>
                        <p class="font-semibold text-slate-900">{{ $reservation->customer->name }}</p>
                        <p class="text-slate-500">{{ $reservation->customer->phone }}</p>
                        @if (auth()->user()->isInternal() && $reservation->customer->ktp_photo_path)
                            <a href="{{ route('files.ktp', $reservation->customer) }}" target="_blank" class="text-xs font-semibold underline">Lihat KTP</a>
                        @endif
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-500">Periode Sewa</p>
                        <p class="font-semibold text-slate-900">{{ $reservation->start_date->format('d M Y') }} — {{ $reservation->end_date->format('d M Y') }}</p>
                        <p class="text-slate-500">{{ $reservation->items->first()?->days ?? 0 }} hari</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-500">Paket</p>
                        <p class="font-semibold text-slate-900">{{ $reservation->package?->name ?? 'Tanpa paket' }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-500">Dibuat Oleh</p>
                        <p class="font-semibold text-slate-900">{{ $reservation->creator?->name ?? '-' }}</p>
                        <p class="text-slate-500">{{ $reservation->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    @if ($reservation->notes)
                        <div class="sm:col-span-2">
                            <p class="text-xs uppercase tracking-wide text-slate-500">Catatan</p>
                            <p class="whitespace-pre-line text-slate-700">{{ $reservation->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2 class="font-semibold text-slate-900">Kendaraan</h2></div>
                <div class="overflow-x-auto">
                    <table class="table">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="th">Kendaraan</th>
                                <th class="th">Hari</th>
                                <th class="th">Tarif/Hari</th>
                                <th class="th">Subtotal</th>
                                <th class="th">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($reservation->items as $item)
                                <tr>
                                    <td class="td">
                                        <p class="font-medium text-slate-900">{{ $item->vehicle->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $item->vehicle->plate_number }}</p>
                                    </td>
                                    <td class="td">{{ $item->days }}</td>
                                    <td class="td"><x-money :amount="$item->daily_rate" /></td>
                                    <td class="td"><x-money :amount="$item->subtotal" /></td>
                                    <td class="td"><x-status-badge :status="$item->status" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($reservation->addons->isNotEmpty())
                <div class="card">
                    <div class="card-header"><h2 class="font-semibold text-slate-900">Add-on</h2></div>
                    <div class="overflow-x-auto">
                        <table class="table">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="th">Add-on</th>
                                    <th class="th">Qty</th>
                                    <th class="th">Harga/Hari</th>
                                    <th class="th">Hari</th>
                                    <th class="th">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach ($reservation->addons as $addon)
                                    <tr>
                                        <td class="td font-medium text-slate-900">{{ $addon->addon->name }}</td>
                                        <td class="td">{{ $addon->quantity }}</td>
                                        <td class="td"><x-money :amount="$addon->price_per_day" /></td>
                                        <td class="td">{{ $addon->days }}</td>
                                        <td class="td"><x-money :amount="$addon->amount" /></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <div class="card">
                <div class="card-header"><h2 class="font-semibold text-slate-900">Serah Terima</h2></div>
                <div class="divide-y divide-slate-100">
                    @forelse ($reservation->checkOuts as $checkOut)
                        <div class="px-5 py-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $checkOut->check_out_number }}</p>
                                    <p class="text-xs text-slate-500">{{ $checkOut->check_out_date->format('d/m/Y') }} · oleh {{ $checkOut->user?->name }}</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <x-status-badge :status="$checkOut->status" />
                                    @if ($checkOut->customer_signature_path)
                                        <a href="{{ route('files.signature', $checkOut) }}" target="_blank" class="text-xs font-semibold underline">Tanda tangan</a>
                                    @endif
                                </div>
                            </div>
                            <ul class="mt-2 space-y-1 text-sm text-slate-600">
                                @foreach ($checkOut->items as $item)
                                    <li>
                                        {{ $item->vehicle->name }} ({{ $item->vehicle->plate_number }})
                                        @if ($item->condition_notes) — {{ $item->condition_notes }} @endif
                                    </li>
                                @endforeach
                            </ul>
                            @foreach ($checkOut->checkIns as $checkIn)
                                <div class="mt-3 rounded-lg bg-slate-50 px-3 py-2 text-sm">
                                    <div class="flex items-center justify-between">
                                        <span class="font-semibold text-slate-800">Check-In {{ $checkIn->check_in_number }}</span>
                                        <x-status-badge :status="$checkIn->status" />
                                    </div>
                                    <ul class="mt-1 space-y-1 text-xs text-slate-600">
                                        @foreach ($checkIn->items as $item)
                                            <li>{{ $item->vehicle->name }} — hasil {{ $item->result_status->label() }} · denda telat <x-money :amount="$item->late_fee" /> · kerusakan <x-money :amount="$item->damage_fee" /></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    @empty
                        <div class="px-5 py-6 text-center text-sm text-slate-500">Belum ada serah terima.</div>
                    @endforelse
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2 class="font-semibold text-slate-900">Invoice</h2></div>
                <div class="divide-y divide-slate-100">
                    @forelse ($reservation->invoices as $invoice)
                        <div class="flex flex-wrap items-center justify-between gap-2 px-5 py-3">
                            <div>
                                <a href="{{ route('invoices.show', $invoice) }}" class="font-semibold text-slate-900">{{ $invoice->invoice_number }}</a>
                                <p class="text-xs text-slate-500">Total <x-money :amount="$invoice->total_amount" /> · dibayar <x-money :amount="$invoice->paid_amount" /></p>
                            </div>
                            <x-status-badge :status="$invoice->status" />
                        </div>
                    @empty
                        <div class="px-5 py-6 text-center text-sm text-slate-500">Invoice dibuat otomatis setelah Check-In.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card">
                <div class="card-header"><h2 class="font-semibold text-slate-900">Total Biaya</h2></div>
                <div class="card-body space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-slate-500">Subtotal</span><span class="font-semibold"><x-money :amount="$reservation->subtotal" /></span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Diskon</span><span class="font-semibold text-emerald-700">- <x-money :amount="$reservation->discount_total" /></span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Add-on</span><span class="font-semibold"><x-money :amount="$reservation->addon_total" /></span></div>
                    <div class="flex justify-between border-t border-slate-200 pt-2 text-base"><span class="font-semibold">Total</span><span class="font-bold"><x-money :amount="$reservation->total_amount" /></span></div>
                    <div class="flex justify-between text-xs text-slate-500"><span>Deposit jaminan</span><span><x-money :amount="$reservation->deposit_amount" /></span></div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2 class="font-semibold text-slate-900">Deposit</h2></div>
                <div class="card-body text-sm">
                    @if ($reservation->deposit)
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-semibold text-slate-900"><x-money :amount="$reservation->deposit->amount" /></p>
                                <p class="text-xs text-slate-500">Ditahan {{ $reservation->deposit->held_at?->format('d/m/Y H:i') ?? '-' }}</p>
                            </div>
                            <x-status-badge :status="$reservation->deposit->status" />
                        </div>
                        @if ($reservation->deposit->settled_at)
                            <p class="mt-2 text-xs text-slate-500">Diselesaikan {{ $reservation->deposit->settled_at->format('d/m/Y H:i') }}</p>
                        @endif
                    @else
                        <p class="text-slate-500">Tidak ada deposit.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
