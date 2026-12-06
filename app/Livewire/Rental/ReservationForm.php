<?php

namespace App\Livewire\Rental;

use App\Exceptions\VehicleNotAvailableException;
use App\Models\Addon;
use App\Models\Customer;
use App\Models\RentalPackage;
use App\Models\Reservation;
use App\Models\Vehicle;
use App\Services\AvailabilityService;
use App\Services\PricingService;
use App\Services\ReservationService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class ReservationForm extends Component
{
    public ?Reservation $reservation = null;

    public ?int $customerId = null;

    public string $startDate = '';

    public string $endDate = '';

    public ?int $packageId = null;

    public array $addonQuantities = [];

    public string $depositAmount = '0';

    public string $notes = '';

    public array $selectedVehicleIds = [];

    public ?int $categoryFilter = null;

    public function mount(?Reservation $reservation = null): void
    {
        $this->reservation = $reservation;

        if ($reservation) {
            Gate::authorize('update', $reservation);
            $reservation->load(['items', 'addons']);

            $this->customerId = $reservation->customer_id;
            $this->startDate = $reservation->start_date->toDateString();
            $this->endDate = $reservation->end_date->toDateString();
            $this->packageId = $reservation->package_id;
            $this->depositAmount = (string) $reservation->deposit_amount;
            $this->notes = $reservation->notes ?? '';
            $this->selectedVehicleIds = $reservation->items->pluck('vehicle_id')->map(fn ($id) => (int) $id)->all();
            $this->addonQuantities = $reservation->addons->pluck('quantity', 'addon_id')->all();
        } else {
            Gate::authorize('create', Reservation::class);

            $this->startDate = (string) request()->query('start_date', now()->toDateString());
            $this->endDate = (string) request()->query('end_date', now()->addDay()->toDateString());
            $this->packageId = request()->filled('package_id') ? (int) request()->query('package_id') : null;
            $this->customerId = auth()->user()->isCustomer() ? auth()->user()->customer?->id : null;
            $this->selectedVehicleIds = collect((array) request()->query('vehicle_ids', []))
                ->map(fn ($id) => (int) $id)
                ->filter()
                ->values()
                ->all();
        }

        foreach (Addon::where('is_active', true)->pluck('id') as $addonId) {
            $this->addonQuantities[$addonId] ??= 0;
        }
    }

    public function save(): void
    {
        $this->validate([
            'startDate' => ['required', 'date'],
            'endDate' => ['required', 'date', 'after_or_equal:startDate'],
            'selectedVehicleIds' => ['required', 'array', 'min:1'],
            'selectedVehicleIds.*' => ['integer', 'exists:vehicles,id'],
            'depositAmount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'customerId' => [auth()->user()->isCustomer() ? 'nullable' : 'required', 'nullable', 'exists:customers,id'],
        ]);

        $data = [
            'customer_id' => $this->customerId,
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'vehicle_ids' => $this->selectedVehicleIds,
            'package_id' => $this->packageId,
            'addons' => collect($this->addonQuantities)->filter(fn ($quantity) => (int) $quantity > 0)->all(),
            'deposit_amount' => $this->depositAmount ?: 0,
            'notes' => $this->notes ?: null,
        ];

        try {
            if ($this->reservation) {
                $reservation = app(ReservationService::class)->updateDraft($this->reservation, $data, auth()->user());
                $message = 'Draft reservasi berhasil diperbarui.';
            } else {
                $reservation = app(ReservationService::class)->createDraft($data, auth()->user());
                $message = 'Reservasi berhasil dibuat sebagai draft.';
            }
        } catch (VehicleNotAvailableException $exception) {
            $this->addError('selectedVehicleIds', $exception->getMessage());

            return;
        }

        session()->flash('success', $message);
        $this->redirect(route('reservations.show', $reservation));
    }

    public function render()
    {
        $pricing = app(PricingService::class);
        $availability = app(AvailabilityService::class);

        $package = $this->packageId ? RentalPackage::find($this->packageId) : null;
        $quote = null;
        $quoteError = null;
        $days = 0;

        try {
            $days = $pricing->days($this->startDate, $this->endDate);
        } catch (ValidationException $exception) {
            $quoteError = collect($exception->errors())->flatten()->first();
        }

        $availableVehicles = collect();

        if ($days > 0) {
            $availableVehicles = $availability->availableForPeriod(
                $this->startDate,
                $this->endDate,
                $this->categoryFilter,
                null,
                $package,
                $this->reservation?->id,
            );
        }

        $selectedVehicles = Vehicle::query()
            ->with('category')
            ->whereIn('id', $this->selectedVehicleIds)
            ->get();

        if ($selectedVehicles->isNotEmpty()) {
            try {
                $quote = $pricing->quote(
                    $selectedVehicles,
                    $this->startDate,
                    $this->endDate,
                    $package,
                    collect($this->addonQuantities)->filter(fn ($quantity) => (int) $quantity > 0)->all(),
                );
            } catch (ValidationException $exception) {
                $quoteError = collect($exception->errors())->flatten()->first();
            }
        }

        return view('livewire.rental.reservation-form', [
            'customers' => Customer::orderBy('name')->get(),
            'packages' => RentalPackage::where('is_active', true)->orderBy('min_days')->get(),
            'addons' => Addon::where('is_active', true)->orderBy('name')->get(),
            'availableVehicles' => $availableVehicles,
            'selectedVehicles' => $selectedVehicles,
            'quote' => $quote,
            'quoteError' => $quoteError,
            'days' => $days,
            'isCustomer' => auth()->user()->isCustomer(),
        ]);
    }
}
