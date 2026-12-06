<div>
    <x-page-heading title="{{ $isCustomer ? 'Reservasi Saya' : 'Reservasi' }}" subtitle="{{ $isCustomer ? 'Riwayat dan status reservasi Anda.' : 'Kelola seluruh reservasi customer.' }}">
        @if (! $isCustomer)
            <x-slot:actions>
                <a href="{{ route('rental.reservations.create') }}" class="btn btn-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    <span>Reservasi Baru</span>
                </a>
            </x-slot:actions>
        @endif
    </x-page-heading>

    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="font-bold text-slate-900">Daftar Reservasi</h2>
            <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <div class="relative sm:w-64">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                    <x-text-input wire:model.live.debounce.300ms="search" placeholder="Cari nomor / customer…" class="pl-9" />
                </div>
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
                <thead>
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
                        <tr class="transition-colors hover:bg-slate-50/80">
                            <td class="td">
                                <a href="{{ route('reservations.show', $reservation) }}" class="inline-flex rounded-lg bg-slate-100 px-2 py-0.5 font-mono text-xs font-semibold text-slate-900 hover:bg-indigo-50 hover:text-indigo-700">{{ $reservation->reservation_number }}</a>
                                <p class="mt-1 text-xs text-slate-400">{{ $reservation->created_at->format('d/m/Y H:i') }}</p>
                            </td>
                            @if (! $isCustomer)
                                <td class="td font-medium text-slate-900">{{ $reservation->customer->name }}</td>
                            @endif
                            <td class="td whitespace-nowrap text-xs text-slate-600">{{ $reservation->start_date->format('d/m/Y') }} — {{ $reservation->end_date->format('d/m/Y') }}</td>
                            <td class="td"><span class="rounded-md bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-700">{{ $reservation->items_count }} unit</span></td>
                            <td class="td font-bold text-slate-900"><x-money :amount="$reservation->total_amount" /></td>
                            <td class="td"><x-status-badge :status="$reservation->status" /></td>
                            <td class="td">
                                <div class="flex flex-wrap justify-end gap-1.5">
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
                        <tr><td colspan="7" class="td py-10 text-center text-slate-500">Belum ada reservasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $reservations->links() }}</div>
    </div>
</div>
