<?php

namespace Tests\Feature;

use App\Enums\DepositStatus;
use App\Enums\ReservationStatus;
use App\Exceptions\VehicleNotAvailableException;
use App\Models\Addon;
use App\Models\Deposit;
use App\Models\RentalPackage;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Tests\Support\ErpTestHelpers;
use Tests\TestCase;

class ReservationFlowTest extends TestCase
{
    use ErpTestHelpers;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_create_draft_calculates_rental_addon_and_deposit_breakdown(): void
    {
        $vehicle = $this->vehicle('DK 1001 RM');
        $helm = Addon::where('name', 'Helm Tambahan')->firstOrFail();

        $reservation = $this->draftReservation($vehicle, '2027-01-10', '2027-01-12', [
            'addons' => [$helm->id => 2],
            'deposit_amount' => 100000,
        ]);

        $this->assertSame(ReservationStatus::Draft, $reservation->status);
        $this->assertMatchesRegularExpression('/^RSV-\d{8}-\d{4}$/', $reservation->reservation_number);
        $this->assertEquals(700000, (float) $reservation->subtotal);
        $this->assertEquals(60000, (float) $reservation->addon_total);
        $this->assertEquals(0, (float) $reservation->discount_total);
        $this->assertEquals(760000, (float) $reservation->total_amount);
        $this->assertEquals(100000, (float) $reservation->deposit_amount);
        $this->assertCount(1, $reservation->items);
        $this->assertCount(1, $reservation->addons);
        $this->assertDatabaseMissing('deposits', ['reservation_id' => $reservation->id]);
    }

    public function test_draft_reservation_generates_sequential_document_numbers(): void
    {
        $first = $this->draftReservation($this->vehicle('DK 1001 RM'), '2027-02-01', '2027-02-02');
        $second = $this->draftReservation($this->vehicle('DK 1002 RM'), '2027-02-01', '2027-02-02');

        $this->assertNotSame($first->reservation_number, $second->reservation_number);
        $this->assertSame(
            (int) substr($first->reservation_number, -4) + 1,
            (int) substr($second->reservation_number, -4),
        );
    }

    public function test_confirm_holds_deposit_and_sets_confirmation_metadata(): void
    {
        $reservation = $this->draftReservation($this->vehicle('DK 1003 RM'), '2027-03-01', '2027-03-03', [
            'deposit_amount' => 150000,
        ]);

        $confirmed = app(ReservationService::class)->confirm($reservation, $this->user('rental'));

        $this->assertSame(ReservationStatus::Confirmed, $confirmed->status);
        $this->assertNotNull($confirmed->confirmed_at);
        $this->assertSame($this->user('rental')->id, $confirmed->confirmed_by);

        $deposit = Deposit::where('reservation_id', $reservation->id)->firstOrFail();
        $this->assertSame(DepositStatus::Held, $deposit->status);
        $this->assertEquals(150000, (float) $deposit->amount);
    }

    public function test_confirm_without_deposit_marks_deposit_as_settled(): void
    {
        $reservation = $this->confirmedReservation($this->vehicle('DK 1004 RM'), '2027-04-01', '2027-04-02');

        $deposit = Deposit::where('reservation_id', $reservation->id)->firstOrFail();
        $this->assertSame(DepositStatus::Settled, $deposit->status);
        $this->assertEquals(0, (float) $deposit->amount);
    }

