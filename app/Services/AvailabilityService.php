<?php

namespace App\Services;

use App\Enums\MaintenanceStatus;
use App\Enums\ReservationStatus;
use App\Enums\VehicleStatus;
use App\Models\Maintenance;
use App\Models\RentalPackage;
use App\Models\ReservationItem;
use App\Models\Vehicle;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class AvailabilityService
{
    public function __construct(private readonly PricingService $pricing) {}

    public function conflicts(
        Vehicle $vehicle,
        CarbonInterface|string $start,
        CarbonInterface|string $end,
        ?int $exceptReservationId = null,
        ?int $exceptMaintenanceId = null,
    ): array {
        $startDate = Carbon::parse($start)->toDateString();
        $endDate = Carbon::parse($end)->toDateString();

        $reservations = ReservationItem::query()
            ->with('reservation.customer')
            ->where('vehicle_id', $vehicle->id)
            ->whereHas('reservation', function ($query) use ($startDate, $endDate, $exceptReservationId) {
                $query->whereIn('status', [
                    ReservationStatus::Confirmed->value,
                    ReservationStatus::OnRent->value,
                ])->where('start_date', '<', $endDate)
                    ->where('end_date', '>', $startDate);

                if ($exceptReservationId) {
                    $query->whereKeyNot($exceptReservationId);
                }
            })
            ->get();

        $maintenances = Maintenance::query()
            ->where('vehicle_id', $vehicle->id)
            ->whereIn('status', [
                MaintenanceStatus::Scheduled->value,
                MaintenanceStatus::InProgress->value,
            ])
            ->where('start_date', '<', $endDate)
            ->where('end_date', '>', $startDate)
            ->when($exceptMaintenanceId, fn ($query) => $query->whereKeyNot($exceptMaintenanceId))
            ->get();

        return [
            'reservations' => $reservations,
            'maintenances' => $maintenances,
        ];
    }

    public function isAvailable(
        Vehicle $vehicle,
        CarbonInterface|string $start,
        CarbonInterface|string $end,
        ?int $exceptReservationId = null,
        ?int $exceptMaintenanceId = null,
    ): bool {
        if ($vehicle->status === VehicleStatus::NeedsMaintenance) {
            return false;
        }

        $conflicts = $this->conflicts($vehicle, $start, $end, $exceptReservationId, $exceptMaintenanceId);

        return $conflicts['reservations']->isEmpty() && $conflicts['maintenances']->isEmpty();
    }

    public function alternatives(
        Vehicle $vehicle,
        CarbonInterface|string $start,
        CarbonInterface|string $end,
        ?int $exceptReservationId = null,
    ): Collection {
        return Vehicle::query()
            ->with('category')
            ->where('category_id', $vehicle->category_id)
            ->whereKeyNot($vehicle->id)
            ->where('status', '!=', VehicleStatus::NeedsMaintenance->value)
            ->get()
            ->filter(fn (Vehicle $candidate) => $this->isAvailable($candidate, $start, $end, $exceptReservationId))
            ->values();
    }

    public function availableForPeriod(
        CarbonInterface|string $start,
        CarbonInterface|string $end,
        ?int $categoryId = null,
        ?float $budget = null,
        ?RentalPackage $package = null,
        ?int $exceptReservationId = null,
    ): Collection {
        return Vehicle::query()
            ->with(['category', 'galleries'])
            ->bookable()
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->orderBy('daily_rate')
            ->get()
            ->filter(fn (Vehicle $vehicle) => $this->isAvailable($vehicle, $start, $end, $exceptReservationId))
            ->filter(function (Vehicle $vehicle) use ($start, $end, $budget, $package) {
                if ($budget === null) {
                    return true;
                }

                return $this->pricing->estimateFor($vehicle, $start, $end, $package) <= $budget;
            })
            ->values();
    }
}
