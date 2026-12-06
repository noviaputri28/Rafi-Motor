<?php

namespace App\Livewire\Reports;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Livewire\Component;
use Livewire\WithPagination;

class Tracking extends Component
{
    use WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.reports.tracking', [
            'reservations' => Reservation::query()
                ->with([
                    'customer',
                    'items.vehicle',
                    'package',
                    'deposit',
                    'checkOuts.checkIns.invoice.payments',
                    'invoices.payments',
                ])
                ->when($this->search, function ($query) {
                    $query->where(function ($query) {
                        $query->where('reservation_number', 'like', '%'.$this->search.'%')
                            ->orWhereHas('customer', fn ($customer) => $customer->where('name', 'like', '%'.$this->search.'%'))
                            ->orWhereHas('items.vehicle', function ($vehicle) {
                                $vehicle->where('name', 'like', '%'.$this->search.'%')
                                    ->orWhere('plate_number', 'like', '%'.$this->search.'%');
                            });
                    });
                })
                ->when($this->statusFilter, fn ($query) => $query->where('status', $this->statusFilter))
                ->latest()
                ->paginate(10),
            'statuses' => ReservationStatus::options(),
        ]);
    }
}
