<?php

namespace App\Livewire\Finance;

use App\Models\Payment;
use Livewire\Component;
use Livewire\WithPagination;

class PaymentIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public string $from = '';

    public string $to = '';

    public function mount(): void
    {
        $this->from = now()->startOfMonth()->toDateString();
        $this->to = now()->toDateString();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFrom(): void
    {
        $this->resetPage();
    }

    public function updatedTo(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Payment::query()
            ->with(['invoice.customer', 'paymentMethod', 'user'])
            ->posted()
            ->when($this->from, fn ($query) => $query->whereDate('payment_date', '>=', $this->from))
            ->when($this->to, fn ($query) => $query->whereDate('payment_date', '<=', $this->to))
            ->when($this->search, function ($query) {
                $query->where(function ($query) {
                    $query->where('payment_number', 'like', '%'.$this->search.'%')
                        ->orWhere('reference_number', 'like', '%'.$this->search.'%')
                        ->orWhereHas('invoice', fn ($invoice) => $invoice->where('invoice_number', 'like', '%'.$this->search.'%'))
                        ->orWhereHas('invoice.customer', fn ($customer) => $customer->where('name', 'like', '%'.$this->search.'%'));
                });
            });

        $total = (float) (clone $query)->sum('amount');

        return view('livewire.finance.payment-index', [
            'payments' => $query->latest('payment_date')->latest('id')->paginate(15),
            'total' => $total,
        ]);
    }
}
