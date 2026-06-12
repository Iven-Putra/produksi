<div>
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Daftar Pelanggan</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Kelola profil data pelanggan tetap untuk transaksi penjualan internal.</p>
        </div>
        <button 
            wire:click="openCustomerModal"
            class="w-full md:w-auto bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-2.5 px-4 rounded-xl shadow-md text-sm flex items-center justify-center gap-2 group"
        >
            <i data-lucide="user-plus" class="w-4 h-4 transition-transform group-hover:scale-115"></i>
            Tambah Pelanggan
        </button>
    </div>

    <!-- CUSTOMERS LIST -->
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
                    placeholder="Cari kode atau nama pelanggan..."
                >
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/50 dark:border-slate-800/50 text-xs text-slate-400 uppercase font-semibold">
                        <th class="py-3 px-4">Kode Pelanggan</th>
                        <th class="py-3 px-4">Nama Pelanggan</th>
                        <th class="py-3 px-4">Nomor Telepon</th>
                        <th class="py-3 px-4">Alamat Lengkap</th>
                        <th class="py-3 px-4 text-right">Total Belanja</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/30">
                    @forelse($customers as $c)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-900/10 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-slate-400 text-xs">{{ $c->kode_pelanggan }}</td>
                            <td class="py-3 px-4 font-semibold">{{ $c->nama }}</td>
                            <td class="py-3 px-4 font-medium">{{ $c->telepon ?? '-' }}</td>
                            <td class="py-3 px-4 text-slate-500 dark:text-slate-400 max-w-xs truncate">{{ $c->alamat ?? '-' }}</td>
                            <td class="py-3 px-4 text-right font-bold text-slate-700 dark:text-slate-300">
                                Rp {{ number_format($c->sales->sum('total'), 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button 
                                        wire:click="openCustomerModal({{ $c->id }})"
                                        class="p-1.5 rounded-lg hover:bg-slate-200/50 dark:hover:bg-slate-800/50 text-slate-500 hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors"
                                        title="Edit"
                                    >
                                        <i data-lucide="edit" class="w-4 h-4"></i>
                                    </button>
                                    <button 
                                        onclick="confirm('Hapus pelanggan ini?') || event.stopImmediatePropagation()"
                                        wire:click="deleteCustomer({{ $c->id }})"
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
                            <td colspan="6" class="py-12 text-center text-slate-400 flex-col gap-2">
                                <i data-lucide="info" class="w-8 h-8 opacity-40 mx-auto mb-2"></i>
                                <span>Tidak ada data pelanggan yang ditemukan.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $customers->links() }}
        </div>
    </div>


    <!-- CUSTOMER FORM DIALOG -->
    @if($customerModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto p-4 sm:p-6">
            <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity" wire:click="$set('customerModalOpen', false)"></div>
            <div class="relative w-full max-w-md rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800/80 shadow-2xl p-6 overflow-hidden">
                <h3 class="text-lg font-bold mb-4">{{ $customerId ? 'Ubah Data Pelanggan' : 'Tambah Pelanggan Baru' }}</h3>
                
                <form wire:submit.prevent="saveCustomer" class="space-y-4 text-sm">
                    <!-- Code -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">KODE PELANGGAN</label>
                        <input type="text" wire:model="kode_pelanggan" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:outline-none border-0 font-bold" readonly>
                    </div>

                    <!-- Name -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">NAMA LENGKAP</label>
                        <input type="text" wire:model="nama" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0" placeholder="Budi Santoso" required>
                        @error('nama') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">NOMOR TELEPON</label>
                        <input type="text" wire:model="telepon" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0" placeholder="08123456789">
                        @error('telepon') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Address -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1">ALAMAT LENGKAP</label>
                        <textarea wire:model="alamat" class="w-full bg-slate-100 dark:bg-slate-950 rounded-xl py-2 px-3 focus:ring-1 focus:ring-indigo-500 focus:outline-none border-0 h-20" placeholder="Alamat pengiriman / retail..."></textarea>
                        @error('alamat') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Actions -->
                    <div class="flex justify-end gap-2 pt-4">
                        <button type="button" wire:click="$set('customerModalOpen', false)" class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 font-bold">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold">Simpan Pelanggan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

</div>
