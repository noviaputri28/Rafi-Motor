<div>
    <x-page-heading title="Dashboard Admin" subtitle="Ringkasan operasional, utilisasi armada, dan status tagihan Rafi Motor." />

    @php
        $fleetTotal = max((int) $stats['vehicles_total'], 1);
        $availPct = round(($stats['vehicles_available'] / $fleetTotal) * 100);
        $rentedPct = round(($stats['vehicles_rented'] / $fleetTotal) * 100);
        $maintPct = round(($stats['vehicles_needs_maintenance'] / $fleetTotal) * 100);
    @endphp

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card card-hover card-body relative overflow-hidden">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="stat-label">Total Kendaraan</p>
                    <p class="stat-value">{{ $stats['vehicles_total'] }}</p>
                </div>
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100" aria-hidden="true">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" /></svg>
                </div>
            </div>
            <p class="mt-3 flex items-center gap-2 text-xs text-slate-500">
                <span class="inline-flex items-center gap-1 font-semibold text-emerald-700">{{ $stats['vehicles_available'] }} tersedia</span>
                <span>·</span>
                <span class="font-medium text-blue-700">{{ $stats['vehicles_rented'] }} disewa</span>
            </p>
        </div>

        <div class="card card-hover card-body relative overflow-hidden">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="stat-label">Reservasi Aktif</p>
                    <p class="stat-value">{{ $stats['reservations_confirmed'] + $stats['reservations_on_rent'] }}</p>
                </div>
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-sky-50 text-sky-600 ring-1 ring-sky-100" aria-hidden="true">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                </div>
            </div>
            <p class="mt-3 flex items-center gap-2 text-xs text-slate-500">
                <span class="font-medium text-slate-700">{{ $stats['reservations_draft'] }} draft</span>
                <span>·</span>
                <span class="font-medium text-sky-700">{{ $stats['reservations_on_rent'] }} on rent</span>
            </p>
        </div>

        <div class="card card-hover card-body relative overflow-hidden">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="stat-label">Maintenance Aktif</p>
                    <p class="stat-value">{{ $stats['maintenances_active'] }}</p>
                </div>
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 ring-1 ring-amber-100" aria-hidden="true">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085" /></svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-500">
                <span class="font-semibold text-amber-700">{{ $stats['vehicles_needs_maintenance'] }}</span> kendaraan perlu maintenance
            </p>
        </div>

        <div class="card card-hover card-body relative overflow-hidden">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="stat-label">Pendapatan Bulan Ini</p>
                    <p class="stat-value truncate"><x-money :amount="$stats['monthly_revenue']" /></p>
                </div>
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100" aria-hidden="true">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" /></svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-500">
                <span class="font-semibold text-rose-600">{{ $stats['invoices_unpaid'] }}</span> invoice belum lunas
            </p>
        </div>
    </div>

    {{-- Fleet Status Distribution Bar --}}
    <div class="card mt-6 p-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Komposisi Status Armada</h2>
                <p class="text-xs text-slate-500">Distribusi kesiapan unit secara keseluruhan ({{ $stats['vehicles_total'] }} total unit)</p>
            </div>
            <div class="flex flex-wrap items-center gap-4 text-xs">
                <span class="inline-flex items-center gap-1.5 font-medium text-slate-700"><span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>Tersedia ({{ $availPct }}%)</span>
                <span class="inline-flex items-center gap-1.5 font-medium text-slate-700"><span class="h-2.5 w-2.5 rounded-full bg-blue-500"></span>Disewa ({{ $rentedPct }}%)</span>
                <span class="inline-flex items-center gap-1.5 font-medium text-slate-700"><span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>Perlu Servis ({{ $maintPct }}%)</span>
            </div>
        </div>
        <div class="mt-3.5 flex h-3 w-full overflow-hidden rounded-full bg-slate-100">
            @if ($availPct > 0)
                <div class="h-full bg-emerald-500 transition-all duration-300" style="width: {{ $availPct }}%"></div>
            @endif
            @if ($rentedPct > 0)
                <div class="h-full bg-blue-500 transition-all duration-300" style="width: {{ $rentedPct }}%"></div>
            @endif
            @if ($maintPct > 0)
                <div class="h-full bg-amber-500 transition-all duration-300" style="width: {{ $maintPct }}%"></div>
            @endif
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="card overflow-hidden">
            <div class="card-header">
                <h2 class="font-bold text-slate-900">Reservasi Terbaru</h2>
                <a href="{{ route('rental.reservations.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:text-indigo-700">
                    <span>Lihat semua</span>
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="th">Nomor</th>
                            <th class="th">Customer</th>
                            <th class="th">Periode</th>
                            <th class="th">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($recentReservations as $reservation)
                            <tr class="transition-colors hover:bg-slate-50/80">
                                <td class="td">
                                    <a href="{{ route('reservations.show', $reservation) }}" class="inline-flex rounded-lg bg-slate-100 px-2 py-1 font-mono text-xs font-semibold text-slate-800 hover:bg-indigo-50 hover:text-indigo-700">
                                        {{ $reservation->reservation_number }}
                                    </a>
                                </td>
                                <td class="td font-medium text-slate-800">{{ $reservation->customer->name }}</td>
                                <td class="td whitespace-nowrap text-xs text-slate-500">{{ $reservation->start_date->format('d/m/Y') }} — {{ $reservation->end_date->format('d/m/Y') }}</td>
                                <td class="td"><x-status-badge :status="$reservation->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="td py-8 text-center text-slate-500">Belum ada reservasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="card-header">
                <h2 class="font-bold text-slate-900">Invoice Menunggu Pembayaran</h2>
                <a href="{{ route('finance.invoices.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:text-indigo-700">
                    <span>Lihat semua</span>
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="th">Invoice</th>
                            <th class="th">Customer</th>
                            <th class="th">Sisa</th>
                            <th class="th">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($pendingPayments as $invoice)
                            <tr class="transition-colors hover:bg-slate-50/80">
                                <td class="td">
                                    <a href="{{ route('invoices.show', $invoice) }}" class="inline-flex rounded-lg bg-slate-100 px-2 py-1 font-mono text-xs font-semibold text-slate-800 hover:bg-indigo-50 hover:text-indigo-700">
                                        {{ $invoice->invoice_number }}
                                    </a>
                                </td>
                                <td class="td font-medium text-slate-800">{{ $invoice->customer->name }}</td>
                                <td class="td font-semibold text-slate-900"><x-money :amount="$invoice->remainingAmount()" /></td>
                                <td class="td"><x-status-badge :status="$invoice->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="td py-8 text-center text-slate-500">Tidak ada invoice tertunda.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <a href="{{ route('admin.vehicles') }}" class="card card-hover flex items-center gap-3 p-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-xs">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25" /></svg>
            </div>
            <div>
                <p class="text-sm font-bold text-slate-900">Kelola Kendaraan</p>
                <p class="text-xs text-slate-500">Armada, tarif &amp; galeri foto</p>
            </div>
        </a>
        <a href="{{ route('admin.pricing') }}" class="card card-hover flex items-center gap-3 p-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" /></svg>
            </div>
            <div>
                <p class="text-sm font-bold text-slate-900">Paket &amp; Add-on</p>
                <p class="text-xs text-slate-500">Diskon sewa &amp; layanan ekstra</p>
            </div>
        </a>
        <a href="{{ route('admin.users') }}" class="card card-hover flex items-center gap-3 p-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-600 ring-1 ring-sky-100">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
            </div>
            <div>
                <p class="text-sm font-bold text-slate-900">Kelola Pengguna</p>
                <p class="text-xs text-slate-500">Hak akses staf operasional</p>
            </div>
        </a>
        <a href="{{ route('admin.activity-log') }}" class="card card-hover flex items-center gap-3 p-4">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-amber-100">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <div>
                <p class="text-sm font-bold text-slate-900">Activity Log</p>
                <p class="text-xs text-slate-500">Audit aktivitas sistem</p>
            </div>
        </a>
    </div>
</div>
