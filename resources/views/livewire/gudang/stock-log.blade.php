<div>
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Kartu Stok & Penyesuaian</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Catatan mutasi keluar masuk bahan baku gudang secara terperinci.</p>
        </div>
        <button 
            wire:click="openAdjustmentModal"
            class="w-full md:w-auto bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-2.5 px-4 rounded-xl shadow-md text-sm flex items-center justify-center gap-2 group"
        >
            <i data-lucide="plus" class="w-4 h-4 transition-transform group-hover:rotate-90"></i>
            Penyesuaian Manual
        </button>
    </div>

    <!-- FILTERS & LEDGER TABLE -->
    <div class="glass-panel p-6 rounded-2xl">
        <!-- Filter Controls -->
        <div class="flex flex-col sm:flex-row gap-4 mb-6">
            <!-- Filter Material -->
            <div class="w-full sm:w-64">
                <label class="block text-xs font-semibold text-slate-400 mb-1.5">FILTER BAHAN BAKU</label>
                <select wire:model.live="filterMaterial" class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-xl py-2.5 px-3 text-sm focus:outline-none">
                    <option value="">Semua Bahan Baku</option>
                    @foreach($rawMaterials as $mat)
                        <option value="{{ $mat->id }}">{{ $mat->nama_bahan }}</option>
                    @endforeach
                </select>
            </div>
            
            <!-- Filter Type -->
            <div class="w-full sm:w-48">
                <label class="block text-xs font-semibold text-slate-400 mb-1.5">FILTER TIPE MUTASI</label>
                <select wire:model.live="filterType" class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-xl py-2.5 px-3 text-sm focus:outline-none">
                    <option value="">Semua Tipe</option>
                    <option value="masuk">Stok Masuk</option>
                    <option value="keluar">Stok Keluar</option>
                    <option value="penyesuaian">Penyesuaian</option>
                    <option value="mutasi">Mutasi</option>
                </select>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/50 dark:border-slate-800/50 text-xs text-slate-400 uppercase font-semibold">
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3 px-4">Bahan Baku</th>
                        <th class="py-3 px-4 text-center">Tipe</th>
                        <th class="py-3 px-4 text-right">Jumlah</th>
                        <th class="py-3 px-4">Referensi Transaksi</th>
                        <th class="py-3 px-4">Catatan / Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/30">
                    @forelse($stockLogs as $log)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/10 transition-colors">
                            <td class="py-3 px-4 text-slate-500 text-xs font-medium">{{ $log->created_at->format('d M Y H:i') }}</td>
                            <td class="py-3 px-4 font-semibold">{{ $log->rawMaterial->nama_bahan }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold capitalize border
                                    {{ $log->tipe === 'masuk' ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 border-emerald-500/10' : '' }}
                                    {{ $log->tipe === 'keluar' ? 'bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 border-rose-500/10' : '' }}
                                    {{ $log->tipe === 'penyesuaian' ? 'bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 border-amber-500/10' : '' }}
                                    {{ $log->tipe === 'mutasi' ? 'bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 border-indigo-500/10' : '' }}
                                ">
                                    {{ $log->tipe }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right font-bold 
                                {{ $log->tipe === 'masuk' ? 'text-emerald-600' : '' }}
                                {{ $log->tipe === 'keluar' ? 'text-rose-500' : '' }}
                            ">
                                {{ $log->tipe === 'keluar' ? '-' : '+' }}{{ number_format($log->jumlah, 2, ',', '.') }} {{ $log->rawMaterial->satuan }}
                            </td>
                            <td class="py-3 px-4 font-mono text-slate-400 text-xs">
                                @if($log->reference_type)
                                    {{ class_basename($log->reference_type) }} #{{ $log->reference_id }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-400 text-xs truncate max-w-xs" title="{{ $log->keterangan }}">
                                {{ $log->keterangan ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400 flex-col gap-2">
                                <i data-lucide="info" class="w-8 h-8 opacity-40 mx-auto mb-2"></i>
                                <span>Tidak ada catatan mutasi stok yang ditemukan.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $stockLogs->links() }}
        </div>
    </div>


    <!-- MANUAL ADJUSTMENT MODAL -->
    @if($adjustmentModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4 sm:p-6">
            <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity" wire:click="$set('adjustmentModalOpen', false)"></div>
            <div class="relative w-full max-w-md rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800/80 shadow-2xl p-6 overflow-hidden">
                <h3 class="text-lg font-bold mb-4">Mutasi Stok Manual</h3>
                <form wire:submit.prevent="saveAdjustment" class="space-y-4 text-sm">
                    
                    <!-- Material select -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">BAHAN BAKU</label>
                        <select wire:model="raw_material_id" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2.5 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 text-sm">
                            @foreach($rawMaterials as $mat)
                                <option value="{{ $mat->id }}">{{ $mat->nama_bahan }} ({{ number_format($mat->stok_sekarang, 2, ',', '.') }} {{ $mat->satuan }} tersedia)</option>
                            @endforeach
                        </select>
                        @error('raw_material_id') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Type -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">TIPE MUTASI</label>
                            <select wire:model="tipe" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2.5 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 text-sm">
                                <option value="masuk">Masuk (Penambahan)</option>
                                <option value="keluar">Keluar (Pengurangan)</option>
                            </select>
                            @error('tipe') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Quantity -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">JUMLAH MUTASI</label>
                            <input type="number" step="0.001" wire:model="jumlah" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2.5 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 text-sm" placeholder="1000" required>
                            @error('jumlah') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">CATATAN / KETERANGAN</label>
                        <textarea wire:model="keterangan" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 h-20" placeholder="Contoh: Koreksi selisih timbangan, retur supplier, dll..." required></textarea>
                        @error('keterangan') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end gap-2 pt-4">
                        <button type="button" wire:click="$set('adjustmentModalOpen', false)" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 font-bold">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

</div>
