<?php

namespace App\Livewire\Rental;

use App\Enums\ReservationStatus;
use App\Exceptions\VehicleNotAvailableException;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithPagination;

class ReservationIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public function mount(): void
    {
        Gate::authorize('viewAny', Reservation::class);
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function confirm(int $reservationId): void
    {
        $reservation = Reservation::findOrFail($reservationId);
        Gate::authorize('confirm', $reservation);

        try {
            app(ReservationService::class)->confirm($reservation, auth()->user());
            session()->flash('success', "Reservasi {$reservation->reservation_number} berhasil dikonfirmasi.");
        } catch (VehicleNotAvailableException $exception) {
            session()->flash('error', $exception->getMessage());
        } catch (ValidationException $exception) {
            session()->flash('error', collect($exception->errors())->flatten()->first());
        }
    }

    public function cancel(int $reservationId): void
    {
        $reservation = Reservation::findOrFail($reservationId);
        Gate::authorize('cancel', $reservation);

        try {
            app(ReservationService::class)->cancel($reservation, auth()->user(), 'Dibatalkan melalui daftar reservasi.');
            session()->flash('success', 'Reservasi berhasil dibatalkan.');
        } catch (ValidationException $exception) {
            session()->flash('error', collect($exception->errors())->flatten()->first());
        }
    }

    public function render()
    {
        $user = auth()->user();

        return view('livewire.rental.reservation-index', [
            'reservations' => Reservation::query()
                ->with(['customer', 'items.vehicle', 'package', 'deposit'])
                ->withCount('items')
                ->when($user->isCustomer(), fn ($query) => $query->forCustomer($user->customer))
                ->when($this->search, function ($query) {
                    $query->where(function ($query) {
                        $query->where('reservation_number', 'like', '%'.$this->search.'%')
                            ->orWhereHas('customer', fn ($customer) => $customer->where('name', 'like', '%'.$this->search.'%'));
                    });
                })
                ->when($this->statusFilter, fn ($query) => $query->where('status', $this->statusFilter))
                ->latest()
                ->paginate(10),
            'statuses' => ReservationStatus::options(),
            'isCustomer' => $user->isCustomer(),
        ]);
    }
}
