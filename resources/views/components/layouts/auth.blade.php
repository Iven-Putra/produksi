<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-900">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Login - Bakery ERP' }}</title>
    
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
        .auth-bg {
            background: radial-gradient(circle at 10% 20%, rgb(15, 23, 42) 0%, rgb(30, 41, 59) 100.2%);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="h-full flex items-center justify-center p-4 auth-bg">

    <div class="w-full max-w-md">
        <!-- Logo Header -->
        <div class="flex flex-col items-center justify-center gap-3 mb-8 text-center">
            <div class="flex items-center justify-center w-14 h-14 rounded-2xl bg-indigo-600 text-white shadow-xl shadow-indigo-600/30">
                <i data-lucide="cake" class="w-8 h-8"></i>
            </div>
            <h1 class="text-3xl font-extrabold tracking-tight text-white mt-2">
                BAKERY <span class="bg-gradient-to-r from-indigo-400 to-violet-400 bg-clip-text text-transparent">ERP</span>
            </h1>
            <p class="text-sm text-slate-400">Manajemen Produksi Roti Skala Pabrik & UMKM</p>
        </div>

        <!-- Card slot -->
        <div class="glass-card rounded-3xl shadow-2xl p-8 relative overflow-hidden">
            <!-- Subtle gradient orb -->
            <div class="absolute -top-12 -left-12 w-24 h-24 bg-indigo-500/10 rounded-full blur-2xl"></div>
            <div class="absolute -bottom-12 -right-12 w-24 h-24 bg-violet-500/10 rounded-full blur-2xl"></div>
            
            {{ $slot }}
        </div>
        
        <!-- Footer info -->
        <p class="text-center text-xs text-slate-500 mt-8">
            &copy; {{ date('Y') }} Bakery ERP System. Made with passion & precision.
        </p>
    </div>

    @livewireScripts
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
    </script>
</body>
</html>
