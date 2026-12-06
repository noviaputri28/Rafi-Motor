<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum VehicleStatus: string
{
    use HasOptions;

    case Available = 'available';
    case Rented = 'rented';
    case NeedsMaintenance = 'needs_maintenance';
    case Unavailable = 'unavailable';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Tersedia',
            self::Rented => 'Disewa',
            self::NeedsMaintenance => 'Perlu Maintenance',
            self::Unavailable => 'Tidak Tersedia',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Available => 'bg-emerald-100 text-emerald-700',
            self::Rented => 'bg-blue-100 text-blue-700',
            self::NeedsMaintenance => 'bg-amber-100 text-amber-700',
            self::Unavailable => 'bg-rose-100 text-rose-700',
        };
    }
}
