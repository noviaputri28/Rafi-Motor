<?php

namespace App\Livewire\Fleet;

use App\Enums\ReservationItemStatus;
use App\Enums\ReservationStatus;
use App\Models\CheckOut;
use App\Models\Reservation;
use App\Services\CheckOutService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class CheckOutForm extends Component
{
    public Reservation $reservation;

    public string $checkOutDate = '';

    public string $notes = '';

    public ?string $signature = null;

    public array $items = [];

    public function mount(Reservation $reservation): void
    {
        Gate::authorize('create', CheckOut::class);
        $this->reservation = $reservation;
        $this->checkOutDate = now()->toDateString();
        $this->reservation->load(['customer', 'items.vehicle']);

        foreach ($reservation->items as $item) {
            if ($item->status !== ReservationItemStatus::Booked || $item->checkOutItem()->exists()) {
                continue;
            }

            $this->items[$item->id] = [
                'selected' => true,
                'checklist' => [
                    'body' => 'baik',
                    'lights' => 'baik',
                    'tires' => 'baik',
                    'brake' => 'baik',
                    'fuel_level' => 'penuh',
                ],
                'condition_notes' => '',
            ];
        }
    }

    public function postWithSignature(?string $signature): void
    {
        $this->signature = $signature;
        $this->post();
    }

    public function post(): void
    {
        $this->validate([
            'checkOutDate' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $payload = [];

        foreach ($this->items as $itemId => $item) {
            if (empty($item['selected'])) {
                continue;
            }

            $payload[$itemId] = [
                'checklist' => $item['checklist'] ?? [],
                'condition_notes' => $item['condition_notes'] ?? null,
            ];
        }

        if ($payload === []) {
            $this->addError('items', 'Pilih minimal satu kendaraan untuk diserahkan.');

            return;
        }

        try {
            app(CheckOutService::class)->post($this->reservation, auth()->user(), [
                'check_out_date' => $this->checkOutDate,
                'signature' => $this->signature,
                'notes' => $this->notes ?: null,
                'items' => $payload,
            ]);
        } catch (ValidationException $exception) {
            foreach ($exception->errors() as $field => $messages) {
                $this->addError($field === 'items' || $field === 'signature' ? $field : 'items', $messages[0]);
            }

            return;
        }

        session()->flash('success', 'Check-Out berhasil diposting. Kendaraan berstatus disewa.');
        $this->redirect(route('fleet.checkouts.index'));
    }

    public function render()
    {
        $this->reservation->loadMissing(['customer', 'items.vehicle']);

        return view('livewire.fleet.check-out-form', [
            'isEligible' => in_array($this->reservation->status, [ReservationStatus::Confirmed, ReservationStatus::OnRent], true),
        ]);
    }
}
