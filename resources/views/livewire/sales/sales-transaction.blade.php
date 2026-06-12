<div class="flex flex-col xl:flex-row gap-6 h-[calc(100vh-8.5rem)] overflow-hidden">
    
    <!-- CSS block to handle premium clean print receive formatting -->
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            #printable-invoice, #printable-invoice * {
                visibility: visible;
            }
            #printable-invoice {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                background: white !important;
                color: black !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>

    <!-- LEFT PANEL: PRODUCT ETALASE (2/3 width) -->
    <div class="flex-1 flex flex-col h-full overflow-hidden">
        <!-- Search bar -->
        <div class="glass-panel p-4 rounded-2xl mb-4 flex-shrink-0 flex items-center justify-between gap-4">
            <div class="relative w-full sm:w-80">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </span>
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="search"
                    class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-xl py-2 px-10 text-sm focus:outline-none transition-all placeholder:text-slate-400"
                    placeholder="Ketik kode atau nama produk..."
                >
            </div>
            <span class="text-xs text-slate-400 font-semibold">POS Penjualan</span>
        </div>

        <!-- Products Grid (Scrollable) -->
        <div class="flex-1 overflow-y-auto pr-1">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($products as $prod)
                    @php
                        $stock = $availableStocks[$prod->id] ?? 0;
                        $isOutOfStock = $stock <= 0;
                    @endphp
                    <div 
                        @if(!$isOutOfStock) wire:click="addToCart({{ $prod->id }})" @endif
                        class="p-4 rounded-2xl border border-slate-200/60 dark:border-slate-800/60 transition-all flex flex-col justify-between h-44 select-none
                            {{ $isOutOfStock ? 'opacity-50 bg-slate-100/50 dark:bg-slate-900/30 cursor-not-allowed' : 'bg-white dark:bg-slate-900 hover:border-indigo-500 hover:shadow-md cursor-pointer group' }}
                        "
                    >
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase bg-slate-100 dark:bg-slate-800 text-slate-500">
                                    {{ $prod->category->nama_kategori }}
                                </span>
                                <h4 class="font-bold text-sm mt-1.5 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">{{ $prod->nama_produk }}</h4>
                            </div>
                            <span class="font-mono text-[9px] font-bold text-slate-400">{{ $prod->kode_produk }}</span>
                        </div>

                        <div class="border-t border-slate-100 dark:border-slate-800/40 pt-2.5 mt-2.5 flex justify-between items-end">
                            <div>
                                <span class="block text-[9px] text-slate-400">Harga Jual</span>
                                <span class="text-base font-black text-slate-700 dark:text-slate-200">
                                    Rp {{ number_format($prod->harga_jual, 0, ',', '.') }}
                                </span>
                            </div>
                            <div class="text-right">
                                @if($isOutOfStock)
                                    <span class="px-2 py-1 rounded bg-rose-500/10 text-rose-500 font-bold text-[10px]">
                                        Habis
                                    </span>
                                @else
                                    <span class="block text-[9px] text-slate-400">Stok Ready</span>
                                    <span class="text-sm font-bold text-emerald-600 dark:text-emerald-400">{{ number_format($stock, 0, ',', '.') }} Pcs</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="mt-4">
                {{ $products->links() }}
            </div>
        </div>
    </div>

    <!-- RIGHT PANEL: SHOPPING CART (1/3 width) -->
    <div class="w-full xl:w-96 glass-panel rounded-2xl p-5 flex flex-col justify-between h-full overflow-hidden">
        
        <!-- Cart Header -->
        <div class="flex justify-between items-center pb-3 border-b border-slate-200/80 dark:border-slate-800/80 flex-shrink-0">
            <h3 class="font-extrabold text-base flex items-center gap-2">
                <i data-lucide="shopping-cart" class="w-5 h-5 text-indigo-500"></i>
                Keranjang Belanja
            </h3>
            <button 
                wire:click="clearCart"
                class="text-xs font-semibold text-rose-500 hover:underline"
                @if(empty($cart)) disabled style="opacity: 0.5; text-decoration: none;" @endif
            >
                Kosongkan
            </button>
        </div>

        <!-- Scrollable Cart Items -->
        <div class="flex-1 overflow-y-auto py-3 space-y-3 pr-1">
            @forelse($cart as $id => $item)
                <div class="flex items-center gap-3 p-3 bg-slate-50 dark:bg-slate-900/40 rounded-xl border border-slate-100 dark:border-slate-800/40 text-xs">
                    <!-- Name & Subtotal -->
                    <div class="flex-1 min-w-0">
                        <p class="font-bold truncate text-slate-700 dark:text-slate-300">{{ $item['name'] }}</p>
                        <p class="text-slate-400 text-[10px] mt-0.5">Rp {{ number_format($item['price'], 0, ',', '.') }} x {{ $item['qty'] }}</p>
                        <p class="font-bold text-emerald-600 mt-1">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                    </div>

                    <!-- Quantity Input Controls -->
                    <div class="flex items-center gap-1">
                        <button 
                            wire:click="updateQty({{ $id }}, {{ $item['qty'] - 1 }})"
                            class="w-6 h-6 rounded bg-slate-200/50 dark:bg-slate-800/50 hover:bg-slate-350 dark:hover:bg-slate-750 flex items-center justify-center font-bold text-sm"
                        >-</button>
                        <span class="w-8 text-center font-bold">{{ $item['qty'] }}</span>
                        <button 
                            wire:click="updateQty({{ $id }}, {{ $item['qty'] + 1 }})"
                            class="w-6 h-6 rounded bg-slate-200/50 dark:bg-slate-800/50 hover:bg-slate-350 dark:hover:bg-slate-750 flex items-center justify-center font-bold text-sm"
                        >+</button>
                    </div>

                    <!-- Delete button -->
                    <button 
                        wire:click="removeFromCart({{ $id }})"
                        class="p-1.5 rounded hover:bg-rose-500/10 text-rose-500"
                        title="Hapus item"
                    >
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </div>
            @empty
                <div class="py-12 text-center text-slate-400 flex flex-col items-center gap-2">
                    <i data-lucide="shopping-bag" class="w-8 h-8 opacity-30"></i>
                    <span>Keranjang masih kosong. Klik roti di sebelah kiri untuk memasukkan item.</span>
                </div>
            @endforelse
        </div>

        <!-- Cart Footer Form (Checkout) -->
        <div class="border-t border-slate-200/80 dark:border-slate-800/80 pt-4 flex-shrink-0 space-y-3">
            
            <div class="grid grid-cols-2 gap-3">
                <!-- Select Customer -->
                <div>
                    <label class="block text-[10px] font-semibold text-slate-400 mb-1 uppercase">Pelanggan</label>
                    <select wire:model="customer_id" class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-lg py-2 px-2.5 text-xs focus:outline-none">
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->nama }}</option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Date -->
                <div>
                    <label class="block text-[10px] font-semibold text-slate-400 mb-1 uppercase">Tanggal</label>
                    <input type="date" wire:model="tanggal" class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-lg py-1.5 px-2 text-xs focus:outline-none" required>
                </div>
            </div>

            <!-- Total display -->
            <div class="flex justify-between items-center py-2 px-3 bg-slate-100/50 dark:bg-slate-950/20 rounded-xl border border-slate-200/30">
                <span class="text-xs font-semibold text-slate-400">Total Pembayaran</span>
                <span class="text-lg font-black text-emerald-600 dark:text-emerald-400">Rp {{ number_format($cartTotal, 0, ',', '.') }}</span>
            </div>

            <button 
                wire:click="checkout"
                class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3 px-4 rounded-xl shadow shadow-indigo-600/10 transition-colors flex items-center justify-center gap-1.5"
                @if(empty($cart)) disabled style="opacity: 0.5; cursor: not-allowed;" @endif
            >
                <i data-lucide="credit-card" class="w-4.5 h-4.5"></i> Proses Checkout
            </button>
        </div>
    </div>


    <!-- PRINTABLE INVOICE RECEIPT DIALOG -->
    @if($printModalOpen && $invoiceToPrint)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4 sm:p-6 no-print">
            <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity" wire:click="closeReceipt"></div>
            
            <div class="relative w-full max-w-md rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800/80 shadow-2xl p-6 overflow-hidden">
                
                <!-- Receipt for screen preview -->
                <div id="printable-invoice" class="p-4 bg-white dark:bg-slate-950 rounded-xl text-black dark:text-slate-100 text-xs border border-slate-200/40 font-mono shadow-inner max-h-[70vh] overflow-y-auto">
                    <!-- Header -->
                    <div class="text-center space-y-1 pb-4 border-b border-dashed border-slate-300 dark:border-slate-800">
                        <h3 class="text-base font-black tracking-widest">BAKERY DELIGHT</h3>
                        <p class="text-[10px] text-slate-500">Jl. Bakery Industri Raya No. 123</p>
                        <p class="text-[10px] text-slate-500">Telp: (031) 555-8888</p>
                    </div>

                    <!-- Metadata -->
                    <div class="py-3 space-y-1 text-[11px] border-b border-dashed border-slate-300 dark:border-slate-800">
                        <div class="flex justify-between">
                            <span>No. Faktur:</span>
                            <span class="font-bold">{{ $invoiceToPrint->nomor_penjualan }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Tanggal:</span>
                            <span>{{ \Carbon\Carbon::parse($invoiceToPrint->tanggal)->format('d-m-Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Pelanggan:</span>
                            <span class="font-bold">{{ $invoiceToPrint->customer->nama }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Kasir:</span>
                            <span>{{ $invoiceToPrint->creator->name }}</span>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <div class="py-3 border-b border-dashed border-slate-300 dark:border-slate-800">
                        <table class="w-full">
                            <thead>
                                <tr class="text-[10px] text-slate-500 text-left border-b border-slate-200/50 pb-1">
                                    <th class="pb-1">Nama Roti</th>
                                    <th class="pb-1 text-center">Qty</th>
                                    <th class="pb-1 text-right">Harga</th>
                                    <th class="pb-1 text-right">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($invoiceToPrint->items as $item)
                                    <tr class="text-[10px]">
                                        <td class="py-1.5 font-bold">{{ $item->productInventory->product->nama_produk }}</td>
                                        <td class="py-1.5 text-center">{{ number_format($item->qty, 0) }}</td>
                                        <td class="py-1.5 text-right">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                        <td class="py-1.5 text-right font-black">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Total -->
                    <div class="pt-4 flex justify-between items-center text-sm font-black">
                        <span>TOTAL AKHIR:</span>
                        <span>Rp {{ number_format($invoiceToPrint->total, 0, ',', '.') }}</span>
                    </div>

                    <div class="text-center pt-6 text-[9px] text-slate-500 space-y-1 border-t border-dashed border-slate-200 mt-4">
                        <p>Terima kasih atas pembelian Anda!</p>
                        <p>Roti sehat dibuat segar setiap hari.</p>
                    </div>
                </div>

                <!-- Print Buttons (Hides during print) -->
                <div class="flex justify-end gap-2 pt-5 border-t border-slate-100 dark:border-slate-800 mt-5 no-print">
                    <button type="button" wire:click="closeReceipt" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 font-bold text-xs">
                        Tutup
                    </button>
                    <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs flex items-center gap-1.5 shadow-md shadow-indigo-600/10">
                        <i data-lucide="printer" class="w-4 h-4"></i> Cetak Struk
                    </button>
                </div>

            </div>
        </div>
    @endif

</div>
