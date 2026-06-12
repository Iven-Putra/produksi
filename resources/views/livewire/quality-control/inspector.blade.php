<div>
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight">Quality Control (QC)</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">Lakukan inspeksi hasil sensorik dan fisik roti sebelum diluncurkan ke inventori penjualan.</p>
    </div>

    <!-- PENDING INSPECTIONS SECTION -->
    <div class="glass-panel p-6 rounded-2xl mb-8">
        <h3 class="text-base font-bold mb-4 flex items-center gap-2">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span>
            </span>
            Antrean Inspeksi QC Roti
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @forelse($pendingQc as $p)
                <div class="p-4 rounded-xl border border-slate-200/60 dark:border-slate-800/60 flex flex-col justify-between h-36 bg-slate-50/20 dark:bg-slate-900/10">
                    <div class="flex justify-between items-start">
                        <div>
                            <h4 class="font-bold text-sm">{{ $p->product->nama_produk }}</h4>
                            <span class="text-[10px] font-mono text-slate-400 font-semibold">{{ $p->nomor_produksi }}</span>
                        </div>
                        <span class="px-2 py-0.5 rounded text-[9px] font-bold bg-indigo-50 text-indigo-600 dark:bg-indigo-950/40 dark:text-indigo-400">
                            {{ number_format($p->qty_berhasil, 0, ',', '.') }} Pcs
                        </span>
                    </div>

                    <div class="flex justify-between items-center mt-3 pt-3 border-t border-slate-100 dark:border-slate-850">
                        <span class="text-[10px] text-slate-400">Selesai: {{ \Carbon\Carbon::parse($p->updated_at)->diffForHumans() }}</span>
                        <button 
                            wire:click="openQcModal({{ $p->id }})"
                            class="px-2.5 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-[11px] flex items-center gap-1 transition-colors"
                        >
                            <i data-lucide="clipboard-signature" class="w-3.5 h-3.5"></i> Inspeksi
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-span-3 py-8 text-center text-xs text-slate-400 flex flex-col items-center gap-1.5">
                    <i data-lucide="check-check" class="w-8 h-8 opacity-40 text-emerald-500"></i>
                    <span>Semua produksi telah melewati inspeksi QC. Bersih!</span>
                </div>
            @endforelse
        </div>
    </div>

    <!-- AUDIT HISTORY SECTION -->
    <div class="glass-panel p-6 rounded-2xl">
        <h3 class="text-base font-bold mb-4">Riwayat Inspeksi Quality Control</h3>
        
        <!-- Filters -->
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">
            <div class="relative w-full sm:w-80">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </span>
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="search"
                    class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-xl py-2.5 pl-10 pr-4 text-sm focus:outline-none transition-all placeholder:text-slate-400"
                    placeholder="Cari kode QC / Produksi..."
                >
            </div>

            <select wire:model.live="filterStatus" class="w-full sm:w-48 bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-xl py-2.5 px-3 text-sm focus:outline-none">
                <option value="">Semua Hasil QC</option>
                <option value="Lulus">Lulus</option>
                <option value="Rework">Rework</option>
                <option value="Reject">Reject</option>
            </select>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/50 dark:border-slate-800/50 text-xs text-slate-400 uppercase font-semibold">
                        <th class="py-3 px-4">No. QC</th>
                        <th class="py-3 px-4">Kode Produksi</th>
                        <th class="py-3 px-4">Roti Jadi</th>
                        <th class="py-3 px-4 text-center">Checklist</th>
                        <th class="py-3 px-4 text-center">Status Akhir</th>
                        <th class="py-3 px-4">Catatan Temuan</th>
                        <th class="py-3 px-4">Inspektur</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/30">
                    @forelse($auditedQc as $aud)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/10 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-slate-400 text-xs">{{ $aud->nomor_qc }}</td>
                            <td class="py-3 px-4 font-mono text-xs">{{ $aud->production->nomor_produksi }}</td>
                            <td class="py-3 px-4 font-semibold">{{ $aud->production->product->nama_produk }}</td>
                            <td class="py-3 px-4">
                                <div class="flex justify-center gap-1.5 text-[10px] font-bold">
                                    <span class="px-1.5 py-0.5 rounded {{ $aud->warna ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-500' }}">W</span>
                                    <span class="px-1.5 py-0.5 rounded {{ $aud->tekstur ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-500' }}">T</span>
                                    <span class="px-1.5 py-0.5 rounded {{ $aud->aroma ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-500' }}">A</span>
                                    <span class="px-1.5 py-0.5 rounded {{ $aud->ukuran ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-500' }}">U</span>
                                    <span class="px-1.5 py-0.5 rounded {{ $aud->kemasan ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-500' }}">K</span>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold capitalize border
                                    {{ $aud->status === 'Lulus' ? 'bg-emerald-50 border-emerald-500/10 text-emerald-600' : '' }}
                                    {{ $aud->status === 'Rework' ? 'bg-amber-50 border-amber-500/10 text-amber-600' : '' }}
                                    {{ $aud->status === 'Reject' ? 'bg-rose-50 border-rose-500/10 text-rose-500' : '' }}
                                ">
                                    {{ $aud->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-400 text-xs max-w-xs truncate" title="{{ $aud->catatan }}">
                                {{ $aud->catatan ?? '-' }}
                            </td>
                            <td class="py-3 px-4 font-semibold text-slate-500 text-xs">{{ $aud->inspector->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400 flex-col gap-2">
                                <i data-lucide="info" class="w-8 h-8 opacity-40 mx-auto mb-2"></i>
                                <span>Belum ada riwayat audit Quality Control.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $auditedQc->links() }}
        </div>
    </div>


    <!-- QUALITY CONTROL CHECKLIST DIALOG -->
    @if($qcModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4 sm:p-6">
            <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity" wire:click="$set('qcModalOpen', false)"></div>
            <div class="relative w-full max-w-md rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800/80 shadow-2xl p-6 overflow-hidden">
                <h3 class="text-lg font-bold mb-1">Pengisian Checklist QC</h3>
                <p class="text-xs text-indigo-500 font-semibold mb-4">{{ $selectedProduction->product->nama_produk }} ({{ $selectedProduction->nomor_produksi }})</p>
                
                <form wire:submit.prevent="saveQc" class="space-y-4 text-sm">
                    <!-- Sensoric checklist -->
                    <div class="space-y-2.5 p-4 bg-slate-50 dark:bg-slate-950/20 rounded-2xl border border-slate-100 dark:border-slate-800/40">
                        <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Checklist Uji Fisik & Sensorik</h4>
                        
                        <!-- Warna -->
                        <label class="flex items-center justify-between text-xs cursor-pointer select-none">
                            <span class="text-slate-600 dark:text-slate-300">1. Warna Sesuai Standar (Kecokelatan Pas)</span>
                            <input type="checkbox" wire:model="warna" class="rounded bg-white border-slate-350 text-indigo-600 focus:ring-indigo-500/20 h-4 w-4">
                        </label>

                        <!-- Tekstur -->
                        <label class="flex items-center justify-between text-xs cursor-pointer select-none">
                            <span class="text-slate-600 dark:text-slate-300">2. Tekstur Lembut (Tidak Kasar)</span>
                            <input type="checkbox" wire:model="tekstur" class="rounded bg-white border-slate-350 text-indigo-600 focus:ring-indigo-500/20 h-4 w-4">
                        </label>

                        <!-- Aroma -->
                        <label class="flex items-center justify-between text-xs cursor-pointer select-none">
                            <span class="text-slate-600 dark:text-slate-300">3. Aroma Khas Roti (Harum Butter)</span>
                            <input type="checkbox" wire:model="aroma" class="rounded bg-white border-slate-350 text-indigo-600 focus:ring-indigo-500/20 h-4 w-4">
                        </label>

                        <!-- Ukuran -->
                        <label class="flex items-center justify-between text-xs cursor-pointer select-none">
                            <span class="text-slate-600 dark:text-slate-300">4. Ukuran & Berat Presisi (Sesuai Resep)</span>
                            <input type="checkbox" wire:model="ukuran" class="rounded bg-white border-slate-350 text-indigo-600 focus:ring-indigo-500/20 h-4 w-4">
                        </label>

                        <!-- Kemasan -->
                        <label class="flex items-center justify-between text-xs cursor-pointer select-none">
                            <span class="text-slate-600 dark:text-slate-300">5. Kemasan Rapat & Bersih</span>
                            <input type="checkbox" wire:model="kemasan" class="rounded bg-white border-slate-350 text-indigo-600 focus:ring-indigo-500/20 h-4 w-4">
                        </label>
                    </div>

                    <!-- QC Status select -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5 uppercase">Hasil Audit Kelayakan</label>
                        <select wire:model="status" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2.5 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 text-sm">
                            <option value="Lulus">Lulus QC (Siap Jual)</option>
                            <option value="Rework">Rework (Olah Kembali)</option>
                            <option value="Reject">Reject (Dibuang / Rusak)</option>
                        </select>
                        @error('status') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Notes -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5 uppercase">Catatan Temuan Inspeksi</label>
                        <textarea wire:model="catatan" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 h-16" placeholder="Tulis catatan jika ada cacat produk..."></textarea>
                    </div>

                    <!-- Actions -->
                    <div class="flex justify-end gap-2 pt-4">
                        <button type="button" wire:click="$set('qcModalOpen', false)" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 font-bold">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold">Simpan Audit</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

</div>
