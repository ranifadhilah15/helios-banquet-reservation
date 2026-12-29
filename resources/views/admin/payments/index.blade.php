@extends('layouts.admin')

@section('title', 'Verifikasi DP & Pembayaran')
@section('header_title', 'Manajemen Pembayaran Uang Muka (DP) & Transaksi')

@section('admin_content')
<div class="space-y-6">

    <!-- Status Filter Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-zinc-800">
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.payments.index') }}" 
               class="px-4 py-2 rounded-xl text-xs font-semibold uppercase tracking-wider transition-all {{ empty($status) ? 'bg-[#D4AF37] text-black shadow-md' : 'bg-[#18181B] text-[#A1A1AA] hover:text-white border border-zinc-800' }}">
                Semua Transaksi
            </a>
            <a href="{{ route('admin.payments.index', ['status' => 'UNVERIFIED']) }}" 
               class="px-4 py-2 rounded-xl text-xs font-semibold uppercase tracking-wider transition-all {{ $status === 'UNVERIFIED' ? 'bg-amber-500 text-black shadow-md' : 'bg-[#18181B] text-amber-400 border border-zinc-800' }}">
                Menunggu Verifikasi
            </a>
            <a href="{{ route('admin.payments.index', ['status' => 'VERIFIED']) }}" 
               class="px-4 py-2 rounded-xl text-xs font-semibold uppercase tracking-wider transition-all {{ $status === 'VERIFIED' ? 'bg-emerald-500 text-black shadow-md' : 'bg-[#18181B] text-emerald-400 border border-zinc-800' }}">
                Terverifikasi
            </a>
        </div>
    </div>

    <!-- Payments Table Card -->
    <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/20 p-6 shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-[10px] text-zinc-400 uppercase tracking-wider border-b border-zinc-800 font-['Syncopate',sans-serif]">
                        <th class="pb-3.5">Kode Reservasi</th>
                        <th class="pb-3.5">Kustomer</th>
                        <th class="pb-3.5">Jenis Pembayaran</th>
                        <th class="pb-3.5">Nominal</th>
                        <th class="pb-3.5">Bukti Transfer</th>
                        <th class="pb-3.5">Status</th>
                        <th class="pb-3.5">Waktu Verifikasi</th>
                        <th class="pb-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800 text-[#D4D4D8]">
                    @forelse($payments as $payment)
                    <tr class="hover:bg-[#18181B]/50 transition-colors">
                        <td class="py-4 font-mono font-bold text-[#F5D77F]">
                            <a href="{{ route('admin.reservations.show', $payment->reservation_id) }}" class="hover:underline">
                                #{{ $payment->reservation->reservation_code }}
                            </a>
                        </td>
                        <td class="py-4">
                            <span class="font-bold text-white block">{{ $payment->reservation->customer->name }}</span>
                            <span class="text-[11px] text-zinc-400">{{ $payment->reservation->customer->phone_number }}</span>
                        </td>
                        <td class="py-4">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-zinc-800 text-zinc-300">
                                {{ $payment->payment_type === 'DOWN_PAYMENT' ? 'Uang Muka (DP)' : 'Pelunasan' }}
                            </span>
                        </td>
                        <td class="py-4 font-mono font-bold text-emerald-400">
                            Rp {{ number_format($payment->amount, 0, ',', '.') }}
                        </td>
                        <td class="py-4 text-[11px] text-zinc-300">
                            @if($payment->proof_url)
                                @if($payment->is_image_proof)
                                    <a href="{{ $payment->proof_url }}" target="_blank" class="inline-flex items-center gap-1.5 text-[#F5D77F] hover:underline" title="Lihat Foto Ukuran Penuh">
                                        <img src="{{ $payment->proof_url }}" alt="Bukti" class="w-8 h-8 object-cover rounded-lg border border-[#D4AF37]/50 shadow">
                                        <span class="font-semibold text-xs"><i class="fa-solid fa-image mr-1"></i>Foto Bukti</span>
                                    </a>
                                @else
                                    <a href="{{ $payment->proof_url }}" target="_blank" class="text-blue-400 hover:underline flex items-center gap-1">
                                        <i class="fa-solid fa-paperclip"></i>
                                        <span>Berkas Bukti</span>
                                    </a>
                                @endif
                            @else
                                <span class="font-mono text-zinc-400">{{ $payment->proof_file ?? '-' }}</span>
                            @endif

                            @if($payment->notes)
                                <p class="text-[10px] text-zinc-500 italic mt-0.5" title="{{ $payment->notes }}">{{ $payment->notes }}</p>
                            @endif
                        </td>
                        <td class="py-4">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $payment->status_style['badge'] }}">
                                {{ $payment->status }}
                            </span>
                        </td>
                        <td class="py-4 text-[11px] text-zinc-400">
                            @if($payment->verified_at)
                                <span>{{ $payment->verified_at->translatedFormat('d M Y H:i') }}</span>
                                <span class="block text-[10px] text-zinc-500">oleh: {{ $payment->verifiedByUser?->name ?? 'Admin' }}</span>
                            @else
                                <span class="text-zinc-600">-</span>
                            @endif
                        </td>
                        <td class="py-4 text-right space-x-2">
                            @if($payment->status === 'UNVERIFIED')
                            <form action="{{ route('admin.payments.update-status', $payment->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="VERIFIED">
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-500/20 text-emerald-400 hover:bg-emerald-500 hover:text-black font-semibold text-xs transition-all">
                                    <i class="fa-solid fa-check mr-1"></i> Verifikasi
                                </button>
                            </form>
                            @endif
                            <a href="{{ route('admin.reservations.show', $payment->reservation_id) }}" 
                               class="px-2.5 py-1.5 rounded-lg bg-zinc-800 text-zinc-300 hover:text-white text-xs">
                                Berkas
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-12 text-center text-zinc-500">
                            Belum ada catatan transaksi pembayaran.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 pt-4 border-t border-zinc-800">
            {{ $payments->links() }}
        </div>
    </div>

</div>
@endsection
