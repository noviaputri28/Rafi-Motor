<div>
    <x-page-heading title="Deposit" subtitle="Deposit jaminan yang ditahan dan diselesaikan." />

    <div class="card">
        <div class="card-header">
            <h2 class="font-semibold text-slate-900">Daftar Deposit</h2>
            <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <div class="badge bg-amber-100 text-amber-800">Ditahan: <x-money :amount="$heldTotal" class="ml-1" /></div>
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
                        <th class="th">Reservasi</th>
                        <th class="th">Customer</th>
                        <th class="th">Jumlah</th>
                        <th class="th">Ditahan</th>
                        <th class="th">Diselesaikan</th>
                        <th class="th">Status</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($deposits as $deposit)
                        <tr>
                            <td class="td">
                                <a href="{{ route('reservations.show', $deposit->reservation) }}" class="font-semibold text-slate-900 underline">{{ $deposit->reservation->reservation_number }}</a>
                            </td>
                            <td class="td">{{ $deposit->reservation->customer->name }}</td>
                            <td class="td font-semibold"><x-money :amount="$deposit->amount" /></td>
                            <td class="td text-xs">{{ $deposit->held_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td class="td text-xs">
                                {{ $deposit->settled_at?->format('d/m/Y H:i') ?? '-' }}
                                @if ($deposit->settler)
                                    <p class="text-slate-500">oleh {{ $deposit->settler->name }}</p>
                                @endif
                            </td>
                            <td class="td"><x-status-badge :status="$deposit->status" /></td>
                            <td class="td text-right">
                                @if ($deposit->isHeld())
                                    <button type="button" wire:click="settle({{ $deposit->id }})" wire:confirm="Selesaikan deposit ini?" class="btn btn-secondary btn-sm">Selesaikan</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="td text-center text-slate-500">Belum ada deposit.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $deposits->links() }}</div>
    </div>
</div>
