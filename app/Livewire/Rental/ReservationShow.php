<?php

namespace App\Livewire\Rental;

use App\Exceptions\VehicleNotAvailableException;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class ReservationShow extends Component
{
    public Reservation $reservation;

    public function mount(Reservation $reservation): void
    {
        Gate::authorize('view', $reservation);
        $this->reservation = $reservation;
        $this->loadRelations();
    }

    public function confirm(): void
    {
        Gate::authorize('confirm', $this->reservation);

        try {
            app(ReservationService::class)->confirm($this->reservation, auth()->user());
            session()->flash('success', 'Reservasi berhasil dikonfirmasi.');
        } catch (VehicleNotAvailableException $exception) {
            session()->flash('error', $exception->getMessage());
        } catch (ValidationException $exception) {
            session()->flash('error', collect($exception->errors())->flatten()->first());
        }

        $this->refreshReservation();
    }

    public function cancel(): void
    {
        Gate::authorize('cancel', $this->reservation);

        try {
            app(ReservationService::class)->cancel($this->reservation, auth()->user(), 'Dibatalkan dari halaman detail reservasi.');
            session()->flash('success', 'Reservasi berhasil dibatalkan.');
        } catch (ValidationException $exception) {
            session()->flash('error', collect($exception->errors())->flatten()->first());
        }

        $this->refreshReservation();
    }

    private function refreshReservation(): void
    {
        $this->reservation->refresh();
        $this->loadRelations();
    }

    private function loadRelations(): void
    {
        $this->reservation->load([
            'customer',
            'package',
            'items.vehicle',
            'addons.addon',
            'deposit',
            'checkOuts.items.vehicle',
            'checkOuts.checkIns.items',
            'invoices.payments.paymentMethod',
        ]);
    }

    public function render()
    {
        return view('livewire.rental.reservation-show', [
            'canEdit' => auth()->user()->isInternal() && auth()->user()->can('update', $this->reservation),
            'canConfirm' => auth()->user()->can('confirm', $this->reservation),
            'canCancel' => auth()->user()->can('cancel', $this->reservation),
        ]);
    }
}
