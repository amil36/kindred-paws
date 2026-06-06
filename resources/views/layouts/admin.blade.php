<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Kindred Paws')</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-secondary": "#ffffff", "on-surface": "#1b1c1a", "on-error": "#ffffff",
                        "tertiary": "#765a05", "tertiary-container": "#d4b058", "surface-container-lowest": "#ffffff",
                        "secondary-fixed-dim": "#6fd8c8", "tertiary-fixed": "#ffdf96", "on-tertiary": "#ffffff",
                        "on-secondary-container": "#007166", "inverse-primary": "#ffb780", "background": "#faf9f5",
                        "secondary": "#006a60", "error-container": "#ffdad6", "surface-tint": "#8e4e14",
                        "primary": "#8e4e14", "surface-container-highest": "#e3e2df", "error": "#ba1a1a",
                        "primary-container": "#f4a261", "surface-variant": "#e3e2df", "surface-bright": "#faf9f5",
                        "on-primary-container": "#6f3800", "inverse-on-surface": "#f2f1ed", "on-tertiary-fixed": "#251a00",
                        "on-surface-variant": "#534439", "on-error-container": "#93000a", "on-primary-fixed-variant": "#6f3800",
                        "tertiary-fixed-dim": "#e7c268", "secondary-container": "#8cf5e4", "on-primary-fixed": "#2f1400",
                        "surface-container-high": "#e9e8e4", "outline": "#867468", "surface-dim": "#dbdad6",
                        "on-tertiary-fixed-variant": "#5a4400", "surface-container": "#efeeea", "on-tertiary-container": "#594300",
                        "on-secondary-fixed-variant": "#005048", "on-background": "#1b1c1a", "secondary-fixed": "#8cf5e4",
                        "on-secondary-fixed": "#00201c", "surface": "#faf9f5", "primary-fixed-dim": "#ffb780",
                        "surface-container-low": "#f4f4f0", "on-primary": "#ffffff", "outline-variant": "#d8c2b5",
                        "inverse-surface": "#2f312e", "primary-fixed": "#ffdcc4"
                    },
                    borderRadius: { DEFAULT: "0.25rem", lg: "0.5rem", xl: "0.75rem", full: "9999px" },
                    spacing: {
                        "stack-sm": "12px", "margin-desktop": "40px", "container-max": "1280px",
                        "gutter": "24px", "stack-md": "24px", "stack-lg": "48px", "margin-mobile": "16px", "base": "8px"
                    },
                    fontFamily: {
                        "headline-md": ["Quicksand"], "label-sm": ["Inter"], "headline-lg": ["Quicksand"],
                        "label-md": ["Inter"], "headline-xl": ["Quicksand"], "body-lg": ["Inter"],
                        "headline-lg-mobile": ["Quicksand"], "body-md": ["Inter"]
                    },
                    fontSize: {
                        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                        "label-sm": ["12px", {"lineHeight": "16px", "fontWeight": "500"}],
                        "headline-lg": ["32px", {"lineHeight": "40px", "fontWeight": "600"}],
                        "label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600"}],
                        "headline-xl": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                        "headline-lg-mobile": ["28px", {"lineHeight": "36px", "fontWeight": "600"}],
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}]
                    }
                }
            }
        }
    </script>

    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #d8c2b5; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #867468; }
    </style>
    @stack('styles')
</head>
<body class="bg-background text-on-surface font-body-md text-body-md overflow-x-hidden">

