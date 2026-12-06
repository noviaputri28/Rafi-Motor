<div>
    <x-page-heading title="Pengguna Internal" subtitle="Kelola akun admin dan staf operasional.">
        <x-slot:actions>
            <x-primary-button wire:click="create">Tambah Pengguna</x-primary-button>
        </x-slot:actions>
    </x-page-heading>

    <x-form-errors class="mb-4" />

    @if ($showForm)
        <div class="card mb-6">
            <div class="card-header">
                <h2 class="font-semibold text-slate-900">{{ $editingId ? 'Edit Pengguna' : 'Pengguna Baru' }}</h2>
                <button type="button" wire:click="resetForm" class="text-sm text-slate-500 hover:text-slate-800">Tutup</button>
            </div>
            <form wire:submit="save" class="card-body grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="user-name" value="Nama" />
                    <x-text-input id="user-name" wire:model="name" />
                    @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <x-input-label for="user-username" value="Username" />
                    <x-text-input id="user-username" wire:model="username" />
                    @error('username') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <x-input-label for="user-email" value="Email" />
                    <x-text-input id="user-email" type="email" wire:model="email" />
                    @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <x-input-label for="user-phone" value="No. HP" />
                    <x-text-input id="user-phone" wire:model="phone" />
                </div>
                <div>
                    <x-input-label for="user-role" value="Peran" />
                    <x-select-input id="user-role" wire:model="roleId">
                        <option value="">Pilih peran</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </x-select-input>
                    @error('roleId') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <x-input-label for="user-password" value="Password {{ $editingId ? '(kosongkan jika tidak diubah)' : '' }}" />
                    <x-text-input id="user-password" type="password" wire:model="password" />
                    @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" wire:model="isActive" class="rounded border-slate-300 text-slate-900 focus:ring-slate-400">
                    Akun aktif
                </label>
                <div class="flex items-end gap-2">
                    <x-primary-button>Simpan</x-primary-button>
                    <x-secondary-button wire:click="resetForm">Batal</x-secondary-button>
                </div>
            </form>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h2 class="font-semibold text-slate-900">Daftar Pengguna</h2>
            <div class="w-full max-w-xs">
                <x-text-input wire:model.live.debounce.300ms="search" placeholder="Cari nama, username, email..." />
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="table">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="th">Nama</th>
                        <th class="th">Username</th>
                        <th class="th">Email</th>
                        <th class="th">Peran</th>
                        <th class="th">Status</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($users as $user)
                        <tr>
                            <td class="td font-medium text-slate-900">{{ $user->name }}</td>
                            <td class="td font-mono text-xs">{{ $user->username }}</td>
                            <td class="td">{{ $user->email }}</td>
                            <td class="td">{{ $user->role?->name }}</td>
                            <td class="td">
                                <span class="badge {{ $user->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="td">
                                <div class="flex justify-end gap-2">
                                    <button type="button" wire:click="edit({{ $user->id }})" class="btn btn-secondary btn-sm">Edit</button>
                                    <button type="button" wire:click="toggleActive({{ $user->id }})" class="btn btn-secondary btn-sm">
                                        {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="td text-center text-slate-500">Belum ada pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $users->links() }}</div>
    </div>
</div>
