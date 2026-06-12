<div>
    <h2 class="text-xl font-bold text-white mb-6">Masuk Ke Akun Anda</h2>

    <form wire:submit.prevent="login" class="space-y-5">
        <!-- Email -->
        <div>
            <label for="email" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Alamat Email</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500">
                    <i data-lucide="mail" class="w-5 h-5"></i>
                </span>
                <input 
                    type="email" 
                    id="email" 
                    wire:model.defer="email"
                    class="w-full bg-slate-950/40 border border-slate-800 focus:border-indigo-500 rounded-2xl py-3 pl-11 pr-4 text-white text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500 transition-all placeholder:text-slate-600"
                    placeholder="nama@perusahaan.com"
                    required
                >
            </div>
            @error('email') 
                <span class="text-xs text-rose-400 mt-1.5 block font-medium">{{ $message }}</span> 
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Kata Sandi</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500">
                    <i data-lucide="lock" class="w-5 h-5"></i>
                </span>
                <input 
                    type="password" 
                    id="password" 
                    wire:model.defer="password"
                    class="w-full bg-slate-950/40 border border-slate-800 focus:border-indigo-500 rounded-2xl py-3 pl-11 pr-4 text-white text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500 transition-all placeholder:text-slate-600"
                    placeholder="••••••••"
                    required
                >
            </div>
            @error('password') 
                <span class="text-xs text-rose-400 mt-1.5 block font-medium">{{ $message }}</span> 
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between text-xs">
            <label class="flex items-center text-slate-400 cursor-pointer select-none">
                <input 
                    type="checkbox" 
                    wire:model="remember"
                    class="rounded bg-slate-950 border-slate-800 text-indigo-600 focus:ring-indigo-500/20 mr-2 h-4 w-4"
                >
                Ingat Saya
            </label>
            <a href="#" class="text-indigo-400 hover:underline">Lupa Sandi?</a>
        </div>

        <!-- Submit Button -->
        <button 
            type="submit" 
            class="w-full bg-indigo-600 hover:bg-indigo-500 active:bg-indigo-700 text-white font-bold py-3 px-4 rounded-2xl shadow-lg shadow-indigo-600/20 hover:shadow-indigo-600/30 transition-all duration-200 flex items-center justify-center gap-2 group relative overflow-hidden"
            wire:loading.attr="disabled"
        >
            <span wire:loading.remove class="flex items-center justify-center gap-2">
                Masuk
                <i data-lucide="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
            </span>
            <span wire:loading class="flex items-center justify-center gap-2">
                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Memproses...
            </span>
        </button>
    </form>

    <!-- Demo Accounts Toggle Info -->
    <div class="mt-8 border-t border-slate-800/80 pt-6">
        <h4 class="text-xs font-semibold text-slate-400 mb-3 uppercase tracking-wider">Akun Demo Pengujian:</h4>
        <div class="space-y-2 max-h-32 overflow-y-auto pr-1">
            <div class="text-[11px] text-slate-500 flex justify-between bg-slate-950/20 p-2 rounded-xl border border-slate-800/20">
                <span class="font-bold text-slate-400">Super Admin:</span>
                <span>admin@bakery.com</span>
            </div>
            <div class="text-[11px] text-slate-500 flex justify-between bg-slate-950/20 p-2 rounded-xl border border-slate-800/20">
                <span class="font-bold text-slate-400">Owner:</span>
                <span>owner@bakery.com</span>
            </div>
            <div class="text-[11px] text-slate-500 flex justify-between bg-slate-950/20 p-2 rounded-xl border border-slate-800/20">
                <span class="font-bold text-slate-400">M. Produksi:</span>
                <span>manager@bakery.com</span>
            </div>
            <div class="text-[11px] text-slate-500 flex justify-between bg-slate-950/20 p-2 rounded-xl border border-slate-800/20">
                <span class="font-bold text-slate-400">Staff Produksi:</span>
                <span>staff@bakery.com</span>
            </div>
            <div class="text-[11px] text-slate-500 flex justify-between bg-slate-950/20 p-2 rounded-xl border border-slate-800/20">
                <span class="font-bold text-slate-400">Gudang:</span>
                <span>gudang@bakery.com</span>
            </div>
            <div class="text-[11px] text-slate-500 flex justify-between bg-slate-950/20 p-2 rounded-xl border border-slate-800/20">
                <span class="font-bold text-slate-400">QC:</span>
                <span>qc@bakery.com</span>
            </div>
            <div class="text-[11px] text-slate-500 flex justify-between bg-slate-950/20 p-2 rounded-xl border border-slate-800/20">
                <span class="font-bold text-slate-400">Kasir:</span>
                <span>kasir@bakery.com</span>
            </div>
        </div>
        <div class="text-[10px] text-center text-slate-600 mt-3">Kata Sandi semua akun: <span class="font-mono font-bold text-slate-500">password</span></div>
    </div>
</div>
