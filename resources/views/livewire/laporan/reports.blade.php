<div>
    <!-- CSS block to handle premium clean print report formatting -->
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            #printable-report, #printable-report * {
                visibility: visible;
            }
            #printable-report {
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

    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6 no-print">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Laporan & Analisis Biaya</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Analisis margin keuntungan HPP produk, pelacakan bahan baku, penjualan, dan stok.</p>
        </div>
        <div class="flex gap-2">
            <button 
                wire:click="exportPdf" 
                wire:loading.attr="disabled"
                class="px-4 py-2.5 rounded-xl bg-slate-200 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 font-bold text-slate-700 dark:text-slate-300 text-sm flex items-center gap-1.5 disabled:opacity-50"
            >
                <i data-lucide="file-text" class="w-4 h-4" wire:loading.remove wire:target="exportPdf"></i>
                <svg class="animate-spin -ml-1 mr-1.5 h-4 w-4 text-slate-700 dark:text-slate-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" wire:loading wire:target="exportPdf" style="display: none;">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Unduh PDF</span>
            </button>
            <button 
                wire:click="exportExcel" 
                class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-sm flex items-center gap-1.5"
            >
                <i data-lucide="file-spreadsheet" class="w-4 h-4"></i> Ekspor Excel
            </button>
        </div>
    </div>

    <!-- REPORT TABS (Hides during print) -->
    <div class="flex flex-wrap gap-2 mb-6 border-b border-slate-200/50 dark:border-slate-800/50 pb-4 no-print select-none">
        <button wire:click="$set('activeReport', 'hpp')" class="px-4 py-2 rounded-xl text-xs font-bold transition-all
            {{ $activeReport === 'hpp' ? 'bg-indigo-600 text-white shadow' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-900' }}
        ">HPP & Margin</button>
        <button wire:click="$set('activeReport', 'produksi')" class="px-4 py-2 rounded-xl text-xs font-bold transition-all
            {{ $activeReport === 'produksi' ? 'bg-indigo-600 text-white shadow' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-900' }}
        ">Laporan Produksi</button>
        <button wire:click="$set('activeReport', 'bahan')" class="px-4 py-2 rounded-xl text-xs font-bold transition-all
            {{ $activeReport === 'bahan' ? 'bg-indigo-600 text-white shadow' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-900' }}
        ">Pemakaian Bahan</button>
        <button wire:click="$set('activeReport', 'qc')" class="px-4 py-2 rounded-xl text-xs font-bold transition-all
            {{ $activeReport === 'qc' ? 'bg-indigo-600 text-white shadow' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-900' }}
        ">Laporan QC</button>
        <button wire:click="$set('activeReport', 'penjualan')" class="px-4 py-2 rounded-xl text-xs font-bold transition-all
            {{ $activeReport === 'penjualan' ? 'bg-indigo-600 text-white shadow' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-900' }}
        ">Laporan Penjualan</button>
        <button wire:click="$set('activeReport', 'stok')" class="px-4 py-2 rounded-xl text-xs font-bold transition-all
            {{ $activeReport === 'stok' ? 'bg-indigo-600 text-white shadow' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-900' }}
        ">Laporan Stok</button>
    </div>

    <!-- FILTER PANEL (Hides during print) -->
    @if($activeReport !== 'stok')
        <div class="glass-panel p-5 rounded-2xl mb-6 grid grid-cols-1 sm:grid-cols-4 gap-4 no-print text-xs">
            <!-- Date range -->
            <div>
                <label class="block text-slate-400 font-semibold mb-1.5 uppercase">TANGGAL MULAI</label>
                <input type="date" wire:model.live="startDate" class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-lg py-2 px-3 text-xs focus:outline-none">
            </div>
            <div>
                <label class="block text-slate-400 font-semibold mb-1.5 uppercase">TANGGAL SELESAI</label>
                <input type="date" wire:model.live="endDate" class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-lg py-2 px-3 text-xs focus:outline-none">
            </div>

            <!-- Contextual Filters -->
            @if($activeReport === 'produksi' || $activeReport === 'hpp')
                <div>
                    <label class="block text-slate-400 font-semibold mb-1.5 uppercase">PRODUK</label>
                    <select wire:model.live="filterProduct" class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-lg py-2 px-3 text-xs focus:outline-none">
                        <option value="">Semua Produk</option>
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}">{{ $prod->nama_produk }}</option>
                        @endforeach
                    </select>
                </div>
                @if($activeReport === 'produksi')
                    <div>
                        <label class="block text-slate-400 font-semibold mb-1.5 uppercase">SHIFT</label>
                        <select wire:model.live="filterShift" class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-lg py-2 px-3 text-xs focus:outline-none">
                            <option value="">Semua Shift</option>
                            <option value="pagi">Pagi</option>
                            <option value="siang">Siang</option>
                            <option value="malam">Malam</option>
                        </select>
                    </div>
                @endif
            @endif

            @if($activeReport === 'bahan')
                <div>
                    <label class="block text-slate-400 font-semibold mb-1.5 uppercase">BAHAN BAKU</label>
                    <select wire:model.live="filterMaterial" class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-lg py-2 px-3 text-xs focus:outline-none">
                        <option value="">Semua Bahan</option>
                        @foreach($rawMaterials as $mat)
                            <option value="{{ $mat->id }}">{{ $mat->nama_bahan }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            @if($activeReport === 'qc')
                <div>
                    <label class="block text-slate-400 font-semibold mb-1.5 uppercase">HASIL QC</label>
                    <select wire:model.live="filterQcStatus" class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-lg py-2 px-3 text-xs focus:outline-none">
                        <option value="">Semua Status</option>
                        <option value="Lulus">Lulus</option>
                        <option value="Rework">Rework</option>
                        <option value="Reject">Reject</option>
                    </select>
                </div>
            @endif

            @if($activeReport === 'penjualan')
                <div>
                    <label class="block text-slate-400 font-semibold mb-1.5 uppercase">PELANGGAN</label>
                    <select wire:model.live="filterCustomer" class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-lg py-2 px-3 text-xs focus:outline-none">
                        <option value="">Semua Pelanggan</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->nama }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
        </div>
    @endif

    <!-- PRINTABLE REPORT WRAPPER -->
    <div id="printable-report" class="glass-panel p-6 rounded-2xl">
        
        <!-- Print Header -->
        <div class="hidden print:block text-center border-b pb-4 mb-6">
            <h2 class="text-xl font-bold uppercase tracking-wider">Laporan Bakery Delight</h2>
            <p class="text-xs text-slate-500">
                Jenis Laporan: {{ strtoupper($activeReport) }} | Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s.d {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
            </p>
        </div>

        <!-- TAB CONTENT: HPP & MARGINS -->
        @if($activeReport === 'hpp')
            <div class="space-y-6">
                <div>
                    <h3 class="text-base font-bold mb-1">Analisis HPP & Margin Roti</h3>
                    <p class="text-xs text-slate-400 no-print">Biaya produksi riil gabungan bahan baku aktual, overhead, dan tenaga kerja per produk.</p>
                </div>
                
                <table class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200/50 dark:border-slate-800/50 text-xs text-slate-400 uppercase font-semibold">
                            <th class="py-2.5 px-3">Kode Roti</th>
                            <th class="py-2.5 px-3">Nama Roti</th>
                            <th class="py-2.5 px-3">Kategori</th>
                            <th class="py-2.5 px-3 text-right">Berat (gr)</th>
                            <th class="py-2.5 px-3 text-right">Rata-Rata HPP</th>
                            <th class="py-2.5 px-3 text-right">Harga Jual</th>
                            <th class="py-2.5 px-3 text-right">Margin Keuntungan</th>
                            <th class="py-2.5 px-3 text-center">Produksi Terakhir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/30">
                        @foreach($this->getHppReportData() as $item)
                            @php
                                $avgHpp = (float) $item->avg_hpp;
                                $margin = $item->harga_jual > 0 ? (($item->harga_jual - $avgHpp) / $item->harga_jual) * 100 : 0;
                            @endphp
                            <tr class="hover:bg-slate-50/30 dark:hover:bg-slate-900/10">
                                <td class="py-2.5 px-3 font-mono text-slate-400 text-xs font-bold">{{ $item->kode_produk }}</td>
                                <td class="py-2.5 px-3 font-bold">{{ $item->nama_produk }}</td>
                                <td class="py-2.5 px-3 text-slate-400 text-xs">{{ $item->category->nama_kategori }}</td>
                                <td class="py-2.5 px-3 text-right">{{ number_format($item->berat, 0, ',', '.') }} gr</td>
                                <td class="py-2.5 px-3 text-right font-bold text-slate-700 dark:text-slate-300">
                                    @if($avgHpp > 0)
                                        Rp {{ number_format($avgHpp, 2, ',', '.') }}
                                    @else
                                        <span class="text-slate-400 font-medium text-xs">Belum Berjalan</span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-3 text-right font-bold text-slate-700 dark:text-slate-300">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                                <td class="py-2.5 px-3 text-right font-bold 
                                    {{ $margin > 30 ? 'text-emerald-500' : '' }}
                                    {{ $margin <= 30 && $margin > 10 ? 'text-amber-500' : '' }}
                                    {{ $margin <= 10 ? 'text-rose-500' : '' }}
                                ">
                                    @if($avgHpp > 0)
                                        {{ number_format($margin, 1, ',', '.') }}%
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="py-2.5 px-3 text-center text-xs text-slate-400">
                                    {{ $item->last_production_date ? \Carbon\Carbon::parse($item->last_production_date)->format('d/m/Y') : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <!-- TAB CONTENT: PRODUKSI -->
        @if($activeReport === 'produksi')
            <div class="space-y-4">
                <h3 class="text-base font-bold mb-1">Laporan Realisasi & Status Produksi</h3>
                <table class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200/50 dark:border-slate-800/50 text-xs text-slate-400 uppercase font-semibold">
                            <th class="py-2.5 px-3">No. Produksi</th>
                            <th class="py-2.5 px-3">Produk</th>
                            <th class="py-2.5 px-3">Tanggal</th>
                            <th class="py-2.5 px-3 text-center">Shift</th>
                            <th class="py-2.5 px-3 text-right">Target</th>
                            <th class="py-2.5 px-3 text-right">Sukses</th>
                            <th class="py-2.5 px-3 text-right">Reject</th>
                            <th class="py-2.5 px-3 text-right">HPP / Unit</th>
                            <th class="py-2.5 px-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/30">
                        @foreach($this->getProductionReportData() as $p)
                            <tr class="hover:bg-slate-50/30 dark:hover:bg-slate-900/10">
                                <td class="py-2.5 px-3 font-mono text-xs font-bold text-slate-400">{{ $p->nomor_produksi }}</td>
                                <td class="py-2.5 px-3 font-bold">{{ $p->product->nama_produk }}</td>
                                <td class="py-2.5 px-3 text-xs">{{ \Carbon\Carbon::parse($p->tanggal_produksi)->format('d/m/Y') }}</td>
                                <td class="py-2.5 px-3 text-center text-xs capitalize">{{ $p->shift }}</td>
                                <td class="py-2.5 px-3 text-right font-medium">{{ number_format($p->target_produksi, 0, ',', '.') }}</td>
                                <td class="py-2.5 px-3 text-right font-bold text-slate-600 dark:text-slate-350">{{ number_format($p->qty_berhasil, 0, ',', '.') }}</td>
                                <td class="py-2.5 px-3 text-right font-semibold text-rose-500">{{ number_format($p->qty_reject, 0, ',', '.') }}</td>
                                <td class="py-2.5 px-3 text-right font-bold text-slate-700 dark:text-slate-300">
                                    {{ $p->hpp_per_pcs > 0 ? 'Rp ' . number_format($p->hpp_per_pcs, 2, ',', '.') : '-' }}
                                </td>
                                <td class="py-2.5 px-3 text-center">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold border">
                                        {{ $p->status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <!-- TAB CONTENT: PEMAKAIAN BAHAN BAKU -->
        @if($activeReport === 'bahan')
            <div class="space-y-4">
                <h3 class="text-base font-bold mb-1">Laporan Akumulasi Pemakaian Bahan Baku</h3>
                <table class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200/50 dark:border-slate-800/50 text-xs text-slate-400 uppercase font-semibold">
                            <th class="py-2.5 px-3">Nama Bahan Baku</th>
                            <th class="py-2.5 px-3 text-right">Target Resep</th>
                            <th class="py-2.5 px-3 text-right">Realisasi Pengeluaran</th>
                            <th class="py-2.5 px-3 text-center">Satuan</th>
                            <th class="py-2.5 px-3 text-right">Rata-Rata Harga PO</th>
                            <th class="py-2.5 px-3 text-right">Total Biaya Bahan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/30">
                        @foreach($this->getMaterialReportData() as $item)
                            <tr class="hover:bg-slate-50/30 dark:hover:bg-slate-900/10">
                                <td class="py-2.5 px-3 font-bold">{{ $item->nama_bahan }}</td>
                                <td class="py-2.5 px-3 text-right text-slate-400">{{ number_format($item->total_resep, 2, ',', '.') }}</td>
                                <td class="py-2.5 px-3 text-right font-bold">{{ number_format($item->total_aktual, 2, ',', '.') }}</td>
                                <td class="py-2.5 px-3 text-center text-xs text-slate-400">{{ $item->satuan }}</td>
                                <td class="py-2.5 px-3 text-right font-medium">Rp {{ number_format($item->avg_harga, 2, ',', '.') }}</td>
                                <td class="py-2.5 px-3 text-right font-black text-emerald-600 dark:text-emerald-400">Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <!-- TAB CONTENT: QUALITY CONTROL -->
        @if($activeReport === 'qc')
            <div class="space-y-4">
                <h3 class="text-base font-bold mb-1">Laporan Audit Quality Control</h3>
                <table class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200/50 dark:border-slate-800/50 text-xs text-slate-400 uppercase font-semibold">
                            <th class="py-2.5 px-3">No. QC</th>
                            <th class="py-2.5 px-3">Jadwal Produksi</th>
                            <th class="py-2.5 px-3">Produk Roti</th>
                            <th class="py-2.5 px-3 text-center">Tanggal</th>
                            <th class="py-2.5 px-3 text-center">Kriteria Lolos (W/T/A/U/K)</th>
                            <th class="py-2.5 px-3 text-center">Hasil QC</th>
                            <th class="py-2.5 px-3">Catatan Inspeksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/30">
                        @foreach($this->getQcReportData() as $qc)
                            <tr class="hover:bg-slate-50/30 dark:hover:bg-slate-900/10">
                                <td class="py-2.5 px-3 font-mono text-xs font-bold text-slate-400">{{ $qc->nomor_qc }}</td>
                                <td class="py-2.5 px-3 font-mono text-xs">{{ $qc->production->nomor_produksi }}</td>
                                <td class="py-2.5 px-3 font-bold">{{ $qc->production->product->nama_produk }}</td>
                                <td class="py-2.5 px-3 text-center text-xs">{{ \Carbon\Carbon::parse($qc->tanggal)->format('d/m/Y') }}</td>
                                <td class="py-2.5 px-3 text-center font-bold text-[10px]">
                                    {{ $qc->warna ? 'Y' : 'T' }}/{{ $qc->tekstur ? 'Y' : 'T' }}/{{ $qc->aroma ? 'Y' : 'T' }}/{{ $qc->ukuran ? 'Y' : 'T' }}/{{ $qc->kemasan ? 'Y' : 'T' }}
                                </td>
                                <td class="py-2.5 px-3 text-center">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold border">
                                        {{ $qc->status }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-3 text-slate-500 dark:text-slate-400 text-xs max-w-xs truncate">{{ $qc->catatan ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <!-- TAB CONTENT: SALES PENJUALAN -->
        @if($activeReport === 'penjualan')
            <div class="space-y-4">
                <h3 class="text-base font-bold mb-1">Laporan Transaksi Penjualan Roti</h3>
                <table class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200/50 dark:border-slate-800/50 text-xs text-slate-400 uppercase font-semibold">
                            <th class="py-2.5 px-3">No. Penjualan</th>
                            <th class="py-2.5 px-3">Pelanggan</th>
                            <th class="py-2.5 px-3 text-center">Tanggal</th>
                            <th class="py-2.5 px-3">Rincian Roti & Qty</th>
                            <th class="py-2.5 px-3 text-right">Total Pembayaran</th>
                            <th class="py-2.5 px-3">Kasir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/30">
                        @foreach($this->getSalesReportData() as $sale)
                            <tr class="hover:bg-slate-50/30 dark:hover:bg-slate-900/10">
                                <td class="py-2.5 px-3 font-mono text-xs font-bold text-slate-400">{{ $sale->nomor_penjualan }}</td>
                                <td class="py-2.5 px-3 font-bold">{{ $sale->customer->nama }}</td>
                                <td class="py-2.5 px-3 text-center text-xs">{{ \Carbon\Carbon::parse($sale->tanggal)->format('d/m/Y') }}</td>
                                <td class="py-2.5 px-3">
                                    <div class="flex flex-col text-[11px] text-slate-500">
                                        @foreach($sale->items as $item)
                                            <span>- {{ $item->productInventory->product->nama_produk }} (x{{ number_format($item->qty, 0) }})</span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="py-2.5 px-3 text-right font-black text-emerald-600 dark:text-emerald-400">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                                <td class="py-2.5 px-3 text-slate-500 text-xs">{{ $sale->creator->name }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <!-- TAB CONTENT: STOK (SIDE BY SIDE TABLE) -->
        @if($activeReport === 'stok')
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Raw Materials Stock -->
                <div class="space-y-4">
                    <h3 class="text-base font-bold mb-1 flex items-center gap-1.5"><i data-lucide="boxes" class="w-4 h-4 text-indigo-500"></i> Stok Gudang Bahan Baku</h3>
                    <table class="w-full text-sm text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200/50 dark:border-slate-800/50 text-xs text-slate-400 uppercase font-semibold">
                                <th class="py-2 px-2">Bahan Baku</th>
                                <th class="py-2 px-2 text-right">Min Stok</th>
                                <th class="py-2 px-2 text-right">Sisa Stok</th>
                                <th class="py-2 px-2 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800/30">
                            @foreach($this->getStockBahanData() as $mat)
                                @php $isLow = $mat->stok_sekarang <= $mat->stok_minimum; @endphp
                                <tr class="text-xs">
                                    <td class="py-2.5 px-2 font-bold">{{ $mat->nama_bahan }}</td>
                                    <td class="py-2.5 px-2 text-right text-slate-400">{{ number_format($mat->stok_minimum, 0, ',', '.') }} {{ $mat->satuan }}</td>
                                    <td class="py-2.5 px-2 text-right font-black {{ $isLow ? 'text-rose-500' : 'text-slate-700 dark:text-slate-300' }}">{{ number_format($mat->stok_sekarang, 2, ',', '.') }} {{ $mat->satuan }}</td>
                                    <td class="py-2.5 px-2 text-center">
                                        <span class="px-1.5 py-0.5 rounded text-[8px] font-extrabold uppercase {{ $isLow ? 'bg-rose-50 text-rose-500' : 'bg-emerald-50 text-emerald-600' }}">
                                            {{ $isLow ? 'Kritis' : 'Aman' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Finished Goods Stock -->
                <div class="space-y-4">
                    <h3 class="text-base font-bold mb-1 flex items-center gap-1.5"><i data-lucide="cookie" class="w-4 h-4 text-emerald-500"></i> Stok Etalase Roti Jadi (FIFO)</h3>
                    <table class="w-full text-sm text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200/50 dark:border-slate-800/50 text-xs text-slate-400 uppercase font-semibold">
                                <th class="py-2 px-2">Batch Number</th>
                                <th class="py-2 px-2">Nama Roti</th>
                                <th class="py-2 px-2 text-center">Expired Date</th>
                                <th class="py-2 px-2 text-right">Stok Ready</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800/30">
                            @foreach($this->getStockProdukData() as $inv)
                                @php $isExpired = \Carbon\Carbon::parse($inv->expired_date)->isPast(); @endphp
                                <tr class="text-xs">
                                    <td class="py-2.5 px-2 font-mono text-slate-400 text-[10px] font-bold">{{ $inv->batch_number }}</td>
                                    <td class="py-2.5 px-2 font-bold">{{ $inv->product->nama_produk }}</td>
                                    <td class="py-2.5 px-2 text-center {{ $isExpired ? 'text-rose-500 font-bold' : 'text-slate-400' }}">{{ \Carbon\Carbon::parse($inv->expired_date)->format('d/m/Y') }}</td>
                                    <td class="py-2.5 px-2 text-right font-black text-slate-700 dark:text-slate-350">{{ number_format($inv->stok, 0, ',', '.') }} Pcs</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

    </div>

</div>
