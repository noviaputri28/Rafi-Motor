<div>
    <x-page-heading title="Invoice {{ $invoice->invoice_number }}" subtitle="Rincian tagihan dan pembayaran.">
        <x-slot:actions>
            @if ($canPost)
                <button type="button" wire:click="post" wire:confirm="Posting invoice ini?" class="btn btn-primary">Posting Invoice</button>
            @endif
            <a href="{{ $isInternal ? route('finance.invoices.index') : route('portal.reservations') }}" class="btn btn-secondary">Kembali</a>
        </x-slot:actions>
    </x-page-heading>

    <x-form-errors class="mb-4" />

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <div class="card">
                <div class="card-header">
                    <h2 class="font-semibold text-slate-900">Rincian Tagihan</h2>
                    <x-status-badge :status="$invoice->status" />
                </div>
                <div class="card-body grid gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-500">Customer</p>
                        <p class="font-semibold text-slate-900">{{ $invoice->customer->name }}</p>
                        <p class="text-slate-500">{{ $invoice->customer->phone }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-500">Reservasi</p>
                        <a href="{{ route('reservations.show', $invoice->reservation) }}" class="font-semibold text-slate-900 underline">{{ $invoice->reservation->reservation_number }}</a>
                        <p class="text-slate-500">{{ $invoice->reservation->start_date->format('d/m/Y') }} — {{ $invoice->reservation->end_date->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-500">Check-In</p>
                        <p class="font-semibold text-slate-900">{{ $invoice->checkIn?->check_in_number }}</p>
                        <p class="text-slate-500">{{ $invoice->checkIn?->return_date?->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-500">Tanggal Invoice</p>
                        <p class="font-semibold text-slate-900">{{ $invoice->created_at->format('d/m/Y H:i') }}</p>
                        @if ($invoice->posted_at)
                            <p class="text-slate-500">Posted {{ $invoice->posted_at->format('d/m/Y H:i') }}</p>
                        @endif
                    </div>
                </div>
                <div class="overflow-x-auto border-t border-slate-100">
                    <table class="table">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="th">Deskripsi</th>
                                <th class="th">Qty</th>
                                <th class="th">Harga</th>
                                <th class="th">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($invoice->items as $item)
                                <tr>
                                    <td class="td">{{ $item->description }}</td>
                                    <td class="td">{{ $item->quantity }}</td>
                                    <td class="td"><x-money :amount="$item->unit_price" /></td>
                                    <td class="td"><x-money :amount="$item->amount" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-slate-100 px-5 py-4">
                    <div class="ml-auto max-w-sm space-y-1 text-sm">
                        <div class="flex justify-between"><span class="text-slate-500">Subtotal</span><span><x-money :amount="$invoice->subtotal" /></span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Denda keterlambatan</span><span><x-money :amount="$invoice->late_fee" /></span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Biaya kerusakan</span><span><x-money :amount="$invoice->damage_fee" /></span></div>
                        <div class="flex justify-between border-t border-slate-200 pt-2 text-base font-bold"><span>Total</span><span><x-money :amount="$invoice->total_amount" /></span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Dibayar</span><span><x-money :amount="$invoice->paid_amount" /></span></div>
                        <div class="flex justify-between font-semibold"><span class="text-slate-500">Sisa</span><span><x-money :amount="$invoice->remainingAmount()" /></span></div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2 class="font-semibold text-slate-900">Riwayat Pembayaran</h2></div>
                <div class="overflow-x-auto">
                    <table class="table">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="th">Nomor</th>
                                <th class="th">Tanggal</th>
                                <th class="th">Metode</th>
                                <th class="th">Referensi</th>
                                <th class="th">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($invoice->payments as $payment)
                                <tr>
                                    <td class="td font-semibold text-slate-900">{{ $payment->payment_number }}</td>
                                    <td class="td">{{ $payment->payment_date->format('d/m/Y') }}</td>
                                    <td class="td">{{ $payment->paymentMethod->displayName() }}</td>
                                    <td class="td text-xs">{{ $payment->reference_number ?? '-' }}</td>
                                    <td class="td"><x-money :amount="$payment->amount" /></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="td text-center text-slate-500">Belum ada pembayaran.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($canPay)
                <div class="card">
                    <div class="card-header"><h2 class="font-semibold text-slate-900">Catat Pembayaran</h2></div>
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
                                <x-text-input id="payment-reference" wire:model="referenceNumber" />
                            </div>
                            <div class="sm:col-span-2">
                                <x-input-label for="payment-notes" value="Catatan" />
                                <x-text-input id="payment-notes" wire:model="paymentNotes" />
                            </div>
                        </div>

                        @if ($invoice->reservation->deposit?->isHeld())
                            <div class="rounded-lg border border-amber-200 bg-amber-50 p-3">
                                <label class="flex items-center gap-2 text-sm font-medium text-amber-900">
                                    <input type="checkbox" wire:model="settleDeposit" class="rounded border-amber-300 text-amber-700 focus:ring-amber-400">
                                    Selesaikan deposit <x-money :amount="$invoice->reservation->deposit->amount" /> sekaligus
                                </label>
                                @if ($settleDeposit)
                                    <div class="mt-2">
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
                <div class="card-header"><h2 class="font-semibold text-slate-900">Deposit</h2></div>
                <div class="card-body text-sm">
                    @if ($invoice->reservation->deposit)
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-semibold text-slate-900"><x-money :amount="$invoice->reservation->deposit->amount" /></p>
                                <p class="text-xs text-slate-500">Ditahan {{ $invoice->reservation->deposit->held_at?->format('d/m/Y H:i') ?? '-' }}</p>
                            </div>
                            <x-status-badge :status="$invoice->reservation->deposit->status" />
                        </div>
                        @if ($canSettleDeposit)
                            <button type="button" wire:click="settleReservationDeposit" wire:confirm="Selesaikan deposit reservasi ini?" class="btn btn-secondary mt-3 w-full">Selesaikan Deposit</button>
                        @endif
                    @else
                        <p class="text-slate-500">Tidak ada deposit.</p>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2 class="font-semibold text-slate-900">Status</h2></div>
                <div class="card-body space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-slate-500">Invoice</span><x-status-badge :status="$invoice->status" /></div>
                    <div class="flex justify-between"><span class="text-slate-500">Reservasi</span><x-status-badge :status="$invoice->reservation->status" /></div>
                </div>
            </div>
        </div>
    </div>
</div>
