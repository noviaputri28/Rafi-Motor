<div>
    <x-page-heading title="Check-Out" subtitle="Daftar serah terima kendaraan kepada customer." />

    <div class="card">
        <div class="card-header">
            <h2 class="font-semibold text-slate-900">Riwayat Check-Out</h2>
            <x-text-input wire:model.live.debounce.300ms="search" placeholder="Cari nomor, reservasi, customer..." class="sm:w-72" />
        </div>
        <div class="overflow-x-auto">
            <table class="table">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="th">Nomor</th>
                        <th class="th">Reservasi</th>
                        <th class="th">Customer</th>
                        <th class="th">Tanggal</th>
                        <th class="th">Kendaraan</th>
                        <th class="th">Status</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($checkOuts as $checkOut)
                        <tr>
                            <td class="td">
                                <p class="font-semibold text-slate-900">{{ $checkOut->check_out_number }}</p>
                                <p class="text-xs text-slate-500">oleh {{ $checkOut->user?->name }}</p>
                            </td>
                            <td class="td">
                                <a href="{{ route('reservations.show', $checkOut->reservation) }}" class="font-semibold text-slate-700 underline">{{ $checkOut->reservation->reservation_number }}</a>
                            </td>
                            <td class="td">{{ $checkOut->reservation->customer->name }}</td>
                            <td class="td">{{ $checkOut->check_out_date->format('d/m/Y') }}</td>
                            <td class="td text-xs">{{ $checkOut->items->pluck('vehicle.name')->join(', ') }}</td>
                            <td class="td"><x-status-badge :status="$checkOut->status" /></td>
                            <td class="td">
                                <div class="flex justify-end gap-2">
                                    @if ($checkOut->customer_signature_path)
                                        <a href="{{ route('files.signature', $checkOut) }}" target="_blank" class="btn btn-secondary btn-sm">TTD</a>
                                    @endif
                                    @if ($checkOut->items->contains(fn ($item) => ! $item->checkInItem()->exists()))
                                        <a href="{{ route('fleet.checkins.create', $checkOut) }}" class="btn btn-primary btn-sm">Check-In</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="td text-center text-slate-500">Belum ada check-out.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $checkOuts->links() }}</div>
    </div>
</div>
