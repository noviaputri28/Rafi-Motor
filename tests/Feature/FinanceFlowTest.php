<?php

namespace Tests\Feature;

use App\Enums\DepositStatus;
use App\Enums\InvoiceStatus;
use App\Enums\PaymentStatus;
use App\Enums\ReservationStatus;
use App\Models\CheckIn;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\RevenueReport;
use App\Services\InvoiceService;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\Support\ErpTestHelpers;
use Tests\TestCase;

class FinanceFlowTest extends TestCase
{
    use ErpTestHelpers;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Storage::fake('local');
    }

    public function test_payment_is_only_allowed_for_posted_invoice(): void
    {
        $checkIn = $this->makeCheckIn(deposit: 100000);
        $invoice = $checkIn->invoice;

        $this->assertSame(InvoiceStatus::Draft, $invoice->status);
        $this->assertEquals(700000, (float) $invoice->total_amount);
        $this->assertEquals(100000, (float) $invoice->deposit_amount);

        try {
            $this->pay($invoice, 100000);
            $this->fail('Pembayaran untuk invoice draft seharusnya ditolak.');
        } catch (ValidationException) {
            $this->assertDatabaseCount('payments', 0);
        }
    }

    public function test_partial_payment_updates_invoice_and_revenue_report(): void
    {
        $invoice = $this->postedInvoice($this->makeCheckIn(deposit: 100000));

        $payment = $this->pay($invoice, 100000, '2027-08-15');

        $this->assertSame(PaymentStatus::Posted, $payment->status);
        $this->assertMatchesRegularExpression('/^PAY-\d{8}-\d{4}$/', $payment->payment_number);
        $this->assertEquals(100000, (float) $invoice->fresh()->paid_amount);
        $this->assertSame(InvoiceStatus::Posted, $invoice->fresh()->status);
        $this->assertEquals(600000, $invoice->fresh()->remainingAmount());

        $report = RevenueReport::where('period', '2027-08')->firstOrFail();
        $this->assertEquals(100000, (float) $report->total_revenue);
        $this->assertSame(1, $report->transaction_count);
        $this->assertSame($report->id, $payment->fresh()->revenue_report_id);
    }

    public function test_overpayment_is_rejected_without_changing_paid_amount(): void
    {
        $invoice = $this->postedInvoice($this->makeCheckIn(deposit: 100000));
        $this->pay($invoice, 100000, '2027-09-10');

        try {
            $this->pay($invoice->fresh(), 600000.02, '2027-09-11');
            $this->fail('Overpayment seharusnya ditolak.');
        } catch (ValidationException) {
            $this->assertEquals(100000, (float) $invoice->fresh()->paid_amount);
            $this->assertDatabaseCount('payments', 1);
        }
    }

    public function test_fully_paid_invoice_stays_posted_until_deposit_is_settled_then_closes_reservation(): void
    {
        $checkIn = $this->makeCheckIn(deposit: 100000);
        $invoice = $this->postedInvoice($checkIn);
        $reservation = $checkIn->checkOut->reservation;

        $this->pay($invoice, (float) $invoice->total_amount, '2027-10-05');

        $this->assertSame(InvoiceStatus::Posted, $invoice->fresh()->status);
        $this->assertSame(ReservationStatus::Completed, $reservation->fresh()->status);
        $this->assertSame(DepositStatus::Held, $reservation->deposit->fresh()->status);

        app(PaymentService::class)->settleDeposit($reservation->fresh(), $this->user('finance'), 'Deposit dikembalikan.');

        $this->assertSame(DepositStatus::Settled, $reservation->deposit->fresh()->status);
        $this->assertSame(InvoiceStatus::Paid, $invoice->fresh()->status);
        $this->assertNotNull($invoice->fresh()->paid_at);
        $this->assertSame(ReservationStatus::Closed, $reservation->fresh()->status);
    }

    public function test_zero_deposit_reservation_closes_immediately_after_full_payment(): void
    {
        $checkIn = $this->makeCheckIn(deposit: 0);
        $invoice = $this->postedInvoice($checkIn);
        $reservation = $checkIn->checkOut->reservation;

        $this->assertSame(DepositStatus::Settled, $reservation->deposit->status);

        $this->pay($invoice, (float) $invoice->total_amount, '2027-11-01');

        $this->assertSame(InvoiceStatus::Paid, $invoice->fresh()->status);
        $this->assertSame(ReservationStatus::Closed, $reservation->fresh()->status);
    }

    public function test_settling_deposit_before_full_payment_does_not_mark_invoice_paid(): void
    {
        $checkIn = $this->makeCheckIn(deposit: 100000);
        $invoice = $this->postedInvoice($checkIn);
        $reservation = $checkIn->checkOut->reservation;

        app(PaymentService::class)->settleDeposit($reservation, $this->user('finance'), 'Deposit selesai.');
        $this->assertSame(InvoiceStatus::Posted, $invoice->fresh()->status);

        $this->pay($invoice, (float) $invoice->total_amount, '2027-11-02');

        $this->assertSame(InvoiceStatus::Paid, $invoice->fresh()->status);
        $this->assertSame(ReservationStatus::Closed, $reservation->fresh()->status);
    }

    public function test_multiple_partial_payments_accumulate_in_revenue_report(): void
    {
        $invoice = $this->postedInvoice($this->makeCheckIn(deposit: 0));

        $this->pay($invoice, 200000, '2027-12-01');
        $this->pay($invoice->fresh(), 500000, '2027-12-02');

        $report = RevenueReport::where('period', '2027-12')->firstOrFail();
        $this->assertEquals(700000, (float) $report->total_revenue);
        $this->assertSame(2, $report->transaction_count);
        $this->assertSame(InvoiceStatus::Paid, $invoice->fresh()->status);
    }

    public function test_invoice_cannot_be_posted_twice(): void
    {
        $invoice = $this->postedInvoice($this->makeCheckIn(deposit: 0));

        $this->expectException(ValidationException::class);

        app(InvoiceService::class)->post($invoice, $this->user('finance'));
    }

    public function test_settled_deposit_cannot_be_settled_again(): void
    {
        $checkIn = $this->makeCheckIn(deposit: 100000);
        $reservation = $checkIn->checkOut->reservation;

        app(PaymentService::class)->settleDeposit($reservation, $this->user('finance'), 'Selesai.');

        $this->expectException(ValidationException::class);

        app(PaymentService::class)->settleDeposit($reservation->fresh(), $this->user('finance'), 'Selesai lagi.');
    }

    public function test_paid_invoice_rejects_additional_payment(): void
    {
        $checkIn = $this->makeCheckIn(deposit: 0);
        $invoice = $this->postedInvoice($checkIn);
        $this->pay($invoice, (float) $invoice->total_amount, '2027-12-05');

        $this->expectException(ValidationException::class);

        $this->pay($invoice->fresh(), 1, '2027-12-06');
    }

    private function makeCheckIn(float $deposit): CheckIn
    {
        return $this->checkedInInvoice(
            $this->vehicle('DK 1001 RM'),
            '2027-08-01',
            '2027-08-03',
            ['deposit_amount' => $deposit],
        );
    }

    private function postedInvoice(CheckIn $checkIn): Invoice
    {
        return app(InvoiceService::class)->post($checkIn->invoice->fresh(), $this->user('finance'));
    }

    private function pay(Invoice $invoice, float $amount, string $date = '2027-08-02'): Payment
    {
        return app(PaymentService::class)->post($invoice, $this->user('finance'), [
            'amount' => $amount,
            'payment_method_id' => $this->transferMethod()->id,
            'payment_date' => $date,
            'reference_number' => 'TEST-'.$date,
        ]);
    }
}
