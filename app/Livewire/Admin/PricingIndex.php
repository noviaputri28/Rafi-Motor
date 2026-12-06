<?php

namespace App\Livewire\Admin;

use App\Models\Addon;
use App\Models\RentalPackage;
use Livewire\Component;

class PricingIndex extends Component
{
    public bool $showPackageForm = false;

    public ?int $editingPackageId = null;

    public string $packageName = '';

    public int $minDays = 1;

    public string $discountPercent = '0';

    public bool $packageActive = true;

    public bool $showAddonForm = false;

    public ?int $editingAddonId = null;

    public string $addonName = '';

    public string $pricePerDay = '';

    public string $addonDescription = '';

    public bool $addonActive = true;

    public function createPackage(): void
    {
        $this->resetPackageForm();
        $this->showPackageForm = true;
    }

    public function editPackage(RentalPackage $package): void
    {
        $this->resetValidation();
        $this->editingPackageId = $package->id;
        $this->packageName = $package->name;
        $this->minDays = $package->min_days;
        $this->discountPercent = (string) $package->discount_percent;
        $this->packageActive = $package->is_active;
        $this->showPackageForm = true;
    }

    public function savePackage(): void
    {
        $this->validate([
            'packageName' => ['required', 'string', 'max:50'],
            'minDays' => ['required', 'integer', 'min:1', 'max:365'],
            'discountPercent' => ['required', 'numeric', 'min:0', 'max:100'],
            'packageActive' => ['boolean'],
        ]);

        RentalPackage::updateOrCreate(
            ['id' => $this->editingPackageId],
            [
                'name' => $this->packageName,
                'min_days' => $this->minDays,
                'discount_percent' => $this->discountPercent,
                'is_active' => $this->packageActive,
            ],
        );

        session()->flash('success', 'Paket rental berhasil disimpan.');
        $this->resetPackageForm();
    }

    public function togglePackage(RentalPackage $package): void
    {
        $package->update(['is_active' => ! $package->is_active]);
        session()->flash('success', 'Status paket diperbarui.');
    }

    public function createAddon(): void
    {
        $this->resetAddonForm();
        $this->showAddonForm = true;
    }

    public function editAddon(Addon $addon): void
    {
        $this->resetValidation();
        $this->editingAddonId = $addon->id;
        $this->addonName = $addon->name;
        $this->pricePerDay = (string) $addon->price_per_day;
        $this->addonDescription = $addon->description ?? '';
        $this->addonActive = $addon->is_active;
        $this->showAddonForm = true;
    }

    public function saveAddon(): void
    {
        $this->validate([
            'addonName' => ['required', 'string', 'max:50'],
            'pricePerDay' => ['required', 'numeric', 'min:0'],
            'addonDescription' => ['nullable', 'string', 'max:255'],
            'addonActive' => ['boolean'],
        ]);

        Addon::updateOrCreate(
            ['id' => $this->editingAddonId],
            [
                'name' => $this->addonName,
                'price_per_day' => $this->pricePerDay,
                'description' => $this->addonDescription ?: null,
                'is_active' => $this->addonActive,
            ],
        );

        session()->flash('success', 'Add-on berhasil disimpan.');
        $this->resetAddonForm();
    }

    public function toggleAddon(Addon $addon): void
    {
        $addon->update(['is_active' => ! $addon->is_active]);
        session()->flash('success', 'Status add-on diperbarui.');
    }

    public function resetPackageForm(): void
    {
        $this->showPackageForm = false;
        $this->editingPackageId = null;
        $this->packageName = '';
        $this->minDays = 1;
        $this->discountPercent = '0';
        $this->packageActive = true;
        $this->resetValidation();
    }

    public function resetAddonForm(): void
    {
        $this->showAddonForm = false;
        $this->editingAddonId = null;
        $this->addonName = '';
        $this->pricePerDay = '';
        $this->addonDescription = '';
        $this->addonActive = true;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.pricing-index', [
            'packages' => RentalPackage::orderBy('min_days')->get(),
            'addons' => Addon::orderBy('name')->get(),
        ]);
    }
}
