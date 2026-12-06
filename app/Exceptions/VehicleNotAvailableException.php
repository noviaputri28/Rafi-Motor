<?php

namespace App\Exceptions;

use App\Models\Vehicle;
use Illuminate\Support\Collection;
use RuntimeException;

class VehicleNotAvailableException extends RuntimeException
{
    public function __construct(
        public Vehicle $vehicle,
        public Collection $alternatives,
        string $message = '',
    ) {
        parent::__construct($message !== '' ? $message : "Kendaraan {$vehicle->displayName()} tidak tersedia pada periode yang diminta.");
    }
}
