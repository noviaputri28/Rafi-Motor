<div>
    <x-page-heading title="Customer" subtitle="Data customer walk-in dan akun customer portal.">
        <x-slot:actions>
            <x-primary-button wire:click="create">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                <span>Tambah Customer</span>
            </x-primary-button>
        </x-slot:actions>
    </x-page-heading>

    <x-form-errors class="mb-5" />

    @if ($showForm)
        <div class="card mb-6 overflow-hidden">
            <div class="card-header bg-slate-50/70">
                <h2 class="font-bold text-slate-900">{{ $editingId ? 'Edit Customer' : 'Customer Baru' }}</h2>
                <button type="button" wire:click="resetForm" class="btn btn-secondary btn-sm">Tutup</button>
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
                    <input id="customer-photo" type="file" accept="image/*" wire:model="ktpPhoto" class="input py-1.5 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
                    @error('ktpPhoto') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div class="flex items-end gap-2.5 sm:col-span-2">
                    <x-primary-button>Simpan</x-primary-button>
                    <x-secondary-button wire:click="resetForm">Batal</x-secondary-button>
                </div>
            </form>
        </div>
    @endif

    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="font-bold text-slate-900">Daftar Customer</h2>
            <div class="relative w-full max-w-xs">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                <x-text-input wire:model.live.debounce.300ms="search" placeholder="Cari nama, HP, email, KTP…" class="pl-9" />
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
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
                        <tr class="transition-colors hover:bg-slate-50/80">
                            <td class="td">
                                <p class="font-semibold text-slate-900">{{ $customer->name }}</p>
                                <p class="text-xs text-slate-500">{{ $customer->address ?? '-' }}</p>
                            </td>
                            <td class="td">
                                <p class="font-medium text-slate-800">{{ $customer->phone }}</p>
                                <p class="text-xs text-slate-500">{{ $customer->email ?? '-' }}</p>
                            </td>
                            <td class="td text-xs">
                                <p class="font-mono text-slate-700">{{ $customer->ktp_number ?? '-' }}</p>
                                @if ($customer->ktp_photo_path)
                                    <a href="{{ route('files.ktp', $customer) }}" target="_blank" class="mt-0.5 inline-block font-semibold text-indigo-600 underline">Lihat KTP</a>
                                @endif
                            </td>
                            <td class="td"><span class="rounded-md bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-700 tabular-nums">{{ $customer->reservations_count }}</span></td>
                            <td class="td">
                                <div class="flex justify-end gap-1.5">
                                    <button type="button" wire:click="edit({{ $customer->id }})" class="btn btn-secondary btn-sm">Edit</button>
                                    <button type="button" wire:click="delete({{ $customer->id }})" wire:confirm="Hapus customer ini?" class="btn btn-danger btn-sm">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="td py-10 text-center text-slate-500">Belum ada customer.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $customers->links() }}</div>
    </div>
</div>