<!-- Sidebar -->
<aside class="h-screen w-64 fixed left-0 top-0 bg-surface shadow-[4px_0_24px_rgba(142,78,20,0.08)] flex flex-col border-r border-outline-variant/30 z-50">
    <div class="p-6">
        <h1 class="text-headline-md font-headline-md font-bold text-primary">Kindred Paws</h1>
        <p class="font-body-md text-label-sm text-on-surface-variant/70">Admin Dashboard</p>
    </div>
    <nav class="flex-1 px-4 space-y-2">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'text-primary bg-primary-container/10 rounded-xl font-bold' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-high rounded-xl' }} transition-all">
            <span class="material-symbols-outlined">leaderboard</span>
            <span>Statistik</span>
        </a>
        <a href="{{ route('admin.animals.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.animals.*') ? 'text-primary bg-primary-container/10 rounded-xl font-bold' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-high rounded-xl' }} transition-all">
            <span class="material-symbols-outlined">pets</span>
            <span>Katalog Hewan</span>
        </a>
        <a href="{{ route('admin.applications.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.applications.*') ? 'text-primary bg-primary-container/10 rounded-xl font-bold' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-high rounded-xl' }} transition-all">
            <span class="material-symbols-outlined">assignment_ind</span>
            <span>Permohonan Adopsi</span>
        </a>
        <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('admin.settings.*') ? 'text-primary bg-primary-container/10 rounded-xl font-bold' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-high rounded-xl' }} transition-all">
            <span class="material-symbols-outlined">settings</span>
            <span>Pengaturan</span>
        </a>
    </nav>
    <div class="p-4 border-t border-outline-variant/30">
        <a href="{{ route('admin.animals.create') }}" class="w-full bg-primary-container text-on-primary-container font-label-md text-label-md py-3 rounded-full mb-6 flex items-center justify-center gap-2 shadow-md hover:scale-105 transition-transform">
            <span class="material-symbols-outlined" style="font-size: 20px;">add</span>
            Add New Pet
        </a>
        <div class="space-y-1">
            <a href="#" class="flex items-center gap-3 px-4 py-2 text-on-surface-variant text-label-md hover:text-primary transition-colors">
                <span class="material-symbols-outlined">help</span>
                <span>Bantuan</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-2 text-error text-label-md hover:bg-error-container/20 rounded-xl transition-colors">
                    <span class="material-symbols-outlined">logout</span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
</aside>

<!-- Top Bar -->
<header class="fixed top-0 right-0 w-[calc(100%-16rem)] h-16 bg-surface/80 backdrop-blur-md flex justify-between items-center px-10 z-40">
    <div class="flex items-center bg-surface-container-low px-4 py-1.5 rounded-full w-96 border border-outline-variant/20 focus-within:border-primary-container transition-all">
        <span class="material-symbols-outlined text-on-surface-variant mr-2" style="font-size: 20px;">search</span>
        <input class="bg-transparent border-none focus:ring-0 text-label-md w-full placeholder:text-on-surface-variant/50" placeholder="Search applications, pets..." type="text">
    </div>
    <div class="flex items-center gap-4">
        <button class="hover:bg-surface-container-low rounded-full p-2 transition-all text-on-surface-variant relative">
            <span class="material-symbols-outlined">notifications</span>
            <span class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full"></span>
        </button>
        <div class="h-8 w-[1px] bg-outline-variant/30 mx-2"></div>
        <div class="flex items-center gap-3">
            <div class="text-right hidden sm:block">
                <p class="font-label-md text-label-md text-on-surface">{{ Auth::user()->name }}</p>
                <p class="text-[10px] text-on-surface-variant uppercase tracking-wider">{{ Auth::user()->isAdmin() ? 'Super Admin' : 'Admin' }}</p>
            </div>
            @if(auth()->user()->avatar)
                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Avatar" class="w-10 h-10 rounded-full border-2 border-primary-container object-cover">
            @else
                <div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-on-primary-container font-bold">
                    {{ substr(auth()->user()->name, 0, 2) }}
                </div>
            @endif
        </div>
    </div>
</header>

<!-- Main Content -->
<main class="ml-64 pt-24 px-10 pb-12">
    @yield('content')
</main>

<script>
    document.querySelectorAll('.squishy-hover').forEach(card => {
        card.addEventListener('mouseenter', () => card.style.transform = 'translateY(-4px) scale(1.01)');
        card.addEventListener('mouseleave', () => card.style.transform = 'translateY(0) scale(1)');
    });
</script>
@stack('scripts')
</body>
</html>