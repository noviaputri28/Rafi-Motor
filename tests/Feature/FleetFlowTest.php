<?php

namespace Tests\Feature;

use App\Enums\CheckInStatus;
use App\Enums\CheckOutStatus;
use App\Enums\InvoiceStatus;
use App\Enums\ReservationItemStatus;
use App\Enums\ReservationStatus;
use App\Enums\VehicleStatus;
use App\Models\Addon;
use App\Models\CheckOut;
use App\Models\Invoice;
use App\Services\CheckInService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\Support\ErpTestHelpers;
use Tests\TestCase;

class FleetFlowTest extends TestCase
{
    use ErpTestHelpers;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Storage::fake('local');
    }

    public function test_check_out_is_only_allowed_for_confirmed_reservations(): void
    {
        $reservation = $this->draftReservation($this->vehicle('DK 1001 RM'), '2027-01-10', '2027-01-12');

        $this->expectException(ValidationException::class);

        $this->postCheckOut($reservation);
    }

    public function test_check_out_requires_customer_signature(): void
    {
        $reservation = $this->confirmedReservation($this->vehicle('DK 1001 RM'), '2027-01-10', '2027-01-12');

        $this->expectException(ValidationException::class);

        $this->postCheckOut($reservation, ['signature' => null]);
    }

    public function test_posting_check_out_updates_vehicle_reservation_and_stores_signature(): void
    {
        $vehicle = $this->vehicle('DK 1002 RM');
        $reservation = $this->confirmedReservation($vehicle, '2027-02-01', '2027-02-03');

        $checkOut = $this->postCheckOut($reservation);

        $this->assertSame(CheckOutStatus::Posted, $checkOut->status);
        $this->assertMatchesRegularExpression('/^CO-\d{8}-\d{4}$/', $checkOut->check_out_number);
        $this->assertNotNull($checkOut->posted_at);
        $this->assertTrue(Storage::disk('local')->exists($checkOut->customer_signature_path));

        $this->assertSame(VehicleStatus::Rented, $vehicle->fresh()->status);
        $this->assertSame(ReservationStatus::OnRent, $reservation->fresh()->status);
        $this->assertSame(ReservationItemStatus::Out, $reservation->items()->first()->status);

        $this->assertDatabaseHas('activity_logs', ['action' => 'checkout.posted']);
        $this->assertDatabaseHas('vehicle_status_logs', [
            'vehicle_id' => $vehicle->id,
            'from_status' => VehicleStatus::Available->value,
            'to_status' => VehicleStatus::Rented->value,
        ]);
    }

    public function test_reservation_item_cannot_be_checked_out_twice(): void
    {
        $reservation = $this->confirmedReservation($this->vehicle('DK 1003 RM'), '2027-03-01', '2027-03-03');
        $this->postCheckOut($reservation);

        try {
            $this->postCheckOut($reservation->fresh());
            $this->fail('Check-Out ganda seharusnya ditolak.');
        } catch (ValidationException) {
            $this->assertSame(1, CheckOut::where('reservation_id', $reservation->id)->count());
        }
    }

    public function test_check_in_creates_exactly_one_draft_invoice_and_completes_reservation(): void
    {
        $vehicle = $this->vehicle('DK 1004 RM');
        $helm = Addon::where('name', 'Helm Tambahan')->firstOrFail();
        $reservation = $this->confirmedReservation($vehicle, '2027-04-01', '2027-04-03', [
            'addons' => [$helm->id => 1],
        ]);
        $checkOut = $this->postCheckOut($reservation);

        $checkIn = $this->postCheckIn($checkOut, [], null);

        $this->assertSame(CheckInStatus::Posted, $checkIn->status);
        $this->assertMatchesRegularExpression('/^CI-\d{8}-\d{4}$/', $checkIn->check_in_number);
        $this->assertSame(VehicleStatus::Available, $vehicle->fresh()->status);
        $this->assertSame(ReservationStatus::Completed, $reservation->fresh()->status);
        $this->assertSame(ReservationItemStatus::Returned, $reservation->items()->first()->status);

        $invoice = Invoice::where('check_in_id', $checkIn->id)->firstOrFail();
        $this->assertSame(InvoiceStatus::Draft, $invoice->status);
        $this->assertSame(1, Invoice::where('check_in_id', $checkIn->id)->count());
        $this->assertEquals(790000, (float) $invoice->subtotal);
        $this->assertEquals(790000, (float) $invoice->total_amount);
        $this->assertSame($reservation->id, $invoice->reservation_id);
    }

    public function test_check_in_applies_late_and_damage_fees_to_invoice(): void
    {
        $checkOut = $this->postCheckOut(
            $this->confirmedReservation($this->vehicle('DK 1005 RM'), '2027-05-01', '2027-05-03')
        );

        $checkInItemId = $checkOut->items()->first()->id;
        $checkIn = $this->postCheckIn($checkOut, [
            $checkInItemId => ['late_fee' => 50000, 'damage_fee' => 25000],
        ]);

        $invoice = $checkIn->invoice;
        $this->assertEquals(640000, (float) $invoice->subtotal);
        $this->assertEquals(50000, (float) $invoice->late_fee);
        $this->assertEquals(25000, (float) $invoice->damage_fee);
        $this->assertEquals(715000, (float) $invoice->total_amount);
        $this->assertCount(3, $invoice->items);
    }

    public function test_check_in_resulting_in_needs_maintenance_updates_vehicle_status(): void
    {
        $vehicle = $this->vehicle('DK 2006 RM');
        $checkOut = $this->postCheckOut($this->confirmedReservation($vehicle, '2027-06-01', '2027-06-03'));

        $this->postCheckIn($checkOut, [
            $checkOut->items()->first()->id => ['result_status' => VehicleStatus::NeedsMaintenance->value],
        ]);

        $this->assertSame(VehicleStatus::NeedsMaintenance, $vehicle->fresh()->status);
        $this->assertDatabaseHas('vehicle_status_logs', [
            'vehicle_id' => $vehicle->id,
            'to_status' => VehicleStatus::NeedsMaintenance->value,
        ]);
    }

    public function test_posted_check_in_cannot_be_repeated(): void
    {
        $checkOut = $this->postCheckOut(
            $this->confirmedReservation($this->vehicle('DK 2007 RM'), '2027-07-01', '2027-07-03')
        );

        $this->postCheckIn($checkOut);

        try {
            app(CheckInService::class)->post($checkOut->fresh(), $this->user('fleet'), [
                'return_date' => '2027-07-03',
                'items' => [$checkOut->items()->first()->id => ['result_status' => 'available']],
            ]);
            $this->fail('Check-In ulang seharusnya ditolak.');
        } catch (ValidationException) {
            $this->assertSame(1, Invoice::where('reservation_id', $checkOut->reservation_id)->count());
        }
    }

    public function test_multi_vehicle_reservation_stays_on_rent_until_every_unit_is_returned(): void
    {
        $avanza = $this->vehicle('DK 1001 RM');
        $innova = $this->vehicle('DK 1002 RM');

        $reservation = $this->confirmedReservation($avanza, '2027-08-01', '2027-08-03', [
            'vehicle_ids' => [$avanza->id, $innova->id],
        ]);

        $checkOut = $this->postCheckOut($reservation);
        $itemIds = $checkOut->items()->orderBy('id')->pluck('id')->all();

        $this->postCheckIn($checkOut, [], [$itemIds[0]]);
        $this->assertSame(ReservationStatus::OnRent, $reservation->fresh()->status);

        $this->postCheckIn($checkOut->fresh(), [], [$itemIds[1]]);

        $this->assertSame(ReservationStatus::Completed, $reservation->fresh()->status);
        $this->assertSame(2, Invoice::where('reservation_id', $reservation->id)->count());

        $this->assertSame(VehicleStatus::Available, $avanza->fresh()->status);
        $this->assertSame(VehicleStatus::Available, $innova->fresh()->status);
    }
}
