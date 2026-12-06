<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum ReservationItemStatus: string
{
    use HasOptions;

    case Booked = 'booked';
    case Out = 'out';
    case Returned = 'returned';

    public function label(): string
    {
        return match ($this) {
            self::Booked => 'Dipesan',
            self::Out => 'Disewa',
            self::Returned => 'Dikembalikan',
        };
    }
}
