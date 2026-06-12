<nav class="space-y-1.5 select-none">
    @foreach($menuItems as $item)
        @php
            // Check if current route matches or starts with the menu route (for active state)
            $isActive = request()->routeIs($item['route']) || request()->routeIs($item['route'] . '.*');
        @endphp
        <a 
            href="{{ route($item['route']) }}" 
            wire:navigate
            class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 group relative"
            :class="{ 
                'justify-start': sidebarOpen, 
                'justify-center': !sidebarOpen,
                'bg-indigo-600 text-white shadow-lg shadow-indigo-600/10 dark:shadow-indigo-600/5': {{ $isActive ? 'true' : 'false' }},
                'text-slate-600 dark:text-slate-400 hover:bg-slate-200/50 dark:hover:bg-slate-800/40 hover:text-indigo-600 dark:hover:text-indigo-400': {{ $isActive ? 'false' : 'true' }}
            }"
            title="{{ $item['name'] }}"
        >
            <!-- Icon -->
            <i 
                data-lucide="{{ $item['icon'] }}" 
                class="w-5 h-5 flex-shrink-0 transition-transform duration-200 group-hover:scale-110"
                :class="{ 'text-white': {{ $isActive ? 'true' : 'false' }} }"
            ></i>
            
            <!-- Label -->
            <span 
                x-show="sidebarOpen" 
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-x-2"
                x-transition:enter-end="opacity-100 translate-x-0"
                class="truncate"
            >
                {{ $item['name'] }}
            </span>

            <!-- Tooltip for collapsed state -->
            <span 
                x-show="!sidebarOpen"
                class="absolute left-full ml-4 px-2 py-1 rounded bg-slate-900 text-white text-xs opacity-0 group-hover:opacity-100 pointer-events-none transition-opacity duration-200 z-50 whitespace-nowrap"
            >
                {{ $item['name'] }}
            </span>
        </a>
    @endforeach
</nav>
