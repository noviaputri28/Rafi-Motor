<?php

namespace App\Livewire\Fleet;

use App\Enums\CheckOutStatus;
use App\Enums\VehicleStatus;
use App\Models\CheckIn;
use App\Models\CheckOut;
use App\Services\CheckInService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class CheckInForm extends Component
{
    public CheckOut $checkOut;

    public string $returnDate = '';

    public string $notes = '';

    public array $items = [];

    public function mount(CheckOut $checkOut): void
    {
        Gate::authorize('create', CheckIn::class);
        $this->checkOut = $checkOut;
        $this->returnDate = now()->toDateString();
        $this->checkOut->load(['reservation.customer', 'items.vehicle']);

        foreach ($checkOut->items as $item) {
            if ($item->checkInItem()->exists()) {
                continue;
            }

            $this->items[$item->id] = [
                'selected' => true,
                'checklist' => [
                    'body' => 'baik',
                    'lights' => 'baik',
                    'tires' => 'baik',
                    'brake' => 'baik',
                    'fuel_level' => 'tiga per empat',
                ],
                'condition_notes' => '',
                'result_status' => VehicleStatus::Available->value,
                'late_fee' => 0,
                'damage_fee' => 0,
            ];
        }
    }

    public function post(): void
    {
        $this->validate([
            'returnDate' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items.*.late_fee' => ['nullable', 'numeric', 'min:0'],
            'items.*.damage_fee' => ['nullable', 'numeric', 'min:0'],
        ]);

        $payload = [];

        foreach ($this->items as $itemId => $item) {
            if (empty($item['selected'])) {
                continue;
            }

            $payload[$itemId] = [
                'checklist' => $item['checklist'] ?? [],
                'condition_notes' => $item['condition_notes'] ?? null,
                'result_status' => $item['result_status'],
                'late_fee' => $item['late_fee'] ?? 0,
                'damage_fee' => $item['damage_fee'] ?? 0,
            ];
        }

        if ($payload === []) {
            $this->addError('items', 'Pilih minimal satu kendaraan yang dikembalikan.');

            return;
        }

        try {
            $checkIn = app(CheckInService::class)->post($this->checkOut, auth()->user(), [
                'return_date' => $this->returnDate,
                'notes' => $this->notes ?: null,
                'items' => $payload,
            ]);
        } catch (ValidationException $exception) {
            foreach ($exception->errors() as $field => $messages) {
                $this->addError($field === 'items' ? 'items' : 'items', $messages[0]);
            }

            return;
        }

        session()->flash('success', "Check-In {$checkIn->check_in_number} berhasil diposting. Invoice draft telah dibuat.");

        if ($checkIn->invoice) {
            $this->redirect(route('invoices.show', $checkIn->invoice));
        } else {
            $this->redirect(route('fleet.checkins.index'));
        }
    }

    public function render()
    {
        $this->checkOut->loadMissing(['reservation.customer', 'items.vehicle']);

        return view('livewire.fleet.check-in-form', [
            'isEligible' => in_array($this->checkOut->status, [CheckOutStatus::Posted, CheckOutStatus::Received], true),
            'resultOptions' => [
                VehicleStatus::Available->value => VehicleStatus::Available->label(),
                VehicleStatus::NeedsMaintenance->value => VehicleStatus::NeedsMaintenance->label(),
            ],
        ]);
    }
}