    public function test_overlapping_reservations_cannot_both_be_confirmed_and_alternatives_are_reported(): void
    {
        $booked = $this->vehicle('DK 1001 RM');

        $first = $this->draftReservation($booked, '2027-05-01', '2027-05-03');

        $second = Reservation::create([
            'reservation_number' => 'RSV-20270101-9999',
            'customer_id' => $this->customer('081377788899')->id,
            'created_by' => $this->user('rental')->id,
            'start_date' => '2027-05-01',
            'end_date' => '2027-05-03',
            'status' => ReservationStatus::Draft,
            'subtotal' => (float) $booked->daily_rate * 2,
            'total_amount' => (float) $booked->daily_rate * 2,
        ]);

        $second->items()->create([
            'vehicle_id' => $booked->id,
            'start_date' => '2027-05-01',
            'end_date' => '2027-05-03',
            'days' => 2,
            'daily_rate' => $booked->daily_rate,
            'subtotal' => (float) $booked->daily_rate * 2,
            'status' => 'booked',
        ]);

        app(ReservationService::class)->confirm($first, $this->user('rental'));

        try {
            app(ReservationService::class)->confirm($second, $this->user('rental'));
            $this->fail('Reservasi beririsan seharusnya ditolak.');
        } catch (VehicleNotAvailableException $exception) {
            $this->assertSame($booked->id, $exception->vehicle->id);
            $this->assertTrue($exception->alternatives->contains('plate_number', 'DK 1002 RM'));
        }

        $this->assertSame(ReservationStatus::Draft, $second->fresh()->status);
    }

    public function test_discount_is_applied_from_selected_package(): void
    {
        $weekly = RentalPackage::where('name', 'Mingguan')->firstOrFail();

        $reservation = $this->draftReservation($this->vehicle('DK 1002 RM'), '2027-06-01', '2027-06-08', [
            'package_id' => $weekly->id,
        ]);

        $this->assertEquals(3500000, (float) $reservation->subtotal);
        $this->assertEquals(350000, (float) $reservation->discount_total);
        $this->assertEquals(3150000, (float) $reservation->total_amount);
    }

    public function test_cancel_confirmed_reservation_is_allowed_and_deposit_is_removed(): void
    {
        $reservation = $this->confirmedReservation($this->vehicle('DK 1006 RM'), '2027-07-01', '2027-07-02', [
            'deposit_amount' => 200000,
        ]);

        $cancelled = app(ReservationService::class)->cancel($reservation, $this->user('rental'), 'Customer membatalkan.');

        $this->assertSame(ReservationStatus::Cancelled, $cancelled->status);
        $this->assertDatabaseMissing('deposits', ['reservation_id' => $reservation->id]);
    }

    public function test_non_draft_cannot_be_updated_or_confirmed_again(): void
    {
        $reservation = $this->confirmedReservation($this->vehicle('DK 2001 RM'), '2027-08-01', '2027-08-02');

        $service = app(ReservationService::class);

        try {
            $service->confirm($reservation, $this->user('rental'));
            $this->fail('Konfirmasi ulang seharusnya ditolak.');
        } catch (ValidationException) {
            $this->assertSame(ReservationStatus::Confirmed, $reservation->fresh()->status);
        }

        $this->expectException(ValidationException::class);

        $service->updateDraft($reservation, [
            'customer_id' => $reservation->customer_id,
            'start_date' => '2027-08-02',
            'end_date' => '2027-08-04',
            'vehicle_ids' => [$reservation->items->first()->vehicle_id],
        ], $this->user('rental'));
    }

    public function test_customer_cannot_confirm_or_cancel_confirmed_reservation(): void
    {
        $reservation = $this->confirmedReservation($this->vehicle('DK 2003 RM'), '2027-09-01', '2027-09-02', [
            'customer_id' => $this->user('customer')->customer->id,
        ]);

        $customer = $this->user('customer');

        $this->assertFalse(Gate::forUser($customer)->allows('confirm', $reservation));
        $this->assertFalse(Gate::forUser($customer)->allows('cancel', $reservation));
    }

    public function test_customer_cannot_modify_another_customers_draft(): void
    {
        $reservation = $this->draftReservation($this->vehicle('DK 2004 RM'), '2027-10-01', '2027-10-02', [
            'customer_id' => $this->customer('081377788899')->id,
        ]);

        $this->expectException(AuthorizationException::class);

        app(ReservationService::class)->updateDraft($reservation, [
            'customer_id' => $reservation->customer_id,
            'start_date' => '2027-10-02',
            'end_date' => '2027-10-03',
            'vehicle_ids' => [$reservation->items->first()->vehicle_id],
        ], $this->user('customer'));
    }
}
