<?php

namespace App\Services;

use App\Enums\CheckInStatus;
use App\Enums\CheckOutStatus;
use App\Enums\ReservationItemStatus;
use App\Enums\ReservationStatus;
use App\Enums\VehicleStatus;
use App\Models\CheckIn;
use App\Models\CheckInItem;
use App\Models\CheckOut;
use App\Models\CheckOutItem;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckInService
{
    public function __construct(
        private readonly DocumentNumberService $numbers,
        private readonly VehicleStatusService $vehicleStatus,
        private readonly ActivityLogService $activity,
        private readonly InvoiceService $invoices,
    ) {}

    public function post(CheckOut $checkOut, User $actor, array $data): CheckIn
    {
        if ($checkOut->status !== CheckOutStatus::Posted && $checkOut->status !== CheckOutStatus::Received) {
            throw ValidationException::withMessages(['check_out' => 'Check-In hanya dapat dibuat dari Check-Out yang sudah diposting.']);
        }

        $itemsData = $data['items'] ?? [];

        if (! is_array($itemsData) || $itemsData === []) {
            throw ValidationException::withMessages(['items' => 'Pilih minimal satu kendaraan yang dikembalikan.']);
        }

        $returnDate = Carbon::parse($data['return_date'] ?? now())->toDateString();

        return DB::transaction(function () use ($checkOut, $actor, $data, $itemsData, $returnDate) {
            $number = $this->numbers->generate('CI', 'check_ins', 'check_in_number');

            $checkIn = CheckIn::create([
                'check_in_number' => $number,
                'check_out_id' => $checkOut->id,
                'user_id' => $actor->id,
                'return_date' => $returnDate,
                'status' => CheckInStatus::Posted,
                'notes' => $data['notes'] ?? null,
                'posted_at' => now(),
            ]);

            foreach ($itemsData as $checkOutItemId => $itemData) {
                $checkOutItem = CheckOutItem::query()
                    ->where('check_out_id', $checkOut->id)
                    ->whereKey($checkOutItemId)
                    ->first();

                if (! $checkOutItem) {
                    throw ValidationException::withMessages(['items' => 'Item Check-Out tidak valid.']);
                }

                if ($checkOutItem->checkInItem()->exists()) {
                    throw ValidationException::withMessages(['items' => 'Kendaraan sudah pernah dikembalikan.']);
                }

                $result = VehicleStatus::tryFrom($itemData['result_status'] ?? '');

                if (! in_array($result, [VehicleStatus::Available, VehicleStatus::NeedsMaintenance], true)) {
                    throw ValidationException::withMessages(['items' => 'Hasil pemeriksaan kendaraan tidak valid.']);
                }

                $lateFee = round(max(0, (float) ($itemData['late_fee'] ?? 0)), 2);
                $damageFee = round(max(0, (float) ($itemData['damage_fee'] ?? 0)), 2);

                $checkInItem = CheckInItem::create([
                    'check_in_id' => $checkIn->id,
                    'check_out_item_id' => $checkOutItem->id,
                    'vehicle_id' => $checkOutItem->vehicle_id,
                    'checklist' => $itemData['checklist'] ?? [],
                    'condition_notes' => $itemData['condition_notes'] ?? null,
                    'result_status' => $result,
                    'late_fee' => $lateFee,
                    'damage_fee' => $damageFee,
                ]);

                $checkOutItem->reservationItem->update(['status' => ReservationItemStatus::Returned]);

                $vehicle = Vehicle::lockForUpdate()->findOrFail($checkOutItem->vehicle_id);
                $this->vehicleStatus->transition(
                    $vehicle,
                    $result,
                    $checkInItem,
                    "Check-In {$checkIn->check_in_number}",
                );
            }

            $reservation = $checkOut->reservation;
            $remaining = $reservation->items()->where('status', '!=', ReservationItemStatus::Returned->value)->count();

            if ($remaining === 0 && $reservation->status === ReservationStatus::OnRent) {
                $reservation->update(['status' => ReservationStatus::Completed]);
            }

            $this->invoices->createDraftForCheckIn($checkIn);

            $this->activity->log('checkin.posted', $checkIn, "Check-In {$checkIn->check_in_number} diposting dan invoice draft dibuat.");

            return $checkIn->load(['items.vehicle', 'invoice']);
        });
    }
}
