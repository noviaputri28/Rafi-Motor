<?php

namespace App\Models;

use App\Enums\VehicleStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CheckInItem extends Model
{
    protected $fillable = [
        'check_in_id',
        'check_out_item_id',
        'vehicle_id',
        'checklist',
        'condition_notes',
        'result_status',
        'late_fee',
        'damage_fee',
    ];

    protected function casts(): array
    {
        return [
            'checklist' => 'array',
            'result_status' => VehicleStatus::class,
            'late_fee' => 'decimal:2',
            'damage_fee' => 'decimal:2',
        ];
    }

    public function checkIn(): BelongsTo
    {
        return $this->belongsTo(CheckIn::class);
    }

    public function checkOutItem(): BelongsTo
    {
        return $this->belongsTo(CheckOutItem::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
}
