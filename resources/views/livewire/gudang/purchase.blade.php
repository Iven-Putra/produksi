<div>
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Pembelian Bahan Baku</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Catat invoice pembelian dari supplier untuk meningkatkan stok bahan baku dan mengupdate harga pokok.</p>
        </div>
        <button 
            wire:click="openPurchaseModal"
            class="w-full md:w-auto bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-2.5 px-4 rounded-xl shadow-md text-sm flex items-center justify-center gap-2 group"
        >
            <i data-lucide="plus" class="w-4 h-4 transition-transform group-hover:rotate-90"></i>
            Catat Pembelian
        </button>
    </div>

    <!-- PURCHASES LIST -->
    <div class="glass-panel p-6 rounded-2xl">
        <div class="flex justify-between items-center gap-4 mb-6">
            <div class="relative w-full sm:w-80">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </span>
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="search"
                    class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-xl py-2.5 pl-10 pr-4 text-sm focus:outline-none transition-all placeholder:text-slate-400"
                    placeholder="Cari nomor pembelian..."
                >
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/50 dark:border-slate-800/50 text-xs text-slate-400 uppercase font-semibold">
                        <th class="py-3 px-4">No. Pembelian</th>
                        <th class="py-3 px-4">Supplier</th>
                        <th class="py-3 px-4">Tanggal PO</th>
                        <th class="py-3 px-4 text-right">Total Tagihan</th>
                        <th class="py-3 px-4">Bahan Baku Diterima</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/30">
                    @forelse($purchases as $p)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/10 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-slate-400 text-xs">{{ $p->nomor_pembelian }}</td>
                            <td class="py-3 px-4 font-semibold">{{ $p->supplier->nama_supplier }}</td>
                            <td class="py-3 px-4 text-slate-500 text-xs font-medium">{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}</td>
                            <td class="py-3 px-4 text-right font-bold text-emerald-600 dark:text-emerald-400">
                                Rp {{ number_format($p->total, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($p->items as $item)
                                        <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-900 text-[10px] font-medium text-slate-600 dark:text-slate-400 border border-slate-200/20">
                                            {{ $item->rawMaterial->nama_bahan }} ({{ number_format($item->qty, 0, ',', '.') }} {{ $item->rawMaterial->satuan }})
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400 flex-col gap-2">
                                <i data-lucide="info" class="w-8 h-8 opacity-40 mx-auto mb-2"></i>
                                <span>Tidak ada faktur pembelian yang ditemukan.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $purchases->links() }}
        </div>
    </div>


    <!-- CREATE PURCHASE MODAL -->
    @if($purchaseModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4 sm:p-6">
            <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity" wire:click="$set('purchaseModalOpen', false)"></div>
            <div class="relative w-full max-w-3xl rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800/80 shadow-2xl p-6 overflow-hidden flex flex-col max-h-[90vh]">
                
                <h3 class="text-lg font-bold mb-4 flex-shrink-0">Catat Transaksi Pembelian Bahan</h3>
                
                <form wire:submit.prevent="savePurchase" class="flex flex-col flex-1 overflow-hidden space-y-4 text-sm">
                    <!-- Supplier & Date -->
                    <div class="grid grid-cols-2 gap-4 flex-shrink-0">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">SUPPLIER</label>
                            <select wire:model="supplier_id" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2.5 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 text-sm">
                                @foreach($suppliers as $sup)
                                    <option value="{{ $sup->id }}">{{ $sup->nama_supplier }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">TANGGAL TRANSAKSI</label>
                            <input type="date" wire:model="tanggal" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 text-sm" required>
                        </div>
                    </div>

                    <!-- Items Header -->
                    <div class="flex justify-between items-center flex-shrink-0 pt-2 border-t border-slate-100 dark:border-slate-800">
                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Item Bahan Baku</h4>
                        <button type="button" wire:click="addItemRow" class="px-2.5 py-1.5 rounded-lg text-xs font-bold bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-500/10 transition-colors flex items-center gap-1">
                            <i data-lucide="plus" class="w-3.5 h-3.5"></i> Tambah Baris
                        </button>
                    </div>

                    <!-- Scrollable Items Area -->
                    <div class="flex-1 overflow-y-auto space-y-3 min-h-[200px] pr-1">
                        @foreach($items as $index => $item)
                            <div class="grid grid-cols-12 gap-3 items-end p-3 bg-slate-50 dark:bg-slate-950/20 rounded-xl border border-slate-100 dark:border-slate-800/40">
                                <!-- Material Select -->
                                <div class="col-span-12 sm:col-span-5">
                                    <label class="block text-[10px] font-semibold text-slate-400 mb-1">BAHAN BAKU</label>
                                    <select wire:model="items.{{ $index }}.raw_material_id" class="w-full bg-white dark:bg-slate-950 rounded-lg py-1.5 px-2.5 focus:outline-none border border-slate-200/50 dark:border-slate-800/50 text-xs">
                                        @foreach($rawMaterials as $mat)
                                            <option value="{{ $mat->id }}">{{ $mat->nama_bahan }} ({{ $mat->satuan }})</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Quantity -->
                                <div class="col-span-12 sm:col-span-3">
                                    <label class="block text-[10px] font-semibold text-slate-400 mb-1">JUMLAH (QTY)</label>
                                    <input type="number" step="0.01" wire:model.lazy="items.{{ $index }}.qty" class="w-full bg-white dark:bg-slate-950 rounded-lg py-1.5 px-2.5 focus:outline-none border border-slate-200/50 dark:border-slate-800/50 text-xs text-right" placeholder="100" required>
                                </div>

                                <!-- Price per Unit -->
                                <div class="col-span-12 sm:col-span-3">
                                    <label class="block text-[10px] font-semibold text-slate-400 mb-1">HARGA PER SATUAN</label>
                                    <input type="number" step="0.01" wire:model.lazy="items.{{ $index }}.harga" class="w-full bg-white dark:bg-slate-950 rounded-lg py-1.5 px-2.5 focus:outline-none border border-slate-200/50 dark:border-slate-800/50 text-xs text-right" placeholder="12.00" required>
                                </div>

                                <!-- Delete button -->
                                <div class="col-span-12 sm:col-span-1 flex justify-center pb-0.5">
                                    <button 
                                        type="button" 
                                        wire:click="removeItemRow({{ $index }})" 
                                        class="p-2 rounded bg-rose-500/10 text-rose-500 hover:bg-rose-500 hover:text-white transition-colors"
                                        title="Hapus baris"
                                        @if(count($items) === 1) disabled style="opacity: 0.3;" @endif
                                    >
                                        <i data-lucide="trash" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Footer Summary and Action Buttons -->
                    <div class="border-t border-slate-100 dark:border-slate-800 pt-4 flex-shrink-0 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Tagihan:</span>
                            <span class="text-xl font-black text-emerald-600 dark:text-emerald-400">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        
                        <div class="flex gap-2 w-full sm:w-auto">
                            <button type="button" wire:click="$set('purchaseModalOpen', false)" class="w-full sm:w-auto px-4 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 font-bold">
                                Batal
                            </button>
                            <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold">
                                Simpan Pembelian
                            </button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    @endif

</div>
