@extends('layouts.admin')

@section('title', 'Manajemen Paket Hall & Banquet')
@section('header_title', 'Paket Hall & Banquet (Model A)')

@section('admin_content')
<div class="space-y-8">

    <!-- Top Action Bar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 p-6 rounded-3xl bg-[#121214] border border-[#D4AF37]/25 shadow-xl">
        <div>
            <h3 class="font-['Cinzel',serif] text-xl font-bold text-white">Katalog Paket Hall &amp; Banquet</h3>
            <p class="text-xs text-[#A1A1AA] mt-1">Kelola pilihan paket perayaan (*wedding, corporate gala, birthday showcase*) untuk pemesanan hall utama.</p>
        </div>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <form method="GET" action="{{ route('admin.event-packages.index') }}" class="relative">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama paket..."
                       class="w-full sm:w-60 pl-9 pr-4 py-2.5 rounded-full bg-[#0B0B0C] border border-zinc-700 text-xs text-white placeholder-zinc-500 focus:border-[#D4AF37] outline-none">
                <i class="fa-solid fa-search absolute left-3.5 top-3.5 text-zinc-500 text-xs"></i>
            </form>

            <a href="{{ route('admin.event-packages.create') }}" 
               class="px-5 py-2.5 rounded-full bg-gradient-to-r from-[#F5D77F] to-[#D4AF37] text-black font-extrabold text-xs uppercase tracking-wider flex items-center justify-center gap-2 shadow-[0_4px_15px_rgba(212,175,55,0.35)] hover:shadow-[0_6px_25px_rgba(212,175,55,0.5)] transition-all shrink-0">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Tambah Paket Hall Baru</span>
            </a>
        </div>
    </div>

    <!-- Packages Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($packages as $pkg)
        <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/20 p-6 flex flex-col justify-between hover:border-[#D4AF37]/50 transition-all shadow-xl relative group">
            
            <div>
                <!-- Header Badge & Status -->
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-zinc-800">
                    <span class="text-[10px] font-mono uppercase tracking-wider text-zinc-500 truncate">
                        {{ $pkg->slug }}
                    </span>
                    @if($pkg->is_active)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        Aktif
                    </span>
                    @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-zinc-800 text-zinc-400 border border-zinc-700">
                        <span class="w-1.5 h-1.5 rounded-full bg-zinc-500"></span>
                        Non-Aktif
                    </span>
                    @endif
                </div>

                <!-- Package Title -->
                <h4 class="font-['Cinzel',serif] text-lg font-bold text-white mt-4 group-hover:text-[#F5D77F] transition-colors leading-snug">
                    {{ $pkg->name }}
                </h4>

                @if($pkg->description)
                <p class="text-xs text-[#A1A1AA] line-clamp-2 mt-2 leading-relaxed">
                    {{ $pkg->description }}
                </p>
                @endif

                <!-- Pricing Box -->
                <div class="py-4 px-4 rounded-2xl bg-[#0B0B0C] border border-[#D4AF37]/20 my-4 text-center">
                    <span class="text-[10px] text-zinc-400 uppercase tracking-wider block font-semibold">Harga Per Pax</span>
                    <div class="font-mono text-2xl font-extrabold text-[#F5D77F] mt-0.5">
                        Rp {{ number_format($pkg->price_per_pax, 0, ',', '.') }}
                        <span class="text-xs font-normal text-zinc-400">/ pax</span>
                    </div>
                    <div class="flex items-center justify-center gap-2 mt-2 pt-2 border-t border-zinc-800 text-[11px]">
                        <span class="text-[#D4AF37] font-semibold">
                            <i class="fa-solid fa-users mr-1"></i> Min. {{ $pkg->min_pax }} Pax
                        </span>
                        <span class="text-zinc-600">•</span>
                        <span class="text-zinc-400">
                            Min. Total: <strong class="text-zinc-300">Rp {{ number_format($pkg->price_per_pax * $pkg->min_pax, 0, ',', '.') }}</strong>
                        </span>
                    </div>
                </div>

                <!-- Facilities Included -->
                <div class="space-y-2 pt-1">
                    <span class="text-[10px] uppercase font-bold text-zinc-400 tracking-wider block">Fasilitas Termasuk:</span>
                    <div class="space-y-1.5 max-h-36 overflow-y-auto pr-1 text-xs text-zinc-300">
                        @forelse($pkg->facilities_included ?? [] as $facility)
                        <div class="flex items-start gap-2 text-[11px] leading-relaxed">
                            <i class="fa-solid fa-check text-[#D4AF37] text-[10px] mt-0.5 shrink-0"></i>
                            <span>{{ $facility }}</span>
                        </div>
                        @empty
                        <p class="text-[11px] text-zinc-500 italic">Belum ada daftar fasilitas khusus.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Card Actions -->
            <div class="pt-4 mt-6 border-t border-zinc-800 flex items-center justify-between gap-2">
                <span class="text-[11px] text-zinc-400 flex items-center gap-1.5">
                    <i class="fa-solid fa-calendar-check text-[#D4AF37]"></i>
                    <span><strong>{{ $pkg->reservations_count }}</strong> Reservasi</span>
                </span>

                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.event-packages.edit', $pkg->id) }}" 
                       class="px-3.5 py-1.5 rounded-lg bg-zinc-800 hover:bg-[#D4AF37] hover:text-black text-xs font-semibold text-zinc-300 transition-all flex items-center gap-1.5">
                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                        <span>Edit</span>
                    </a>

                    @if($pkg->reservations_count > 0)
                    <button type="button" 
                            onclick="alert('Paket \'{{ addslashes($pkg->name) }}\' tidak dapat dihapus karena telah memiliki {{ $pkg->reservations_count }} riwayat reservasi pelanggan. Anda dapat menonaktifkan paket melalui menu Edit.')"
                            class="p-2 rounded-lg bg-zinc-800/80 text-zinc-600 hover:text-zinc-400 cursor-not-allowed transition-all"
                            title="Tidak dapat dihapus (sudah ada riwayat reservasi)">
                        <i class="fa-solid fa-lock text-xs"></i>
                    </button>
                    @else
                    <form action="{{ route('admin.event-packages.destroy', $pkg->id) }}" method="POST" 
                          onsubmit="return confirm('Hapus paket hall \'{{ addslashes($pkg->name) }}\'?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 rounded-lg bg-rose-500/20 text-rose-400 hover:bg-rose-500 hover:text-white transition-all" title="Hapus Paket">
                            <i class="fa-solid fa-trash-can text-xs"></i>
                        </button>
                    </form>
                    @endif
                </div>
            </div>

        </div>
        @empty
        <div class="col-span-full py-16 text-center text-zinc-500 rounded-3xl bg-[#121214] border border-zinc-800">
            <i class="fa-solid fa-landmark text-4xl mb-3 text-zinc-600 block"></i>
            <p class="text-sm font-medium">Belum ada paket hall &amp; banquet yang ditemukan.</p>
            <p class="text-xs text-zinc-500 mt-1">Silakan tambahkan paket perayaan baru untuk ditampilkan pada sistem pemesanan.</p>
        </div>
        @endforelse
    </div>

    @if($packages->hasPages())
    <div class="pt-4">
        {{ $packages->links() }}
    </div>
    @endif

</div>
@endsection
