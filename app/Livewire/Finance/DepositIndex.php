<?php

namespace App\Livewire\Finance;

use App\Enums\DepositStatus;
use App\Models\Deposit;
use App\Services\PaymentService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithPagination;

class DepositIndex extends Component
{
    use WithPagination;

    public string $statusFilter = '';

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function settle(int $depositId): void
    {
        $deposit = Deposit::with('reservation')->findOrFail($depositId);
        Gate::authorize('settle', $deposit);

        try {
            app(PaymentService::class)->settleDeposit($deposit->reservation, auth()->user(), 'Diselesaikan dari halaman deposit.');
            session()->flash('success', 'Deposit berhasil diselesaikan.');
        } catch (ValidationException $exception) {
            session()->flash('error', collect($exception->errors())->flatten()->first());
        }
    }

    public function render()
    {
        return view('livewire.finance.deposit-index', [
            'deposits' => Deposit::query()
                ->with(['reservation.customer', 'settler'])
                ->when($this->statusFilter, fn ($query) => $query->where('status', $this->statusFilter))
                ->latest()
                ->paginate(15),
            'statuses' => DepositStatus::options(),
            'heldTotal' => (float) Deposit::where('status', DepositStatus::Held->value)->sum('amount'),
        ]);
    }
}
