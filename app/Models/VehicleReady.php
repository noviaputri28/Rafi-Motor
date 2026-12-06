<?php

namespace App\Models;

use App\Enums\VehicleReadyStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleReady extends Model
{
    protected $fillable = [
        'vehicle_ready_number',
        'maintenance_id',
        'vehicle_id',
        'user_id',
        'ready_date',
        'status',
        'notes',
        'posted_at',
    ];

    protected function casts(): array
    {
        return [
            'ready_date' => 'date',
            'status' => VehicleReadyStatus::class,
            'posted_at' => 'datetime',
        ];
    }

    public function maintenance(): BelongsTo
    {
        return $this->belongsTo(Maintenance::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
