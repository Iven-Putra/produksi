<div>
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Wizard Eksekusi Produksi</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Ikuti langkah terpandu untuk merealisasikan rencana produksi, validasi bahan baku, dan input hasil akhir.</p>
        </div>
        @if($step > 1)
            <button 
                wire:click="resetWizard"
                class="w-full md:w-auto bg-slate-200 hover:bg-slate-300 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-bold py-2.5 px-4 rounded-xl text-sm flex items-center justify-center gap-1.5"
            >
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke List
            </button>
        @endif
    </div>

    <!-- STEP TRACKER INDICATOR -->
    <div class="grid grid-cols-3 gap-3 mb-8 select-none">
        <div class="p-3 rounded-2xl flex flex-col md:flex-row items-center gap-3 border transition-colors
            {{ $step === 1 ? 'bg-indigo-600 border-indigo-600 text-white shadow' : 'glass-panel text-slate-400' }}
        ">
            <span class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm border-2
                {{ $step === 1 ? 'border-white bg-indigo-500' : 'border-slate-400' }}
            ">1</span>
            <div class="text-center md:text-left text-xs">
                <p class="font-bold">Langkah 1</p>
                <p class="text-[10px] opacity-80">Pilih Jadwal Aktif</p>
            </div>
        </div>

        <div class="p-3 rounded-2xl flex flex-col md:flex-row items-center gap-3 border transition-colors
            {{ $step === 2 ? 'bg-indigo-600 border-indigo-600 text-white shadow' : 'glass-panel text-slate-400' }}
        ">
            <span class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm border-2
                {{ $step === 2 ? 'border-white bg-indigo-500' : 'border-slate-400' }}
            ">2</span>
            <div class="text-center md:text-left text-xs">
                <p class="font-bold">Langkah 2</p>
                <p class="text-[10px] opacity-80">Validasi Bahan & Operator</p>
            </div>
        </div>

        <div class="p-3 rounded-2xl flex flex-col md:flex-row items-center gap-3 border transition-colors
            {{ $step === 3 ? 'bg-indigo-600 border-indigo-600 text-white shadow' : 'glass-panel text-slate-400' }}
        ">
            <span class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm border-2
                {{ $step === 3 ? 'border-white bg-indigo-500' : 'border-slate-400' }}
            ">3</span>
            <div class="text-center md:text-left text-xs">
                <p class="font-bold">Langkah 3</p>
                <p class="text-[10px] opacity-80">Catat Hasil & Selesai</p>
            </div>
        </div>
    </div>

    <!-- STEP CONTENT -->

    <!-- STEP 1: SELECT BATCH -->
    @if($step === 1)
        <div class="glass-panel p-6 rounded-2xl">
            <h3 class="text-lg font-bold mb-4">Pilih Antrean Jadwal Produksi Yang Akan Berjalan</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($activeProductions as $prod)
                    <div 
                        wire:click="selectProduction({{ $prod->id }})"
                        class="p-5 rounded-2xl border border-slate-200/60 dark:border-slate-800/60 hover:border-indigo-500 hover:bg-slate-50/50 dark:hover:bg-slate-900/10 cursor-pointer transition-all flex flex-col justify-between h-40 group relative overflow-hidden"
                    >
                        <div class="absolute -top-6 -right-6 w-16 h-16 bg-indigo-500/5 group-hover:scale-150 rounded-full transition-transform"></div>
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase border
                                    {{ $prod->status === 'Disetujui' ? 'bg-emerald-50 border-emerald-500/10 text-emerald-600 dark:text-emerald-400' : 'bg-indigo-50 border-indigo-500/10 text-indigo-600 dark:text-indigo-400' }}
                                ">
                                    {{ $prod->status }}
                                </span>
                                <h4 class="font-bold text-base mt-2 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">{{ $prod->product->nama_produk }}</h4>
                            </div>
                            <span class="font-mono text-[10px] font-bold text-slate-400">{{ $prod->nomor_produksi }}</span>
                        </div>
                        <div class="flex justify-between items-end border-t border-slate-100 dark:border-slate-800/40 pt-3 mt-3">
                            <div class="text-[10px] text-slate-400 space-y-1">
                                <p><i data-lucide="calendar" class="w-3 h-3 inline mr-1"></i> Rencana: {{ \Carbon\Carbon::parse($prod->tanggal_produksi)->format('d M Y') }}</p>
                                <p><i data-lucide="clock" class="w-3 h-3 inline mr-1"></i> Shift: <span class="capitalize">{{ $prod->shift }}</span></p>
                            </div>
                            <div class="text-right">
                                <span class="block text-[10px] text-slate-400">Target</span>
                                <span class="text-lg font-black text-slate-700 dark:text-slate-200">{{ number_format($prod->target_produksi, 0, ',', '.') }} Pcs</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 py-16 text-center text-slate-400 flex flex-col items-center gap-3">
                        <i data-lucide="calendar-x" class="w-12 h-12 opacity-30"></i>
                        <div>
                            <p class="font-bold">Tidak ada jadwal produksi aktif</p>
                            <p class="text-xs text-slate-400 mt-1">Silahkan buat dan setujui jadwal di menu <a href="{{ route('production.planner') }}" class="text-indigo-500 hover:underline">Rencana Produksi</a> terlebih dahulu.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    @endif

    <!-- STEP 2: VALIDATE MATERIALS & ENTER OPERATOR -->
    @if($step === 2)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left 2 Cols: Ingredient Stock check -->
            <div class="glass-panel p-6 rounded-2xl lg:col-span-2">
                <h3 class="text-lg font-bold mb-1">Cek Ketersediaan Bahan Baku</h3>
                <p class="text-xs text-slate-400 mb-6">Validasi apakah stok gudang mencukupi untuk memproses target sebanyak {{ number_format($selectedProduction->target_produksi, 0, ',', '.') }} Pcs.</p>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200/50 dark:border-slate-800/50 text-xs text-slate-400 uppercase font-semibold">
                                <th class="py-2.5 px-3">Bahan Baku</th>
                                <th class="py-2.5 px-3 text-right">Per Pcs</th>
                                <th class="py-2.5 px-3 text-right">Total Kebutuhan</th>
                                <th class="py-2.5 px-3 text-right">Stok Tersedia</th>
                                <th class="py-2.5 px-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800/30">
                            @php
                                $canStart = true;
                            @endphp
                            <!-- Loop through recipes dynamically for visual check -->
                            @foreach($selectedProduction->product->recipes as $recipe)
                                @php
                                    $required = $recipe->jumlah * $selectedProduction->target_produksi;
                                    $available = $recipe->rawMaterial->stok_sekarang;
                                    $sufficient = $available >= $required;
                                    if(!$sufficient) $canStart = false;
                                @endphp
                                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/10">
                                    <td class="py-3 px-3 font-semibold">{{ $recipe->rawMaterial->nama_bahan }}</td>
                                    <td class="py-3 px-3 text-right text-xs text-slate-400">{{ number_format($recipe->jumlah, 4, ',', '.') }} {{ $recipe->satuan }}</td>
                                    <td class="py-3 px-3 text-right font-bold">{{ number_format($required, 2, ',', '.') }} {{ $recipe->satuan }}</td>
                                    <td class="py-3 px-3 text-right font-medium {{ !$sufficient ? 'text-rose-500' : 'text-slate-500' }}">
                                        {{ number_format($available, 2, ',', '.') }} {{ $recipe->satuan }}
                                    </td>
                                    <td class="py-3 px-3 text-center">
                                        @if($sufficient)
                                            <span class="inline-flex items-center justify-center p-1 rounded-full bg-emerald-500/10 text-emerald-500 border border-emerald-500/10">
                                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center justify-center p-1 rounded-full bg-rose-500/10 text-rose-500 border border-rose-500/10" title="Stok Kurang!">
                                                <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Right 1 Col: Operator Form -->
            <div class="glass-panel p-6 rounded-2xl flex flex-col justify-between h-96">
                <div>
                    <h3 class="text-base font-bold mb-4">Informasi Work Order</h3>
                    <div class="space-y-4 text-xs">
                        <div class="bg-slate-50 dark:bg-slate-950/40 p-4 rounded-xl space-y-2 border border-slate-100 dark:border-slate-800/40">
                            <div class="flex justify-between">
                                <span class="text-slate-400">No. Produksi:</span>
                                <span class="font-mono font-bold">{{ $selectedProduction->nomor_produksi }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">Roti:</span>
                                <span class="font-bold">{{ $selectedProduction->product->nama_produk }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">Target Qty:</span>
                                <span class="font-bold">{{ number_format($selectedProduction->target_produksi, 0, ',', '.') }} Pcs</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5 uppercase">Operator Yang Bertugas</label>
                            <input 
                                type="text" 
                                wire:model="operator"
                                class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-xl py-3 px-3 text-sm focus:outline-none placeholder:text-slate-400 font-medium"
                                placeholder="Contoh: Joko, Slamet, & Siti"
                                required
                            >
                            @error('operator') <span class="text-xs text-rose-500 mt-1 block font-medium">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="pt-6 border-t border-slate-100 dark:border-slate-800/40 flex flex-col gap-2">
                    @if($canStart)
                        <button 
                            type="button"
                            wire:click="startWorkOrder"
                            class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3 px-4 rounded-xl shadow shadow-indigo-600/10 flex items-center justify-center gap-1.5"
                        >
                            <i data-lucide="play" class="w-4 h-4"></i> Mulai Work Order
                        </button>
                    @else
                        <div class="p-3 rounded-xl bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 border border-rose-500/10 text-center text-xs font-semibold leading-relaxed">
                            Work Order tidak dapat dimulai karena stok bahan baku kritis kurang.
                        </div>
                    @endif
                    <button 
                        type="button" 
                        wire:click="resetWizard" 
                        class="w-full bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 font-bold py-3 px-4 rounded-xl"
                    >
                        Batal
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- STEP 3: WORK ORDER IN PROGRESS & INPUT RESULTS -->
    @if($step === 3)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left 2 Cols: Output Forms & Custom Material Usage -->
            <div class="glass-panel p-6 rounded-2xl lg:col-span-2 space-y-6">
                <div>
                    <h3 class="text-lg font-bold mb-1">Catat Hasil Produksi Akhir</h3>
                    <p class="text-xs text-slate-400">Masukkan jumlah roti jadi yang berhasil lolos standar dan bahan baku aktual yang terpakai.</p>
                </div>

                <!-- Outputs form fields -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5 uppercase">Produk Jadi Berhasil (Pcs)</label>
                        <input 
                            type="number" 
                            wire:model="qty_berhasil"
                            class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-xl py-3 px-4 text-base font-bold focus:outline-none"
                            placeholder="195"
                            required
                        >
                        @error('qty_berhasil') <span class="text-xs text-rose-500 mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5 uppercase">Produk Reject/Gagal (Pcs)</label>
                        <input 
                            type="number" 
                            wire:model="qty_reject"
                            class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-xl py-3 px-4 text-base font-bold focus:outline-none text-rose-500"
                            placeholder="5"
                            required
                        >
                        @error('qty_reject') <span class="text-xs text-rose-500 mt-1 block font-medium">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Custom Material Usages (Actual vs Recipe) -->
                <div>
                    <div class="flex justify-between items-center mb-3">
                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pemakaian Bahan Baku Aktual (Disesuaikan)</h4>
                        <span class="text-[10px] text-slate-400">Sesuaikan jika ada sisa bahan baku berlebih/susut</span>
                    </div>
                    <div class="overflow-x-auto border border-slate-100 dark:border-slate-800/40 rounded-2xl">
                        <table class="w-full text-sm text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 dark:bg-slate-900/30 border-b border-slate-200/50 dark:border-slate-800/50 text-[10px] text-slate-400 uppercase font-semibold">
                                    <th class="py-2.5 px-3">Bahan Baku</th>
                                    <th class="py-2.5 px-3 text-right">Target Resep</th>
                                    <th class="py-2.5 px-3 text-right">Aktual Dipakai</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($selectedProduction->materials as $mat)
                                    <tr class="border-b border-slate-100 dark:border-slate-800/10">
                                        <td class="py-2.5 px-3 font-semibold text-xs">{{ $mat->rawMaterial->nama_bahan }}</td>
                                        <td class="py-2.5 px-3 text-right text-xs text-slate-400">{{ number_format($mat->qty_resep, 2, ',', '.') }} {{ $mat->rawMaterial->satuan }}</td>
                                        <td class="py-2 px-3 text-right">
                                            <div class="inline-flex items-center gap-1.5">
                                                <input 
                                                    type="number" 
                                                    step="0.01"
                                                    wire:model.defer="actualUsages.{{ $mat->raw_material_id }}"
                                                    class="w-24 bg-slate-100 dark:bg-slate-950 rounded py-1 px-2 border border-slate-200/50 dark:border-slate-800/50 text-right text-xs font-bold focus:outline-none focus:ring-1 focus:ring-indigo-500"
                                                    required
                                                >
                                                <span class="text-xs text-slate-400 w-6 text-left">{{ $mat->rawMaterial->satuan }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Notes -->
                <div>
                    <label class="block text-xs font-semibold text-slate-400 mb-1.5 uppercase">Catatan Realisasi Produksi</label>
                    <textarea 
                        wire:model="hasil_catatan"
                        class="w-full bg-slate-100 dark:bg-slate-900 border-0 focus:ring-1 focus:ring-indigo-500 rounded-xl py-2 px-3 text-sm focus:outline-none h-20"
                        placeholder="Contoh: Adonan roti mengembang sempurna, 3 roti gosong karena temperatur oven, dll..."
                    ></textarea>
                </div>
            </div>

            <!-- Right 1 Col: WO status details -->
            <div class="glass-panel p-6 rounded-2xl flex flex-col justify-between h-96">
                <div>
                    <h3 class="text-base font-bold mb-4">Work Order Terbuka</h3>
                    <div class="space-y-4 text-xs">
                        <div class="bg-indigo-50/50 dark:bg-indigo-950/20 p-4 rounded-xl space-y-2.5 border border-indigo-500/10">
                            <div class="flex justify-between">
                                <span class="text-slate-400">Jadwal ID:</span>
                                <span class="font-mono font-bold">{{ $selectedProduction->nomor_produksi }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">Nama Roti:</span>
                                <span class="font-bold">{{ $selectedProduction->product->nama_produk }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">Shift Kerja:</span>
                                <span class="capitalize font-bold">{{ $selectedProduction->shift }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">Operator:</span>
                                <span class="font-bold text-indigo-600 dark:text-indigo-400">{{ $operator }}</span>
                            </div>
                        </div>

                        <div class="text-center p-4 bg-slate-100 dark:bg-slate-900 rounded-xl border border-slate-200/50 dark:border-slate-800/50">
                            <span class="block text-[10px] text-slate-400 uppercase tracking-wider mb-1">Status Work Order</span>
                            <span class="text-sm font-extrabold text-indigo-600 dark:text-indigo-400 flex items-center justify-center gap-1">
                                <span class="relative flex h-2 w-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                                </span>
                                SEDANG BERJALAN
                            </span>
                        </div>
                    </div>
                </div>

                <div class="pt-6 border-t border-slate-100 dark:border-slate-800/40 flex flex-col gap-2">
                    <button 
                        type="button"
                        wire:click="completeProduction"
                        class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-3 px-4 rounded-xl shadow shadow-emerald-600/10 flex items-center justify-center gap-1.5"
                    >
                        <i data-lucide="check-circle" class="w-4 h-4"></i> Selesaikan Produksi
                    </button>
                    <button 
                        type="button" 
                        wire:click="resetWizard" 
                        class="w-full bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 font-bold py-3 px-4 rounded-xl"
                    >
                        Batal
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>
