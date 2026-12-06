<div>
    <x-page-heading title="Cari Kendaraan" subtitle="Temukan unit yang tersedia pada periode yang dipilih." />

    <div class="card mb-6">
        <form wire:submit="search" class="card-body grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <div>
                <x-input-label for="search-start" value="Tanggal Mulai" />
                <x-text-input id="search-start" type="date" wire:model.live="startDate" />
            </div>
            <div>
                <x-input-label for="search-end" value="Tanggal Selesai" />
                <x-text-input id="search-end" type="date" wire:model.live="endDate" />
            </div>
            <div>
                <x-input-label for="search-category" value="Kategori" />
                <x-select-input id="search-category" wire:model.live="categoryId">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </x-select-input>
            </div>
            <div>
                <x-input-label for="search-package" value="Paket" />
                <x-select-input id="search-package" wire:model.live="packageId">
                    <option value="">Tanpa paket</option>
                    @foreach ($packages as $package)
                        <option value="{{ $package->id }}">{{ $package->label() }}</option>
                    @endforeach
                </x-select-input>
            </div>
            <div>
                <x-input-label for="search-budget" value="Maks. Budget / Unit" />
                <x-text-input id="search-budget" type="number" min="0" wire:model.live.debounce.500ms="budget" placeholder="Tanpa batas" />
            </div>
        </form>
    </div>

    @if ($error)
        <div class="alert-warning mb-4">{{ $error }}</div>
    @endif

    <div class="mb-4 flex flex-wrap items-center gap-3 text-sm text-slate-600">
        <span class="font-semibold text-slate-900">{{ $vehicles->count() }} kendaraan tersedia</span>
        @if ($days > 0)
            <span>· {{ $days }} hari sewa</span>
        @endif
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @forelse ($vehicles as $vehicle)
            <div class="card overflow-hidden">
                @if ($vehicle->primaryGallery)
                    <img src="{{ $vehicle->primaryGallery->url() }}" alt="{{ $vehicle->name }}" class="h-40 w-full object-cover">
                @else
                    <div class="flex h-40 w-full items-center justify-center bg-slate-100 text-sm text-slate-400">Belum ada foto</div>
                @endif
                <div class="card-body">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="font-semibold text-slate-900">{{ $vehicle->name }}</p>
                            <p class="text-xs text-slate-500">{{ $vehicle->brand }} · {{ $vehicle->plate_number }} · {{ $vehicle->category->name }}</p>
                        </div>
                        <x-status-badge :status="$vehicle->status" />
                    </div>
                    <div class="mt-3 flex items-end justify-between">
                        <div>
                            <p class="text-xs text-slate-500">Tarif harian</p>
                            <p class="font-bold text-slate-900"><x-money :amount="$vehicle->daily_rate" /></p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-slate-500">Estimasi {{ $days }} hari</p>
                            <p class="font-semibold text-slate-900">
                                @if (isset($estimates[$vehicle->id]) && $estimates[$vehicle->id] !== null)
                                    <x-money :amount="$estimates[$vehicle->id]" />
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>
                    <button type="button" wire:click="selectVehicle({{ $vehicle->id }})" class="btn btn-primary mt-4 w-full">Pilih & Booking</button>
                </div>
            </div>
        @empty
            <div class="sm:col-span-2 xl:col-span-3">
                <x-empty-state message="Tidak ada kendaraan yang tersedia pada filter tersebut." />
            </div>
        @endforelse
    </div>
</div>
