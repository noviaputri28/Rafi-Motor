<?php

namespace App\Livewire\Admin;

use App\Enums\VehicleStatus;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Vehicle;
use App\Models\VehicleStatusLog;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class VehicleIndex extends Component
{
    use WithFileUploads;
    use WithPagination;

    public string $search = '';

    public ?int $categoryFilter = null;

    public string $statusFilter = '';

    public bool $showForm = false;

    public ?int $editingId = null;

    public ?int $categoryId = null;

    public string $name = '';

    public string $brand = '';

    public string $plateNumber = '';

    public string $color = '';

    public ?int $year = null;

    public string $dailyRate = '';

    public string $status = 'available';

    public string $description = '';

    public array $photos = [];

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(Vehicle $vehicle): void
    {
        $this->resetValidation();
        $this->editingId = $vehicle->id;
        $this->categoryId = $vehicle->category_id;
        $this->name = $vehicle->name;
        $this->brand = $vehicle->brand;
        $this->plateNumber = $vehicle->plate_number;
        $this->color = $vehicle->color ?? '';
        $this->year = $vehicle->year;
        $this->dailyRate = (string) $vehicle->daily_rate;
        $this->status = $vehicle->status->value;
        $this->description = $vehicle->description ?? '';
        $this->photos = [];
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate([
            'categoryId' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:100'],
            'brand' => ['required', 'string', 'max:50'],
            'plateNumber' => ['required', 'string', 'max:20', Rule::unique('vehicles', 'plate_number')->ignore($this->editingId)],
            'color' => ['nullable', 'string', 'max:30'],
            'year' => ['nullable', 'integer', 'min:1980', 'max:'.(date('Y') + 1)],
            'dailyRate' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::enum(VehicleStatus::class)],
            'description' => ['nullable', 'string', 'max:1000'],
            'photos' => ['array'],
            'photos.*' => ['image', 'max:2048'],
        ]);

        $vehicle = $this->editingId ? Vehicle::findOrFail($this->editingId) : new Vehicle;
        $oldStatus = $vehicle->status;

        $vehicle->fill([
            'category_id' => $this->categoryId,
            'name' => $this->name,
            'brand' => $this->brand,
            'plate_number' => strtoupper($this->plateNumber),
            'color' => $this->color ?: null,
            'year' => $this->year,
            'daily_rate' => $this->dailyRate,
            'status' => $this->status,
            'description' => $this->description ?: null,
        ])->save();

        if ($this->editingId && $oldStatus->value !== $this->status) {
            VehicleStatusLog::create([
                'vehicle_id' => $vehicle->id,
                'from_status' => $oldStatus->value,
                'to_status' => $this->status,
                'user_id' => auth()->id(),
                'notes' => 'Status diubah manual oleh admin.',
            ]);
        }

        $hasGallery = $vehicle->galleries()->exists();

        foreach ($this->photos as $index => $photo) {
            $path = $photo->store('vehicles', 'public');

            Gallery::create([
                'vehicle_id' => $vehicle->id,
                'image_path' => $path,
                'caption' => $vehicle->name,
                'is_primary' => ! $hasGallery && $index === 0,
            ]);
        }

        session()->flash('success', 'Data kendaraan berhasil disimpan.');
        $this->resetForm();
    }

    public function removePhoto(Gallery $gallery): void
    {
        $wasPrimary = $gallery->is_primary;

        Storage::disk('public')->delete($gallery->image_path);
        $gallery->delete();

        if ($wasPrimary) {
            $next = Gallery::where('vehicle_id', $gallery->vehicle_id)->orderBy('id')->first();
            $next?->update(['is_primary' => true]);
        }

        session()->flash('success', 'Foto kendaraan dihapus.');
    }

    public function delete(Vehicle $vehicle): void
    {
        if ($vehicle->reservationItems()->exists() || $vehicle->maintenances()->exists()) {
            session()->flash('error', 'Kendaraan memiliki riwayat reservasi/maintenance dan tidak dapat dihapus.');

            return;
        }

        foreach ($vehicle->galleries as $gallery) {
            Storage::disk('public')->delete($gallery->image_path);
        }

        $vehicle->delete();
        session()->flash('success', 'Kendaraan berhasil dihapus.');
    }

    public function resetForm(): void
    {
        $this->showForm = false;
        $this->editingId = null;
        $this->categoryId = null;
        $this->name = '';
        $this->brand = '';
        $this->plateNumber = '';
        $this->color = '';
        $this->year = null;
        $this->dailyRate = '';
        $this->status = 'available';
        $this->description = '';
        $this->photos = [];
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.vehicle-index', [
            'vehicles' => Vehicle::query()
                ->with(['category', 'primaryGallery'])
                ->when($this->search, function ($query) {
                    $query->where(function ($query) {
                        $query->where('name', 'like', '%'.$this->search.'%')
                            ->orWhere('brand', 'like', '%'.$this->search.'%')
                            ->orWhere('plate_number', 'like', '%'.$this->search.'%');
                    });
                })
                ->when($this->categoryFilter, fn ($query) => $query->where('category_id', $this->categoryFilter))
                ->when($this->statusFilter, fn ($query) => $query->where('status', $this->statusFilter))
                ->orderBy('name')
                ->paginate(10),
            'categories' => Category::orderBy('name')->get(),
            'statuses' => VehicleStatus::options(),
            'editingVehicle' => $this->editingId ? Vehicle::with('galleries')->find($this->editingId) : null,
        ]);
    }
}
