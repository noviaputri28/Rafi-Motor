<div>
    <x-page-heading title="Portal Customer" subtitle="Selamat datang, {{ auth()->user()->name }}. Pantau reservasi dan tagihan Anda.">
        <x-slot:actions>
            <a href="{{ route('portal.search') }}" class="btn btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                <span>Cari Kendaraan</span>
            </a>
        </x-slot:actions>
    </x-page-heading>

    @if (! $customer)
        <div class="alert-warning">Profil customer belum lengkap. Hubungi admin Rafi Motor.</div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="card card-hover card-body">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="stat-label">Reservasi Aktif</p>
                        <p class="stat-value">{{ $activeCount }}</p>
                    </div>
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100" aria-hidden="true">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75" /></svg>
                    </div>
                </div>
            </div>

            <div class="card card-hover card-body">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="stat-label">Sewa Selesai</p>
                        <p class="stat-value">{{ $completedCount }}</p>
                    </div>
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100" aria-hidden="true">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                </div>
            </div>

            <div class="card card-hover card-body">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="stat-label">Tagihan Belum Lunas</p>
                        <p class="stat-value truncate"><x-money :amount="$unpaidTotal" /></p>
                    </div>
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-rose-50 text-rose-600 ring-1 ring-rose-100" aria-hidden="true">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>
                    </div>
                </div>
            </div>

            <div class="card card-hover card-body">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="stat-label">Total Pembayaran</p>
                        <p class="stat-value truncate"><x-money :amount="$spentTotal" /></p>
                    </div>
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-sky-50 text-sky-600 ring-1 ring-sky-100" aria-hidden="true">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" /></svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-2">
            <div class="card overflow-hidden">
                <div class="card-header">
                    <h2 class="font-bold text-slate-900">Reservasi Terbaru</h2>
                    <a href="{{ route('portal.reservations') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">Lihat semua</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($upcoming as $reservation)
                        <div class="flex items-center justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-slate-50/80">
                            <div class="min-w-0">
                                <a href="{{ route('reservations.show', $reservation) }}" class="inline-flex rounded-lg bg-slate-100 px-2 py-0.5 font-mono text-xs font-semibold text-slate-900 hover:bg-indigo-50 hover:text-indigo-700">
                                    {{ $reservation->reservation_number }}
                                </a>
                                <p class="mt-1 text-xs text-slate-500">{{ $reservation->start_date->format('d/m/Y') }} — {{ $reservation->end_date->format('d/m/Y') }}</p>
                            </div>
                            <x-status-badge :status="$reservation->status" class="shrink-0" />
                        </div>
                    @empty
                        <div class="px-5 py-10 text-center text-sm text-slate-500">
                            Belum ada reservasi. <a href="{{ route('portal.search') }}" class="font-semibold text-indigo-600 underline">Cari kendaraan</a>.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="card overflow-hidden">
                <div class="card-header"><h2 class="font-bold text-slate-900">Invoice Terbaru</h2></div>
                <div class="divide-y divide-slate-100">
                    @forelse ($recentInvoices as $invoice)
                        <div class="flex items-center justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-slate-50/80">
                            <div class="min-w-0">
                                <a href="{{ route('invoices.show', $invoice) }}" class="inline-flex rounded-lg bg-slate-100 px-2 py-0.5 font-mono text-xs font-semibold text-slate-900 hover:bg-indigo-50 hover:text-indigo-700">
                                    {{ $invoice->invoice_number }}
                                </a>
                                <p class="mt-1 text-xs text-slate-500">Total <span class="font-semibold text-slate-700"><x-money :amount="$invoice->total_amount" /></span></p>
                            </div>
                            <x-status-badge :status="$invoice->status" class="shrink-0" />
                        </div>
                    @empty
                        <div class="px-5 py-10 text-center text-sm text-slate-500">Belum ada invoice.</div>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
</div>
