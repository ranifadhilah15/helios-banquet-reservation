@extends('layouts.admin')

@section('title', 'Tambah Paket Dining Restoran Baru')
@section('header_title', 'Tambah Paket Dining Restoran')

@section('admin_content')
<div class="max-w-3xl">

    <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/25 p-8 shadow-2xl">
        <div class="border-b border-zinc-800 pb-4 mb-6 flex items-center justify-between">
            <h3 class="font-['Cinzel',serif] text-xl font-bold text-white">Formulir Tambah Paket Dining</h3>
            <a href="{{ route('admin.dining-packages.index') }}" class="text-xs text-zinc-400 hover:text-white flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>

        <form action="{{ route('admin.dining-packages.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Name -->
            <div>
                <label class="block text-xs font-semibold text-zinc-300 uppercase tracking-wider mb-1.5">Nama Paket Dining *</label>
                <input type="text" name="name" value="{{ old('name') }}" required 
                       placeholder="Contoh: Romantic Candlelight Dinner for Two"
                       class="w-full px-4 py-3 rounded-xl bg-[#0B0B0C] border border-zinc-700 text-white text-xs focus:border-[#D4AF37] outline-none">
                @error('name') <span class="text-xs text-rose-400 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Price & Pax Range -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-zinc-300 uppercase tracking-wider mb-1.5">Harga Paket (Rp) *</label>
                    <input type="number" name="price" value="{{ old('price', 1500000) }}" required min="0" step="10000"
                           class="w-full px-4 py-3 rounded-xl bg-[#0B0B0C] border border-zinc-700 text-white text-xs focus:border-[#D4AF37] outline-none">
                    @error('price') <span class="text-xs text-rose-400 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-300 uppercase tracking-wider mb-1.5">Minimal Tamu (Pax) *</label>
                    <input type="number" name="min_pax" value="{{ old('min_pax', 2) }}" required min="1" max="50"
                           class="w-full px-4 py-3 rounded-xl bg-[#0B0B0C] border border-zinc-700 text-white text-xs focus:border-[#D4AF37] outline-none">
                    @error('min_pax') <span class="text-xs text-rose-400 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-300 uppercase tracking-wider mb-1.5">Maksimal Tamu (Pax) *</label>
                    <input type="number" name="max_pax" value="{{ old('max_pax', 2) }}" required min="1" max="50"
                           class="w-full px-4 py-3 rounded-xl bg-[#0B0B0C] border border-zinc-700 text-white text-xs focus:border-[#D4AF37] outline-none">
                    @error('max_pax') <span class="text-xs text-rose-400 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Description -->
            <div>
                <label class="block text-xs font-semibold text-zinc-300 uppercase tracking-wider mb-1.5">Deskripsi Paket</label>
                <textarea name="description" rows="3" placeholder="Jelaskan daya tarik, suasana, dan keistimewaan paket dining ini..."
                          class="w-full px-4 py-3 rounded-xl bg-[#0B0B0C] border border-zinc-700 text-white text-xs placeholder-zinc-500 focus:border-[#D4AF37] outline-none">{{ old('description') }}</textarea>
                @error('description') <span class="text-xs text-rose-400 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Inclusions (Line by Line) -->
            <div>
                <label class="block text-xs font-semibold text-zinc-300 uppercase tracking-wider mb-1">
                    Daftar Hidangan &amp; Layanan Termasuk (Satu per baris)
                </label>
                <span class="text-[11px] text-zinc-500 block mb-2">Tuliskan tiap hidangan atau fasilitas pada baris terpisah (tekan Enter).</span>
                <textarea name="menu_inclusions" rows="5" placeholder="Contoh:&#10;Welcome Signature: 2x Golden Lion Mocktail&#10;Amuse-Bouche & Foie Gras&#10;Main Course: 2x Wagyu Beef Tenderloin MBS 8+&#10;Dessert: Valrhona Dark Chocolate Sphere&#10;Dekorasi Meja Romantis & Lilin"
                          class="w-full px-4 py-3 rounded-xl bg-[#0B0B0C] border border-zinc-700 text-white text-xs placeholder-zinc-500 font-mono focus:border-[#D4AF37] outline-none">{{ old('menu_inclusions') }}</textarea>
                @error('menu_inclusions') <span class="text-xs text-rose-400 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Image URL -->
            <div>
                <label class="block text-xs font-semibold text-zinc-300 uppercase tracking-wider mb-1.5">URL Foto Paket (Unsplash / CDN)</label>
                <input type="url" name="image_url" value="{{ old('image_url') }}" 
                       placeholder="https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1200&q=80"
                       class="w-full px-4 py-3 rounded-xl bg-[#0B0B0C] border border-zinc-700 text-white text-xs focus:border-[#D4AF37] outline-none">
                @error('image_url') <span class="text-xs text-rose-400 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Active Checkbox -->
            <div class="flex items-center gap-3">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                       class="rounded border-zinc-700 bg-[#0B0B0C] text-[#D4AF37] focus:ring-0">
                <label for="is_active" class="text-xs font-semibold text-zinc-300 cursor-pointer">
                    Aktifkan paket ini di halaman publik restoran
                </label>
            </div>

            <!-- Buttons -->
            <div class="pt-4 border-t border-zinc-800 flex items-center justify-end gap-3">
                <a href="{{ route('admin.dining-packages.index') }}" class="px-5 py-2.5 rounded-full bg-zinc-800 text-zinc-400 hover:text-white text-xs font-bold uppercase">
                    Batal
                </a>
                <button type="submit" class="px-7 py-3 rounded-full bg-gradient-to-r from-[#F5D77F] to-[#D4AF37] text-black font-extrabold text-xs uppercase tracking-wider shadow-md hover:shadow-xl transition-all">
                    Simpan Paket Dining
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
