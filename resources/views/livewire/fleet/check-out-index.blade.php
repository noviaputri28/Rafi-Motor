<div>
    <x-page-heading title="Check-Out" subtitle="Daftar serah terima kendaraan kepada customer." />

    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="font-bold text-slate-900">Riwayat Check-Out</h2>
            <div class="relative w-full sm:w-72">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                <x-text-input wire:model.live.debounce.300ms="search" placeholder="Cari nomor, reservasi, customer…" class="pl-9" />
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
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
                        <tr class="transition-colors hover:bg-slate-50/80">
                            <td class="td">
                                <p class="font-mono text-xs font-bold text-slate-900">{{ $checkOut->check_out_number }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">oleh {{ $checkOut->user?->name }}</p>
                            </td>
                            <td class="td">
                                <a href="{{ route('reservations.show', $checkOut->reservation) }}" class="inline-flex rounded-lg bg-slate-100 px-2 py-0.5 font-mono text-xs font-semibold text-indigo-700 hover:bg-indigo-50">{{ $checkOut->reservation->reservation_number }}</a>
                            </td>
                            <td class="td font-medium text-slate-800">{{ $checkOut->reservation->customer->name }}</td>
                            <td class="td whitespace-nowrap text-xs text-slate-600">{{ $checkOut->check_out_date->format('d/m/Y') }}</td>
                            <td class="td text-xs text-slate-600">{{ $checkOut->items->pluck('vehicle.name')->join(', ') }}</td>
                            <td class="td"><x-status-badge :status="$checkOut->status" /></td>
                            <td class="td">
                                <div class="flex justify-end gap-1.5">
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
                        <tr><td colspan="7" class="td py-10 text-center text-slate-500">Belum ada check-out.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $checkOuts->links() }}</div>
    </div>
</div>
