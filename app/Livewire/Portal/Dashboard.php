<?php

namespace App\Livewire\Portal;

use App\Enums\InvoiceStatus;
use App\Enums\ReservationStatus;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Reservation;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $customer = auth()->user()->customer;

        $reservations = $customer
            ? Reservation::query()->with(['items.vehicle', 'invoices'])->forCustomer($customer)->latest()->get()
            : collect();

        $invoices = $customer
            ? Invoice::query()->with('reservation')->where('customer_id', $customer->id)->latest()->get()
            : collect();

        return view('livewire.portal.dashboard', [
            'customer' => $customer,
            'activeCount' => $reservations->whereIn('status', [ReservationStatus::Confirmed, ReservationStatus::OnRent])->count(),
            'completedCount' => $reservations->whereIn('status', [ReservationStatus::Completed, ReservationStatus::Closed])->count(),
            'unpaidTotal' => $invoices->where('status', InvoiceStatus::Posted)->sum(fn ($invoice) => $invoice->remainingAmount()),
            'spentTotal' => $customer ? (float) Payment::posted()->whereHas('invoice', fn ($query) => $query->where('customer_id', $customer->id))->sum('amount') : 0,
            'upcoming' => $reservations->whereIn('status', [ReservationStatus::Draft, ReservationStatus::Confirmed, ReservationStatus::OnRent])->take(5),
            'recentInvoices' => $invoices->take(5),
        ]);
    }
}
