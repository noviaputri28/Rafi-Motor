<?php

namespace App\Livewire\Rental;

use App\Models\Category;
use App\Models\RentalPackage;
use App\Services\AvailabilityService;
use App\Services\PricingService;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class SearchVehicles extends Component
{
    public string $startDate = '';

    public string $endDate = '';

    public ?int $categoryId = null;

    public string $budget = '';

    public ?int $packageId = null;

    public function mount(): void
    {
        $this->startDate = now()->toDateString();
        $this->endDate = now()->addDay()->toDateString();
    }

    public function selectVehicle(int $vehicleId): void
    {
        $route = auth()->user()->isCustomer() ? 'portal.book' : 'rental.reservations.create';

        $this->redirect(route($route, [
            'vehicle_ids' => [$vehicleId],
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'package_id' => $this->packageId,
        ]));
    }

    public function render()
    {
        $pricing = app(PricingService::class);
        $availability = app(AvailabilityService::class);

        $package = $this->packageId ? RentalPackage::find($this->packageId) : null;
        $days = 0;
        $error = null;
        $vehicles = collect();
        $estimates = [];

        try {
            $days = $pricing->days($this->startDate, $this->endDate);

            if ($package && $days < $package->min_days) {
                throw ValidationException::withMessages([
                    'package_id' => "Paket {$package->name} minimal {$package->min_days} hari.",
                ]);
            }

            $vehicles = $availability->availableForPeriod(
                $this->startDate,
                $this->endDate,
                $this->categoryId,
                $this->budget !== '' ? (float) $this->budget : null,
                $package,
            );

            foreach ($vehicles as $vehicle) {
                try {
                    $estimates[$vehicle->id] = $pricing->estimateFor($vehicle, $this->startDate, $this->endDate, $package);
                } catch (ValidationException) {
                    $estimates[$vehicle->id] = null;
                }
            }
        } catch (ValidationException $exception) {
            $error = collect($exception->errors())->flatten()->first();
        }

        return view('livewire.rental.search-vehicles', [
            'vehicles' => $vehicles,
            'estimates' => $estimates,
            'days' => $days,
            'error' => $error,
            'categories' => Category::orderBy('name')->get(),
            'packages' => RentalPackage::where('is_active', true)->orderBy('min_days')->get(),
        ]);
    }
}
