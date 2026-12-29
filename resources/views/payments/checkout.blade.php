@extends('layouts.app')

@section('title', 'Instruksi Transfer Bank (DP) | HELIOS Grand Banquet')
@section('meta_description', 'Petunjuk transfer bank resmi pembayaran Uang Muka (Down Payment) HELIOS Grand Banquet Hall.')

@section('content')
<div class="py-12 bg-[#0B0B0C] min-h-screen text-[#F4F4F5]" x-data="{ copiedBca: false, copiedMandiri: false, copiedAmount: false, showTestingTools: false }">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Top Status Indicator -->
        <div class="text-center mb-10">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#1A1A1E] border border-[#D4AF37]/40 text-[#F5D77F] text-xs font-bold tracking-[0.25em] uppercase mb-4 shadow-[0_0_20px_rgba(212,175,55,0.2)]">
                <i class="fa-solid fa-building-columns text-[#10B981]"></i>
                DIRECT BANK TRANSFER • OFFICIAL HELIOS
            </span>
            <h1 class="font-['Cinzel',serif] text-3xl sm:text-4xl font-bold text-white tracking-wide mb-2">
                Instruksi Pembayaran Uang Muka (DP)
            </h1>
            <p class="text-xs sm:text-sm text-[#A1A1AA] max-w-xl mx-auto">
                Silakan lakukan transfer Uang Muka ke salah satu rekening bank resmi di bawah ini, lalu konfirmasikan bukti transfer via WhatsApp untuk verifikasi jadwal.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left Column: Reservation Summary Card (5 Cols) -->
            <div class="lg:col-span-5 rounded-3xl bg-[#121214] border border-[#D4AF37]/35 p-6 sm:p-7 shadow-2xl space-y-6">
                <div class="border-b border-zinc-800 pb-4">
                    <span class="text-[10px] font-bold tracking-[0.3em] text-[#D4AF37] uppercase block mb-1">DETAIL RESERVASI</span>
                    <h3 class="font-['Cinzel',serif] text-xl font-bold text-[#F5D77F]">#{{ $reservation->reservation_code }}</h3>
                    <p class="text-xs text-[#A1A1AA] mt-0.5">{{ $reservation->customer->name }} • {{ $reservation->customer->phone_number }}</p>
                </div>

                <div class="space-y-3.5 text-xs">
                    <div class="flex justify-between items-center text-[#A1A1AA]">
                        <span>Tanggal Acara:</span>
                        <span class="font-semibold text-white">{{ \Carbon\Carbon::parse($reservation->event_date)->translatedFormat('d F Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center text-[#A1A1AA]">
                        <span>Sesi Waktu:</span>
                        <span class="font-semibold text-white">{{ $reservation->session_label }}</span>
                    </div>
                    <div class="flex justify-between items-center text-[#A1A1AA]">
                        <span>Estimasi Tamu:</span>
                        <span class="font-semibold text-white">{{ $reservation->estimated_pax }} Pax</span>
                    </div>
                    <div class="flex justify-between items-center text-[#A1A1AA]">
                        <span>Paket Dipilih:</span>
                        <span class="font-semibold text-[#D4AF37]">{{ $reservation->package?->name ?? 'Custom Package' }}</span>
                    </div>
                    <div class="flex justify-between items-center text-[#A1A1AA] pt-2 border-t border-zinc-800">
                        <span>Estimasi Total:</span>
                        <span class="font-semibold text-zinc-300">Rp {{ number_format($reservation->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- DP Amount Highlight with Copy Button -->
                <div class="p-5 rounded-2xl bg-gradient-to-br from-[#2D2307] to-[#18181B] border border-[#D4AF37]/50 text-center shadow-lg relative overflow-hidden">
                    <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-[#D4AF37]/10 rounded-full blur-xl pointer-events-none"></div>
                    <span class="text-[10px] uppercase tracking-widest text-[#F5D77F] font-bold block mb-1.5">
                        Nominal Transfer DP (20%)
                    </span>
                    <div class="flex items-center justify-center gap-2 my-1">
                        <span class="font-['Plus_Jakarta_Sans',sans-serif] text-2xl sm:text-3xl font-extrabold text-[#FFF0B8] tracking-tight">
                            Rp {{ number_format($dpAmount, 0, ',', '.') }}
                        </span>
                        <button type="button" 
                                @click="navigator.clipboard.writeText('{{ (int)$dpAmount }}'); copiedAmount = true; setTimeout(() => copiedAmount = false, 2500)"
                                class="p-1.5 rounded-lg bg-[#D4AF37]/20 hover:bg-[#D4AF37]/30 text-[#F5D77F] text-xs transition-colors"
                                title="Salin Nominal Transfer">
                            <i :class="copiedAmount ? 'fa-solid fa-check text-emerald-400' : 'fa-regular fa-copy'"></i>
                        </button>
                    </div>
                    <span x-show="copiedAmount" x-cloak class="text-[10px] text-emerald-400 block font-medium">Nominal berhasil disalin!</span>
                    <span class="text-[11px] text-[#A1A1AA] block mt-1.5">Pelunasan dilakukan paling lambat H-14 sebelum acara</span>
                </div>

                <div class="text-[11px] text-[#71717A] space-y-2 pt-2 border-t border-zinc-800/80">
                    <p class="flex items-center gap-2">
                        <i class="fa-solid fa-clock text-[#F59E0B]"></i>
                        <span>Batas waktu hold: <strong>24 Jam</strong> sejak formulir diajukan</span>
                    </p>
                    <p class="flex items-center gap-2">
                        <i class="fa-solid fa-shield-halved text-[#10B981]"></i>
                        <span>Rekening resmi atas nama PT HELIOS RESTO INTERNASIONAL</span>
                    </p>
                </div>
            </div>

            <!-- Right Column: Official Bank Accounts & WhatsApp Confirmation (7 Cols) -->
            <div class="lg:col-span-7 rounded-3xl bg-[#121214] border border-[#D4AF37]/35 p-6 sm:p-8 shadow-2xl space-y-6">
                
                <div class="border-b border-zinc-800 pb-3">
                    <span class="text-[10px] font-bold tracking-[0.3em] text-[#D4AF37] uppercase block mb-1">REKENING TUJUAN TRANSFER</span>
                    <h3 class="font-['Cinzel',serif] text-lg font-bold text-white">Rekening Bank Resmi HELIOS</h3>
                </div>

                <!-- Bank Accounts List -->
                <div class="space-y-4">
                    <!-- Bank BCA -->
                    <div class="p-4 sm:p-5 rounded-2xl bg-[#0B0B0C] border border-[#D4AF37]/30 hover:border-[#D4AF37]/60 transition-all shadow-md">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <div class="w-12 h-12 rounded-xl bg-[#005BAC]/15 border border-[#005BAC]/40 text-[#60A5FA] flex items-center justify-center font-bold text-sm shrink-0">
                                    BCA
                                </div>
                                <div>
                                    <span class="text-[11px] text-[#A1A1AA] block">Bank Central Asia (BCA)</span>
                                    <div class="flex items-center gap-2 mt-0.5">
                                        <span class="font-mono text-base sm:text-lg font-bold text-white tracking-wider select-all">8920 1209 8839</span>
                                    </div>
                                    <div class="text-[11px] text-zinc-400 mt-1">
                                        a/n <strong class="text-zinc-200">PT HELIOS RESTO INTERNASIONAL</strong>
                                    </div>
                                    <div class="text-[10px] text-zinc-500">Cabang KCU Thamrin Jakarta</div>
                                </div>
                            </div>
                            <button type="button" 
                                    @click="navigator.clipboard.writeText('892012098839'); copiedBca = true; setTimeout(() => copiedBca = false, 2500)"
                                    class="px-3 py-1.5 rounded-lg bg-[#D4AF37]/15 hover:bg-[#D4AF37]/25 border border-[#D4AF37]/40 text-[#F5D77F] text-xs font-semibold transition-all flex items-center gap-1.5 shrink-0 cursor-pointer">
                                <i :class="copiedBca ? 'fa-solid fa-check text-emerald-400' : 'fa-regular fa-copy'"></i>
                                <span x-text="copiedBca ? 'Tersalin' : 'Salin Rekening'"></span>
                            </button>
                        </div>
                    </div>

                    <!-- Bank Mandiri -->
                    <div class="p-4 sm:p-5 rounded-2xl bg-[#0B0B0C] border border-[#D4AF37]/30 hover:border-[#D4AF37]/60 transition-all shadow-md">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <div class="w-12 h-12 rounded-xl bg-[#003875]/15 border border-[#003875]/40 text-[#FBBF24] flex items-center justify-center font-bold text-xs shrink-0">
                                    MDR
                                </div>
                                <div>
                                    <span class="text-[11px] text-[#A1A1AA] block">Bank Mandiri</span>
                                    <div class="flex items-center gap-2 mt-0.5">
                                        <span class="font-mono text-base sm:text-lg font-bold text-white tracking-wider select-all">1270 0192 8831</span>
                                    </div>
                                    <div class="text-[11px] text-zinc-400 mt-1">
                                        a/n <strong class="text-zinc-200">PT HELIOS RESTO INTERNASIONAL</strong>
                                    </div>
                                    <div class="text-[10px] text-zinc-500">Cabang KC Sudirman Jakarta</div>
                                </div>
                            </div>
                            <button type="button" 
                                    @click="navigator.clipboard.writeText('127001928831'); copiedMandiri = true; setTimeout(() => copiedMandiri = false, 2500)"
                                    class="px-3 py-1.5 rounded-lg bg-[#D4AF37]/15 hover:bg-[#D4AF37]/25 border border-[#D4AF37]/40 text-[#F5D77F] text-xs font-semibold transition-all flex items-center gap-1.5 shrink-0 cursor-pointer">
                                <i :class="copiedMandiri ? 'fa-solid fa-check text-emerald-400' : 'fa-regular fa-copy'"></i>
                                <span x-text="copiedMandiri ? 'Tersalin' : 'Salin Rekening'"></span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Steps Guide -->
                <div class="p-4 sm:p-5 rounded-2xl bg-[#18181B] border border-zinc-800 space-y-3">
                    <span class="text-[10px] font-bold tracking-[0.25em] text-[#D4AF37] uppercase block">
                        PANDUAN PEMBAYARAN &amp; KONFIRMASI
                    </span>
                    <ol class="space-y-2.5 text-xs text-[#A1A1AA]">
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-[#D4AF37]/20 text-[#F5D77F] font-bold text-[10px] flex items-center justify-center shrink-0 mt-0.5">1</span>
                            <span>Transfer tepat <strong class="text-white">Rp {{ number_format($dpAmount, 0, ',', '.') }}</strong> ke salah satu rekening resmi di atas via ATM / M-Banking.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-[#D4AF37]/20 text-[#F5D77F] font-bold text-[10px] flex items-center justify-center shrink-0 mt-0.5">2</span>
                            <span>Simpan <strong class="text-white">bukti transfer / tangkapan layar</strong> transaksi Anda.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-[#D4AF37]/20 text-[#F5D77F] font-bold text-[10px] flex items-center justify-center shrink-0 mt-0.5">3</span>
                            <span>Klik tombol hijau di bawah untuk mengirim bukti transfer ke <strong class="text-white">WhatsApp Sales Admin HELIOS</strong> dengan menyertakan kode <strong class="text-[#F5D77F]">#{{ $reservation->reservation_code }}</strong>.</span>
                        </li>
                    </ol>
                </div>

                <!-- Primary Action: WhatsApp Confirmation -->
                <div class="space-y-3 pt-2">
                    <a href="{{ $whatsappUrl }}" target="_blank" 
                       class="group w-full py-4 px-6 rounded-2xl bg-[#25D366] hover:bg-[#20bd5a] text-white font-extrabold text-xs sm:text-sm uppercase tracking-wider shadow-[0_6px_25px_rgba(37,211,102,0.4)] hover:shadow-[0_8px_35px_rgba(37,211,102,0.6)] hover:-translate-y-0.5 active:translate-y-0 transition-all flex items-center justify-center gap-3">
                        <i class="fa-brands fa-whatsapp text-2xl group-hover:scale-110 transition-transform"></i>
                        <span>Kirim Bukti Transfer ke WhatsApp Admin</span>
                        <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                    </a>

                    <div class="text-center">
                        <a href="{{ route('reservations.index') }}" class="inline-flex items-center gap-1.5 text-xs text-zinc-400 hover:text-[#D4AF37] transition-colors py-2">
                            <i class="fa-solid fa-arrow-left text-[11px]"></i>
                            <span>Kembali ke Kalender Reservasi</span>
                        </a>
                    </div>
                </div>

                <!-- Subtle Demo Testing Toggle -->
                <div class="pt-4 border-t border-zinc-800/80">
                    <button type="button" 
                            @click="showTestingTools = !showTestingTools" 
                            class="text-[11px] text-zinc-600 hover:text-zinc-400 transition-colors flex items-center gap-1 mx-auto cursor-pointer">
                        <i class="fa-solid fa-flask-vial"></i>
                        <span x-text="showTestingTools ? 'Sembunyikan Opsi Simulasi Test' : 'Opsi Simulasi Pengujian (Demo/Admin)'"></span>
                    </button>
                    
                    <div x-show="showTestingTools" x-cloak class="mt-3 p-3 bg-zinc-900/60 rounded-xl border border-zinc-800 text-center space-y-2">
                        <p class="text-[11px] text-zinc-400">Gunakan tombol ini untuk menguji verifikasi otomatis tanpa bukti transfer manual:</p>
                        <form action="{{ route('payment.confirm-simulation', $reservation->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="amount" value="{{ $dpAmount }}">
                            <input type="hidden" name="channel" value="MANUAL_TRANSFER">
                            <button type="submit" 
                                    class="px-4 py-2 rounded-lg bg-zinc-800 hover:bg-[#D4AF37] hover:text-black text-xs font-semibold text-zinc-300 transition-all cursor-pointer">
                                <i class="fa-solid fa-bolt mr-1 text-[#F5D77F]"></i> Simulasikan Status Pembayaran Berhasil
                            </button>
                        </form>
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>
@endsection
