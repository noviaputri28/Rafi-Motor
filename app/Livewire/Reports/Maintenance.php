<?php

namespace App\Livewire\Reports;

use App\Enums\MaintenanceStatus;
use App\Services\ReportService;
use Livewire\Component;

class Maintenance extends Component
{
    public string $from = '';

    public string $to = '';

    public string $statusFilter = '';

    public function mount(): void
    {
        $this->from = now()->startOfMonth()->toDateString();
        $this->to = now()->toDateString();
    }

    public function render()
    {
        $maintenances = app(ReportService::class)->maintenanceReport($this->from, $this->to, $this->statusFilter ?: null);

        return view('livewire.reports.maintenance', [
            'maintenances' => $maintenances,
            'statuses' => MaintenanceStatus::options(),
            'totalCost' => $maintenances->sum(fn ($maintenance) => $maintenance->items->sum('cost')),
        ]);
    }
}
