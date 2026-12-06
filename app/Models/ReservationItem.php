<?php

namespace App\Models;

use App\Enums\ReservationItemStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ReservationItem extends Model
{
    protected $fillable = [
        'reservation_id',
        'vehicle_id',
        'start_date',
        'end_date',
        'days',
        'daily_rate',
        'subtotal',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'days' => 'integer',
            'daily_rate' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'status' => ReservationItemStatus::class,
        ];
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function checkOutItem(): HasOne
    {
        return $this->hasOne(CheckOutItem::class);
    }

    public function isReturned(): bool
    {
        return $this->status === ReservationItemStatus::Returned;
    }
}
