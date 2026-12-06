<?php

namespace App\Models;

use App\Enums\CheckOutStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CheckOut extends Model
{
    protected $fillable = [
        'check_out_number',
        'reservation_id',
        'user_id',
        'check_out_date',
        'status',
        'customer_signature_path',
        'notes',
        'posted_at',
    ];

    protected function casts(): array
    {
        return [
            'check_out_date' => 'date',
            'status' => CheckOutStatus::class,
            'posted_at' => 'datetime',
        ];
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CheckOutItem::class);
    }

    public function checkIns(): HasMany
    {
        return $this->hasMany(CheckIn::class);
    }

    public function isPosted(): bool
    {
        return in_array($this->status, [CheckOutStatus::Posted, CheckOutStatus::Received], true);
    }
}
