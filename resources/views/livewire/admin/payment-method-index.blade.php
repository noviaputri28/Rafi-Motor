<div>
    <x-page-heading title="Metode Pembayaran" subtitle="Kelola rekening transfer dan pembayaran tunai.">
        <x-slot:actions>
            <x-primary-button wire:click="create">Tambah Metode</x-primary-button>
        </x-slot:actions>
    </x-page-heading>

    <x-form-errors class="mb-4" />

    @if ($showForm)
        <div class="card mb-6">
            <div class="card-header">
                <h2 class="font-semibold text-slate-900">{{ $editingId ? 'Edit Metode' : 'Metode Baru' }}</h2>
                <button type="button" wire:click="resetForm" class="text-sm text-slate-500 hover:text-slate-800">Tutup</button>
            </div>
            <form wire:submit="save" class="card-body grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="method-type" value="Tipe" />
                    <x-select-input id="method-type" wire:model.live="type">
                        @foreach ($types as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </x-select-input>
                </div>
                @if ($type === 'transfer')
                    <div>
                        <x-input-label for="method-bank" value="Nama Bank" />
                        <x-text-input id="method-bank" wire:model="bankName" placeholder="BCA" />
                        @error('bankName') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <x-input-label for="method-account" value="Nomor Rekening" />
                        <x-text-input id="method-account" wire:model="accountNumber" />
                        @error('accountNumber') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                @endif
                <div>
                    <x-input-label for="method-name" value="Atas Nama" />
                    <x-text-input id="method-name" wire:model="accountName" />
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" wire:model="isActive" class="rounded border-slate-300 text-slate-900 focus:ring-slate-400">
                    Aktif
                </label>
                <div class="flex items-end gap-2 sm:col-span-2">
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
                    <th class="th">Tipe</th>
                    <th class="th">Bank</th>
                    <th class="th">Nomor</th>
                    <th class="th">Atas Nama</th>
                    <th class="th">Status</th>
                    <th class="th text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white">
                @forelse ($methods as $method)
                    <tr>
                        <td class="td">{{ $method->type->label() }}</td>
                        <td class="td">{{ $method->bank_name ?? '-' }}</td>
                        <td class="td font-mono text-xs">{{ $method->account_number ?? '-' }}</td>
                        <td class="td">{{ $method->account_name ?? '-' }}</td>
                        <td class="td">
                            <span class="badge {{ $method->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                {{ $method->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="td">
                            <div class="flex justify-end gap-2">
                                <button type="button" wire:click="edit({{ $method->id }})" class="btn btn-secondary btn-sm">Edit</button>
                                <button type="button" wire:click="toggleActive({{ $method->id }})" class="btn btn-secondary btn-sm">
                                    {{ $method->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="td text-center text-slate-500">Belum ada metode pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
