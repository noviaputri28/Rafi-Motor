<?php

namespace App\Livewire\Fleet;

use App\Models\CheckOut;
use Livewire\Component;
use Livewire\WithPagination;

class CheckOutIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.fleet.check-out-index', [
            'checkOuts' => CheckOut::query()
                ->with(['reservation.customer', 'items.vehicle', 'checkIns'])
                ->when($this->search, function ($query) {
                    $query->where(function ($query) {
                        $query->where('check_out_number', 'like', '%'.$this->search.'%')
                            ->orWhereHas('reservation', fn ($reservation) => $reservation->where('reservation_number', 'like', '%'.$this->search.'%'))
                            ->orWhereHas('reservation.customer', fn ($customer) => $customer->where('name', 'like', '%'.$this->search.'%'));
                    });
                })
                ->latest()
                ->paginate(10),
        ]);
    }
}
