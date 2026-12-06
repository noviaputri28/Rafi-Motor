<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum MaintenanceStatus: string
{
    use HasOptions;

    case Draft = 'draft';
    case Scheduled = 'scheduled';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Scheduled => 'Scheduled',
            self::InProgress => 'In Progress',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft => 'bg-slate-100 text-slate-700',
            self::Scheduled => 'bg-amber-100 text-amber-700',
            self::InProgress => 'bg-orange-100 text-orange-700',
            self::Completed => 'bg-emerald-100 text-emerald-700',
            self::Cancelled => 'bg-rose-100 text-rose-700',
        };
    }

    public function isActive(): bool
    {
        return in_array($this, [self::Scheduled, self::InProgress], true);
    }
}
