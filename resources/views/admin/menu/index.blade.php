@extends('layouts.admin')

@section('title', 'Manajemen Menu Restoran')
@section('header_title', 'Kelola Menu Restoran & Dining (Haute Gastronomy)')

@section('admin_content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between pb-4 border-b border-zinc-800 gap-4">
        <div>
            <h2 class="font-['Cinzel',serif] text-lg font-bold text-white">Katalog Menu &amp; Sajian Kuliner</h2>
            <p class="text-xs text-[#A1A1AA]">Daftar hidangan signature, appetizer, main course, dessert, dan beverage</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.menu.create', array_filter(['category' => $category, 'page' => request('page'), 'search' => $search])) }}" class="px-5 py-2.5 rounded-full bg-gradient-to-r from-[#F5D77F] to-[#D4AF37] text-black font-bold text-xs uppercase tracking-wider hover:shadow-[0_0_15px_rgba(212,175,55,0.4)] transition-all flex items-center gap-2">
                <i class="fa-solid fa-plus"></i>
                Tambah Menu Baru
            </a>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="rounded-2xl bg-[#121214] border border-zinc-800 p-4">
        <form method="GET" action="{{ route('admin.menu.index') }}" class="flex flex-col md:flex-row items-center gap-4 justify-between">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.menu.index', array_filter(['search' => $search])) }}" 
                   class="px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider transition-all {{ empty($category) ? 'bg-[#D4AF37] text-black' : 'bg-zinc-900 text-[#A1A1AA] hover:text-white' }}">
                    Semua
                </a>
                @foreach($categories as $catKey => $catLabel)
                <a href="{{ route('admin.menu.index', array_filter(['category' => $catKey, 'search' => $search])) }}" 
                   class="px-4 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider transition-all {{ $category === $catKey ? 'bg-[#D4AF37] text-black' : 'bg-zinc-900 text-[#A1A1AA] hover:text-white' }}">
                    {{ $catLabel }}
                </a>
                @endforeach
            </div>

            <div class="relative w-full md:w-64">
                @if($category)
                <input type="hidden" name="category" value="{{ $category }}">
                @endif
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari menu / bahan..."
                       class="w-full pl-9 pr-4 py-2 rounded-xl bg-zinc-900 border border-zinc-700 text-xs text-white placeholder-zinc-500 focus:border-[#D4AF37] outline-none">
                <i class="fa-solid fa-search absolute left-3 top-2.5 text-zinc-500 text-xs"></i>
            </div>
        </form>
    </div>

    <!-- Menu Items Table -->
    <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/20 p-6 shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-[10px] text-zinc-400 uppercase tracking-wider border-b border-zinc-800 font-['Syncopate',sans-serif]">
                        <th class="pb-3.5">Foto</th>
                        <th class="pb-3.5">Nama Hidangan</th>
                        <th class="pb-3.5">Kategori</th>
                        <th class="pb-3.5">Harga</th>
                        <th class="pb-3.5">Ketersediaan</th>
                        <th class="pb-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800 text-[#D4D4D8]">
                    @forelse($menuItems as $item)
                    <tr id="menu-item-{{ $item->id }}" class="scroll-mt-24 transition-all duration-300 {{ session('updated_item_id') == $item->id ? 'bg-[#D4AF37]/15 ring-1 ring-[#D4AF37]/50' : 'hover:bg-[#18181B]/50' }}">
                        <td class="py-3.5">
                            <div class="w-16 h-12 rounded-lg overflow-hidden border border-zinc-700 bg-black">
                                <img src="{{ $item->image_path ?? 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=800&q=80' }}" 
                                     alt="{{ $item->name }}" 
                                     class="w-full h-full object-cover">
                            </div>
                        </td>
                        <td class="py-3.5">
                            <span class="font-bold text-white block text-sm">{{ $item->name }}</span>
                            @if($item->description)
                            <span class="text-[11px] text-[#A1A1AA] line-clamp-1 mt-0.5">{{ $item->description }}</span>
                            @endif
                        </td>
                        <td class="py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-zinc-800 text-[#F5D77F] border border-[#D4AF37]/30">
                                {{ $item->category_label }}
                            </span>
                        </td>
                        <td class="py-3.5 font-bold text-[#F5D77F] text-sm">
                            Rp {{ number_format($item->price, 0, ',', '.') }}
                        </td>
                        <td class="py-3.5">
                            @if($item->is_available)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#10B981]/15 text-[#34D399] border border-[#10B981]/30">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#10B981] animate-pulse"></span>
                                Tersedia
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-red-950/40 text-red-400 border border-red-800/40">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                Habis
                            </span>
                            @endif
                        </td>
                        <td class="py-3.5 text-right space-x-2">
                            <a href="{{ route('admin.menu.edit', array_merge(['menu' => $item->id], array_filter(['category' => $category, 'page' => request('page'), 'search' => $search]))) }}" class="p-2 rounded-lg bg-zinc-800 hover:bg-[#D4AF37] hover:text-black text-zinc-300 transition-colors inline-block" title="Edit Menu">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <form action="{{ route('admin.menu.destroy', array_merge(['menu' => $item->id], array_filter(['category' => $category, 'page' => request('page'), 'search' => $search]))) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus menu hidangan {{ addslashes($item->name) }}?')">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="ref_category" value="{{ $category }}">
                                <input type="hidden" name="ref_page" value="{{ request('page') }}">
                                <input type="hidden" name="ref_search" value="{{ $search }}">
                                <button type="submit" class="p-2 rounded-lg bg-zinc-800 hover:bg-red-600 text-zinc-300 hover:text-white transition-colors" title="Hapus Menu">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-zinc-500">
                            <i class="fa-solid fa-utensils text-3xl mb-3 block text-zinc-600"></i>
                            Belum ada data menu hidangan. Silakan tambahkan menu baru.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 pt-4 border-t border-zinc-800">
            {{ $menuItems->links() }}
        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.location.hash) {
            const target = document.querySelector(window.location.hash);
            if (target) {
                setTimeout(function () {
                    target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }, 100);
            }
        }
    });
</script>
@endsection
