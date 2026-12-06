<?php

namespace App\Services;

use App\Enums\CheckOutStatus;
use App\Enums\ReservationItemStatus;
use App\Enums\ReservationStatus;
use App\Enums\VehicleStatus;
use App\Models\CheckOut;
use App\Models\CheckOutItem;
use App\Models\Reservation;
use App\Models\ReservationItem;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class CheckOutService
{
    public function __construct(
        private readonly DocumentNumberService $numbers,
        private readonly VehicleStatusService $vehicleStatus,
        private readonly ActivityLogService $activity,
    ) {}

    public function post(Reservation $reservation, User $actor, array $data): CheckOut
    {
        if (! in_array($reservation->status, [ReservationStatus::Confirmed, ReservationStatus::OnRent], true)) {
            throw ValidationException::withMessages(['reservation' => 'Check-Out hanya untuk reservasi Confirmed.']);
        }

        $itemsData = $data['items'] ?? [];

        if (! is_array($itemsData) || $itemsData === []) {
            throw ValidationException::withMessages(['items' => 'Pilih minimal satu kendaraan untuk diserahkan.']);
        }

        if (empty($data['signature'])) {
            throw ValidationException::withMessages(['signature' => 'Tanda tangan digital customer wajib diisi.']);
        }

        $checkOutDate = Carbon::parse($data['check_out_date'] ?? now())->toDateString();

        return DB::transaction(function () use ($reservation, $actor, $data, $itemsData, $checkOutDate) {
            $number = $this->numbers->generate('CO', 'check_outs', 'check_out_number');

            $checkOut = CheckOut::create([
                'check_out_number' => $number,
                'reservation_id' => $reservation->id,
                'user_id' => $actor->id,
                'check_out_date' => $checkOutDate,
                'status' => CheckOutStatus::Posted,
                'customer_signature_path' => $this->storeSignature($data['signature'], $number),
                'notes' => $data['notes'] ?? null,
                'posted_at' => now(),
            ]);

            foreach ($itemsData as $reservationItemId => $itemData) {
                $reservationItem = ReservationItem::query()
                    ->where('reservation_id', $reservation->id)
                    ->whereKey($reservationItemId)
                    ->first();

                if (! $reservationItem) {
                    throw ValidationException::withMessages(['items' => 'Item reservasi tidak valid.']);
                }

                if ($reservationItem->status !== ReservationItemStatus::Booked || $reservationItem->checkOutItem()->exists()) {
                    throw ValidationException::withMessages(['items' => 'Kendaraan sudah pernah diserahkan.']);
                }

                $checkOutItem = CheckOutItem::create([
                    'check_out_id' => $checkOut->id,
                    'reservation_item_id' => $reservationItem->id,
                    'vehicle_id' => $reservationItem->vehicle_id,
                    'checklist' => $itemData['checklist'] ?? [],
                    'condition_notes' => $itemData['condition_notes'] ?? null,
                ]);

                $reservationItem->update(['status' => ReservationItemStatus::Out]);

                $vehicle = Vehicle::lockForUpdate()->findOrFail($reservationItem->vehicle_id);
                $this->vehicleStatus->transition(
                    $vehicle,
                    VehicleStatus::Rented,
                    $checkOutItem,
                    "Check-Out {$checkOut->check_out_number}",
                );
            }

            if ($reservation->status === ReservationStatus::Confirmed) {
                $reservation->update(['status' => ReservationStatus::OnRent]);
            }

            $this->activity->log('checkout.posted', $checkOut, "Check-Out {$checkOut->check_out_number} diposting.");

            return $checkOut->load(['items.vehicle', 'reservation.customer']);
        });
    }

    private function storeSignature(string $signature, string $number): string
    {
        if (! preg_match('/^data:image\/(png|jpeg);base64,/', $signature, $matches)) {
            throw ValidationException::withMessages(['signature' => 'Format tanda tangan tidak valid.']);
        }

        $binary = base64_decode(substr($signature, strlen($matches[0])), true);

        if ($binary === false || strlen($binary) < 20) {
            throw ValidationException::withMessages(['signature' => 'Tanda tangan kosong atau rusak.']);
        }

        $extension = $matches[1] === 'jpeg' ? 'jpg' : 'png';
        $path = "signatures/{$number}.{$extension}";
        Storage::disk('local')->put($path, $binary);

        return $path;
    }
}
