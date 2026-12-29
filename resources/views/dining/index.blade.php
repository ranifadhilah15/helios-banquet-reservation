@extends('layouts.app')

@section('title', 'Restoran & Paket Dining Eksklusif | HELIOS')
@section('meta_description', 'Reservasi meja dan nikmati pilihan paket dining eksklusif di HELIOS Restaurant. Dari Romantic Candlelight Dinner hingga VIP Private Room.')

@section('content')
<div class="py-12 bg-[#0B0B0C] min-h-screen text-[#F4F4F5]"
     x-data="diningApp({{ $diningPackages->toJson() }}, {{ $menuItems->toJson() }}, {{ json_encode($diningScheduleMeta) }})"
     x-init="initApp()">

    <!-- Hero Header -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16">
        <div class="text-center max-w-3xl mx-auto">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#1A1A1E] border border-[#D4AF37]/35 text-[#F5D77F] text-xs font-bold tracking-[0.3em] uppercase mb-4 shadow-[0_0_20px_rgba(212,175,55,0.2)]">
                <i class="fa-solid fa-utensils text-[#10B981]"></i>
                HAUTE CUISINE &amp; PRIVATE DINING
            </span>
            <h1 class="font-['Cinzel',serif] text-3xl sm:text-5xl font-bold text-[#F4F4F5] tracking-wide mb-4">
                Sajian Restoran &amp; Dining Packages
            </h1>
            <div class="w-24 h-0.5 bg-gradient-to-r from-transparent via-[#D4AF37] to-transparent mx-auto mb-5"></div>
            <p class="text-sm sm:text-base text-[#A1A1AA] leading-relaxed">
                Nikmati jamuan kuliner adiluhung dalam suasana kemewahan aristokrat modern. Pilih paket pengalaman bersantap istimewa Anda atau telusuri buku menu kreasi Executive Chef kami.
            </p>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                <button type="button" 
                        @click="openModal()" 
                        class="px-8 py-3.5 rounded-full bg-gradient-to-r from-[#F5D77F] via-[#D4AF37] to-[#997A2E] text-black font-extrabold text-xs uppercase tracking-widest shadow-[0_4px_25px_rgba(212,175,55,0.45)] hover:shadow-[0_6px_35px_rgba(212,175,55,0.65)] hover:-translate-y-0.5 transition-all flex items-center gap-2.5">
                    <i class="fa-solid fa-calendar-check text-sm"></i>
                    <span>Reservasi Meja Restoran</span>
                </button>
                <a href="#menu-showcase" 
                   class="px-7 py-3.5 rounded-full bg-[#18181B] border border-[#D4AF37]/40 text-[#F5D77F] hover:bg-[#D4AF37] hover:text-black text-xs font-bold uppercase tracking-wider transition-all flex items-center gap-2">
                    <i class="fa-solid fa-book-open text-xs"></i>
                    <span>Lihat Buku Menu Digital</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Section 1: Pilihan Dining Packages (Model B) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-24">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4 border-b border-zinc-800 pb-6">
            <div>
                <span class="font-['Syncopate',sans-serif] text-xs font-bold tracking-[0.35em] text-[#D4AF37] uppercase block mb-1">CURATED EXPERIENCES</span>
                <h2 class="font-['Cinzel',serif] text-2xl sm:text-3xl font-bold text-white">
                    Pilihan Paket Bersantap Eksklusif
                </h2>
            </div>
            <p class="text-xs text-[#A1A1AA] max-w-md">
                Setiap paket disajikan lengkap (*course-by-course*) saat Anda tiba, mencakup dekorasi tematik meja dan pelayanan personal butler.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-7">
            <template x-for="pkg in packagesList" :key="pkg.id">
                <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/25 overflow-hidden hover:border-[#D4AF37] hover:shadow-[0_10px_35px_rgba(212,175,55,0.22)] transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <!-- Package Image -->
                        <div class="h-48 overflow-hidden relative">
                            <img :src="pkg.image_path || 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=800&q=80'" 
                                 :alt="pkg.name" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#121214] via-transparent to-transparent"></div>
                            <span class="absolute top-3 right-3 bg-black/85 backdrop-blur-md px-3 py-1 rounded-full text-[10px] font-bold text-[#F5D77F] uppercase tracking-wider border border-[#D4AF37]/40"
                                  x-text="pkg.min_pax === pkg.max_pax ? pkg.min_pax + ' Pax' : pkg.min_pax + ' - ' + pkg.max_pax + ' Pax'">
                            </span>
                        </div>

                        <!-- Card Body -->
                        <div class="p-6 space-y-4">
                            <div>
                                <h3 class="font-['Cinzel',serif] text-lg font-bold text-white group-hover:text-[#F5D77F] transition-colors leading-snug line-clamp-2"
                                    x-text="pkg.name"></h3>
                                <p class="text-xs text-[#A1A1AA] mt-2 line-clamp-2 leading-relaxed" x-text="pkg.description"></p>
                            </div>

                            <!-- Price Tag -->
                            <div class="p-3.5 rounded-2xl bg-[#0B0B0C] border border-[#D4AF37]/25 text-center">
                                <span class="text-[10px] uppercase tracking-wider text-[#A1A1AA] block">Investasi Paket</span>
                                <div class="font-['Plus_Jakarta_Sans',sans-serif] text-xl font-extrabold text-[#F5D77F] mt-0.5">
                                    <span x-text="formatRupiah(pkg.price)"></span>
                                </div>
                                <span class="text-[10px] text-zinc-500 block mt-0.5">
                                    <template x-if="pkg.slug.includes('tasting')">
                                        <span>Per Tamu • Min. 2 Pax</span>
                                    </template>
                                    <template x-if="!pkg.slug.includes('tasting')">
                                        <span>Harga Paket Lengkap Termasuk Jamuan</span>
                                    </template>
                                </span>
                            </div>

                            <!-- Course Inclusions -->
                            <div class="space-y-2 pt-1">
                                <span class="text-[10px] uppercase tracking-wider text-[#A1A1AA] font-bold block">Hidangan &amp; Layanan Termasuk:</span>
                                <div class="space-y-1.5 max-h-40 overflow-y-auto pr-1 text-xs text-zinc-300">
                                    <template x-for="(inc, idx) in pkg.menu_inclusions" :key="idx">
                                        <div class="flex items-start gap-2">
                                            <i class="fa-solid fa-check text-[#D4AF37] text-[10px] mt-1 shrink-0"></i>
                                            <span class="leading-relaxed text-[11px]" x-text="inc"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer CTA -->
                    <div class="p-6 pt-0">
                        <button type="button" 
                                @click="selectPackageAndOpenModal(pkg)"
                                class="w-full py-3 rounded-full bg-gradient-to-r from-[#F5D77F] to-[#D4AF37] text-black font-bold text-xs uppercase tracking-wider hover:shadow-[0_0_20px_rgba(212,175,55,0.4)] transition-all">
                            Reservasi Meja Paket Ini
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </section>

    <!-- Section 2: Buku Menu Digital (Showcase / View Only) -->
    <section id="menu-showcase" class="py-20 bg-[#0E0E10] border-t border-[#D4AF37]/20 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-14">
                <span class="font-['Syncopate',sans-serif] text-xs font-bold tracking-[0.35em] text-[#D4AF37] uppercase mb-2 block">
                    DIGITAL SHOWCASE MENU
                </span>
                <h2 class="font-['Cinzel',serif] text-3xl sm:text-4xl font-bold text-white mb-3">
                    Buku Menu Kuliner HELIOS
                </h2>
                <div class="w-20 h-0.5 bg-[#D4AF37] mx-auto mb-4"></div>
                <p class="text-xs sm:text-sm text-[#A1A1AA] leading-relaxed">
                    Katalog hidangan adiluhung yang disiapkan segar oleh Executive Chef kami. Hidangan di bawah ini dapat dinikmati melalui Dining Package atau dipesan sebagai tambahan saat bersantap di venue.
                </p>

                <!-- Category Filters -->
                <div class="flex flex-wrap items-center justify-center gap-2 mt-8">
                    <button type="button" 
                            @click="selectedCategory = 'ALL'"
                            :class="selectedCategory === 'ALL' ? 'bg-[#D4AF37] text-black font-bold' : 'bg-zinc-900 text-zinc-400 hover:text-white border border-zinc-800'"
                            class="px-4 py-2 rounded-full text-xs uppercase tracking-wider transition-all">
                        Semua Menu
                    </button>
                    <button type="button" 
                            @click="selectedCategory = 'SIGNATURE'"
                            :class="selectedCategory === 'SIGNATURE' ? 'bg-[#D4AF37] text-black font-bold' : 'bg-zinc-900 text-zinc-400 hover:text-white border border-zinc-800'"
                            class="px-4 py-2 rounded-full text-xs uppercase tracking-wider transition-all">
                        Chef Signature
                    </button>
                    <button type="button" 
                            @click="selectedCategory = 'APPETIZER'"
                            :class="selectedCategory === 'APPETIZER' ? 'bg-[#D4AF37] text-black font-bold' : 'bg-zinc-900 text-zinc-400 hover:text-white border border-zinc-800'"
                            class="px-4 py-2 rounded-full text-xs uppercase tracking-wider transition-all">
                        Appetizer &amp; To Share
                    </button>
                    <button type="button" 
                            @click="selectedCategory = 'MAIN_COURSE'"
                            :class="selectedCategory === 'MAIN_COURSE' ? 'bg-[#D4AF37] text-black font-bold' : 'bg-zinc-900 text-zinc-400 hover:text-white border border-zinc-800'"
                            class="px-4 py-2 rounded-full text-xs uppercase tracking-wider transition-all">
                        Main Course
                    </button>
                    <button type="button" 
                            @click="selectedCategory = 'DESSERT'"
                            :class="selectedCategory === 'DESSERT' ? 'bg-[#D4AF37] text-black font-bold' : 'bg-zinc-900 text-zinc-400 hover:text-white border border-zinc-800'"
                            class="px-4 py-2 rounded-full text-xs uppercase tracking-wider transition-all">
                        Dessert
                    </button>
                    <button type="button" 
                            @click="selectedCategory = 'BEVERAGE'"
                            :class="selectedCategory === 'BEVERAGE' ? 'bg-[#D4AF37] text-black font-bold' : 'bg-zinc-900 text-zinc-400 hover:text-white border border-zinc-800'"
                            class="px-4 py-2 rounded-full text-xs uppercase tracking-wider transition-all">
                        Drinks &amp; Coffee (Non-Alcohol)
                    </button>
                </div>
            </div>

            <!-- Menu Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <template x-for="item in filteredMenuItems" :key="item.id">
                    <div class="rounded-2xl bg-[#121214] border border-[#D4AF37]/20 overflow-hidden hover:border-[#D4AF37]/50 hover:shadow-[0_8px_30px_rgba(212,175,55,0.18)] transition-all duration-300 group flex flex-col justify-between">
                        <div>
                            <div class="h-48 overflow-hidden relative">
                                <img :src="item.image_path || 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=800&q=80'" 
                                     :alt="item.name" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <span class="absolute bottom-3 right-3 bg-black/85 backdrop-blur-md px-2.5 py-1 rounded text-[9px] font-bold text-[#F5D77F] uppercase tracking-wider border border-[#D4AF37]/30"
                                      x-text="item.category">
                                </span>
                            </div>
                            <div class="p-5">
                                <h3 class="font-['Cinzel',serif] text-sm font-bold text-white group-hover:text-[#F5D77F] transition-colors line-clamp-1"
                                    x-text="item.name"></h3>
                                <p class="text-xs text-[#A1A1AA] line-clamp-2 leading-relaxed mt-2" x-text="item.description"></p>
                            </div>
                        </div>
                        <div class="p-5 pt-0">
                            <div class="pt-3 border-t border-zinc-800 flex items-center justify-between">
                                <span class="text-[11px] text-[#A1A1AA]">Kisaran Harga</span>
                                <span class="font-['Plus_Jakarta_Sans',sans-serif] text-sm font-bold text-[#F5D77F]"
                                      x-text="formatRupiah(item.price)"></span>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Bottom Note -->
            <div class="mt-14 p-6 rounded-3xl bg-[#121214] border border-[#D4AF37]/25 text-center max-w-2xl mx-auto shadow-xl">
                <p class="text-xs text-[#A1A1AA] leading-relaxed mb-4">
                    Seluruh hidangan disiapkan segar (*made-to-order*) menggunakan bahan impor dan organik pilihan. Ingin menikmati sajian eksklusif di meja favorit Anda?
                </p>
                <button type="button" 
                        @click="openModal()" 
                        class="px-8 py-3 rounded-full bg-gradient-to-r from-[#F5D77F] to-[#D4AF37] text-black font-extrabold text-xs uppercase tracking-widest hover:shadow-[0_0_25px_rgba(212,175,55,0.4)] transition-all">
                    Reservasi Meja Restoran Sekarang
                </button>
            </div>
        </div>
    </section>

    <!-- Table Reservation Modal (Model B) -->
    <div x-show="showModal" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto bg-black/85 backdrop-blur-md flex items-center justify-center p-4 sm:p-6"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">

        <div class="relative w-full max-w-2xl rounded-3xl bg-[#121214] border border-[#D4AF37]/40 shadow-[0_25px_60px_rgba(0,0,0,0.95)] overflow-hidden my-8"
             @click.away="showModal = false">

            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-[#1A1A1E] to-[#121214] border-b border-[#D4AF37]/20 p-6 flex items-center justify-between">
                <div>
                    <span class="font-['Syncopate',sans-serif] text-[10px] tracking-[0.35em] text-[#D4AF37] uppercase block">TABLE BOOKING PORTAL</span>
                    <h2 class="font-['Cinzel',serif] text-xl sm:text-2xl font-bold text-white">Formulir Reservasi Meja Restoran</h2>
                </div>
                <button type="button" @click="showModal = false" class="text-zinc-400 hover:text-white p-2 rounded-full hover:bg-zinc-800 transition-colors">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Form Content -->
            <form @submit.prevent="submitReservation()" class="p-6 sm:p-8 space-y-6">

                <!-- Error Message -->
                <div x-show="errorMessage" x-cloak class="p-4 rounded-xl bg-rose-500/15 border border-rose-500/40 text-rose-300 text-xs flex items-start gap-3">
                    <i class="fa-solid fa-triangle-exclamation text-rose-400 text-base mt-0.5"></i>
                    <span x-text="errorMessage"></span>
                </div>

                <!-- 1. Pilihan Paket Dining -->
                <div>
                    <label class="block text-xs font-semibold text-[#D4D4D8] mb-2 uppercase tracking-wider">
                        1. Pilih Paket Pengalaman Bersantap (Dining Package) *
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <template x-for="pkg in packagesList" :key="pkg.id">
                            <div @click="formData.dining_package_id = pkg.id; onPackageChange(pkg)"
                                 :class="formData.dining_package_id === pkg.id ? 'border-[#D4AF37] bg-[#D4AF37]/15 ring-2 ring-[#D4AF37]/50' : 'border-zinc-800 bg-[#18181B] hover:border-zinc-600'"
                                 class="p-4 rounded-2xl border cursor-pointer transition-all flex flex-col justify-between">
                                <div class="flex items-start justify-between gap-2">
                                    <span class="font-['Cinzel',serif] text-xs font-bold text-white" x-text="pkg.name"></span>
                                    <span class="w-4 h-4 rounded-full border flex items-center justify-center shrink-0"
                                          :class="formData.dining_package_id === pkg.id ? 'border-[#D4AF37] bg-[#D4AF37]' : 'border-zinc-600'">
                                        <i class="fa-solid fa-check text-[9px] text-black" x-show="formData.dining_package_id === pkg.id"></i>
                                    </span>
                                </div>
                                <div class="mt-2 text-[11px] font-bold text-[#F5D77F]" x-text="formatRupiah(pkg.price)"></div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- 2. Tanggal, Jam Makan, & Jumlah Tamu -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">
                            2. Tanggal Kunjungan *
                        </label>
                        <input type="date" 
                               x-model="formData.reservation_date"
                               :min="minDateStr"
                               @change="syncAvailableTime()"
                               required 
                               class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white text-xs focus:border-[#D4AF37] outline-none">
                        <p x-show="minDateStr > todayWibStr" x-cloak class="mt-1 text-[11px] text-amber-400">
                            Seluruh jam hari ini telah terlewati; silakan pilih tanggal mulai besok.
                        </p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">
                            Jam Kedatangan *
                        </label>
                        <select x-model="formData.reservation_time" required
                                class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white text-xs focus:border-[#D4AF37] outline-none">
                            <option value="">-- Pilih Jam --</option>
                            <template x-for="group in availableTimeGroups" :key="group.label">
                                <optgroup :label="group.label">
                                    <template x-for="slot in group.slots" :key="slot">
                                        <option :value="slot" :selected="formData.reservation_time === slot" x-text="slot + ' WIB'"></option>
                                    </template>
                                </optgroup>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">
                            Jumlah Orang (Pax) *
                        </label>
                        <input type="number" 
                               x-model.number="formData.pax" 
                               min="1" 
                               max="30" 
                               required
                               class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white text-xs focus:border-[#D4AF37] outline-none">
                    </div>
                </div>

                <!-- 3. Preferensi Area Suasana Meja -->
                <div>
                    <label class="block text-xs font-semibold text-[#D4D4D8] mb-2 uppercase tracking-wider">
                        3. Preferensi Area Suasana Meja *
                    </label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div @click="formData.table_area = 'ROMANTIC_WINDOW'"
                             :class="formData.table_area === 'ROMANTIC_WINDOW' ? 'border-[#D4AF37] bg-[#D4AF37]/15 ring-2 ring-[#D4AF37]/50' : 'border-zinc-800 bg-[#18181B] hover:border-zinc-700'"
                             class="p-3 rounded-xl border text-center cursor-pointer transition-all">
                            <i class="fa-solid fa-champagne-glasses text-base text-[#F5D77F] mb-1 block"></i>
                            <span class="text-[11px] font-bold text-white block">Window View</span>
                            <span class="text-[9px] text-[#A1A1AA]">Kencan / Romantis</span>
                        </div>
                        <div @click="formData.table_area = 'INDOOR_MAIN'"
                             :class="formData.table_area === 'INDOOR_MAIN' ? 'border-[#D4AF37] bg-[#D4AF37]/15 ring-2 ring-[#D4AF37]/50' : 'border-zinc-800 bg-[#18181B] hover:border-zinc-700'"
                             class="p-3 rounded-xl border text-center cursor-pointer transition-all">
                            <i class="fa-solid fa-couch text-base text-[#F5D77F] mb-1 block"></i>
                            <span class="text-[11px] font-bold text-white block">Main Hall</span>
                            <span class="text-[9px] text-[#A1A1AA]">Keluarga / Casual</span>
                        </div>
                        <div @click="formData.table_area = 'VIP_ROOM'"
                             :class="formData.table_area === 'VIP_ROOM' ? 'border-[#D4AF37] bg-[#D4AF37]/15 ring-2 ring-[#D4AF37]/50' : 'border-zinc-800 bg-[#18181B] hover:border-zinc-700'"
                             class="p-3 rounded-xl border text-center cursor-pointer transition-all">
                            <i class="fa-solid fa-crown text-base text-[#F5D77F] mb-1 block"></i>
                            <span class="text-[11px] font-bold text-white block">VIP Room</span>
                            <span class="text-[9px] text-[#A1A1AA]">Privat &amp; Bisnis</span>
                        </div>
                        <div @click="formData.table_area = 'OUTDOOR_TERRACE'"
                             :class="formData.table_area === 'OUTDOOR_TERRACE' ? 'border-[#D4AF37] bg-[#D4AF37]/15 ring-2 ring-[#D4AF37]/50' : 'border-zinc-800 bg-[#18181B] hover:border-zinc-700'"
                             class="p-3 rounded-xl border text-center cursor-pointer transition-all">
                            <i class="fa-solid fa-cloud-moon text-base text-[#F5D77F] mb-1 block"></i>
                            <span class="text-[11px] font-bold text-white block">Terrace</span>
                            <span class="text-[9px] text-[#A1A1AA]">Udara Terbuka</span>
                        </div>
                    </div>
                </div>

                <!-- 4. Data Tamu & Kontak -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-zinc-800">
                    <div>
                        <label class="block text-xs font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">
                            Nama Pemesan *
                        </label>
                        <input type="text" x-model="formData.name" required placeholder="Contoh: Budi Santoso"
                               class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white text-xs focus:border-[#D4AF37] outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">
                            No. WhatsApp Aktif *
                        </label>
                        <input type="tel" x-model="formData.phone_number" required placeholder="081234567890"
                               class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white text-xs focus:border-[#D4AF37] outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">
                            Alamat Email *
                        </label>
                        <input type="email" x-model="formData.email" required placeholder="budi@example.com"
                               class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white text-xs focus:border-[#D4AF37] outline-none">
                    </div>
                </div>

                <!-- 5. Catatan Khusus -->
                <div>
                    <label class="block text-xs font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">
                        Catatan Khusus / Special Request (Opsional)
                    </label>
                    <textarea x-model="formData.special_requests" rows="2" 
                              placeholder="Contoh: Perayaan Anniversary ke-3, tolong sediakan lilin kecil di dessert, alergi udang..."
                              class="w-full px-4 py-2.5 rounded-xl bg-[#18181B] border border-zinc-700 text-white placeholder-zinc-500 text-xs focus:border-[#D4AF37] outline-none"></textarea>
                </div>

                <!-- Action Button -->
                <div class="pt-4 border-t border-zinc-800 flex items-center justify-between gap-4">
                    <button type="button" 
                            @click="showModal = false"
                            class="px-5 py-3 rounded-full bg-zinc-800 text-zinc-400 hover:text-white text-xs font-bold uppercase transition-colors">
                        Batal
                    </button>
                    <button type="submit" 
                            :disabled="submitting"
                            class="px-8 py-3.5 rounded-full bg-gradient-to-r from-[#F5D77F] via-[#D4AF37] to-[#997A2E] text-black font-extrabold text-xs uppercase tracking-widest shadow-[0_4px_25px_rgba(212,175,55,0.45)] hover:shadow-[0_6px_35px_rgba(212,175,55,0.65)] transition-all flex items-center gap-2">
                        <span x-show="!submitting">Kirim Reservasi Meja &amp; WhatsApp</span>
                        <span x-show="submitting"><i class="fa-solid fa-spinner fa-spin mr-2"></i> Memproses...</span>
                    </button>
                </div>

            </form>

        </div>
    </div>

    <!-- Success Modal -->
    <div x-show="showSuccessModal" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto bg-black/85 backdrop-blur-md flex items-center justify-center p-4 sm:p-6"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">

        <div class="relative w-full max-w-lg rounded-3xl bg-[#121214] border border-[#D4AF37]/50 p-6 sm:p-8 text-center shadow-[0_25px_60px_rgba(0,0,0,0.95)] my-8 overflow-hidden"
             @click.away="showSuccessModal = false">

            <!-- Top Close Button -->
            <button type="button" 
                    @click="showSuccessModal = false" 
                    class="absolute top-4 right-4 text-zinc-400 hover:text-white p-2 rounded-full hover:bg-zinc-800 transition-colors">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>

            <!-- Success Icon Badge -->
            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-emerald-500/15 border-2 border-emerald-500/40 text-emerald-400 flex items-center justify-center text-3xl sm:text-4xl mx-auto mb-5 shadow-[0_0_35px_rgba(16,185,129,0.3)]">
                <i class="fa-solid fa-check"></i>
            </div>

            <h3 class="font-['Cinzel',serif] text-2xl sm:text-3xl font-bold text-white mb-2 tracking-wide">
                Reservasi Meja Berhasil!
            </h3>
            <p class="text-xs sm:text-sm text-[#A1A1AA] leading-relaxed max-w-sm mx-auto mb-5">
                Permintaan reservasi meja Anda telah tercatat di sistem kami. Staf HELIOS akan segera menyiapkan meja dan hidangan terbaik untuk Anda.
            </p>

            <!-- Reservation Code Card -->
            <div x-data="{ copied: false }" class="bg-[#1A1A1E] border border-[#D4AF37]/30 rounded-2xl p-4 sm:p-5 mb-6 text-center shadow-inner relative overflow-hidden">
                <div class="text-[10px] sm:text-xs font-semibold text-[#A1A1AA] uppercase tracking-[0.2em] mb-1.5">
                    KODE RESERVASI MEJA ANDA
                </div>
                <div class="flex items-center justify-center gap-3">
                    <span class="font-mono text-2xl sm:text-3xl font-extrabold text-[#F5D77F] tracking-widest select-all" x-text="submittedCode"></span>
                    <button type="button" 
                            @click="navigator.clipboard.writeText(submittedCode); copied = true; setTimeout(() => copied = false, 2500)"
                            class="px-2.5 py-1 rounded-lg bg-[#D4AF37]/15 hover:bg-[#D4AF37]/25 border border-[#D4AF37]/40 text-[#F5D77F] text-xs font-medium transition-all flex items-center gap-1.5 cursor-pointer"
                            title="Salin Kode Booking">
                        <i :class="copied ? 'fa-solid fa-check text-emerald-400' : 'fa-regular fa-copy'"></i>
                        <span x-text="copied ? 'Tersalin' : 'Salin'"></span>
                    </button>
                </div>
                <p class="text-[11px] text-[#71717A] mt-2">
                    Tunjukkan kode ini kepada greeter saat tiba di restoran
                </p>
            </div>

            <!-- WhatsApp CTA Button -->
            <div class="space-y-3">
                <a :href="submittedWhatsAppUrl" target="_blank" 
                   class="group w-full py-4 px-6 rounded-2xl bg-[#25D366] hover:bg-[#20bd5a] text-white font-extrabold text-xs sm:text-sm uppercase tracking-wider shadow-[0_6px_25px_rgba(37,211,102,0.4)] hover:shadow-[0_8px_35px_rgba(37,211,102,0.6)] hover:-translate-y-0.5 active:translate-y-0 transition-all flex items-center justify-center gap-3">
                    <i class="fa-brands fa-whatsapp text-2xl group-hover:scale-110 transition-transform"></i>
                    <span>Buka Chat WhatsApp Restoran HELIOS</span>
                    <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                </a>

                <button type="button" 
                        @click="showSuccessModal = false" 
                        class="text-xs text-zinc-500 hover:text-zinc-300 py-1.5 px-4 rounded-lg hover:bg-zinc-800/50 transition-colors">
                    Tutup Jendela Ini
                </button>
            </div>

        </div>
    </div>

</div>

@push('scripts')
<script>
function diningApp(packages, menuItems, scheduleMeta = {}) {
    const defaultGroups = [
        { label: 'Sesi Makan Siang (Lunch)', slots: ['12:00', '12:30', '13:00', '13:30'] },
        { label: 'Sesi Makan Malam (Dinner)', slots: ['18:00', '18:30', '19:00', '19:30', '20:00', '20:30'] },
    ];
    const meta = scheduleMeta || {};

    return {
        packagesList: packages,
        menuItemsList: menuItems,
        selectedCategory: 'ALL',
        showModal: false,
        showSuccessModal: false,
        submitting: false,
        errorMessage: '',
        submittedCode: '',
        submittedWhatsAppUrl: '',
        timezone: meta.timezone || 'Asia/Jakarta',
        todayWibStr: meta.today || '',
        minDateStr: meta.min_date || meta.today || '',
        currentWibTime: meta.current_time || '',
        timeGroups: Array.isArray(meta.time_groups) && meta.time_groups.length > 0 ? meta.time_groups : defaultGroups,

        formData: {
            dining_package_id: packages.length ? packages[0].id : '',
            reservation_date: '',
            reservation_time: '19:30',
            pax: 2,
            table_area: 'ROMANTIC_WINDOW',
            name: '',
            phone_number: '',
            email: '',
            special_requests: '',
        },

        get availableTimeGroups() {
            const isToday = this.formData.reservation_date && this.formData.reservation_date === this.todayWibStr;

            return this.timeGroups
                .map((group) => {
                    const filteredSlots = isToday
                        ? group.slots.filter((slot) => slot > this.currentWibTime)
                        : group.slots;

                    return {
                        label: group.label,
                        slots: filteredSlots,
                    };
                })
                .filter((group) => group.slots.length > 0);
        },

        getAllAvailableSlots() {
            return this.availableTimeGroups.flatMap((group) => group.slots);
        },

        refreshWibClock() {
            try {
                const now = new Date();
                const dateFormatter = new Intl.DateTimeFormat('en-CA', {
                    timeZone: this.timezone,
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit',
                });
                const timeFormatter = new Intl.DateTimeFormat('en-GB', {
                    timeZone: this.timezone,
                    hour: '2-digit',
                    minute: '2-digit',
                    hourCycle: 'h23',
                });
                const liveToday = dateFormatter.format(now);
                const liveTime = timeFormatter.format(now);

                if (!this.todayWibStr || liveToday > this.todayWibStr || (liveToday === this.todayWibStr && liveTime > this.currentWibTime)) {
                    this.todayWibStr = liveToday;
                    this.currentWibTime = liveTime;

                    const hasTodaySlots = this.timeGroups.some((group) =>
                        group.slots.some((slot) => slot > this.currentWibTime)
                    );

                    if (hasTodaySlots) {
                        this.minDateStr = this.todayWibStr;
                    } else {
                        const [y, m, d] = this.todayWibStr.split('-').map(Number);
                        const tomorrow = new Date(Date.UTC(y, m - 1, d + 1));
                        this.minDateStr = tomorrow.toISOString().split('T')[0];
                    }
                }
            } catch (e) {
                // Keep server-rendered WIB metadata as fallback
            }
        },

        syncAvailableTime() {
            this.refreshWibClock();

            if (this.formData.reservation_date && this.minDateStr && this.formData.reservation_date < this.minDateStr) {
                this.formData.reservation_date = this.minDateStr;
            }

            const validSlots = this.getAllAvailableSlots();

            if (validSlots.length === 0) {
                this.formData.reservation_time = '';
                return;
            }

            if (!validSlots.includes(this.formData.reservation_time)) {
                this.formData.reservation_time = validSlots[0];
            }
        },

        initApp() {
            this.refreshWibClock();
            if (this.packagesList.length > 0) {
                this.onPackageChange(this.packagesList[0]);
            }
            this.syncAvailableTime();
        },

        get filteredMenuItems() {
            if (this.selectedCategory === 'ALL') {
                return this.menuItemsList;
            }
            return this.menuItemsList.filter(item => item.category === this.selectedCategory);
        },

        openModal() {
            this.errorMessage = '';
            this.syncAvailableTime();
            this.showModal = true;
        },

        selectPackageAndOpenModal(pkg) {
            this.formData.dining_package_id = pkg.id;
            this.onPackageChange(pkg);
            this.openModal();
        },

        onPackageChange(pkg) {
            this.formData.pax = pkg.min_pax;
            if (pkg.slug.includes('romantic')) {
                this.formData.table_area = 'ROMANTIC_WINDOW';
            } else if (pkg.slug.includes('vip')) {
                this.formData.table_area = 'VIP_ROOM';
            } else {
                this.formData.table_area = 'INDOOR_MAIN';
            }
        },

        formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(number);
        },

        submitReservation() {
            this.submitting = true;
            this.errorMessage = '';

            axios.post('{{ route("dining.store") }}', this.formData)
            .then(res => {
                if (res.data.success) {
                    this.submittedCode = res.data.reservation_code;
                    this.submittedWhatsAppUrl = res.data.whatsapp_url;
                    this.showModal = false;
                    this.showSuccessModal = true;

                    // Open WhatsApp in new tab
                    window.open(this.submittedWhatsAppUrl, '_blank');
                } else {
                    this.errorMessage = res.data.message || 'Gagal menyimpan reservasi meja.';
                }
            })
            .catch(err => {
                console.error(err);
                if (err.response && err.response.data) {
                    this.errorMessage = err.response.data.message || 'Gagal menyimpan reservasi. Periksa kelengkapan form.';
                } else {
                    this.errorMessage = 'Terjadi gangguan jaringan ke server.';
                }
            })
            .finally(() => {
                this.submitting = false;
            });
        }
    };
}
</script>
@endpush
@endsection
