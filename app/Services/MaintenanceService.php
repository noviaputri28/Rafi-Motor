<?php

namespace App\Services;

use App\Enums\MaintenanceStatus;
use App\Enums\ReservationStatus;
use App\Enums\VehicleReadyStatus;
use App\Enums\VehicleStatus;
use App\Models\Maintenance;
use App\Models\ReservationItem;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleReady;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MaintenanceService
{
    public function __construct(
        private readonly DocumentNumberService $numbers,
        private readonly VehicleStatusService $vehicleStatus,
        private readonly ActivityLogService $activity,
    ) {}

    public function schedule(Vehicle $vehicle, User $actor, array $data): Maintenance
    {
        $start = Carbon::parse($data['start_date'])->startOfDay();
        $end = Carbon::parse($data['end_date'])->startOfDay();

        if ($end->lt($start)) {
            throw ValidationException::withMessages(['end_date' => 'Tanggal selesai maintenance tidak boleh sebelum tanggal mulai.']);
        }

        if ($vehicle->status === VehicleStatus::Rented) {
            throw ValidationException::withMessages(['vehicle_id' => 'Kendaraan sedang disewa dan belum dapat dijadwalkan maintenance.']);
        }

        if ($vehicle->status === VehicleStatus::Unavailable) {
            throw ValidationException::withMessages(['vehicle_id' => 'Kendaraan sedang dalam maintenance aktif.']);
        }

        $reservationConflict = ReservationItem::query()
            ->where('vehicle_id', $vehicle->id)
            ->whereHas('reservation', function ($query) use ($start, $end) {
                $query->whereIn('status', [ReservationStatus::Confirmed->value, ReservationStatus::OnRent->value])
                    ->where('start_date', '<', $end->toDateString())
                    ->where('end_date', '>', $start->toDateString());
            })
            ->with('reservation')
            ->first();

        if ($reservationConflict) {
            throw ValidationException::withMessages([
                'start_date' => "Jadwal maintenance bentrok dengan reservasi {$reservationConflict->reservation->reservation_number}.",
            ]);
        }

        $maintenanceConflict = Maintenance::query()
            ->where('vehicle_id', $vehicle->id)
            ->active()
            ->where('start_date', '<', $end->toDateString())
            ->where('end_date', '>', $start->toDateString())
            ->exists();

        if ($maintenanceConflict) {
            throw ValidationException::withMessages(['start_date' => 'Sudah ada jadwal maintenance aktif pada periode tersebut.']);
        }

        return DB::transaction(function () use ($vehicle, $actor, $data, $start, $end) {
            $maintenance = Maintenance::create([
                'maintenance_number' => $this->numbers->generate('MNT', 'maintenances', 'maintenance_number'),
                'vehicle_id' => $vehicle->id,
                'created_by' => $actor->id,
                'type' => $data['type'] ?? 'Rutin',
                'start_date' => $start->toDateString(),
                'end_date' => $end->toDateString(),
                'status' => MaintenanceStatus::Scheduled,
                'previous_status' => $vehicle->status->value,
                'description' => $data['description'] ?? null,
            ]);

            foreach (($data['items'] ?? []) as $item) {
                if (empty($item['description'])) {
                    continue;
                }

                $maintenance->items()->create([
                    'description' => $item['description'],
                    'cost' => max(0, (float) ($item['cost'] ?? 0)),
                ]);
            }

            $this->vehicleStatus->transition(
                $vehicle,
                VehicleStatus::Unavailable,
                $maintenance,
                "Maintenance {$maintenance->maintenance_number} dijadwalkan.",
            );

            $this->activity->log('maintenance.scheduled', $maintenance, "Maintenance {$maintenance->maintenance_number} dijadwalkan.");

            return $maintenance->load(['vehicle', 'items']);
        });
    }

    public function start(Maintenance $maintenance, User $actor): Maintenance
    {
        if ($maintenance->status !== MaintenanceStatus::Scheduled) {
            throw ValidationException::withMessages(['maintenance' => 'Hanya maintenance berstatus Scheduled yang dapat dimulai.']);
        }

        $maintenance->update([
            'status' => MaintenanceStatus::InProgress,
            'started_at' => now(),
        ]);

        $this->activity->log('maintenance.started', $maintenance, "Maintenance {$maintenance->maintenance_number} mulai dikerjakan.");

        return $maintenance->fresh();
    }

    public function complete(Maintenance $maintenance, User $actor, array $data): VehicleReady
    {
        if ($maintenance->status !== MaintenanceStatus::InProgress) {
            throw ValidationException::withMessages(['maintenance' => 'Maintenance harus In Progress sebelum Vehicle Ready dicatat.']);
        }

        if ($maintenance->vehicleReady()->exists()) {
            throw ValidationException::withMessages(['maintenance' => 'Vehicle Ready untuk maintenance ini sudah ada.']);
        }

        return DB::transaction(function () use ($maintenance, $actor, $data) {
            $ready = VehicleReady::create([
                'vehicle_ready_number' => $this->numbers->generate('VR', 'vehicle_readies', 'vehicle_ready_number'),
                'maintenance_id' => $maintenance->id,
                'vehicle_id' => $maintenance->vehicle_id,
                'user_id' => $actor->id,
                'ready_date' => Carbon::parse($data['ready_date'] ?? now())->toDateString(),
                'status' => VehicleReadyStatus::Posted,
                'notes' => $data['notes'] ?? null,
                'posted_at' => now(),
            ]);

            $maintenance->update([
                'status' => MaintenanceStatus::Completed,
                'completed_at' => now(),
            ]);

            $vehicle = Vehicle::lockForUpdate()->findOrFail($maintenance->vehicle_id);
            $this->vehicleStatus->transition(
                $vehicle,
                VehicleStatus::Available,
                $ready,
                "Vehicle Ready {$ready->vehicle_ready_number}.",
            );

            $this->activity->log('maintenance.completed', $maintenance, "Maintenance {$maintenance->maintenance_number} selesai; kendaraan tersedia kembali.");

            return $ready->load(['maintenance.vehicle', 'vehicle']);
        });
    }

    public function cancel(Maintenance $maintenance, User $actor, ?string $reason = null): Maintenance
    {
        if (! in_array($maintenance->status, [MaintenanceStatus::Draft, MaintenanceStatus::Scheduled], true)) {
            throw ValidationException::withMessages(['maintenance' => 'Maintenance tidak dapat dibatalkan pada status ini.']);
        }

        if ($maintenance->vehicleReady()->exists()) {
            throw ValidationException::withMessages(['maintenance' => 'Maintenance yang sudah memiliki Vehicle Ready tidak dapat dibatalkan.']);
        }

        return DB::transaction(function () use ($maintenance, $reason) {
            $maintenance->update([
                'status' => MaintenanceStatus::Cancelled,
                'description' => trim(($maintenance->description ? $maintenance->description."\n" : '').($reason ? "Dibatalkan: {$reason}" : '')),
            ]);

            $vehicle = Vehicle::lockForUpdate()->findOrFail($maintenance->vehicle_id);

            if ($vehicle->status === VehicleStatus::Unavailable) {
                $otherActive = Maintenance::query()
                    ->where('vehicle_id', $vehicle->id)
                    ->active()
                    ->whereKeyNot($maintenance->id)
                    ->exists();

                if (! $otherActive) {
                    $restore = $maintenance->previous_status ?? VehicleStatus::Available;
                    $this->vehicleStatus->transition($vehicle, $restore, $maintenance, 'Maintenance dibatalkan.');
                }
            }

            $this->activity->log('maintenance.cancelled', $maintenance, "Maintenance {$maintenance->maintenance_number} dibatalkan.", [
                'reason' => $reason,
            ]);

            return $maintenance->fresh();
        });
    }
}
