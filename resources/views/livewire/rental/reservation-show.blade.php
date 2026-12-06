<div>
    <x-page-heading title="Reservasi {{ $reservation->reservation_number }}" subtitle="Detail reservasi, alur serah terima, dan tagihan.">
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

    @php
        $steps = ['draft' => 'Draft', 'confirmed' => 'Dikonfirmasi', 'on_rent' => 'Sedang Disewa', 'completed' => 'Selesai', 'closed' => 'Ditutup'];
        $stepKeys = array_keys($steps);
        $currentIndex = array_search($reservation->status->value, $stepKeys, true);
    @endphp

    @if ($reservation->status === \App\Enums\ReservationStatus::Cancelled)
        <div class="alert-error mb-6 flex items-center gap-2.5">
            <svg class="h-5 w-5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22Z" clip-rule="evenodd" /></svg>
            <span>Reservasi ini berstatus <strong>Dibatalkan</strong>.</span>
        </div>
    @else
        <div class="card mb-6 p-4 sm:p-5">
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-5">
                @foreach ($steps as $key => $label)
                    @php
                        $idx = array_search($key, $stepKeys, true);
                        $done = $currentIndex !== false && $idx <= $currentIndex;
                        $current = $currentIndex === $idx;
                    @endphp
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-xs font-bold {{ $current ? 'bg-indigo-600 text-white ring-4 ring-indigo-100' : ($done ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-400') }}">
                            @if ($done && ! $current)
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" /></svg>
                            @else
                                {{ $idx + 1 }}
                            @endif
                        </div>
                        <span class="text-xs font-semibold {{ $current ? 'text-indigo-700' : ($done ? 'text-slate-900' : 'text-slate-400') }}">{{ $label }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <div class="card">
                <div class="card-header">
                    <h2 class="font-bold text-slate-900">Informasi Reservasi</h2>
                    <x-status-badge :status="$reservation->status" />
                </div>
                <div class="card-body grid gap-5 text-sm sm:grid-cols-2">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Customer</p>
                        <p class="mt-1 font-bold text-slate-900">{{ $reservation->customer->name }}</p>
                        <p class="text-slate-500">{{ $reservation->customer->phone }}</p>
                        @if (auth()->user()->isInternal() && $reservation->customer->ktp_photo_path)
                            <a href="{{ route('files.ktp', $reservation->customer) }}" target="_blank" class="mt-1 inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 underline">Lihat Foto KTP</a>
                        @endif
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Periode Sewa</p>
                        <p class="mt-1 font-bold text-slate-900">{{ $reservation->start_date->format('d M Y') }} — {{ $reservation->end_date->format('d M Y') }}</p>
                        <p class="text-slate-500">{{ $reservation->items->first()?->days ?? 0 }} hari sewa</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Paket</p>
                        <p class="mt-1 font-semibold text-slate-900">{{ $reservation->package?->name ?? 'Tanpa paket' }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Dibuat Oleh</p>
                        <p class="mt-1 font-semibold text-slate-900">{{ $reservation->creator?->name ?? '-' }}</p>
                        <p class="text-xs text-slate-500">{{ $reservation->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    @if ($reservation->notes)
                        <div class="rounded-xl bg-slate-50 p-3.5 sm:col-span-2">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Catatan</p>
                            <p class="mt-1 whitespace-pre-line text-slate-700">{{ $reservation->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card overflow-hidden">
                <div class="card-header"><h2 class="font-bold text-slate-900">Kendaraan</h2></div>
                <div class="overflow-x-auto">
                    <table class="table">
                        <thead>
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
                                <tr class="hover:bg-slate-50/80">
                                    <td class="td">
                                        <p class="font-semibold text-slate-900">{{ $item->vehicle->name }}</p>
                                        <p class="font-mono text-xs text-slate-500">{{ $item->vehicle->plate_number }}</p>
                                    </td>
                                    <td class="td tabular-nums">{{ $item->days }}</td>
                                    <td class="td"><x-money :amount="$item->daily_rate" /></td>
                                    <td class="td font-semibold text-slate-900"><x-money :amount="$item->subtotal" /></td>
                                    <td class="td"><x-status-badge :status="$item->status" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($reservation->addons->isNotEmpty())
                <div class="card overflow-hidden">
                    <div class="card-header"><h2 class="font-bold text-slate-900">Add-on</h2></div>
                    <div class="overflow-x-auto">
                        <table class="table">
                            <thead>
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
                                        <td class="td font-semibold text-slate-900">{{ $addon->addon->name }}</td>
                                        <td class="td tabular-nums">{{ $addon->quantity }}</td>
                                        <td class="td"><x-money :amount="$addon->price_per_day" /></td>
                                        <td class="td tabular-nums">{{ $addon->days }}</td>
                                        <td class="td font-semibold text-slate-900"><x-money :amount="$addon->amount" /></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <div class="card overflow-hidden">
                <div class="card-header"><h2 class="font-bold text-slate-900">Serah Terima</h2></div>
                <div class="divide-y divide-slate-100">
                    @forelse ($reservation->checkOuts as $checkOut)
                        <div class="px-5 py-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <p class="font-mono text-sm font-bold text-slate-900">{{ $checkOut->check_out_number }}</p>
                                    <p class="text-xs text-slate-500">{{ $checkOut->check_out_date->format('d/m/Y') }} · oleh {{ $checkOut->user?->name }}</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <x-status-badge :status="$checkOut->status" />
                                    @if ($checkOut->customer_signature_path)
                                        <a href="{{ route('files.signature', $checkOut) }}" target="_blank" class="btn btn-secondary btn-sm">Tanda tangan</a>
                                    @endif
                                </div>
                            </div>
                            <ul class="mt-2.5 space-y-1 text-sm text-slate-600">
                                @foreach ($checkOut->items as $item)
                                    <li class="flex items-center gap-2">
                                        <span class="h-1.5 w-1.5 rounded-full bg-indigo-400"></span>
                                        <span>{{ $item->vehicle->name }} ({{ $item->vehicle->plate_number }})@if ($item->condition_notes) — {{ $item->condition_notes }} @endif</span>
                                    </li>
                                @endforeach
                            </ul>
                            @foreach ($checkOut->checkIns as $checkIn)
                                <div class="mt-3 rounded-xl border border-slate-200/80 bg-slate-50 px-4 py-3 text-sm">
                                    <div class="flex items-center justify-between">
                                        <span class="font-mono text-xs font-bold text-slate-800">Check-In {{ $checkIn->check_in_number }}</span>
                                        <x-status-badge :status="$checkIn->status" />
                                    </div>
                                    <ul class="mt-1.5 space-y-1 text-xs text-slate-600">
                                        @foreach ($checkIn->items as $item)
                                            <li>{{ $item->vehicle->name }} — hasil <span class="font-semibold">{{ $item->result_status->label() }}</span> · denda telat <x-money :amount="$item->late_fee" /> · kerusakan <x-money :amount="$item->damage_fee" /></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    @empty
                        <div class="px-5 py-8 text-center text-sm text-slate-500">Belum ada serah terima.</div>
                    @endforelse
                </div>
            </div>

            <div class="card overflow-hidden">
                <div class="card-header"><h2 class="font-bold text-slate-900">Invoice</h2></div>
                <div class="divide-y divide-slate-100">
                    @forelse ($reservation->invoices as $invoice)
                        <div class="flex flex-wrap items-center justify-between gap-2 px-5 py-3.5 hover:bg-slate-50/80">
                            <div>
                                <a href="{{ route('invoices.show', $invoice) }}" class="inline-flex rounded-lg bg-slate-100 px-2 py-0.5 font-mono text-xs font-semibold text-slate-900 hover:bg-indigo-50 hover:text-indigo-700">{{ $invoice->invoice_number }}</a>
                                <p class="mt-1 text-xs text-slate-500">Total <x-money :amount="$invoice->total_amount" /> · dibayar <x-money :amount="$invoice->paid_amount" /></p>
                            </div>
                            <x-status-badge :status="$invoice->status" />
                        </div>
                    @empty
                        <div class="px-5 py-8 text-center text-sm text-slate-500">Invoice dibuat otomatis setelah Check-In.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card overflow-hidden">
                <div class="bg-gradient-to-r from-slate-900 to-indigo-950 px-5 py-4 text-white">
                    <h2 class="font-bold">Total Biaya</h2>
                </div>
                <div class="card-body space-y-2.5 text-sm">
                    <div class="flex justify-between"><span class="text-slate-500">Subtotal</span><span class="font-semibold text-slate-900"><x-money :amount="$reservation->subtotal" /></span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Diskon</span><span class="font-semibold text-emerald-700">- <x-money :amount="$reservation->discount_total" /></span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Add-on</span><span class="font-semibold text-slate-900"><x-money :amount="$reservation->addon_total" /></span></div>
                    <div class="flex justify-between border-t border-dashed border-slate-200 pt-3 text-base"><span class="font-bold text-slate-900">Total</span><span class="font-extrabold text-indigo-600"><x-money :amount="$reservation->total_amount" /></span></div>
                    <div class="flex justify-between text-xs text-slate-500"><span>Deposit jaminan</span><span class="font-medium"><x-money :amount="$reservation->deposit_amount" /></span></div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2 class="font-bold text-slate-900">Deposit</h2></div>
                <div class="card-body text-sm">
                    @if ($reservation->deposit)
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-base font-bold text-slate-900"><x-money :amount="$reservation->deposit->amount" /></p>
                                <p class="text-xs text-slate-500">Ditahan {{ $reservation->deposit->held_at?->format('d/m/Y H:i') ?? '-' }}</p>
                            </div>
                            <x-status-badge :status="$reservation->deposit->status" />
                        </div>
                        @if ($reservation->deposit->settled_at)
                            <p class="mt-2.5 rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-medium text-emerald-700">Diselesaikan {{ $reservation->deposit->settled_at->format('d/m/Y H:i') }}</p>
                        @endif
                    @else
                        <p class="text-slate-500">Tidak ada deposit.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
