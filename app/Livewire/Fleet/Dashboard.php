<?php

namespace App\Livewire\Fleet;

use App\Enums\ReservationItemStatus;
use App\Enums\ReservationStatus;
use App\Models\CheckIn;
use App\Models\CheckOut;
use App\Models\Reservation;
use App\Services\ReportService;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $readyReservations = Reservation::query()
            ->with(['customer', 'items.vehicle'])
            ->whereIn('status', [ReservationStatus::Confirmed->value, ReservationStatus::OnRent->value])
            ->orderBy('start_date')
            ->limit(8)
            ->get()
            ->filter(fn (Reservation $reservation) => $reservation->items->contains(fn ($item) => $item->status === ReservationItemStatus::Booked));

        return view('livewire.fleet.dashboard', [
            'stats' => app(ReportService::class)->dashboardStats(),
            'readyReservations' => $readyReservations,
            'pendingReturns' => CheckOut::query()
                ->with(['reservation.customer', 'items.vehicle'])
                ->where('status', 'posted')
                ->latest()
                ->limit(8)
                ->get()
                ->filter(fn (CheckOut $checkOut) => $checkOut->items->contains(fn ($item) => ! $item->checkInItem()->exists())),
            'todayCheckIns' => CheckIn::query()->whereDate('return_date', today())->count(),
        ]);
    }
}
