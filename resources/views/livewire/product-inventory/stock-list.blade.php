<div>
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight">Stok Produk Roti Jadi</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">Monitoring sisa stok roti di etalase/gudang jadi, pelacakan nomor batch, dan pemantauan masa kedaluwarsa.</p>
    </div>

    <!-- INVENTORY TABLE -->
    <div class="glass-panel p-6 rounded-2xl">
        <!-- Filters & Search -->
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">
            <div class="relative w-full sm:w-80">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </span>
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="search"
                    class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-xl py-2.5 pl-10 pr-4 text-sm focus:outline-none transition-all placeholder:text-slate-400"
                    placeholder="Cari produk / nomor batch..."
                >
            </div>

            <select wire:model.live="filterStatus" class="w-full sm:w-48 bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-xl py-2.5 px-3 text-sm focus:outline-none">
                <option value="">Semua Status Stok</option>
                <option value="aktif">Aktif (Ready Jual)</option>
                <option value="near_expired">Dekat Expired (&le; 24 jam)</option>
                <option value="expired">Kedaluwarsa (Expired)</option>
                <option value="habis">Habis Terjual</option>
            </select>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/50 dark:border-slate-800/50 text-xs text-slate-400 uppercase font-semibold">
                        <th class="py-3 px-4">Batch Number</th>
                        <th class="py-3 px-4">Roti Jadi</th>
                        <th class="py-3 px-4 text-center">Tgl Produksi</th>
                        <th class="py-3 px-4 text-center">Expired Date</th>
                        <th class="py-3 px-4 text-right">Stok Awal</th>
                        <th class="py-3 px-4 text-right">Sisa Stok</th>
                        <th class="py-3 px-4 text-center">Status Batch</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/30">
                    @forelse($inventories as $inv)
                        @php
                            $today = \Carbon\Carbon::today();
                            $expDate = \Carbon\Carbon::parse($inv->expired_date);
                            $isExpired = $expDate->isPast();
                            $isNearExpired = !$isExpired && $expDate->diffInDays($today) <= 1;
                            $isOutOfStock = $inv->stok <= 0;
                        @endphp
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/10 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-slate-400 text-xs flex items-center gap-1.5">
                                <i data-lucide="tag" class="w-3.5 h-3.5"></i>
                                {{ $inv->batch_number }}
                            </td>
                            <td class="py-3 px-4 font-semibold">{{ $inv->product->nama_produk }}</td>
                            <td class="py-3 px-4 text-center text-slate-500 text-xs font-medium">{{ \Carbon\Carbon::parse($inv->tanggal_produksi)->format('d M Y') }}</td>
                            <td class="py-3 px-4 text-center text-slate-500 text-xs font-medium {{ $isExpired ? 'text-rose-500 font-bold' : '' }}">
                                {{ $expDate->format('d M Y') }}
                            </td>
                            <td class="py-3 px-4 text-right font-medium text-slate-400">{{ number_format($inv->stok_awal, 0, ',', '.') }} Pcs</td>
                            <td class="py-3 px-4 text-right font-black {{ $isOutOfStock ? 'text-slate-400' : 'text-slate-700 dark:text-slate-300' }}">
                                {{ number_format($inv->stok, 0, ',', '.') }} Pcs
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($isOutOfStock)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200/20">
                                        Habis
                                    </span>
                                @elseif($isExpired)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-600 border border-rose-500/10">
                                        <i data-lucide="x-circle" class="w-3 h-3"></i> Expired
                                    </span>
                                @elseif($isNearExpired)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-600 border border-amber-500/10">
                                        <i data-lucide="alert-circle" class="w-3 h-3"></i> Dekat Expired
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-500/10">
                                        <i data-lucide="check-circle" class="w-3 h-3"></i> Aktif (Ready)
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400 flex-col gap-2">
                                <i data-lucide="info" class="w-8 h-8 opacity-40 mx-auto mb-2"></i>
                                <span>Tidak ada stok produk jadi yang ditemukan.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $inventories->links() }}
        </div>
    </div>

</div>
