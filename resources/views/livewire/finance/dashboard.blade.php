<div>
    <x-page-heading title="Dashboard Finance" subtitle="Tagihan, penerimaan pembayaran, deposit jaminan, dan pendapatan.">
        <x-slot:actions>
            <a href="{{ route('finance.invoices.index') }}" class="btn btn-primary">Kelola Invoice</a>
            <a href="{{ route('finance.revenue') }}" class="btn btn-secondary">Revenue Report</a>
        </x-slot:actions>
    </x-page-heading>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card card-hover card-body">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="stat-label">Pendapatan Bulan Ini</p>
                    <p class="stat-value truncate"><x-money :amount="$stats['monthly_revenue']" /></p>
                </div>
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100" aria-hidden="true">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" /></svg>
                </div>
            </div>
        </div>

        <div class="card card-hover card-body">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="stat-label">Pembayaran Hari Ini</p>
                    <p class="stat-value truncate"><x-money :amount="$todayPayments" /></p>
                </div>
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100" aria-hidden="true">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15" /></svg>
                </div>
            </div>
        </div>

        <div class="card card-hover card-body">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="stat-label">Invoice Belum Lunas</p>
                    <p class="stat-value">{{ $stats['invoices_unpaid'] }}</p>
                </div>
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-rose-50 text-rose-600 ring-1 ring-rose-100" aria-hidden="true">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-500"><span class="font-semibold text-slate-700">{{ $stats['invoices_draft'] }}</span> draft</p>
        </div>

        <div class="card card-hover card-body">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="stat-label">Deposit Ditahan</p>
                    <p class="stat-value truncate"><x-money :amount="$depositsHeld" /></p>
                </div>
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 ring-1 ring-amber-100" aria-hidden="true">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="card overflow-hidden">
            <div class="card-header">
                <h2 class="font-bold text-slate-900">Invoice Menunggu Pembayaran</h2>
                <a href="{{ route('finance.invoices.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">Lihat semua</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($pendingInvoices as $invoice)
                    <div class="flex items-center justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-slate-50/80">
                        <div class="min-w-0">
                            <a href="{{ route('invoices.show', $invoice) }}" class="inline-flex rounded-lg bg-slate-100 px-2 py-0.5 font-mono text-xs font-semibold text-slate-900 hover:bg-indigo-50 hover:text-indigo-700">
                                {{ $invoice->invoice_number }}
                            </a>
                            <p class="mt-1 truncate text-xs text-slate-500">
                                <span class="font-medium text-slate-700">{{ $invoice->customer->name }}</span>
                                · sisa <span class="font-semibold text-rose-600"><x-money :amount="$invoice->remainingAmount()" /></span>
                            </p>
                        </div>
                        <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-primary btn-sm shrink-0">Bayar</a>
                    </div>
                @empty
                    <div class="px-5 py-10 text-center text-sm text-slate-500">Tidak ada invoice tertunda.</div>
                @endforelse
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="card-header">
                <h2 class="font-bold text-slate-900">Pembayaran Terbaru</h2>
                <a href="{{ route('finance.payments.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">Lihat semua</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentPayments as $payment)
                    <div class="flex items-center justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-slate-50/80">
                        <div class="min-w-0">
                            <p class="inline-flex rounded-lg bg-slate-100 px-2 py-0.5 font-mono text-xs font-semibold text-slate-900">{{ $payment->payment_number }}</p>
                            <p class="mt-1 truncate text-xs text-slate-500">{{ $payment->invoice->customer->name }} · {{ $payment->paymentMethod->displayName() }}</p>
                        </div>
                        <div class="shrink-0 text-right">
                            <p class="font-bold text-emerald-700"><x-money :amount="$payment->amount" /></p>
                            <p class="text-xs text-slate-400">{{ $payment->payment_date->format('d/m/Y') }}</p>
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-10 text-center text-sm text-slate-500">Belum ada pembayaran.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
