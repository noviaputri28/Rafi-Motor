<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RevenueReport extends Model
{
    protected $fillable = ['period', 'total_revenue', 'transaction_count'];

    protected function casts(): array
    {
        return [
            'total_revenue' => 'decimal:2',
            'transaction_count' => 'integer',
        ];
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
