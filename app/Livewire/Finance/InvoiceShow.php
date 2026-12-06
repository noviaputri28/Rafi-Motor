<?php

namespace App\Livewire\Finance;

use App\Enums\InvoiceStatus;
use App\Models\Deposit;
use App\Models\Invoice;
use App\Models\PaymentMethod;
use App\Services\InvoiceService;
use App\Services\PaymentService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class InvoiceShow extends Component
{
    public Invoice $invoice;

    public string $amount = '';

    public ?int $paymentMethodId = null;

    public string $paymentDate = '';

    public string $referenceNumber = '';

    public string $paymentNotes = '';

    public bool $settleDeposit = false;

    public string $depositNotes = '';

    public function mount(Invoice $invoice): void
    {
        Gate::authorize('view', $invoice);
        $this->invoice = $invoice;
        $this->paymentDate = now()->toDateString();
        $this->loadRelations();
        $this->amount = (string) $this->invoice->remainingAmount();
    }

    public function post(): void
    {
        Gate::authorize('post', $this->invoice);

        try {
            app(InvoiceService::class)->post($this->invoice, auth()->user());
            session()->flash('success', 'Invoice berhasil diposting.');
        } catch (ValidationException $exception) {
            session()->flash('error', collect($exception->errors())->flatten()->first());
        }

        $this->refreshInvoice();
    }

    public function addPayment(): void
    {
        Gate::authorize('pay', $this->invoice);

        $this->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'paymentMethodId' => ['required', 'exists:payment_methods,id'],
            'paymentDate' => ['required', 'date'],
            'referenceNumber' => ['nullable', 'string', 'max:100'],
            'paymentNotes' => ['nullable', 'string', 'max:500'],
            'settleDeposit' => ['boolean'],
            'depositNotes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            app(PaymentService::class)->post($this->invoice, auth()->user(), [
                'amount' => $this->amount,
                'payment_method_id' => $this->paymentMethodId,
                'payment_date' => $this->paymentDate,
                'reference_number' => $this->referenceNumber ?: null,
                'notes' => $this->paymentNotes ?: null,
                'settle_deposit' => $this->settleDeposit,
                'deposit_notes' => $this->depositNotes ?: null,
            ]);
            session()->flash('success', 'Pembayaran berhasil dicatat.');
        } catch (ValidationException $exception) {
            $this->addError('payment', collect($exception->errors())->flatten()->first());

            return;
        }

        $this->reset('paymentMethodId', 'referenceNumber', 'paymentNotes', 'settleDeposit', 'depositNotes');
        $this->paymentDate = now()->toDateString();
        $this->refreshInvoice();
        $this->amount = (string) $this->invoice->remainingAmount();
    }

    public function settleReservationDeposit(): void
    {
        $deposit = $this->invoice->reservation->deposit;

        if (! $deposit) {
            session()->flash('error', 'Reservasi ini tidak memiliki deposit.');

            return;
        }

        Gate::authorize('settle', $deposit);

        try {
            app(PaymentService::class)->settleDeposit($this->invoice->reservation, auth()->user(), 'Diselesaikan dari halaman invoice.');
            session()->flash('success', 'Deposit berhasil diselesaikan.');
        } catch (ValidationException $exception) {
            session()->flash('error', collect($exception->errors())->flatten()->first());
        }

        $this->refreshInvoice();
    }

    private function refreshInvoice(): void
    {
        $this->invoice->refresh();
        $this->loadRelations();
    }

    private function loadRelations(): void
    {
        $this->invoice->load([
            'items.vehicle',
            'payments.paymentMethod',
            'payments.user',
            'customer',
            'reservation.deposit',
            'reservation.items.vehicle',
            'checkIn.items.vehicle',
        ]);
    }

    public function render()
    {
        $user = auth()->user();

        return view('livewire.finance.invoice-show', [
            'paymentMethods' => PaymentMethod::where('is_active', true)->orderBy('type')->orderBy('bank_name')->get(),
            'canPost' => $user->can('post', $this->invoice) && $this->invoice->status === InvoiceStatus::Draft,
            'canPay' => $user->can('pay', $this->invoice) && $this->invoice->status === InvoiceStatus::Posted && $this->invoice->remainingAmount() > 0,
            'canSettleDeposit' => $user->can('settle', $this->invoice->reservation->deposit ?? new Deposit) && $this->invoice->reservation->deposit?->isHeld(),
            'isInternal' => $user->isInternal(),
        ]);
    }
}
