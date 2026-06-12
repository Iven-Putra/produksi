<div class="relative" x-data="{ open: false }" @click.outside="open = false" wire:poll.15s>
    
    <!-- Notification Bell Button -->
    <button 
        @click="open = !open" 
        class="relative p-2 rounded-xl text-slate-500 hover:text-slate-700 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-900 border border-transparent hover:border-slate-200 dark:hover:border-slate-800 transition-all duration-200"
    >
        <i data-lucide="bell" class="w-5 h-5"></i>
        
        <!-- Badge -->
        @if($this->unreadCount > 0)
            <span class="absolute top-1 right-1 flex h-4 w-4">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-4 w-4 bg-rose-500 text-[10px] text-white font-extrabold items-center justify-center">
                    {{ $this->unreadCount }}
                </span>
            </span>
        @endif
    </button>

    <!-- Dropdown Menu -->
    <div 
        x-show="open" 
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95 translate-y-1"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-1"
        class="absolute right-0 mt-2 w-80 rounded-2xl bg-white dark:bg-slate-900 shadow-xl border border-slate-200/80 dark:border-slate-800/80 overflow-hidden z-40"
        style="display: none;"
    >
        <!-- Header -->
        <div class="flex items-center justify-between px-4 py-3 bg-slate-50 dark:bg-slate-900/50 border-b border-slate-200/80 dark:border-slate-800/80">
            <span class="font-bold text-sm">Notifikasi Peringatan</span>
            @if($this->unreadCount > 0)
                <button 
                    wire:click="markAllAsRead" 
                    @click="open = false" 
                    class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline"
                >
                    Tandai semua dibaca
                </button>
            @endif
        </div>

        <!-- Notification List -->
        <div class="divide-y divide-slate-100 dark:divide-slate-800 max-h-64 overflow-y-auto">
            @forelse($this->notifications as $notification)
                @php
                    $data = $notification->data;
                    $type = $data['type'] ?? 'info';
                @endphp
                <div class="p-4 hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors flex items-start gap-3">
                    <!-- Icon / Bullet based on type -->
                    <span class="flex-shrink-0 w-2 h-2 rounded-full mt-2
                        {{ $type === 'success' ? 'bg-emerald-500' : '' }}
                        {{ $type === 'warning' ? 'bg-amber-500' : '' }}
                        {{ $type === 'danger' ? 'bg-rose-500' : '' }}
                        {{ $type === 'info' ? 'bg-indigo-500' : '' }}
                    "></span>

                    <div class="flex-1 flex flex-col text-xs">
                        <span class="font-bold text-slate-800 dark:text-slate-200">{{ $data['title'] ?? 'Pemberitahuan' }}</span>
                        <span class="text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">{{ $data['message'] ?? '' }}</span>
                        <span class="text-[10px] text-slate-400 mt-2">{{ $notification->created_at->diffForHumans() }}</span>
                        
                        @if(isset($data['link']))
                            <a 
                                href="{{ $data['link'] }}" 
                                wire:navigate 
                                @click="open = false" 
                                class="mt-2 text-indigo-600 dark:text-indigo-400 font-semibold hover:underline self-start"
                            >
                                Lihat Detail &rarr;
                            </a>
                        @endif
                    </div>

                    <!-- Mark individual as read -->
                    <button 
                        wire:click="markAsRead('{{ $notification->id }}')" 
                        class="p-1 rounded hover:bg-slate-200/50 dark:hover:bg-slate-800/50 text-slate-400 hover:text-slate-600 transition-colors"
                        title="Tandai dibaca"
                    >
                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
            @empty
                <div class="px-4 py-8 text-center text-xs text-slate-400 flex flex-col items-center gap-2">
                    <i data-lucide="bell-off" class="w-8 h-8 opacity-40"></i>
                    <span>Tidak ada notifikasi baru</span>
                </div>
            @endforelse
        </div>
    </div>
</div>
