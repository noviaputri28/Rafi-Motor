<div>
    <x-page-heading title="Activity Log" subtitle="Jejak audit aktivitas pengguna dan transaksi." />

    <div class="card">
        <div class="card-header">
            <h2 class="font-semibold text-slate-900">Riwayat Aktivitas</h2>
            <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
                <x-text-input wire:model.live.debounce.300ms="search" placeholder="Cari deskripsi..." class="sm:w-64" />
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
                <thead class="bg-slate-50">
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
                        <tr>
                            <td class="td whitespace-nowrap text-xs">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                            <td class="td">{{ $log->user?->name ?? 'Sistem' }}</td>
                            <td class="td"><span class="badge bg-slate-100 font-mono text-[11px] text-slate-700">{{ $log->action }}</span></td>
                            <td class="td">{{ $log->description }}</td>
                            <td class="td font-mono text-xs">{{ $log->ip_address ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="td text-center text-slate-500">Belum ada aktivitas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-3">{{ $logs->links() }}</div>
    </div>
</div>
