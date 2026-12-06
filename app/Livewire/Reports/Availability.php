<?php

namespace App\Livewire\Reports;

use App\Models\Category;
use App\Services\ReportService;
use Livewire\Component;

class Availability extends Component
{
    public string $start = '';

    public string $end = '';

    public ?int $categoryId = null;

    public function mount(): void
    {
        $this->start = now()->toDateString();
        $this->end = now()->addDays(7)->toDateString();
    }

    public function render()
    {
        $rows = app(ReportService::class)->availabilityReport($this->start, $this->end, $this->categoryId);

        return view('livewire.reports.availability', [
            'rows' => $rows,
            'categories' => Category::orderBy('name')->get(),
            'availableCount' => $rows->where('available', true)->count(),
        ]);
    }
}
