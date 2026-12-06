<div>
    <x-page-heading title="Laporan Ketersediaan" subtitle="Cek ketersediaan kendaraan pada periode tertentu." />

    <div class="card mb-6">
        <div class="card-body grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <x-input-label for="availability-start" value="Tanggal Mulai" />
                <x-text-input id="availability-start" type="date" wire:model.live="start" />
            </div>
            <div>
                <x-input-label for="availability-end" value="Tanggal Selesai" />
                <x-text-input id="availability-end" type="date" wire:model.live="end" />
            </div>
            <div>
                <x-input-label for="availability-category" value="Kategori" />
                <x-select-input id="availability-category" wire:model.live="categoryId">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </x-select-input>
            </div>
            <div class="card bg-slate-50 p-4">
                <p class="stat-label">Tersedia</p>
                <p class="stat-value">{{ $availableCount }} / {{ $rows->count() }}</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h2 class="font-semibold text-slate-900">Ketersediaan Kendaraan</h2></div>
        <div class="overflow-x-auto">
            <table class="table">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="th">Kendaraan</th>
                        <th class="th">Kategori</th>
                        <th class="th">Status Unit</th>
                        <th class="th">Reservasi Bentrok</th>
                        <th class="th">Maintenance Bentrok</th>
                        <th class="th">Ketersediaan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($rows as $row)
                        <tr>
                            <td class="td">
                                <p class="font-semibold text-slate-900">{{ $row['vehicle']->name }}</p>
                                <p class="text-xs text-slate-500">{{ $row['vehicle']->plate_number }} · {{ $row['vehicle']->brand }}</p>
                            </td>
                            <td class="td">{{ $row['vehicle']->category?->name ?? '-' }}</td>
                            <td class="td"><x-status-badge :status="$row['vehicle']->status" /></td>
                            <td class="td text-xs">
                                @forelse ($row['reservations'] as $item)
                                    <a href="{{ route('reservations.show', $item->reservation) }}" class="block text-slate-700 underline">{{ $item->reservation->reservation_number }}</a>
                                @empty
                                    <span class="text-slate-400">-</span>
                                @endforelse
                            </td>
                            <td class="td text-xs">
                                @forelse ($row['maintenances'] as $maintenance)
                                    <span class="block text-slate-700">{{ $maintenance->maintenance_number }}</span>
                                @empty
                                    <span class="text-slate-400">-</span>
                                @endforelse
                            </td>
                            <td class="td">
                                @if ($row['available'])
                                    <span class="badge bg-emerald-100 text-emerald-800">Tersedia</span>
                                @else
                                    <span class="badge bg-rose-100 text-rose-800">Tidak Tersedia</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="td text-center text-slate-500">Tidak ada kendaraan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
