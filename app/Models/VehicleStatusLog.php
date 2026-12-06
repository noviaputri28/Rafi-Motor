<?php

namespace App\Models;

use App\Enums\VehicleStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use RuntimeException;

class VehicleStatusLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'vehicle_id',
        'from_status',
        'to_status',
        'source_type',
        'source_id',
        'user_id',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'from_status' => VehicleStatus::class,
            'to_status' => VehicleStatus::class,
            'created_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function () {
            throw new RuntimeException('Vehicle status log bersifat append-only.');
        });

        static::deleting(function () {
            throw new RuntimeException('Vehicle status log tidak dapat dihapus.');
        });
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function source(): MorphTo
    {
        return $this->morphTo();
    }
}
