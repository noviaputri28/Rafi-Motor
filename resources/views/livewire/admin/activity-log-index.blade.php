<div>
    <x-page-heading title="Activity Log" subtitle="Jejak audit aktivitas pengguna dan perubahan transaksi." />

    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="font-bold text-slate-900">Riwayat Aktivitas</h2>
            <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <div class="relative sm:w-64">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                    <x-text-input wire:model.live.debounce.300ms="search" placeholder="Cari deskripsi…" class="pl-9" />
                </div>
                <x-select-input wire:model.live="action" class="sm:w-48">
                    <option value="">Semua aksi</option>
                    @foreach ($actions as $actionOption)
                        <option value="{{ $actionOption }}">{{ $actionOption }}</option>
                    @endforeach
                </x-select-input>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr>
                        <th class="th">Waktu</th>
                        <th class="th">Pengguna</th>
                        <th class="th">Aksi</th>
                        <th class="th">Deskripsi</th>
                        <th class="th">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($logs as $log)
                        <tr class="transition-colors hover:bg-slate-50/80">
                            <td class="td whitespace-nowrap font-mono text-xs text-slate-500">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                            <td class="td font-medium text-slate-900">{{ $log->user?->name ?? 'Sistem' }}</td>
                            <td class="td"><span class="badge bg-indigo-50 font-mono text-[11px] text-indigo-700">{{ $log->action }}</span></td>
                            <td class="td text-slate-700">{{ $log->description }}</td>
                            <td class="td font-mono text-xs text-slate-500">{{ $log->ip_address ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="td py-10 text-center text-slate-500">Belum ada aktivitas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $logs->links() }}</div>
    </div>
</div>
