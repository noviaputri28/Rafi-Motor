<div>
    <x-page-heading title="Laporan Pendapatan" subtitle="Rekap pendapatan dari pembayaran yang diposting." />

    <div class="card mb-6">
        <div class="card-body grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <x-input-label for="report-revenue-from" value="Dari Tanggal" />
                <x-text-input id="report-revenue-from" type="date" wire:model.live="from" />
            </div>
            <div>
                <x-input-label for="report-revenue-to" value="Sampai Tanggal" />
                <x-text-input id="report-revenue-to" type="date" wire:model.live="to" />
            </div>
            <div class="card bg-slate-50 p-4">
                <p class="stat-label">Total Pendapatan</p>
                <p class="stat-value"><x-money :amount="$summary['total']" /></p>
            </div>
            <div class="card bg-slate-50 p-4">
                <p class="stat-label">Jumlah Transaksi</p>
                <p class="stat-value">{{ $summary['count'] }}</p>
            </div>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-2">
        <div class="card">
            <div class="card-header"><h2 class="font-semibold text-slate-900">Pendapatan per Metode</h2></div>
            <div class="overflow-x-auto">
                <table class="table">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="th">Metode</th>
                            <th class="th">Transaksi</th>
                            <th class="th">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($byMethod as $row)
                            <tr>
                                <td class="td">{{ $methods->get($row->payment_method_id)?->displayName() ?? '-' }}</td>
                                <td class="td">{{ $row->transactions }}</td>
                                <td class="td font-semibold"><x-money :amount="$row->total" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="td text-center text-slate-500">Belum ada pembayaran pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2 class="font-semibold text-slate-900">Pendapatan per Bulan</h2></div>
            <div class="overflow-x-auto">
                <table class="table">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="th">Periode</th>
                            <th class="th">Transaksi</th>
                            <th class="th">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($summary['monthly'] as $row)
                            <tr>
                                <td class="td font-semibold text-slate-900">{{ $row->period }}</td>
                                <td class="td">{{ $row->transactions }}</td>
                                <td class="td"><x-money :amount="$row->total" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="td text-center text-slate-500">Tidak ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card mt-6">
        <div class="card-header"><h2 class="font-semibold text-slate-900">Rekap Bulanan Tersimpan</h2></div>
        <div class="overflow-x-auto">
            <table class="table">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="th">Periode</th>
                        <th class="th">Transaksi</th>
                        <th class="th">Pendapatan</th>
                        <th class="th">Diperbarui</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($reports as $report)
                        <tr>
                            <td class="td font-semibold text-slate-900">{{ $report->period }}</td>
                            <td class="td">{{ $report->transaction_count }}</td>
                            <td class="td"><x-money :amount="$report->total_revenue" /></td>
                            <td class="td text-xs">{{ $report->updated_at?->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="td text-center text-slate-500">Belum ada rekap.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
