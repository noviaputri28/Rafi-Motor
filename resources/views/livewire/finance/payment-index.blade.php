<div>
    <x-page-heading title="Pembayaran" subtitle="Riwayat pembayaran invoice dan rekap periode." />

    <div class="card">
        <div class="card-header">
            <h2 class="font-semibold text-slate-900">Riwayat Pembayaran</h2>
            <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <x-text-input wire:model.live.debounce.300ms="search" placeholder="Cari nomor / invoice / customer..." class="sm:w-64" />
                <x-text-input type="date" wire:model.live="from" class="sm:w-40" />
                <x-text-input type="date" wire:model.live="to" class="sm:w-40" />
            </div>
        </div>
        <div class="border-b border-slate-100 bg-slate-50 px-5 py-3 text-sm">
            Total pembayaran periode ini: <span class="font-bold text-slate-900"><x-money :amount="$total" /></span>
        </div>
        <div class="overflow-x-auto">
            <table class="table">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="th">Nomor</th>
                        <th class="th">Tanggal</th>
                        <th class="th">Invoice</th>
                        <th class="th">Customer</th>
                        <th class="th">Metode</th>
                        <th class="th">Referensi</th>
                        <th class="th">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($payments as $payment)
                        <tr>
                            <td class="td font-semibold text-slate-900">{{ $payment->payment_number }}</td>
                            <td class="td">{{ $payment->payment_date->format('d/m/Y') }}</td>
                            <td class="td">
                                <a href="{{ route('invoices.show', $payment->invoice) }}" class="font-semibold text-slate-700 underline">{{ $payment->invoice->invoice_number }}</a>
                            </td>
                            <td class="td">{{ $payment->invoice->customer->name }}</td>
                            <td class="td">{{ $payment->paymentMethod->displayName() }}</td>
                            <td class="td text-xs">{{ $payment->reference_number ?? '-' }}</td>
                            <td class="td font-semibold"><x-money :amount="$payment->amount" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="td text-center text-slate-500">Belum ada pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $payments->links() }}</div>
    </div>
</div>
