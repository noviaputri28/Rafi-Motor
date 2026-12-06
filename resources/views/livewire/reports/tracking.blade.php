<div>
    <x-page-heading title="Tracking Transaksi" subtitle="Lacak status dan riwayat dari reservasi sampai pembayaran." />

    <div class="card">
        <div class="card-header">
            <h2 class="font-semibold text-slate-900">Pencarian Transaksi</h2>
            <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <x-text-input wire:model.live.debounce.300ms="search" placeholder="Cari reservasi / customer / kendaraan..." class="sm:w-72" />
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
                <thead class="bg-slate-50">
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
                        <tr>
                            <td class="td">
                                <p class="font-semibold text-slate-900">{{ $reservation->reservation_number }}</p>
                                <p class="text-xs text-slate-500">{{ $reservation->customer->name }}</p>
                            </td>
                            <td class="td text-xs">
                                @foreach ($reservation->items as $item)
                                    <span class="block">{{ $item->vehicle->name }} ({{ $item->vehicle->plate_number }})</span>
                                @endforeach
                            </td>
                            <td class="td text-xs">{{ $reservation->start_date->format('d/m/Y') }} — {{ $reservation->end_date->format('d/m/Y') }}</td>
                            <td class="td"><x-status-badge :status="$reservation->status" /></td>
                            <td class="td text-xs">
                                @if ($checkOut)
                                    <span class="block font-medium text-slate-700">{{ $checkOut->check_out_number }}</span>
                                    <x-status-badge :status="$checkOut->status" />
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="td text-xs">
                                @if ($checkIn)
                                    <span class="block font-medium text-slate-700">{{ $checkIn->check_in_number }}</span>
                                    <x-status-badge :status="$checkIn->status" />
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="td text-xs">
                                @if ($invoice)
                                    <a href="{{ route('invoices.show', $invoice) }}" class="block font-medium text-slate-700 underline">{{ $invoice->invoice_number }}</a>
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
                        <tr><td colspan="9" class="td text-center text-slate-500">Tidak ada transaksi ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $reservations->links() }}</div>
    </div>
</div>
