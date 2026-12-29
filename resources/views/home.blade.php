@extends('layouts.app')

@section('title', 'HELIOS Restaurant & Grand Banquet Hall | Modern Royale Dark Luxury')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-[90vh] flex items-center justify-center overflow-hidden pt-12 pb-24">
    <!-- Cinematic Background with Warm Ambient Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=2000&q=85" 
             alt="HELIOS Grand Banquet Hall Interior" 
             class="w-full h-full object-cover object-center filter brightness-[0.38] contrast-[1.1] scale-105 animate-pulse duration-[10000ms]">
        <div class="absolute inset-0 bg-gradient-to-t from-[#0B0B0C] via-[#0B0B0C]/60 to-transparent"></div>
        <div class="absolute inset-0 bg-radial at-top from-[#D4AF37]/15 via-transparent to-transparent"></div>
    </div>

    <!-- Content Container -->
    <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center mt-6">
        <!-- Brand Kicker -->
        <div class="inline-flex items-center gap-3 px-4 py-1.5 rounded-full bg-[#18181B]/80 border border-[#D4AF37]/35 backdrop-blur-md mb-8 shadow-[0_0_20px_rgba(212,175,55,0.2)]">
            <span class="w-2 h-2 rounded-full bg-[#D4AF37] animate-ping"></span>
            <span class="font-['Syncopate',sans-serif] text-[10px] sm:text-xs font-bold tracking-[0.35em] text-[#F5D77F] uppercase">
                LUCK &amp; LIBARE • LUXURY HOSPITALITY
            </span>
        </div>

        <!-- Main Display Heading -->
        <h1 class="font-['Cinzel',serif] text-4xl sm:text-6xl lg:text-7xl font-bold tracking-tight text-[#F4F4F5] leading-[1.12] mb-6">
            Kemewahan Aristokrat <br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#FFF0B8] via-[#D4AF37] to-[#C5A059] filter drop-shadow-[0_2px_15px_rgba(212,175,55,0.4)]">
                Untuk Momen Abadi Anda
            </span>
        </h1>

        <!-- Subtitle -->
        <p class="max-w-2xl mx-auto text-base sm:text-lg text-[#D4D4D8] font-light leading-relaxed mb-10">
            Perpaduan keagungan arsitektur Grand Banquet Hall berkapasitas hingga 1.000 tamu dan sajian kuliner <strong class="font-semibold text-white">haute gastronomy</strong> peraih penghargaan. Kunci tanggal impian Anda secara <strong class="font-semibold text-white">real-time</strong> tanpa risiko tumpang tindih.
        </p>

        <!-- CTA Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 sm:gap-6">
            <a href="{{ route('reservations.index') }}" 
               class="w-full sm:w-auto px-8 py-4 rounded-full bg-gradient-to-r from-[#F5D77F] via-[#D4AF37] to-[#997A2E] text-black font-semibold text-sm tracking-widest uppercase shadow-[0_4px_25px_rgba(212,175,55,0.4)] hover:shadow-[0_6px_35px_rgba(212,175,55,0.6)] hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
                <span class="relative z-10 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-calendar-days text-base"></i>
                    Cek Kalender Ketersediaan
                </span>
                <span class="absolute inset-0 bg-gradient-to-r from-[#FFF0B8] to-[#E5C158] opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
            </a>

            <a href="#overview" 
               class="w-full sm:w-auto px-8 py-4 rounded-full bg-[#121214]/80 border border-[#D4AF37]/50 text-[#F5D77F] font-semibold text-sm tracking-widest uppercase backdrop-blur-md hover:bg-[#D4AF37]/15 hover:border-[#D4AF37] hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-2">
                <i class="fa-solid fa-compass text-base"></i>
                Jelajahi Venue Hall
            </a>
        </div>

        <!-- Quick Stats Strip -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-16 max-w-4xl mx-auto pt-10 border-t border-[#D4AF37]/20">
            <div class="text-center p-3">
                <p class="font-['Cinzel',serif] text-2xl sm:text-3xl font-bold text-[#F5D77F]">1.000+</p>
                <p class="text-xs tracking-wider text-[#A1A1AA] uppercase mt-1">Kapasitas Tamu</p>
            </div>
            <div class="text-center p-3">
                <p class="font-['Cinzel',serif] text-2xl sm:text-3xl font-bold text-[#F5D77F]">40 M²</p>
                <p class="text-xs tracking-wider text-[#A1A1AA] uppercase mt-1">LED Wall Ultra-HD</p>
            </div>
            <div class="text-center p-3">
                <p class="font-['Cinzel',serif] text-2xl sm:text-3xl font-bold text-[#F5D77F]">100%</p>
                <p class="text-xs tracking-wider text-[#A1A1AA] uppercase mt-1">Zero Double-Booking</p>
            </div>
            <div class="text-center p-3">
                <p class="font-['Cinzel',serif] text-2xl sm:text-3xl font-bold text-[#F5D77F]">5 ★</p>
                <p class="text-xs tracking-wider text-[#A1A1AA] uppercase mt-1">Hospitality Service</p>
            </div>
        </div>
    </div>
</section>

<!-- Overview Banquet Hall Section (F-02) -->
<section id="overview" class="py-24 bg-[#0B0B0C] relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <p class="font-['Syncopate',sans-serif] text-xs font-bold tracking-[0.35em] text-[#D4AF37] uppercase mb-2">VENUE SPECIFICATIONS</p>
            <h2 class="font-['Cinzel',serif] text-3xl sm:text-4xl font-bold text-[#F4F4F5] tracking-wide mb-4">
                Kemegahan Tanpa Batas Grand Banquet Hall
            </h2>
            <div class="w-24 h-0.5 bg-gradient-to-r from-transparent via-[#D4AF37] to-transparent mx-auto mb-6"></div>
            <p class="text-sm sm:text-base text-[#A1A1AA] leading-relaxed">
                Dirancang khusus dengan standar akustik internasional dan pencahayaan cerdas yang dapat disesuaikan dengan setiap karakter pesta agung Anda.
            </p>
        </div>

        <!-- 4 Pillar Specification Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
            <!-- Card 1 -->
            <div class="p-8 rounded-2xl bg-gradient-to-b from-[#1A1A1E]/80 to-[#121214]/90 border border-[#D4AF37]/20 backdrop-blur-md hover:border-[#D4AF37]/60 hover:-translate-y-1 transition-all duration-300 group shadow-lg">
                <div class="w-14 h-14 rounded-xl bg-[#2D2307] border border-[#D4AF37]/40 flex items-center justify-center text-[#F5D77F] text-2xl mb-6 group-hover:scale-110 group-hover:shadow-[0_0_20px_rgba(212,175,55,0.4)] transition-all">
                    <i class="fa-solid fa-users-viewfinder"></i>
                </div>
                <h3 class="font-['Cinzel',serif] text-lg font-bold text-[#F4F4F5] mb-2 group-hover:text-[#F5D77F] transition-colors">
                    Kapasitas Fleksibel
                </h3>
                <p class="text-xs text-[#A1A1AA] leading-relaxed">
                    Hingga 1.000 pax untuk konsep Standing Cocktail Party atau 450 pax untuk Round Table Gala Dinner dengan sirkulasi ruang yang lega.
                </p>
            </div>

            <!-- Card 2 -->
            <div class="p-8 rounded-2xl bg-gradient-to-b from-[#1A1A1E]/80 to-[#121214]/90 border border-[#D4AF37]/20 backdrop-blur-md hover:border-[#D4AF37]/60 hover:-translate-y-1 transition-all duration-300 group shadow-lg">
                <div class="w-14 h-14 rounded-xl bg-[#2D2307] border border-[#D4AF37]/40 flex items-center justify-center text-[#F5D77F] text-2xl mb-6 group-hover:scale-110 group-hover:shadow-[0_0_20px_rgba(212,175,55,0.4)] transition-all">
                    <i class="fa-solid fa-tv"></i>
                </div>
                <h3 class="font-['Cinzel',serif] text-lg font-bold text-[#F4F4F5] mb-2 group-hover:text-[#F5D77F] transition-colors">
                    LED Wall P2.5 Ultra-HD
                </h3>
                <p class="text-xs text-[#A1A1AA] leading-relaxed">
                    Layar raksasa 10 x 4 meter beresolusi tinggi dengan prosesor visual mutakhir untuk video mapping dan sinematografi acara megah.
                </p>
            </div>

            <!-- Card 3 -->
            <div class="p-8 rounded-2xl bg-gradient-to-b from-[#1A1A1E]/80 to-[#121214]/90 border border-[#D4AF37]/20 backdrop-blur-md hover:border-[#D4AF37]/60 hover:-translate-y-1 transition-all duration-300 group shadow-lg">
                <div class="w-14 h-14 rounded-xl bg-[#2D2307] border border-[#D4AF37]/40 flex items-center justify-center text-[#F5D77F] text-2xl mb-6 group-hover:scale-110 group-hover:shadow-[0_0_20px_rgba(212,175,55,0.4)] transition-all">
                    <i class="fa-solid fa-volume-high"></i>
                </div>
                <h3 class="font-['Cinzel',serif] text-lg font-bold text-[#F4F4F5] mb-2 group-hover:text-[#F5D77F] transition-colors">
                    Concert Line-Array
                </h3>
                <p class="text-xs text-[#A1A1AA] leading-relaxed">
                    Sistem audio terkalibrasi 20.000 Watt dengan mikrofon nirkabel Shure Axient Digital untuk kejelasan suara sempurna di setiap sudut.
                </p>
            </div>

            <!-- Card 4 -->
            <div class="p-8 rounded-2xl bg-gradient-to-b from-[#1A1A1E]/80 to-[#121214]/90 border border-[#D4AF37]/20 backdrop-blur-md hover:border-[#D4AF37]/60 hover:-translate-y-1 transition-all duration-300 group shadow-lg">
                <div class="w-14 h-14 rounded-xl bg-[#2D2307] border border-[#D4AF37]/40 flex items-center justify-center text-[#F5D77F] text-2xl mb-6 group-hover:scale-110 group-hover:shadow-[0_0_20px_rgba(212,175,55,0.4)] transition-all">
                    <i class="fa-solid fa-crown"></i>
                </div>
                <h3 class="font-['Cinzel',serif] text-lg font-bold text-[#F4F4F5] mb-2 group-hover:text-[#F5D77F] transition-colors">
                    Bridal Suite &amp; VIP Lounge
                </h3>
                <p class="text-xs text-[#A1A1AA] leading-relaxed">
                    Ruang privat mewah berpenerangan nyaman untuk mempelai, keluarga inti, dan pembicara VIP lengkap dengan kamar mandi en-suite.
                </p>
            </div>
        </div>

        <!-- Venue Showcase Visual Split -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center rounded-3xl bg-[#121214]/70 border border-[#D4AF37]/20 p-8 sm:p-12 overflow-hidden relative">
            <div class="space-y-6">
                <span class="inline-block px-3 py-1 rounded bg-[#D4AF37]/15 text-[#F5D77F] text-xs font-semibold tracking-widest uppercase">
                    LAYOUT &amp; AMBIANCE
                </span>
                <h3 class="font-['Cinzel',serif] text-2xl sm:text-3xl font-bold text-[#F4F4F5] leading-snug">
                    Tata Ruang Sempurna dengan Sentuhan Emas Aristokrat
                </h3>
                <p class="text-sm text-[#A1A1AA] leading-relaxed">
                    Setiap detil banquet hall kami dirancang dengan cermat — mulai dari karpet beludru kedap suara, pencahayaan temaram hangat dari chandelier kristal bohemia, hingga alur pelayanan pelayan terlatih yang menjamin kelancaran jalannya acara.
                </p>
                <div class="space-y-3 pt-2">
                    <div class="flex items-center gap-3 text-sm text-[#E4E4E7]">
                        <i class="fa-solid fa-circle-check text-[#D4AF37]"></i>
                        <span>Tinggi langit-langit hall mencapai 8 meter (Grand High Ceiling)</span>
                    </div>
                    <div class="flex items-center gap-3 text-sm text-[#E4E4E7]">
                        <i class="fa-solid fa-circle-check text-[#D4AF37]"></i>
                        <span>Akses lift privat dan jalur loading khusus vendor dekorasi</span>
                    </div>
                    <div class="flex items-center gap-3 text-sm text-[#E4E4E7]">
                        <i class="fa-solid fa-circle-check text-[#D4AF37]"></i>
                        <span>Kitchenette satelit khusus menjaga suhu dan kesegaran hidangan</span>
                    </div>
                </div>
                <div class="pt-4">
                    <a href="{{ route('reservations.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-gradient-to-r from-[#F5D77F] to-[#D4AF37] text-black font-semibold text-xs tracking-wider uppercase hover:shadow-[0_0_20px_rgba(212,175,55,0.4)] transition-all">
                        Pilih Sesi &amp; Kunci Tanggal
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Virtual Tour / Visual Frame -->
            <div class="relative rounded-2xl overflow-hidden border border-[#D4AF37]/30 shadow-2xl group">
                <img src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1200&q=80" 
                     alt="Banquet Setup" 
                     class="w-full h-[400px] object-cover group-hover:scale-105 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex items-end p-6">
                    <div>
                        <span class="text-xs font-semibold text-[#F5D77F] tracking-widest uppercase">360° ARCHITECTURAL VIEW</span>
                        <p class="font-['Cinzel',serif] text-lg font-bold text-white">Grand Ballroom Helios Wedding Setup</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Packages Section (F-02 & F-05) -->
<section id="packages" class="py-24 bg-[#0E0E10] border-t border-[#D4AF37]/20 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Title -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <p class="font-['Syncopate',sans-serif] text-xs font-bold tracking-[0.35em] text-[#D4AF37] uppercase mb-2">CURATED COLLECTIONS</p>
            <h2 class="font-['Cinzel',serif] text-3xl sm:text-4xl font-bold text-[#F4F4F5] tracking-wide mb-4">
                Pilihan Paket Banquet Eksklusif
            </h2>
            <div class="w-24 h-0.5 bg-gradient-to-r from-transparent via-[#D4AF37] to-transparent mx-auto mb-6"></div>
            <p class="text-sm sm:text-base text-[#A1A1AA] leading-relaxed">
                Setiap paket dirancang komprehensif, mencakup venue berfasilitas lengkap serta jamuan santap berkelas tinggi tanpa biaya tersembunyi.
            </p>
        </div>

        <!-- Packages Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($packages as $pkg)
            <div class="rounded-2xl bg-gradient-to-b from-[#18181B] to-[#121214] border border-[#D4AF37]/25 p-7 flex flex-col justify-between hover:border-[#D4AF37] hover:shadow-[0_10px_35px_rgba(212,175,55,0.25)] hover:-translate-y-1.5 transition-all duration-300 relative group">
                <div>
                    <!-- Package Name -->
                    <h3 class="font-['Cinzel',serif] text-xl font-bold text-[#F4F4F5] mb-2 group-hover:text-[#F5D77F] transition-colors">
                        {{ $pkg->name }}
                    </h3>
                    <p class="text-xs text-[#A1A1AA] mb-6 line-clamp-2 leading-relaxed">
                        {{ $pkg->description }}
                    </p>

                    <!-- Price Box -->
                    <div class="py-4 px-4 rounded-xl bg-[#0B0B0C] border border-[#D4AF37]/20 mb-6 text-center">
                        <span class="text-[11px] text-[#A1A1AA] uppercase tracking-wider block">Mulai Dari</span>
                        <div class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl font-bold text-[#F5D77F] mt-0.5">
                            Rp {{ number_format($pkg->price_per_pax, 0, ',', '.') }}
                            <span class="text-xs text-[#A1A1AA] font-normal">/ pax</span>
                        </div>
                        <span class="text-[10px] text-[#D4AF37] block mt-1">Min. Pemesanan {{ $pkg->min_pax }} Pax</span>
                    </div>

                    <!-- Facilities Included -->
                    <div class="space-y-2.5 mb-8">
                        <span class="text-[11px] uppercase tracking-wider text-[#A1A1AA] font-semibold block mb-3">Fasilitas Termasuk:</span>
                        @if(is_array($pkg->facilities_included))
                            @foreach($pkg->facilities_included as $facility)
                            <div class="flex items-start gap-2.5 text-xs text-[#D4D4D8]">
                                <i class="fa-solid fa-check text-[#D4AF37] text-xs mt-0.5 shrink-0"></i>
                                <span class="leading-relaxed">{{ $facility }}</span>
                            </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <!-- CTA -->
                <a href="{{ route('reservations.index') }}" 
                   class="w-full text-center py-3 rounded-full bg-gradient-to-r from-[#F5D77F]/90 to-[#D4AF37]/90 text-black font-bold text-xs uppercase tracking-wider hover:from-[#F5D77F] hover:to-[#D4AF37] shadow-[0_2px_15px_rgba(212,175,55,0.3)] transition-all">
                    Pilih &amp; Kunci Tanggal
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Showcase Galeri & Event Section (F-03) -->
<section id="gallery" class="py-24 bg-[#0B0B0C] relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6">
            <div>
                <p class="font-['Syncopate',sans-serif] text-xs font-bold tracking-[0.35em] text-[#D4AF37] uppercase mb-2">EVENT PORTFOLIO</p>
                <h2 class="font-['Cinzel',serif] text-3xl sm:text-4xl font-bold text-[#F4F4F5] tracking-wide">
                    Dokumentasi Momen Gemilang
                </h2>
                <div class="w-20 h-0.5 bg-[#D4AF37] mt-3"></div>
            </div>
            <a href="{{ route('gallery.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold tracking-widest text-[#F5D77F] uppercase hover:text-white transition-colors group">
                <span>Lihat Seluruh Galeri Acara</span>
                <i class="fa-solid fa-arrow-right-long transition-transform group-hover:translate-x-1"></i>
            </a>
        </div>

        <!-- Featured Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($featuredEvents as $event)
            <div class="group relative rounded-2xl overflow-hidden bg-[#18181B] border border-[#D4AF37]/20 hover:border-[#D4AF37]/60 shadow-xl transition-all duration-300">
                <div class="aspect-[4/3] overflow-hidden">
                    <img src="{{ $event->image_path }}" 
                         alt="{{ $event->title }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 filter brightness-90 group-hover:brightness-100">
                </div>
                <!-- Category Tag -->
                <div class="absolute top-4 left-4 bg-black/75 backdrop-blur-md border border-[#D4AF37]/40 px-3 py-1 rounded-full text-[10px] font-semibold tracking-wider text-[#F5D77F] uppercase">
                    {{ $event->category_label }}
                </div>
                <!-- Card Footer Overlay -->
                <div class="p-6 bg-gradient-to-t from-[#121214] via-[#121214]/95 to-transparent">
                    <div class="flex items-center gap-3 text-xs text-[#A1A1AA] mb-2">
                        <span><i class="fa-regular fa-calendar text-[#D4AF37] mr-1"></i> {{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('d M Y') }}</span>
                        @if($event->pax_count)
                        <span>•</span>
                        <span><i class="fa-solid fa-users text-[#D4AF37] mr-1"></i> {{ $event->pax_count }} Pax</span>
                        @endif
                    </div>
                    <h3 class="font-['Cinzel',serif] text-base font-bold text-white group-hover:text-[#F5D77F] transition-colors line-clamp-1">
                        {{ $event->title }}
                    </h3>
                    @if($event->caption)
                    <p class="text-xs text-[#A1A1AA] mt-2 line-clamp-2 leading-relaxed">
                        {{ $event->caption }}
                    </p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Menu Restoran & Dining Highlights (F-01) -->
<section id="dining" class="py-24 bg-[#0E0E10] border-t border-[#D4AF37]/20 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <p class="font-['Syncopate',sans-serif] text-xs font-bold tracking-[0.35em] text-[#D4AF37] uppercase mb-2">CULINARY EXCELLENCE</p>
            <h2 class="font-['Cinzel',serif] text-3xl sm:text-4xl font-bold text-[#F4F4F5] tracking-wide mb-4">
                Sajian Fine-Dining &amp; Banquet Masterpiece
            </h2>
            <div class="w-24 h-0.5 bg-gradient-to-r from-transparent via-[#D4AF37] to-transparent mx-auto mb-6"></div>
            <p class="text-sm sm:text-base text-[#A1A1AA] leading-relaxed">
                Setiap hidangan disiapkan dengan bahan-bahan organik dan impor premium oleh tim kuliner berpengalaman internasional.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($menuItems as $item)
            <div class="rounded-2xl bg-[#121214] border border-[#D4AF37]/20 overflow-hidden hover:border-[#D4AF37]/50 hover:shadow-[0_8px_30px_rgba(212,175,55,0.18)] transition-all duration-300 group">
                <div class="h-48 overflow-hidden relative">
                    <img src="{{ $item->image_path ?? 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=800&q=80' }}" 
                         alt="{{ $item->name }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <span class="absolute bottom-3 right-3 bg-black/80 backdrop-blur-md px-2.5 py-1 rounded text-[10px] font-bold text-[#F5D77F] uppercase tracking-wider border border-[#D4AF37]/30">
                        {{ $item->category_label }}
                    </span>
                </div>
                <div class="p-5">
                    <div class="flex items-baseline justify-between gap-2 mb-2">
                        <h3 class="font-['Cinzel',serif] text-sm font-bold text-[#F4F4F5] group-hover:text-[#F5D77F] transition-colors line-clamp-1">
                            {{ $item->name }}
                        </h3>
                    </div>
                    <p class="text-xs text-[#A1A1AA] line-clamp-2 leading-relaxed mb-4">
                        {{ $item->description }}
                    </p>
                    <div class="pt-3 border-t border-zinc-800 flex items-center justify-between">
                        <span class="text-xs text-[#A1A1AA]">Harga Reservasi</span>
                        <span class="font-['Plus_Jakarta_Sans',sans-serif] text-sm font-bold text-[#F5D77F]">
                            Rp {{ number_format($item->price, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Dining Packages CTA -->
        <div class="mt-14 text-center">
            <a href="{{ route('dining.index') }}" 
               class="inline-flex items-center gap-2.5 px-8 py-3.5 rounded-full bg-gradient-to-r from-[#F5D77F] via-[#D4AF37] to-[#997A2E] text-black font-extrabold text-xs uppercase tracking-widest shadow-[0_4px_25px_rgba(212,175,55,0.45)] hover:shadow-[0_6px_35px_rgba(212,175,55,0.65)] hover:-translate-y-0.5 transition-all">
                <i class="fa-solid fa-utensils"></i>
                <span>Lihat Seluruh Paket Dining &amp; Reservasi Meja</span>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Google Maps Venue Location Section (F-01) -->
<section class="py-20 bg-[#0B0B0C] border-t border-[#D4AF37]/20 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/30 overflow-hidden shadow-2xl grid grid-cols-1 lg:grid-cols-3">
            <div class="p-8 sm:p-12 lg:col-span-1 flex flex-col justify-between space-y-6">
                <div>
                    <span class="text-xs font-bold tracking-[0.35em] text-[#D4AF37] uppercase">STRATEGIC LOCATION</span>
                    <h3 class="font-['Cinzel',serif] text-2xl font-bold text-white mt-2 mb-4">
                        Kunjungi Venue Kami
                    </h3>
                    <p class="text-xs text-[#A1A1AA] leading-relaxed mb-6">
                        Terletak di kawasan prestisius Golf Island Pantai Indah Kapuk (PIK) dengan panorama pesisir yang eksklusif, akses jalan tol langsung, dan area parkir luas berkapasitas 300+ kendaraan disertai layanan valet gratis untuk tamu VIP.
                    </p>
                    <div class="space-y-3 text-xs text-[#D4D4D8]">
                        <p class="flex items-start gap-3">
                            <i class="fa-solid fa-map-pin text-[#D4AF37] text-sm mt-0.5 shrink-0"></i>
                            <span>Ruko Golf Island, Pantai Indah Kapuk St No.250 Blok E, RT.6/RW.2, Kamal Muara, Penjaringan, KOTA ADM, Jakarta 14470</span>
                        </p>
                        <p class="flex items-center gap-3">
                            <i class="fa-solid fa-phone text-[#D4AF37] text-sm shrink-0"></i>
                            <span>(021) 555-8888 (Hunting)</span>
                        </p>
                        <p class="flex items-center gap-3">
                            <i class="fa-solid fa-envelope text-[#D4AF37] text-sm shrink-0"></i>
                            <span>inquiry@helios-banquet.com</span>
                        </p>
                    </div>
                </div>

                <div class="pt-6 border-t border-zinc-800">
                    <a href="https://www.google.com/maps/search/?api=1&query=-6.089732237811713,106.74547594057033" target="_blank" class="w-full inline-flex items-center justify-center gap-2 py-3 rounded-full bg-[#1A1A1E] border border-[#D4AF37]/50 text-[#F5D77F] text-xs font-bold uppercase tracking-wider hover:bg-[#D4AF37] hover:text-black transition-all">
                        <i class="fa-solid fa-diamond-turn-right"></i>
                        Buka di Google Maps
                    </a>
                </div>
            </div>

            <!-- Map View Simulation -->
            <div class="lg:col-span-2 h-[380px] lg:h-auto bg-zinc-900 relative">
                <iframe 
                    title="Helios Restaurant Location - Golf Island PIK"
                    class="w-full h-full border-0 filter invert-[0.9] hue-rotate-[180deg] contrast-[1.2]" 
                    src="https://maps.google.com/maps?q=-6.089732237811713,106.74547594057033&hl=id&z=17&output=embed" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
</section>
@endsection
