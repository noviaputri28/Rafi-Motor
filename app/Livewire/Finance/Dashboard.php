<?php

namespace App\Livewire\Finance;

use App\Enums\DepositStatus;
use App\Models\Deposit;
use App\Models\Payment;
use App\Services\ReportService;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.finance.dashboard', [
            'stats' => app(ReportService::class)->dashboardStats(),
            'depositsHeld' => (float) Deposit::where('status', DepositStatus::Held->value)->sum('amount'),
            'todayPayments' => (float) Payment::posted()->whereDate('payment_date', today())->sum('amount'),
            'pendingInvoices' => app(ReportService::class)->pendingPayments(),
            'recentPayments' => Payment::query()
                ->with(['invoice.customer', 'paymentMethod'])
                ->posted()
                ->latest()
                ->limit(8)
                ->get(),
        ]);
    }
}
