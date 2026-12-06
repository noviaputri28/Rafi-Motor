<?php

namespace App\Services;

use App\Models\Addon;
use App\Models\RentalPackage;
use App\Models\Vehicle;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class PricingService
{
    public function days(CarbonInterface|string $start, CarbonInterface|string $end): int
    {
        $startDate = Carbon::parse($start)->startOfDay();
        $endDate = Carbon::parse($end)->startOfDay();

        if ($endDate->lt($startDate)) {
            throw ValidationException::withMessages([
                'end_date' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            ]);
        }

        return max(1, (int) $startDate->diffInDays($endDate));
    }

    /**
     * @param  Collection<int, Vehicle>  $vehicles
     * @param  array<int, int>  $addonQuantities
     */
    public function quote(
        Collection $vehicles,
        CarbonInterface|string $start,
        CarbonInterface|string $end,
        ?RentalPackage $package = null,
        array $addonQuantities = [],
    ): array {
        $days = $this->days($start, $end);

        if ($package && $days < $package->min_days) {
            throw ValidationException::withMessages([
                'package_id' => "Paket {$package->name} minimal {$package->min_days} hari.",
            ]);
        }

        $items = [];
        $subtotal = 0.0;

        foreach ($vehicles as $vehicle) {
            $lineSubtotal = round((float) $vehicle->daily_rate * $days, 2);
            $subtotal += $lineSubtotal;

            $items[] = [
                'vehicle' => $vehicle,
                'days' => $days,
                'daily_rate' => (float) $vehicle->daily_rate,
                'subtotal' => $lineSubtotal,
            ];
        }

        $discountTotal = $package
            ? round($subtotal * ((float) $package->discount_percent / 100), 2)
            : 0.0;

        $addons = [];
        $addonTotal = 0.0;

        if ($addonQuantities !== []) {
            $addonModels = Addon::whereIn('id', array_keys($addonQuantities))
                ->where('is_active', true)
                ->get();

            foreach ($addonModels as $addon) {
                $quantity = max(1, (int) ($addonQuantities[$addon->id] ?? 1));
                $amount = round((float) $addon->price_per_day * $quantity * $days, 2);
                $addonTotal += $amount;

                $addons[] = [
                    'addon' => $addon,
                    'quantity' => $quantity,
                    'price_per_day' => (float) $addon->price_per_day,
                    'days' => $days,
                    'amount' => $amount,
                ];
            }
        }

        return [
            'days' => $days,
            'items' => $items,
            'subtotal' => round($subtotal, 2),
            'discount_total' => round($discountTotal, 2),
            'addons' => $addons,
            'addon_total' => round($addonTotal, 2),
            'total_amount' => round($subtotal - $discountTotal + $addonTotal, 2),
        ];
    }

    public function estimateFor(Vehicle $vehicle, CarbonInterface|string $start, CarbonInterface|string $end, ?RentalPackage $package = null): float
    {
        $quote = $this->quote(collect([$vehicle]), $start, $end, $package);

        return round($quote['subtotal'] - $quote['discount_total'], 2);
    }
}
