<?php

namespace App\Services;

use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

class DocumentNumberService
{
    public function generate(string $prefix, string $table, string $column, ?CarbonInterface $date = null): string
    {
        $date ??= now();
        $base = $prefix.'-'.$date->format('Ymd').'-';

        $last = DB::table($table)
            ->where($column, 'like', $base.'%')
            ->orderByDesc($column)
            ->lockForUpdate()
            ->value($column);

        $sequence = $last ? ((int) substr((string) $last, -4)) + 1 : 1;

        return $base.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }
}
