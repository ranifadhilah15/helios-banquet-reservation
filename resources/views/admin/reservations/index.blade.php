@extends('layouts.admin')

@section('title', 'Manajemen Data Reservasi')
@section('header_title', 'Kelola Reservasi & Inkuiri Banquet')

@section('admin_content')
<div class="space-y-6">

    <!-- Search & Filter Card -->
    <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/20 p-6 shadow-xl">
        <form action="{{ route('admin.reservations.index') }}" method="GET" class="space-y-4">
            
            <!-- Filter Tabs Status -->
            <div class="flex flex-wrap items-center gap-2 pb-4 border-b border-zinc-800">
                <a href="{{ route('admin.reservations.index', request()->except('status', 'page')) }}" 
                   class="px-4 py-2 rounded-xl text-xs font-semibold uppercase tracking-wider transition-all {{ empty($status) ? 'bg-[#D4AF37] text-black shadow-md' : 'bg-[#18181B] text-[#A1A1AA] hover:text-white border border-zinc-800' }}">
                    Semua Status
                </a>
                <a href="{{ route('admin.reservations.index', array_merge(request()->except('page'), ['status' => 'PENDING'])) }}" 
                   class="px-4 py-2 rounded-xl text-xs font-semibold uppercase tracking-wider transition-all {{ $status === 'PENDING' ? 'bg-amber-500 text-black shadow-md' : 'bg-[#18181B] text-amber-400 hover:text-amber-300 border border-zinc-800' }}">
                    Pending Hold
                </a>
                <a href="{{ route('admin.reservations.index', array_merge(request()->except('page'), ['status' => 'CONFIRMED'])) }}" 
                   class="px-4 py-2 rounded-xl text-xs font-semibold uppercase tracking-wider transition-all {{ $status === 'CONFIRMED' ? 'bg-emerald-500 text-black shadow-md' : 'bg-[#18181B] text-emerald-400 hover:text-emerald-300 border border-zinc-800' }}">
                    Confirmed Booked
                </a>
                <a href="{{ route('admin.reservations.index', array_merge(request()->except('page'), ['status' => 'CANCELLED'])) }}" 
                   class="px-4 py-2 rounded-xl text-xs font-semibold uppercase tracking-wider transition-all {{ $status === 'CANCELLED' ? 'bg-rose-500 text-white shadow-md' : 'bg-[#18181B] text-rose-400 hover:text-rose-300 border border-zinc-800' }}">
                    Cancelled
                </a>
            </div>

            <!-- Search Inputs Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                <div class="lg:col-span-5">
                    <label class="block text-[11px] font-semibold text-[#A1A1AA] uppercase tracking-wider mb-1.5">Cari Berdasarkan Nama / Kode / No. WA</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-zinc-500">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        </span>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Contoh: HL-2026 atau Siska Amelia..."
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-[#18181B] border border-zinc-700 text-white placeholder-zinc-500 focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] text-xs outline-none">
                    </div>
                </div>

                <div class="lg:col-span-3">
                    <label class="block text-[11px] font-semibold text-[#A1A1AA] uppercase tracking-wider mb-1.5">Dari Tanggal Acara</label>
                    <input type="date" name="date_from" value="{{ $dateFrom }}"
                           class="w-full px-3 py-2.5 rounded-xl bg-[#18181B] border border-zinc-700 text-white focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] text-xs outline-none">
                </div>

                <div class="lg:col-span-3">
                    <label class="block text-[11px] font-semibold text-[#A1A1AA] uppercase tracking-wider mb-1.5">Sampai Tanggal</label>
                    <input type="date" name="date_to" value="{{ $dateTo }}"
                           class="w-full px-3 py-2.5 rounded-xl bg-[#18181B] border border-zinc-700 text-white focus:border-[#D4AF37] focus:ring-1 focus:ring-[#D4AF37] text-xs outline-none">
                </div>

                <div class="lg:col-span-1 flex gap-2">
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-[#F5D77F] to-[#D4AF37] text-black font-bold text-xs uppercase tracking-wider hover:opacity-90 transition-all flex items-center justify-center">
                        <i class="fa-solid fa-filter"></i>
                    </button>
                    @if($search || $status || $dateFrom || $dateTo)
                    <a href="{{ route('admin.reservations.index') }}" class="px-3 py-2.5 rounded-xl bg-zinc-800 text-zinc-400 hover:text-white text-xs flex items-center justify-center" title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Reservations Table Card -->
    <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/20 p-6 shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-[10px] text-zinc-400 uppercase tracking-wider border-b border-zinc-800 font-['Syncopate',sans-serif]">
                        <th class="pb-3.5">Kode</th>
                        <th class="pb-3.5">Kustomer / Pemesan</th>
                        <th class="pb-3.5">Tanggal Acara</th>
                        <th class="pb-3.5">Sesi Waktu</th>
                        <th class="pb-3.5">Paket &amp; Pax</th>
                        <th class="pb-3.5">Est. Total</th>
                        <th class="pb-3.5">Tipe</th>
                        <th class="pb-3.5">Status</th>
                        <th class="pb-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/60 text-[#D4D4D8]">
                    @forelse($reservations as $res)
                    <tr class="hover:bg-[#18181B]/50 transition-colors">
                        <td class="py-4 font-mono font-bold text-[#F5D77F]">
                            #{{ $res->reservation_code }}
                        </td>
                        <td class="py-4">
                            <span class="font-semibold text-white block">{{ $res->customer->name }}</span>
                            <a href="{{ $res->getWhatsappUrl() }}" target="_blank" class="text-[11px] text-zinc-400 hover:text-emerald-400 flex items-center gap-1 mt-0.5 transition-colors" title="Kirim Pesan WhatsApp Sesuai Status ({{ $res->status }})">
                                <i class="fa-brands fa-whatsapp text-emerald-400"></i> {{ $res->customer->phone_number }}
                            </a>
                        </td>
                        <td class="py-4">
                            <span class="font-medium text-white block">{{ \Carbon\Carbon::parse($res->event_date)->translatedFormat('d M Y') }}</span>
                            <span class="text-[10px] text-zinc-500">{{ \Carbon\Carbon::parse($res->event_date)->translatedFormat('l') }}</span>
                        </td>
                        <td class="py-4">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-zinc-800 text-zinc-300">
                                {{ $res->session }}
                            </span>
                        </td>
                        <td class="py-4">
                            <span class="text-white block font-medium">{{ $res->package?->name ?? 'Custom Package' }}</span>
                            <span class="text-[10px] text-[#A1A1AA]">{{ $res->estimated_pax }} Pax</span>
                        </td>
                        <td class="py-4 font-mono font-semibold text-[#F5D77F]">
                            Rp {{ number_format($res->total_amount, 0, ',', '.') }}
                        </td>
                        <td class="py-4">
                            @if($res->reservation_type === 'LOCK_DATE')
                            <span class="text-[10px] px-2 py-0.5 rounded font-bold uppercase bg-amber-500/20 text-amber-400 border border-amber-500/30">
                                Lock Date
                            </span>
                            @else
                            <span class="text-[10px] px-2 py-0.5 rounded font-bold uppercase bg-blue-500/20 text-blue-400 border border-blue-500/30">
                                Konsultasi
                            </span>
                            @endif
                        </td>
                        <td class="py-4">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $res->status_style['badge'] }}">
                                {{ $res->status }}
                            </span>
                        </td>
                        <td class="py-4 text-right">
                            <a href="{{ route('admin.reservations.show', $res->id) }}" 
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-gradient-to-r from-[#F5D77F]/90 to-[#D4AF37]/90 text-black font-bold text-xs hover:shadow-[0_0_12px_rgba(212,175,55,0.4)] transition-all">
                                <i class="fa-solid fa-eye text-[11px]"></i>
                                Kelola
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="py-12 text-center text-zinc-500">
                            <i class="fa-solid fa-folder-open text-3xl mb-3 block"></i>
                            Tidak ada data reservasi yang sesuai dengan kriteria filter.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 pt-4 border-t border-zinc-800">
            {{ $reservations->links() }}
        </div>
    </div>

</div>
@endsection
