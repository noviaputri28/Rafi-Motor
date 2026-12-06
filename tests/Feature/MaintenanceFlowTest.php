<?php

namespace Tests\Feature;

use App\Enums\MaintenanceStatus;
use App\Enums\VehicleReadyStatus;
use App\Enums\VehicleStatus;
use App\Exceptions\VehicleNotAvailableException;
use App\Models\Vehicle;
use App\Services\AvailabilityService;
use App\Services\MaintenanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\Support\ErpTestHelpers;
use Tests\TestCase;

class MaintenanceFlowTest extends TestCase
{
    use ErpTestHelpers;
    use RefreshDatabase;

    private MaintenanceService $maintenance;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->maintenance = app(MaintenanceService::class);
    }

    public function test_scheduling_maintenance_that_overlaps_confirmed_reservation_is_rejected(): void
    {
        $vehicle = $this->vehicle('DK 1001 RM');
        $this->confirmedReservation($vehicle, '2027-01-10', '2027-01-12');

        try {
            $this->maintenance->schedule($vehicle, $this->user('maintenance'), [
                'type' => 'Servis',
                'start_date' => '2027-01-11',
                'end_date' => '2027-01-13',
            ]);
            $this->fail('Jadwal maintenance yang bentrok seharusnya ditolak.');
        } catch (ValidationException) {
            $this->assertDatabaseCount('maintenances', 0);
            $this->assertSame(VehicleStatus::Available, $vehicle->fresh()->status);
        }
    }

    public function test_scheduled_maintenance_blocks_reservation_creation_and_sets_vehicle_unavailable(): void
    {
        $vehicle = $this->vehicle('DK 1002 RM');

        $maintenance = $this->maintenance->schedule($vehicle, $this->user('maintenance'), [
            'type' => 'Servis Rutin',
            'start_date' => '2027-02-01',
            'end_date' => '2027-02-03',
            'items' => [['description' => 'Ganti oli', 'cost' => 100000]],
        ]);

        $this->assertSame(MaintenanceStatus::Scheduled, $maintenance->status);
        $this->assertMatchesRegularExpression('/^MNT-\d{8}-\d{4}$/', $maintenance->maintenance_number);
        $this->assertSame(VehicleStatus::Unavailable, $vehicle->fresh()->status);

        $this->expectException(VehicleNotAvailableException::class);

        $this->draftReservation($vehicle->fresh(), '2027-02-02', '2027-02-04');
    }

    public function test_vehicle_ready_completes_maintenance_and_restores_availability(): void
    {
        $vehicle = $this->vehicle('DK 1004 RM');
        $maintenance = $this->maintenance->schedule($vehicle, $this->user('maintenance'), [
            'type' => 'Servis Rutin',
            'start_date' => '2027-03-01',
            'end_date' => '2027-03-03',
        ]);

        $started = $this->maintenance->start($maintenance, $this->user('maintenance'));
        $this->assertSame(MaintenanceStatus::InProgress, $started->status);
        $this->assertNotNull($started->started_at);

        $ready = $this->maintenance->complete($started, $this->user('maintenance'), [
            'ready_date' => '2027-03-03',
            'notes' => 'Selesai diservis.',
        ]);

        $this->assertSame(VehicleReadyStatus::Posted, $ready->status);
        $this->assertMatchesRegularExpression('/^VR-\d{8}-\d{4}$/', $ready->vehicle_ready_number);
        $this->assertSame(MaintenanceStatus::Completed, $maintenance->fresh()->status);
        $this->assertSame(VehicleStatus::Available, $vehicle->fresh()->status);
        $this->assertNotNull($maintenance->fresh()->completed_at);

        $this->assertTrue(app(AvailabilityService::class)->isAvailable($vehicle->fresh(), '2027-03-01', '2027-03-03'));
    }

    public function test_maintenance_cannot_be_started_twice_or_completed_before_started(): void
    {
        $vehicle = $this->vehicle('DK 1005 RM');
        $maintenance = $this->maintenance->schedule($vehicle, $this->user('maintenance'), [
            'type' => 'Servis',
            'start_date' => '2027-04-01',
            'end_date' => '2027-04-02',
        ]);

        try {
            $this->maintenance->complete($maintenance, $this->user('maintenance'), []);
            $this->fail('Vehicle Ready sebelum In Progress seharusnya ditolak.');
        } catch (ValidationException) {
            $this->assertSame(MaintenanceStatus::Scheduled, $maintenance->fresh()->status);
        }

        $this->maintenance->start($maintenance, $this->user('maintenance'));

        $this->expectException(ValidationException::class);
        $this->maintenance->start($maintenance->fresh(), $this->user('maintenance'));
    }

    public function test_cancelling_scheduled_maintenance_restores_previous_vehicle_status(): void
    {
        $vehicle = $this->vehicle('DK 1006 RM');
        $maintenance = $this->maintenance->schedule($vehicle, $this->user('maintenance'), [
            'type' => 'Servis',
            'start_date' => '2027-05-01',
            'end_date' => '2027-05-02',
        ]);

        $cancelled = $this->maintenance->cancel($maintenance, $this->user('maintenance'), 'Batal.');

        $this->assertSame(MaintenanceStatus::Cancelled, $cancelled->status);
        $this->assertSame(VehicleStatus::Available, $vehicle->fresh()->status);
        $this->assertTrue(app(AvailabilityService::class)->isAvailable($vehicle->fresh(), '2027-05-01', '2027-05-02'));
    }

    public function test_completed_maintenance_cannot_be_cancelled(): void
    {
        $vehicle = $this->vehicle('DK 2001 RM');
        $maintenance = $this->maintenance->schedule($vehicle, $this->user('maintenance'), [
            'type' => 'Servis',
            'start_date' => '2027-06-01',
            'end_date' => '2027-06-02',
        ]);

        $this->maintenance->start($maintenance, $this->user('maintenance'));
        $this->maintenance->complete($maintenance->fresh(), $this->user('maintenance'), []);

        $this->expectException(ValidationException::class);
        $this->maintenance->cancel($maintenance->fresh(), $this->user('maintenance'));
    }

    public function test_rented_vehicle_cannot_be_scheduled_for_maintenance(): void
    {
        $vehicle = $this->vehicle('DK 2002 RM');
        Vehicle::whereKey($vehicle->id)->update(['status' => VehicleStatus::Rented->value]);

        $this->expectException(ValidationException::class);

        $this->maintenance->schedule($vehicle->fresh(), $this->user('maintenance'), [
            'type' => 'Servis',
            'start_date' => '2027-07-01',
            'end_date' => '2027-07-02',
        ]);
    }
}
