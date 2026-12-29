@extends('layouts.admin')

@section('title', 'Operational Dashboard')
@section('header_title', 'Ringkasan Statistik & Operasional Banquet')

@section('admin_content')
<div class="space-y-8">

    <!-- KPI Statistics Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Card 1: Pending Inquiries -->
        <div class="p-6 rounded-2xl bg-[#121214] border border-amber-500/30 relative overflow-hidden shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-amber-400/80 block">Menunggu Konfirmasi</span>
                    <h3 class="font-['Cinzel',serif] text-3xl font-bold text-white mt-1">{{ $pendingCount }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-500/15 text-amber-400 flex items-center justify-center text-xl">
                    <i class="fa-regular fa-clock"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-zinc-800 text-[11px] text-[#A1A1AA] flex items-center justify-between">
                <span>Inisiasi Belum Final</span>
                <a href="{{ route('admin.reservations.index', ['status' => 'PENDING']) }}" class="text-amber-400 hover:underline">Kelola &rarr;</a>
            </div>
        </div>

        <!-- Card 2: Confirmed Reservations -->
        <div class="p-6 rounded-2xl bg-[#121214] border border-emerald-500/30 relative overflow-hidden shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-400/80 block">Terkonfirmasi (Booked)</span>
                    <h3 class="font-['Cinzel',serif] text-3xl font-bold text-white mt-1">{{ $confirmedCount }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-500/15 text-emerald-400 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-zinc-800 text-[11px] text-[#A1A1AA] flex items-center justify-between">
                <span>Terkunci Permanen di Kalender</span>
                <a href="{{ route('admin.reservations.index', ['status' => 'CONFIRMED']) }}" class="text-emerald-400 hover:underline">Lihat &rarr;</a>
            </div>
        </div>

        <!-- Card 3: Total Revenue -->
        <div class="p-6 rounded-2xl bg-[#121214] border border-[#D4AF37]/35 relative overflow-hidden shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#D4AF37] block">Est. Omzet Terkonfirmasi</span>
                    <h3 class="font-['Plus_Jakarta_Sans',sans-serif] text-xl font-bold text-[#F5D77F] mt-1">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-[#2D2307] text-[#F5D77F] flex items-center justify-center text-xl">
                    <i class="fa-solid fa-coins"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-zinc-800 text-[11px] text-[#A1A1AA] flex items-center justify-between">
                <span>DP Masuk: Rp {{ number_format($totalPaymentsReceived, 0, ',', '.') }}</span>
                <a href="{{ route('admin.payments.index') }}" class="text-[#D4AF37] hover:underline">Detail &rarr;</a>
            </div>
        </div>

        <!-- Card 4: Manual Blocked Slots -->
        <div class="p-6 rounded-2xl bg-[#121214] border border-zinc-700 relative overflow-hidden shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-zinc-400 block">Jadwal Diblokir Manual</span>
                    <h3 class="font-['Cinzel',serif] text-3xl font-bold text-white mt-1">{{ $manualBlockedCount }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-zinc-800 text-zinc-300 flex items-center justify-center text-xl">
                    <i class="fa-solid fa-lock"></i>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-zinc-800 text-[11px] text-[#A1A1AA] flex items-center justify-between">
                <span>Maintenance / Owner Event</span>
                <a href="{{ route('admin.calendar.index') }}" class="text-zinc-300 hover:underline">Kelola &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Quick Action Shortcuts Bar -->
    <div class="p-5 rounded-2xl bg-[#121214] border border-[#D4AF37]/20 flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-3">
            <span class="text-xs font-semibold text-[#F5D77F] uppercase tracking-wider">Aksi Cepat:</span>
            <a href="{{ route('admin.table-reservations.index') }}" class="px-4 py-2 rounded-xl bg-[#18181B] border border-amber-500/30 text-xs font-medium hover:border-amber-400 text-amber-300 transition-all flex items-center gap-2">
                <i class="fa-solid fa-utensils text-amber-400"></i>
                Reservasi Meja Restoran
            </a>
            <a href="{{ route('admin.dining-packages.index') }}" class="px-4 py-2 rounded-xl bg-[#18181B] border border-zinc-700 text-xs font-medium hover:border-[#D4AF37] hover:text-[#F5D77F] transition-all flex items-center gap-2">
                <i class="fa-solid fa-cubes text-[#D4AF37]"></i>
                Kelola Paket Dining
            </a>
            <a href="{{ route('admin.calendar.index') }}" class="px-4 py-2 rounded-xl bg-[#18181B] border border-zinc-700 text-xs font-medium hover:border-[#D4AF37] hover:text-[#F5D77F] transition-all flex items-center gap-2">
                <i class="fa-solid fa-calendar-xmark text-[#D4AF37]"></i>
                Blokir Tanggal Hall
            </a>
            <a href="{{ route('admin.gallery.create') }}" class="px-4 py-2 rounded-xl bg-[#18181B] border border-zinc-700 text-xs font-medium hover:border-[#D4AF37] hover:text-[#F5D77F] transition-all flex items-center gap-2">
                <i class="fa-solid fa-upload text-[#D4AF37]"></i>
                Unggah Foto Acara
            </a>
            <a href="{{ route('admin.reservations.index') }}" class="px-4 py-2 rounded-xl bg-[#18181B] border border-zinc-700 text-xs font-medium hover:border-[#D4AF37] hover:text-[#F5D77F] transition-all flex items-center gap-2">
                <i class="fa-solid fa-magnifying-glass text-[#D4AF37]"></i>
                Cari Booking Hall
            </a>
        </div>
    </div>

    <!-- Two-Column Layout: Recent Inquiries & Upcoming Events -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left: Recent Inquiries & Reservations (8 Cols) -->
        <div class="lg:col-span-8 rounded-3xl bg-[#121214] border border-[#D4AF37]/20 p-6 sm:p-7 shadow-xl">
            <div class="flex items-center justify-between pb-5 mb-5 border-b border-zinc-800">
                <div>
                    <h2 class="font-['Cinzel',serif] text-lg font-bold text-white">Inkuiri &amp; Reservasi Terbaru</h2>
                    <p class="text-xs text-[#A1A1AA]">Daftar pemesanan yang baru masuk ke sistem</p>
                </div>
                <a href="{{ route('admin.reservations.index') }}" class="text-xs text-[#D4AF37] hover:underline font-semibold">
                    Lihat Seluruhnya &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-[10px] text-zinc-400 uppercase tracking-wider border-b border-zinc-800 font-['Syncopate',sans-serif]">
                            <th class="pb-3">Kode</th>
                            <th class="pb-3">Nama Pemesan</th>
                            <th class="pb-3">Tanggal &amp; Sesi</th>
                            <th class="pb-3">Paket</th>
                            <th class="pb-3">Status</th>
                            <th class="pb-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800/60 text-[#D4D4D8]">
                        @forelse($recentReservations as $res)
                        <tr class="hover:bg-[#18181B]/50 transition-colors">
                            <td class="py-3.5 font-mono font-semibold text-[#F5D77F]">
                                #{{ $res->reservation_code }}
                            </td>
                            <td class="py-3.5">
                                <span class="font-medium text-white block">{{ $res->customer->name }}</span>
                                <span class="text-[11px] text-zinc-500">{{ $res->customer->phone_number }}</span>
                            </td>
                            <td class="py-3.5">
                                <span class="block">{{ \Carbon\Carbon::parse($res->event_date)->translatedFormat('d M Y') }}</span>
                                <span class="text-[10px] text-[#A1A1AA]">{{ $res->session }}</span>
                            </td>
                            <td class="py-3.5">
                                <span class="text-zinc-300">{{ $res->package?->name ?? 'Custom' }}</span>
                                <span class="block text-[10px] text-zinc-500">{{ $res->estimated_pax }} Pax</span>
                            </td>
                            <td class="py-3.5">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $res->status_style['badge'] }}">
                                    {{ $res->status }}
                                </span>
                            </td>
                            <td class="py-3.5 text-right space-x-2">
                                <a href="{{ route('admin.reservations.show', $res->id) }}" 
                                   class="px-2.5 py-1 rounded bg-[#1A1A1E] border border-zinc-700 hover:border-[#D4AF37] text-white hover:text-[#F5D77F] transition-all">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-zinc-500">
                                Belum ada data reservasi yang tercatat.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right: Upcoming Confirmed Events (4 Cols) -->
        <div class="lg:col-span-4 rounded-3xl bg-[#121214] border border-[#D4AF37]/20 p-6 sm:p-7 shadow-xl">
            <div class="pb-5 mb-5 border-b border-zinc-800">
                <h2 class="font-['Cinzel',serif] text-lg font-bold text-white">Jadwal Acara Terdekat</h2>
                <p class="text-xs text-[#A1A1AA]">Event yang telah terkonfirmasi resmi</p>
            </div>

            <div class="space-y-4">
                @forelse($upcomingEvents as $event)
                <div class="p-4 rounded-xl bg-[#18181B] border border-zinc-800 hover:border-[#D4AF37]/40 transition-colors">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-bold text-[#10B981] bg-[#10B981]/15 px-2 py-0.5 rounded uppercase">
                            {{ $event->session }}
                        </span>
                        <span class="text-xs font-mono text-[#F5D77F]">
                            {{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('d M Y') }}
                        </span>
                    </div>
                    <h3 class="font-semibold text-xs text-white mb-1">
                        {{ $event->customer->name }}
                    </h3>
                    <p class="text-[11px] text-[#A1A1AA] line-clamp-1">
                        {{ $event->package?->name ?? 'Custom Banquet' }} • {{ $event->estimated_pax }} Pax
                    </p>
                    <div class="mt-3 pt-2 border-t border-zinc-800/80 flex items-center justify-between text-[11px]">
                        <span class="text-zinc-500">Kode: #{{ $event->reservation_code }}</span>
                        <a href="{{ route('admin.reservations.show', $event->id) }}" class="text-[#D4AF37] hover:underline">
                            Buka File &rarr;
                        </a>
                    </div>
                </div>
                @empty
                <div class="text-center py-12 text-zinc-600">
                    <i class="fa-solid fa-calendar-xmark text-3xl mb-2"></i>
                    <p class="text-xs">Belum ada acara terkonfirmasi dalam waktu dekat.</p>
                </div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- Restaurant Dine-in (Model B) Overview -->
    <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/25 p-6 sm:p-7 shadow-xl">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-5 mb-5 border-b border-zinc-800 gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-[#2D2307] text-[#F5D77F] flex items-center justify-center text-lg border border-[#D4AF37]/40">
                    <i class="fa-solid fa-utensils"></i>
                </div>
                <div>
                    <h2 class="font-['Cinzel',serif] text-lg font-bold text-white flex items-center gap-2">
                        Restoran &amp; Reservasi Meja Makan
                        <span class="text-[10px] font-sans font-bold px-2 py-0.5 rounded-full bg-[#D4AF37]/20 text-[#F5D77F] border border-[#D4AF37]/30">Model B</span>
                    </h2>
                    <p class="text-xs text-[#A1A1AA]">Monitoring reservasi meja santap &amp; paket dining set restoran hari ini</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <span class="px-3 py-1.5 rounded-xl bg-amber-500/15 border border-amber-500/30 text-amber-400 font-semibold text-xs flex items-center gap-1.5">
                    <i class="fa-regular fa-clock"></i> {{ $tablePendingCount }} Pending
                </span>
                <span class="px-3 py-1.5 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 font-semibold text-xs flex items-center gap-1.5">
                    <i class="fa-solid fa-calendar-day"></i> {{ $tableTodayCount }} Hari Ini
                </span>
                <a href="{{ route('admin.table-reservations.index') }}" class="px-4 py-2 rounded-xl bg-gradient-to-r from-[#D4AF37] to-[#AA7C11] text-[#0A0A0C] font-bold text-xs hover:brightness-110 transition-all shadow-md">
                    Lihat Semua Meja &rarr;
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-[10px] text-zinc-400 uppercase tracking-wider border-b border-zinc-800 font-['Syncopate',sans-serif]">
                        <th class="pb-3">Kode Booking</th>
                        <th class="pb-3">Nama Tamu</th>
                        <th class="pb-3">Tanggal &amp; Waktu</th>
                        <th class="pb-3">Paket Dining</th>
                        <th class="pb-3">Area &amp; Meja</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/60 text-[#D4D4D8]">
                    @forelse($recentTableReservations as $tbl)
                    <tr class="hover:bg-[#18181B]/50 transition-colors">
                        <td class="py-3.5 font-mono font-semibold text-[#F5D77F]">
                            {{ $tbl->reservation_code }}
                        </td>
                        <td class="py-3.5">
                            <span class="font-medium text-white block">{{ $tbl->customer->name }}</span>
                            <span class="text-[11px] text-zinc-500">{{ $tbl->customer->phone_number }}</span>
                        </td>
                        <td class="py-3.5">
                            <span class="block text-white font-medium">{{ $tbl->reservation_date->translatedFormat('d M Y') }}</span>
                            <span class="text-[11px] text-[#A1A1AA]">{{ $tbl->reservation_time }} WIB ({{ $tbl->session }})</span>
                        </td>
                        <td class="py-3.5">
                            <span class="text-zinc-200 font-medium">{{ $tbl->package->name }}</span>
                            <span class="block text-[10px] text-zinc-400">{{ $tbl->pax }} Orang • Rp {{ number_format($tbl->total_price, 0, ',', '.') }}</span>
                        </td>
                        <td class="py-3.5">
                            <span class="text-zinc-300 block font-medium">{{ $tbl->table_area }}</span>
                            @if($tbl->table_number)
                                <span class="inline-block mt-0.5 px-2 py-0.5 rounded bg-zinc-800 border border-zinc-700 font-mono text-[10px] text-[#F5D77F]">{{ $tbl->table_number }}</span>
                            @else
                                <span class="text-[10px] text-amber-400/80 italic">Belum di-assign</span>
                            @endif
                        </td>
                        <td class="py-3.5">
                            <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase {{ $tbl->status_badge }}">
                                {{ $tbl->status }}
                            </span>
                        </td>
                        <td class="py-3.5 text-right space-x-2">
                            <a href="{{ route('admin.table-reservations.show', $tbl->id) }}" 
                               class="px-2.5 py-1 rounded bg-[#1A1A1E] border border-zinc-700 hover:border-[#D4AF37] text-white hover:text-[#F5D77F] transition-all">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-zinc-500">
                            Belum ada pemesanan meja santap restoran yang tercatat.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
