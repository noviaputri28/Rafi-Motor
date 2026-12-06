<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum CheckOutStatus: string
{
    use HasOptions;

    case Draft = 'draft';
    case Posted = 'posted';
    case Received = 'received';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Posted => 'Posted',
            self::Received => 'Received',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft => 'bg-slate-100 text-slate-700',
            self::Posted => 'bg-blue-100 text-blue-700',
            self::Received => 'bg-emerald-100 text-emerald-700',
        };
    }
}
