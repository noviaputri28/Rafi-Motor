<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum VehicleReadyStatus: string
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
}
