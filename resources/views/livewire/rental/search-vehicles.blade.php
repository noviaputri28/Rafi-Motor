<div>
    <x-page-heading title="Cari Kendaraan" subtitle="Temukan armada yang tersedia dan hitung estimasi sewa secara real-time." />

    <div class="card mb-6 overflow-hidden">
        <div class="border-b border-slate-100 bg-slate-50/70 px-5 py-3">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Filter Ketersediaan &amp; Paket</p>
        </div>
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
                <x-input-label for="search-package" value="Paket Sewa" />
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
        <div class="alert-warning mb-5">{{ $error }}</div>
    @endif

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2.5 text-sm text-slate-600">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700 ring-1 ring-indigo-200/70">
                {{ $vehicles->count() }} kendaraan tersedia
            </span>
            @if ($days > 0)
                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                    Durasi {{ $days }} hari sewa
                </span>
            @endif
        </div>
    </div>

    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
        @forelse ($vehicles as $vehicle)
            <div class="card card-hover group flex flex-col overflow-hidden">
                <div class="relative aspect-video w-full overflow-hidden bg-slate-100">
                    @if ($vehicle->primaryGallery)
                        <img src="{{ $vehicle->primaryGallery->url() }}" alt="{{ $vehicle->name }}" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                    @else
                        <div class="flex h-full w-full flex-col items-center justify-center gap-1.5 bg-gradient-to-br from-slate-100 to-slate-200/70 text-slate-400">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                            <span class="text-xs font-medium">Belum ada foto</span>
                        </div>
                    @endif
                    <div class="absolute left-3 top-3">
                        <span class="rounded-lg bg-slate-950/75 px-2.5 py-1 text-[11px] font-semibold text-white backdrop-blur-xs">{{ $vehicle->category->name }}</span>
                    </div>
                    <div class="absolute right-3 top-3">
                        <x-status-badge :status="$vehicle->status" class="shadow-xs backdrop-blur-xs" />
                    </div>
                </div>

                <div class="card-body flex flex-1 flex-col justify-between">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">{{ $vehicle->name }}</h3>
                        <p class="mt-1 flex flex-wrap items-center gap-1.5 text-xs text-slate-500">
                            <span>{{ $vehicle->brand }}</span>
                            <span>·</span>
                            <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono font-semibold text-slate-700">{{ $vehicle->plate_number }}</span>
                        </p>
                    </div>

                    <div class="mt-4">
                        <div class="grid grid-cols-2 gap-3 rounded-xl border border-slate-100 bg-slate-50/80 p-3">
                            <div>
                                <p class="text-[11px] font-medium text-slate-500">Tarif Harian</p>
                                <p class="mt-0.5 text-sm font-extrabold text-slate-900"><x-money :amount="$vehicle->daily_rate" /></p>
                            </div>
                            <div class="text-right">
                                <p class="text-[11px] font-medium text-slate-500">Estimasi {{ $days }} hari</p>
                                <p class="mt-0.5 text-sm font-extrabold text-indigo-600">
                                    @if (isset($estimates[$vehicle->id]) && $estimates[$vehicle->id] !== null)
                                        <x-money :amount="$estimates[$vehicle->id]" />
                                    @else
                                        -
                                    @endif
                                </p>
                            </div>
                        </div>

                        <button type="button" wire:click="selectVehicle({{ $vehicle->id }})" class="btn btn-primary mt-4 w-full">
                            <span>Pilih &amp; Booking</span>
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="sm:col-span-2 xl:col-span-3">
                <x-empty-state message="Tidak ada kendaraan yang tersedia pada filter tersebut." />
            </div>
        @endforelse
    </div>
</div>
