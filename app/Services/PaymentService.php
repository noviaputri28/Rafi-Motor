<?php

namespace App\Services;

use App\Enums\DepositStatus;
use App\Enums\InvoiceStatus;
use App\Enums\PaymentStatus;
use App\Enums\ReservationStatus;
use App\Models\Deposit;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    public function __construct(
        private readonly DocumentNumberService $numbers,
        private readonly ActivityLogService $activity,
        private readonly RevenueReportService $revenueReports,
    ) {}

    public function post(Invoice $invoice, User $actor, array $data): Payment
    {
        $amount = round((float) ($data['amount'] ?? 0), 2);

        if ($amount <= 0) {
            throw ValidationException::withMessages(['amount' => 'Jumlah pembayaran harus lebih dari nol.']);
        }

        return DB::transaction(function () use ($invoice, $actor, $data, $amount) {
            $lockedInvoice = Invoice::lockForUpdate()->findOrFail($invoice->id);

            if ($lockedInvoice->status !== InvoiceStatus::Posted) {
                throw ValidationException::withMessages(['invoice' => 'Pembayaran hanya dapat dicatat untuk invoice berstatus Posted.']);
            }

            if ($amount > $lockedInvoice->remainingAmount() + 0.01) {
                throw ValidationException::withMessages([
                    'amount' => 'Jumlah pembayaran melebihi sisa tagihan (Rp '.number_format($lockedInvoice->remainingAmount(), 0, ',', '.').').',
                ]);
            }

            $payment = Payment::create([
                'payment_number' => $this->numbers->generate('PAY', 'payments', 'payment_number'),
                'invoice_id' => $lockedInvoice->id,
                'payment_method_id' => $data['payment_method_id'],
                'user_id' => $actor->id,
                'amount' => $amount,
                'payment_date' => Carbon::parse($data['payment_date'] ?? now())->toDateString(),
                'reference_number' => $data['reference_number'] ?? null,
                'status' => PaymentStatus::Posted,
                'notes' => $data['notes'] ?? null,
                'posted_at' => now(),
            ]);

            $lockedInvoice->paid_amount = (float) $lockedInvoice->paid_amount + $amount;
            $lockedInvoice->save();

            $this->revenueReports->record($payment);

            if (! empty($data['settle_deposit'])) {
                $this->settleDepositModel($lockedInvoice->reservation, $actor, $data['deposit_notes'] ?? null);
            }

            $this->syncCompletion($lockedInvoice->reservation->fresh());

            $this->activity->log('payment.posted', $payment, "Pembayaran {$payment->payment_number} sebesar Rp ".number_format($amount, 0, ',', '.').' dicatat.');

            return $payment->fresh(['invoice', 'paymentMethod']);
        });
    }

    public function settleDeposit(Reservation $reservation, User $actor, ?string $notes = null): Deposit
    {
        return DB::transaction(function () use ($reservation, $actor, $notes) {
            $deposit = $this->settleDepositModel($reservation, $actor, $notes);

            $this->syncCompletion($reservation->fresh());

            return $deposit;
        });
    }

    private function settleDepositModel(Reservation $reservation, User $actor, ?string $notes): Deposit
    {
        $deposit = $reservation->deposit()->lockForUpdate()->first();

        if (! $deposit) {
            throw ValidationException::withMessages(['deposit' => 'Reservasi ini tidak memiliki deposit.']);
        }

        if ($deposit->status === DepositStatus::Settled) {
            throw ValidationException::withMessages(['deposit' => 'Deposit sudah diselesaikan.']);
        }

        $deposit->update([
            'status' => DepositStatus::Settled,
            'settled_at' => now(),
            'settled_by' => $actor->id,
            'notes' => $notes,
        ]);

        $this->activity->log('deposit.settled', $deposit, "Deposit reservasi {$reservation->reservation_number} diselesaikan.");

        return $deposit->fresh();
    }

    private function syncCompletion(Reservation $reservation): void
    {
        $deposit = $reservation->deposit;
        $depositSettled = ! $deposit
            || $deposit->status === DepositStatus::Settled
            || (float) $deposit->amount <= 0;

        if ($depositSettled) {
            foreach ($reservation->invoices()->where('status', InvoiceStatus::Posted->value)->get() as $invoice) {
                if ($invoice->isFullyPaid()) {
                    $invoice->update([
                        'status' => InvoiceStatus::Paid,
                        'paid_at' => now(),
                    ]);
                }
            }
        }

        $allInvoicesPaid = $reservation->invoices()->exists()
            && ! $reservation->invoices()->where('status', '!=', InvoiceStatus::Paid->value)->exists();

        if ($allInvoicesPaid && $depositSettled && $reservation->status === ReservationStatus::Completed) {
            $reservation->update(['status' => ReservationStatus::Closed]);

            $this->activity->log('reservation.closed', $reservation, "Reservasi {$reservation->reservation_number} ditutup otomatis.");
        }
    }
}
