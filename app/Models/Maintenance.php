<?php

namespace App\Models;

use App\Enums\MaintenanceStatus;
use App\Enums\VehicleStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Maintenance extends Model
{
    protected $fillable = [
        'maintenance_number',
        'vehicle_id',
        'created_by',
        'type',
        'start_date',
        'end_date',
        'status',
        'previous_status',
        'description',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'status' => MaintenanceStatus::class,
            'previous_status' => VehicleStatus::class,
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(MaintenanceItem::class);
    }

    public function vehicleReady(): HasOne
    {
        return $this->hasOne(VehicleReady::class);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', [
            MaintenanceStatus::Scheduled->value,
            MaintenanceStatus::InProgress->value,
        ]);
    }

    public function isActive(): bool
    {
        return $this->status->isActive();
    }
}
