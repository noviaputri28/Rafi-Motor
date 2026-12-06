<?php

namespace App\Livewire\Maintenance;

use App\Enums\MaintenanceStatus;
use App\Models\Maintenance;
use App\Models\Vehicle;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.maintenance.dashboard', [
            'activeCount' => Maintenance::active()->count(),
            'scheduledCount' => Maintenance::where('status', MaintenanceStatus::Scheduled->value)->count(),
            'inProgressCount' => Maintenance::where('status', MaintenanceStatus::InProgress->value)->count(),
            'completedThisMonth' => Maintenance::where('status', MaintenanceStatus::Completed->value)
                ->whereBetween('completed_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->count(),
            'needsMaintenance' => Vehicle::where('status', 'needs_maintenance')->with('category')->get(),
            'activeMaintenances' => Maintenance::query()
                ->with(['vehicle', 'items'])
                ->active()
                ->orderBy('start_date')
                ->limit(10)
                ->get(),
        ]);
    }
}
