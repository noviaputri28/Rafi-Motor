<div>
    <x-page-heading title="Pembayaran" subtitle="Riwayat pembayaran invoice dan rekap periode." />

    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="font-bold text-slate-900">Riwayat Pembayaran</h2>
            <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <div class="relative sm:w-64">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                    <x-text-input wire:model.live.debounce.300ms="search" placeholder="Cari nomor / invoice / customer…" class="pl-9" />
                </div>
                <x-text-input type="date" wire:model.live="from" class="sm:w-40" />
                <x-text-input type="date" wire:model.live="to" class="sm:w-40" />
            </div>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 bg-emerald-50/60 px-5 py-3 text-sm">
            <span class="font-medium text-emerald-900">Total pembayaran periode ini</span>
            <span class="text-base font-extrabold text-emerald-700"><x-money :amount="$total" /></span>
        </div>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th class="th">Nomor</th>
                        <th class="th">Tanggal</th>
                        <th class="th">Invoice</th>
                        <th class="th">Customer</th>
                        <th class="th">Metode</th>
                        <th class="th">Referensi</th>
                        <th class="th text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($payments as $payment)
                        <tr class="transition-colors hover:bg-slate-50/80">
                            <td class="td font-mono text-xs font-bold text-slate-900">{{ $payment->payment_number }}</td>
                            <td class="td whitespace-nowrap text-xs text-slate-600">{{ $payment->payment_date->format('d/m/Y') }}</td>
                            <td class="td">
                                <a href="{{ route('invoices.show', $payment->invoice) }}" class="inline-flex rounded-lg bg-slate-100 px-2 py-0.5 font-mono text-xs font-semibold text-indigo-700 hover:bg-indigo-50">{{ $payment->invoice->invoice_number }}</a>
                            </td>
                            <td class="td font-medium text-slate-800">{{ $payment->invoice->customer->name }}</td>
                            <td class="td">{{ $payment->paymentMethod->displayName() }}</td>
                            <td class="td font-mono text-xs text-slate-500">{{ $payment->reference_number ?? '-' }}</td>
                            <td class="td text-right font-bold text-slate-900"><x-money :amount="$payment->amount" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="td py-10 text-center text-slate-500">Belum ada pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $payments->links() }}</div>
    </div>
</div>
