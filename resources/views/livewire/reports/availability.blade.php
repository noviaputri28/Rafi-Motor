<div>
    <x-page-heading title="Laporan Ketersediaan" subtitle="Cek status ketersediaan unit kendaraan pada periode tertentu." />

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
            <div class="rounded-2xl border border-emerald-200/70 bg-emerald-50/70 p-4">
                <p class="stat-label text-emerald-700">Unit Tersedia</p>
                <p class="stat-value text-emerald-900">{{ $availableCount }} <span class="text-base font-semibold text-emerald-700/80">/ {{ $rows->count() }}</span></p>
            </div>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="card-header"><h2 class="font-bold text-slate-900">Ketersediaan Kendaraan</h2></div>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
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
                        <tr class="transition-colors hover:bg-slate-50/80">
                            <td class="td">
                                <p class="font-semibold text-slate-900">{{ $row['vehicle']->name }}</p>
                                <p class="text-xs text-slate-500"><span class="font-mono">{{ $row['vehicle']->plate_number }}</span> · {{ $row['vehicle']->brand }}</p>
                            </td>
                            <td class="td">{{ $row['vehicle']->category?->name ?? '-' }}</td>
                            <td class="td"><x-status-badge :status="$row['vehicle']->status" /></td>
                            <td class="td text-xs">
                                @forelse ($row['reservations'] as $item)
                                    <a href="{{ route('reservations.show', $item->reservation) }}" class="mb-1 inline-block rounded bg-slate-100 px-1.5 py-0.5 font-mono font-semibold text-indigo-700 hover:bg-indigo-50">{{ $item->reservation->reservation_number }}</a>
                                @empty
                                    <span class="text-slate-400">-</span>
                                @endforelse
                            </td>
                            <td class="td text-xs">
                                @forelse ($row['maintenances'] as $maintenance)
                                    <span class="mb-1 inline-block rounded bg-amber-50 px-1.5 py-0.5 font-mono font-semibold text-amber-800">{{ $maintenance->maintenance_number }}</span>
                                @empty
                                    <span class="text-slate-400">-</span>
                                @endforelse
                            </td>
                            <td class="td">
                                @if ($row['available'])
                                    <span class="badge bg-emerald-100 text-emerald-800">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current opacity-80" aria-hidden="true"></span>
                                        Tersedia
                                    </span>
                                @else
                                    <span class="badge bg-rose-100 text-rose-800">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current opacity-80" aria-hidden="true"></span>
                                        Tidak Tersedia
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="td py-10 text-center text-slate-500">Tidak ada kendaraan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
