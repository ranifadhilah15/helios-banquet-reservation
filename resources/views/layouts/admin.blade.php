<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') | HELIOS Back-Office</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Syncopate:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0B0B0C] text-[#F4F4F5] font-['Plus_Jakarta_Sans',sans-serif] antialiased min-h-screen" x-data="{ sidebarOpen: false }">

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-black/80 backdrop-blur-sm lg:hidden"></div>

    <!-- Sidebar Navigation (Fixed on viewport from top to bottom) -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
           class="fixed inset-y-0 left-0 z-50 lg:z-30 w-72 h-screen bg-[#0E0E10] border-r border-[#D4AF37]/20 flex flex-col justify-between transition-transform duration-300 lg:translate-x-0">
        
        <!-- Sidebar Header / Brand (Fixed Top) -->
        <div class="h-20 px-6 border-b border-[#D4AF37]/20 flex items-center justify-between shrink-0 bg-[#0E0E10]">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="HELIOS" class="h-10 w-auto object-contain filter drop-shadow-[0_0_8px_rgba(212,175,55,0.4)]">
                <div>
                    <span class="font-['Cinzel',serif] text-base font-bold tracking-[0.2em] text-[#D4AF37] block">HELIOS</span>
                    <span class="font-['Syncopate',sans-serif] text-[8px] tracking-[0.3em] text-[#A1A1AA] uppercase">ADMIN PORTAL</span>
                </div>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-zinc-400 hover:text-white">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <!-- Navigation Links (Scrollable if height overflows) -->
        <div class="flex-1 overflow-y-auto">
            <nav class="p-4 space-y-1.5 text-xs font-medium">
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-[#D4AF37]/15 text-[#F5D77F] border-l-4 border-[#D4AF37] font-semibold shadow-md' : 'text-[#A1A1AA] hover:text-white hover:bg-zinc-900' }}">
                    <i class="fa-solid fa-chart-pie text-sm {{ request()->routeIs('admin.dashboard') ? 'text-[#D4AF37]' : 'text-zinc-500' }}"></i>
                    <span>Dashboard Operasional</span>
                </a>

                <a href="{{ route('admin.reservations.index') }}" 
                   class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.reservations.*') ? 'bg-[#D4AF37]/15 text-[#F5D77F] border-l-4 border-[#D4AF37] font-semibold shadow-md' : 'text-[#A1A1AA] hover:text-white hover:bg-zinc-900' }}">
                    <i class="fa-solid fa-calendar-check text-sm {{ request()->routeIs('admin.reservations.*') ? 'text-[#D4AF37]' : 'text-zinc-500' }}"></i>
                    <span>Manajemen Reservasi</span>
                </a>

                <a href="{{ route('admin.event-packages.index') }}" 
                   class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.event-packages.*') ? 'bg-[#D4AF37]/15 text-[#F5D77F] border-l-4 border-[#D4AF37] font-semibold shadow-md' : 'text-[#A1A1AA] hover:text-white hover:bg-zinc-900' }}">
                    <i class="fa-solid fa-landmark text-sm {{ request()->routeIs('admin.event-packages.*') ? 'text-[#D4AF37]' : 'text-zinc-500' }}"></i>
                    <span>Paket Hall &amp; Banquet</span>
                </a>

                <a href="{{ route('admin.calendar.index') }}" 
                   class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.calendar.*') ? 'bg-[#D4AF37]/15 text-[#F5D77F] border-l-4 border-[#D4AF37] font-semibold shadow-md' : 'text-[#A1A1AA] hover:text-white hover:bg-zinc-900' }}">
                    <i class="fa-solid fa-calendar-xmark text-sm {{ request()->routeIs('admin.calendar.*') ? 'text-[#D4AF37]' : 'text-zinc-500' }}"></i>
                    <span>Kalender &amp; Manual Block</span>
                </a>

                <a href="{{ route('admin.gallery.index') }}" 
                   class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.gallery.*') ? 'bg-[#D4AF37]/15 text-[#F5D77F] border-l-4 border-[#D4AF37] font-semibold shadow-md' : 'text-[#A1A1AA] hover:text-white hover:bg-zinc-900' }}">
                    <i class="fa-solid fa-images text-sm {{ request()->routeIs('admin.gallery.*') ? 'text-[#D4AF37]' : 'text-zinc-500' }}"></i>
                    <span>Galeri &amp; Event Showcase</span>
                </a>

                <a href="{{ route('admin.menu.index') }}" 
                   class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.menu.*') ? 'bg-[#D4AF37]/15 text-[#F5D77F] border-l-4 border-[#D4AF37] font-semibold shadow-md' : 'text-[#A1A1AA] hover:text-white hover:bg-zinc-900' }}">
                    <i class="fa-solid fa-utensils text-sm {{ request()->routeIs('admin.menu.*') ? 'text-[#D4AF37]' : 'text-zinc-500' }}"></i>
                    <span>Menu Resto &amp; Dining</span>
                </a>

                <a href="{{ route('admin.dining-packages.index') }}" 
                   class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.dining-packages.*') ? 'bg-[#D4AF37]/15 text-[#F5D77F] border-l-4 border-[#D4AF37] font-semibold shadow-md' : 'text-[#A1A1AA] hover:text-white hover:bg-zinc-900' }}">
                    <i class="fa-solid fa-wine-glass-empty text-sm {{ request()->routeIs('admin.dining-packages.*') ? 'text-[#D4AF37]' : 'text-zinc-500' }}"></i>
                    <span>Paket Dining (Model B)</span>
                </a>

                <a href="{{ route('admin.table-reservations.index') }}" 
                   class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.table-reservations.*') ? 'bg-[#D4AF37]/15 text-[#F5D77F] border-l-4 border-[#D4AF37] font-semibold shadow-md' : 'text-[#A1A1AA] hover:text-white hover:bg-zinc-900' }}">
                    <i class="fa-solid fa-chair text-sm {{ request()->routeIs('admin.table-reservations.*') ? 'text-[#D4AF37]' : 'text-zinc-500' }}"></i>
                    <span>Reservasi Meja Resto</span>
                </a>

                <a href="{{ route('admin.payments.index') }}" 
                   class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.payments.*') ? 'bg-[#D4AF37]/15 text-[#F5D77F] border-l-4 border-[#D4AF37] font-semibold shadow-md' : 'text-[#A1A1AA] hover:text-white hover:bg-zinc-900' }}">
                    <i class="fa-solid fa-money-bill-transfer text-sm {{ request()->routeIs('admin.payments.*') ? 'text-[#D4AF37]' : 'text-zinc-500' }}"></i>
                    <span>Verifikasi DP &amp; Pembayaran</span>
                </a>

                <div class="pt-4 mt-4 border-t border-zinc-800">
                    <span class="px-4 text-[10px] uppercase tracking-wider text-zinc-500 font-bold block mb-2">Tautan Publik</span>
                    <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-between px-4 py-2.5 rounded-xl text-[#A1A1AA] hover:text-[#D4AF37] hover:bg-zinc-900 transition-colors">
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                            Buka Web Publik
                        </span>
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </a>
                </div>
            </nav>
        </div>

        <!-- Admin Profile & Logout (Fixed Bottom) -->
        <div class="p-4 border-t border-[#D4AF37]/20 bg-[#0B0B0C] shrink-0">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-3 overflow-hidden">
                    <div class="w-9 h-9 rounded-full bg-[#2D2307] border border-[#D4AF37]/40 text-[#F5D77F] flex items-center justify-center font-bold text-xs shrink-0">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="truncate">
                        <p class="text-xs font-bold text-white truncate">{{ Auth::user()->name ?? 'Admin Restoran' }}</p>
                        <p class="text-[10px] text-[#A1A1AA] truncate">{{ Auth::user()->email ?? 'admin@helios.com' }}</p>
                    </div>
                </div>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-2 px-3 rounded-lg bg-zinc-900 hover:bg-rose-500/20 text-zinc-400 hover:text-rose-300 text-xs font-semibold flex items-center justify-center gap-2 transition-colors border border-zinc-800">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Keluar (Logout)
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="min-h-screen flex flex-col lg:pl-72">
        <!-- Topbar -->
        <header class="h-20 bg-[#121214] border-b border-[#D4AF37]/20 px-6 sm:px-8 flex items-center justify-between shrink-0 sticky top-0 z-20">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = true" class="lg:hidden text-[#D4AF37] p-2 hover:text-[#F5D77F]">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <h1 class="font-['Cinzel',serif] text-lg sm:text-xl font-bold text-white tracking-wide">
                    @yield('header_title', 'Back-Office Panel')
                </h1>
            </div>

            <div class="flex items-center gap-3 sm:gap-4">
                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#18181B] border border-zinc-800 text-xs text-[#A1A1AA]">
                    <span class="w-2 h-2 rounded-full bg-[#10B981]"></span>
                    <span>Database: MySQL 8.4 Connected</span>
                </div>

                @include('admin.partials.notifications')
            </div>
        </header>

        <!-- Page Body Content -->
        <main class="p-6 sm:p-8 flex-1">
            <!-- Flash Alerts -->
            @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-500/15 border border-emerald-500/40 text-emerald-300 text-xs flex items-center gap-3">
                <i class="fa-solid fa-circle-check text-emerald-400 text-base"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            @if(session('error'))
            <div class="mb-6 p-4 rounded-xl bg-rose-500/15 border border-rose-500/40 text-rose-300 text-xs flex items-center gap-3">
                <i class="fa-solid fa-circle-exclamation text-rose-400 text-base"></i>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            @if(session('info'))
            <div class="mb-6 p-4 rounded-xl bg-blue-500/15 border border-blue-500/40 text-blue-300 text-xs flex items-center gap-3">
                <i class="fa-solid fa-circle-info text-blue-400 text-base"></i>
                <span>{{ session('info') }}</span>
            </div>
            @endif

            @if(View::hasSection('admin_content'))
                @yield('admin_content')
            @else
                @yield('content')
            @endif
        </main>
    </div>

</body>
</html>
