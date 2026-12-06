<div>
    <x-page-heading title="{{ $isCustomer ? 'Reservasi Saya' : 'Reservasi' }}" subtitle="{{ $isCustomer ? 'Riwayat dan status reservasi Anda.' : 'Kelola seluruh reservasi customer.' }}">
        @if (! $isCustomer)
            <x-slot:actions>
                <a href="{{ route('rental.reservations.create') }}" class="btn btn-primary">Reservasi Baru</a>
            </x-slot:actions>
        @endif
    </x-page-heading>

    <div class="card">
        <div class="card-header">
            <h2 class="font-semibold text-slate-900">Daftar Reservasi</h2>
            <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <x-text-input wire:model.live.debounce.300ms="search" placeholder="Cari nomor / customer..." class="sm:w-64" />
                <x-select-input wire:model.live="statusFilter" class="sm:w-44">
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
                        <th class="th">Nomor</th>
                        @if (! $isCustomer)
                            <th class="th">Customer</th>
                        @endif
                        <th class="th">Periode</th>
                        <th class="th">Kendaraan</th>
                        <th class="th">Total</th>
                        <th class="th">Status</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($reservations as $reservation)
                        <tr>
                            <td class="td">
                                <a href="{{ route('reservations.show', $reservation) }}" class="font-semibold text-slate-900">{{ $reservation->reservation_number }}</a>
                                <p class="text-xs text-slate-500">{{ $reservation->created_at->format('d/m/Y H:i') }}</p>
                            </td>
                            @if (! $isCustomer)
                                <td class="td">{{ $reservation->customer->name }}</td>
                            @endif
                            <td class="td text-xs">{{ $reservation->start_date->format('d/m/Y') }} — {{ $reservation->end_date->format('d/m/Y') }}</td>
                            <td class="td">{{ $reservation->items_count }} unit</td>
                            <td class="td"><x-money :amount="$reservation->total_amount" /></td>
                            <td class="td"><x-status-badge :status="$reservation->status" /></td>
                            <td class="td">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a href="{{ route('reservations.show', $reservation) }}" class="btn btn-secondary btn-sm">Detail</a>
                                    @if (! $isCustomer && $reservation->isDraft())
                                        <a href="{{ route('rental.reservations.edit', $reservation) }}" class="btn btn-secondary btn-sm">Edit</a>
                                        <button type="button" wire:click="confirm({{ $reservation->id }})" wire:confirm="Konfirmasi reservasi ini?" class="btn btn-success btn-sm">Konfirmasi</button>
                                    @endif
                                    @if ($reservation->canBeCancelled() && ($isCustomer ? $reservation->isDraft() : true))
                                        <button type="button" wire:click="cancel({{ $reservation->id }})" wire:confirm="Batalkan reservasi ini?" class="btn btn-danger btn-sm">Batal</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="td text-center text-slate-500">Belum ada reservasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $reservations->links() }}</div>
    </div>
</div>
