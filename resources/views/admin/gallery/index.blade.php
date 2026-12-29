@extends('layouts.admin')

@section('title', 'Galeri & Dokumentasi Event')
@section('header_title', 'Kelola Portofolio Galeri Acara (CRUD Event)')

@section('admin_content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between pb-4 border-b border-zinc-800">
        <div>
            <h2 class="font-['Cinzel',serif] text-lg font-bold text-white">Daftar Dokumentasi Acara</h2>
            <p class="text-xs text-[#A1A1AA]">Portofolio foto showcase yang ditampilkan pada website publik</p>
        </div>
        <a href="{{ route('admin.gallery.create') }}" class="px-5 py-2.5 rounded-full bg-gradient-to-r from-[#F5D77F] to-[#D4AF37] text-black font-bold text-xs uppercase tracking-wider hover:shadow-[0_0_15px_rgba(212,175,55,0.4)] transition-all flex items-center gap-2">
            <i class="fa-solid fa-plus"></i>
            Tambah Event Baru
        </a>
    </div>

    <!-- Gallery Table / Grid -->
    <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/20 p-6 shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-[10px] text-zinc-400 uppercase tracking-wider border-b border-zinc-800 font-['Syncopate',sans-serif]">
                        <th class="pb-3.5">Thumbnail</th>
                        <th class="pb-3.5">Judul Acara</th>
                        <th class="pb-3.5">Kategori</th>
                        <th class="pb-3.5">Tanggal</th>
                        <th class="pb-3.5">Pax</th>
                        <th class="pb-3.5">Featured</th>
                        <th class="pb-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800 text-[#D4D4D8]">
                    @forelse($events as $event)
                    <tr class="hover:bg-[#18181B]/50 transition-colors">
                        <td class="py-3.5">
                            <div class="w-16 h-12 rounded-lg overflow-hidden border border-zinc-700 bg-black">
                                <img src="{{ $event->image_path }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
                            </div>
                        </td>
                        <td class="py-3.5">
                            <span class="font-bold text-white block text-sm">{{ $event->title }}</span>
                            @if($event->caption)
                            <span class="text-[11px] text-[#A1A1AA] line-clamp-1 mt-0.5">{{ $event->caption }}</span>
                            @endif
                        </td>
                        <td class="py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-zinc-800 text-[#F5D77F] border border-[#D4AF37]/30">
                                {{ $event->category_label }}
                            </span>
                        </td>
                        <td class="py-3.5 font-mono text-xs">
                            {{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('d M Y') }}
                        </td>
                        <td class="py-3.5 font-mono">
                            {{ $event->pax_count ? $event->pax_count . ' Pax' : '-' }}
                        </td>
                        <td class="py-3.5">
                            @if($event->is_featured)
                            <span class="text-[#10B981] font-bold text-xs"><i class="fa-solid fa-star"></i> Beranda</span>
                            @else
                            <span class="text-zinc-600 text-xs">-</span>
                            @endif
                        </td>
                        <td class="py-3.5 text-right space-x-2">
                            <a href="{{ route('admin.gallery.edit', $event->id) }}" 
                               class="px-3 py-1.5 rounded-lg bg-[#18181B] border border-zinc-700 text-zinc-300 hover:text-white hover:border-[#D4AF37] transition-all">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </a>
                            <form action="{{ route('admin.gallery.destroy', $event->id) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Hapus dokumentasi acara ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-500/10 border border-rose-500/30 text-rose-400 hover:bg-rose-500 hover:text-white transition-all">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-zinc-500">
                            Belum ada foto dokumentasi event di galeri.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 pt-4 border-t border-zinc-800">
            {{ $events->links() }}
        </div>
    </div>

</div>
@endsection
