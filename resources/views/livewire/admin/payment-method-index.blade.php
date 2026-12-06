<div>
    <x-page-heading title="Metode Pembayaran" subtitle="Kelola rekening transfer dan opsi pembayaran tunai.">
        <x-slot:actions>
            <x-primary-button wire:click="create">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Tambah Metode</span>
            </x-primary-button>
        </x-slot:actions>
    </x-page-heading>

    <x-form-errors class="mb-5" />

    @if ($showForm)
        <div class="card mb-6 overflow-hidden">
            <div class="card-header bg-slate-50/70">
                <h2 class="font-bold text-slate-900">{{ $editingId ? 'Edit Metode' : 'Metode Baru' }}</h2>
                <button type="button" wire:click="resetForm" class="btn btn-secondary btn-sm">Tutup</button>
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
                <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-slate-700 select-none">
                    <input type="checkbox" wire:model="isActive" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    <span>Aktif</span>
                </label>
                <div class="flex items-end gap-2.5 sm:col-span-2">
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
                        <tr class="transition-colors hover:bg-slate-50/80">
                            <td class="td font-medium text-slate-900">{{ $method->type->label() }}</td>
                            <td class="td">{{ $method->bank_name ?? '-' }}</td>
                            <td class="td font-mono text-xs text-slate-700">{{ $method->account_number ?? '-' }}</td>
                            <td class="td">{{ $method->account_name ?? '-' }}</td>
                            <td class="td">
                                <span class="badge {{ $method->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-80" aria-hidden="true"></span>
                                    {{ $method->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="td">
                                <div class="flex justify-end gap-1.5">
                                    <button type="button" wire:click="edit({{ $method->id }})" class="btn btn-secondary btn-sm">Edit</button>
                                    <button type="button" wire:click="toggleActive({{ $method->id }})" class="btn btn-secondary btn-sm">
                                        {{ $method->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="td py-10 text-center text-slate-500">Belum ada metode pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
