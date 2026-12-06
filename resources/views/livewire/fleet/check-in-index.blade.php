<div>
    <x-page-heading title="Check-In" subtitle="Pengembalian kendaraan dan pemeriksaan kondisi." />

    <div class="card mb-6">
        <div class="card-header">
            <h2 class="font-semibold text-slate-900">Menunggu Pengembalian</h2>
            <x-text-input wire:model.live.debounce.300ms="search" placeholder="Cari check-out / customer..." class="sm:w-72" />
        </div>
        <div class="overflow-x-auto">
            <table class="table">
                <thead class="bg-slate-50">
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
                        <tr>
                            <td class="td font-semibold text-slate-900">{{ $checkOut->check_out_number }}</td>
                            <td class="td">{{ $checkOut->reservation->customer->name }}</td>
                            <td class="td">{{ $checkOut->check_out_date->format('d/m/Y') }}</td>
                            <td class="td text-xs">
                                {{ $checkOut->items->filter(fn ($item) => ! $item->checkInItem()->exists())->pluck('vehicle.name')->join(', ') }}
                            </td>
                            <td class="td text-right">
                                <a href="{{ route('fleet.checkins.create', $checkOut) }}" class="btn btn-primary btn-sm">Proses Check-In</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="td text-center text-slate-500">Tidak ada kendaraan yang menunggu pengembalian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h2 class="font-semibold text-slate-900">Riwayat Check-In</h2></div>
        <div class="overflow-x-auto">
            <table class="table">
                <thead class="bg-slate-50">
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
                        <tr>
                            <td class="td font-semibold text-slate-900">{{ $checkIn->check_in_number }}</td>
                            <td class="td">{{ $checkIn->checkOut->reservation->customer->name }}</td>
                            <td class="td">{{ $checkIn->return_date->format('d/m/Y') }}</td>
                            <td class="td text-xs">{{ $checkIn->items->pluck('vehicle.name')->join(', ') }}</td>
                            <td class="td">
                                @if ($checkIn->invoice)
                                    <a href="{{ route('invoices.show', $checkIn->invoice) }}" class="font-semibold text-slate-700 underline">{{ $checkIn->invoice->invoice_number }}</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="td"><x-status-badge :status="$checkIn->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="td text-center text-slate-500">Belum ada check-in.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $checkIns->links() }}</div>
    </div>
</div>
