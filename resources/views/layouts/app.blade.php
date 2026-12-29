<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HELIOS Restaurant & Grand Banquet Hall') | Luck & Libare</title>
    <meta name="description" content="@yield('meta_description', 'HELIOS Restaurant & Grand Banquet Hall. Venue banquet mewah aristokrat bintang lima dengan kalender ketersediaan real-time dan jamuan fine dining eksklusif.')">

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <!-- Google Fonts: Cinzel, Syncopate, Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Syncopate:wght@400;700&display=swap" rel="stylesheet">

    <!-- Font Awesome / Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0B0B0C] text-[#F4F4F5] font-['Plus_Jakarta_Sans',sans-serif] selection:bg-[#D4AF37] selection:text-black antialiased overflow-x-hidden min-h-screen flex flex-col" x-data="{ mobileNav: false }">

    <!-- Top Announcement Bar -->
    <div class="bg-[#121214] border-b border-[#D4AF37]/20 py-1.5 px-4 text-center text-xs tracking-wider text-[#A1A1AA]">
        <span class="inline-flex items-center gap-2">
            <span class="inline-block w-2 h-2 rounded-full bg-[#10B981] animate-pulse"></span>
            <span class="text-[#E5C158] font-semibold">Ketersediaan Musim 2026/2027 Telah Dibuka</span>
            <span class="hidden md:inline">• Reservasi Online &amp; Penguncian Tanggal Bebas Double-Booking</span>
        </span>
    </div>

    <!-- Sticky Glassmorphic Navigation -->
    <header class="sticky top-0 z-40 bg-[#0B0B0C]/85 backdrop-blur-xl border-b border-[#D4AF37]/20 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Brand Logo & Emblem -->
                <a href="{{ route('home') }}" class="flex items-center gap-3.5 group">
                    <img src="{{ asset('images/logo.png') }}" alt="HELIOS" class="h-12 w-auto object-contain transition-transform duration-300 group-hover:scale-105 filter drop-shadow-[0_0_10px_rgba(212,175,55,0.3)]">
                    <div class="flex flex-col">
                        <span class="font-['Cinzel',serif] text-xl font-bold tracking-[0.2em] text-[#D4AF37] leading-none group-hover:text-[#F5D77F] transition-colors">HELIOS</span>
                        <span class="font-['Syncopate',sans-serif] text-[9px] tracking-[0.35em] text-[#A1A1AA] uppercase mt-1">LUCK &amp; LIBARE</span>
                    </div>
                </a>

                <!-- Desktop Navigation Menu -->
                    <a href="{{ route('home') }}" class="text-sm font-medium tracking-wider text-[#F4F4F5] hover:text-[#D4AF37] transition-colors">BERANDA</a>
                    <a href="{{ route('home') }}#overview" class="text-sm font-medium tracking-wider text-[#A1A1AA] hover:text-[#D4AF37] transition-colors">BANQUET HALL</a>
                    <a href="{{ route('home') }}#packages" class="text-sm font-medium tracking-wider text-[#A1A1AA] hover:text-[#D4AF37] transition-colors">PAKET ACARA</a>
                    <a href="{{ route('dining.index') }}" class="text-sm font-medium tracking-wider text-[#A1A1AA] hover:text-[#D4AF37] transition-colors">RESTORAN &amp; DINING</a>
                    <a href="{{ route('gallery.index') }}" class="text-sm font-medium tracking-wider text-[#A1A1AA] hover:text-[#D4AF37] transition-colors">GALERI EVENT</a>
                </nav>

                <!-- Action CTA -->
                <div class="hidden md:flex items-center gap-4">
                    <a href="{{ route('reservations.index') }}" class="relative group overflow-hidden rounded-full p-[1px] focus:outline-none">
                        <span class="absolute inset-0 bg-gradient-to-r from-[#F5D77F] via-[#D4AF37] to-[#997A2E] rounded-full transition-all duration-300 group-hover:opacity-90"></span>
                        <span class="relative flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#0B0B0C] text-[#F5D77F] font-semibold text-xs tracking-wider uppercase transition-all duration-300 group-hover:bg-transparent group-hover:text-black">
                            <i class="fa-regular fa-calendar-check text-sm"></i>
                            Cek Kalender &amp; Reservasi
                        </span>
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center gap-2">
                    <a href="{{ route('reservations.index') }}" class="px-3 py-1.5 rounded-full bg-gradient-to-r from-[#F5D77F] to-[#D4AF37] text-black font-bold text-xs uppercase">
                        Book
                    </a>
                    <button @click="mobileNav = !mobileNav" class="text-[#D4AF37] p-2 hover:text-[#F5D77F] focus:outline-none" aria-label="Toggle Menu">
                        <i class="fa-solid fa-bars text-xl" x-show="!mobileNav"></i>
                        <i class="fa-solid fa-xmark text-xl" x-show="mobileNav" style="display: none;"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div x-show="mobileNav" x-cloak 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-4"
             class="md:hidden bg-[#121214] border-b border-[#D4AF37]/20 px-6 py-6 space-y-4">
            <a href="{{ route('home') }}" @click="mobileNav = false" class="block text-base tracking-wider text-[#F4F4F5] hover:text-[#D4AF37]">BERANDA</a>
            <a href="{{ route('home') }}#overview" @click="mobileNav = false" class="block text-base tracking-wider text-[#A1A1AA] hover:text-[#D4AF37]">BANQUET HALL</a>
            <a href="{{ route('home') }}#packages" @click="mobileNav = false" class="block text-base tracking-wider text-[#A1A1AA] hover:text-[#D4AF37]">PAKET ACARA</a>
            <a href="{{ route('dining.index') }}" @click="mobileNav = false" class="block text-base tracking-wider text-[#A1A1AA] hover:text-[#D4AF37]">RESTORAN &amp; DINING</a>
            <a href="{{ route('gallery.index') }}" @click="mobileNav = false" class="block text-base tracking-wider text-[#A1A1AA] hover:text-[#D4AF37]">GALERI EVENT</a>
            <div class="pt-4 border-t border-zinc-800 flex flex-col gap-2">
                <a href="{{ route('reservations.index') }}" class="w-full text-center py-3 rounded-xl bg-gradient-to-r from-[#F5D77F] via-[#D4AF37] to-[#997A2E] text-black font-bold text-sm tracking-wider uppercase">
                    Cek Kalender &amp; Reservasi
                </a>
                <a href="{{ route('admin.login') }}" class="w-full text-center py-2 text-xs text-[#A1A1AA] hover:text-[#D4AF37]">
                    Login Panel Admin
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Floating WhatsApp Action Button -->
    <div class="fixed bottom-6 right-6 z-50">
        <a href="https://wa.me/{{ config('services.whatsapp.admin_number', '6282299182200') }}?text={{ urlencode('Halo Admin HELIOS, saya ingin konsultasi mengenai Banquet Hall & reservasi tanggal.') }}" 
           target="_blank" 
           rel="noopener noreferrer"
           class="flex items-center gap-2.5 px-4 py-3 rounded-full bg-[#25D366] text-white font-semibold text-sm shadow-[0_4px_20px_rgba(37,211,102,0.4)] hover:shadow-[0_6px_28px_rgba(37,211,102,0.6)] hover:scale-105 transition-all duration-300 group"
           title="Hubungi Sales Banquet via WhatsApp">
            <i class="fa-brands fa-whatsapp text-xl"></i>
            <span class="hidden sm:inline font-medium">Konsultasi WhatsApp</span>
        </a>
    </div>

    <!-- Luxury Dark Footer -->
    <footer class="bg-[#0B0B0C] border-t border-[#D4AF37]/20 pt-16 pb-12 mt-20 relative overflow-hidden">
        <!-- Ambient decorative glow -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-3/4 h-24 bg-gradient-to-b from-[#D4AF37]/10 to-transparent blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                <!-- Col 1: Brand Info -->
                <div class="md:col-span-1 space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo.png') }}" alt="HELIOS" class="h-12 w-auto object-contain filter drop-shadow-[0_0_8px_rgba(212,175,55,0.4)]">
                        <div>
                            <span class="font-['Cinzel',serif] text-xl font-bold tracking-[0.2em] text-[#D4AF37]">HELIOS</span>
                            <p class="font-['Syncopate',sans-serif] text-[9px] tracking-[0.35em] text-[#A1A1AA]">LUCK &amp; LIBARE</p>
                        </div>
                    </div>
                    <p class="text-xs text-[#A1A1AA] leading-relaxed">
                        Destinasi fine dining dan grand banquet hall aristokrat peraih penghargaan. Menghadirkan panggung kemewahan tanpa cela untuk pesta pernikahan impian, gala korporat, dan perayaan berharga.
                    </p>
                    <div class="flex items-center gap-3 pt-2">
                        <a href="https://instagram.com" target="_blank" class="w-8 h-8 rounded-full bg-[#18181B] border border-[#D4AF37]/30 flex items-center justify-center text-[#D4AF37] hover:bg-[#D4AF37] hover:text-black transition-colors" aria-label="Instagram">
                            <i class="fa-brands fa-instagram text-sm"></i>
                        </a>
                        <a href="https://facebook.com" target="_blank" class="w-8 h-8 rounded-full bg-[#18181B] border border-[#D4AF37]/30 flex items-center justify-center text-[#D4AF37] hover:bg-[#D4AF37] hover:text-black transition-colors" aria-label="Facebook">
                            <i class="fa-brands fa-facebook-f text-sm"></i>
                        </a>
                        <a href="https://wa.me/{{ config('services.whatsapp.admin_number', '6282299182200') }}" target="_blank" class="w-8 h-8 rounded-full bg-[#18181B] border border-[#D4AF37]/30 flex items-center justify-center text-[#D4AF37] hover:bg-[#D4AF37] hover:text-black transition-colors" aria-label="WhatsApp">
                            <i class="fa-brands fa-whatsapp text-sm"></i>
                        </a>
                    </div>
                </div>

                <!-- Col 2: Navigation Links -->
                <div>
                    <h3 class="font-['Cinzel',serif] text-sm font-semibold tracking-widest text-[#F5D77F] uppercase mb-4">Navigasi Utama</h3>
                    <ul class="space-y-2.5 text-xs text-[#A1A1AA]">
                        <li><a href="{{ route('home') }}" class="hover:text-[#D4AF37] transition-colors">Profil Restoran</a></li>
                        <li><a href="{{ route('home') }}#overview" class="hover:text-[#D4AF37] transition-colors">Spesifikasi Banquet Hall</a></li>
                        <li><a href="{{ route('home') }}#packages" class="hover:text-[#D4AF37] transition-colors">Paket &amp; Investasi</a></li>
                        <li><a href="{{ route('gallery.index') }}" class="hover:text-[#D4AF37] transition-colors">Showcase Dokumentasi Acara</a></li>
                        <li><a href="{{ route('reservations.index') }}" class="hover:text-[#D4AF37] transition-colors">Kalender Ketersediaan Real-Time</a></li>
                        <li><a href="{{ route('admin.login') }}" class="hover:text-[#D4AF37] transition-colors text-zinc-500">Back-Office Admin</a></li>
                    </ul>
                </div>

                <!-- Col 3: Specifications -->
                <div>
                    <h3 class="font-['Cinzel',serif] text-sm font-semibold tracking-widest text-[#F5D77F] uppercase mb-4">Fasilitas Hall</h3>
                    <ul class="space-y-2 text-xs text-[#A1A1AA]">
                        <li class="flex items-center gap-2"><i class="fa-solid fa-users text-[#D4AF37] text-xs"></i> Standing: 1.000 Pax / Round: 450 Pax</li>
                        <li class="flex items-center gap-2"><i class="fa-solid fa-tv text-[#D4AF37] text-xs"></i> LED Wall P2.5 Ultra-HD 10x4m</li>
                        <li class="flex items-center gap-2"><i class="fa-solid fa-volume-high text-[#D4AF37] text-xs"></i> Line-Array Sound System 20k Watt</li>
                        <li class="flex items-center gap-2"><i class="fa-solid fa-door-closed text-[#D4AF37] text-xs"></i> Bridal Suite &amp; 2 VIP Holding Rooms</li>
                        <li class="flex items-center gap-2"><i class="fa-solid fa-square-parking text-[#D4AF37] text-xs"></i> Private Valet Parking Service</li>
                    </ul>
                </div>

                <!-- Col 4: Contact & Venue Location -->
                <div>
                    <h3 class="font-['Cinzel',serif] text-sm font-semibold tracking-widest text-[#F5D77F] uppercase mb-4">Lokasi &amp; Kontak</h3>
                    <div class="space-y-3 text-xs text-[#A1A1AA]">
                        <p class="flex items-start gap-2">
                            <i class="fa-solid fa-location-dot text-[#D4AF37] mt-0.5 shrink-0"></i>
                            <span>Ruko Golf Island, Pantai Indah Kapuk St No.250 Blok E, RT.6/RW.2, Kamal Muara, Penjaringan, Jakarta 14470</span>
                        </p>
                        <p class="flex items-center gap-2">
                            <i class="fa-solid fa-phone text-[#D4AF37]"></i>
                            <span>(021) 555-8888 / 0822-9918-2200</span>
                        </p>
                        <p class="flex items-center gap-2">
                            <i class="fa-solid fa-envelope text-[#D4AF37]"></i>
                            <span>banquet@helios-restaurant.com</span>
                        </p>
                        <p class="flex items-center gap-2 text-[#E5C158]">
                            <i class="fa-regular fa-clock text-[#D4AF37]"></i>
                            <span>Buka Setiap Hari: 08.00 - 23.00 WIB</span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright -->
            <div class="border-t border-zinc-900 pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-[#71717A]">
                <p>&copy; {{ date('Y') }} HELIOS Restaurant &amp; Grand Banquet Hall ("Luck &amp; Libare"). Seluruh hak cipta dilindungi undang-undang.</p>
                <div class="flex items-center gap-6">
                    <span class="hover:text-[#D4AF37] transition-colors cursor-pointer">Kebijakan Privasi</span>
                    <span class="hover:text-[#D4AF37] transition-colors cursor-pointer">Syarat &amp; Ketentuan Reservasi</span>
                    <a href="{{ route('admin.login') }}" class="text-[#D4AF37] hover:underline">Portal Staf</a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
