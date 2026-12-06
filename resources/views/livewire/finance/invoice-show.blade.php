<div>
    <x-page-heading title="Invoice {{ $invoice->invoice_number }}" subtitle="Rincian tagihan, riwayat pembayaran, dan penyelesaian deposit.">
        <x-slot:actions>
            @if ($canPost)
                <button type="button" wire:click="post" wire:confirm="Posting invoice ini?" class="btn btn-primary">Posting Invoice</button>
            @endif
            <a href="{{ $isInternal ? route('finance.invoices.index') : route('portal.reservations') }}" class="btn btn-secondary">Kembali</a>
        </x-slot:actions>
    </x-page-heading>

    <x-form-errors class="mb-5" />

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <div class="card overflow-hidden">
                <div class="card-header bg-gradient-to-r from-slate-900 to-indigo-950 text-white">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-indigo-300">Dokumen Tagihan</p>
                        <h2 class="font-mono text-base font-bold">{{ $invoice->invoice_number }}</h2>
                    </div>
                    <x-status-badge :status="$invoice->status" class="bg-white/95 shadow-xs" />
                </div>
                <div class="card-body grid gap-5 text-sm sm:grid-cols-2">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Customer</p>
                        <p class="mt-1 font-bold text-slate-900">{{ $invoice->customer->name }}</p>
                        <p class="text-slate-500">{{ $invoice->customer->phone }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Reservasi</p>
                        <a href="{{ route('reservations.show', $invoice->reservation) }}" class="mt-1 inline-block font-mono font-bold text-indigo-600 underline">{{ $invoice->reservation->reservation_number }}</a>
                        <p class="text-slate-500">{{ $invoice->reservation->start_date->format('d/m/Y') }} — {{ $invoice->reservation->end_date->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Check-In</p>
                        <p class="mt-1 font-mono font-semibold text-slate-900">{{ $invoice->checkIn?->check_in_number ?? '-' }}</p>
                        <p class="text-slate-500">{{ $invoice->checkIn?->return_date?->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Tanggal Invoice</p>
                        <p class="mt-1 font-semibold text-slate-900">{{ $invoice->created_at->format('d/m/Y H:i') }}</p>
                        @if ($invoice->posted_at)
                            <p class="text-xs text-slate-500">Posted {{ $invoice->posted_at->format('d/m/Y H:i') }}</p>
                        @endif
                    </div>
                </div>
                <div class="overflow-x-auto border-t border-slate-100">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="th">Deskripsi</th>
                                <th class="th">Qty</th>
                                <th class="th">Harga</th>
                                <th class="th text-right">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($invoice->items as $item)
                                <tr class="hover:bg-slate-50/80">
                                    <td class="td font-medium text-slate-800">{{ $item->description }}</td>
                                    <td class="td tabular-nums">{{ $item->quantity }}</td>
                                    <td class="td"><x-money :amount="$item->unit_price" /></td>
                                    <td class="td text-right font-semibold text-slate-900"><x-money :amount="$item->amount" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-slate-100 bg-slate-50/60 px-5 py-4">
                    <div class="ml-auto max-w-sm space-y-2 text-sm">
                        <div class="flex justify-between"><span class="text-slate-500">Subtotal</span><span class="font-medium text-slate-900"><x-money :amount="$invoice->subtotal" /></span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Denda keterlambatan</span><span class="font-medium text-slate-900"><x-money :amount="$invoice->late_fee" /></span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Biaya kerusakan</span><span class="font-medium text-slate-900"><x-money :amount="$invoice->damage_fee" /></span></div>
                        <div class="flex justify-between border-t border-dashed border-slate-300 pt-2.5 text-base font-extrabold text-slate-900"><span>Total</span><span><x-money :amount="$invoice->total_amount" /></span></div>
                        <div class="flex justify-between text-emerald-700"><span>Dibayar</span><span class="font-semibold"><x-money :amount="$invoice->paid_amount" /></span></div>
                        <div class="flex justify-between rounded-xl bg-white px-3 py-2 font-bold ring-1 ring-slate-200"><span class="text-slate-600">Sisa Tagihan</span><span class="{{ $invoice->remainingAmount() > 0 ? 'text-rose-600' : 'text-emerald-700' }}"><x-money :amount="$invoice->remainingAmount()" /></span></div>
                    </div>
                </div>
            </div>

            <div class="card overflow-hidden">
                <div class="card-header"><h2 class="font-bold text-slate-900">Riwayat Pembayaran</h2></div>
                <div class="overflow-x-auto">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="th">Nomor</th>
                                <th class="th">Tanggal</th>
                                <th class="th">Metode</th>
                                <th class="th">Referensi</th>
                                <th class="th text-right">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($invoice->payments as $payment)
                                <tr class="hover:bg-slate-50/80">
                                    <td class="td font-mono text-xs font-bold text-slate-900">{{ $payment->payment_number }}</td>
                                    <td class="td whitespace-nowrap text-xs text-slate-600">{{ $payment->payment_date->format('d/m/Y') }}</td>
                                    <td class="td">{{ $payment->paymentMethod->displayName() }}</td>
                                    <td class="td font-mono text-xs text-slate-500">{{ $payment->reference_number ?? '-' }}</td>
                                    <td class="td text-right font-bold text-emerald-700"><x-money :amount="$payment->amount" /></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="td py-8 text-center text-slate-500">Belum ada pembayaran.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($canPay)
                <div class="card overflow-hidden">
                    <div class="card-header bg-slate-50/70"><h2 class="font-bold text-slate-900">Catat Pembayaran</h2></div>
                    <form wire:submit="addPayment" class="card-body space-y-4">
                        @error('payment') <div class="alert-error">{{ $message }}</div> @enderror

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <x-input-label for="payment-amount" value="Jumlah (Rp)" />
                                <x-text-input id="payment-amount" type="number" min="0" step="0.01" wire:model="amount" />
                                @error('amount') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <x-input-label for="payment-method" value="Metode Pembayaran" />
                                <x-select-input id="payment-method" wire:model="paymentMethodId">
                                    <option value="">Pilih metode</option>
                                    @foreach ($paymentMethods as $method)
                                        <option value="{{ $method->id }}">{{ $method->displayName() }} ({{ $method->type->label() }})</option>
                                    @endforeach
                                </x-select-input>
                                @error('paymentMethodId') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <x-input-label for="payment-date" value="Tanggal Bayar" />
                                <x-text-input id="payment-date" type="date" wire:model="paymentDate" />
                                @error('paymentDate') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <x-input-label for="payment-reference" value="No. Referensi" />
                                <x-text-input id="payment-reference" wire:model="referenceNumber" placeholder="Opsional" />
                            </div>
                            <div class="sm:col-span-2">
                                <x-input-label for="payment-notes" value="Catatan" />
                                <x-text-input id="payment-notes" wire:model="paymentNotes" />
                            </div>
                        </div>

                        @if ($invoice->reservation->deposit?->isHeld())
                            <div class="rounded-xl border border-amber-200 bg-amber-50 p-3.5">
                                <label class="flex cursor-pointer items-center gap-2.5 text-sm font-semibold text-amber-900 select-none">
                                    <input type="checkbox" wire:model="settleDeposit" class="h-4 w-4 rounded border-amber-300 text-amber-700 focus:ring-amber-400">
                                    <span>Selesaikan deposit <x-money :amount="$invoice->reservation->deposit->amount" /> sekaligus</span>
                                </label>
                                @if ($settleDeposit)
                                    <div class="mt-2.5">
                                        <x-text-input wire:model="depositNotes" placeholder="Catatan deposit" />
                                    </div>
                                @endif
                            </div>
                        @endif

                        <x-primary-button>Simpan Pembayaran</x-primary-button>
                    </form>
                </div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="card">
                <div class="card-header"><h2 class="font-bold text-slate-900">Deposit</h2></div>
                <div class="card-body text-sm">
                    @if ($invoice->reservation->deposit)
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-base font-bold text-slate-900"><x-money :amount="$invoice->reservation->deposit->amount" /></p>
                                <p class="text-xs text-slate-500">Ditahan {{ $invoice->reservation->deposit->held_at?->format('d/m/Y H:i') ?? '-' }}</p>
                            </div>
                            <x-status-badge :status="$invoice->reservation->deposit->status" />
                        </div>
                        @if ($canSettleDeposit)
                            <button type="button" wire:click="settleReservationDeposit" wire:confirm="Selesaikan deposit reservasi ini?" class="btn btn-secondary mt-4 w-full">Selesaikan Deposit</button>
                        @endif
                    @else
                        <p class="text-slate-500">Tidak ada deposit.</p>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2 class="font-bold text-slate-900">Status Terkait</h2></div>
                <div class="card-body space-y-3 text-sm">
                    <div class="flex items-center justify-between"><span class="text-slate-500">Invoice</span><x-status-badge :status="$invoice->status" /></div>
                    <div class="flex items-center justify-between"><span class="text-slate-500">Reservasi</span><x-status-badge :status="$invoice->reservation->status" /></div>
                </div>
            </div>
        </div>
    </div>
</div>
