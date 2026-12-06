<?php

namespace App\Models;

use App\Enums\VehicleStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'brand',
        'plate_number',
        'color',
        'year',
        'daily_rate',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'daily_rate' => 'decimal:2',
            'status' => VehicleStatus::class,
            'year' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class);
    }

    public function primaryGallery(): HasOne
    {
        return $this->hasOne(Gallery::class)->where('is_primary', true);
    }

    public function reservationItems(): HasMany
    {
        return $this->hasMany(ReservationItem::class);
    }

    public function maintenances(): HasMany
    {
        return $this->hasMany(Maintenance::class);
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(VehicleStatusLog::class);
    }

    public function scopeBookable($query)
    {
        return $query->where('status', '!=', VehicleStatus::NeedsMaintenance->value);
    }

    public function displayName(): string
    {
        return "{$this->name} ({$this->plate_number})";
    }
}
