@extends('layouts.admin')

@section('title', 'Manajemen Paket Dining Restoran (Model B)')
@section('header_title', 'Paket Dining Restoran (Model B)')

@section('admin_content')
<div class="space-y-8">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-6 rounded-3xl bg-[#121214] border border-[#D4AF37]/25 shadow-xl">
        <div>
            <h3 class="font-['Cinzel',serif] text-xl font-bold text-white">Daftar Paket Pengalaman Bersantap</h3>
            <p class="text-xs text-[#A1A1AA] mt-1">Kelola pilihan paket jamuan (*set menu &amp; dining experience*) yang dapat dipesan tamu di website.</p>
        </div>
        <a href="{{ route('admin.dining-packages.create') }}" 
           class="px-5 py-3 rounded-full bg-gradient-to-r from-[#F5D77F] to-[#D4AF37] text-black font-extrabold text-xs uppercase tracking-wider flex items-center gap-2 shadow-[0_4px_15px_rgba(212,175,55,0.35)] hover:shadow-[0_6px_25px_rgba(212,175,55,0.5)] transition-all">
            <i class="fa-solid fa-plus text-xs"></i>
            <span>Tambah Paket Dining Baru</span>
        </a>
    </div>

    <!-- Packages Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($packages as $pkg)
        <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/20 overflow-hidden shadow-xl flex flex-col justify-between hover:border-[#D4AF37]/50 transition-all">
            <div>
                <div class="h-44 overflow-hidden relative">
                    <img src="{{ $pkg->image_path ?? 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=800&q=80' }}" 
                         alt="{{ $pkg->name }}" 
                         class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#121214] via-transparent to-transparent"></div>
                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $pkg->is_active ? 'bg-emerald-500/80 text-black' : 'bg-zinc-800 text-zinc-400' }}">
                        {{ $pkg->is_active ? 'Aktif' : 'Non-Aktif' }}
                    </span>
                    <span class="absolute bottom-3 left-3 px-2.5 py-0.5 rounded-md bg-black/80 backdrop-blur-md text-[#F5D77F] text-xs font-mono font-bold">
                        {{ $pkg->min_pax === $pkg->max_pax ? $pkg->min_pax . ' Pax' : $pkg->min_pax . ' - ' . $pkg->max_pax . ' Pax' }}
                    </span>
                </div>

                <div class="p-6 space-y-4">
                    <div>
                        <h4 class="font-['Cinzel',serif] text-base font-bold text-white">{{ $pkg->name }}</h4>
                        <div class="font-mono text-base font-extrabold text-[#F5D77F] mt-1">
                            Rp {{ number_format($pkg->price, 0, ',', '.') }}
                        </div>
                        <p class="text-xs text-[#A1A1AA] line-clamp-2 mt-2 leading-relaxed">
                            {{ $pkg->description }}
                        </p>
                    </div>

                    <div class="space-y-1.5 pt-2 border-t border-zinc-800">
                        <span class="text-[10px] uppercase font-bold text-zinc-400 block">Hidangan Termasuk:</span>
                        <div class="space-y-1 max-h-32 overflow-y-auto text-xs text-zinc-300">
                            @foreach($pkg->menu_inclusions ?? [] as $inc)
                            <div class="flex items-start gap-1.5 text-[11px]">
                                <i class="fa-solid fa-check text-[#D4AF37] text-[9px] mt-1 shrink-0"></i>
                                <span class="line-clamp-1">{{ $inc }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-6 pt-0 border-t border-zinc-800/80 flex items-center justify-between gap-2 mt-4">
                <span class="text-[11px] text-zinc-500">
                    <i class="fa-solid fa-chair mr-1"></i> {{ $pkg->reservations_count }} Reservasi
                </span>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.dining-packages.edit', $pkg->id) }}" 
                       class="px-3 py-1.5 rounded-lg bg-zinc-800 hover:bg-[#D4AF37] hover:text-black text-xs font-semibold text-zinc-300 transition-all">
                        <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                    </a>
                    <form action="{{ route('admin.dining-packages.destroy', $pkg->id) }}" method="POST" 
                          onsubmit="return confirm('Hapus paket dining ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-1.5 rounded-lg bg-rose-500/20 text-rose-400 hover:bg-rose-500 hover:text-white transition-all" title="Hapus">
                            <i class="fa-solid fa-trash-can text-xs"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-3 py-16 text-center text-zinc-500">
            <i class="fa-solid fa-wine-glass-empty text-4xl mb-3 text-zinc-600 block"></i>
            Belum ada paket dining restoran yang dibuat.
        </div>
        @endforelse
    </div>

    @if($packages->hasPages())
    <div class="p-6">
        {{ $packages->links() }}
    </div>
    @endif

</div>
@endsection
