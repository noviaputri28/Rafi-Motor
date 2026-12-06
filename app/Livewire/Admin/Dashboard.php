<?php

namespace App\Livewire\Admin;

use App\Models\Reservation;
use App\Services\ReportService;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $reports = app(ReportService::class);

        return view('livewire.admin.dashboard', [
            'stats' => $reports->dashboardStats(),
            'pendingPayments' => $reports->pendingPayments(),
            'recentReservations' => Reservation::query()
                ->with(['customer', 'items.vehicle'])
                ->latest()
                ->limit(6)
                ->get(),
        ]);
    }
}
