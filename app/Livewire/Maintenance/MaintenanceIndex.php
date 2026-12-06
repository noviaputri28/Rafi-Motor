<?php

namespace App\Livewire\Maintenance;

use App\Enums\MaintenanceStatus;
use App\Enums\VehicleStatus;
use App\Models\Maintenance;
use App\Models\Vehicle;
use App\Services\MaintenanceService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithPagination;

class MaintenanceIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public bool $showForm = false;

    public ?int $vehicleId = null;

    public string $type = 'Rutin';

    public string $startDate = '';

    public string $endDate = '';

    public string $description = '';

    public array $items = [];

    public ?int $completingId = null;

    public string $readyDate = '';

    public string $readyNotes = '';

    public function mount(): void
    {
        Gate::authorize('viewAny', Maintenance::class);
        $this->startDate = now()->toDateString();
        $this->endDate = now()->addDay()->toDateString();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        Gate::authorize('create', Maintenance::class);
        $this->resetForm();
        $this->startDate = now()->toDateString();
        $this->endDate = now()->addDay()->toDateString();
        $this->items = [['description' => '', 'cost' => 0]];
        $this->showForm = true;
    }

    public function addItem(): void
    {
        $this->items[] = ['description' => '', 'cost' => 0];
    }

    public function removeItem(int $index): void
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }

    public function schedule(): void
    {
        Gate::authorize('create', Maintenance::class);

        $this->validate([
            'vehicleId' => ['required', 'exists:vehicles,id'],
            'type' => ['required', 'string', 'max:50'],
            'startDate' => ['required', 'date'],
            'endDate' => ['required', 'date', 'after_or_equal:startDate'],
            'description' => ['nullable', 'string', 'max:1000'],
            'items.*.description' => ['nullable', 'string', 'max:255'],
            'items.*.cost' => ['nullable', 'numeric', 'min:0'],
        ]);

        try {
            $maintenance = app(MaintenanceService::class)->schedule(
                Vehicle::findOrFail($this->vehicleId),
                auth()->user(),
                [
                    'type' => $this->type,
                    'start_date' => $this->startDate,
                    'end_date' => $this->endDate,
                    'description' => $this->description ?: null,
                    'items' => $this->items,
                ],
            );
        } catch (ValidationException $exception) {
            $this->addError('schedule', collect($exception->errors())->flatten()->first());

            return;
        }

        session()->flash('success', "Maintenance {$maintenance->maintenance_number} dijadwalkan.");
        $this->resetForm();
    }

    public function start(int $maintenanceId): void
    {
        $maintenance = Maintenance::findOrFail($maintenanceId);
        Gate::authorize('update', $maintenance);

        try {
            app(MaintenanceService::class)->start($maintenance, auth()->user());
            session()->flash('success', 'Maintenance mulai dikerjakan.');
        } catch (ValidationException $exception) {
            session()->flash('error', collect($exception->errors())->flatten()->first());
        }
    }

    public function openComplete(int $maintenanceId): void
    {
        $maintenance = Maintenance::findOrFail($maintenanceId);
        Gate::authorize('update', $maintenance);

        $this->completingId = $maintenance->id;
        $this->readyDate = now()->toDateString();
        $this->readyNotes = '';
    }

    public function complete(): void
    {
        if (! $this->completingId) {
            return;
        }

        $maintenance = Maintenance::findOrFail($this->completingId);
        Gate::authorize('update', $maintenance);

        $this->validate([
            'readyDate' => ['required', 'date'],
            'readyNotes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            app(MaintenanceService::class)->complete($maintenance, auth()->user(), [
                'ready_date' => $this->readyDate,
                'notes' => $this->readyNotes ?: null,
            ]);
            session()->flash('success', 'Maintenance selesai dan kendaraan kembali tersedia.');
        } catch (ValidationException $exception) {
            $this->addError('complete', collect($exception->errors())->flatten()->first());

            return;
        }

        $this->completingId = null;
        $this->readyNotes = '';
    }

    public function cancel(int $maintenanceId): void
    {
        $maintenance = Maintenance::findOrFail($maintenanceId);
        Gate::authorize('update', $maintenance);

        try {
            app(MaintenanceService::class)->cancel($maintenance, auth()->user(), 'Dibatalkan dari halaman maintenance.');
            session()->flash('success', 'Maintenance dibatalkan.');
        } catch (ValidationException $exception) {
            session()->flash('error', collect($exception->errors())->flatten()->first());
        }
    }

    public function resetForm(): void
    {
        $this->showForm = false;
        $this->vehicleId = null;
        $this->type = 'Rutin';
        $this->description = '';
        $this->items = [];
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.maintenance.maintenance-index', [
            'maintenances' => Maintenance::query()
                ->with(['vehicle', 'items', 'vehicleReady'])
                ->when($this->search, function ($query) {
                    $query->where(function ($query) {
                        $query->where('maintenance_number', 'like', '%'.$this->search.'%')
                            ->orWhereHas('vehicle', fn ($vehicle) => $vehicle->where('name', 'like', '%'.$this->search.'%')->orWhere('plate_number', 'like', '%'.$this->search.'%'));
                    });
                })
                ->when($this->statusFilter, fn ($query) => $query->where('status', $this->statusFilter))
                ->latest('start_date')
                ->paginate(10),
            'vehicles' => Vehicle::query()->with('category')->where('status', '!=', VehicleStatus::Rented->value)->orderBy('name')->get(),
            'statuses' => MaintenanceStatus::options(),
        ]);
    }
}
