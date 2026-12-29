@extends('layouts.admin')

@section('title', 'Edit Event - ' . $event->title)
@section('header_title', 'Perbarui Dokumentasi Event')

@section('admin_content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="pb-4 border-b border-zinc-800">
        <a href="{{ route('admin.gallery.index') }}" class="inline-flex items-center gap-2 text-xs text-[#A1A1AA] hover:text-white transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Galeri
        </a>
    </div>

    <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/30 p-8 shadow-2xl">
        <h2 class="font-['Cinzel',serif] text-lg font-bold text-white mb-6 pb-3 border-b border-zinc-800">
            Edit Dokumentasi: {{ $event->title }}
        </h2>

        @if($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-rose-500/15 border border-rose-500/40 text-rose-300 text-xs">
            @foreach($errors->all() as $error)
                <p class="flex items-center gap-2"><i class="fa-solid fa-circle-xmark"></i> {{ $error }}</p>
            @endforeach
        </div>
        @endif

        <form action="{{ route('admin.gallery.update', $event->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5 text-xs">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Judul Acara *</label>
                <input type="text" name="title" value="{{ old('title', $event->title) }}" required
                       class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white focus:border-[#D4AF37] outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Kategori *</label>
                    <select name="category" required class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white focus:border-[#D4AF37] outline-none">
                        <option value="WEDDING" {{ $event->category === 'WEDDING' ? 'selected' : '' }}>Wedding &amp; Engagement</option>
                        <option value="CORPORATE" {{ $event->category === 'CORPORATE' ? 'selected' : '' }}>Corporate Gathering</option>
                        <option value="BIRTHDAY" {{ $event->category === 'BIRTHDAY' ? 'selected' : '' }}>Birthday &amp; Anniversary</option>
                        <option value="GALA_DINNER" {{ $event->category === 'GALA_DINNER' ? 'selected' : '' }}>Gala Dinner</option>
                        <option value="OTHER" {{ $event->category === 'OTHER' ? 'selected' : '' }}>Special Events</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Tanggal Acara *</label>
                    <input type="date" name="event_date" value="{{ old('event_date', $event->event_date->format('Y-m-d')) }}" required
                           class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white focus:border-[#D4AF37] outline-none">
                </div>

                <div>
                    <label class="block font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Jumlah Pax Tamu</label>
                    <input type="number" min="1" name="pax_count" value="{{ old('pax_count', $event->pax_count) }}"
                           class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white focus:border-[#D4AF37] outline-none">
                </div>
            </div>

            <!-- Current Image Thumbnail -->
            <div>
                <label class="block font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Foto Saat Ini</label>
                <div class="w-32 h-20 rounded-xl overflow-hidden border border-zinc-700 bg-black mb-3">
                    <img src="{{ $event->image_path }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
                </div>
                <input type="file" name="image" accept="image/*"
                       class="w-full px-4 py-2.5 rounded-xl bg-[#18181B] border border-zinc-700 text-zinc-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#D4AF37] file:text-black">
                <p class="text-[11px] text-[#A1A1AA] mt-1.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-wand-magic-sparkles text-[#D4AF37]"></i>
                    Gambar baru akan otomatis dikonversi ke format <strong>WebP (max 1920px, quality 80%)</strong>. Kosongkan jika tidak ingin mengganti gambar.
                </p>
            </div>

            <div>
                <label class="block font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Atau Masukkan URL Gambar Pengganti</label>
                <input type="url" name="image_url" value="{{ old('image_url', str_starts_with($event->image_path, 'http') ? $event->image_path : '') }}"
                       class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white focus:border-[#D4AF37] outline-none font-mono">
            </div>

            <div>
                <label class="block font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Deskripsi &amp; Narasi Acara</label>
                <textarea name="caption" rows="3"
                          class="w-full px-4 py-3 rounded-xl bg-[#18181B] border border-zinc-700 text-white focus:border-[#D4AF37] outline-none">{{ old('caption', $event->caption) }}</textarea>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" id="featuredCheck" name="is_featured" value="1" {{ old('is_featured', $event->is_featured) ? 'checked' : '' }}
                       class="rounded border-zinc-700 bg-zinc-900 text-[#D4AF37] focus:ring-0">
                <label for="featuredCheck" class="text-[#D4D4D8] cursor-pointer font-medium">
                    Tampilkan sebagai Event Unggulan (Featured) di Halaman Beranda
                </label>
            </div>

            <div class="pt-5 border-t border-zinc-800 flex justify-end gap-3">
                <a href="{{ route('admin.gallery.index') }}" class="px-5 py-3 rounded-xl bg-zinc-800 text-zinc-300 font-semibold uppercase tracking-wider">
                    Batal
                </a>
                <button type="submit" class="px-7 py-3 rounded-xl bg-gradient-to-r from-[#F5D77F] to-[#D4AF37] text-black font-bold uppercase tracking-wider hover:shadow-[0_0_20px_rgba(212,175,55,0.4)] transition-all">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
