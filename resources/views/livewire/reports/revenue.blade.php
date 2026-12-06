<div>
    <x-page-heading title="Laporan Pendapatan" subtitle="Rekap pendapatan dari pembayaran yang telah diposting." />

    @php $methodGrandTotal = max((float) $byMethod->sum('total'), 1); @endphp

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
            <div class="rounded-2xl border border-emerald-200/70 bg-emerald-50/70 p-4">
                <p class="stat-label text-emerald-700">Total Pendapatan</p>
                <p class="stat-value text-emerald-900"><x-money :amount="$summary['total']" /></p>
            </div>
            <div class="rounded-2xl border border-indigo-200/70 bg-indigo-50/70 p-4">
                <p class="stat-label text-indigo-700">Jumlah Transaksi</p>
                <p class="stat-value text-indigo-900">{{ $summary['count'] }}</p>
            </div>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-2">
        <div class="card overflow-hidden">
            <div class="card-header"><h2 class="font-bold text-slate-900">Pendapatan per Metode</h2></div>
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="th">Metode</th>
                            <th class="th">Transaksi</th>
                            <th class="th text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($byMethod as $row)
                            @php $pct = round(((float) $row->total / $methodGrandTotal) * 100); @endphp
                            <tr class="hover:bg-slate-50/80">
                                <td class="td">
                                    <p class="font-semibold text-slate-800">{{ $methods->get($row->payment_method_id)?->displayName() ?? '-' }}</p>
                                    <div class="mt-1.5 h-1.5 w-full max-w-[180px] overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full rounded-full bg-indigo-500" style="width: {{ $pct }}%"></div>
                                    </div>
                                </td>
                                <td class="td tabular-nums">{{ $row->transactions }}</td>
                                <td class="td text-right font-bold text-slate-900"><x-money :amount="$row->total" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="td py-8 text-center text-slate-500">Belum ada pembayaran pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="card-header"><h2 class="font-bold text-slate-900">Pendapatan per Bulan</h2></div>
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="th">Periode</th>
                            <th class="th">Transaksi</th>
                            <th class="th text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($summary['monthly'] as $row)
                            <tr class="hover:bg-slate-50/80">
                                <td class="td font-mono text-xs font-bold text-slate-900">{{ $row->period }}</td>
                                <td class="td tabular-nums">{{ $row->transactions }}</td>
                                <td class="td text-right font-bold text-slate-900"><x-money :amount="$row->total" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="td py-8 text-center text-slate-500">Tidak ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card mt-6 overflow-hidden">
        <div class="card-header"><h2 class="font-bold text-slate-900">Rekap Bulanan Tersimpan</h2></div>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th class="th">Periode</th>
                        <th class="th">Transaksi</th>
                        <th class="th">Pendapatan</th>
                        <th class="th">Diperbarui</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($reports as $report)
                        <tr class="hover:bg-slate-50/80">
                            <td class="td font-mono text-xs font-bold text-slate-900">{{ $report->period }}</td>
                            <td class="td tabular-nums">{{ $report->transaction_count }}</td>
                            <td class="td font-bold text-slate-900"><x-money :amount="$report->total_revenue" /></td>
                            <td class="td whitespace-nowrap text-xs text-slate-500">{{ $report->updated_at?->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="td py-8 text-center text-slate-500">Belum ada rekap.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
