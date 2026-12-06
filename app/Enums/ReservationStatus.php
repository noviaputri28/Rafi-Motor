<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum ReservationStatus: string
{
    use HasOptions;

    case Draft = 'draft';
    case Confirmed = 'confirmed';
    case OnRent = 'on_rent';
    case Completed = 'completed';
    case Closed = 'closed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Confirmed => 'Confirmed',
            self::OnRent => 'On Rent',
            self::Completed => 'Completed',
            self::Closed => 'Closed',
            self::Cancelled => 'Cancelled',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft => 'bg-slate-100 text-slate-700',
            self::Confirmed => 'bg-sky-100 text-sky-700',
            self::OnRent => 'bg-blue-100 text-blue-700',
            self::Completed => 'bg-indigo-100 text-indigo-700',
            self::Closed => 'bg-emerald-100 text-emerald-700',
            self::Cancelled => 'bg-rose-100 text-rose-700',
        };
    }

    public function isActive(): bool
    {
        return in_array($this, [self::Confirmed, self::OnRent], true);
    }
}
