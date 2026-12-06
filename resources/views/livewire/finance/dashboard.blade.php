<div>
    <x-page-heading title="Dashboard Finance" subtitle="Tagihan, pembayaran, deposit, dan pendapatan.">
        <x-slot:actions>
            <a href="{{ route('finance.invoices.index') }}" class="btn btn-primary">Kelola Invoice</a>
            <a href="{{ route('finance.revenue') }}" class="btn btn-secondary">Revenue Report</a>
        </x-slot:actions>
    </x-page-heading>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card card-body">
            <p class="stat-label">Pendapatan Bulan Ini</p>
            <p class="stat-value"><x-money :amount="$stats['monthly_revenue']" /></p>
        </div>
        <div class="card card-body">
            <p class="stat-label">Pembayaran Hari Ini</p>
            <p class="stat-value"><x-money :amount="$todayPayments" /></p>
        </div>
        <div class="card card-body">
            <p class="stat-label">Invoice Belum Lunas</p>
            <p class="stat-value">{{ $stats['invoices_unpaid'] }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $stats['invoices_draft'] }} draft</p>
        </div>
        <div class="card card-body">
            <p class="stat-label">Deposit Ditahan</p>
            <p class="stat-value"><x-money :amount="$depositsHeld" /></p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="card">
            <div class="card-header"><h2 class="font-semibold text-slate-900">Invoice Menunggu Pembayaran</h2></div>
            <div class="divide-y divide-slate-100">
                @forelse ($pendingInvoices as $invoice)
                    <div class="flex items-center justify-between gap-3 px-5 py-3">
                        <div>
                            <a href="{{ route('invoices.show', $invoice) }}" class="font-semibold text-slate-900">{{ $invoice->invoice_number }}</a>
                            <p class="text-xs text-slate-500">{{ $invoice->customer->name }} · sisa <x-money :amount="$invoice->remainingAmount()" /></p>
                        </div>
                        <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-primary btn-sm">Bayar</a>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-slate-500">Tidak ada invoice tertunda.</div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2 class="font-semibold text-slate-900">Pembayaran Terbaru</h2></div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentPayments as $payment)
                    <div class="flex items-center justify-between gap-3 px-5 py-3">
                        <div>
                            <p class="font-semibold text-slate-900">{{ $payment->payment_number }}</p>
                            <p class="text-xs text-slate-500">{{ $payment->invoice->customer->name }} · {{ $payment->paymentMethod->displayName() }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold"><x-money :amount="$payment->amount" /></p>
                            <p class="text-xs text-slate-500">{{ $payment->payment_date->format('d/m/Y') }}</p>
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-slate-500">Belum ada pembayaran.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
