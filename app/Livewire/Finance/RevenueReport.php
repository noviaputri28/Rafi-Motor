<?php

namespace App\Livewire\Finance;

use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\RevenueReport as RevenueReportModel;
use App\Services\ReportService;
use Livewire\Component;

class RevenueReport extends Component
{
    public string $from = '';

    public string $to = '';

    public function mount(): void
    {
        $this->from = now()->startOfMonth()->toDateString();
        $this->to = now()->toDateString();
    }

    public function render()
    {
        $summary = app(ReportService::class)->revenueSummary($this->from, $this->to);

        $byMethod = Payment::posted()
            ->whereDate('payment_date', '>=', $this->from)
            ->whereDate('payment_date', '<=', $this->to)
            ->selectRaw('payment_method_id, SUM(amount) as total, COUNT(*) as transactions')
            ->groupBy('payment_method_id')
            ->get();

        return view('livewire.finance.revenue-report', [
            'summary' => $summary,
            'methods' => PaymentMethod::whereIn('id', $byMethod->pluck('payment_method_id'))->get()->keyBy('id'),
            'byMethod' => $byMethod,
            'reports' => RevenueReportModel::orderByDesc('period')->get(),
        ]);
    }
}
