<!DOCTYPE html>
<html lang="id" x-data="{ 
    darkMode: localStorage.getItem('darkMode') === 'true',
    sidebarOpen: localStorage.getItem('sidebarOpen') !== 'false',
    commandPaletteOpen: false,
    notificationsOpen: false,
    toasts: [],
    addToast(message, type = 'info') {
        const id = Date.now();
        this.toasts.push({ id, message, type });
        setTimeout(() => {
            this.toasts = this.toasts.filter(t => t.id !== id);
        }, 4000);
    }
}" :class="{ 'dark': darkMode }" class="h-full bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-200 transition-colors duration-200">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Bakery ERP - Manajemen Produksi Roti' }}</title>
    
    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
        /* Custom scrollbar for premium feel */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }
        .dark ::-webkit-scrollbar-thumb {
            background: #334155;
        }
        /* Glassmorphism utility classes */
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
        .dark .glass-panel {
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="h-full overflow-hidden" @keydown.window.escape="commandPaletteOpen = false; notificationsOpen = false" @keydown.window.ctrl.k.prevent="commandPaletteOpen = !commandPaletteOpen" @toast.window="addToast($event.detail.message, $event.detail.type)">

    <div class="flex h-screen overflow-hidden">
        
        <!-- SIDEBAR -->
        <aside 
            :class="{ 'w-64': sidebarOpen, 'w-20': !sidebarOpen }"
            class="flex flex-col flex-shrink-0 h-full border-r border-slate-200/80 dark:border-slate-800/80 glass-panel transition-all duration-300 z-30"
        >
            <!-- Logo Section -->
            <div class="flex items-center justify-between h-16 px-4 border-b border-slate-200/80 dark:border-slate-800/80">
                <div class="flex items-center gap-3 overflow-hidden">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/20">
                        <i data-lucide="cake" class="w-6 h-6"></i>
                    </div>
                    <span x-show="sidebarOpen" class="font-extrabold text-lg tracking-wider bg-gradient-to-r from-indigo-600 to-violet-500 bg-clip-text text-transparent transition-opacity duration-300">
                        BAKERY ERP
                    </span>
                </div>
                <!-- Collapse Toggle -->
                <button 
                    @click="sidebarOpen = !sidebarOpen; localStorage.setItem('sidebarOpen', sidebarOpen)" 
                    class="p-1.5 rounded-lg hover:bg-slate-200/50 dark:hover:bg-slate-800/50 transition-colors"
                >
                    <i data-lucide="chevron-left" class="w-5 h-5 transition-transform duration-300" :class="{ 'rotate-180': !sidebarOpen }"></i>
                </button>
            </div>

            <!-- Sidebar Items -->
            <div class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
                <!-- Navigation component -->
                @livewire('u-i.sidebar')
            </div>

            <!-- User Footer -->
            <div class="p-4 border-t border-slate-200/80 dark:border-slate-800/80 flex items-center justify-between overflow-hidden">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-500 to-purple-600 text-white flex items-center justify-center font-bold">
                        {{ substr(auth()->user()->name ?? 'U', 0, 2) }}
                    </div>
                    <div x-show="sidebarOpen" class="flex flex-col text-sm overflow-hidden">
                        <span class="font-semibold truncate">{{ auth()->user()->name ?? 'User' }}</span>
                        <span class="text-xs text-slate-500 dark:text-slate-400 capitalize truncate">{{ str_replace('_', ' ', auth()->user()->role ?? 'Staff') }}</span>
                    </div>
                </div>
                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}" x-show="sidebarOpen">
                    @csrf
                    <button type="submit" class="p-2 text-rose-500 hover:bg-rose-500/10 rounded-lg transition-colors" title="Keluar">
                        <i data-lucide="log-out" class="w-5 h-5"></i>
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT CONTAINER -->
        <div class="flex flex-col flex-1 h-full overflow-hidden">
            
            <!-- HEADER -->
            <header class="flex items-center justify-between h-16 px-6 border-b border-slate-200/80 dark:border-slate-800/80 glass-panel z-20">
                <!-- Left: Quick Actions -->
                <div class="flex items-center gap-4">
                    <button 
                        @click="commandPaletteOpen = true" 
                        class="hidden md:flex items-center gap-2 px-3 py-1.5 rounded-xl text-sm text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 bg-slate-100 dark:bg-slate-900 border border-slate-200/50 dark:border-slate-800/50 w-64 hover:border-indigo-500 transition-colors"
                    >
                        <i data-lucide="search" class="w-4 h-4"></i>
                        <span class="text-left flex-1">Cari menu...</span>
                        <span class="px-1.5 py-0.5 rounded text-[10px] bg-slate-200 dark:bg-slate-800 font-mono text-slate-500">Ctrl+K</span>
                    </button>
                </div>

                <!-- Right: Controls -->
                <div class="flex items-center gap-3">
                    
                    <!-- Dark Mode Toggle -->
                    <button 
                        @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)" 
                        class="p-2 rounded-xl text-slate-500 hover:text-slate-700 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-900 border border-transparent hover:border-slate-200 dark:hover:border-slate-800 transition-all duration-200"
                        aria-label="Toggle theme"
                    >
                        <i x-show="!darkMode" data-lucide="moon" class="w-5 h-5"></i>
                        <i x-show="darkMode" data-lucide="sun" class="w-5 h-5"></i>
                    </button>

                    <!-- Notifications Dropdown -->
                    @livewire('u-i.notification-center')

                </div>
            </header>

            <!-- MAIN WORKSPACE -->
            <main class="flex-1 overflow-y-auto p-6 bg-slate-50 dark:bg-slate-950/20">
                <!-- Dynamic Content Slot -->
                {{ $slot }}
            </main>
        </div>
    </div>

    <!-- COMMAND PALETTE MODAL -->
    <div 
        x-show="commandPaletteOpen" 
        class="fixed inset-0 z-50 overflow-y-auto p-4 sm:p-6 md:p-20" 
        role="dialog" 
        aria-modal="true"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    >
        <!-- Overlay -->
        <div class="fixed inset-0 bg-slate-900/40 dark:bg-slate-950/60 backdrop-blur-sm transition-opacity" @click="commandPaletteOpen = false"></div>

        <!-- Palette box -->
        <div 
            x-show="commandPaletteOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="mx-auto max-w-xl transform divide-y divide-slate-100 dark:divide-slate-800 rounded-2xl bg-white dark:bg-slate-900 shadow-2xl ring-1 ring-black/5 transition-all overflow-hidden"
        >
            <div class="relative">
                <i data-lucide="search" class="pointer-events-none absolute top-3.5 left-4 h-5 w-5 text-slate-400"></i>
                <input 
                    type="text" 
                    class="h-12 w-full border-0 bg-transparent pl-11 pr-4 text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none sm:text-sm" 
                    placeholder="Ketik menu atau halaman..."
                    @keydown.escape="commandPaletteOpen = false"
                    id="command-palette-input"
                >
            </div>

            <!-- List items -->
            <ul class="max-h-72 scroll-py-2 overflow-y-auto py-2 text-sm text-slate-800 dark:text-slate-200" id="command-palette-results">
                <!-- Will be dynamically updated or simple routing links -->
                <li class="px-4 py-2 hover:bg-indigo-600 hover:text-white cursor-pointer transition-colors flex items-center gap-2" @click="window.location = '/dashboard'">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Dashboard Bisnis
                </li>
                <li class="px-4 py-2 hover:bg-indigo-600 hover:text-white cursor-pointer transition-colors flex items-center gap-2" @click="window.location = '/production-planner'">
                    <i data-lucide="calendar" class="w-4 h-4"></i> Rencana Produksi
                </li>
                <li class="px-4 py-2 hover:bg-indigo-600 hover:text-white cursor-pointer transition-colors flex items-center gap-2" @click="window.location = '/production-wizard'">
                    <i data-lucide="play" class="w-4 h-4"></i> Eksekusi & Wizard Produksi
                </li>
                <li class="px-4 py-2 hover:bg-indigo-600 hover:text-white cursor-pointer transition-colors flex items-center gap-2" @click="window.location = '/quality-control'">
                    <i data-lucide="shield-check" class="w-4 h-4"></i> Quality Control (QC)
                </li>
                <li class="px-4 py-2 hover:bg-indigo-600 hover:text-white cursor-pointer transition-colors flex items-center gap-2" @click="window.location = '/stock-ledger'">
                    <i data-lucide="boxes" class="w-4 h-4"></i> Gudang & Stok Bahan
                </li>
                <li class="px-4 py-2 hover:bg-indigo-600 hover:text-white cursor-pointer transition-colors flex items-center gap-2" @click="window.location = '/sales'">
                    <i data-lucide="shopping-cart" class="w-4 h-4"></i> Transaksi Penjualan
                </li>
                <li class="px-4 py-2 hover:bg-indigo-600 hover:text-white cursor-pointer transition-colors flex items-center gap-2" @click="window.location = '/reports'">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4"></i> Laporan Laba Rugi & Produksi
                </li>
            </ul>
        </div>
    </div>

    <!-- TOAST NOTIFICATION STACK -->
    <div class="fixed bottom-4 right-4 z-50 flex flex-col gap-2 max-w-sm w-full">
        <template x-for="toast in toasts" :key="toast.id">
            <div 
                x-transition:enter="transition ease-out duration-300 transform translate-y-2 opacity-0"
                x-transition:enter-end="transform translate-y-0 opacity-100"
                x-transition:leave="transition ease-in duration-200 transform translate-y-2 opacity-0"
                class="flex items-center gap-3 p-4 rounded-xl shadow-xl text-white font-medium text-sm glass-panel border"
                :class="{
                    'bg-emerald-600/90 border-emerald-500/30': toast.type === 'success',
                    'bg-indigo-600/90 border-indigo-500/30': toast.type === 'info',
                    'bg-amber-600/90 border-amber-500/30': toast.type === 'warning',
                    'bg-rose-600/90 border-rose-500/30': toast.type === 'danger'
                }"
            >
                <!-- Icons -->
                <i x-show="toast.type === 'success'" data-lucide="check-circle" class="w-5 h-5 flex-shrink-0"></i>
                <i x-show="toast.type === 'info'" data-lucide="info" class="w-5 h-5 flex-shrink-0"></i>
                <i x-show="toast.type === 'warning'" data-lucide="alert-triangle" class="w-5 h-5 flex-shrink-0"></i>
                <i x-show="toast.type === 'danger'" data-lucide="x-circle" class="w-5 h-5 flex-shrink-0"></i>
                
                <span x-text="toast.message" class="flex-1"></span>
                
                <!-- Close Button -->
                <button @click="toasts = toasts.filter(t => t.id !== toast.id)" class="text-white/70 hover:text-white">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        </template>
    </div>

    @livewireScripts
    <script>
        // Trigger Lucide icons replacing
        document.addEventListener('livewire:navigated', () => {
            lucide.createIcons();
        });
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
        
        // Listen to Livewire custom alert notifications
        window.addEventListener('swal', event => {
            const type = event.detail.type || 'info';
            const message = event.detail.message;
            // Dispatch event to Alpine JS stack
            window.dispatchEvent(new CustomEvent('toast', { detail: { message, type } }));
        });
    </script>
</body>
</html>
