<?php

namespace App\Livewire\Finance;

use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use App\Services\InvoiceService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithPagination;

class InvoiceIndex extends Component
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

    public function post(int $invoiceId): void
    {
        $invoice = Invoice::findOrFail($invoiceId);
        Gate::authorize('post', $invoice);

        try {
            app(InvoiceService::class)->post($invoice, auth()->user());
            session()->flash('success', "Invoice {$invoice->invoice_number} berhasil diposting.");
        } catch (ValidationException $exception) {
            session()->flash('error', collect($exception->errors())->flatten()->first());
        }
    }

    public function render()
    {
        return view('livewire.finance.invoice-index', [
            'invoices' => Invoice::query()
                ->with(['customer', 'reservation'])
                ->when($this->search, function ($query) {
                    $query->where(function ($query) {
                        $query->where('invoice_number', 'like', '%'.$this->search.'%')
                            ->orWhereHas('customer', fn ($customer) => $customer->where('name', 'like', '%'.$this->search.'%'))
                            ->orWhereHas('reservation', fn ($reservation) => $reservation->where('reservation_number', 'like', '%'.$this->search.'%'));
                    });
                })
                ->when($this->statusFilter, fn ($query) => $query->where('status', $this->statusFilter))
                ->latest()
                ->paginate(10),
            'statuses' => InvoiceStatus::options(),
        ]);
    }
}
