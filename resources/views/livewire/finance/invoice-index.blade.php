<div>
    <x-page-heading title="Invoice" subtitle="Kelola tagihan yang dibuat otomatis dari check-in." />

    <div class="card">
        <div class="card-header">
            <h2 class="font-semibold text-slate-900">Daftar Invoice</h2>
            <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <x-text-input wire:model.live.debounce.300ms="search" placeholder="Cari invoice / customer..." class="sm:w-64" />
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
                        <th class="th">Invoice</th>
                        <th class="th">Customer</th>
                        <th class="th">Reservasi</th>
                        <th class="th">Total</th>
                        <th class="th">Dibayar</th>
                        <th class="th">Sisa</th>
                        <th class="th">Status</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($invoices as $invoice)
                        <tr>
                            <td class="td">
                                <a href="{{ route('invoices.show', $invoice) }}" class="font-semibold text-slate-900">{{ $invoice->invoice_number }}</a>
                                <p class="text-xs text-slate-500">{{ $invoice->created_at->format('d/m/Y') }}</p>
                            </td>
                            <td class="td">{{ $invoice->customer->name }}</td>
                            <td class="td text-xs">{{ $invoice->reservation?->reservation_number }}</td>
                            <td class="td"><x-money :amount="$invoice->total_amount" /></td>
                            <td class="td"><x-money :amount="$invoice->paid_amount" /></td>
                            <td class="td font-semibold"><x-money :amount="$invoice->remainingAmount()" /></td>
                            <td class="td"><x-status-badge :status="$invoice->status" /></td>
                            <td class="td">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-secondary btn-sm">Detail</a>
                                    @if ($invoice->status === \App\Enums\InvoiceStatus::Draft)
                                        <button type="button" wire:click="post({{ $invoice->id }})" wire:confirm="Posting invoice ini?" class="btn btn-primary btn-sm">Posting</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="td text-center text-slate-500">Belum ada invoice.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $invoices->links() }}</div>
    </div>
</div>
