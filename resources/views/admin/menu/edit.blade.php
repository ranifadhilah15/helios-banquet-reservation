@extends('layouts.admin')

@section('title', 'Edit Menu Hidangan')
@section('header_title', 'Perbarui Menu Restoran')

@section('admin_content')
<div class="max-w-3xl mx-auto">
    <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/25 p-8 shadow-2xl">
        <div class="flex items-center justify-between pb-6 mb-6 border-b border-zinc-800">
            <div>
                <h2 class="font-['Cinzel',serif] text-xl font-bold text-white">Edit Menu Hidangan</h2>
                <p class="text-xs text-[#A1A1AA]">Perbarui rincian {{ $menuItem->name }}</p>
            </div>
            <a href="{{ route('admin.menu.index', array_filter(['category' => $refCategory, 'page' => $refPage, 'search' => $refSearch])).'#menu-item-'.$menuItem->id }}" class="text-xs text-[#A1A1AA] hover:text-white flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali ke Daftar
            </a>
        </div>

        <form action="{{ route('admin.menu.update', array_merge(['menu' => $menuItem->id], array_filter(['category' => $refCategory, 'page' => $refPage, 'search' => $refSearch]))) }}" method="POST" enctype="multipart/form-data" class="space-y-6 text-xs">
            @csrf
            @method('PUT')
            <input type="hidden" name="ref_category" value="{{ $refCategory }}">
            <input type="hidden" name="ref_page" value="{{ $refPage }}">
            <input type="hidden" name="ref_search" value="{{ $refSearch }}">

            @if ($errors->any())
            <div class="p-4 rounded-xl bg-red-950/40 border border-red-500/40 text-red-300">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Nama Hidangan *</label>
                    <input type="text" name="name" value="{{ old('name', $menuItem->name) }}" required
                           class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white focus:border-[#D4AF37] outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Kategori Menu *</label>
                    <select name="category" required class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white focus:border-[#D4AF37] outline-none">
                        @foreach($categories as $catKey => $catLabel)
                        <option value="{{ $catKey }}" {{ old('category', $menuItem->category) === $catKey ? 'selected' : '' }}>{{ $catLabel }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Harga (IDR) *</label>
                <div class="relative">
                    <span class="absolute left-4 top-3 text-zinc-400 font-bold">Rp</span>
                    <input type="number" step="1000" min="0" name="price" value="{{ old('price', (int)$menuItem->price) }}" required
                           class="w-full pl-12 pr-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white focus:border-[#D4AF37] outline-none font-bold text-sm">
                </div>
            </div>

            <!-- Current Image Thumbnail -->
            <div>
                <label class="block font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Foto Hidangan Saat Ini</label>
                <div class="w-32 h-20 rounded-xl overflow-hidden border border-zinc-700 bg-black mb-3">
                    <img src="{{ $menuItem->image_path ?? 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $menuItem->name }}" class="w-full h-full object-cover">
                </div>
                <input type="file" name="image" accept="image/*"
                       class="w-full px-4 py-2.5 rounded-xl bg-[#18181B] border border-zinc-700 text-zinc-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#D4AF37] file:text-black">
                <p class="text-[11px] text-[#A1A1AA] mt-1.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-wand-magic-sparkles text-[#D4AF37]"></i>
                    Gambar baru akan otomatis dikompresi ke format <strong>WebP (max 1200px, quality 80%)</strong>. Kosongkan jika tidak ingin mengganti foto.
                </p>
            </div>

            <div>
                <label class="block font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Atau Masukkan URL Gambar Pengganti</label>
                <input type="url" name="image_url" value="{{ old('image_url', str_starts_with($menuItem->image_path, 'http') ? $menuItem->image_path : '') }}"
                       class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white focus:border-[#D4AF37] outline-none font-mono">
            </div>

            <div>
                <label class="block font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Deskripsi &amp; Bahan Utama</label>
                <textarea name="description" rows="3"
                          class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white focus:border-[#D4AF37] outline-none">{{ old('description', $menuItem->description) }}</textarea>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" id="availableCheck" name="is_available" value="1" {{ old('is_available', $menuItem->is_available) ? 'checked' : '' }}
                       class="rounded border-zinc-700 bg-zinc-900 text-[#D4AF37] focus:ring-0">
                <label for="availableCheck" class="text-[#D4D4D8] cursor-pointer font-medium">
                    Menu ini aktif dan siap disajikan (Available for order)
                </label>
            </div>

            <div class="pt-6 border-t border-zinc-800 flex items-center justify-end gap-4">
                <a href="{{ route('admin.menu.index', array_filter(['category' => $refCategory, 'page' => $refPage, 'search' => $refSearch])).'#menu-item-'.$menuItem->id }}" class="px-6 py-3 rounded-full bg-zinc-800 text-zinc-300 font-semibold uppercase tracking-wider hover:bg-zinc-700 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-8 py-3 rounded-full bg-gradient-to-r from-[#F5D77F] to-[#D4AF37] text-black font-bold uppercase tracking-wider hover:shadow-[0_0_20px_rgba(212,175,55,0.4)] transition-all">
                    Perbarui Menu Hidangan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
