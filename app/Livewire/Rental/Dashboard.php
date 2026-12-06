<?php

namespace App\Livewire\Rental;

use App\Enums\ReservationStatus;
use App\Models\CheckOut;
use App\Models\Reservation;
use App\Services\ReportService;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.rental.dashboard', [
            'stats' => app(ReportService::class)->dashboardStats(),
            'pendingConfirmations' => Reservation::query()
                ->with(['customer', 'items.vehicle'])
                ->where('status', ReservationStatus::Draft->value)
                ->latest()
                ->limit(8)
                ->get(),
            'activeReservations' => Reservation::query()
                ->with(['customer', 'items.vehicle'])
                ->active()
                ->orderBy('start_date')
                ->limit(8)
                ->get(),
            'pendingCheckOuts' => CheckOut::query()
                ->with(['reservation.customer', 'items'])
                ->where('status', 'posted')
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
