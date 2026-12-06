<?php

namespace App\Livewire\Admin;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class UserIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $showForm = false;

    public ?int $editingId = null;

    public string $name = '';

    public string $username = '';

    public string $email = '';

    public string $phone = '';

    public ?int $roleId = null;

    public string $password = '';

    public bool $isActive = true;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(User $user): void
    {
        $this->resetValidation();
        $this->editingId = $user->id;
        $this->name = $user->name;
        $this->username = $user->username;
        $this->email = $user->email;
        $this->phone = $user->phone ?? '';
        $this->roleId = $user->role_id;
        $this->password = '';
        $this->isActive = $user->is_active;
        $this->showForm = true;
    }

    public function save(): void
    {
        $rules = [
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'alpha_dash', 'max:50', Rule::unique('users', 'username')->ignore($this->editingId)],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($this->editingId)],
            'phone' => ['nullable', 'string', 'max:30'],
            'roleId' => ['required', 'integer'],
            'isActive' => ['boolean'],
        ];

        if (! $this->editingId || $this->password !== '') {
            $rules['password'] = ['required', 'string', 'min:8'];
        }

        $this->validate($rules);

        $role = Role::find($this->roleId);
        $internal = collect(UserRole::internal())->map->value->all();

        if (! $role || ! in_array($role->code, $internal, true)) {
            $this->addError('roleId', 'Peran pengguna internal tidak valid.');

            return;
        }

        $data = [
            'name' => $this->name,
            'username' => strtolower($this->username),
            'email' => strtolower($this->email),
            'phone' => $this->phone ?: null,
            'role_id' => $this->roleId,
            'is_active' => $this->isActive,
        ];

        if ($this->password !== '') {
            $data['password'] = $this->password;
        }

        if ($this->editingId) {
            User::findOrFail($this->editingId)->update($data);
        } else {
            User::create($data);
        }

        session()->flash('success', 'Data pengguna berhasil disimpan.');
        $this->resetForm();
    }

    public function toggleActive(User $user): void
    {
        if ($user->id === auth()->id()) {
            session()->flash('error', 'Anda tidak dapat menonaktifkan akun sendiri.');

            return;
        }

        $user->update(['is_active' => ! $user->is_active]);
        session()->flash('success', 'Status pengguna diperbarui.');
    }

    public function resetForm(): void
    {
        $this->showForm = false;
        $this->editingId = null;
        $this->name = '';
        $this->username = '';
        $this->email = '';
        $this->phone = '';
        $this->roleId = null;
        $this->password = '';
        $this->isActive = true;
        $this->resetValidation();
    }

    public function render()
    {
        $internal = collect(UserRole::internal())->map->value->all();

        return view('livewire.admin.user-index', [
            'users' => User::query()
                ->with('role')
                ->whereHas('role', fn ($query) => $query->whereIn('code', $internal))
                ->when($this->search, function ($query) {
                    $query->where(function ($query) {
                        $query->where('name', 'like', '%'.$this->search.'%')
                            ->orWhere('username', 'like', '%'.$this->search.'%')
                            ->orWhere('email', 'like', '%'.$this->search.'%');
                    });
                })
                ->orderBy('name')
                ->paginate(10),
            'roles' => Role::query()->whereIn('code', $internal)->orderBy('name')->get(),
        ]);
    }
}
