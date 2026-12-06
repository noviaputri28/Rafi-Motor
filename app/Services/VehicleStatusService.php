<?php

namespace App\Services;

use App\Enums\VehicleStatus;
use App\Models\Vehicle;
use App\Models\VehicleStatusLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class VehicleStatusService
{
    public function transition(
        Vehicle $vehicle,
        VehicleStatus $to,
        ?Model $source = null,
        ?string $notes = null,
        ?int $userId = null,
    ): VehicleStatusLog {
        $from = $vehicle->status;

        if ($from === $to) {
            throw ValidationException::withMessages([
                'status' => "Status kendaraan sudah {$to->label()}.",
            ]);
        }

        $allowed = match ($from) {
            VehicleStatus::Available => [VehicleStatus::Rented, VehicleStatus::Unavailable],
            VehicleStatus::Rented => [VehicleStatus::Available, VehicleStatus::NeedsMaintenance],
            VehicleStatus::NeedsMaintenance => [VehicleStatus::Unavailable],
            VehicleStatus::Unavailable => [VehicleStatus::Available, VehicleStatus::NeedsMaintenance],
        };

        if (! in_array($to, $allowed, true)) {
            throw ValidationException::withMessages([
                'status' => "Transisi status kendaraan dari {$from->label()} ke {$to->label()} tidak diizinkan.",
            ]);
        }

        $vehicle->status = $to;
        $vehicle->save();

        return VehicleStatusLog::create([
            'vehicle_id' => $vehicle->id,
            'from_status' => $from->value,
            'to_status' => $to->value,
            'source_type' => $source?->getMorphClass(),
            'source_id' => $source?->getKey(),
            'user_id' => $userId ?? auth()->id(),
            'notes' => $notes,
        ]);
    }
}
