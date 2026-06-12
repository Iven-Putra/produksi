<div>
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight">Audit Trails Aktivitas</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">Log pencatatan seluruh aktivitas penting pengguna (login, tambah, edit, hapus, dan approval) untuk keperluan kepatuhan dan keamanan.</p>
    </div>

    <!-- AUDIT TRAIL LOGS -->
    <div class="glass-panel p-6 rounded-2xl">
        <!-- Search -->
        <div class="flex justify-between items-center gap-4 mb-6">
            <div class="relative w-full sm:w-80">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </span>
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="search"
                    class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-xl py-2.5 pl-10 pr-4 text-sm focus:outline-none transition-all placeholder:text-slate-400"
                    placeholder="Cari aktivitas, user, atau IP..."
                >
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/50 dark:border-slate-800/50 text-xs text-slate-400 uppercase font-semibold">
                        <th class="py-3 px-4">Waktu Kejadian</th>
                        <th class="py-3 px-4">Pengguna</th>
                        <th class="py-3 px-4">Aktivitas</th>
                        <th class="py-3 px-4 text-center">IP Address</th>
                        <th class="py-3 px-4 text-center">Detail Payload</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/30">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/10 transition-colors">
                            <td class="py-3 px-4 text-slate-500 text-xs font-medium">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-indigo-500 text-white text-[10px] font-bold flex items-center justify-center">
                                        {{ substr($log->user->name ?? 'G', 0, 1) }}
                                    </div>
                                    <span class="font-semibold">{{ $log->user->name ?? 'Guest/Sistem' }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4 font-semibold text-xs text-slate-700 dark:text-slate-300">{{ $log->aktivitas }}</td>
                            <td class="py-3 px-4 text-center font-mono text-xs text-slate-500">{{ $log->ip_address ?? '127.0.0.1' }}</td>
                            <td class="py-3 px-4 text-center">
                                @if($log->payload)
                                    <button 
                                        wire:click="showDetails({{ $log->id }})"
                                        class="px-2 py-1 rounded bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-500/15 transition-all text-[11px] font-bold"
                                    >
                                        Lihat Payload
                                    </button>
                                @else
                                    <span class="text-xs text-slate-400 font-medium">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400 flex-col gap-2">
                                <i data-lucide="info" class="w-8 h-8 opacity-40 mx-auto mb-2"></i>
                                <span>Tidak ada catatan log aktivitas yang ditemukan.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $logs->links() }}
        </div>
    </div>


    <!-- DETAIL PAYLOAD MODAL -->
    @if($detailModalOpen && $selectedPayload)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4 sm:p-6">
            <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity" wire:click="closeDetailModal"></div>
            
            <div class="relative w-full max-w-lg rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800/80 shadow-2xl p-6 overflow-hidden flex flex-col max-h-[80vh]">
                
                <!-- Header -->
                <div class="flex justify-between items-center pb-3 border-b border-slate-200/80 dark:border-slate-800/80 mb-4 flex-shrink-0">
                    <h3 class="text-base font-bold">Detail Perubahan Data</h3>
                    <button wire:click="closeDetailModal" class="p-1 rounded-lg hover:bg-slate-200/50 dark:hover:bg-slate-800/50 transition-colors">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <div class="text-xs text-indigo-500 font-bold mb-3 uppercase tracking-wider">{{ $selectedActivity }}</div>

                <!-- Scrollable JSON Payload -->
                <div class="flex-1 overflow-y-auto bg-slate-950 text-emerald-400 p-4 rounded-xl font-mono text-[11px] leading-relaxed shadow-inner">
                    <pre class="whitespace-pre-wrap">{{ json_encode($selectedPayload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}</pre>
                </div>

                <!-- Actions -->
                <div class="flex justify-end pt-4 border-t border-slate-200/80 dark:border-slate-800/80 mt-4 flex-shrink-0">
                    <button type="button" wire:click="closeDetailModal" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 font-bold">
                        Tutup
                    </button>
                </div>

            </div>
        </div>
    @endif

</div>
