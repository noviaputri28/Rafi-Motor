<?php

namespace App\Livewire\Admin;

use App\Models\Customer;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class CustomerIndex extends Component
{
    use WithFileUploads;
    use WithPagination;

    public string $search = '';

    public bool $showForm = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $phone = '';

    public string $email = '';

    public string $address = '';

    public string $ktpNumber = '';

    public $ktpPhoto = null;

    public function mount(): void
    {
        Gate::authorize('viewAny', Customer::class);
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        Gate::authorize('create', Customer::class);
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(Customer $customer): void
    {
        Gate::authorize('update', $customer);

        $this->resetValidation();
        $this->editingId = $customer->id;
        $this->name = $customer->name;
        $this->phone = $customer->phone;
        $this->email = $customer->email ?? '';
        $this->address = $customer->address ?? '';
        $this->ktpNumber = $customer->ktp_number ?? '';
        $this->ktpPhoto = null;
        $this->showForm = true;
    }

    public function save(): void
    {
        Gate::authorize($this->editingId ? 'update' : 'create', $this->editingId ? Customer::findOrFail($this->editingId) : Customer::class);

        $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
            'ktpNumber' => ['nullable', 'string', 'max:32'],
            'ktpPhoto' => ['nullable', 'image', 'max:2048'],
        ]);

        $customer = $this->editingId ? Customer::findOrFail($this->editingId) : new Customer;

        $data = [
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email ?: null,
            'address' => $this->address ?: null,
            'ktp_number' => $this->ktpNumber ?: null,
        ];

        if ($this->ktpPhoto) {
            if ($customer->ktp_photo_path) {
                Storage::disk('local')->delete($customer->ktp_photo_path);
            }

            $data['ktp_photo_path'] = $this->ktpPhoto->store('ktp', 'local');
        }

        $customer->fill($data)->save();

        session()->flash('success', 'Data customer berhasil disimpan.');
        $this->resetForm();
    }

    public function delete(Customer $customer): void
    {
        Gate::authorize('delete', $customer);

        if ($customer->reservations()->exists()) {
            session()->flash('error', 'Customer memiliki riwayat reservasi dan tidak dapat dihapus.');

            return;
        }

        if ($customer->user_id) {
            session()->flash('error', 'Customer memiliki akun portal. Nonaktifkan akun melalui menu pengguna.');

            return;
        }

        if ($customer->ktp_photo_path) {
            Storage::disk('local')->delete($customer->ktp_photo_path);
        }

        $customer->delete();
        session()->flash('success', 'Customer berhasil dihapus.');
    }

    public function resetForm(): void
    {
        $this->showForm = false;
        $this->editingId = null;
        $this->name = '';
        $this->phone = '';
        $this->email = '';
        $this->address = '';
        $this->ktpNumber = '';
        $this->ktpPhoto = null;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.customer-index', [
            'customers' => Customer::query()
                ->withCount('reservations')
                ->when($this->search, function ($query) {
                    $query->where(function ($query) {
                        $query->where('name', 'like', '%'.$this->search.'%')
                            ->orWhere('phone', 'like', '%'.$this->search.'%')
                            ->orWhere('email', 'like', '%'.$this->search.'%')
                            ->orWhere('ktp_number', 'like', '%'.$this->search.'%');
                    });
                })
                ->latest()
                ->paginate(10),
        ]);
    }
}
