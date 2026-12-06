<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CheckOutItem extends Model
{
    protected $fillable = [
        'check_out_id',
        'reservation_item_id',
        'vehicle_id',
        'checklist',
        'condition_notes',
        'photo_path',
    ];

    protected function casts(): array
    {
        return [
            'checklist' => 'array',
        ];
    }

    public function checkOut(): BelongsTo
    {
        return $this->belongsTo(CheckOut::class);
    }

    public function reservationItem(): BelongsTo
    {
        return $this->belongsTo(ReservationItem::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function checkInItem(): HasOne
    {
        return $this->hasOne(CheckInItem::class);
    }

    public function isReturned(): bool
    {
        return $this->checkInItem()->exists();
    }
}
