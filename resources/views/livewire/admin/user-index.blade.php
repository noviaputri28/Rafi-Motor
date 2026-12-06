<div>
    <x-page-heading title="Pengguna Internal" subtitle="Kelola akun admin dan staf operasional Rafi Motor.">
        <x-slot:actions>
            <x-primary-button wire:click="create">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Tambah Pengguna</span>
            </x-primary-button>
        </x-slot:actions>
    </x-page-heading>

    <x-form-errors class="mb-5" />

    @if ($showForm)
        <div class="card mb-6 overflow-hidden">
            <div class="card-header bg-slate-50/70">
                <h2 class="font-bold text-slate-900">{{ $editingId ? 'Edit Pengguna' : 'Pengguna Baru' }}</h2>
                <button type="button" wire:click="resetForm" class="btn btn-secondary btn-sm">Tutup</button>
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
                <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-slate-700 select-none">
                    <input type="checkbox" wire:model="isActive" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    <span>Akun aktif</span>
                </label>
                <div class="flex items-end gap-2.5">
                    <x-primary-button>Simpan</x-primary-button>
                    <x-secondary-button wire:click="resetForm">Batal</x-secondary-button>
                </div>
            </form>
        </div>
    @endif

    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="font-bold text-slate-900">Daftar Pengguna</h2>
            <div class="relative w-full max-w-xs">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                <x-text-input wire:model.live.debounce.300ms="search" placeholder="Cari nama, username, email…" class="pl-9" />
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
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
                        <tr class="transition-colors hover:bg-slate-50/80">
                            <td class="td font-semibold text-slate-900">{{ $user->name }}</td>
                            <td class="td font-mono text-xs text-slate-600">{{ $user->username }}</td>
                            <td class="td text-slate-600">{{ $user->email }}</td>
                            <td class="td"><span class="badge bg-slate-100 text-slate-700">{{ $user->role?->name }}</span></td>
                            <td class="td">
                                <span class="badge {{ $user->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-80" aria-hidden="true"></span>
                                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="td">
                                <div class="flex justify-end gap-1.5">
                                    <button type="button" wire:click="edit({{ $user->id }})" class="btn btn-secondary btn-sm">Edit</button>
                                    <button type="button" wire:click="toggleActive({{ $user->id }})" class="btn btn-secondary btn-sm">
                                        {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="td py-10 text-center text-slate-500">Belum ada pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $users->links() }}</div>
    </div>
</div>
