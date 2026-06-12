<div>
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Rencana & Jadwal Produksi</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Kelola antrean jadwal produksi roti harian, hitung estimasi biaya, dan ajukan approval.</p>
        </div>
        <button 
            wire:click="openPlanModal"
            class="w-full md:w-auto bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-2.5 px-4 rounded-xl shadow-md text-sm flex items-center justify-center gap-2 group"
        >
            <i data-lucide="calendar-plus" class="w-4 h-4 transition-transform group-hover:scale-115"></i>
            Jadwal Produksi Baru
        </button>
    </div>

    <!-- FILTER TABS & SCHEDULES LIST -->
    <div class="glass-panel p-6 rounded-2xl">
        <!-- Status Filter tabs -->
        <div class="flex flex-wrap gap-2 mb-6 border-b border-slate-200/50 dark:border-slate-800/50 pb-4">
            <button wire:click="$set('statusFilter', '')" class="px-4 py-2 rounded-xl text-xs font-bold transition-all
                {{ $statusFilter === '' ? 'bg-indigo-600 text-white shadow' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-900' }}
            ">Semua Status</button>
            <button wire:click="$set('statusFilter', 'Draft')" class="px-4 py-2 rounded-xl text-xs font-bold transition-all
                {{ $statusFilter === 'Draft' ? 'bg-slate-600 text-white shadow' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-900' }}
            ">Draft</button>
            <button wire:click="$set('statusFilter', 'Menunggu Approval')" class="px-4 py-2 rounded-xl text-xs font-bold transition-all
                {{ $statusFilter === 'Menunggu Approval' ? 'bg-amber-500 text-white shadow' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-900' }}
            ">Menunggu Approval</button>
            <button wire:click="$set('statusFilter', 'Disetujui')" class="px-4 py-2 rounded-xl text-xs font-bold transition-all
                {{ $statusFilter === 'Disetujui' ? 'bg-emerald-600 text-white shadow' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-900' }}
            ">Disetujui</button>
            <button wire:click="$set('statusFilter', 'Produksi')" class="px-4 py-2 rounded-xl text-xs font-bold transition-all
                {{ $statusFilter === 'Produksi' ? 'bg-indigo-600 text-white shadow' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-900' }}
            ">Produksi</button>
            <button wire:click="$set('statusFilter', 'Selesai')" class="px-4 py-2 rounded-xl text-xs font-bold transition-all
                {{ $statusFilter === 'Selesai' ? 'bg-slate-700 text-white shadow' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-900' }}
            ">Selesai</button>
            <button wire:click="$set('statusFilter', 'Dibatalkan')" class="px-4 py-2 rounded-xl text-xs font-bold transition-all
                {{ $statusFilter === 'Dibatalkan' ? 'bg-rose-600 text-white shadow' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-900' }}
            ">Dibatalkan</button>
        </div>

        <!-- Schedules Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/50 dark:border-slate-800/50 text-xs text-slate-400 uppercase font-semibold">
                        <th class="py-3 px-4">No. Produksi</th>
                        <th class="py-3 px-4">Roti Jadi</th>
                        <th class="py-3 px-4">Tanggal Rencana</th>
                        <th class="py-3 px-4 text-center">Shift</th>
                        <th class="py-3 px-4 text-right">Target (Pcs)</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4">Dibuat Oleh</th>
                        <th class="py-3 px-4 text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/30">
                    @forelse($productions as $p)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/10 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-slate-400 text-xs">{{ $p->nomor_produksi }}</td>
                            <td class="py-3 px-4 font-semibold">{{ $p->product->nama_produk }}</td>
                            <td class="py-3 px-4 text-slate-500 text-xs font-medium">{{ \Carbon\Carbon::parse($p->tanggal_produksi)->format('d M Y') }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                    {{ $p->shift === 'pagi' ? 'bg-amber-50 text-amber-600' : '' }}
                                    {{ $p->shift === 'siang' ? 'bg-indigo-50 text-indigo-600' : '' }}
                                    {{ $p->shift === 'malam' ? 'bg-slate-100 text-slate-600' : '' }}
                                ">{{ $p->shift }}</span>
                            </td>
                            <td class="py-3 px-4 text-right font-bold">{{ number_format($p->target_produksi, 0, ',', '.') }} Pcs</td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold capitalize border
                                    {{ $p->status === 'Draft' ? 'bg-slate-50 border-slate-300 text-slate-600' : '' }}
                                    {{ $p->status === 'Menunggu Approval' ? 'bg-amber-50 border-amber-500/20 text-amber-600' : '' }}
                                    {{ $p->status === 'Disetujui' ? 'bg-emerald-50 border-emerald-500/20 text-emerald-600' : '' }}
                                    {{ $p->status === 'Produksi' ? 'bg-indigo-50 border-indigo-500/20 text-indigo-600' : '' }}
                                    {{ $p->status === 'Selesai' ? 'bg-slate-100 border-slate-500/20 text-slate-600' : '' }}
                                    {{ $p->status === 'Dibatalkan' ? 'bg-rose-50 border-rose-500/20 text-rose-600' : '' }}
                                ">
                                    {{ $p->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-500 text-xs font-medium">{{ $p->creator->name }}</td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    
                                    <!-- Submit for Approval (for Draft) -->
                                    @if($p->status === 'Draft')
                                        <button 
                                            wire:click="submitForApproval({{ $p->id }})"
                                            class="px-2 py-1 rounded bg-amber-500 hover:bg-amber-600 text-white font-bold text-[10px] flex items-center gap-1 transition-colors"
                                            title="Ajukan Approval"
                                        >
                                            <i data-lucide="send" class="w-3 h-3"></i> Ajukan
                                        </button>
                                    @endif

                                    <!-- Approve (for Menunggu Approval & Manager/Admin) -->
                                    @if($p->status === 'Menunggu Approval' && in_array(auth()->user()->role, ['super_admin', 'manager_produksi']))
                                        <button 
                                            wire:click="approvePlan({{ $p->id }})"
                                            class="px-2 py-1 rounded bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-[10px] flex items-center gap-1 transition-colors"
                                            title="Setujui Rencana"
                                        >
                                            <i data-lucide="check" class="w-3 h-3"></i> Setujui
                                        </button>
                                    @endif

                                    <!-- Cancel Plan (for Draft / Pending Approval / Approved) -->
                                    @if(in_array($p->status, ['Draft', 'Menunggu Approval', 'Disetujui']))
                                        <button 
                                            onclick="confirm('Batalkan jadwal produksi ini?') || event.stopImmediatePropagation()"
                                            wire:click="cancelPlan({{ $p->id }})"
                                            class="p-1 rounded hover:bg-rose-500/10 text-rose-500 transition-colors"
                                            title="Batalkan Rencana"
                                        >
                                            <i data-lucide="x-circle" class="w-4 h-4"></i>
                                        </button>
                                    @endif

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400 flex-col gap-2">
                                <i data-lucide="info" class="w-8 h-8 opacity-40 mx-auto mb-2"></i>
                                <span>Tidak ada jadwal produksi yang ditemukan untuk filter ini.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $productions->links() }}
        </div>
    </div>


    <!-- PLAN/SCHEDULE MODAL -->
    @if($planModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4 sm:p-6">
            <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity" wire:click="$set('planModalOpen', false)"></div>
            <div class="relative w-full max-w-lg rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800/80 shadow-2xl p-6 overflow-hidden">
                <h3 class="text-lg font-bold mb-4">Buat Jadwal Produksi Baru</h3>
                
                <form wire:submit.prevent="savePlan" class="space-y-4 text-sm">
                    <!-- Product select -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">ROTI YANG DIPRODUKSI</label>
                        <select wire:model="product_id" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2.5 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 text-sm">
                            @foreach($products as $prod)
                                <option value="{{ $prod->id }}">{{ $prod->nama_produk }} ({{ $prod->kode_produk }})</option>
                            @endforeach
                        </select>
                        @error('product_id') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Date -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">TANGGAL RENCANA</label>
                            <input type="date" wire:model="tanggal_produksi" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 text-sm" required>
                            @error('tanggal_produksi') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Target Quantity -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">TARGET PRODUKSI (PCS)</label>
                            <input type="number" wire:model="target_produksi" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 text-sm" placeholder="100" required>
                            @error('target_produksi') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <!-- Shift -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">SHIFT</label>
                            <select wire:model="shift" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 text-sm">
                                <option value="pagi">Pagi</option>
                                <option value="siang">Siang</option>
                                <option value="malam">Malam</option>
                            </select>
                            @error('shift') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Labor cost -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">BIAYA TENAGA KERJA (EST.)</label>
                            <input type="number" wire:model="biaya_tenaga_kerja" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 text-sm" placeholder="50000" required>
                            @error('biaya_tenaga_kerja') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Overhead cost -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">BIAYA OVERHEAD (EST.)</label>
                            <input type="number" wire:model="biaya_overhead" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 text-sm" placeholder="20000" required>
                            @error('biaya_overhead') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Note -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">CATATAN JADWAL</label>
                        <textarea wire:model="catatan" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 h-16" placeholder="Keterangan tambahan rencana..."></textarea>
                    </div>

                    <div class="flex justify-end gap-2 pt-4">
                        <button type="button" wire:click="$set('planModalOpen', false)" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 font-bold">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold">Simpan Jadwal</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

</div>
