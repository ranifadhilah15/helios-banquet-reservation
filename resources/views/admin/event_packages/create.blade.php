@extends('layouts.admin')

@section('title', 'Tambah Paket Hall & Banquet')
@section('header_title', 'Tambah Paket Hall & Banquet')

@section('admin_content')
<div class="max-w-3xl mx-auto">

    <div class="rounded-3xl bg-[#121214] border border-[#D4AF37]/25 p-8 shadow-2xl">
        <div class="border-b border-zinc-800 pb-5 mb-6 flex items-center justify-between">
            <div>
                <h3 class="font-['Cinzel',serif] text-xl font-bold text-white">Formulir Paket Hall &amp; Banquet</h3>
                <p class="text-xs text-[#A1A1AA] mt-1">Lengkapi rincian paket perayaan, harga per pax, dan fasilitas gedung.</p>
            </div>
            <a href="{{ route('admin.event-packages.index') }}" class="text-xs text-[#A1A1AA] hover:text-white flex items-center gap-1.5 transition-colors">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali ke Daftar</span>
            </a>
        </div>

        <form action="{{ route('admin.event-packages.store') }}" method="POST" class="space-y-6 text-xs">
            @csrf

            @if ($errors->any())
            <div class="p-4 rounded-xl bg-red-950/40 border border-red-500/40 text-red-300">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Nama Paket -->
            <div>
                <label class="block font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Nama Paket Hall *</label>
                <input type="text" name="name" value="{{ old('name') }}" required 
                       placeholder="Contoh: Royal Imperial Wedding Celebration"
                       class="w-full px-4 py-3 rounded-xl bg-[#0B0B0C] border border-zinc-700 text-white placeholder-zinc-500 focus:border-[#D4AF37] outline-none">
            </div>

            <!-- Price & Pax Range -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Harga per Tamu (Rp / Pax) *</label>
                    <div class="relative">
                        <span class="absolute left-4 top-3 text-zinc-400 font-bold">Rp</span>
                        <input type="number" name="price_per_pax" value="{{ old('price_per_pax', 250000) }}" required min="0" step="1000"
                               class="w-full pl-12 pr-4 py-3 rounded-xl bg-[#0B0B0C] border border-zinc-700 text-white font-mono font-bold text-sm focus:border-[#D4AF37] outline-none">
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Minimal Undangan (Pax) *</label>
                    <input type="number" name="min_pax" value="{{ old('min_pax', 100) }}" required min="1" max="5000"
                           class="w-full px-4 py-3 rounded-xl bg-[#0B0B0C] border border-zinc-700 text-white font-mono font-bold text-sm focus:border-[#D4AF37] outline-none">
                </div>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block font-semibold text-[#D4D4D8] mb-1.5 uppercase tracking-wider">Deskripsi &amp; Konsep Paket</label>
                <textarea name="description" rows="3" 
                          placeholder="Jelaskan kemewahan, konsep acara, dan suasana gedung yang disediakan dalam paket ini..."
                          class="w-full px-4 py-3 rounded-xl bg-[#0B0B0C] border border-zinc-700 text-white placeholder-zinc-500 focus:border-[#D4AF37] outline-none">{{ old('description') }}</textarea>
            </div>

            <!-- Fasilitas Termasuk (Line by line) -->
            <div>
                <label class="block font-semibold text-[#D4D4D8] mb-1 uppercase tracking-wider">
                    Daftar Fasilitas Gedung Termasuk (Satu per baris)
                </label>
                <span class="text-[11px] text-zinc-500 block mb-2">Tuliskan tiap fasilitas atau perlengkapan hall pada baris terpisah (tekan Enter).</span>
                <textarea name="facilities_included" rows="6" 
                          placeholder="Exclusive Grand Hall 6 Jam&#10;Full AC Central &amp; Intelligent Lighting&#10;LED Screen Videotron 6x4 Meter&#10;Sound System Line Array 15.000 Watt&#10;Panggung Pelaminan / Main Stage&#10;2 Ruang Rias VIP &amp; Bridal Suite&#10;Buku Tamu Eksklusif &amp; Meja Registrasi"
                          class="w-full px-4 py-3 rounded-xl bg-[#0B0B0C] border border-zinc-700 text-white placeholder-zinc-500 font-mono focus:border-[#D4AF37] outline-none leading-relaxed">{{ old('facilities_included') }}</textarea>
            </div>

            <!-- Status Aktif -->
            <div class="flex items-center gap-3 pt-2">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                       class="rounded border-zinc-700 bg-zinc-900 text-[#D4AF37] focus:ring-0">
                <label for="is_active" class="text-xs font-semibold text-[#D4D4D8] cursor-pointer">
                    Aktifkan paket ini di formulir pemesanan tanggal dan katalog publik
                </label>
            </div>

            <!-- Buttons -->
            <div class="pt-6 border-t border-zinc-800 flex items-center justify-end gap-3">
                <a href="{{ route('admin.event-packages.index') }}" 
                   class="px-6 py-3 rounded-full bg-zinc-800 text-zinc-300 font-semibold uppercase tracking-wider hover:bg-zinc-700 transition-colors">
                    Batal
                </a>
                <button type="submit" 
                        class="px-8 py-3 rounded-full bg-gradient-to-r from-[#F5D77F] to-[#D4AF37] text-black font-extrabold uppercase tracking-wider hover:shadow-[0_0_20px_rgba(212,175,55,0.4)] transition-all">
                    Simpan Paket Hall
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
