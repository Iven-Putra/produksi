<div>
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Master Data Roti & Kategori</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Atur formulasi resep, data produk jadi, dan klasifikasi kategori roti.</p>
        </div>
        <div class="flex gap-2 bg-slate-100 dark:bg-slate-900 border border-slate-200/50 dark:border-slate-800/50 rounded-xl p-1 select-none">
            <button 
                wire:click="$set('activeTab', 'produk')" 
                class="px-4 py-2 rounded-lg text-xs font-bold transition-all duration-200"
                :class="{ 
                    'bg-white dark:bg-slate-800 shadow text-indigo-600 dark:text-indigo-400': '{{ $activeTab }}' === 'produk',
                    'text-slate-500 dark:text-slate-400 hover:text-slate-700': '{{ $activeTab }}' !== 'produk'
                }"
            >
                Daftar Produk Roti
            </button>
            <button 
                wire:click="$set('activeTab', 'kategori')" 
                class="px-4 py-2 rounded-lg text-xs font-bold transition-all duration-200"
                :class="{ 
                    'bg-white dark:bg-slate-800 shadow text-indigo-600 dark:text-indigo-400': '{{ $activeTab }}' === 'kategori',
                    'text-slate-500 dark:text-slate-400 hover:text-slate-700': '{{ $activeTab }}' !== 'kategori'
                }"
            >
                Kategori Produk
            </button>
        </div>
    </div>

    <!-- TAB: PRODUK ROTI -->
    @if($activeTab === 'produk')
        <div class="glass-panel p-6 rounded-2xl">
            <!-- Search & Actions -->
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">
                <div class="relative w-full sm:w-80">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </span>
                    <input 
                        type="text" 
                        wire:model.live.debounce.300ms="searchProduct"
                        class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-xl py-2.5 pl-10 pr-4 text-sm focus:outline-none transition-all placeholder:text-slate-400"
                        placeholder="Cari kode atau nama produk..."
                    >
                </div>
                <button 
                    wire:click="openProductModal()"
                    class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-500 active:bg-indigo-700 text-white font-bold py-2.5 px-4 rounded-xl shadow-md shadow-indigo-600/10 hover:shadow-indigo-600/20 transition-all text-sm flex items-center justify-center gap-2 group"
                >
                    <i data-lucide="plus" class="w-4 h-4 transition-transform group-hover:rotate-90"></i>
                    Tambah Produk
                </button>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200/50 dark:border-slate-800/50 text-xs text-slate-400 uppercase font-semibold">
                            <th class="py-3 px-4">Kode</th>
                            <th class="py-3 px-4">Nama Produk</th>
                            <th class="py-3 px-4">Kategori</th>
                            <th class="py-3 px-4 text-right">Berat (gr)</th>
                            <th class="py-3 px-4 text-right">Harga Jual</th>
                            <th class="py-3 px-4 text-center">Resep</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/30">
                        @forelse($products as $product)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/10 transition-colors">
                                <td class="py-3 px-4 font-mono font-bold text-slate-400 text-xs">{{ $product->kode_produk }}</td>
                                <td class="py-3 px-4 font-semibold">{{ $product->nama_produk }}</td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 border border-indigo-500/10">
                                        {{ $product->category->nama_kategori }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right font-medium">{{ number_format($product->berat, 0, ',', '.') }} gr</td>
                                <td class="py-3 px-4 text-right font-bold text-emerald-600 dark:text-emerald-400">
                                    Rp {{ number_format($product->harga_jual, 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <button 
                                        wire:click="openRecipeModal({{ $product->id }})"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-amber-500/10 hover:bg-amber-500/20 text-amber-600 dark:text-amber-400 transition-colors border border-amber-500/10"
                                    >
                                        <i data-lucide="flask-conical" class="w-3.5 h-3.5"></i>
                                        Formula ({{ $product->recipes->count() }})
                                    </button>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <span class="inline-flex items-center justify-center w-2 h-2 rounded-full mr-1.5
                                        {{ $product->status === 'aktif' ? 'bg-emerald-500' : 'bg-rose-500' }}
                                    "></span>
                                    <span class="capitalize text-xs font-medium">{{ $product->status }}</span>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button 
                                            wire:click="openProductModal({{ $product->id }})"
                                            class="p-1.5 rounded-lg hover:bg-slate-200/50 dark:hover:bg-slate-800/50 text-slate-500 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors"
                                            title="Edit"
                                        >
                                            <i data-lucide="edit" class="w-4 h-4"></i>
                                        </button>
                                        <button 
                                            onclick="confirm('Hapus produk ini?') || event.stopImmediatePropagation()"
                                            wire:click="deleteProduct({{ $product->id }})"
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
                                    <span>Tidak ada produk roti yang ditemukan.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $products->links() }}
            </div>
        </div>
    @endif

    <!-- TAB: KATEGORI PRODUK -->
    @if($activeTab === 'kategori')
        <div class="glass-panel p-6 rounded-2xl">
            <!-- Search & Actions -->
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">
                <div class="relative w-full sm:w-80">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </span>
                    <input 
                        type="text" 
                        wire:model.live.debounce.300ms="searchCategory"
                        class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-xl py-2.5 pl-10 pr-4 text-sm focus:outline-none transition-all placeholder:text-slate-400"
                        placeholder="Cari nama kategori..."
                    >
                </div>
                <button 
                    wire:click="openCategoryModal()"
                    class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-500 active:bg-indigo-700 text-white font-bold py-2.5 px-4 rounded-xl shadow-md shadow-indigo-600/10 hover:shadow-indigo-600/20 transition-all text-sm flex items-center justify-center gap-2 group"
                >
                    <i data-lucide="plus" class="w-4 h-4 transition-transform group-hover:rotate-90"></i>
                    Tambah Kategori
                </button>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200/50 dark:border-slate-800/50 text-xs text-slate-400 uppercase font-semibold">
                            <th class="py-3 px-4">Nama Kategori</th>
                            <th class="py-3 px-4">Deskripsi</th>
                            <th class="py-3 px-4 text-right">Jumlah Roti</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/30">
                        @forelse($categories as $category)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/10 transition-colors">
                                <td class="py-3 px-4 font-semibold">{{ $category->nama_kategori }}</td>
                                <td class="py-3 px-4 text-slate-500 dark:text-slate-400 max-w-xs truncate">{{ $category->deskripsi ?? '-' }}</td>
                                <td class="py-3 px-4 text-right font-medium">{{ $category->products->count() }} Pcs</td>
                                <td class="py-3 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button 
                                            wire:click="openCategoryModal({{ $category->id }})"
                                            class="p-1.5 rounded-lg hover:bg-slate-200/50 dark:hover:bg-slate-800/50 text-slate-500 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors"
                                            title="Edit"
                                        >
                                            <i data-lucide="edit" class="w-4 h-4"></i>
                                        </button>
                                        <button 
                                            onclick="confirm('Hapus kategori ini? Semua produk yang tersambung akan dicegah terhapus secara berantai.') || event.stopImmediatePropagation()"
                                            wire:click="deleteCategory({{ $category->id }})"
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
                                <td colspan="4" class="py-12 text-center text-slate-400 flex-col gap-2">
                                    <i data-lucide="info" class="w-8 h-8 opacity-40 mx-auto mb-2"></i>
                                    <span>Tidak ada kategori produk yang ditemukan.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $categories->links() }}
            </div>
        </div>
    @endif


    <!-- PRODUCT CRUD MODAL -->
    @if($productModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4 sm:p-6">
            <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity" wire:click="$set('productModalOpen', false)"></div>
            <div class="relative w-full max-w-lg rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800/80 shadow-2xl p-6 overflow-hidden">
                <h3 class="text-lg font-bold mb-4">{{ $productId ? 'Ubah Roti' : 'Tambah Roti Baru' }}</h3>
                <form wire:submit.prevent="saveProduct" class="space-y-4 text-sm">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">KODE PRODUK</label>
                            <input type="text" wire:model="kode_produk" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0" required readonly>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">NAMA PRODUK</label>
                            <input type="text" wire:model="nama_produk" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0" placeholder="Roti Tawar Kupas" required>
                            @error('nama_produk') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-slate-400 mb-1">KATEGORI</label>
                            <select wire:model="category_id" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">BERAT (GR)</label>
                            <input type="number" step="0.1" wire:model="berat" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0" placeholder="100" required>
                            @error('berat') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">HARGA JUAL</label>
                            <input type="number" wire:model="harga_jual" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0" placeholder="9000" required>
                            @error('harga_jual') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1">STATUS</label>
                            <select wire:model="status" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0">
                                <option value="aktif">Aktif</option>
                                <option value="non-aktif">Non-aktif</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">DESKRIPSI</label>
                        <textarea wire:model="deskripsi" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 h-20" placeholder="Deskripsi roti..."></textarea>
                    </div>

                    <div class="flex justify-end gap-2 pt-4">
                        <button type="button" wire:click="$set('productModalOpen', false)" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 font-bold">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- CATEGORY CRUD MODAL -->
    @if($categoryModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4 sm:p-6">
            <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity" wire:click="$set('categoryModalOpen', false)"></div>
            <div class="relative w-full max-w-md rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800/80 shadow-2xl p-6 overflow-hidden">
                <h3 class="text-lg font-bold mb-4">{{ $categoryId ? 'Ubah Kategori' : 'Tambah Kategori Baru' }}</h3>
                <form wire:submit.prevent="saveCategory" class="space-y-4 text-sm">
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">NAMA KATEGORI</label>
                        <input type="text" wire:model="nama_kategori" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0" placeholder="Roti Tawar" required>
                        @error('nama_kategori') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">DESKRIPSI</label>
                        <textarea wire:model="cat_deskripsi" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 h-24" placeholder="Deskripsi kategori..."></textarea>
                    </div>

                    <div class="flex justify-end gap-2 pt-4">
                        <button type="button" wire:click="$set('categoryModalOpen', false)" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 font-bold">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- RECIPE/FORMULA CONFIGURATION MODAL -->
    @if($recipeModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4 sm:p-6">
            <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity" wire:click="$set('recipeModalOpen', false)"></div>
            <div class="relative w-full max-w-2xl rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800/80 shadow-2xl p-6 overflow-hidden flex flex-col max-h-[90vh]">
                
                <!-- Modal Header -->
                <div class="flex justify-between items-center pb-4 border-b border-slate-200/80 dark:border-slate-800/80 mb-4 flex-shrink-0">
                    <div>
                        <h3 class="text-lg font-bold">Formula Resep (Per Pcs Roti)</h3>
                        <p class="text-xs text-indigo-500 font-semibold mt-1">{{ $selectedProductForRecipe->nama_produk }} ({{ $selectedProductForRecipe->kode_produk }})</p>
                    </div>
                    <button wire:click="$set('recipeModalOpen', false)" class="p-1 rounded-lg hover:bg-slate-200/50 dark:hover:bg-slate-800/50 transition-colors">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Add Ingredient Form -->
                <div class="p-4 bg-slate-50 dark:bg-slate-950/40 rounded-2xl mb-6 flex-shrink-0">
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Tambah Bahan Baku Ke Resep</h4>
                    <form wire:submit.prevent="addRecipeItem" class="flex flex-col sm:flex-row items-end gap-3 text-sm">
                        <!-- Select Raw Material -->
                        <div class="flex-1 w-full">
                            <label class="block text-xs font-semibold text-slate-400 mb-1">BAHAN BAKU</label>
                            <select wire:model.live="raw_material_id" wire:change="updateRecipeSatuan" class="w-full bg-white dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 text-sm">
                                @foreach($rawMaterials as $mat)
                                    <option value="{{ $mat->id }}">{{ $mat->nama_bahan }} ({{ $mat->kode_bahan }})</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Qty -->
                        <div class="w-full sm:w-32">
                            <label class="block text-xs font-semibold text-slate-400 mb-1">JUMLAH ({{ $recipe_satuan }})</label>
                            <input type="number" step="0.0001" wire:model="recipe_jumlah" class="w-full bg-white dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 text-sm" placeholder="Jumlah" required>
                        </div>

                        <!-- Button -->
                        <button type="submit" class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-2.5 px-4 rounded-xl text-sm flex items-center justify-center gap-1.5">
                            <i data-lucide="plus" class="w-4 h-4"></i> Tambah
                        </button>
                    </form>
                </div>

                <!-- Ingredients Table (Scrollable Content) -->
                <div class="flex-1 overflow-y-auto mb-4 min-h-[150px]">
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Bahan Baku Saat Ini</h4>
                    <table class="w-full text-sm text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200/50 dark:border-slate-800/50 text-xs text-slate-400 uppercase font-semibold">
                                <th class="py-2.5 px-3">Kode</th>
                                <th class="py-2.5 px-3">Nama Bahan Baku</th>
                                <th class="py-2.5 px-3 text-right">Kebutuhan (Per Pcs)</th>
                                <th class="py-2.5 px-3 text-center">Hapus</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800/30">
                            @forelse($selectedProductForRecipe->recipes as $item)
                                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/10">
                                    <td class="py-2.5 px-3 font-mono text-slate-400 text-xs">{{ $item->rawMaterial->kode_bahan }}</td>
                                    <td class="py-2.5 px-3 font-semibold">{{ $item->rawMaterial->nama_bahan }}</td>
                                    <td class="py-2.5 px-3 text-right font-bold text-slate-600 dark:text-slate-300">
                                        {{ number_format($item->jumlah, 4, ',', '.') }} {{ $item->satuan }}
                                    </td>
                                    <td class="py-2.5 px-3 text-center">
                                        <button 
                                            wire:click="removeRecipeItem({{ $item->id }})"
                                            class="p-1 rounded hover:bg-rose-500/10 text-rose-500 transition-colors"
                                            title="Hapus dari resep"
                                        >
                                            <i data-lucide="trash" class="w-4 h-4"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-xs text-slate-400 flex flex-col items-center gap-1">
                                        <i data-lucide="flask-conical" class="w-6 h-6 opacity-30"></i>
                                        <span>Resep produk ini masih kosong. Silahkan tambahkan bahan baku di atas.</span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Footer Summary -->
                <div class="border-t border-slate-200/80 dark:border-slate-800/80 pt-4 flex-shrink-0 flex items-center justify-between text-xs text-slate-400 font-medium">
                    <span>Mempengaruhi pemotongan otomatis bahan baku saat eksekusi produksi.</span>
                    <button type="button" wire:click="$set('recipeModalOpen', false)" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 font-bold">
                        Selesai
                    </button>
                </div>

            </div>
        </div>
    @endif

</div>
