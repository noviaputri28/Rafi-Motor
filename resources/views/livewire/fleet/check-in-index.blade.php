<div>
    <x-page-heading title="Check-In" subtitle="Pengembalian kendaraan dan pemeriksaan kondisi akhir." />

    <div class="card mb-6 overflow-hidden">
        <div class="card-header">
            <h2 class="font-bold text-slate-900">Menunggu Pengembalian</h2>
            <div class="relative w-full sm:w-72">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                <x-text-input wire:model.live.debounce.300ms="search" placeholder="Cari check-out / customer…" class="pl-9" />
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th class="th">Check-Out</th>
                        <th class="th">Customer</th>
                        <th class="th">Tanggal</th>
                        <th class="th">Kendaraan Belum Kembali</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($pendingCheckOuts as $checkOut)
                        <tr class="transition-colors hover:bg-slate-50/80">
                            <td class="td font-mono text-xs font-bold text-slate-900">{{ $checkOut->check_out_number }}</td>
                            <td class="td font-medium text-slate-800">{{ $checkOut->reservation->customer->name }}</td>
                            <td class="td whitespace-nowrap text-xs text-slate-600">{{ $checkOut->check_out_date->format('d/m/Y') }}</td>
                            <td class="td text-xs text-slate-600">
                                {{ $checkOut->items->filter(fn ($item) => ! $item->checkInItem()->exists())->pluck('vehicle.name')->join(', ') }}
                            </td>
                            <td class="td text-right">
                                <a href="{{ route('fleet.checkins.create', $checkOut) }}" class="btn btn-primary btn-sm">Proses Check-In</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="td py-10 text-center text-slate-500">Tidak ada kendaraan yang menunggu pengembalian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="card-header"><h2 class="font-bold text-slate-900">Riwayat Check-In</h2></div>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th class="th">Nomor</th>
                        <th class="th">Customer</th>
                        <th class="th">Tanggal Kembali</th>
                        <th class="th">Kendaraan</th>
                        <th class="th">Invoice</th>
                        <th class="th">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($checkIns as $checkIn)
                        <tr class="transition-colors hover:bg-slate-50/80">
                            <td class="td font-mono text-xs font-bold text-slate-900">{{ $checkIn->check_in_number }}</td>
                            <td class="td font-medium text-slate-800">{{ $checkIn->checkOut->reservation->customer->name }}</td>
                            <td class="td whitespace-nowrap text-xs text-slate-600">{{ $checkIn->return_date->format('d/m/Y') }}</td>
                            <td class="td text-xs text-slate-600">{{ $checkIn->items->pluck('vehicle.name')->join(', ') }}</td>
                            <td class="td">
                                @if ($checkIn->invoice)
                                    <a href="{{ route('invoices.show', $checkIn->invoice) }}" class="inline-flex rounded-lg bg-slate-100 px-2 py-0.5 font-mono text-xs font-semibold text-indigo-700 hover:bg-indigo-50">{{ $checkIn->invoice->invoice_number }}</a>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="td"><x-status-badge :status="$checkIn->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="td py-10 text-center text-slate-500">Belum ada check-in.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $checkIns->links() }}</div>
    </div>
</div>
