<div>
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Stock Opname Bahan Baku</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Audit pencocokan stok fisik di gudang dengan catatan sistem.</p>
        </div>
        <button 
            wire:click="openOpnameModal"
            class="w-full md:w-auto bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-2.5 px-4 rounded-xl shadow-md text-sm flex items-center justify-center gap-2 group"
        >
            <i data-lucide="clipboard-check" class="w-4 h-4 transition-transform group-hover:rotate-90"></i>
            Lakukan Stock Opname
        </button>
    </div>

    <!-- OPNAME LIST -->
    <div class="glass-panel p-6 rounded-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/50 dark:border-slate-800/50 text-xs text-slate-400 uppercase font-semibold">
                        <th class="py-3 px-4">Tanggal Audit</th>
                        <th class="py-3 px-4">Bahan Baku</th>
                        <th class="py-3 px-4 text-right">Stok Sistem</th>
                        <th class="py-3 px-4 text-right">Stok Fisik</th>
                        <th class="py-3 px-4 text-right">Selisih</th>
                        <th class="py-3 px-4">Keterangan / Temuan</th>
                        <th class="py-3 px-4">Auditor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/30">
                    @forelse($opnames as $op)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/10 transition-colors">
                            <td class="py-3 px-4 text-slate-500 text-xs font-medium">{{ \Carbon\Carbon::parse($op->tanggal)->format('d M Y') }}</td>
                            <td class="py-3 px-4 font-semibold">{{ $op->rawMaterial->nama_bahan }}</td>
                            <td class="py-3 px-4 text-right font-medium">{{ number_format($op->stok_sistem, 2, ',', '.') }} {{ $op->rawMaterial->satuan }}</td>
                            <td class="py-3 px-4 text-right font-medium text-slate-800 dark:text-slate-200">{{ number_format($op->stok_fisik, 2, ',', '.') }} {{ $op->rawMaterial->satuan }}</td>
                            <td class="py-3 px-4 text-right font-bold 
                                {{ $op->selisih < 0 ? 'text-rose-500' : '' }}
                                {{ $op->selisih > 0 ? 'text-emerald-500' : '' }}
                                {{ $op->selisih == 0 ? 'text-slate-400' : '' }}
                            ">
                                {{ $op->selisih > 0 ? '+' : '' }}{{ number_format($op->selisih, 2, ',', '.') }} {{ $op->rawMaterial->satuan }}
                            </td>
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-400 text-xs max-w-xs truncate" title="{{ $op->note }}">
                                {{ $op->note ?? '-' }}
                            </td>
                            <td class="py-3 px-4 font-semibold text-slate-500 text-xs">{{ $op->creator->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400 flex-col gap-2">
                                <i data-lucide="info" class="w-8 h-8 opacity-40 mx-auto mb-2"></i>
                                <span>Belum ada riwayat stock opname bahan baku.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $opnames->links() }}
        </div>
    </div>


    <!-- STOCK OPNAME DIALOG -->
    @if($opnameModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4 sm:p-6">
            <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity" wire:click="$set('opnameModalOpen', false)"></div>
            <div class="relative w-full max-w-md rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800/80 shadow-2xl p-6 overflow-hidden">
                <h3 class="text-lg font-bold mb-4">Pencatatan Stock Opname</h3>
                
                <form wire:submit.prevent="saveOpname" class="space-y-4 text-sm">
                    <!-- Date -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">TANGGAL AUDIT</label>
                        <input type="date" wire:model="tanggal" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 text-sm" required>
                    </div>

                    <!-- Material -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">BAHAN BAKU</label>
                        <select wire:model.live="raw_material_id" wire:change="selectMaterial" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2.5 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 text-sm">
                            @foreach($rawMaterials as $mat)
                                <option value="{{ $mat->id }}">{{ $mat->nama_bahan }} ({{ $mat->satuan }})</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Comparison Grid -->
                    <div class="grid grid-cols-2 gap-4 p-4 bg-slate-50 dark:bg-slate-950/20 rounded-2xl border border-slate-100 dark:border-slate-800/40">
                        <div>
                            <span class="block text-[10px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Stok Catatan (Sistem)</span>
                            <span class="text-base font-extrabold text-slate-700 dark:text-slate-300">
                                {{ number_format($stok_sistem, 2, ',', '.') }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Stok Aktual (Fisik)</label>
                            <input type="number" step="0.01" wire:model.live="stok_fisik" class="w-full bg-white dark:bg-slate-950 rounded-lg py-1 px-2 focus:outline-none border border-slate-200/50 dark:border-slate-800/50 font-bold" required>
                        </div>
                    </div>

                    <!-- Discrepancy indicator -->
                    <div class="flex items-center justify-between px-4 py-3 rounded-xl text-xs font-semibold border
                        {{ $selisih < 0 ? 'bg-rose-50 dark:bg-rose-950/20 border-rose-500/20 text-rose-600 dark:text-rose-400' : '' }}
                        {{ $selisih > 0 ? 'bg-emerald-50 dark:bg-emerald-950/20 border-emerald-500/20 text-emerald-600 dark:text-emerald-400' : '' }}
                        {{ $selisih == 0 ? 'bg-slate-50 dark:bg-slate-950/20 border-slate-200/20 text-slate-500' : '' }}
                    ">
                        <span>Selisih Hasil Audit:</span>
                        <span class="text-sm font-black">
                            {{ $selisih > 0 ? '+' : '' }}{{ number_format($selisih, 2, ',', '.') }}
                        </span>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">CATATAN AUDIT / TEMUAN</label>
                        <textarea wire:model="note" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 h-20" placeholder="Jelaskan alasan selisih stok jika ada..." required></textarea>
                    </div>

                    <div class="flex justify-end gap-2 pt-4">
                        <button type="button" wire:click="$set('opnameModalOpen', false)" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 font-bold">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold">Simpan & Sesuaikan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

</div>
