<?php

namespace Tests\Feature;

use App\Enums\VehicleStatus;
use App\Models\Vehicle;
use App\Services\AvailabilityService;
use App\Services\MaintenanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\ErpTestHelpers;
use Tests\TestCase;

class AvailabilityTest extends TestCase
{
    use ErpTestHelpers;
    use RefreshDatabase;

    private AvailabilityService $availability;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->availability = app(AvailabilityService::class);
    }

    public function test_overlap_follows_intersection_rule_and_touching_periods_are_allowed(): void
    {
        $vehicle = $this->vehicle('DK 1001 RM');
        $this->confirmedReservation($vehicle, '2027-01-10', '2027-01-12');

        $this->assertFalse($this->availability->isAvailable($vehicle, '2027-01-11', '2027-01-13'));
        $this->assertFalse($this->availability->isAvailable($vehicle, '2027-01-09', '2027-01-11'));
        $this->assertFalse($this->availability->isAvailable($vehicle, '2027-01-09', '2027-01-13'));

        $this->assertTrue($this->availability->isAvailable($vehicle, '2027-01-12', '2027-01-14'));
        $this->assertTrue($this->availability->isAvailable($vehicle, '2027-01-08', '2027-01-10'));
    }

    public function test_draft_reservations_do_not_block_availability(): void
    {
        $vehicle = $this->vehicle('DK 1001 RM');
        $this->draftReservation($vehicle, '2027-02-01', '2027-02-03');

        $this->assertTrue($this->availability->isAvailable($vehicle, '2027-02-01', '2027-02-03'));
    }

    public function test_maintenance_schedule_blocks_overlapping_period(): void
    {
        $vehicle = $this->vehicle('DK 1006 RM');

        app(MaintenanceService::class)->schedule($vehicle, $this->user('maintenance'), [
            'type' => 'Servis Rutin',
            'start_date' => '2027-03-01',
            'end_date' => '2027-03-03',
            'description' => 'Servis berkala.',
            'items' => [['description' => 'Ganti oli', 'cost' => 100000]],
        ]);

        $vehicle->refresh();
        $this->assertSame(VehicleStatus::Unavailable, $vehicle->status);

        $this->assertFalse($this->availability->isAvailable($vehicle, '2027-03-02', '2027-03-04'));
        $this->assertTrue($this->availability->isAvailable($vehicle, '2027-03-03', '2027-03-05'));
    }

    public function test_vehicle_that_needs_maintenance_is_never_available(): void
    {
        $vehicle = $this->vehicle('DK 2002 RM');
        Vehicle::whereKey($vehicle->id)->update(['status' => VehicleStatus::NeedsMaintenance->value]);

        $this->assertFalse($this->availability->isAvailable($vehicle->fresh(), '2027-04-01', '2027-04-03'));
    }

    public function test_alternatives_return_same_category_vehicles_that_are_free(): void
    {
        $booked = $this->vehicle('DK 1001 RM');
        $this->confirmedReservation($booked, '2027-05-01', '2027-05-03');

        $alternatives = $this->availability->alternatives($booked, '2027-05-01', '2027-05-03');

        $this->assertTrue($alternatives->contains('plate_number', 'DK 1002 RM'));
        $this->assertFalse($alternatives->contains('plate_number', 'DK 1001 RM'));
        $this->assertFalse($alternatives->contains('plate_number', 'DK 2001 RM'));
    }

    public function test_rented_status_does_not_block_future_non_overlapping_periods(): void
    {
        $vehicle = $this->vehicle('DK 1005 RM');
        $this->confirmedReservation($vehicle, '2027-06-01', '2027-06-03');
        Vehicle::whereKey($vehicle->id)->update(['status' => VehicleStatus::Rented->value]);

        $this->assertFalse($this->availability->isAvailable($vehicle->fresh(), '2027-06-02', '2027-06-04'));
        $this->assertTrue($this->availability->isAvailable($vehicle->fresh(), '2027-06-10', '2027-06-12'));
    }
}
