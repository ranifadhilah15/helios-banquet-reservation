@extends('layouts.admin')

@section('title', 'Detail Reservasi Meja #' . $reservation->reservation_code)
@section('header_title', 'Detail Reservasi Meja #' . $reservation->reservation_code)

@section('admin_content')
<div class="space-y-8 w-full" x-data="{ 
    selectedStatus: '{{ $reservation->status }}', 
    waData: @js($reservation->status_whatsapp_data) 
}">

    @if(session('whatsapp_notify_url'))
    <!-- Direct WhatsApp Notification Alert after Status Change -->
    <div class="p-5 rounded-3xl bg-emerald-500/15 border border-emerald-500/40 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-2xl animate-fade-in">
        <div class="flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-2xl bg-[#25D366]/20 border border-[#25D366]/40 flex items-center justify-center text-[#25D366] text-xl shrink-0">
                <i class="fa-brands fa-whatsapp"></i>
            </div>
            <div>
                <span class="text-xs font-bold text-white block">Status reservasi meja berhasil diubah ke {{ session('whatsapp_notify_status') }}!</span>
                <span class="text-[11px] text-zinc-300">Format draf pesan WhatsApp resmi untuk status ini telah siap dikirimkan ke kustomer.</span>
            </div>
        </div>
        <a href="{{ session('whatsapp_notify_url') }}" target="_blank" class="px-5 py-2.5 rounded-xl bg-[#25D366] hover:bg-[#20bd5a] text-white font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-2 shadow-lg hover:shadow-[0_0_20px_rgba(37,211,102,0.5)] transition-all shrink-0">
            <i class="fa-brands fa-whatsapp text-base"></i>
            <span>Buka WhatsApp &amp; Kirim Pesan</span>
        </a>
    </div>
    @endif

    <!-- Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-5 rounded-2xl bg-[#121214] border border-[#D4AF37]/25 shadow-xl">
        <a href="{{ route('admin.table-reservations.index') }}" class="text-xs text-zinc-400 hover:text-white flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Daftar Reservasi Meja</span>
        </a>

        <div class="flex flex-wrap items-center gap-3">
            <form action="{{ route('admin.table-reservations.update-status', $reservation->id) }}" method="POST" class="flex items-center gap-2">
                @csrf
                @method('PUT')
                <select name="status" x-model="selectedStatus" class="px-3 py-2 rounded-xl bg-[#0B0B0C] border border-zinc-700 text-xs text-white focus:border-[#D4AF37] outline-none">
                    <option value="PENDING" {{ $reservation->status === 'PENDING' ? 'selected' : '' }}>PENDING</option>
                    <option value="CONFIRMED" {{ $reservation->status === 'CONFIRMED' ? 'selected' : '' }}>CONFIRMED</option>
                    <option value="SEATED" {{ $reservation->status === 'SEATED' ? 'selected' : '' }}>SEATED</option>
                    <option value="COMPLETED" {{ $reservation->status === 'COMPLETED' ? 'selected' : '' }}>COMPLETED</option>
                    <option value="CANCELLED" {{ $reservation->status === 'CANCELLED' ? 'selected' : '' }}>CANCELLED</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-gradient-to-r from-[#F5D77F] to-[#D4AF37] text-black font-bold text-xs uppercase tracking-wider hover:opacity-95 transition-all">
                    Ubah Status
                </button>
            </form>

            <form action="{{ route('admin.table-reservations.destroy', $reservation->id) }}" method="POST" 
                  onsubmit="return confirm('Hapus permanen data reservasi meja ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="p-2.5 rounded-xl bg-rose-500/20 text-rose-400 hover:bg-rose-500 hover:text-white transition-colors" title="Hapus Reservasi">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Main Dossier Card -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start w-full">
        
        <!-- Left: Customer & Table Details -->
        <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/25 p-7 shadow-2xl space-y-6">
            <div class="border-b border-zinc-800 pb-4">
                <span class="text-[10px] font-bold tracking-[0.3em] text-[#D4AF37] uppercase block mb-1">DATA TAMU</span>
                <h3 class="font-['Cinzel',serif] text-xl font-bold text-white">{{ $reservation->customer->name }}</h3>
                <div class="flex items-center gap-2 mt-2">
                    <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase {{ $reservation->status_style['badge'] }}">
                        {{ $reservation->status }}
                    </span>
                    @if($reservation->table_number)
                    <span class="px-2.5 py-1 rounded-md bg-[#D4AF37]/20 text-[#F5D77F] font-mono font-bold text-[10px]">
                        {{ $reservation->table_number }}
                    </span>
                    @endif
                </div>
            </div>

            <div class="space-y-3.5 text-xs">
                <div class="flex justify-between items-center text-[#A1A1AA]">
                    <span>Nomor WhatsApp:</span>
                    <a href="https://wa.me/{{ $reservation->customer->whatsapp_number }}" target="_blank" class="font-semibold text-[#25D366] hover:underline flex items-center gap-1">
                        <i class="fa-brands fa-whatsapp"></i> {{ $reservation->customer->phone_number }}
                    </a>
                </div>
                <div class="flex justify-between items-center text-[#A1A1AA]">
                    <span>Alamat Email:</span>
                    <span class="font-semibold text-white">{{ $reservation->customer->email }}</span>
                </div>
                <div class="flex justify-between items-center text-[#A1A1AA]">
                    <span>Tanggal Kunjungan:</span>
                    <span class="font-semibold text-white">{{ \Carbon\Carbon::parse($reservation->reservation_date)->translatedFormat('l, d F Y') }}</span>
                </div>
                <div class="flex justify-between items-center text-[#A1A1AA]">
                    <span>Jam Kedatangan:</span>
                    <span class="font-bold text-[#F5D77F]">{{ $reservation->reservation_time }} WIB</span>
                </div>
                <div class="flex justify-between items-center text-[#A1A1AA]">
                    <span>Jumlah Tamu:</span>
                    <span class="font-semibold text-white">{{ $reservation->pax }} Orang (Pax)</span>
                </div>
                <div class="flex justify-between items-center text-[#A1A1AA]">
                    <span>Preferensi Area Meja:</span>
                    <span class="font-semibold text-white">{{ $reservation->table_area_label }}</span>
                </div>
            </div>

            <!-- Table Number Assign Form -->
            <div class="p-4 rounded-2xl bg-[#0B0B0C] border border-zinc-800 space-y-3">
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#D4AF37] block">Tetapkan Nomor Meja Fisik</span>
                <form action="{{ route('admin.table-reservations.assign-table', $reservation->id) }}" method="POST" class="flex gap-2">
                    @csrf
                    @method('PUT')
                    <input type="text" name="table_number" value="{{ $reservation->table_number }}" required 
                           placeholder="Contoh: Table W-01"
                           class="flex-1 px-3 py-2 rounded-xl bg-[#18181B] border border-zinc-700 text-white text-xs outline-none focus:border-[#D4AF37]">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#D4AF37] text-black font-bold text-xs">
                        Simpan
                    </button>
                </form>
            </div>

            @if($reservation->special_requests)
            <div class="p-4 rounded-2xl bg-[#18181B] border border-zinc-800">
                <span class="text-[10px] font-bold uppercase tracking-wider text-amber-400 block mb-1">
                    <i class="fa-solid fa-note-sticky mr-1"></i> Catatan Khusus / Permintaan Tamu:
                </span>
                <p class="text-xs text-zinc-300 leading-relaxed italic">
                    "{{ $reservation->special_requests }}"
                </p>
            </div>
            @endif
        </div>

        <!-- Right: Package Inclusions -->
        <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/25 p-7 shadow-2xl space-y-6">
            <div class="border-b border-zinc-800 pb-4">
                <span class="text-[10px] font-bold tracking-[0.3em] text-[#D4AF37] uppercase block mb-1">PAKET DINING (MODEL B)</span>
                <h3 class="font-['Cinzel',serif] text-xl font-bold text-[#F5D77F]">{{ $reservation->package?->name ?? 'Custom Package' }}</h3>
                <span class="text-xs font-mono font-bold text-white block mt-1">
                    Total Investasi: Rp {{ number_format($reservation->total_price, 0, ',', '.') }}
                </span>
            </div>

            @if($reservation->package)
            <div class="space-y-3">
                <p class="text-xs text-[#A1A1AA] leading-relaxed">
                    {{ $reservation->package->description }}
                </p>

                <div class="pt-2 space-y-2">
                    <span class="text-[10px] uppercase font-bold tracking-wider text-zinc-400 block">Hidangan &amp; Layanan Termasuk:</span>
                    <div class="space-y-2 bg-[#0B0B0C] p-4 rounded-2xl border border-zinc-800">
                        @foreach($reservation->package->menu_inclusions ?? [] as $inc)
                        <div class="flex items-start gap-2 text-xs text-zinc-300">
                            <i class="fa-solid fa-check text-[#D4AF37] text-xs mt-0.5 shrink-0"></i>
                            <span>{{ $inc }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Direct Contact WhatsApp (Dynamic by Status) -->
            <div class="pt-4 border-t border-zinc-800 space-y-3.5">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-zinc-400">Pemberitahuan WhatsApp Tamu:</span>
                    <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase" 
                          :class="{
                              'bg-amber-500/20 text-amber-300 border border-amber-500/30': selectedStatus === 'PENDING',
                              'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30': selectedStatus === 'CONFIRMED',
                              'bg-blue-500/20 text-blue-400 border border-blue-500/30': selectedStatus === 'SEATED',
                              'bg-zinc-800 text-zinc-300 border border-zinc-700': selectedStatus === 'COMPLETED',
                              'bg-rose-500/20 text-rose-400 border border-rose-500/30': selectedStatus === 'CANCELLED'
                          }"
                          x-text="'Format Status: ' + selectedStatus">
                    </span>
                </div>

                <!-- Primary Action: WhatsApp Button tied to selectedStatus -->
                <a :href="waData[selectedStatus]?.url || '{{ $reservation->getWhatsappUrl() }}'" target="_blank" 
                   class="w-full py-3.5 rounded-2xl bg-[#25D366] hover:bg-[#20bd5a] text-white font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-2 shadow-lg hover:shadow-[0_4px_20px_rgba(37,211,102,0.4)] transition-all group">
                    <i class="fa-brands fa-whatsapp text-lg group-hover:scale-110 transition-transform"></i>
                    <span x-text="waData[selectedStatus]?.label || 'Kirim Pesan WhatsApp ke Tamu'"></span>
                </a>

                <!-- Message Preview Box -->
                <div class="p-3.5 rounded-2xl bg-[#0B0B0C] border border-zinc-800 space-y-2">
                    <div class="flex items-center justify-between text-[11px] text-zinc-400">
                        <span class="font-semibold text-zinc-300 flex items-center gap-1.5">
                            <i class="fa-solid fa-message text-[#D4AF37]"></i>
                            Pratinjau Draf Pesan (<span class="text-white font-mono" x-text="selectedStatus"></span>):
                        </span>
                        <span class="text-[10px] text-zinc-500">Otomatis terisi data reservasi</span>
                    </div>
                    <p class="text-[11px] text-zinc-400 font-mono whitespace-pre-line bg-[#141417] p-3 rounded-xl border border-zinc-800 leading-relaxed max-h-40 overflow-y-auto" 
                       x-text="waData[selectedStatus]?.message"></p>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
