<div>
    <x-page-heading title="Dashboard Admin" subtitle="Ringkasan operasional Rafi Motor." />

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card card-body">
            <p class="stat-label">Total Kendaraan</p>
            <p class="stat-value">{{ $stats['vehicles_total'] }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $stats['vehicles_available'] }} tersedia · {{ $stats['vehicles_rented'] }} disewa</p>
        </div>
        <div class="card card-body">
            <p class="stat-label">Reservasi Aktif</p>
            <p class="stat-value">{{ $stats['reservations_confirmed'] + $stats['reservations_on_rent'] }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $stats['reservations_draft'] }} draft · {{ $stats['reservations_on_rent'] }} on rent</p>
        </div>
        <div class="card card-body">
            <p class="stat-label">Maintenance Aktif</p>
            <p class="stat-value">{{ $stats['maintenances_active'] }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $stats['vehicles_needs_maintenance'] }} kendaraan perlu maintenance</p>
        </div>
        <div class="card card-body">
            <p class="stat-label">Pendapatan Bulan Ini</p>
            <p class="stat-value"><x-money :amount="$stats['monthly_revenue']" /></p>
            <p class="mt-1 text-xs text-slate-500">{{ $stats['invoices_unpaid'] }} invoice belum lunas</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="card">
            <div class="card-header">
                <h2 class="font-semibold text-slate-900">Reservasi Terbaru</h2>
                <a href="{{ route('rental.reservations.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">Lihat semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="table">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="th">Nomor</th>
                            <th class="th">Customer</th>
                            <th class="th">Periode</th>
                            <th class="th">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($recentReservations as $reservation)
                            <tr>
                                <td class="td">
                                    <a href="{{ route('reservations.show', $reservation) }}" class="font-semibold text-slate-900">{{ $reservation->reservation_number }}</a>
                                </td>
                                <td class="td">{{ $reservation->customer->name }}</td>
                                <td class="td text-xs">{{ $reservation->start_date->format('d/m/Y') }} — {{ $reservation->end_date->format('d/m/Y') }}</td>
                                <td class="td"><x-status-badge :status="$reservation->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="td text-center text-slate-500">Belum ada reservasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="font-semibold text-slate-900">Invoice Menunggu Pembayaran</h2>
                <a href="{{ route('finance.invoices.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">Lihat semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="table">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="th">Invoice</th>
                            <th class="th">Customer</th>
                            <th class="th">Sisa</th>
                            <th class="th">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($pendingPayments as $invoice)
                            <tr>
                                <td class="td">
                                    <a href="{{ route('invoices.show', $invoice) }}" class="font-semibold text-slate-900">{{ $invoice->invoice_number }}</a>
                                </td>
                                <td class="td">{{ $invoice->customer->name }}</td>
                                <td class="td"><x-money :amount="$invoice->remainingAmount()" /></td>
                                <td class="td"><x-status-badge :status="$invoice->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="td text-center text-slate-500">Tidak ada invoice tertunda.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-6 flex flex-wrap gap-2">
        <a href="{{ route('admin.vehicles') }}" class="btn btn-primary">Kelola Kendaraan</a>
        <a href="{{ route('admin.pricing') }}" class="btn btn-secondary">Paket & Add-on</a>
        <a href="{{ route('admin.users') }}" class="btn btn-secondary">Kelola Pengguna</a>
        <a href="{{ route('admin.activity-log') }}" class="btn btn-secondary">Activity Log</a>
    </div>
</div>
