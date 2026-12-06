<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum CheckInStatus: string
{
    use HasOptions;

    case Draft = 'draft';
    case Posted = 'posted';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Posted => 'Posted',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft => 'bg-slate-100 text-slate-700',
            self::Posted => 'bg-emerald-100 text-emerald-700',
        };
    }
}
