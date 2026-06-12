<div>
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Master Bahan Baku & Supplier</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Kelola persediaan bahan baku mentah dan jaringan supplier Anda.</p>
        </div>
        <div class="flex gap-2 bg-slate-100 dark:bg-slate-900 border border-slate-200/50 dark:border-slate-800/50 rounded-xl p-1 select-none">
            <button 
                wire:click="$set('activeTab', 'bahan')" 
                class="px-4 py-2 rounded-lg text-xs font-bold transition-all duration-200"
                :class="{ 
                    'bg-white dark:bg-slate-800 shadow text-indigo-600 dark:text-indigo-400': '{{ $activeTab }}' === 'bahan',
                    'text-slate-500 dark:text-slate-400 hover:text-slate-700': '{{ $activeTab }}' !== 'bahan'
                }"
            >
                Stok Bahan Baku
            </button>
            <button 
                wire:click="$set('activeTab', 'supplier')" 
                class="px-4 py-2 rounded-lg text-xs font-bold transition-all duration-200"
                :class="{ 
                    'bg-white dark:bg-slate-800 shadow text-indigo-600 dark:text-indigo-400': '{{ $activeTab }}' === 'supplier',
                    'text-slate-500 dark:text-slate-400 hover:text-slate-700': '{{ $activeTab }}' !== 'supplier'
                }"
            >
                Daftar Supplier
            </button>
        </div>
    </div>

    <!-- TAB: BAHAN BAKU -->
    @if($activeTab === 'bahan')
        <div class="glass-panel p-6 rounded-2xl">
            <!-- Search & Actions -->
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">
                <div class="relative w-full sm:w-80">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </span>
                    <input 
                        type="text" 
                        wire:model.live.debounce.300ms="searchMaterial"
                        class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-xl py-2.5 pl-10 pr-4 text-sm focus:outline-none transition-all placeholder:text-slate-400"
                        placeholder="Cari kode atau nama bahan..."
                    >
                </div>
                <button 
                    wire:click="openMaterialModal()"
                    class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-500 active:bg-indigo-700 text-white font-bold py-2.5 px-4 rounded-xl shadow-md shadow-indigo-600/10 hover:shadow-indigo-600/20 transition-all text-sm flex items-center justify-center gap-2 group"
                >
                    <i data-lucide="plus" class="w-4 h-4 transition-transform group-hover:rotate-90"></i>
                    Tambah Bahan
                </button>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200/50 dark:border-slate-800/50 text-xs text-slate-400 uppercase font-semibold">
                            <th class="py-3 px-4">Kode</th>
                            <th class="py-3 px-4">Nama Bahan</th>
                            <th class="py-3 px-4">Supplier Utama</th>
                            <th class="py-3 px-4 text-right">Harga Satuan</th>
                            <th class="py-3 px-4 text-right">Stok Minimal</th>
                            <th class="py-3 px-4 text-right">Stok Saat Ini</th>
                            <th class="py-3 px-4 text-center">Status Stok</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/30">
                        @forelse($materials as $mat)
                            @php
                                $isLow = $mat->stok_sekarang <= $mat->stok_minimum;
                            @endphp
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/10 transition-colors">
                                <td class="py-3 px-4 font-mono font-bold text-slate-400 text-xs">{{ $mat->kode_bahan }}</td>
                                <td class="py-3 px-4 font-semibold">{{ $mat->nama_bahan }}</td>
                                <td class="py-3 px-4 text-slate-500 dark:text-slate-400">{{ $mat->supplier->nama_supplier }}</td>
                                <td class="py-3 px-4 text-right font-medium">Rp {{ number_format($mat->harga_per_satuan, 2, ',', '.') }} / {{ $mat->satuan }}</td>
                                <td class="py-3 px-4 text-right font-medium">{{ number_format($mat->stok_minimum, 0, ',', '.') }} {{ $mat->satuan }}</td>
                                <td class="py-3 px-4 text-right font-bold {{ $isLow ? 'text-rose-500' : 'text-slate-800 dark:text-slate-200' }}">
                                    {{ number_format($mat->stok_sekarang, 2, ',', '.') }} {{ $mat->satuan }}
                                </td>
                                <td class="py-3 px-4 text-center">
                                    @if($isLow)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 border border-rose-500/10">
                                            <i data-lucide="alert-triangle" class="w-3 h-3"></i> Kritis
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 border border-emerald-500/10">
                                            <i data-lucide="check-circle" class="w-3 h-3"></i> Aman
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button 
                                            wire:click="openMaterialModal({{ $mat->id }})"
                                            class="p-1.5 rounded-lg hover:bg-slate-200/50 dark:hover:bg-slate-800/50 text-slate-500 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors"
                                            title="Edit"
                                        >
                                            <i data-lucide="edit" class="w-4 h-4"></i>
                                        </button>
                                        <button 
                                            onclick="confirm('Hapus bahan baku ini?') || event.stopImmediatePropagation()"
                                            wire:click="deleteMaterial({{ $mat->id }})"
                                            class="p-1.5 rounded-lg hover:bg-rose-500/10 text-rose-500 transition-colors"
                                            title="Hapus"
                                        >
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-12 text-center text-slate-400 flex-col gap-2">
                                    <i data-lucide="info" class="w-8 h-8 opacity-40 mx-auto mb-2"></i>
                                    <span>Tidak ada bahan baku yang ditemukan.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $materials->links() }}
            </div>
        </div>
    @endif

    <!-- TAB: SUPPLIER -->
    @if($activeTab === 'supplier')
        <div class="glass-panel p-6 rounded-2xl">
            <!-- Search & Actions -->
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">
                <div class="relative w-full sm:w-80">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </span>
                    <input 
                        type="text" 
                        wire:model.live.debounce.300ms="searchSupplier"
                        class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-xl py-2.5 pl-10 pr-4 text-sm focus:outline-none transition-all placeholder:text-slate-400"
                        placeholder="Cari kode atau nama supplier..."
                    >
                </div>
                <button 
                    wire:click="openSupplierModal()"
                    class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-500 active:bg-indigo-700 text-white font-bold py-2.5 px-4 rounded-xl shadow-md shadow-indigo-600/10 hover:shadow-indigo-600/20 transition-all text-sm flex items-center justify-center gap-2 group"
                >
                    <i data-lucide="plus" class="w-4 h-4 transition-transform group-hover:rotate-90"></i>
                    Tambah Supplier
                </button>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200/50 dark:border-slate-800/50 text-xs text-slate-400 uppercase font-semibold">
                            <th class="py-3 px-4">Kode</th>
                            <th class="py-3 px-4">Nama Supplier</th>
                            <th class="py-3 px-4">Telepon</th>
                            <th class="py-3 px-4">Email</th>
                            <th class="py-3 px-4">Alamat</th>
                            <th class="py-3 px-4 text-right">Bahan Terdaftar</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/30">
                        @forelse($suppliers as $supplier)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/10 transition-colors">
                                <td class="py-3 px-4 font-mono font-bold text-slate-400 text-xs">{{ $supplier->kode_supplier }}</td>
                                <td class="py-3 px-4 font-semibold">{{ $supplier->nama_supplier }}</td>
                                <td class="py-3 px-4 font-medium">{{ $supplier->telepon ?? '-' }}</td>
                                <td class="py-3 px-4 text-indigo-600 dark:text-indigo-400">{{ $supplier->email ?? '-' }}</td>
                                <td class="py-3 px-4 text-slate-500 dark:text-slate-400 max-w-xs truncate">{{ $supplier->alamat ?? '-' }}</td>
                                <td class="py-3 px-4 text-right font-semibold text-slate-600 dark:text-slate-300">{{ $supplier->rawMaterials->count() }} Item</td>
                                <td class="py-3 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button 
                                            wire:click="openSupplierModal({{ $supplier->id }})"
                                            class="p-1.5 rounded-lg hover:bg-slate-200/50 dark:hover:bg-slate-800/50 text-slate-500 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors"
                                            title="Edit"
                                        >
                                            <i data-lucide="edit" class="w-4 h-4"></i>
                                        </button>
                                        <button 
                                            onclick="confirm('Hapus supplier ini?') || event.stopImmediatePropagation()"
                                            wire:click="deleteSupplier({{ $supplier->id }})"
                                            class="p-1.5 rounded-lg hover:bg-rose-500/10 text-rose-500 transition-colors"
                                            title="Hapus"
                                        >
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-slate-400 flex-col gap-2">
                                    <i data-lucide="info" class="w-8 h-8 opacity-40 mx-auto mb-2"></i>
                                    <span>Tidak ada supplier yang ditemukan.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $suppliers->links() }}
            </div>
        </div>
    @endif


    <!-- MATERIAL CRUD MODAL -->
    @if($materialModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4 sm:p-6">
            <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity" wire:click="$set('materialModalOpen', false)"></div>
            <div class="relative w-full max-w-lg rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800/80 shadow-2xl p-6 overflow-hidden">
                <h3 class="text-lg font-bold mb-4">{{ $materialId ? 'Ubah Bahan Baku' : 'Tambah Bahan Baku Baru' }}</h3>
                <form wire:submit.prevent="saveMaterial" class="space-y-4 text-sm">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">KODE BAHAN</label>
                            <input type="text" wire:model="kode_bahan" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0" required readonly>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">NAMA BAHAN BAKU</label>
                            <input type="text" wire:model="nama_bahan" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0" placeholder="Tepung Terigu Protein Tinggi" required>
                            @error('nama_bahan') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">SATUAN</label>
                            <select wire:model="satuan" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0">
                                <option value="gr">Gram (gr)</option>
                                <option value="ml">Mililiter (ml)</option>
                                <option value="pcs">Pieces (pcs)</option>
                                <option value="kg">Kilogram (kg)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">STOK MINIMUM</label>
                            <input type="number" step="0.01" wire:model="stok_minimum" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0" placeholder="10000" required>
                            @error('stok_minimum') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">HARGA PER SATUAN</label>
                            <input type="number" step="0.01" wire:model="harga_per_satuan" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0" placeholder="12.00" required>
                            @error('harga_per_satuan') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">SUPPLIER UTAMA</label>
                        <select wire:model="supplier_id" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0">
                            @foreach($allSuppliers as $sup)
                                <option value="{{ $sup->id }}">{{ $sup->nama_supplier }}</option>
                            @endforeach
                        </select>
                        @error('supplier_id') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end gap-2 pt-4">
                        <button type="button" wire:click="$set('materialModalOpen', false)" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 font-bold">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- SUPPLIER CRUD MODAL -->
    @if($supplierModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4 sm:p-6">
            <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity" wire:click="$set('supplierModalOpen', false)"></div>
            <div class="relative w-full max-w-lg rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800/80 shadow-2xl p-6 overflow-hidden">
                <h3 class="text-lg font-bold mb-4">{{ $supplierId ? 'Ubah Supplier' : 'Tambah Supplier Baru' }}</h3>
                <form wire:submit.prevent="saveSupplier" class="space-y-4 text-sm">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">KODE SUPPLIER</label>
                            <input type="text" wire:model="kode_supplier" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0" required readonly>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">NAMA SUPPLIER</label>
                            <input type="text" wire:model="nama_supplier" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0" placeholder="CV Sembako Nusantara" required>
                            @error('nama_supplier') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">TELEPON</label>
                            <input type="text" wire:model="telepon" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0" placeholder="031-123456">
                            @error('telepon') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">EMAIL</label>
                            <input type="email" wire:model="email" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0" placeholder="sales@sembako.com">
                            @error('email') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">ALAMAT SUPPLIER</label>
                        <textarea wire:model="alamat" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 h-20" placeholder="Alamat lengkap supplier..."></textarea>
                    </div>

                    <div class="flex justify-end gap-2 pt-4">
                        <button type="button" wire:click="$set('supplierModalOpen', false)" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 font-bold">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

</div>
