<div>
    <x-page-heading title="Invoice" subtitle="Kelola tagihan yang dibuat otomatis dari proses check-in." />

    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="font-bold text-slate-900">Daftar Invoice</h2>
            <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <div class="relative sm:w-64">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                    <x-text-input wire:model.live.debounce.300ms="search" placeholder="Cari invoice / customer…" class="pl-9" />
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
                        <tr class="transition-colors hover:bg-slate-50/80">
                            <td class="td">
                                <a href="{{ route('invoices.show', $invoice) }}" class="inline-flex rounded-lg bg-slate-100 px-2 py-0.5 font-mono text-xs font-semibold text-slate-900 hover:bg-indigo-50 hover:text-indigo-700">{{ $invoice->invoice_number }}</a>
                                <p class="mt-1 text-xs text-slate-400">{{ $invoice->created_at->format('d/m/Y') }}</p>
                            </td>
                            <td class="td font-medium text-slate-800">{{ $invoice->customer->name }}</td>
                            <td class="td font-mono text-xs text-slate-600">{{ $invoice->reservation?->reservation_number }}</td>
                            <td class="td font-medium text-slate-900"><x-money :amount="$invoice->total_amount" /></td>
                            <td class="td text-emerald-700"><x-money :amount="$invoice->paid_amount" /></td>
                            <td class="td font-bold {{ $invoice->remainingAmount() > 0 ? 'text-rose-600' : 'text-slate-900' }}"><x-money :amount="$invoice->remainingAmount()" /></td>
                            <td class="td"><x-status-badge :status="$invoice->status" /></td>
                            <td class="td">
                                <div class="flex justify-end gap-1.5">
                                    <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-secondary btn-sm">Detail</a>
                                    @if ($invoice->status === \App\Enums\InvoiceStatus::Draft)
                                        <button type="button" wire:click="post({{ $invoice->id }})" wire:confirm="Posting invoice ini?" class="btn btn-primary btn-sm">Posting</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="td py-10 text-center text-slate-500">Belum ada invoice.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $invoices->links() }}</div>
    </div>
</div>
