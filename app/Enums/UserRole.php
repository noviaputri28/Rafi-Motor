<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum UserRole: string
{
    use HasOptions;

    case Admin = 'admin';
    case Rental = 'rental';
    case Fleet = 'fleet';
    case Maintenance = 'maintenance';
    case Finance = 'finance';
    case Customer = 'customer';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Rental => 'Rental Staff',
            self::Fleet => 'Fleet Staff',
            self::Maintenance => 'Maintenance Staff',
            self::Finance => 'Finance',
            self::Customer => 'Customer',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Admin => 'bg-purple-100 text-purple-700',
            self::Rental => 'bg-blue-100 text-blue-700',
            self::Fleet => 'bg-cyan-100 text-cyan-700',
            self::Maintenance => 'bg-amber-100 text-amber-700',
            self::Finance => 'bg-emerald-100 text-emerald-700',
            self::Customer => 'bg-slate-100 text-slate-700',
        };
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::Admin => route('admin.dashboard'),
            self::Rental => route('rental.dashboard'),
            self::Fleet => route('fleet.dashboard'),
            self::Maintenance => route('maintenance.dashboard'),
            self::Finance => route('finance.dashboard'),
            self::Customer => route('portal.dashboard'),
        };
    }

    public static function internal(): array
    {
        return [
            self::Admin,
            self::Rental,
            self::Fleet,
            self::Maintenance,
            self::Finance,
        ];
    }

    public function isInternal(): bool
    {
        return $this !== self::Customer;
    }
}
