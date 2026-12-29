@extends('layouts.admin')

@section('title', 'Manajemen Reservasi Meja Restoran (Model B)')
@section('header_title', 'Reservasi Meja Restoran (Dine-in)')

@section('admin_content')
<div class="space-y-8" x-data="{ assignModal: false, selectedResId: null, selectedResCode: '', tableNum: '' }">

    <!-- Top Stats Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="p-6 rounded-2xl bg-[#121214] border border-[#D4AF37]/20 shadow-xl flex items-center justify-between">
            <div>
                <span class="text-[10px] uppercase font-bold tracking-wider text-[#A1A1AA] block">Jadwal Hari Ini</span>
                <span class="font-['Cinzel',serif] text-3xl font-bold text-white mt-1 block">{{ $stats['today_count'] }}</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-[#D4AF37]/15 border border-[#D4AF37]/30 text-[#F5D77F] flex items-center justify-center text-xl">
                <i class="fa-solid fa-calendar-day"></i>
            </div>
        </div>

        <div class="p-6 rounded-2xl bg-[#121214] border border-[#D4AF37]/20 shadow-xl flex items-center justify-between">
            <div>
                <span class="text-[10px] uppercase font-bold tracking-wider text-amber-400 block">Menunggu Konfirmasi</span>
                <span class="font-['Cinzel',serif] text-3xl font-bold text-amber-300 mt-1 block">{{ $stats['pending_count'] }}</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center text-xl">
                <i class="fa-solid fa-clock"></i>
            </div>
        </div>

        <div class="p-6 rounded-2xl bg-[#121214] border border-[#D4AF37]/20 shadow-xl flex items-center justify-between">
            <div>
                <span class="text-[10px] uppercase font-bold tracking-wider text-emerald-400 block">Terkonfirmasi (Ready)</span>
                <span class="font-['Cinzel',serif] text-3xl font-bold text-emerald-300 mt-1 block">{{ $stats['confirmed_count'] }}</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 flex items-center justify-center text-xl">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>

        <div class="p-6 rounded-2xl bg-[#121214] border border-[#D4AF37]/20 shadow-xl flex items-center justify-between">
            <div>
                <span class="text-[10px] uppercase font-bold tracking-wider text-blue-400 block">Tamu Sedang Makan</span>
                <span class="font-['Cinzel',serif] text-3xl font-bold text-blue-300 mt-1 block">{{ $stats['seated_count'] }}</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-500/15 border border-blue-500/30 text-blue-400 flex items-center justify-center text-xl">
                <i class="fa-solid fa-utensils"></i>
            </div>
        </div>
    </div>

    <!-- Filter & Search Controls -->
    <div class="p-6 rounded-3xl bg-[#121214] border border-[#D4AF37]/20 shadow-xl space-y-4">
        <form method="GET" action="{{ route('admin.table-reservations.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
            
            <!-- Date Filter Quick Tabs -->
            <div class="sm:col-span-4">
                <label class="block text-[10px] uppercase tracking-wider text-[#A1A1AA] font-bold mb-1.5">Filter Tanggal Kunjungan</label>
                <div class="flex items-center gap-1.5 bg-[#0B0B0C] p-1 rounded-xl border border-zinc-800">
                    <a href="{{ route('admin.table-reservations.index', array_merge(request()->query(), ['date' => 'today'])) }}" 
                       class="flex-1 py-1.5 text-center rounded-lg text-xs font-semibold transition-all {{ $dateFilter === 'today' ? 'bg-[#D4AF37] text-black' : 'text-zinc-400 hover:text-white' }}">
                        Hari Ini
                    </a>
                    <a href="{{ route('admin.table-reservations.index', array_merge(request()->query(), ['date' => 'tomorrow'])) }}" 
                       class="flex-1 py-1.5 text-center rounded-lg text-xs font-semibold transition-all {{ $dateFilter === 'tomorrow' ? 'bg-[#D4AF37] text-black' : 'text-zinc-400 hover:text-white' }}">
                        Besok
                    </a>
                    <a href="{{ route('admin.table-reservations.index', array_merge(request()->query(), ['date' => 'all'])) }}" 
                       class="flex-1 py-1.5 text-center rounded-lg text-xs font-semibold transition-all {{ $dateFilter === 'all' || empty($dateFilter) ? 'bg-[#D4AF37] text-black' : 'text-zinc-400 hover:text-white' }}">
                        Semua
                    </a>
                </div>
            </div>

            <!-- Status Filter -->
            <div class="sm:col-span-3">
                <label class="block text-[10px] uppercase tracking-wider text-[#A1A1AA] font-bold mb-1.5">Status Reservasi</label>
                <select name="status" onchange="this.form.submit()" 
                        class="w-full px-4 py-2.5 rounded-xl bg-[#0B0B0C] border border-zinc-800 text-white text-xs focus:border-[#D4AF37] outline-none">
                    <option value="">Semua Status</option>
                    <option value="PENDING" {{ $status === 'PENDING' ? 'selected' : '' }}>PENDING (Menunggu)</option>
                    <option value="CONFIRMED" {{ $status === 'CONFIRMED' ? 'selected' : '' }}>CONFIRMED (Siap/Terkonfirmasi)</option>
                    <option value="SEATED" {{ $status === 'SEATED' ? 'selected' : '' }}>SEATED (Sedang Makan)</option>
                    <option value="COMPLETED" {{ $status === 'COMPLETED' ? 'selected' : '' }}>COMPLETED (Selesai)</option>
                    <option value="CANCELLED" {{ $status === 'CANCELLED' ? 'selected' : '' }}>CANCELLED (Batal)</option>
                </select>
            </div>

            <!-- Keyword Search -->
            <div class="sm:col-span-4">
                <label class="block text-[10px] uppercase tracking-wider text-[#A1A1AA] font-bold mb-1.5">Cari Kode / Tamu / Meja</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Contoh: TBL-2610, Budi, atau Table W-01"
                           class="w-full pl-9 pr-4 py-2.5 rounded-xl bg-[#0B0B0C] border border-zinc-800 text-white text-xs placeholder-zinc-500 focus:border-[#D4AF37] outline-none">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-xs text-zinc-500"></i>
                </div>
            </div>

            <div class="sm:col-span-1">
                <button type="submit" class="w-full py-2.5 rounded-xl bg-zinc-800 hover:bg-[#D4AF37] hover:text-black text-xs font-bold text-white transition-all">
                    Cari
                </button>
            </div>

        </form>
    </div>

    <!-- Table Reservations List -->
    <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/20 shadow-2xl overflow-hidden">
        <div class="p-6 border-b border-zinc-800 flex items-center justify-between">
            <h3 class="font-['Cinzel',serif] text-lg font-bold text-white">
                Daftar Reservasi Meja Restoran
            </h3>
            <span class="text-xs text-[#A1A1AA]">
                Total: <strong class="text-white">{{ $reservations->total() }}</strong> reservasi ditemukan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-[#D4D4D8]">
                <thead>
                    <tr class="bg-[#0B0B0C] text-[10px] uppercase tracking-wider text-zinc-400 border-b border-zinc-800">
                        <th class="py-3.5 px-6">Kode Booking</th>
                        <th class="py-3.5 px-6">Tamu &amp; Kontak</th>
                        <th class="py-3.5 px-6">Paket Dining</th>
                        <th class="py-3.5 px-6">Jadwal &amp; Pax</th>
                        <th class="py-3.5 px-6">Area &amp; Meja Fisik</th>
                        <th class="py-3.5 px-6">Status Operasional</th>
                        <th class="py-3.5 px-6 text-right">Aksi &amp; Reminder</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800">
                    @forelse($reservations as $res)
                    <tr class="hover:bg-zinc-900/40 transition-colors">
                        <!-- Kode Booking -->
                        <td class="py-4 px-6 font-mono font-bold text-[#F5D77F]">
                            #{{ $res->reservation_code }}
                        </td>

                        <!-- Customer Info -->
                        <td class="py-4 px-6">
                            <span class="font-bold text-white block">{{ $res->customer->name }}</span>
                            <div class="flex items-center gap-2 mt-1">
                                <a href="https://wa.me/{{ $res->customer->whatsapp_number }}" target="_blank" 
                                   class="text-[11px] text-[#25D366] hover:underline flex items-center gap-1">
                                    <i class="fa-brands fa-whatsapp"></i>
                                    <span>{{ $res->customer->phone_number }}</span>
                                </a>
                            </div>
                        </td>

                        <!-- Paket Dining -->
                        <td class="py-4 px-6">
                            <span class="font-semibold text-white block">{{ $res->package?->name ?? 'Custom Dining' }}</span>
                            <span class="text-[11px] font-mono text-[#D4AF37]">Rp {{ number_format($res->total_price, 0, ',', '.') }}</span>
                        </td>

                        <!-- Jadwal & Pax -->
                        <td class="py-4 px-6">
                            <span class="text-white block font-medium">
                                <i class="fa-regular fa-calendar text-[#D4AF37] mr-1"></i>
                                {{ \Carbon\Carbon::parse($res->reservation_date)->translatedFormat('d M Y') }}
                            </span>
                            <span class="text-zinc-400 text-[11px] block mt-0.5">
                                <i class="fa-regular fa-clock mr-1 text-[#F5D77F]"></i> Pukul {{ $res->reservation_time }} WIB • <strong>{{ $res->pax }} Pax</strong>
                            </span>
                        </td>

                        <!-- Area & Meja Fisik -->
                        <td class="py-4 px-6">
                            <span class="text-[11px] text-zinc-300 block">{{ $res->table_area_label }}</span>
                            @if($res->table_number)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-[#D4AF37]/20 border border-[#D4AF37]/40 text-[#F5D77F] font-mono font-bold text-[11px] mt-1">
                                    <i class="fa-solid fa-chair text-[10px]"></i>
                                    {{ $res->table_number }}
                                </span>
                            @else
                                <button type="button" 
                                        @click="assignModal = true; selectedResId = {{ $res->id }}; selectedResCode = '{{ $res->reservation_code }}'; tableNum = ''"
                                        class="mt-1 text-[10px] text-amber-400 hover:text-amber-300 underline flex items-center gap-1">
                                    <i class="fa-solid fa-plus text-[9px]"></i> Alokasikan Meja
                                </button>
                            @endif
                        </td>

                        <!-- Status Dropdown / Badge -->
                        <td class="py-4 px-6">
                            <form action="{{ route('admin.table-reservations.update-status', $res->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <select name="status" onchange="this.form.submit()" 
                                        class="px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase cursor-pointer outline-none transition-all {{ $res->status_style['badge'] }}">
                                    <option value="PENDING" {{ $res->status === 'PENDING' ? 'selected' : '' }}>PENDING</option>
                                    <option value="CONFIRMED" {{ $res->status === 'CONFIRMED' ? 'selected' : '' }}>CONFIRMED</option>
                                    <option value="SEATED" {{ $res->status === 'SEATED' ? 'selected' : '' }}>SEATED</option>
                                    <option value="COMPLETED" {{ $res->status === 'COMPLETED' ? 'selected' : '' }}>COMPLETED</option>
                                    <option value="CANCELLED" {{ $res->status === 'CANCELLED' ? 'selected' : '' }}>CANCELLED</option>
                                </select>
                            </form>
                        </td>

                        <!-- Actions -->
                        <td class="py-4 px-6 text-right space-x-2">
                            <a href="{{ $res->getWhatsappUrl() }}" target="_blank" 
                               class="p-2 rounded-lg bg-[#25D366]/20 text-[#25D366] hover:bg-[#25D366] hover:text-black transition-all inline-block"
                               title="Kirim Pesan WhatsApp Sesuai Status ({{ $res->status }})">
                                <i class="fa-brands fa-whatsapp"></i>
                            </a>

                            <button type="button" 
                                    @click="assignModal = true; selectedResId = {{ $res->id }}; selectedResCode = '{{ $res->reservation_code }}'; tableNum = '{{ $res->table_number ?? '' }}'"
                                    class="p-2 rounded-lg bg-zinc-800 text-zinc-300 hover:bg-[#D4AF37] hover:text-black transition-all inline-block"
                                    title="Atur No. Meja Fisik">
                                <i class="fa-solid fa-chair"></i>
                            </button>

                            <a href="{{ route('admin.table-reservations.show', $res->id) }}" 
                               class="p-2 rounded-lg bg-zinc-800 text-zinc-300 hover:bg-zinc-700 hover:text-white transition-all inline-block"
                               title="Detail Reservasi">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-zinc-500">
                            <i class="fa-solid fa-chair text-3xl mb-3 text-zinc-600 block"></i>
                            Belum ada reservasi meja restoran yang sesuai dengan filter.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reservations->hasPages())
        <div class="p-6 border-t border-zinc-800">
            {{ $reservations->links() }}
        </div>
        @endif
    </div>

    <!-- Modal Assign Table Number -->
    <div x-show="assignModal" x-cloak 
         class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="max-w-md w-full bg-[#121214] border border-[#D4AF37]/40 rounded-3xl p-6 shadow-2xl space-y-5"
             @click.away="assignModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-zinc-800">
                <h4 class="font-['Cinzel',serif] text-base font-bold text-white">
                    Alokasikan Nomor Meja Fisik
                </h4>
                <button type="button" @click="assignModal = false" class="text-zinc-400 hover:text-white">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <p class="text-xs text-[#A1A1AA]">
                Tentukan nomor meja nyata di restoran untuk reservasi <strong class="text-[#F5D77F]" x-text="'#' + selectedResCode"></strong>:
            </p>
            <form :action="'{{ url('admin/table-reservations') }}/' + selectedResId + '/assign-table'" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Nomor / Label Meja *</label>
                    <input type="text" name="table_number" x-model="tableNum" required 
                           placeholder="Contoh: Table W-01, Table M-04, atau VIP Room 1"
                           class="w-full px-4 py-3 rounded-xl bg-[#0B0B0C] border border-zinc-700 text-white text-xs focus:border-[#D4AF37] outline-none">
                </div>
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="assignModal = false" class="px-4 py-2.5 rounded-xl bg-zinc-800 text-xs font-bold text-zinc-400 hover:text-white">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#F5D77F] to-[#D4AF37] text-black font-bold text-xs uppercase tracking-wider">
                        Simpan Nomor Meja
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
