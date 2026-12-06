<div>
    <x-page-heading title="Customer" subtitle="Data customer walk-in dan customer portal.">
        <x-slot:actions>
            <x-primary-button wire:click="create">Tambah Customer</x-primary-button>
        </x-slot:actions>
    </x-page-heading>

    <x-form-errors class="mb-4" />

    @if ($showForm)
        <div class="card mb-6">
            <div class="card-header">
                <h2 class="font-semibold text-slate-900">{{ $editingId ? 'Edit Customer' : 'Customer Baru' }}</h2>
                <button type="button" wire:click="resetForm" class="text-sm text-slate-500 hover:text-slate-800">Tutup</button>
            </div>
            <form wire:submit="save" class="card-body grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="customer-name" value="Nama" />
                    <x-text-input id="customer-name" wire:model="name" />
                    @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <x-input-label for="customer-phone" value="No. HP" />
                    <x-text-input id="customer-phone" wire:model="phone" />
                    @error('phone') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <x-input-label for="customer-email" value="Email" />
                    <x-text-input id="customer-email" type="email" wire:model="email" />
                </div>
                <div>
                    <x-input-label for="customer-ktp" value="Nomor KTP" />
                    <x-text-input id="customer-ktp" wire:model="ktpNumber" />
                </div>
                <div class="sm:col-span-2">
                    <x-input-label for="customer-address" value="Alamat" />
                    <textarea id="customer-address" rows="2" class="input" wire:model="address"></textarea>
                </div>
                <div class="sm:col-span-2">
                    <x-input-label for="customer-photo" value="Foto KTP" />
                    <input id="customer-photo" type="file" accept="image/*" wire:model="ktpPhoto" class="input file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-slate-700">
                    @error('ktpPhoto') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div class="flex items-end gap-2 sm:col-span-2">
                    <x-primary-button>Simpan</x-primary-button>
                    <x-secondary-button wire:click="resetForm">Batal</x-secondary-button>
                </div>
            </form>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h2 class="font-semibold text-slate-900">Daftar Customer</h2>
            <div class="w-full max-w-xs">
                <x-text-input wire:model.live.debounce.300ms="search" placeholder="Cari nama, HP, email, KTP..." />
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="table">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="th">Nama</th>
                        <th class="th">Kontak</th>
                        <th class="th">KTP</th>
                        <th class="th">Reservasi</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($customers as $customer)
                        <tr>
                            <td class="td">
                                <p class="font-medium text-slate-900">{{ $customer->name }}</p>
                                <p class="text-xs text-slate-500">{{ $customer->address ?? '-' }}</p>
                            </td>
                            <td class="td">
                                <p>{{ $customer->phone }}</p>
                                <p class="text-xs text-slate-500">{{ $customer->email ?? '-' }}</p>
                            </td>
                            <td class="td text-xs">
                                <p>{{ $customer->ktp_number ?? '-' }}</p>
                                @if ($customer->ktp_photo_path)
                                    <a href="{{ route('files.ktp', $customer) }}" target="_blank" class="font-semibold text-slate-700 underline">Lihat KTP</a>
                                @endif
                            </td>
                            <td class="td">{{ $customer->reservations_count }}</td>
                            <td class="td">
                                <div class="flex justify-end gap-2">
                                    <button type="button" wire:click="edit({{ $customer->id }})" class="btn btn-secondary btn-sm">Edit</button>
                                    <button type="button" wire:click="delete({{ $customer->id }})" wire:confirm="Hapus customer ini?" class="btn btn-danger btn-sm">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="td text-center text-slate-500">Belum ada customer.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $customers->links() }}</div>
    </div>
</div>
