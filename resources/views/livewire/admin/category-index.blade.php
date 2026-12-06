<div>
    <x-page-heading title="Kategori Kendaraan" subtitle="Kelompokkan armada kendaraan berdasarkan jenisnya.">
        <x-slot:actions>
            <x-primary-button wire:click="create">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Tambah Kategori</span>
            </x-primary-button>
        </x-slot:actions>
    </x-page-heading>

    <x-form-errors class="mb-5" />

    @if ($showForm)
        <div class="card mb-6 overflow-hidden">
            <div class="card-header bg-slate-50/70">
                <h2 class="font-bold text-slate-900">{{ $editingId ? 'Edit Kategori' : 'Kategori Baru' }}</h2>
                <button type="button" wire:click="resetForm" class="btn btn-secondary btn-sm">Tutup</button>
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
                <div class="flex items-end gap-2.5 sm:col-span-3">
                    <x-primary-button>Simpan</x-primary-button>
                    <x-secondary-button wire:click="resetForm">Batal</x-secondary-button>
                </div>
            </form>
        </div>
    @endif

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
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
                        <tr class="transition-colors hover:bg-slate-50/80">
                            <td class="td"><span class="rounded-md bg-slate-100 px-2 py-0.5 font-mono text-xs font-bold text-slate-800">{{ $category->code }}</span></td>
                            <td class="td font-semibold text-slate-900">{{ $category->name }}</td>
                            <td class="td text-slate-600">{{ $category->description ?? '-' }}</td>
                            <td class="td"><span class="rounded-md bg-indigo-50 px-2 py-0.5 text-xs font-bold text-indigo-700 tabular-nums">{{ $category->vehicles_count }}</span></td>
                            <td class="td">
                                <div class="flex justify-end gap-1.5">
                                    <button type="button" wire:click="edit({{ $category->id }})" class="btn btn-secondary btn-sm">Edit</button>
                                    <button type="button" wire:click="delete({{ $category->id }})" wire:confirm="Hapus kategori ini?" class="btn btn-danger btn-sm">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="td py-10 text-center text-slate-500">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
