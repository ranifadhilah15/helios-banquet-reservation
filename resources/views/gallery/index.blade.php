@extends('layouts.app')

@section('title', 'Galeri Dokumentasi Acara & Portofolio Banquet | HELIOS')
@section('meta_description', 'Jelajahi showcase dokumentasi acara megah di HELIOS Grand Banquet Hall. Dari royal wedding hingga gala dinner korporat berskala internasional.')

@section('content')
<div class="py-12 bg-[#0B0B0C] min-h-screen" x-data="{ lightbox: false, activeImage: '', activeTitle: '', activeCategory: '', activeDate: '', activePax: '', activeCaption: '' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Section -->
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full bg-[#1A1A1E] border border-[#D4AF37]/30 text-[#F5D77F] text-xs font-bold tracking-[0.3em] uppercase mb-4 shadow-[0_0_15px_rgba(212,175,55,0.2)]">
                <i class="fa-solid fa-camera-retro text-[#D4AF37]"></i>
                PORTFOLIO &amp; SHOWCASE
            </span>
            <h1 class="font-['Cinzel',serif] text-3xl sm:text-5xl font-bold text-[#F4F4F5] tracking-wide mb-4">
                Dokumentasi Acara Istimewa
            </h1>
            <div class="w-24 h-0.5 bg-gradient-to-r from-transparent via-[#D4AF37] to-transparent mx-auto mb-5"></div>
            <p class="text-sm sm:text-base text-[#A1A1AA] leading-relaxed">
                Setiap perayaan memiliki jiwa dan keanggunan tersendiri. Saksikan bagaimana HELIOS mentransformasi visi pesta Anda menjadi momen tak terlupakan.
            </p>
        </div>

        <!-- Category Filters -->
        <div class="flex flex-wrap items-center justify-center gap-2.5 mb-12">
            @foreach($categories as $key => $label)
            <a href="{{ route('gallery.index', ['category' => $key]) }}" 
               class="px-5 py-2.5 rounded-full text-xs font-semibold uppercase tracking-wider transition-all duration-300 {{ $selectedCategory === $key ? 'bg-gradient-to-r from-[#F5D77F] to-[#D4AF37] text-black shadow-[0_2px_15px_rgba(212,175,55,0.4)]' : 'bg-[#18181B] text-[#A1A1AA] border border-zinc-800 hover:border-[#D4AF37]/50 hover:text-white' }}">
                {{ $label }}
            </a>
            @endforeach
        </div>

        <!-- Gallery Grid -->
        @if($events->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
            @foreach($events as $event)
            <div class="group relative rounded-2xl overflow-hidden bg-[#18181B] border border-[#D4AF37]/20 hover:border-[#D4AF37] hover:shadow-[0_10px_35px_rgba(212,175,55,0.25)] transition-all duration-500 cursor-pointer"
                 @click="lightbox = true; 
                         activeImage = '{{ $event->image_path }}'; 
                         activeTitle = '{{ addslashes($event->title) }}';
                         activeCategory = '{{ $event->category_label }}';
                         activeDate = '{{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('d F Y') }}';
                         activePax = '{{ $event->pax_count ? $event->pax_count . ' Pax' : '-' }}';
                         activeCaption = '{{ addslashes($event->caption ?? '') }}';">
                
                <!-- Image Container with Zoom -->
                <div class="aspect-[4/3] overflow-hidden relative">
                    <img src="{{ $event->image_path }}" 
                         alt="{{ $event->title }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 filter brightness-90 group-hover:brightness-100">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-transparent opacity-60 group-hover:opacity-40 transition-opacity"></div>
                    
                    <!-- Top Category Tag -->
                    <span class="absolute top-4 left-4 bg-black/80 backdrop-blur-md border border-[#D4AF37]/40 px-3 py-1 rounded-full text-[10px] font-bold tracking-wider text-[#F5D77F] uppercase">
                        {{ $event->category_label }}
                    </span>

                    <!-- Zoom Icon Trigger -->
                    <span class="absolute top-4 right-4 w-9 h-9 rounded-full bg-black/70 border border-[#D4AF37]/40 text-[#D4AF37] flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity transform group-hover:scale-105">
                        <i class="fa-solid fa-expand text-xs"></i>
                    </span>
                </div>

                <!-- Info Block -->
                <div class="p-6 bg-[#121214]">
                    <div class="flex items-center gap-3 text-xs text-[#A1A1AA] mb-2 font-mono">
                        <span><i class="fa-regular fa-calendar text-[#D4AF37] mr-1"></i> {{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('d M Y') }}</span>
                        @if($event->pax_count)
                        <span>•</span>
                        <span><i class="fa-solid fa-users text-[#D4AF37] mr-1"></i> {{ $event->pax_count }} Pax</span>
                        @endif
                    </div>
                    <h3 class="font-['Cinzel',serif] text-base font-bold text-white group-hover:text-[#F5D77F] transition-colors line-clamp-1 mb-2">
                        {{ $event->title }}
                    </h3>
                    @if($event->caption)
                    <p class="text-xs text-[#A1A1AA] line-clamp-2 leading-relaxed">
                        {{ $event->caption }}
                    </p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8 flex justify-center">
            {{ $events->links() }}
        </div>
        @else
        <div class="text-center py-24 rounded-3xl bg-[#121214] border border-zinc-800 text-[#71717A] max-w-lg mx-auto">
            <i class="fa-solid fa-images text-4xl mb-4 text-zinc-600"></i>
            <h3 class="font-['Cinzel',serif] text-lg font-bold text-zinc-400 mb-2">Belum Ada Dokumentasi untuk Kategori Ini</h3>
            <p class="text-xs">Silakan pilih kategori acara lain atau hubungi admin kami untuk melihat katalog foto terlengkap.</p>
        </div>
        @endif

    </div>

    <!-- Lightbox Modal -->
    <div x-show="lightbox" 
         x-cloak 
         class="fixed inset-0 z-50 bg-black/95 backdrop-blur-xl flex items-center justify-center p-4 sm:p-6"
         @click.self="lightbox = false">
        
        <button @click="lightbox = false" class="absolute top-6 right-6 text-zinc-400 hover:text-white p-2 text-2xl z-50">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="max-w-4xl w-full rounded-2xl bg-[#121214] border border-[#D4AF37]/40 overflow-hidden shadow-2xl relative">
            <div class="max-h-[65vh] overflow-hidden bg-black flex items-center justify-center">
                <img :src="activeImage" :alt="activeTitle" class="w-full h-full max-h-[65vh] object-contain">
            </div>
            <div class="p-6 bg-gradient-to-t from-[#0B0B0C] to-[#121214] border-t border-zinc-800">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-2">
                    <span class="px-3 py-1 rounded bg-[#D4AF37]/20 border border-[#D4AF37]/40 text-[#F5D77F] text-xs font-bold uppercase tracking-wider" x-text="activeCategory"></span>
                    <div class="flex items-center gap-4 text-xs text-[#A1A1AA]">
                        <span x-text="'Tanggal: ' + activeDate"></span>
                        <span>•</span>
                        <span x-text="'Tamu: ' + activePax"></span>
                    </div>
                </div>
                <h3 class="font-['Cinzel',serif] text-xl font-bold text-white mb-2" x-text="activeTitle"></h3>
                <p class="text-xs text-[#A1A1AA] leading-relaxed" x-text="activeCaption"></p>
            </div>
        </div>
    </div>
</div>
@endsection
