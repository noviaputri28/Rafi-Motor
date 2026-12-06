<?php

namespace Tests\Feature;

use App\Enums\VehicleStatus;
use App\Models\ActivityLog;
use App\Models\VehicleStatusLog;
use App\Services\ActivityLogService;
use App\Services\VehicleStatusService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\Support\ErpTestHelpers;
use Tests\TestCase;

class AuditTest extends TestCase
{
    use ErpTestHelpers;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_activity_log_is_append_only(): void
    {
        $log = app(ActivityLogService::class)->log('test.action', null, 'Catatan uji.');

        try {
            $log->update(['description' => 'Diubah.']);
            $this->fail('Activity log seharusnya tidak dapat diubah.');
        } catch (RuntimeException) {
            $this->assertDatabaseHas('activity_logs', ['id' => $log->id, 'description' => 'Catatan uji.']);
        }

        $this->expectException(RuntimeException::class);
        $log->delete();
    }

    public function test_vehicle_status_log_is_append_only(): void
    {
        $vehicle = $this->vehicle('DK 1001 RM');

        $log = app(VehicleStatusService::class)->transition(
            $vehicle,
            VehicleStatus::Unavailable,
            null,
            'Uji log status.',
        );

        $this->assertInstanceOf(VehicleStatusLog::class, $log);

        try {
            $log->update(['notes' => 'Diubah.']);
            $this->fail('Vehicle status log seharusnya tidak dapat diubah.');
        } catch (RuntimeException) {
            $this->assertDatabaseHas('vehicle_status_logs', ['id' => $log->id, 'notes' => 'Uji log status.']);
        }

        $this->expectException(RuntimeException::class);
        $log->delete();
    }

    public function test_audit_trail_is_written_for_reservation_and_checkout_transactions(): void
    {
        $reservation = $this->confirmedReservation($this->vehicle('DK 1002 RM'), '2027-01-10', '2027-01-12');

        $this->assertSame(1, ActivityLog::where('action', 'reservation.created')->count());
        $this->assertSame(1, ActivityLog::where('action', 'reservation.confirmed')->count());

        Storage::fake('local');
        $this->postCheckOut($reservation);

        $this->assertSame(1, ActivityLog::where('action', 'checkout.posted')->count());
    }

    public function test_ktp_visibility_follows_customer_policy(): void
    {
        $customer = $this->user('customer')->customer;
        $other = $this->customer('081377788899');

        $this->assertFalse(Gate::forUser($this->user('customer'))->allows('view', $other));
        $this->assertTrue(Gate::forUser($this->user('customer'))->allows('view', $customer));
        $this->assertTrue(Gate::forUser($this->user('rental'))->allows('view', $other));
        $this->assertTrue(Gate::forUser($this->user('fleet'))->allows('view', $other));
        $this->assertTrue(Gate::forUser($this->user('maintenance'))->allows('view', $other));
        $this->assertTrue(Gate::forUser($this->user('finance'))->allows('view', $other));
    }

    public function test_customer_cannot_confirm_or_update_tracking_of_other_customer(): void
    {
        $reservation = $this->confirmedReservation($this->vehicle('DK 1003 RM'), '2027-02-01', '2027-02-02', [
            'customer_id' => $this->customer('081377788899')->id,
        ]);

        $this->assertFalse(Gate::forUser($this->user('customer'))->allows('view', $reservation));
        $this->assertFalse(Gate::forUser($this->user('customer'))->allows('confirm', $reservation));
        $this->assertFalse(Gate::forUser($this->user('customer'))->allows('cancel', $reservation));
    }
}
