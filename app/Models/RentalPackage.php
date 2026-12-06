<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RentalPackage extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'min_days', 'discount_percent', 'is_active'];

    protected function casts(): array
    {
        return [
            'min_days' => 'integer',
            'discount_percent' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'package_id');
    }

    public function label(): string
    {
        return $this->name.' (diskon '.rtrim(rtrim((string) $this->discount_percent, '0'), '.').'%)';
    }
}
