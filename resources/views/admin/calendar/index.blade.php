@extends('layouts.admin')

@section('title', 'Kalender & Manual Block Tanggal')
@section('header_title', 'Penguncian Tanggal Manual (Manual Block Engine)')

@section('admin_content')
<div class="space-y-8">

    <!-- Manual Block Action Form Card -->
    <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/30 p-6 sm:p-8 shadow-xl">
        <div class="border-b border-zinc-800 pb-4 mb-6">
            <h2 class="font-['Cinzel',serif] text-lg font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-lock text-[#D4AF37]"></i>
                Kunci Tanggal &amp; Sesi Manual
            </h2>
            <p class="text-xs text-[#A1A1AA]">
                Tutup slot kalender publik untuk renovasi, libur operasional, atau acara internal pemilik restoran.
            </p>
        </div>

        <form action="{{ route('admin.calendar.block') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 items-end text-xs">
            @csrf

            <div>
                <label class="block font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Tanggal Kalender *</label>
                <input type="date" name="schedule_date" required min="{{ date('Y-m-d') }}"
                       class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white focus:border-[#D4AF37] outline-none">
            </div>

            <div>
                <label class="block font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Sesi Waktu *</label>
                <select name="session" required class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white focus:border-[#D4AF37] outline-none">
                    <option value="FULL_DAY">Full Day Session (08.00 - 22.00)</option>
                    <option value="EVENING">Evening Session (16.00 - 22.00)</option>
                    <option value="MORNING">Morning Session (08.00 - 14.00)</option>
                </select>
            </div>

            <div>
                <label class="block font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Alasan Pemblokiran *</label>
                <input type="text" name="blocked_reason" required placeholder="Contoh: Perawatan Berkala Sound System & LED"
                       class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white placeholder-zinc-500 focus:border-[#D4AF37] outline-none">
            </div>

            <div>
                <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-[#F5D77F] to-[#D4AF37] text-black font-bold uppercase tracking-wider hover:shadow-[0_0_20px_rgba(212,175,55,0.4)] transition-all flex items-center justify-center gap-2">
                    <i class="fa-solid fa-lock"></i>
                    Kunci Tanggal Sekarang
                </button>
            </div>
        </form>
    </div>

    <!-- Active Manual Blocks Table -->
    <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/20 p-6 sm:p-8 shadow-xl">
        <div class="border-b border-zinc-800 pb-4 mb-6">
            <h2 class="font-['Cinzel',serif] text-lg font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-list-check text-[#D4AF37]"></i>
                Daftar Slot Tanggal yang Sedang Diblokir Manual
            </h2>
            <p class="text-xs text-[#A1A1AA]">
                Slot dengan status BLOCKED_MANUAL akan tampil abu-abu (disabled) pada kalender publik.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-[10px] text-zinc-400 uppercase tracking-wider border-b border-zinc-800 font-['Syncopate',sans-serif]">
                        <th class="pb-3">Tanggal</th>
                        <th class="pb-3">Sesi Waktu</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3">Alasan Pemblokiran</th>
                        <th class="pb-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800 text-[#D4D4D8]">
                    @forelse($manualBlocks as $block)
                    <tr class="hover:bg-[#18181B]/50 transition-colors">
                        <td class="py-4 font-mono font-semibold text-white">
                            {{ \Carbon\Carbon::parse($block->schedule_date)->translatedFormat('l, d F Y') }}
                        </td>
                        <td class="py-4">
                            <span class="px-2.5 py-1 rounded bg-zinc-800 text-zinc-300 font-bold uppercase text-[10px]">
                                {{ $block->session }}
                            </span>
                        </td>
                        <td class="py-4">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-zinc-800 text-zinc-400 border border-zinc-700">
                                BLOCKED_MANUAL
                            </span>
                        </td>
                        <td class="py-4 text-xs text-zinc-300">
                            {{ $block->blocked_reason ?? 'Tidak ada catatan' }}
                        </td>
                        <td class="py-4 text-right">
                            <form action="{{ route('admin.calendar.unblock', $block->id) }}" method="POST"
                                  onsubmit="return confirm('Buka kembali slot tanggal ini agar berstatus AVAILABLE di kalender publik?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-500/15 border border-emerald-500/40 text-emerald-400 hover:bg-emerald-500 hover:text-black font-semibold text-xs transition-all">
                                    <i class="fa-solid fa-lock-open mr-1"></i> Buka Kunci
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-zinc-500">
                            Tidak ada tanggal yang sedang diblokir secara manual saat ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 pt-4 border-t border-zinc-800">
            {{ $manualBlocks->links() }}
        </div>
    </div>

</div>
@endsection
