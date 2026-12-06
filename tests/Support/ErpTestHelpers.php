<?php

namespace Tests\Support;

use App\Models\CheckIn;
use App\Models\CheckOut;
use App\Models\Customer;
use App\Models\PaymentMethod;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\CheckInService;
use App\Services\CheckOutService;
use App\Services\ReservationService;

trait ErpTestHelpers
{
    private const SIGNATURE = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=';

    protected function user(string $username): User
    {
        return User::where('username', $username)->firstOrFail();
    }

    protected function vehicle(string $plate): Vehicle
    {
        return Vehicle::where('plate_number', $plate)->firstOrFail();
    }

    protected function customer(string $phone): Customer
    {
        return Customer::where('phone', $phone)->firstOrFail();
    }

    protected function transferMethod(): PaymentMethod
    {
        return PaymentMethod::where('type', 'transfer')->firstOrFail();
    }

    protected function signature(): string
    {
        return self::SIGNATURE;
    }

    protected function draftReservation(Vehicle $vehicle, string $start, string $end, array $overrides = []): Reservation
    {
        return app(ReservationService::class)->createDraft(array_merge([
            'customer_id' => $this->customer('081298765432')->id,
            'start_date' => $start,
            'end_date' => $end,
            'vehicle_ids' => [$vehicle->id],
            'package_id' => null,
            'addons' => [],
            'deposit_amount' => 0,
        ], $overrides), $this->user('rental'));
    }

    protected function confirmedReservation(Vehicle $vehicle, string $start, string $end, array $overrides = []): Reservation
    {
        $reservation = $this->draftReservation($vehicle, $start, $end, $overrides);

        return app(ReservationService::class)->confirm($reservation, $this->user('rental'));
    }

    protected function postCheckOut(Reservation $reservation, array $attributes = []): CheckOut
    {
        $reservation->loadMissing('items');

        $items = $reservation->items->mapWithKeys(fn ($item) => [
            $item->id => array_merge([
                'checklist' => ['body' => 'baik', 'lights' => 'baik', 'tires' => 'baik'],
                'condition_notes' => 'Kendaraan bersih.',
            ], $attributes['items'][$item->id] ?? []),
        ])->all();

        return app(CheckOutService::class)->post($reservation, $this->user('fleet'), [
            'check_out_date' => $attributes['check_out_date'] ?? $reservation->start_date->toDateString(),
            'signature' => array_key_exists('signature', $attributes) ? $attributes['signature'] : $this->signature(),
            'notes' => $attributes['notes'] ?? null,
            'items' => $items,
        ]);
    }

    protected function postCheckIn(CheckOut $checkOut, array $items = [], ?array $onlyItemIds = null): CheckIn
    {
        $checkOut->loadMissing('items');

        $payload = $checkOut->items
            ->when($onlyItemIds !== null, fn ($collection) => $collection->whereIn('id', $onlyItemIds))
            ->mapWithKeys(fn ($item) => [
                $item->id => array_merge([
                    'checklist' => ['body' => 'baik', 'lights' => 'baik', 'tires' => 'baik'],
                    'condition_notes' => 'Tidak ada kerusakan.',
                    'result_status' => 'available',
                    'late_fee' => 0,
                    'damage_fee' => 0,
                ], $items[$item->id] ?? []),
            ])->all();

        return app(CheckInService::class)->post($checkOut, $this->user('fleet'), [
            'return_date' => $checkOut->reservation->end_date->toDateString(),
            'items' => $payload,
        ]);
    }

    protected function checkedInInvoice(Vehicle $vehicle, string $start, string $end, array $reservationOverrides = [], array $checkInItems = []): CheckIn
    {
        $reservation = $this->confirmedReservation($vehicle, $start, $end, $reservationOverrides);
        $checkOut = $this->postCheckOut($reservation);

        return $this->postCheckIn($checkOut, $checkInItems);
    }
}
