<?php

namespace App\Services;

use App\Enums\DepositStatus;
use App\Enums\ReservationStatus;
use App\Exceptions\VehicleNotAvailableException;
use App\Models\Customer;
use App\Models\Deposit;
use App\Models\RentalPackage;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservationService
{
    public function __construct(
        private readonly DocumentNumberService $numbers,
        private readonly AvailabilityService $availability,
        private readonly PricingService $pricing,
        private readonly ActivityLogService $activity,
    ) {}

    public function createDraft(array $data, User $actor): Reservation
    {
        $customer = $this->resolveCustomer($data, $actor);
        $start = Carbon::parse($data['start_date'])->startOfDay();
        $end = Carbon::parse($data['end_date'])->startOfDay();

        $vehicles = $this->resolveVehicles($data['vehicle_ids'] ?? []);
        $package = $this->resolvePackage($data['package_id'] ?? null);
        $addonQuantities = $this->normalizeAddons($data['addons'] ?? []);

        $this->pricing->days($start, $end);
        $this->assertVehiclesAvailable($vehicles, $start, $end);

        $quote = $this->pricing->quote($vehicles, $start, $end, $package, $addonQuantities);
        $depositAmount = round(max(0, (float) ($data['deposit_amount'] ?? 0)), 2);

        return DB::transaction(function () use ($customer, $actor, $start, $end, $package, $quote, $depositAmount, $data) {
            $reservation = Reservation::create([
                'reservation_number' => $this->numbers->generate('RSV', 'reservations', 'reservation_number'),
                'customer_id' => $customer->id,
                'created_by' => $actor->id,
                'package_id' => $package?->id,
                'start_date' => $start->toDateString(),
                'end_date' => $end->toDateString(),
                'status' => ReservationStatus::Draft,
                'subtotal' => $quote['subtotal'],
                'addon_total' => $quote['addon_total'],
                'discount_total' => $quote['discount_total'],
                'total_amount' => $quote['total_amount'],
                'deposit_amount' => $depositAmount,
                'notes' => $data['notes'] ?? null,
            ]);

            $this->persistLines($reservation, $quote);

            $this->activity->log('reservation.created', $reservation, "Reservasi {$reservation->reservation_number} dibuat sebagai draft.", [
                'customer_id' => $customer->id,
                'total_amount' => $quote['total_amount'],
            ]);

            return $reservation->load(['customer', 'items.vehicle', 'addons.addon', 'package']);
        });
    }

    public function updateDraft(Reservation $reservation, array $data, User $actor): Reservation
    {
        if (! $reservation->isDraft()) {
            throw ValidationException::withMessages(['reservation' => 'Hanya reservasi berstatus Draft yang dapat diubah.']);
        }

        $this->ensureCustomerOwnership($reservation, $actor);

        $customer = $actor->isCustomer()
            ? $this->resolveCustomer($data, $actor)
            : Customer::findOrFail($data['customer_id']);

        $start = Carbon::parse($data['start_date'])->startOfDay();
        $end = Carbon::parse($data['end_date'])->startOfDay();
        $vehicles = $this->resolveVehicles($data['vehicle_ids'] ?? []);
        $package = $this->resolvePackage($data['package_id'] ?? null);
        $addonQuantities = $this->normalizeAddons($data['addons'] ?? []);

        $this->pricing->days($start, $end);
        $this->assertVehiclesAvailable($vehicles, $start, $end, $reservation->id);

        $quote = $this->pricing->quote($vehicles, $start, $end, $package, $addonQuantities);
        $depositAmount = round(max(0, (float) ($data['deposit_amount'] ?? 0)), 2);

        return DB::transaction(function () use ($reservation, $customer, $start, $end, $package, $quote, $depositAmount, $data) {
            $reservation->update([
                'customer_id' => $customer->id,
                'package_id' => $package?->id,
                'start_date' => $start->toDateString(),
                'end_date' => $end->toDateString(),
                'subtotal' => $quote['subtotal'],
                'addon_total' => $quote['addon_total'],
                'discount_total' => $quote['discount_total'],
                'total_amount' => $quote['total_amount'],
                'deposit_amount' => $depositAmount,
                'notes' => $data['notes'] ?? null,
            ]);

            $reservation->items()->delete();
            $reservation->addons()->delete();
            $this->persistLines($reservation, $quote);

            $this->activity->log('reservation.updated', $reservation, "Draft reservasi {$reservation->reservation_number} diperbarui.");

            return $reservation->fresh(['customer', 'items.vehicle', 'addons.addon', 'package']);
        });
    }

    public function confirm(Reservation $reservation, User $actor): Reservation
    {
        if (! $reservation->isDraft()) {
            throw ValidationException::withMessages(['reservation' => 'Hanya reservasi Draft yang dapat dikonfirmasi.']);
        }

        return DB::transaction(function () use ($reservation, $actor) {
            $items = $reservation->items()->orderBy('vehicle_id')->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages(['reservation' => 'Reservasi tidak memiliki kendaraan.']);
            }

            $vehicles = Vehicle::query()
                ->whereIn('id', $items->pluck('vehicle_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($items as $item) {
                $vehicle = $vehicles->get($item->vehicle_id);

                if (! $vehicle) {
                    throw ValidationException::withMessages(['reservation' => 'Kendaraan pada reservasi tidak ditemukan.']);
                }

                if (! $this->availability->isAvailable($vehicle, $item->start_date, $item->end_date, $reservation->id)) {
                    throw new VehicleNotAvailableException(
                        $vehicle,
                        $this->availability->alternatives($vehicle, $item->start_date, $item->end_date, $reservation->id),
                    );
                }
            }

            $reservation->update([
                'status' => ReservationStatus::Confirmed,
                'confirmed_at' => now(),
                'confirmed_by' => $actor->id,
            ]);

            if ((float) $reservation->deposit_amount > 0) {
                Deposit::updateOrCreate(
                    ['reservation_id' => $reservation->id],
                    [
                        'amount' => $reservation->deposit_amount,
                        'status' => DepositStatus::Held,
                        'held_at' => now(),
                        'settled_at' => null,
                        'settled_by' => null,
                    ],
                );
            } else {
                Deposit::updateOrCreate(
                    ['reservation_id' => $reservation->id],
                    [
                        'amount' => 0,
                        'status' => DepositStatus::Settled,
                        'held_at' => now(),
                        'settled_at' => now(),
                        'settled_by' => $actor->id,
                        'notes' => 'Tanpa deposit.',
                    ],
                );
            }

            $this->activity->log('reservation.confirmed', $reservation, "Reservasi {$reservation->reservation_number} dikonfirmasi.");

            return $reservation->fresh(['customer', 'items.vehicle', 'addons.addon', 'package', 'deposit']);
        });
    }

    public function cancel(Reservation $reservation, User $actor, ?string $reason = null): Reservation
    {
        if (! $reservation->canBeCancelled()) {
            throw ValidationException::withMessages(['reservation' => 'Reservasi tidak dapat dibatalkan pada status ini.']);
        }

        if ($actor->isCustomer()) {
            $this->ensureCustomerOwnership($reservation, $actor);

            if (! $reservation->isDraft()) {
                throw new AuthorizationException('Customer hanya dapat membatalkan reservasi Draft.');
            }
        }

        return DB::transaction(function () use ($reservation, $actor, $reason) {
            $reservation->update([
                'status' => ReservationStatus::Cancelled,
                'cancelled_at' => now(),
                'cancelled_by' => $actor->id,
                'notes' => trim(($reservation->notes ? $reservation->notes."\n" : '').($reason ? "Dibatalkan: {$reason}" : '')),
            ]);

            if ($reservation->deposit()->exists()) {
                $reservation->deposit()->delete();
            }

            $this->activity->log('reservation.cancelled', $reservation, "Reservasi {$reservation->reservation_number} dibatalkan.", [
                'reason' => $reason,
            ]);

            return $reservation->fresh();
        });
    }

    private function resolveCustomer(array $data, User $actor): Customer
    {
        if ($actor->isCustomer()) {
            $customer = $actor->customer;

            if (! $customer) {
                throw ValidationException::withMessages(['customer_id' => 'Profil customer belum lengkap.']);
            }

            return $customer;
        }

        if (empty($data['customer_id'])) {
            throw ValidationException::withMessages(['customer_id' => 'Customer wajib dipilih.']);
        }

        return Customer::findOrFail($data['customer_id']);
    }

    /**
     * @return Collection<int, Vehicle>
     */
    private function resolveVehicles(array $vehicleIds): Collection
    {
        $ids = collect($vehicleIds)->map(fn ($id) => (int) $id)->unique()->values();

        if ($ids->isEmpty()) {
            throw ValidationException::withMessages(['vehicle_ids' => 'Pilih minimal satu kendaraan.']);
        }

        $vehicles = Vehicle::query()
            ->with('category')
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        if ($vehicles->count() !== $ids->count()) {
            throw ValidationException::withMessages(['vehicle_ids' => 'Sebagian kendaraan tidak ditemukan.']);
        }

        return $ids->map(fn ($id) => $vehicles->get($id))->values();
    }

    private function resolvePackage(?int $packageId): ?RentalPackage
    {
        if (! $packageId) {
            return null;
        }

        return RentalPackage::where('is_active', true)->findOrFail($packageId);
    }

    private function normalizeAddons(array $addons): array
    {
        return collect($addons)
            ->mapWithKeys(fn ($quantity, $id) => [(int) $id => (int) $quantity])
            ->filter(fn ($quantity) => $quantity > 0)
            ->all();
    }

    private function assertVehiclesAvailable(Collection $vehicles, Carbon $start, Carbon $end, ?int $exceptReservationId = null): void
    {
        foreach ($vehicles as $vehicle) {
            if (! $this->availability->isAvailable($vehicle, $start, $end, $exceptReservationId)) {
                throw new VehicleNotAvailableException(
                    $vehicle,
                    $this->availability->alternatives($vehicle, $start, $end, $exceptReservationId),
                );
            }
        }
    }

    private function persistLines(Reservation $reservation, array $quote): void
    {
        foreach ($quote['items'] as $line) {
            $reservation->items()->create([
                'vehicle_id' => $line['vehicle']->id,
                'start_date' => $reservation->start_date,
                'end_date' => $reservation->end_date,
                'days' => $line['days'],
                'daily_rate' => $line['daily_rate'],
                'subtotal' => $line['subtotal'],
                'status' => 'booked',
            ]);
        }

        foreach ($quote['addons'] as $line) {
            $reservation->addons()->create([
                'addon_id' => $line['addon']->id,
                'quantity' => $line['quantity'],
                'price_per_day' => $line['price_per_day'],
                'days' => $line['days'],
                'amount' => $line['amount'],
            ]);
        }
    }

    private function ensureCustomerOwnership(Reservation $reservation, User $actor): void
    {
        if ($actor->isCustomer() && $reservation->customer_id !== $actor->customer?->id) {
            throw new AuthorizationException('Anda tidak berhak mengakses reservasi ini.');
        }
    }
}
