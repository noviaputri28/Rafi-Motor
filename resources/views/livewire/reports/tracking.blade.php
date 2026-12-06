<div>
    <x-page-heading title="Tracking Transaksi" subtitle="Lacak status menyeluruh mulai dari reservasi hingga pelunasan." />

    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="font-bold text-slate-900">Pencarian Transaksi</h2>
            <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <div class="relative sm:w-72">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                    <x-text-input wire:model.live.debounce.300ms="search" placeholder="Cari reservasi / customer / kendaraan…" class="pl-9" />
                </div>
                <x-select-input wire:model.live="statusFilter" class="sm:w-48">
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
                        <th class="th">Reservasi</th>
                        <th class="th">Kendaraan</th>
                        <th class="th">Periode</th>
                        <th class="th">Status</th>
                        <th class="th">Check-Out</th>
                        <th class="th">Check-In</th>
                        <th class="th">Invoice</th>
                        <th class="th">Pembayaran</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($reservations as $reservation)
                        @php
                            $checkOut = $reservation->checkOuts->sortByDesc('id')->first();
                            $checkIn = $checkOut?->checkIns->sortByDesc('id')->first();
                            $invoice = $reservation->invoices->sortByDesc('id')->first() ?? $checkIn?->invoice;
                            $paid = (float) ($invoice?->paid_amount ?? 0);
                            $remaining = $invoice?->remainingAmount() ?? 0;
                        @endphp
                        <tr class="transition-colors hover:bg-slate-50/80">
                            <td class="td">
                                <p class="font-mono text-xs font-bold text-slate-900">{{ $reservation->reservation_number }}</p>
                                <p class="mt-0.5 text-xs font-medium text-slate-600">{{ $reservation->customer->name }}</p>
                            </td>
                            <td class="td text-xs text-slate-600">
                                @foreach ($reservation->items as $item)
                                    <span class="block">{{ $item->vehicle->name }} ({{ $item->vehicle->plate_number }})</span>
                                @endforeach
                            </td>
                            <td class="td whitespace-nowrap text-xs text-slate-600">{{ $reservation->start_date->format('d/m/Y') }} — {{ $reservation->end_date->format('d/m/Y') }}</td>
                            <td class="td"><x-status-badge :status="$reservation->status" /></td>
                            <td class="td text-xs">
                                @if ($checkOut)
                                    <span class="mb-1 block font-mono font-semibold text-slate-700">{{ $checkOut->check_out_number }}</span>
                                    <x-status-badge :status="$checkOut->status" />
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="td text-xs">
                                @if ($checkIn)
                                    <span class="mb-1 block font-mono font-semibold text-slate-700">{{ $checkIn->check_in_number }}</span>
                                    <x-status-badge :status="$checkIn->status" />
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="td text-xs">
                                @if ($invoice)
                                    <a href="{{ route('invoices.show', $invoice) }}" class="mb-1 block font-mono font-semibold text-indigo-700 underline">{{ $invoice->invoice_number }}</a>
                                    <x-status-badge :status="$invoice->status" />
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="td text-xs">
                                @if ($invoice)
                                    @if ($remaining <= 0)
                                        <span class="badge bg-emerald-100 text-emerald-800">Lunas</span>
                                    @elseif ($paid > 0)
                                        <span class="badge bg-amber-100 text-amber-800">Sebagian</span>
                                    @else
                                        <span class="badge bg-rose-100 text-rose-800">Belum Bayar</span>
                                    @endif
                                    <p class="mt-1 text-slate-500">Sisa <x-money :amount="$remaining" /></p>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="td text-right">
                                <a href="{{ route('reservations.show', $reservation) }}" class="btn btn-secondary btn-sm">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="td py-10 text-center text-slate-500">Tidak ada transaksi ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $reservations->links() }}</div>
    </div>
</div>
