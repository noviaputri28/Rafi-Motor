<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum DepositStatus: string
{
    use HasOptions;

    case Held = 'held';
    case Settled = 'settled';

    public function label(): string
    {
        return match ($this) {
            self::Held => 'Held',
            self::Settled => 'Settled',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Held => 'bg-amber-100 text-amber-700',
            self::Settled => 'bg-emerald-100 text-emerald-700',
        };
    }
}
