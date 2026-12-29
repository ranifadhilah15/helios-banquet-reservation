@extends('layouts.app')

@section('title', 'Kalender Ketersediaan & Reservasi Banquet | HELIOS')
@section('meta_description', 'Cek jadwal ketersediaan tanggal Banquet Hall HELIOS secara real-time. Bebas double-booking, kunci tanggal acara Anda langsung.')

@section('content')
<div class="py-12 bg-[#0B0B0C] min-h-screen" 
     x-data="banquetReservationApp({{ $packages->toJson() }}, {{ json_encode($calendarMeta) }})" 
     x-init="initApp()">

    <!-- Header Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-12">
        <div class="text-center max-w-3xl mx-auto">
            <span class="inline-flex items-center gap-2 px-4 py-1 rounded-full bg-[#1A1A1E] border border-[#D4AF37]/30 text-[#F5D77F] text-xs font-bold tracking-[0.3em] uppercase mb-4 shadow-[0_0_15px_rgba(212,175,55,0.2)]">
                <i class="fa-solid fa-bolt text-[#10B981] animate-pulse"></i>
                REAL-TIME SCHEDULE ENGINE
            </span>
            <h1 class="font-['Cinzel',serif] text-3xl sm:text-5xl font-bold text-[#F4F4F5] tracking-wide mb-4">
                Kalender Ketersediaan Banquet Hall
            </h1>
            <div class="w-24 h-0.5 bg-gradient-to-r from-transparent via-[#D4AF37] to-transparent mx-auto mb-5"></div>
            <p class="text-sm sm:text-base text-[#A1A1AA] leading-relaxed">
                Pilih tanggal dan sesi acara yang Anda kehendaki. Sistem kami secara otomatis mengunci ketersediaan slot kalender untuk menjamin <strong class="text-[#F5D77F]">Zero Double-Booking</strong>.
            </p>
        </div>

        @if(session('payment_success'))
        <div class="mt-8 max-w-3xl mx-auto p-5 rounded-2xl bg-[#10B981]/15 border border-[#10B981]/50 text-center shadow-[0_0_30px_rgba(16,185,129,0.25)] flex items-center justify-center gap-3">
            <span class="w-8 h-8 rounded-full bg-[#10B981] text-black flex items-center justify-center font-bold text-sm shrink-0">
                <i class="fa-solid fa-check"></i>
            </span>
            <p class="text-sm text-[#34D399] font-medium leading-relaxed">
                {{ session('payment_success') }}
            </p>
        </div>
        @endif
    </div>

    <!-- Main Booking Section (Calendar + Session Panel Split) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left: Calendar Matrix (8 Cols) -->
            <div class="lg:col-span-8 rounded-3xl bg-[#121214] border border-[#D4AF37]/25 p-6 sm:p-8 shadow-2xl relative">
                
                <!-- Calendar Controls Header -->
                <div class="flex flex-col sm:flex-row items-center justify-between pb-6 mb-6 border-b border-zinc-800 gap-4">
                    <div class="flex items-center gap-4">
                        <button @click="previousMonth()" 
                                class="w-10 h-10 rounded-full bg-[#1A1A1E] border border-[#D4AF37]/30 flex items-center justify-center text-[#D4AF37] hover:bg-[#D4AF37] hover:text-black hover:border-transparent transition-all shadow-md"
                                title="Bulan Sebelumnya">
                            <i class="fa-solid fa-chevron-left text-sm"></i>
                        </button>
                        <h2 class="font-['Cinzel',serif] text-xl sm:text-2xl font-bold text-[#F5D77F] tracking-wider min-w-[200px] text-center" x-text="currentMonthYearLabel"></h2>
                        <button @click="nextMonth()" 
                                class="w-10 h-10 rounded-full bg-[#1A1A1E] border border-[#D4AF37]/30 flex items-center justify-center text-[#D4AF37] hover:bg-[#D4AF37] hover:text-black hover:border-transparent transition-all shadow-md"
                                title="Bulan Berikutnya">
                            <i class="fa-solid fa-chevron-right text-sm"></i>
                        </button>
                    </div>

                    <!-- Quick Legend -->
                    <div class="flex flex-wrap items-center justify-center gap-3 text-[11px] text-[#A1A1AA]">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#10B981] animate-pulse"></span> Available
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#EF4444]"></span> Booked
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#F59E0B]"></span> Hold (24h)
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-zinc-600"></span> Not Available
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#71717A]"></span> Closed
                        </span>
                    </div>
                </div>

                <!-- Calendar Weekdays -->
                <div class="grid grid-cols-7 gap-2 mb-2 text-center text-xs font-semibold text-[#D4AF37] tracking-wider uppercase font-['Syncopate',sans-serif]">
                    <div>Min</div>
                    <div>Sen</div>
                    <div>Sel</div>
                    <div>Rab</div>
                    <div>Kam</div>
                    <div>Jum</div>
                    <div>Sab</div>
                </div>

                <!-- Calendar Days Grid -->
                <div class="grid grid-cols-7 gap-2" x-show="!loadingCalendar">
                    <template x-for="(cell, index) in calendarDays" :key="index">
                        <button type="button" 
                                @click="selectDate(cell)"
                                :disabled="cell.isPast || cell.isOutsideMonth || cell.isClosedByCutoff"
                                :class="{
                                    'opacity-20 cursor-not-allowed bg-transparent': cell.isOutsideMonth,
                                    'opacity-40 cursor-not-allowed bg-[#151518] border-zinc-800 text-zinc-600': (cell.isPast || cell.isClosedByCutoff) && !cell.isOutsideMonth,
                                    'border-[#D4AF37] bg-[#D4AF37]/15 ring-2 ring-[#D4AF37]/40 shadow-[0_0_15px_rgba(212,175,55,0.3)]': isSelectedDate(cell),
                                    'bg-[#18181B] border-zinc-800 hover:border-[#D4AF37]/60 hover:bg-[#1A1A1E]': !isSelectedDate(cell) && !cell.isPast && !cell.isClosedByCutoff && !cell.isOutsideMonth,
                                }"
                                class="h-20 sm:h-24 p-2 rounded-xl border flex flex-col justify-between transition-all duration-200 text-left relative overflow-hidden group">
                            
                            <!-- Date Number -->
                            <div class="flex items-center justify-between w-full">
                                <span class="font-['Plus_Jakarta_Sans',sans-serif] text-sm font-semibold"
                                      :class="isSelectedDate(cell) ? 'text-[#F5D77F]' : (cell.isToday ? (cell.isClosedByCutoff ? 'text-zinc-500 font-bold' : 'text-[#10B981] font-bold') : (cell.isClosedByCutoff ? 'text-zinc-500' : 'text-[#F4F4F5]'))"
                                      x-text="cell.day"></span>
                                <span x-show="cell.isToday"
                                      :class="cell.isClosedByCutoff ? 'bg-zinc-800 text-zinc-400' : 'bg-[#10B981]/20 text-[#34D399]'"
                                      class="text-[9px] px-1.5 py-0.5 rounded font-bold uppercase">Hari Ini</span>
                            </div>

                            <!-- 3 Session Dots (Morning, Evening, Full Day) -->
                            <div class="flex items-center gap-1.5 mt-auto pt-1" x-show="!cell.isOutsideMonth && !cell.isPast && !cell.isClosedByCutoff">
                                <!-- Morning Dot -->
                                <span x-show="!isSessionExpired(cell.dateStr, 'MORNING')"
                                      class="w-2 h-2 rounded-full" 
                                      :class="getSessionDotClass(cell.dateStr, 'MORNING')" 
                                      title="Morning Session (08.00 - 14.00)"></span>
                                <!-- Evening Dot -->
                                <span x-show="!isSessionExpired(cell.dateStr, 'EVENING')"
                                      class="w-2 h-2 rounded-full" 
                                      :class="getSessionDotClass(cell.dateStr, 'EVENING')" 
                                      title="Evening Session (16.00 - 22.00)"></span>
                                <!-- Full Day Dot -->
                                <span x-show="!isSessionExpired(cell.dateStr, 'FULL_DAY')"
                                      class="w-2 h-2 rounded-full" 
                                      :class="getSessionDotClass(cell.dateStr, 'FULL_DAY')" 
                                      title="Full Day Session (08.00 - 22.00)"></span>
                            </div>
                        </button>
                    </template>
                </div>

                <!-- Calendar Loading State -->
                <div x-show="loadingCalendar" class="h-96 flex flex-col items-center justify-center space-y-4">
                    <i class="fa-solid fa-spinner fa-spin text-3xl text-[#D4AF37]"></i>
                    <p class="text-xs text-[#A1A1AA] tracking-wider uppercase font-medium">Memuat Jadwal Slot Real-Time...</p>
                </div>

                <!-- Footnote Info -->
                <div class="mt-6 pt-4 border-t border-zinc-800 flex flex-col sm:flex-row items-center justify-between text-xs text-[#71717A] gap-2">
                    <span class="flex items-center gap-1.5">
                        <i class="fa-solid fa-circle-info text-[#D4AF37]"></i>
                        Titik dot menunjukkan status 3 sesi: <strong>Pagi</strong> (08-14), <strong>Malam</strong> (16-22), dan <strong>Full Day</strong> (08-22).
                    </span>
                    <span>Min. Booking: H-3 • WIB (GMT+7)</span>
                </div>
            </div>

            <!-- Right: Date & Session Selection Panel (4 Cols) -->
            <div class="lg:col-span-4 rounded-3xl bg-[#121214] border border-[#D4AF37]/30 p-6 sm:p-8 shadow-2xl relative">
                
                <div class="border-b border-zinc-800 pb-4 mb-6">
                    <span class="text-[10px] font-bold tracking-[0.3em] text-[#D4AF37] uppercase block mb-1">SELECTED DATE DETAILS</span>
                    <h3 class="font-['Cinzel',serif] text-xl font-bold text-white" x-text="selectedDateFormatted || 'Pilih Tanggal di Kalender'"></h3>
                </div>

                <!-- When Date is Selected -->
                <template x-if="selectedDate">
                    <div class="space-y-4">
                        <p class="text-xs text-[#A1A1AA] leading-relaxed">
                            Silakan tentukan salah satu sesi waktu yang berstatus <span class="text-[#34D399] font-semibold">AVAILABLE</span>:
                        </p>

                        <!-- Session Option 1: MORNING -->
                        <div x-show="!isSessionExpired(selectedDateStr, 'MORNING')"
                             @click="selectSession('MORNING', getSessionStatus(selectedDateStr, 'MORNING'))"
                             :class="{
                                 'border-[#D4AF37] bg-[#D4AF37]/15 ring-1 ring-[#D4AF37]': selectedSession === 'MORNING',
                                 'border-zinc-800 bg-[#18181B] hover:border-[#D4AF37]/40': selectedSession !== 'MORNING' && !isSessionDisabled(selectedDateStr, 'MORNING'),
                                 'opacity-60 cursor-not-allowed bg-[#141416] border-zinc-800/80': isSessionDisabled(selectedDateStr, 'MORNING')
                             }"
                             class="p-4 rounded-xl border transition-all cursor-pointer">
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-xs font-bold text-white block">Morning Session</span>
                                    <span class="text-[11px] text-[#A1A1AA] block">08.00 – 14.00 WIB</span>
                                </div>
                                <div>
                                    <span class="text-[10px] font-bold px-2.5 py-1 rounded-full uppercase"
                                          :class="getSessionBadgeClass(selectedDateStr, 'MORNING')"
                                          x-text="getSessionStatusText(selectedDateStr, 'MORNING')"></span>
                                </div>
                            </div>
                            <template x-if="getSessionConflictNote(selectedDateStr, 'MORNING')">
                                <div class="mt-2.5 pt-2 border-t border-zinc-800/80 flex items-center gap-1.5 text-[11px] text-amber-400 font-medium">
                                    <i class="fa-solid fa-circle-exclamation text-amber-400 shrink-0 text-xs"></i>
                                    <span x-text="getSessionConflictNote(selectedDateStr, 'MORNING')"></span>
                                </div>
                            </template>
                        </div>

                        <!-- Session Option 2: EVENING -->
                        <div x-show="!isSessionExpired(selectedDateStr, 'EVENING')"
                             @click="selectSession('EVENING', getSessionStatus(selectedDateStr, 'EVENING'))"
                             :class="{
                                 'border-[#D4AF37] bg-[#D4AF37]/15 ring-1 ring-[#D4AF37]': selectedSession === 'EVENING',
                                 'border-zinc-800 bg-[#18181B] hover:border-[#D4AF37]/40': selectedSession !== 'EVENING' && !isSessionDisabled(selectedDateStr, 'EVENING'),
                                 'opacity-60 cursor-not-allowed bg-[#141416] border-zinc-800/80': isSessionDisabled(selectedDateStr, 'EVENING')
                             }"
                             class="p-4 rounded-xl border transition-all cursor-pointer">
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-xs font-bold text-white block">Evening Session (Prime)</span>
                                    <span class="text-[11px] text-[#A1A1AA] block">16.00 – 22.00 WIB</span>
                                </div>
                                <div>
                                    <span class="text-[10px] font-bold px-2.5 py-1 rounded-full uppercase"
                                          :class="getSessionBadgeClass(selectedDateStr, 'EVENING')"
                                          x-text="getSessionStatusText(selectedDateStr, 'EVENING')"></span>
                                </div>
                            </div>
                            <template x-if="getSessionConflictNote(selectedDateStr, 'EVENING')">
                                <div class="mt-2.5 pt-2 border-t border-zinc-800/80 flex items-center gap-1.5 text-[11px] text-amber-400 font-medium">
                                    <i class="fa-solid fa-circle-exclamation text-amber-400 shrink-0 text-xs"></i>
                                    <span x-text="getSessionConflictNote(selectedDateStr, 'EVENING')"></span>
                                </div>
                            </template>
                        </div>

                        <!-- Session Option 3: FULL_DAY -->
                        <div x-show="!isSessionExpired(selectedDateStr, 'FULL_DAY')"
                             @click="selectSession('FULL_DAY', getSessionStatus(selectedDateStr, 'FULL_DAY'))"
                             :class="{
                                 'border-[#D4AF37] bg-[#D4AF37]/15 ring-1 ring-[#D4AF37]': selectedSession === 'FULL_DAY',
                                 'border-zinc-800 bg-[#18181B] hover:border-[#D4AF37]/40': selectedSession !== 'FULL_DAY' && !isSessionDisabled(selectedDateStr, 'FULL_DAY'),
                                 'opacity-60 cursor-not-allowed bg-[#141416] border-zinc-800/80': isSessionDisabled(selectedDateStr, 'FULL_DAY')
                             }"
                             class="p-4 rounded-xl border transition-all cursor-pointer">
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-xs font-bold text-white block">Full Day Session</span>
                                    <span class="text-[11px] text-[#A1A1AA] block">08.00 – 22.00 WIB</span>
                                </div>
                                <div>
                                    <span class="text-[10px] font-bold px-2.5 py-1 rounded-full uppercase"
                                          :class="getSessionBadgeClass(selectedDateStr, 'FULL_DAY')"
                                          x-text="getSessionStatusText(selectedDateStr, 'FULL_DAY')"></span>
                                </div>
                            </div>
                            <template x-if="getSessionConflictNote(selectedDateStr, 'FULL_DAY')">
                                <div class="mt-2.5 pt-2 border-t border-zinc-800/80 flex items-center gap-1.5 text-[11px] text-amber-400 font-medium">
                                    <i class="fa-solid fa-circle-exclamation text-amber-400 shrink-0 text-xs"></i>
                                    <span x-text="getSessionConflictNote(selectedDateStr, 'FULL_DAY')"></span>
                                </div>
                            </template>
                        </div>

                        <div x-show="getVisibleSessions(selectedDateStr).length === 0"
                             class="p-4 rounded-xl bg-zinc-900/80 border border-zinc-800 text-xs text-[#A1A1AA] text-center">
                            Seluruh sesi pada tanggal ini sudah tidak tersedia atau belum memenuhi ketentuan minimal booking H-3.
                        </div>

                        <!-- Block Reason or Info Note -->
                        <div x-show="selectedSlotReason" class="p-3 bg-[#18181B] rounded-lg border border-zinc-800 text-xs text-[#A1A1AA]">
                            <i class="fa-solid fa-circle-exclamation text-[#F59E0B] mr-1"></i>
                            <span x-text="selectedSlotReason"></span>
                        </div>

                        <!-- Action Button -->
                        <div class="pt-4">
                            <button type="button" 
                                    @click="openReservationModal()"
                                    :disabled="!selectedSession || isSessionDisabled(selectedDateStr, selectedSession)"
                                    :class="(selectedSession && !isSessionDisabled(selectedDateStr, selectedSession)) ? 'bg-gradient-to-r from-[#F5D77F] via-[#D4AF37] to-[#997A2E] text-black shadow-[0_4px_20px_rgba(212,175,55,0.4)] hover:shadow-[0_6px_28px_rgba(212,175,55,0.6)] cursor-pointer' : 'bg-zinc-800 text-zinc-500 cursor-not-allowed'"
                                    class="w-full py-4 rounded-full font-bold text-xs uppercase tracking-widest transition-all duration-300 flex items-center justify-center gap-2">
                                <span>Lanjut ke Formulir Reservasi</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </template>

                <!-- When No Date is Selected Yet -->
                <template x-if="!selectedDate">
                    <div class="text-center py-12 text-[#71717A] space-y-2">
                        <i class="fa-regular fa-hand-pointer text-3xl mb-2 text-zinc-600 block"></i>
                        <p class="text-xs">Silakan klik salah satu kotak tanggal yang tersedia di kalender untuk melihat status sesi waktu.</p>
                        <p class="text-[11px] text-[#A1A1AA]">Pemesanan Banquet Hall tersedia minimal H-3 sebelum tanggal acara.</p>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- Multi-Step Reservation Modal (Feature F-05) -->
    <div x-show="showModal" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto bg-black/85 backdrop-blur-md flex items-center justify-center p-4 sm:p-6"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        
        <div class="relative w-full max-w-3xl rounded-3xl bg-[#121214] border border-[#D4AF37]/40 shadow-[0_20px_60px_rgba(0,0,0,0.9)] overflow-hidden my-8"
             @click.away="closeModalConfirm()">

            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-[#1A1A1E] to-[#121214] border-b border-[#D4AF37]/20 p-6 flex items-center justify-between">
                <div>
                    <span class="font-['Syncopate',sans-serif] text-[10px] tracking-[0.35em] text-[#D4AF37] uppercase block">BANQUET INITIATION</span>
                    <h2 class="font-['Cinzel',serif] text-xl sm:text-2xl font-bold text-white">Formulir Reservasi Multi-Step</h2>
                </div>
                <button @click="showModal = false" class="text-zinc-400 hover:text-white p-2 rounded-full hover:bg-zinc-800 transition-colors">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Step Progress Indicator -->
            <div class="px-6 py-4 bg-[#0B0B0C] border-b border-zinc-800">
                <div class="grid grid-cols-4 gap-2 text-center text-xs">
                    <div class="pb-2 border-b-2" :class="step >= 1 ? 'border-[#D4AF37] text-[#F5D77F]' : 'border-zinc-800 text-zinc-600'">
                        <span class="font-bold block">01</span>
                        <span class="hidden sm:inline text-[10px] uppercase">Kontak</span>
                    </div>
                    <div class="pb-2 border-b-2" :class="step >= 2 ? 'border-[#D4AF37] text-[#F5D77F]' : 'border-zinc-800 text-zinc-600'">
                        <span class="font-bold block">02</span>
                        <span class="hidden sm:inline text-[10px] uppercase">Acara &amp; Pax</span>
                    </div>
                    <div class="pb-2 border-b-2" :class="step >= 3 ? 'border-[#D4AF37] text-[#F5D77F]' : 'border-zinc-800 text-zinc-600'">
                        <span class="font-bold block">03</span>
                        <span class="hidden sm:inline text-[10px] uppercase">Opsi Booking</span>
                    </div>
                    <div class="pb-2 border-b-2" :class="step >= 4 ? 'border-[#D4AF37] text-[#F5D77F]' : 'border-zinc-800 text-zinc-600'">
                        <span class="font-bold block">04</span>
                        <span class="hidden sm:inline text-[10px] uppercase">Konfirmasi</span>
                    </div>
                </div>
            </div>

            <!-- Form Content -->
            <form @submit.prevent="submitReservation()" class="p-6 sm:p-8 space-y-6">
                
                <!-- Error Alert Box -->
                <div x-show="errorMessage" x-cloak class="p-4 rounded-xl bg-rose-500/15 border border-rose-500/40 text-rose-300 text-xs flex items-start gap-3">
                    <i class="fa-solid fa-triangle-exclamation text-rose-400 text-base mt-0.5"></i>
                    <span x-text="errorMessage"></span>
                </div>

                <!-- STEP 1: Informasi Kontak -->
                <div x-show="step === 1" class="space-y-4">
                    <h3 class="font-['Cinzel',serif] text-base font-bold text-[#F5D77F] uppercase tracking-wider mb-2">
                        Langkah 01 — Data Pemesan
                    </h3>
                    <div>
                        <label class="block text-xs font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Nama Lengkap *</label>
                        <input type="text" x-model="formData.name" required placeholder="Contoh: Siska Amelia"
                               class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white placeholder-zinc-500 focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] text-sm outline-none transition-all">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Email Aktif *</label>
                            <input type="email" x-model="formData.email" required placeholder="siska@example.com"
                                   class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white placeholder-zinc-500 focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] text-sm outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Nomor WhatsApp *</label>
                            <input type="tel" x-model="formData.phone_number" required placeholder="081289001122"
                                   class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white placeholder-zinc-500 focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] text-sm outline-none transition-all">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Alamat / Asal Instansi (Opsional)</label>
                        <input type="text" x-model="formData.address" placeholder="Contoh: PT Telkom Indonesia / Jakarta"
                               class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white placeholder-zinc-500 focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] text-sm outline-none transition-all">
                    </div>
                </div>

                <!-- STEP 2: Detail Acara & Estimasi Pax -->
                <div x-show="step === 2" class="space-y-4">
                    <h3 class="font-['Cinzel',serif] text-base font-bold text-[#F5D77F] uppercase tracking-wider mb-2">
                        Langkah 02 — Detail Acara &amp; Pax
                    </h3>

                    <!-- Locked Slot Reminder -->
                    <div class="p-3.5 rounded-xl bg-[#0B0B0C] border border-[#D4AF37]/30 flex items-center justify-between text-xs">
                        <div>
                            <span class="text-[#A1A1AA] block text-[10px] uppercase">Jadwal Terpilih dari Kalender:</span>
                            <span class="font-bold text-white" x-text="selectedDateFormatted + ' (' + selectedSession + ')'"></span>
                        </div>
                        <span class="px-2 py-1 rounded bg-[#10B981]/20 text-[#34D399] font-bold text-[10px] uppercase">Terkunci</span>
                    </div>

                    <!-- Package Selector -->
                    <div>
                        <label class="block text-xs font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Pilih Paket Banquet *</label>
                        <select x-model="formData.package_id" required 
                                @change="updateEstimatedTotal()"
                                class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] text-sm outline-none transition-all">
                            <option value="">-- Pilih Paket Acara --</option>
                            <template x-for="pkg in packagesList" :key="pkg.id">
                                <option :value="pkg.id" x-text="pkg.name + ' (Rp ' + Number(pkg.price_per_pax).toLocaleString('id-ID') + '/pax)'"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Estimated Pax -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Estimasi Jumlah Pax *</label>
                            <input type="number" min="10" max="2000" x-model.number="formData.estimated_pax" 
                                   @input="updateEstimatedTotal()" required placeholder="Contoh: 300"
                                   class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] text-sm outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Perkiraan Investasi</label>
                            <div class="w-full px-4 py-3 rounded-xl bg-[#0B0B0C] border border-[#D4AF37]/30 text-[#F5D77F] font-bold text-sm flex items-center">
                                <span x-text="'Rp ' + Number(estimatedTotal).toLocaleString('id-ID')"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- STEP 3: Opsi Reservasi (Lock Tanggal vs Tanya/Konsultasi) -->
                <div x-show="step === 3" class="space-y-4">
                    <h3 class="font-['Cinzel',serif] text-base font-bold text-[#F5D77F] uppercase tracking-wider mb-2">
                        Langkah 03 — Tipe Reservasi
                    </h3>
                    <p class="text-xs text-[#A1A1AA]">
                        Pilih opsi inisiasi reservasi yang sesuai dengan kebutuhan Anda:
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Option A: Lock Tanggal -->
                        <div @click="formData.reservation_type = 'LOCK_DATE'"
                             :class="formData.reservation_type === 'LOCK_DATE' ? 'border-[#D4AF37] bg-[#D4AF37]/15 ring-2 ring-[#D4AF37]/50 shadow-[0_0_20px_rgba(212,175,55,0.2)]' : 'border-zinc-800 bg-[#18181B] hover:border-zinc-600'"
                             class="p-5 rounded-2xl border cursor-pointer transition-all flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <span class="w-4 h-4 rounded-full border flex items-center justify-center"
                                          :class="formData.reservation_type === 'LOCK_DATE' ? 'border-[#D4AF37] bg-[#D4AF37]' : 'border-zinc-600'">
                                        <i class="fa-solid fa-check text-[10px] text-black" x-show="formData.reservation_type === 'LOCK_DATE'"></i>
                                    </span>
                                    <span class="px-2 py-0.5 rounded bg-[#F59E0B]/20 text-[#FBBF24] text-[9px] font-bold uppercase tracking-wider">Hold 24 Jam</span>
                                </div>
                                <h4 class="font-['Cinzel',serif] text-sm font-bold text-white mb-1.5">Opsi A: Lock Tanggal</h4>
                                <p class="text-xs text-[#A1A1AA] leading-relaxed">
                                    Mengamankan jadwal tanggal &amp; sesi di sistem selama maksimal 24 jam untuk verifikasi pembayaran Uang Muka (DP).
                                </p>
                            </div>
                        </div>

                        <!-- Option B: Tanya & Konsultasi -->
                        <div @click="formData.reservation_type = 'INQUIRY'"
                             :class="formData.reservation_type === 'INQUIRY' ? 'border-[#D4AF37] bg-[#D4AF37]/15 ring-2 ring-[#D4AF37]/50 shadow-[0_0_20px_rgba(212,175,55,0.2)]' : 'border-zinc-800 bg-[#18181B] hover:border-zinc-600'"
                             class="p-5 rounded-2xl border cursor-pointer transition-all flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <span class="w-4 h-4 rounded-full border flex items-center justify-center"
                                          :class="formData.reservation_type === 'INQUIRY' ? 'border-[#D4AF37] bg-[#D4AF37]' : 'border-zinc-600'">
                                        <i class="fa-solid fa-check text-[10px] text-black" x-show="formData.reservation_type === 'INQUIRY'"></i>
                                    </span>
                                    <span class="px-2 py-0.5 rounded bg-[#3B82F6]/20 text-[#60A5FA] text-[9px] font-bold uppercase tracking-wider">Konsultasi</span>
                                </div>
                                <h4 class="font-['Cinzel',serif] text-sm font-bold text-white mb-1.5">Opsi B: Tanya &amp; Konsultasi</h4>
                                <p class="text-xs text-[#A1A1AA] leading-relaxed">
                                    Tanya rincian fasilitas tambahan, penyesuaian menu kuliner, atau rencana survey lokasi fisik bersama Wedding Consultant.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- STEP 4: Catatan Khusus & Konfirmasi -->
                <div x-show="step === 4" class="space-y-4">
                    <h3 class="font-['Cinzel',serif] text-base font-bold text-[#F5D77F] uppercase tracking-wider mb-2">
                        Langkah 04 — Konfirmasi Reservasi
                    </h3>

                    <!-- Summary Card -->
                    <div class="rounded-xl bg-[#0B0B0C] border border-[#D4AF37]/30 p-4 space-y-2.5 text-xs">
                        <div class="flex justify-between border-b border-zinc-800 pb-2">
                            <span class="text-[#A1A1AA]">Nama Pemesan:</span>
                            <span class="font-semibold text-white" x-text="formData.name"></span>
                        </div>
                        <div class="flex justify-between border-b border-zinc-800 pb-2">
                            <span class="text-[#A1A1AA]">WhatsApp &amp; Email:</span>
                            <span class="font-semibold text-white" x-text="formData.phone_number + ' • ' + formData.email"></span>
                        </div>
                        <div class="flex justify-between border-b border-zinc-800 pb-2">
                            <span class="text-[#A1A1AA]">Jadwal Acara:</span>
                            <span class="font-semibold text-[#F5D77F]" x-text="selectedDateFormatted + ' (' + selectedSession + ')'"></span>
                        </div>
                        <div class="flex justify-between border-b border-zinc-800 pb-2">
                            <span class="text-[#A1A1AA]">Paket &amp; Estimasi Pax:</span>
                            <span class="font-semibold text-white" x-text="getSelectedPackageName() + ' (' + formData.estimated_pax + ' Pax)'"></span>
                        </div>
                        <div class="flex justify-between pt-1">
                            <span class="text-[#A1A1AA]">Tipe Inisiasi:</span>
                            <span class="font-bold text-[#D4AF37]" x-text="formData.reservation_type === 'LOCK_DATE' ? 'Lock Tanggal (Hold 24 Jam)' : 'Tanya & Konsultasi'"></span>
                        </div>
                    </div>

                    <!-- Special Requests -->
                    <div>
                        <label class="block text-xs font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Catatan Khusus / Permintaan Tambahan</label>
                        <textarea x-model="formData.special_requests" rows="3" placeholder="Contoh: Butuh stage ukuran 10x4m, request menu vegetarian 20 porsi..."
                                  class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white placeholder-zinc-500 focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] text-xs outline-none transition-all"></textarea>
                    </div>

                    <div class="flex items-start gap-2.5 text-xs text-[#A1A1AA]">
                        <input type="checkbox" id="termsCheck" required class="mt-0.5 rounded border-zinc-700 bg-zinc-900 text-[#D4AF37] focus:ring-0">
                        <label for="termsCheck" class="cursor-pointer">
                            Saya menyetujui bahwa data yang diisikan adalah benar dan bersedia dihubungi oleh Sales Administrator HELIOS via WhatsApp / Email untuk verifikasi ketersediaan dan rincian DP.
                        </label>
                    </div>
                </div>

                <!-- Navigation Action Buttons -->
                <div class="pt-6 border-t border-zinc-800 flex items-center justify-between gap-4">
                    <button type="button" 
                            x-show="step > 1"
                            @click="previousStep()"
                            class="px-5 py-2.5 rounded-full bg-zinc-800 text-zinc-300 hover:text-white hover:bg-zinc-700 text-xs font-bold uppercase tracking-wider transition-colors">
                        <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
                    </button>

                    <div class="ml-auto flex items-center gap-3">
                        <button type="button" 
                                x-show="step < 4"
                                @click="nextStep()"
                                class="px-6 py-3 rounded-full bg-gradient-to-r from-[#F5D77F] to-[#D4AF37] text-black text-xs font-bold uppercase tracking-wider hover:shadow-[0_0_20px_rgba(212,175,55,0.4)] transition-all">
                            Lanjut <i class="fa-solid fa-arrow-right ml-1"></i>
                        </button>

                        <button type="submit" 
                                x-show="step === 4"
                                :disabled="submitting"
                                class="px-8 py-3.5 rounded-full bg-gradient-to-r from-[#F5D77F] via-[#D4AF37] to-[#997A2E] text-black text-xs font-bold uppercase tracking-widest shadow-[0_4px_25px_rgba(212,175,55,0.5)] hover:shadow-[0_6px_35px_rgba(212,175,55,0.7)] transition-all flex items-center gap-2">
                            <span x-show="!submitting">Kirim Reservasi &amp; Hubungi WhatsApp</span>
                            <span x-show="submitting"><i class="fa-solid fa-spinner fa-spin mr-2"></i> Memproses...</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Success / WhatsApp & Instant Lock Modal -->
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
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-4"
             @click.away="showSuccessModal = false">

            <!-- Ambient Luxury Glow Effect -->
            <div class="absolute -top-20 left-1/2 -translate-x-1/2 w-48 h-48 bg-[#D4AF37]/15 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Top Close Button -->
            <button type="button" 
                    @click="showSuccessModal = false" 
                    class="absolute top-4 right-4 text-zinc-400 hover:text-white p-2 rounded-full hover:bg-zinc-800 transition-colors z-10"
                    title="Tutup Jendela">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>

            <!-- Success Icon Badge -->
            <div class="relative w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-emerald-500/15 border-2 border-emerald-500/40 text-emerald-400 flex items-center justify-center text-3xl sm:text-4xl mx-auto mb-5 shadow-[0_0_35px_rgba(16,185,129,0.3)]">
                <i class="fa-solid fa-check"></i>
            </div>

            <!-- Title & Subtitle -->
            <h3 class="font-['Cinzel',serif] text-2xl sm:text-3xl font-bold text-white mb-2 tracking-wide">
                Reservasi Berhasil Dicatat!
            </h3>
            <p class="text-xs sm:text-sm text-[#A1A1AA] leading-relaxed max-w-sm mx-auto mb-5">
                Permintaan reservasi Anda telah terdata di sistem. Silakan pilih opsi langkah selanjutnya di bawah ini:
            </p>

            <!-- Reservation Code Card -->
            <div x-data="{ copied: false }" class="bg-[#1A1A1E] border border-[#D4AF37]/30 rounded-2xl p-4 sm:p-5 mb-6 text-center shadow-inner relative overflow-hidden">
                <div class="text-[10px] sm:text-xs font-semibold text-[#A1A1AA] uppercase tracking-[0.2em] mb-1.5">
                    Kode Reservasi Anda
                </div>
                <div class="flex items-center justify-center gap-3">
                    <span class="font-mono text-2xl sm:text-3xl font-extrabold text-[#F5D77F] tracking-widest select-all" x-text="submittedCode"></span>
                    <button type="button" 
                            @click="navigator.clipboard.writeText(submittedCode); copied = true; setTimeout(() => copied = false, 2500)"
                            class="px-2.5 py-1 rounded-lg bg-[#D4AF37]/15 hover:bg-[#D4AF37]/25 border border-[#D4AF37]/40 text-[#F5D77F] text-xs font-medium transition-all flex items-center gap-1.5 cursor-pointer"
                            title="Salin Kode Reservasi">
                        <i :class="copied ? 'fa-solid fa-check text-emerald-400' : 'fa-regular fa-copy'"></i>
                        <span x-text="copied ? 'Tersalin' : 'Salin'"></span>
                    </button>
                </div>
                <p class="text-[11px] text-[#71717A] mt-2">
                    Simpan kode unik ini untuk verifikasi status atau konfirmasi pembayaran
                </p>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-3">
                <!-- Button: Direct Bank Transfer Instructions -->
                <template x-if="submittedPaymentUrl">
                    <a :href="submittedPaymentUrl" 
                       class="group w-full py-4 px-6 rounded-2xl bg-gradient-to-r from-[#F5D77F] via-[#D4AF37] to-[#997A2E] text-black font-extrabold text-xs sm:text-sm uppercase tracking-wider shadow-[0_4px_25px_rgba(212,175,55,0.4)] hover:shadow-[0_6px_35px_rgba(212,175,55,0.65)] hover:-translate-y-0.5 active:translate-y-0 transition-all flex items-center justify-center gap-3">
                        <i class="fa-solid fa-building-columns text-base group-hover:scale-110 transition-transform"></i>
                        <span>Instruksi Transfer Bank (DP)</span>
                        <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </template>

                <!-- Button: WhatsApp Sales Admin -->
                <a :href="submittedWhatsAppUrl" target="_blank" 
                   class="group w-full py-3.5 px-6 rounded-2xl bg-[#25D366] hover:bg-[#20ba5a] text-white font-bold text-xs sm:text-sm uppercase tracking-wider shadow-[0_4px_20px_rgba(37,211,102,0.35)] hover:shadow-[0_6px_30px_rgba(37,211,102,0.5)] hover:-translate-y-0.5 active:translate-y-0 transition-all flex items-center justify-center gap-3">
                    <i class="fa-brands fa-whatsapp text-xl group-hover:scale-110 transition-transform"></i>
                    <span>Buka Chat WhatsApp Sales Admin</span>
                </a>
            </div>

            <!-- Footer Close Link -->
            <div class="pt-4">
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
function banquetReservationApp(packages, calendarMeta = {}) {
    const initialToday = calendarMeta.today || new Intl.DateTimeFormat('en-CA', {
        timeZone: 'Asia/Jakarta',
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
    }).format(new Date());
    const [initYear, initMonth] = initialToday.split('-').map(Number);

    return {
        packagesList: packages,
        todayWibStr: initialToday,
        minBookingDateStr: calendarMeta.min_booking_date || initialToday,
        currentWibTime: calendarMeta.current_time || '00:00',
        sessionWindows: calendarMeta.session_windows || {
            MORNING: { start: '08:00', end: '14:00' },
            EVENING: { start: '16:00', end: '22:00' },
            FULL_DAY: { start: '08:00', end: '22:00' },
        },
        currentYear: initYear,
        currentMonth: initMonth, // 1-12
        calendarDays: [],
        schedules: {},
        loadingCalendar: false,
        
        selectedDate: null,
        selectedDateStr: '',
        selectedDateFormatted: '',
        selectedSession: '',
        selectedSlotReason: '',

        showModal: false,
        showSuccessModal: false,
        step: 1,
        submitting: false,
        errorMessage: '',
        submittedCode: '',
        submittedWhatsAppUrl: '',
        submittedPaymentUrl: '',
        estimatedTotal: 0,

        formData: {
            name: '',
            email: '',
            phone_number: '',
            address: '',
            package_id: '',
            event_date: '',
            session: '',
            estimated_pax: 100,
            reservation_type: 'LOCK_DATE',
            special_requests: '',
        },

        initApp() {
            this.loadStoredFormData();
            this.fetchCalendarData();
        },

        get currentMonthYearLabel() {
            const months = [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];
            return months[this.currentMonth - 1] + ' ' + this.currentYear;
        },

        fetchCalendarData() {
            this.loadingCalendar = true;
            axios.get('{{ route("reservations.availability") }}', {
                params: {
                    year: this.currentYear,
                    month: this.currentMonth
                }
            })
            .then(res => {
                this.schedules = res.data.schedules || {};
                if (res.data.meta) {
                    this.todayWibStr = res.data.meta.today || this.todayWibStr;
                    this.minBookingDateStr = res.data.meta.min_booking_date || this.minBookingDateStr;
                    this.currentWibTime = res.data.meta.current_time || this.currentWibTime;
                    if (res.data.meta.session_windows) {
                        this.sessionWindows = res.data.meta.session_windows;
                    }
                }
                if (this.selectedDateStr && this.isDateClosedByCutoff(this.selectedDateStr)) {
                    this.selectedDate = null;
                    this.selectedDateStr = '';
                    this.selectedDateFormatted = '';
                    this.selectedSession = '';
                    this.selectedSlotReason = '';
                } else if (this.selectedDateStr && this.selectedSession && this.isSessionExpired(this.selectedDateStr, this.selectedSession)) {
                    this.selectedSession = '';
                    this.formData.session = '';
                }
                this.buildCalendarGrid();
            })
            .catch(err => {
                console.error(err);
                this.buildCalendarGrid();
            })
            .finally(() => {
                this.loadingCalendar = false;
            });
        },

        buildCalendarGrid() {
            const year = this.currentYear;
            const month = this.currentMonth;
            
            const firstDayIndex = new Date(year, month - 1, 1).getDay(); // 0 is Sunday
            const totalDaysInMonth = new Date(year, month, 0).getDate();
            const totalDaysInPrevMonth = new Date(year, month - 1, 0).getDate();

            const days = [];

            // Previous month padding
            for (let i = firstDayIndex - 1; i >= 0; i--) {
                const day = totalDaysInPrevMonth - i;
                days.push({
                    day: day,
                    isOutsideMonth: true,
                    isPast: true,
                    isClosedByCutoff: true,
                    dateStr: ''
                });
            }

            // Current month days
            for (let day = 1; day <= totalDaysInMonth; day++) {
                const monthStr = String(month).padStart(2, '0');
                const dayStr = String(day).padStart(2, '0');
                const dateStr = `${year}-${monthStr}-${dayStr}`;
                const cellDate = new Date(year, month - 1, day);

                const isPast = dateStr < this.todayWibStr;
                const isToday = dateStr === this.todayWibStr;
                const isClosedByCutoff = !isPast && this.isDateClosedByCutoff(dateStr);

                days.push({
                    day: day,
                    isOutsideMonth: false,
                    isPast: isPast,
                    isToday: isToday,
                    isClosedByCutoff: isClosedByCutoff,
                    dateStr: dateStr,
                    dateObj: cellDate
                });
            }

            // Next month padding to fill complete weeks (multiples of 7)
            const remaining = (7 - (days.length % 7)) % 7;
            for (let i = 1; i <= remaining; i++) {
                days.push({
                    day: i,
                    isOutsideMonth: true,
                    isPast: false,
                    isClosedByCutoff: true,
                    dateStr: ''
                });
            }

            this.calendarDays = days;
        },

        previousMonth() {
            if (this.currentMonth === 1) {
                this.currentMonth = 12;
                this.currentYear--;
            } else {
                this.currentMonth--;
            }
            this.fetchCalendarData();
        },

        nextMonth() {
            if (this.currentMonth === 12) {
                this.currentMonth = 1;
                this.currentYear++;
            } else {
                this.currentMonth++;
            }
            this.fetchCalendarData();
        },

        selectDate(cell) {
            if (cell.isPast || cell.isOutsideMonth || cell.isClosedByCutoff) return;
            this.selectedDate = cell;
            this.selectedDateStr = cell.dateStr;
            this.formData.event_date = cell.dateStr;

            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            this.selectedDateFormatted = cell.dateObj.toLocaleDateString('id-ID', options);

            this.selectedSession = '';
            this.selectedSlotReason = '';
        },

        isSessionExpired(dateStr, session) {
            if (!dateStr) return true;
            if (dateStr < this.minBookingDateStr) return true;

            if (dateStr === this.todayWibStr) {
                const win = this.sessionWindows[session];
                if (win && win.start) {
                    return this.currentWibTime >= win.start;
                }
            }

            return false;
        },

        getVisibleSessions(dateStr) {
            return ['MORNING', 'EVENING', 'FULL_DAY'].filter(s => !this.isSessionExpired(dateStr, s));
        },

        isDateClosedByCutoff(dateStr) {
            if (!dateStr || dateStr < this.minBookingDateStr) return true;
            return this.getVisibleSessions(dateStr).length === 0;
        },

        isSelectedDate(cell) {
            return this.selectedDateStr && cell.dateStr === this.selectedDateStr;
        },

        getSessionStatus(dateStr, session) {
            if (!dateStr || !this.schedules[dateStr]) return 'AVAILABLE';

            const dayData = this.schedules[dateStr];

            // 1. If backend explicitly defined this session status, return it
            if (dayData[session] && dayData[session].status) {
                return dayData[session].status;
            }

            // 2. Client-side mutual exclusion fallback:
            const fullDay = dayData['FULL_DAY'];
            const fullDayBlocked = fullDay && ['BOOKED', 'PENDING_HOLD', 'BLOCKED_MANUAL', 'NOT_AVAILABLE'].includes(fullDay.status);
            if ((session === 'MORNING' || session === 'EVENING') && fullDayBlocked) {
                return 'NOT_AVAILABLE';
            }

            const morning = dayData['MORNING'];
            const evening = dayData['EVENING'];
            const halfDayBlocked = (morning && ['BOOKED', 'PENDING_HOLD', 'BLOCKED_MANUAL'].includes(morning.status)) ||
                                   (evening && ['BOOKED', 'PENDING_HOLD', 'BLOCKED_MANUAL'].includes(evening.status));
            if (session === 'FULL_DAY' && halfDayBlocked) {
                return 'NOT_AVAILABLE';
            }

            return 'AVAILABLE';
        },

        getSessionDotClass(dateStr, session) {
            const status = this.getSessionStatus(dateStr, session);
            switch (status) {
                case 'AVAILABLE': return 'bg-[#10B981] shadow-[0_0_5px_rgba(16,185,129,0.7)]';
                case 'BOOKED': return 'bg-[#EF4444]';
                case 'PENDING_HOLD': return 'bg-[#F59E0B]';
                case 'BLOCKED_MANUAL': return 'bg-[#71717A]';
                case 'NOT_AVAILABLE': return 'bg-zinc-600';
                default: return 'bg-[#10B981]';
            }
        },

        getSessionStatusText(dateStr, session) {
            const status = this.getSessionStatus(dateStr, session);
            switch (status) {
                case 'AVAILABLE': return 'Available';
                case 'BOOKED': return 'Booked';
                case 'PENDING_HOLD': return 'Hold (24h)';
                case 'BLOCKED_MANUAL': return 'Closed';
                case 'NOT_AVAILABLE': return 'Not Available';
                default: return 'Available';
            }
        },

        getSessionBadgeClass(dateStr, session) {
            const status = this.getSessionStatus(dateStr, session);
            switch (status) {
                case 'AVAILABLE': return 'bg-[#10B981]/20 text-[#34D399] border border-[#10B981]/40';
                case 'BOOKED': return 'bg-[#EF4444]/20 text-[#F87171] border border-[#EF4444]/40';
                case 'PENDING_HOLD': return 'bg-[#F59E0B]/20 text-[#FBBF24] border border-[#F59E0B]/40';
                case 'BLOCKED_MANUAL': return 'bg-[#71717A]/20 text-[#A1A1AA] border border-[#71717A]/40';
                case 'NOT_AVAILABLE': return 'bg-zinc-800 text-zinc-400 border border-zinc-700/80';
                default: return 'bg-[#10B981]/20 text-[#34D399]';
            }
        },

        getSessionConflictNote(dateStr, session) {
            if (!dateStr || !this.schedules[dateStr]) return null;

            const dayData = this.schedules[dateStr];

            // If backend already returned a specific blocked_reason
            if (dayData[session] && dayData[session].status === 'NOT_AVAILABLE' && dayData[session].blocked_reason) {
                return dayData[session].blocked_reason;
            }

            // Client-side fallback message calculation in English
            const fullDay = dayData['FULL_DAY'];
            const morning = dayData['MORNING'];
            const evening = dayData['EVENING'];

            if (session === 'MORNING' || session === 'EVENING') {
                if (fullDay && ['BOOKED', 'PENDING_HOLD', 'BLOCKED_MANUAL', 'NOT_AVAILABLE'].includes(fullDay.status)) {
                    if (fullDay.status === 'PENDING_HOLD') {
                        return 'Not Available (Full Day Session is on 24h Hold)';
                    }
                    if (fullDay.status === 'BLOCKED_MANUAL') {
                        return 'Not Available (Full Day Session is Closed)';
                    }
                    return 'Not Available (Full Day Session is Booked)';
                }
            }

            if (session === 'FULL_DAY') {
                const mOccupied = morning && ['BOOKED', 'PENDING_HOLD', 'BLOCKED_MANUAL'].includes(morning.status);
                const eOccupied = evening && ['BOOKED', 'PENDING_HOLD', 'BLOCKED_MANUAL'].includes(evening.status);

                if (mOccupied && eOccupied) {
                    return 'Not Available (Morning & Evening Sessions are Booked)';
                }
                if (mOccupied) {
                    const desc = morning.status === 'PENDING_HOLD' ? 'is on 24h Hold' : 'is Booked';
                    return `Not Available (Morning Session ${desc})`;
                }
                if (eOccupied) {
                    const desc = evening.status === 'PENDING_HOLD' ? 'is on 24h Hold' : 'is Booked';
                    return `Not Available (Evening Session ${desc})`;
                }
            }

            return null;
        },

        isSessionDisabled(dateStr, session) {
            if (this.isSessionExpired(dateStr, session)) return true;
            const status = this.getSessionStatus(dateStr, session);
            return status !== 'AVAILABLE';
        },

        selectSession(session, status) {
            if (this.isSessionExpired(this.selectedDateStr, session) || status !== 'AVAILABLE') return;
            this.selectedSession = session;
            this.formData.session = session;

            if (this.schedules[this.selectedDateStr] && this.schedules[this.selectedDateStr][session]) {
                this.selectedSlotReason = this.schedules[this.selectedDateStr][session].blocked_reason || '';
            } else {
                this.selectedSlotReason = '';
            }
        },

        openReservationModal() {
            if (!this.selectedSession || this.isSessionDisabled(this.selectedDateStr, this.selectedSession)) return;
            this.step = 1;
            this.errorMessage = '';
            this.updateEstimatedTotal();
            this.showModal = true;
        },

        getSelectedPackageName() {
            const pkg = this.packagesList.find(p => p.id == this.formData.package_id);
            return pkg ? pkg.name : '-';
        },

        updateEstimatedTotal() {
            const pkg = this.packagesList.find(p => p.id == this.formData.package_id);
            if (pkg && this.formData.estimated_pax) {
                this.estimatedTotal = Number(this.formData.estimated_pax) * Number(pkg.price_per_pax);
            } else {
                this.estimatedTotal = 0;
            }
            this.saveStoredFormData();
        },

        nextStep() {
            this.errorMessage = '';
            if (this.step === 1) {
                if (!this.formData.name || !this.formData.email || !this.formData.phone_number) {
                    this.errorMessage = 'Mohon lengkapi Nama, Email, dan Nomor WhatsApp Anda.';
                    return;
                }
            } else if (this.step === 2) {
                if (!this.formData.package_id) {
                    this.errorMessage = 'Silakan tentukan pilihan Paket Banquet.';
                    return;
                }
                if (!this.formData.estimated_pax || this.formData.estimated_pax < 10) {
                    this.errorMessage = 'Estimasi tamu minimal 10 pax.';
                    return;
                }
            }
            this.saveStoredFormData();
            this.step++;
        },

        previousStep() {
            this.errorMessage = '';
            if (this.step > 1) this.step--;
        },

        saveStoredFormData() {
            try {
                localStorage.setItem('helios_reservation_form', JSON.stringify({
                    name: this.formData.name,
                    email: this.formData.email,
                    phone_number: this.formData.phone_number,
                    address: this.formData.address,
                    package_id: this.formData.package_id,
                    estimated_pax: this.formData.estimated_pax,
                }));
            } catch (e) {}
        },

        loadStoredFormData() {
            try {
                const stored = localStorage.getItem('helios_reservation_form');
                if (stored) {
                    const parsed = JSON.parse(stored);
                    this.formData.name = parsed.name || '';
                    this.formData.email = parsed.email || '';
                    this.formData.phone_number = parsed.phone_number || '';
                    this.formData.address = parsed.address || '';
                    if (parsed.package_id) this.formData.package_id = parsed.package_id;
                    if (parsed.estimated_pax) this.formData.estimated_pax = parsed.estimated_pax;
                }
            } catch (e) {}
        },

        submitReservation() {
            this.submitting = true;
            this.errorMessage = '';

            const payload = { ...this.formData };

            axios.post('{{ route("reservations.store") }}', payload)
            .then(res => {
                if (res.data.success) {
                    this.submittedCode = res.data.reservation_code;
                    this.submittedWhatsAppUrl = res.data.whatsapp_url;
                    this.submittedPaymentUrl = res.data.payment_checkout_url || '';
                    this.showModal = false;

                    // Refresh calendar status in background
                    this.fetchCalendarData();

                    // Open WhatsApp window with popup fallback check
                    const newWin = window.open(this.submittedWhatsAppUrl, '_blank');
                    if (!newWin || newWin.closed || typeof newWin.closed === 'undefined') {
                        // Popup blocked, show fallback modal
                        this.showSuccessModal = true;
                    } else {
                        this.showSuccessModal = true;
                    }
                } else {
                    this.errorMessage = res.data.message || 'Terjadi kesalahan saat memproses reservasi.';
                }
            })
            .catch(err => {
                console.error(err);
                if (err.response && err.response.data) {
                    this.errorMessage = err.response.data.message || 'Gagal menyimpan reservasi. Silakan periksa kembali isian formulir.';
                } else {
                    this.errorMessage = 'Terjadi gangguan koneksi jaringan ke server.';
                }
            })
            .finally(() => {
                this.submitting = false;
            });
        },

        closeModalConfirm() {
            if (confirm('Tutup formulir reservasi? Data isian Anda tetap tersimpan.')) {
                this.showModal = false;
            }
        }
    };
}
</script>
@endpush
@endsection
