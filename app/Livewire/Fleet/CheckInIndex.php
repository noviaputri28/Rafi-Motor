<?php

namespace App\Livewire\Fleet;

use App\Models\CheckIn;
use App\Models\CheckOut;
use Livewire\Component;
use Livewire\WithPagination;

class CheckInIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        return view('livewire.fleet.check-in-index', [
            'pendingCheckOuts' => CheckOut::query()
                ->with(['reservation.customer', 'items.vehicle', 'checkIns'])
                ->whereIn('status', ['posted', 'received'])
                ->when($this->search, function ($query) {
                    $query->where(function ($query) {
                        $query->where('check_out_number', 'like', '%'.$this->search.'%')
                            ->orWhereHas('reservation.customer', fn ($customer) => $customer->where('name', 'like', '%'.$this->search.'%'));
                    });
                })
                ->latest()
                ->get()
                ->filter(fn (CheckOut $checkOut) => $checkOut->items->contains(fn ($item) => ! $item->checkInItem()->exists())),
            'checkIns' => CheckIn::query()
                ->with(['checkOut.reservation.customer', 'items.vehicle', 'invoice'])
                ->latest()
                ->paginate(10, pageName: 'checkins_page'),
        ]);
    }
}
