@extends('layouts.admin')

@section('title', 'Detail Reservasi #' . $reservation->reservation_code)
@section('header_title', 'Rincian Berkas Reservasi #' . $reservation->reservation_code)

@section('admin_content')
<div class="space-y-8" x-data="{ 
    selectedStatus: '{{ $reservation->status }}',
    waData: @js($reservation->status_whatsapp_data),
    addPaymentModal: false, 
    uploadProofModal: false, 
    selectedPaymentId: null, 
    selectedPaymentTitle: '', 
    previewModal: false, 
    previewUrl: '', 
    previewTitle: '', 
    newProofPreview: null,
    uploadExistingPreview: null 
}">

    @if(session('whatsapp_notify_url'))
    <!-- Direct WhatsApp Notification Alert after Status Change -->
    <div class="p-5 rounded-3xl bg-emerald-500/15 border border-emerald-500/40 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-2xl animate-fade-in">
        <div class="flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-2xl bg-[#25D366]/20 border border-[#25D366]/40 flex items-center justify-center text-[#25D366] text-xl shrink-0">
                <i class="fa-brands fa-whatsapp"></i>
            </div>
            <div>
                <span class="text-xs font-bold text-white block">Status reservasi hall berhasil diubah ke {{ session('whatsapp_notify_status') }}!</span>
                <span class="text-[11px] text-zinc-300">Format draf pesan WhatsApp resmi untuk status ini telah siap dikirimkan ke kustomer.</span>
            </div>
        </div>
        <a href="{{ session('whatsapp_notify_url') }}" target="_blank" class="px-5 py-2.5 rounded-xl bg-[#25D366] hover:bg-[#20bd5a] text-white font-bold text-xs uppercase tracking-wider flex items-center justify-center gap-2 shadow-lg hover:shadow-[0_0_20px_rgba(37,211,102,0.5)] transition-all shrink-0">
            <i class="fa-brands fa-whatsapp text-base"></i>
            <span>Buka WhatsApp &amp; Kirim Pesan</span>
        </a>
    </div>
    @endif

    <!-- Top Navigation & Action Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-zinc-800">
        <a href="{{ route('admin.reservations.index') }}" class="inline-flex items-center gap-2 text-xs text-[#A1A1AA] hover:text-white transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Daftar Reservasi
        </a>

        <!-- Direct Customer WhatsApp Action (Dynamic by Status) -->
        <div class="flex items-center gap-3">
            <a :href="waData[selectedStatus]?.url || '{{ $reservation->getWhatsappUrl() }}'" 
               target="_blank"
               class="px-4 py-2 rounded-xl bg-[#25D366] hover:bg-[#20bd5a] text-white font-bold text-xs uppercase tracking-wider flex items-center gap-2 shadow-md hover:shadow-[0_0_15px_rgba(37,211,102,0.4)] transition-all">
                <i class="fa-brands fa-whatsapp text-sm"></i>
                <span x-text="waData[selectedStatus]?.label || 'Chat Kustomer di WhatsApp'"></span>
            </a>
        </div>
    </div>

    <!-- Status Management Banner -->
    <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/30 p-6 sm:p-8 shadow-2xl flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <span class="font-mono text-xl sm:text-2xl font-bold text-[#F5D77F]">
                    #{{ $reservation->reservation_code }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $reservation->status_style['badge'] }}">
                    {{ $reservation->status }}
                </span>
            </div>
            <p class="text-xs text-[#A1A1AA]">
                Dibuat pada {{ $reservation->created_at->translatedFormat('d F Y - H:i') }} WIB • Tipe: 
                <strong class="text-white">{{ $reservation->reservation_type === 'LOCK_DATE' ? 'Lock Tanggal (Hold 24 Jam)' : 'Tanya & Konsultasi' }}</strong>
            </p>

            @if($reservation->status === 'CANCELLED')
                <div class="mt-3 p-3 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-300 text-xs flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-info text-rose-400 mt-0.5"></i>
                    <span>
                        Status reservasi ini saat ini <strong>Dibatalkan (CANCELLED)</strong>. Jika kustomer baru mengirimkan bukti transfer DP belakangan dan slot tanggal masih kosong di kalender, Anda dapat memulihkan reservasi menjadi resmi terkonfirmasi dengan memilih status <strong>CONFIRMED</strong> pada menu sebelah kanan.
                    </span>
                </div>
            @endif
        </div>

        <!-- Update Status Form (Atomic Calendar Sync) -->
        <form action="{{ route('admin.reservations.update-status', $reservation->id) }}" method="POST" 
              onsubmit="return confirm('Apakah Anda yakin ingin memperbarui status reservasi ini? Sistem akan secara otomatis mensinkronkan ketersediaan jadwal pada kalender publik.')"
              class="flex flex-wrap items-center gap-3">
            @csrf
            @method('PUT')

            <label class="text-xs font-semibold text-zinc-400 uppercase tracking-wider">Ubah Status:</label>
            <select name="status" x-model="selectedStatus" class="px-4 py-2.5 rounded-xl bg-[#18181B] border border-zinc-700 text-xs text-white focus:border-[#D4AF37] outline-none">
                <option value="PENDING" {{ $reservation->status === 'PENDING' ? 'selected' : '' }}>PENDING (Hold)</option>
                <option value="CONFIRMED" {{ $reservation->status === 'CONFIRMED' ? 'selected' : '' }}>CONFIRMED (Terkunci BOOKED)</option>
                <option value="CANCELLED" {{ $reservation->status === 'CANCELLED' ? 'selected' : '' }}>CANCELLED (Bebaskan Slot)</option>
            </select>

            <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#F5D77F] to-[#D4AF37] text-black font-bold text-xs uppercase tracking-wider hover:shadow-[0_0_15px_rgba(212,175,55,0.4)] transition-all">
                Simpan Perubahan
            </button>
            <a :href="waData[selectedStatus]?.url || '{{ $reservation->getWhatsappUrl() }}'" 
               target="_blank"
               class="px-4 py-2.5 rounded-xl bg-[#25D366]/20 border border-[#25D366]/40 text-[#25D366] hover:bg-[#25D366] hover:text-white text-xs font-semibold uppercase tracking-wider flex items-center gap-2 transition-all"
               :title="'Kirim Pesan WhatsApp sesuai format status ' + selectedStatus">
                <i class="fa-brands fa-whatsapp text-sm"></i>
                <span>Kirim WA (<strong x-text="selectedStatus"></strong>)</span>
            </a>
            <a href="{{ route('payment.simulate', $reservation->id) }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-zinc-800 hover:bg-[#D4AF37] hover:text-black text-xs font-semibold uppercase tracking-wider text-[#F5D77F] transition-all flex items-center gap-2 border border-[#D4AF37]/30" title="Buka Instruksi Transfer Bank DP">
                <i class="fa-solid fa-building-columns"></i>
                Instruksi Transfer DP
            </a>
        </form>
    </div>

    <!-- Main Grid: Reservation Dossier -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left: Customer & Event Specifications (8 Cols) -->
        <div class="lg:col-span-8 space-y-8">
            
            <!-- Customer Information Card -->
            <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/20 p-6 sm:p-7 shadow-xl">
                <h3 class="font-['Cinzel',serif] text-base font-bold text-[#F5D77F] uppercase tracking-wider mb-4 pb-3 border-b border-zinc-800">
                    <i class="fa-solid fa-user-tie mr-2 text-[#D4AF37]"></i>
                    Informasi Kontak Pemesan
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-[#A1A1AA] uppercase block text-[10px] tracking-wider mb-1">Nama Lengkap:</span>
                        <span class="font-semibold text-white text-sm">{{ $reservation->customer->name }}</span>
                    </div>
                    <div>
                        <span class="text-[#A1A1AA] uppercase block text-[10px] tracking-wider mb-1">Nomor WhatsApp:</span>
                        <a href="https://wa.me/{{ $reservation->customer->whatsapp_number }}" target="_blank" class="font-mono text-emerald-400 font-semibold text-sm hover:underline flex items-center gap-1.5">
                            <i class="fa-brands fa-whatsapp"></i> {{ $reservation->customer->phone_number }}
                        </a>
                    </div>
                    <div>
                        <span class="text-[#A1A1AA] uppercase block text-[10px] tracking-wider mb-1">Alamat Email:</span>
                        <span class="text-zinc-300 font-mono">{{ $reservation->customer->email }}</span>
                    </div>
                    <div>
                        <span class="text-[#A1A1AA] uppercase block text-[10px] tracking-wider mb-1">Alamat / Instansi:</span>
                        <span class="text-zinc-300">{{ $reservation->customer->address ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- Event Details Card -->
            <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/20 p-6 sm:p-7 shadow-xl">
                <h3 class="font-['Cinzel',serif] text-base font-bold text-[#F5D77F] uppercase tracking-wider mb-4 pb-3 border-b border-zinc-800">
                    <i class="fa-solid fa-calendar-days mr-2 text-[#D4AF37]"></i>
                    Rincian Acara &amp; Kebutuhan Fasilitas
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs mb-6">
                    <div>
                        <span class="text-[#A1A1AA] uppercase block text-[10px] tracking-wider mb-1">Tanggal Acara:</span>
                        <span class="font-bold text-white text-sm block">{{ \Carbon\Carbon::parse($reservation->event_date)->translatedFormat('l, d F Y') }}</span>
                    </div>
                    <div>
                        <span class="text-[#A1A1AA] uppercase block text-[10px] tracking-wider mb-1">Sesi Waktu:</span>
                        <span class="font-bold text-white text-sm block">{{ $reservation->session_label }}</span>
                    </div>
                    <div>
                        <span class="text-[#A1A1AA] uppercase block text-[10px] tracking-wider mb-1">Pilihan Paket:</span>
                        <span class="font-semibold text-[#D4AF37] text-sm block">{{ $reservation->package?->name ?? 'Custom Package' }}</span>
                    </div>
                    <div>
                        <span class="text-[#A1A1AA] uppercase block text-[10px] tracking-wider mb-1">Estimasi Tamu:</span>
                        <span class="font-bold text-white text-sm block">{{ number_format($reservation->estimated_pax, 0, ',', '.') }} Pax</span>
                    </div>
                </div>

                <!-- Special Requests -->
                @if($reservation->special_requests)
                <div class="p-4 rounded-xl bg-[#18181B] border border-zinc-800">
                    <span class="text-[10px] font-bold text-[#F5D77F] uppercase tracking-wider block mb-1">Catatan Kebutuhan Khusus Tamu:</span>
                    <p class="text-xs text-zinc-300 leading-relaxed italic">
                        "{{ $reservation->special_requests }}"
                    </p>
                </div>
                @endif
            </div>

            <!-- Payment & Down Payment (DP) Management (F-10) -->
            <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/20 p-6 sm:p-7 shadow-xl">
                <div class="flex items-center justify-between pb-4 mb-4 border-b border-zinc-800">
                    <div>
                        <h3 class="font-['Cinzel',serif] text-base font-bold text-[#F5D77F] uppercase tracking-wider">
                            <i class="fa-solid fa-receipt mr-2 text-[#D4AF37]"></i>
                            Riwayat Pembayaran Uang Muka (DP) &amp; Pelunasan
                        </h3>
                        <p class="text-xs text-[#A1A1AA]">Verifikasi bukti transfer dan pencatatan transaksi kustomer</p>
                    </div>
                    <button @click="addPaymentModal = true" class="px-3.5 py-2 rounded-xl bg-[#2D2307] border border-[#D4AF37]/40 text-[#F5D77F] hover:bg-[#D4AF37] hover:text-black text-xs font-bold uppercase tracking-wider transition-all">
                        <i class="fa-solid fa-plus mr-1"></i> Catat Pembayaran
                    </button>
                </div>

                @if($reservation->payments->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="text-[10px] text-zinc-400 uppercase tracking-wider border-b border-zinc-800">
                                <th class="pb-2">Jenis Transaksi</th>
                                <th class="pb-2">Nominal</th>
                                <th class="pb-2">Bukti Transfer</th>
                                <th class="pb-2">Status</th>
                                <th class="pb-2">Verifikator</th>
                                <th class="pb-2 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-800 text-[#D4D4D8]">
                            @foreach($reservation->payments as $payment)
                            <tr>
                                <td class="py-3 font-semibold text-white">
                                    {{ $payment->payment_type === 'DOWN_PAYMENT' ? 'Uang Muka (DP)' : 'Pelunasan Akhir' }}
                                </td>
                                <td class="py-3 font-mono font-bold text-[#F5D77F]">
                                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                </td>
                                <td class="py-3">
                                    @if($payment->proof_url)
                                        @if($payment->is_image_proof)
                                            <div class="flex items-center gap-2.5">
                                                <button type="button" 
                                                        @click="previewModal = true; previewUrl = '{{ $payment->proof_url }}'; previewTitle = 'Bukti Pembayaran: {{ $payment->payment_type === 'DOWN_PAYMENT' ? 'Uang Muka (DP)' : 'Pelunasan' }} - Rp {{ number_format($payment->amount, 0, ',', '.') }}'" 
                                                        class="group relative inline-block shrink-0"
                                                        title="Klik untuk memperbesar foto">
                                                    <img src="{{ $payment->proof_url }}" alt="Bukti Transfer" class="w-10 h-10 object-cover rounded-lg border border-[#D4AF37]/50 shadow hover:scale-105 transition-transform">
                                                    <span class="absolute inset-0 bg-black/40 rounded-lg flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                                        <i class="fa-solid fa-magnifying-glass-plus text-[#F5D77F] text-xs"></i>
                                                    </span>
                                                </button>
                                                <div>
                                                    <button type="button" 
                                                            @click="previewModal = true; previewUrl = '{{ $payment->proof_url }}'; previewTitle = 'Bukti Pembayaran: {{ $payment->payment_type === 'DOWN_PAYMENT' ? 'Uang Muka (DP)' : 'Pelunasan' }} - Rp {{ number_format($payment->amount, 0, ',', '.') }}'"
                                                            class="text-xs text-[#F5D77F] hover:underline font-semibold flex items-center gap-1">
                                                        <i class="fa-solid fa-image text-xs"></i> Lihat Foto
                                                    </button>
                                                    @if($payment->notes)
                                                    <p class="text-[10px] text-zinc-400 mt-0.5 line-clamp-1 italic" title="{{ $payment->notes }}">
                                                        {{ $payment->notes }}
                                                    </p>
                                                    @endif
                                                </div>
                                            </div>
                                        @else
                                            <a href="{{ $payment->proof_url }}" target="_blank" class="text-xs text-blue-400 font-mono hover:underline flex items-center gap-1">
                                                <i class="fa-solid fa-file-arrow-down mr-1"></i> Buka Berkas
                                            </a>
                                            @if($payment->notes)
                                            <p class="text-[10px] text-zinc-400 mt-0.5 italic">{{ $payment->notes }}</p>
                                            @endif
                                        @endif
                                    @elseif($payment->proof_file)
                                        <span class="text-xs text-zinc-300 font-mono flex items-center gap-1">
                                            <i class="fa-solid fa-paperclip text-zinc-500"></i> {{ $payment->proof_file }}
                                        </span>
                                        @if($payment->notes)
                                        <p class="text-[10px] text-zinc-400 mt-0.5 italic">{{ $payment->notes }}</p>
                                        @endif
                                    @else
                                        <span class="text-zinc-500 italic text-[11px]">Belum ada foto</span>
                                        @if($payment->notes)
                                        <p class="text-[10px] text-zinc-400 mt-0.5 italic">{{ $payment->notes }}</p>
                                        @endif
                                    @endif
                                </td>
                                <td class="py-3">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $payment->status_style['badge'] }}">
                                        {{ $payment->status }}
                                    </span>
                                </td>
                                <td class="py-3 text-[11px] text-zinc-400">
                                    {{ $payment->verifiedByUser?->name ?? 'Belum terverifikasi' }}
                                </td>
                                <td class="py-3 text-right space-x-1.5 whitespace-nowrap">
                                    <!-- Button Upload / Ganti Foto Bukti -->
                                    <button type="button" 
                                            @click="uploadProofModal = true; selectedPaymentId = {{ $payment->id }}; selectedPaymentTitle = '{{ $payment->payment_type === 'DOWN_PAYMENT' ? 'Uang Muka (DP)' : 'Pelunasan Akhir' }} - Rp {{ number_format($payment->amount, 0, ',', '.') }}'; uploadExistingPreview = null"
                                            class="px-2.5 py-1 rounded bg-[#2D2307] border border-[#D4AF37]/35 text-[#F5D77F] hover:bg-[#D4AF37] hover:text-black font-semibold text-[10px] uppercase transition-all"
                                            title="{{ $payment->proof_file ? 'Ganti / Perbarui Foto Bukti' : 'Unggah Foto Bukti Transfer' }}">
                                        <i class="fa-solid {{ $payment->proof_file ? 'fa-pen-to-square' : 'fa-camera' }} mr-0.5"></i>
                                        {{ $payment->proof_file ? 'Ganti Foto' : 'Unggah Foto' }}
                                    </button>

                                    @if($payment->status === 'UNVERIFIED')
                                    <form action="{{ route('admin.payments.update-status', $payment->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="VERIFIED">
                                        <button type="submit" class="px-2.5 py-1 rounded bg-emerald-500/20 text-emerald-400 hover:bg-emerald-500 hover:text-black font-semibold text-[10px] uppercase transition-all">
                                            Verifikasi
                                        </button>
                                    </form>
                                    @else
                                    <span class="text-[10px] text-zinc-500 font-mono">OK</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="py-8 text-center text-zinc-500 text-xs">
                    <p>Belum ada catatan transaksi pembayaran untuk reservasi ini.</p>
                </div>
                @endif
            </div>

        </div>

        <!-- Right: Investment & Calendar Synchronization Status (4 Cols) -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Financial Calculation Card -->
            <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/30 p-6 shadow-xl">
                <span class="text-[10px] font-bold tracking-[0.3em] text-[#D4AF37] uppercase block mb-1">FINANCIAL ESTIMATION</span>
                <h3 class="font-['Cinzel',serif] text-lg font-bold text-white mb-4">Investasi Acara</h3>

                <div class="space-y-3 text-xs border-b border-zinc-800 pb-4 mb-4">
                    <div class="flex justify-between">
                        <span class="text-[#A1A1AA]">Harga Paket / Pax:</span>
                        <span class="font-mono text-white">Rp {{ number_format($reservation->package?->price_per_pax ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#A1A1AA]">Estimasi Tamu:</span>
                        <span class="font-mono text-white">{{ $reservation->estimated_pax }} Pax</span>
                    </div>
                    <div class="flex justify-between text-sm font-bold pt-2 border-t border-zinc-800">
                        <span class="text-[#F5D77F]">Perkiraan Total:</span>
                        <span class="font-mono text-[#F5D77F]">Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="space-y-2 text-xs">
                    <div class="flex justify-between text-zinc-400">
                        <span>Total DP Masuk:</span>
                        <span class="font-mono text-emerald-400 font-bold">
                            Rp {{ number_format($reservation->payments->where('status', 'VERIFIED')->sum('amount'), 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Calendar Slot Synchronization Status -->
            <div class="rounded-3xl bg-[#121214] border border-zinc-800 p-6 shadow-xl">
                <span class="text-[10px] font-bold tracking-[0.3em] text-[#A1A1AA] uppercase block mb-1">CALENDAR STATUS</span>
                <h3 class="font-['Cinzel',serif] text-lg font-bold text-white mb-3">Sinkronisasi Jadwal</h3>

                @if($reservation->calendarSchedule)
                <div class="p-4 rounded-xl bg-[#18181B] border border-zinc-800 space-y-2 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-[#A1A1AA]">Status Slot:</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-zinc-800 text-[#F5D77F]">
                            {{ $reservation->calendarSchedule->status }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[#A1A1AA]">Tanggal:</span>
                        <span class="font-mono text-white">{{ $reservation->calendarSchedule->schedule_date->format('Y-m-d') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[#A1A1AA]">Sesi:</span>
                        <span class="text-white">{{ $reservation->calendarSchedule->session }}</span>
                    </div>
                    @if($reservation->calendarSchedule->blocked_reason)
                    <div class="pt-2 border-t border-zinc-800 text-[11px] text-zinc-400">
                        <strong>Catatan Slot:</strong> {{ $reservation->calendarSchedule->blocked_reason }}
                    </div>
                    @endif
                </div>
                @else
                <div class="p-4 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-300 text-xs">
                    <i class="fa-solid fa-triangle-exclamation mr-1"></i> Slot kalender belum terhubung secara otomatis.
                </div>
                @endif
            </div>

        </div>

    </div>

    <!-- Modal Record Payment (with Photo Proof Upload) -->
    <div x-show="addPaymentModal" x-cloak class="fixed inset-0 z-50 bg-black/85 backdrop-blur-md flex items-center justify-center p-4">
        <div class="max-w-md w-full rounded-3xl bg-[#121214] border border-[#D4AF37]/40 p-6 space-y-5 shadow-2xl max-h-[90vh] overflow-y-auto" @click.away="addPaymentModal = false">
            <div class="flex items-center justify-between border-b border-zinc-800 pb-3">
                <h3 class="font-['Cinzel',serif] text-base font-bold text-white">Catat Transaksi Pembayaran</h3>
                <button @click="addPaymentModal = false" class="text-zinc-400 hover:text-white">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form action="{{ route('admin.payments.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf
                <input type="hidden" name="reservation_id" value="{{ $reservation->id }}">

                <div>
                    <label class="block font-semibold text-[#D4D4D8] mb-1 uppercase tracking-wider">Jenis Pembayaran *</label>
                    <select name="payment_type" required class="w-full px-3 py-2.5 rounded-xl bg-[#18181B] border border-zinc-700 text-white outline-none focus:border-[#D4AF37]">
                        <option value="DOWN_PAYMENT">Uang Muka (Down Payment - DP)</option>
                        <option value="FULL_PAYMENT">Pelunasan Akhir (Full Payment)</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-[#D4D4D8] mb-1 uppercase tracking-wider">Nominal Pembayaran (Rp) *</label>
                    <input type="number" min="100000" step="10000" name="amount" required placeholder="Contoh: 10000000"
                           class="w-full px-3 py-2.5 rounded-xl bg-[#18181B] border border-zinc-700 text-white outline-none focus:border-[#D4AF37]">
                </div>

                <!-- Input Foto Bukti Pembayaran -->
                <div>
                    <label class="block font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">
                        Foto Bukti Pembayaran (Struk / Transfer / Slip EDC)
                    </label>
                    <div class="p-3.5 rounded-2xl bg-[#18181B] border border-dashed border-[#D4AF37]/40 hover:border-[#D4AF37] transition-all space-y-2">
                        <input type="file" name="proof_image" accept="image/jpeg,image/png,image/jpg,image/webp" 
                               x-ref="proofImageInput"
                               @change="const f = $event.target.files[0]; if (f) { const r = new FileReader(); r.onload = (e) => newProofPreview = e.target.result; r.readAsDataURL(f); } else { newProofPreview = null; }"
                               class="block w-full text-xs text-zinc-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#D4AF37] file:text-black hover:file:bg-[#F5D77F] cursor-pointer">
                        <p class="text-[10px] text-zinc-500">Mendukung format JPG, PNG, WEBP (Maksimal 5MB)</p>

                        <!-- Live Preview Thumbnail -->
                        <div x-show="newProofPreview" class="pt-2 relative inline-block" x-cloak>
                            <div class="relative rounded-xl overflow-hidden border border-[#D4AF37] shadow-lg">
                                <img :src="newProofPreview" alt="Pratinjau Bukti" class="h-28 w-auto object-cover rounded-xl">
                                <button type="button" @click="newProofPreview = null; $refs.proofImageInput.value = ''" 
                                        class="absolute top-1 right-1 w-6 h-6 rounded-full bg-black/80 hover:bg-rose-600 text-white flex items-center justify-center text-xs transition-colors"
                                        title="Hapus foto">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>
                            <span class="text-[10px] text-emerald-400 block mt-1 font-semibold">
                                <i class="fa-solid fa-check mr-1"></i> Foto bukti siap diunggah
                            </span>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-[#D4D4D8] mb-1 uppercase tracking-wider">Keterangan / Referensi Bukti Transfer (Opsional)</label>
                    <input type="text" name="notes" placeholder="Contoh: Bukti Transfer BCA 15/10/2026 #TRX992 a.n. Pengirim"
                           class="w-full px-3 py-2.5 rounded-xl bg-[#18181B] border border-zinc-700 text-white outline-none focus:border-[#D4AF37]">
                </div>

                <div class="pt-3 border-t border-zinc-800 flex justify-end gap-3">
                    <button type="button" @click="addPaymentModal = false; newProofPreview = null; if ($refs.proofImageInput) $refs.proofImageInput.value = ''" class="px-4 py-2 rounded-xl bg-zinc-800 text-zinc-300 font-semibold uppercase hover:bg-zinc-700 transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-gradient-to-r from-[#F5D77F] to-[#D4AF37] text-black font-bold uppercase hover:opacity-95 shadow-lg transition-all">
                        Simpan &amp; Verifikasi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Upload / Ganti Foto Bukti Pembayaran untuk Transaksi yang Ada -->
    <div x-show="uploadProofModal" x-cloak class="fixed inset-0 z-50 bg-black/85 backdrop-blur-md flex items-center justify-center p-4">
        <div class="max-w-md w-full rounded-3xl bg-[#121214] border border-[#D4AF37]/40 p-6 space-y-5 shadow-2xl" @click.away="uploadProofModal = false">
            <div class="flex items-center justify-between border-b border-zinc-800 pb-3">
                <div>
                    <h3 class="font-['Cinzel',serif] text-base font-bold text-white">Unggah Foto Bukti Pembayaran</h3>
                    <p class="text-[11px] text-[#A1A1AA] mt-0.5" x-text="selectedPaymentTitle"></p>
                </div>
                <button @click="uploadProofModal = false" class="text-zinc-400 hover:text-white">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form :action="'{{ url('/admin/payments') }}/' + selectedPaymentId + '/proof'" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf

                <div>
                    <label class="block font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Pilih Foto Bukti Baru *</label>
                    <div class="p-3.5 rounded-2xl bg-[#18181B] border border-dashed border-[#D4AF37]/40 hover:border-[#D4AF37] transition-all space-y-2">
                        <input type="file" name="proof_image" required accept="image/jpeg,image/png,image/jpg,image/webp" 
                               x-ref="existingProofInput"
                               @change="const f = $event.target.files[0]; if (f) { const r = new FileReader(); r.onload = (e) => uploadExistingPreview = e.target.result; r.readAsDataURL(f); } else { uploadExistingPreview = null; }"
                               class="block w-full text-xs text-zinc-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#D4AF37] file:text-black hover:file:bg-[#F5D77F] cursor-pointer">
                        <p class="text-[10px] text-zinc-500">Mendukung format JPG, PNG, WEBP (Maksimal 5MB)</p>

                        <!-- Preview -->
                        <div x-show="uploadExistingPreview" class="pt-2" x-cloak>
                            <img :src="uploadExistingPreview" alt="Preview Foto" class="h-28 w-auto object-cover rounded-xl border border-[#D4AF37]">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-[#D4D4D8] mb-1 uppercase tracking-wider">Catatan Tambahan (Opsional)</label>
                    <input type="text" name="notes" placeholder="Contoh: Bukti transfer fisik diserahkan saat TM"
                           class="w-full px-3 py-2.5 rounded-xl bg-[#18181B] border border-zinc-700 text-white outline-none focus:border-[#D4AF37]">
                </div>

                <div class="pt-3 border-t border-zinc-800 flex justify-end gap-3">
                    <button type="button" @click="uploadProofModal = false; uploadExistingPreview = null" class="px-4 py-2 rounded-xl bg-zinc-800 text-zinc-300 font-semibold uppercase hover:bg-zinc-700">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-gradient-to-r from-[#F5D77F] to-[#D4AF37] text-black font-bold uppercase hover:opacity-95 shadow-lg">
                        Simpan Foto
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Lightbox Preview Foto Bukti Pembayaran -->
    <div x-show="previewModal" x-cloak class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-4">
        <div class="max-w-2xl w-full rounded-3xl bg-[#121214] border border-[#D4AF37]/50 p-6 space-y-4 shadow-2xl" @click.away="previewModal = false">
            <div class="flex items-center justify-between border-b border-zinc-800 pb-3">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-receipt text-[#D4AF37]"></i>
                    <h3 class="font-['Cinzel',serif] text-sm sm:text-base font-bold text-white" x-text="previewTitle"></h3>
                </div>
                <button @click="previewModal = false" class="text-zinc-400 hover:text-white p-1 text-base">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="bg-black/60 rounded-2xl p-2 flex items-center justify-center max-h-[65vh] overflow-hidden border border-zinc-800">
                <img :src="previewUrl" alt="Bukti Pembayaran" class="max-h-[60vh] max-w-full object-contain rounded-xl shadow-2xl">
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2 border-t border-zinc-800 text-xs">
                <span class="text-[11px] text-emerald-400 font-medium flex items-center gap-1">
                    <i class="fa-solid fa-circle-check"></i> Dokumen Bukti Transaksi Resmi HELIOS
                </span>
                <div class="flex items-center gap-2">
                    <a :href="previewUrl" target="_blank" download class="px-3.5 py-1.5 rounded-xl bg-[#2D2307] border border-[#D4AF37]/40 text-[#F5D77F] hover:bg-[#D4AF37] hover:text-black font-semibold text-xs flex items-center gap-1.5 transition-all">
                        <i class="fa-solid fa-download"></i> Unduh Foto
                    </a>
                    <button type="button" @click="previewModal = false" class="px-4 py-1.5 rounded-xl bg-zinc-800 text-zinc-300 hover:text-white font-semibold text-xs">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
