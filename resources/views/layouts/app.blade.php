<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Precision Merchant') - Kasir</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "outline-variant": "#c2c6d8",
                        "primary-fixed-dim": "#b1c5ff",
                        "on-primary-fixed": "#001946",
                        "tertiary": "#a63b00",
                        "outline": "#727787",
                        "surface-tint": "#0057ce",
                        "tertiary-fixed": "#ffdbce",
                        "surface-container": "#ecedf9",
                        "on-tertiary-container": "#ffffff",
                        "on-tertiary-fixed-variant": "#7f2b00",
                        "on-error": "#ffffff",
                        "error-container": "#ffdad6",
                        "surface-container-low": "#f2f3ff",
                        "on-tertiary-fixed": "#370e00",
                        "secondary-container": "#a0baff",
                        "on-tertiary": "#ffffff",
                        "inverse-surface": "#2d3039",
                        "background": "#faf8ff",
                        "surface-container-lowest": "#ffffff",
                        "on-secondary-fixed-variant": "#294481",
                        "on-primary-container": "#ffffff",
                        "error": "#ba1a1a",
                        "surface-container-high": "#e6e7f3",
                        "primary-fixed": "#dae2ff",
                        "secondary-fixed": "#dae2ff",
                        "on-secondary": "#ffffff",
                        "secondary": "#425c9b",
                        "on-surface-variant": "#424655",
                        "inverse-on-surface": "#eff0fc",
                        "on-secondary-fixed": "#001946",
                        "surface-bright": "#faf8ff",
                        "on-secondary-container": "#2e4986",
                        "surface": "#faf8ff",
                        "primary": "#0057cd",
                        "tertiary-fixed-dim": "#ffb599",
                        "on-surface": "#191b24",
                        "primary-container": "#0d6efd",
                        "tertiary-container": "#cf4b00",
                        "surface-variant": "#e1e2ee",
                        "surface-container-highest": "#e1e2ee",
                        "on-primary": "#ffffff",
                        "inverse-primary": "#b1c5ff",
                        "secondary-fixed-dim": "#b1c5ff",
                        "surface-dim": "#d8d9e5",
                        "on-error-container": "#93000a",
                        "on-primary-fixed-variant": "#00419e",
                        "on-background": "#191b24"
                    },
                    borderRadius: {
                        DEFAULT: "0.375rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        "2xl": "1rem",
                        "3xl": "1.5rem",
                        full: "9999px"
                    },
                    fontFamily: {
                        headline: ["Manrope"],
                        body: ["Inter"],
                        label: ["Inter"]
                    },
                    boxShadow: {
                        soft: "0 2px 15px -3px rgba(0, 0, 0, 0.07), 0 4px 6px -2px rgba(0, 0, 0, 0.05)",
                        card: "0 10px 25px -5px rgba(0, 0, 0, 0.04), 0 8px 10px -6px rgba(0, 0, 0, 0.04)",
                        premium: "0 10px 30px -5px rgba(0, 0, 0, 0.04), 0 8px 10px -6px rgba(0, 0, 0, 0.04)"
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .signature-gradient { background: linear-gradient(135deg, #0057cd 0%, #0d6efd 100%); }
        body { font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; }
        h1, h2, h3, .headline { font-family: 'Manrope', sans-serif; letter-spacing: -0.02em; }
        .table-row-hover:hover { box-shadow: inset 4px 0 0 0 #0057cd; }
        .glass-effect { background: rgba(255,255,255,0.7); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        /* Mobile sidebar overlay */
        .sidebar-overlay { display: none; }
        .sidebar-overlay.active { display: block; }
        @media (max-width: 767px) {
            .sidebar { transform: translateX(-100%); transition: transform 0.3s ease; }
            .sidebar.active { transform: translateX(0); }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-surface text-on-surface flex overflow-hidden h-screen">

    <!-- Mobile Sidebar Overlay -->
    <div class="sidebar-overlay fixed inset-0 bg-black/50 z-30 md:hidden" onclick="toggleSidebar()"></div>

    <!-- SideNavBar -->
    <aside class="sidebar fixed md:relative left-0 top-0 z-40 h-screen w-64 bg-white border-r border-slate-100 flex flex-col py-8 text-sm font-medium">
        <div class="px-8 mb-12">
            <h1 class="font-headline font-extrabold text-blue-700 tracking-tight text-2xl">Precision</h1>
            <p class="text-[10px] uppercase tracking-widest font-bold text-on-surface-variant/60 mt-1">Merchant Terminal</p>
        </div>
        <nav class="flex-1 px-4">
            <div class="space-y-1.5">
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('cashier.*') ? 'text-blue-700 font-bold bg-blue-50 shadow-sm shadow-blue-100' : 'text-slate-500 hover:bg-slate-100' }}" href="{{ route('cashier.index') }}">
                    <span class="material-symbols-outlined text-xl" @if(request()->routeIs('cashier.*')) style="font-variation-settings: 'FILL' 1;" @endif>point_of_sale</span>
                    <span>Kasir</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('debts.*') ? 'text-blue-700 font-bold bg-blue-50 shadow-sm shadow-blue-100' : 'text-slate-500 hover:bg-slate-100' }}" href="{{ route('debts.index') }}">
                    <span class="material-symbols-outlined text-xl" @if(request()->routeIs('debts.*')) style="font-variation-settings: 'FILL' 1;" @endif>receipt_long</span>
                    <span>Daftar Hutang</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('products.*') || request()->routeIs('categories.*') ? 'text-blue-700 font-bold bg-blue-50 shadow-sm shadow-blue-100' : 'text-slate-500 hover:bg-slate-100' }}" href="{{ route('products.index') }}">
                    <span class="material-symbols-outlined text-xl" @if(request()->routeIs('products.*') || request()->routeIs('categories.*')) style="font-variation-settings: 'FILL' 1;" @endif>inventory_2</span>
                    <span>Barang & Kategori</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('reports.*') ? 'text-blue-700 font-bold bg-blue-50 shadow-sm shadow-blue-100' : 'text-slate-500 hover:bg-slate-100' }}" href="{{ route('reports.index') }}">
                    <span class="material-symbols-outlined text-xl" @if(request()->routeIs('reports.*')) style="font-variation-settings: 'FILL' 1;" @endif>analytics</span>
                    <span>Laporan</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin-activity.*') ? 'text-blue-700 font-bold bg-blue-50 shadow-sm shadow-blue-100' : 'text-slate-500 hover:bg-slate-100' }}" href="{{ route('admin-activity.index') }}">
                    <span class="material-symbols-outlined text-xl" @if(request()->routeIs('admin-activity.*')) style="font-variation-settings: 'FILL' 1;" @endif>activity_zone</span>
                    <span>Aktivitas Admin</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('settings.*') ? 'text-blue-700 font-bold bg-blue-50 shadow-sm shadow-blue-100' : 'text-slate-500 hover:bg-slate-100' }}" href="{{ route('settings.index') }}">
                    <span class="material-symbols-outlined text-xl" @if(request()->routeIs('settings.*')) style="font-variation-settings: 'FILL' 1;" @endif>settings</span>
                    <span>Pengaturan</span>
                </a>
            </div>
        </nav>
        <div class="mt-auto px-6 pt-6 border-t border-slate-100">
            <div class="flex items-center gap-3 p-2 rounded-xl bg-surface-container-low border border-outline-variant/20 shadow-sm">
                <div class="w-10 h-10 rounded-lg bg-primary text-white flex items-center justify-center font-bold text-sm shadow-sm">PM</div>
                <div class="overflow-hidden flex-1">
                    <p class="text-xs font-extrabold text-on-surface truncate">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-on-surface-variant font-medium">Admin</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col overflow-hidden">
        <!-- TopNavBar -->
        <header class="bg-white/80 backdrop-blur-md flex justify-between items-center w-full h-16 px-4 md:px-8 border-b border-slate-100 z-10 flex-shrink-0">
            <div class="flex items-center gap-4 flex-1">
                <button class="md:hidden w-10 h-10 flex items-center justify-center rounded-xl text-slate-500 hover:bg-slate-100" onclick="toggleSidebar()">
                    <span class="material-symbols-outlined">menu</span>
                </button>
                @yield('header-search')
            </div>
            <div class="flex items-center gap-2 ml-2 md:ml-4">
                <a href="{{ route('reports.index') }}" class="hidden md:flex w-10 h-10 items-center justify-center rounded-xl text-slate-500 hover:bg-slate-100 hover:text-blue-600 transition-all duration-200">
                    <span class="material-symbols-outlined text-xl">analytics</span>
                </a>
                <a href="{{ route('settings.index') }}" class="hidden md:flex w-10 h-10 items-center justify-center rounded-xl text-slate-500 hover:bg-slate-100 hover:text-blue-600 transition-all duration-200">
                    <span class="material-symbols-outlined text-xl">settings</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="w-10 h-10 flex items-center justify-center rounded-xl text-slate-500 hover:bg-red-50 hover:text-red-600 transition-all duration-200" title="Logout">
                        <span class="material-symbols-outlined text-xl">logout</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- Flash Messages -->
        @if(session('success'))
        <div class="mx-4 md:mx-8 mt-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-sm font-medium flex items-center gap-2" id="flash-success">
            <span class="material-symbols-outlined text-lg">check_circle</span>
            {{ session('success') }}
            <button onclick="this.parentElement.remove()" class="ml-auto"><span class="material-symbols-outlined text-lg">close</span></button>
        </div>
        @endif
        @if(session('error'))
        <div class="mx-4 md:mx-8 mt-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl text-sm font-medium flex items-center gap-2" id="flash-error">
            <span class="material-symbols-outlined text-lg">error</span>
            {{ session('error') }}
            <button onclick="this.parentElement.remove()" class="ml-auto"><span class="material-symbols-outlined text-lg">close</span></button>
        </div>
        @endif

        <!-- Page Content -->
        @yield('content')
    </main>

    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
            document.querySelector('.sidebar-overlay').classList.toggle('active');
        }
        // Auto-hide flash messages
        setTimeout(() => {
            document.getElementById('flash-success')?.remove();
            document.getElementById('flash-error')?.remove();
        }, 5000);
    </script>
    @stack('scripts')
</body>
</html>
