<div>
    <x-page-heading title="Kategori Kendaraan" subtitle="Kelompokkan kendaraan berdasarkan jenis.">
        <x-slot:actions>
            <x-primary-button wire:click="create">Tambah Kategori</x-primary-button>
        </x-slot:actions>
    </x-page-heading>

    <x-form-errors class="mb-4" />

    @if ($showForm)
        <div class="card mb-6">
            <div class="card-header">
                <h2 class="font-semibold text-slate-900">{{ $editingId ? 'Edit Kategori' : 'Kategori Baru' }}</h2>
                <button type="button" wire:click="resetForm" class="text-sm text-slate-500 hover:text-slate-800">Tutup</button>
            </div>
            <form wire:submit="save" class="card-body grid gap-4 sm:grid-cols-3">
                <div>
                    <x-input-label for="category-code" value="Kode" />
                    <x-text-input id="category-code" wire:model="code" placeholder="MOB" />
                    @error('code') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <x-input-label for="category-name" value="Nama" />
                    <x-text-input id="category-name" wire:model="name" placeholder="Mobil" />
                    @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <x-input-label for="category-description" value="Deskripsi" />
                    <x-text-input id="category-description" wire:model="description" />
                </div>
                <div class="flex items-end gap-2 sm:col-span-3">
                    <x-primary-button>Simpan</x-primary-button>
                    <x-secondary-button wire:click="resetForm">Batal</x-secondary-button>
                </div>
            </form>
        </div>
    @endif

    <div class="card overflow-x-auto">
        <table class="table">
            <thead class="bg-slate-50">
                <tr>
                    <th class="th">Kode</th>
                    <th class="th">Nama</th>
                    <th class="th">Deskripsi</th>
                    <th class="th">Jumlah Kendaraan</th>
                    <th class="th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse ($categories as $category)
                    <tr>
                        <td class="td font-mono text-xs font-semibold">{{ $category->code }}</td>
                        <td class="td font-medium text-slate-900">{{ $category->name }}</td>
                        <td class="td">{{ $category->description ?? '-' }}</td>
                        <td class="td">{{ $category->vehicles_count }}</td>
                        <td class="td">
                            <div class="flex justify-end gap-2">
                                <button type="button" wire:click="edit({{ $category->id }})" class="btn btn-secondary btn-sm">Edit</button>
                                <button type="button" wire:click="delete({{ $category->id }})" wire:confirm="Hapus kategori ini?" class="btn btn-danger btn-sm">Hapus</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="td text-center text-slate-500">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
