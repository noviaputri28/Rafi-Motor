<div>
    <x-page-heading title="Portal Customer" subtitle="Selamat datang, {{ auth()->user()->name }}.">
        <x-slot:actions>
            <a href="{{ route('portal.search') }}" class="btn btn-primary">Cari Kendaraan</a>
        </x-slot:actions>
    </x-page-heading>

    @if (! $customer)
        <div class="alert-warning">Profil customer belum lengkap. Hubungi admin Rafi Motor.</div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="card card-body">
                <p class="stat-label">Reservasi Aktif</p>
                <p class="stat-value">{{ $activeCount }}</p>
            </div>
            <div class="card card-body">
                <p class="stat-label">Sewa Selesai</p>
                <p class="stat-value">{{ $completedCount }}</p>
            </div>
            <div class="card card-body">
                <p class="stat-label">Tagihan Belum Lunas</p>
                <p class="stat-value"><x-money :amount="$unpaidTotal" /></p>
            </div>
            <div class="card card-body">
                <p class="stat-label">Total Pembayaran</p>
                <p class="stat-value"><x-money :amount="$spentTotal" /></p>
            </div>
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-2">
            <div class="card">
                <div class="card-header">
                    <h2 class="font-semibold text-slate-900">Reservasi Terbaru</h2>
                    <a href="{{ route('portal.reservations') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">Lihat semua</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($upcoming as $reservation)
                        <div class="flex items-center justify-between gap-3 px-5 py-3">
                            <div>
                                <a href="{{ route('reservations.show', $reservation) }}" class="font-semibold text-slate-900">{{ $reservation->reservation_number }}</a>
                                <p class="text-xs text-slate-500">{{ $reservation->start_date->format('d/m/Y') }} — {{ $reservation->end_date->format('d/m/Y') }}</p>
                            </div>
                            <x-status-badge :status="$reservation->status" />
                        </div>
                    @empty
                        <div class="px-5 py-8 text-center text-sm text-slate-500">Belum ada reservasi. <a href="{{ route('portal.search') }}" class="font-semibold underline">Cari kendaraan</a>.</div>
                    @endforelse
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2 class="font-semibold text-slate-900">Invoice Terbaru</h2></div>
                <div class="divide-y divide-slate-100">
                    @forelse ($recentInvoices as $invoice)
                        <div class="flex items-center justify-between gap-3 px-5 py-3">
                            <div>
                                <a href="{{ route('invoices.show', $invoice) }}" class="font-semibold text-slate-900">{{ $invoice->invoice_number }}</a>
                                <p class="text-xs text-slate-500">Total <x-money :amount="$invoice->total_amount" /></p>
                            </div>
                            <x-status-badge :status="$invoice->status" />
                        </div>
                    @empty
                        <div class="px-5 py-8 text-center text-sm text-slate-500">Belum ada invoice.</div>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
</div>
