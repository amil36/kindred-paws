<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kindred Paws - Adopsi Hewan')</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-surface-variant": "#534439",
                        "on-primary-container": "#6f3800",
                        "outline": "#867468",
                        "surface-container-low": "#f4f4f0",
                        "secondary": "#006a60",
                        "on-error": "#ffffff",
                        "secondary-fixed-dim": "#6fd8c8",
                        "surface": "#faf9f5",
                        "inverse-on-surface": "#f2f1ed",
                        "error-container": "#ffdad6",
                        "surface-dim": "#dbdad6",
                        "on-primary-fixed-variant": "#6f3800",
                        "tertiary-fixed": "#ffdf96",
                        "error": "#ba1a1a",
                        "inverse-primary": "#ffb780",
                        "on-primary": "#ffffff",
                        "on-primary-fixed": "#2f1400",
                        "on-tertiary": "#ffffff",
                        "surface-tint": "#8e4e14",
                        "tertiary": "#765a05",
                        "inverse-surface": "#2f312e",
                        "on-tertiary-container": "#594300",
                        "surface-bright": "#faf9f5",
                        "surface-container-high": "#e9e8e4",
                        "on-tertiary-fixed-variant": "#5a4400",
                        "primary-fixed": "#ffdcc4",
                        "on-secondary": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "secondary-fixed": "#8cf5e4",
                        "surface-variant": "#e3e2df",
                        "surface-container": "#efeeea",
                        "secondary-container": "#8cf5e4",
                        "on-secondary-fixed-variant": "#005048",
                        "tertiary-container": "#d4b058",
                        "background": "#faf9f5",
                        "primary-container": "#f4a261",
                        "surface-container-highest": "#e3e2df",
                        "on-background": "#1b1c1a",
                        "on-tertiary-fixed": "#251a00",
                        "on-secondary-container": "#007166",
                        "primary": "#8e4e14",
                        "tertiary-fixed-dim": "#e7c268",
                        "outline-variant": "#d8c2b5",
                        "on-surface": "#1b1c1a",
                        "on-error-container": "#93000a",
                        "primary-fixed-dim": "#ffb780",
                        "on-secondary-fixed": "#00201c"
                    },
                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        full: "9999px"
                    },
                    spacing: {
                        "stack-md": "24px",
                        "stack-sm": "12px",
                        "margin-desktop": "40px",
                        "stack-lg": "48px",
                        "gutter": "24px",
                        "container-max": "1280px",
                        "margin-mobile": "16px",
                        "base": "8px"
                    },
                    fontFamily: {
                        "headline-lg-mobile": ["Quicksand"],
                        "headline-lg": ["Quicksand"],
                        "body-lg": ["Inter"],
                        "headline-md": ["Quicksand"],
                        "label-md": ["Inter"],
                        "body-md": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-xl": ["Quicksand"]
                    },
                    fontSize: {
                        "headline-lg-mobile": ["28px", {"lineHeight": "36px", "fontWeight": "600"}],
                        "headline-lg": ["32px", {"lineHeight": "40px", "fontWeight": "600"}],
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                        "label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600"}],
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "label-sm": ["12px", {"lineHeight": "16px", "fontWeight": "500"}],
                        "headline-xl": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}]
                    }
                }
            }
        }
    </script>

    <style>
        body { background-color: #faf9f5; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            vertical-align: middle;
        }
        .squishy-hover {
            transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.3s ease;
        }
        .squishy-hover:hover {
            transform: scale(1.02);
        }
    </style>

    @stack('styles')
</head>
<body class="font-body-md text-on-surface antialiased overflow-x-hidden">

    <header class="bg-surface shadow-[0_4px_30px_rgba(244,162,97,0.08)] sticky top-0 z-50 w-full">
        <div class="max-w-[1280px] mx-auto flex justify-between items-center px-4 md:px-10 py-4">
            <div class="font-headline-md text-headline-md font-bold text-primary whitespace-nowrap">
                Kindred Paws
            </div>

            <nav class="hidden md:flex items-center gap-6">
                <a href="{{ route('home') }}" class="font-body-md text-body-md {{ request()->routeIs('home') ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }} pb-1 transition-colors duration-200">Home</a>
                <a href="{{ route('animals.index') }}" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200">Catalog</a>
                <a href="{{ route('about') }}" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors duration-200">About Us</a>
            </nav>

            <div class="flex items-center gap-3">
                <div class="hidden sm:flex bg-surface-container rounded-full px-4 py-2 items-center gap-2">
                    <span class="material-symbols-outlined text-on-surface-variant">search</span>
                    <form action="{{ route('animals.index') }}" method="GET">
                        <input type="text" name="search" placeholder="Cari..." class="bg-transparent border-none focus:ring-0 text-label-md w-24 lg:w-48 outline-none">
                    </form>
                </div>
                @guest
                    <a href="{{ route('login') }}" class="bg-primary-container text-on-primary-container px-5 py-2 rounded-full font-label-md scale-95 active:scale-90 transition-transform whitespace-nowrap">Log In</a>
                @else
                    <div class="relative group">
                        <button class="flex items-center gap-2 bg-primary-container px-4 py-2 rounded-full font-label-md">
                            {{ Auth::user()->name }}
                            <span class="material-symbols-outlined text-sm">expand_more</span>
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-surface rounded-xl shadow-lg hidden group-hover:block z-50">
                            @if(Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 hover:bg-surface-container">Dashboard</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 hover:bg-surface-container">Logout</button>
                            </form>
                        </div>
                    </div>
                @endguest
            </div>
        </div>
    </header>

    <main class="w-full">
        @yield('content')
    </main>

    <footer class="bg-surface-container w-full mt-12">
        <div class="max-w-[1280px] mx-auto py-12 px-4 md:px-10 grid grid-cols-1 md:grid-cols-3 gap-8 items-start">
            <div class="flex flex-col gap-4">
                <div class="font-headline-md text-headline-md font-bold text-primary">
                    Kindred Paws
                </div>
                <p class="font-body-md text-on-surface-variant opacity-80 text-sm md:text-base">
                    © {{ date('Y') }} Kindred Paws. Every pet deserves a sanctuary. Membangun masa depan yang lebih baik bagi hewan terlantar melalui kasih sayang dan adopsi yang bertanggung jawab.
                </p>
            </div>
            <div class="grid grid-cols-2 gap-4 w-full">
                <div class="flex flex-col gap-2">
                    <span class="font-label-md text-primary mb-2">Tautan</span>
                    <a href="#" class="font-body-md text-on-surface-variant hover:text-secondary underline transition-all text-sm">Contact Us</a>
                    <a href="#" class="font-body-md text-on-surface-variant hover:text-secondary underline transition-all text-sm">Volunteer</a>
                </div>
                <div class="flex flex-col gap-2">
                    <span class="font-label-md text-primary mb-2">Legal</span>
                    <a href="#" class="font-body-md text-on-surface-variant hover:text-secondary underline transition-all text-sm">Privacy Policy</a>
                    <a href="#" class="font-body-md text-on-surface-variant hover:text-secondary underline transition-all text-sm">Terms of Service</a>
                </div>
            </div>
            <div class="flex flex-col gap-4">
                <span class="font-label-md text-primary">Ikuti Kami</span>
                <div class="flex gap-4">
                    <a href="#" class="w-10 h-10 rounded-full bg-white flex items-center justify-center shadow-sm hover:shadow-md transition-all text-secondary">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"></path></svg>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-white flex items-center justify-center shadow-sm hover:shadow-md transition-all text-secondary">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 4-8 4z"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>