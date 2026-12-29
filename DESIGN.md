# DESIGN SYSTEM & UI/UX SPECIFICATION
## HELIOS Restaurant & Banquet Hall Reservation System

---

## 1. Identitas Brand & Filosofi Desain

### 1.1 Analisis Logo HELIOS ("LUCK & LIBARE")
Berdasarkan berkas [logo.png](file:///d:/laragon/www/Sistem-reservasi-Restoran/logo.png):
*   **Emblem Utama:** Simbol kepala singa geometris (*stylized lion head*) berbentuk susunan pita bergelombang (*ribbon waves*) bernuansa emas berkilau (*metallic gold*). Melambangkan kemegahan, kehangatan mentari (*Helios*), prestise, keberanian, dan standar pelayanan bintang lima.
*   **Tipografi Brand:**
    *   **"HELIOS"**: Karakter *ultra-wide geometric display sans-serif*, bernuansa modern-futuristik namun tetap mencerminkan kemewahan aristokrat (*regal & avant-garde*).
    *   **"LUCK & LIBARE"**: Huruf kapital ramping (*light/regular sans-serif*) dengan *letter-spacing* yang sangat lebar (*ultra-wide tracking*).
*   **Kesan Visual (Brand Mood):** *Timeless Luxury, Ultra-Premium, Warm Elegance, Dark Opulence, High-End Hospitality*.

### 1.2 Konsep UI: "Modern Royale Dark Luxury"
Untuk menciptakan impresi yang mengesankan (*WOW effect*), seluruh antarmuka web mengusung tema **Dark Luxury** dengan aksen **Champagne & Imperial Gold**:
1.  **Latar Belakang Obsidian & Deep Charcoal:** Menggantikan warna putih polos dengan gradasi hitam marmer dan abu-abu gelap, memberikan panggung sempurna bagi kilau emas dan foto-foto banquet hall.
2.  **Gold Foil & Warm Illumination:** Aksen garis tipis (*subtle border*), gradasi tombol emas berkilau (*metallic sheen*), dan efek cahaya halus (*gold ambient glow*).
3.  **Glassmorphism & Depth:** Penggunaan *backdrop-blur* 16px–24px pada panel navigasi dan kartu konten di atas latar belakang bertekstur halus.

---

## 2. Sistem Warna (Color Palette & Tokens)

Palet warna diekstraksi langsung dari spektrum kilau logo emas dan latar gelap marmer.

```
       [ SPEKTRUM WARNA UTAMA HELIOS ]
 ┌─────────────────┬─────────────────┬─────────────────┐
 │   Helios Gold   │  Deep Obsidian  │   Rich Velvet   │
 │     #D4AF37     │     #0B0B0C     │     #121214     │
 └─────────────────┴─────────────────┴─────────────────┘
 ┌─────────────────┬─────────────────┬─────────────────┐
 │ Champagne Light │  Muted Bronze   │  Ivory Neutral  │
 │     #F5D77F     │     #997A2E     │     #F4F4F5     │
 └─────────────────┴─────────────────┴─────────────────┘
```

### 2.1 Brand Primary (Helios Gold Spectrum)
| Token Name | Hex Code | Deskripsi & Penggunaan |
| :--- | :--- | :--- |
| `gold-50` | `#FAF5E8` | Highlight terang ekstrem, kilau pantulan (*specular reflection*). |
| `gold-100` | `#F5E8C7` | Background badge aktif, hover pada menu item sekunder. |
| `gold-200` | `#F5D77F` | Gradasi highlight tombol emas, teks aksen terang. |
| `gold-300` | `#E5C158` | State hover tombol primer, ikon aktif, garis pemisah halus. |
| **`gold-400`** *(Primary)* | **`#D4AF37`** | **Warna Emas Inti Logo HELIOS:** Tombol utama, border aktif, header aksen. |
| `gold-500` | `#C5A059` | Border kartu default, teks harga, label formulir fokus. |
| `gold-600` | `#997A2E` | Gradasi bayangan emas, border sekunder pada komponen gelap. |
| `gold-700` | `#7A5F1C` | Elemen dekoratif latar belakang (*subtle glow*). |
| `gold-800` | `#4E3C0F` | Background badge gelap beraksen emas (*pill tag*). |
| `gold-900` | `#2D2307` | Latar belakang container kartu eksklusif (*dark gold tint*). |

### 2.2 Background & Neutrals (Obsidian & Charcoal)
| Token Name | Hex Code | Deskripsi & Penggunaan |
| :--- | :--- | :--- |
| **`bg-canvas`** | **`#0B0B0C`** | Latar belakang utama seluruh halaman (*true obsidian black*). |
| **`bg-surface`** | **`#121214`** | Latar kartu (*card*), modal popup, dan panel admin. |
| **`bg-surface-elevated`** | **`#1A1A1E`** | State hover kartu, dropdown menu, bar navigasi melayang (*sticky navbar*). |
| `border-subtle` | `rgba(212, 175, 55, 0.15)` | Garis batas tipis emas transparan (*delicate luxury border*). |
| `border-prominent` | `rgba(212, 175, 55, 0.40)` | Border fokus input, kartu terpilih (*selected package*). |
| `text-primary` | `#F4F4F5` | Teks utama, judul, paragraf tubuh (*warm off-white/ivory*). |
| `text-muted` | `#A1A1AA` | Sub-judul, metadata, placeholder input, tanggal acara. |
| `text-gold` | `#E5C158` | Teks aksen, label harga, status aktif, angka statistik. |

### 2.3 Semantic & Calendar Status Colors
Digunakan secara konsisten pada **Kalender Ketersediaan**, status reservasi, dan panel admin:
| Status | Background | Text / Border | Keterangan & Makna |
| :--- | :--- | :--- | :--- |
| **AVAILABLE** | `rgba(16, 185, 129, 0.15)` | `#34D399` | **Hijau Zamrud:** Tanggal/sesi kosong, interaktif & dapat diklik. |
| **BOOKED** | `rgba(239, 68, 68, 0.18)` | `#F87171` | **Merah Crimson:** Tanggal/sesi telah terkunci permanen, disabled. |
| **BLOCKED_MANUAL** | `rgba(113, 113, 122, 0.2)` | `#71717A` | **Abu-abu Gelap:** Ditutup manual (maintenance/acara internal). |
| **PENDING_HOLD** | `rgba(245, 158, 11, 0.18)` | `#FBBF24` | **Kuning Amber:** Sedang ditahan (*hold 24 jam*), menunggu verifikasi DP. |

### 2.4 Gradient Presets
*   **Gold Foil Gradient (Tombol & Badge):**  
    `linear-gradient(135deg, #F5D77F 0%, #D4AF37 50%, #997A2E 100%)`
*   **Gold Foil Hover:**  
    `linear-gradient(135deg, #FFF0B8 0%, #E5C158 50%, #B8923A 100%)`
*   **Dark Surface Vignette:**  
    `radial-gradient(circle at 50% 0%, rgba(212, 175, 55, 0.08) 0%, rgba(11, 11, 12, 0.95) 75%)`
*   **Card Glass Gradient:**  
    `linear-gradient(180deg, rgba(26, 26, 30, 0.75) 0%, rgba(18, 18, 20, 0.85) 100%)`

---

## 3. Tipografi (Typography System)

Mengadopsi karakteristik tipografi logo: **Display Elegan, Proporsi Melebar (Wide Tracking), dan Keterbacaan Sempurna**.

```
    [ FONT PAIRING HELIOS ]
┌────────────────────────────────────────┐
│  Headings & Hero: "Cinzel"             │  -> Klasik, Aristokrat, Kemegahan Kerajaan
│  Logo & Sub-Brand: "Syncopate" / Wide  │  -> Geometric Wide Display (Sesuai Logo)
│  Body Text & UI: "Plus Jakarta Sans"   │  -> Modern, Bersih, Keterbacaan Tinggi
└────────────────────────────────────────┘
```

### 3.1 Font Family Hierarchy
1.  **Brand Display & Subtitle (Mengikuti Logo HELIOS):**
    *   **Font:** `Syncopate` (Google Fonts) atau `Cinzel Decorative`
    *   **Karakteristik:** Huruf kapital, melebar (*extended*), `letter-spacing: 0.25em` s/d `0.4em`.
    *   **Penerapan:** Logo text, sub-title section, tagline *"LUCK & LIBARE"*, badge kategori eksklusif.
2.  **Section Headings (H1, H2, H3):**
    *   **Font:** `Cinzel` (Google Fonts)
    *   **Karakteristik:** Serif proporsional klasik bergaya arsitektur Romawi megah. Menghadirkan wibawa dan kelas tersendiri bagi hotel & banquet hall bintang lima.
3.  **Body Text, Form Inputs, & Dashboard (UI):**
    *   **Font:** `Plus Jakarta Sans` (Google Fonts)
    *   **Karakteristik:** Sans-serif modern bergeometri bersih, sangat nyaman dibaca pada layar gelap (*high contrast ratio*).
4.  **Nomor & Mata Uang (Pricing, Calendar, Counter):**
    *   **Font:** `Plus Jakarta Sans` dengan fitur OpenType `font-variant-numeric: tabular-nums` agar sejajar rapi.

### 3.2 Type Scale (Skala Ukuran Huruf)
| Level | Font Family | Size (Desktop / Mobile) | Weight | Line Height | Letter Spacing |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Display H1** | `Cinzel` | `56px` / `36px` | 700 (Bold) | `1.15` | `0.05em` |
| **Section H2** | `Cinzel` | `40px` / `28px` | 600 (SemiBold) | `1.2` | `0.04em` |
| **Card H3** | `Cinzel` | `24px` / `20px` | 600 (SemiBold) | `1.3` | `0.02em` |
| **Subtitle/Kicker** | `Syncopate` | `13px` / `11px` | 700 (Bold) | `1.4` | **`0.35em` (Ultra-wide)** |
| **Body Large** | `Plus Jakarta Sans` | `18px` / `16px` | 400 (Regular) | `1.6` | Normal |
| **Body Base** | `Plus Jakarta Sans` | `15px` / `14px` | 400 (Regular) | `1.5` | Normal |
| **Caption / Small** | `Plus Jakarta Sans` | `13px` / `12px` | 500 (Medium) | `1.4` | `0.01em` |
| **Button Text** | `Plus Jakarta Sans` | `14px` / `14px` | 600 (SemiBold) | `1.0` | `0.08em` (Uppercase) |

---

## 4. Komponen UI & Desain Sistem (UI Kit)

### 4.1 Buttons (Tombol Interaktif)

```
[ Primary Gold ]      [ Secondary Outline ]     [ WhatsApp Action ]
┌──────────────┐      ┌───────────────────┐     ┌─────────────────┐
│ LOCK TANGGAL │      │   LIHAT DETAIL    │     │  HUBUNGI ADMIN  │
└──────────────┘      └───────────────────┘     └─────────────────┘
 (Gradient Gold)        (Thin Gold Border)        (Emerald Green)
```

1.  **Primary Button (Gold Sheen):**
    *   *Base:* Background `Gold Foil Gradient`, teks hitam pekat `#0B0B0C`, `font-weight: 600`, sudut membulat elegan (`rounded-full` atau `rounded-lg`).
    *   *Effects:* Box shadow hangat `0 4px 20px rgba(212, 175, 55, 0.35)`.
    *   *Hover State:* Transform `translateY(-2px)`, shadow meluas `0 6px 28px rgba(212, 175, 55, 0.5)`.
2.  **Secondary Button (Outline Gold):**
    *   *Base:* Background transparan, border `1.5px solid rgba(212, 175, 55, 0.6)`, teks `#F5D77F`.
    *   *Hover State:* Background `rgba(212, 175, 55, 0.1)`, border `#D4AF37`.
3.  **WhatsApp CTA Button:**
    *   *Base:* Emerald green `#25D366` dengan aksen putih, ikon WhatsApp resmi.
    *   *Penerapan:* Direct redirect pada submit formulir dan tombol melayang (*floating CTA*).

### 4.2 Cards & Surface Containers
*   **Glassmorphic Dark Card:**
    *   Latar belakang: `rgba(18, 18, 20, 0.75)` dengan `backdrop-filter: blur(16px)`.
    *   Border: `1px solid rgba(212, 175, 55, 0.18)`.
    *   Radius: `16px` (`rounded-2xl`).
    *   *Hover Effect:* Border menyala menjadi `rgba(212, 175, 55, 0.5)` disertai transisi elevasi halus.
*   **Gold Accent Bar:** Garis tipis 2px di atas kartu paket unggulan (*Featured Package*) dengan warna `#D4AF37`.

### 4.3 Formulir Input & Kontrol
*   **Field Input & Select:**
    *   Background: `#151518`.
    *   Border: `1px solid #27272A`.
    *   Teks: `#F4F4F5`, placeholder `#71717A`.
    *   *Focus State:* Border `#D4AF37`, ring cahaya halus `0 0 0 3px rgba(212, 175, 55, 0.2)`.
*   **Radio Pill (Pilihan Sesi & Opsi Reservasi):**
    *   Kondisi tidak aktif: Background `#18181B`, border `#27272A`.
    *   Kondisi aktif (*Checked*): Background `rgba(212, 175, 55, 0.12)`, border `#D4AF37`, teks `#F5D77F`, centang emas.

---

## 5. Tata Letak Halaman (Page Layout Specifications)

### 5.1 Halaman Publik (Customer Frontend)

```
┌──────────────────────────────────────────────────────────────┐
│  [HELIOS LOGO]      Home   Banquet   Menu   Gallery   [BOOK] │ <- Glassmorphic Navbar
├──────────────────────────────────────────────────────────────┤
│                                                              │
│                      H  E  L  I  O  S                        │
│                   - LUCK & LIBARE -                          │
│                                                              │
│           Elegansi Tanpa Batas untuk Momen Terbaik           │
│        [ Cek Ketersediaan Tanggal ]   [ Jelajahi Paket ]     │ <- Hero Section
│                                                              │
├──────────────────────────────────────────────────────────────┤
│  OVERVIEW BANQUET HALL (Foto 360, Spesifikasi Pax, Fasilitas)│
├──────────────────────────────────────────────────────────────┤
│  KALENDER KETERSEDIAAN REAL-TIME (Interactive Month & Slot)  │
├──────────────────────────────────────────────────────────────┤
│  PAKET EVENT & BANQUET (Wedding, Corporate, Gala)            │
├──────────────────────────────────────────────────────────────┤
│  SHOWCASE DOKUMENTASI EVENT (Filter Kategori & Grid Galeri)  │
├──────────────────────────────────────────────────────────────┤
│  MENU HIGHLIGHT RESTORAN (Signature Dishes & Beverages)      │
├──────────────────────────────────────────────────────────────┤
│  FOOTER (Lokasi Maps, Jam Operasional, Kontak & Medsos)      │
└──────────────────────────────────────────────────────────────┘
```

#### A. Navigation Bar (Sticky Glassmorphic)
*   **Struktur:** Logo HELIOS (Emblem Singa Emas + Tulisan) di sisi kiri, menu navigasi (*Home, Banquet Hall, Packages, Gallery, Dining Menu*) di tengah, dan tombol aksi cepat *"Reservasi Sekarang"* beraksen emas di kanan.
*   **Perilaku:** Saat di-scroll, bar tetap melayang (*sticky*) dengan efek blur kaca gelap (`backdrop-blur-md bg-black/80 border-b border-gold-500/20`).

#### B. Hero Section
*   **Visual:** Video latar sinematik gerak lambat (*slow-motion loop*) interior banquet hall berpenerangan temaram hangat (*warm ambient lighting*), dilapisi overlay gelap 60%.
*   **Typography:**
    *   Kicker: `LUCK & LIBARE` (`Syncopate`, spasi renggang).
    *   Title: `Kemewahan Aristokrat untuk Momen Abadi Anda` (`Cinzel`, 56px).
    *   Sub-title: Deskripsi kapasitas 100 s/d 1.000 tamu, sistem pencahayaan pintar, dan sajian kuliner kelas dunia.
*   **CTA Ganda:**
    1.  Tombol Primer: *"Cek Kalender Ketersediaan"* (Scroll halus ke modul kalender).
    2.  Tombol Sekunder: *"Virtual Tour & Rincian Hall"*.

#### C. Overview Banquet Hall & Spesifikasi
*   **Grid Spesifikasi Fasilitas (4 Pilar Kartu):**
    1.  *Kapasitas Pax:* Standing Party 1.000 pax / Round Table 450 pax.
    2.  *Sistem Audio Visual:* Line-array sound system, LED Wall P2.5 8x4 meter.
    3.  *Pencahayaan:* Ambient mood lighting, intelligent moving heads.
    4.  *Ruang Pendukung:* VIP Holding Room, Bridal Suite, Kitchenette khusus katering.

#### D. Modul Kalender Ketersediaan Real-Time (Fitur Utama F-04)
*   **Navigasi Bulan:** Tombol navigasi bulan sebelumnya dan berikutnya dengan indikator tahun.
*   **Tampilan Sel Kalender:**
    *   Setiap kotak tanggal menampilkan angka hari dan **3 Dot Indikator Sesi**:
        *   Dot 1: *Morning* (08.00 - 14.00)
        *   Dot 2: *Evening* (16.00 - 22.00)
        *   Dot 3: *Full Day* (08.00 - 22.00)
    *   Warna Dot: Hijau (`AVAILABLE`), Merah (`BOOKED`), Abu-abu (`BLOCKED`), Kuning (`HOLD`).
*   **Panel Seleksi Sesi (Samping Kalender):**
    *   Ketika tanggal diklik, kartu di samping kalender menampilkan rincian status per sesi.
    *   Customer memilih salah satu sesi yang berstatus `AVAILABLE`.
    *   Tombol *"Lanjut ke Formulir Reservasi"* aktif secara dinamis.

#### E. Formulir Reservasi Multi-Step (Fitur Utama F-05)
Ditampilkan dalam bentuk modal layar penuh atau kartu formulir interaktif:
*   **Step Progress Tracker:** 4 langkah dengan garis progres berhias emas:
    1.  *01. Informasi Kontak:* Nama Lengkap, Nomor WhatsApp, Alamat Email, Asal Instansi/Perusahaan.
    2.  *02. Detail Acara:* Tanggal & Sesi (terkunci dari pilihan kalender), Jenis Acara (Pernikahan, Rapat Bisnis, Gala), Estimasi Pax, Pilihan Paket Menu.
    3.  *03. Opsi Reservasi:*
        *   **Opsi A — Lock Tanggal (Hold 24 Jam):** Mengamankan jadwal tanggal, diprioritaskan untuk proses DP.
        *   **Opsi B — Tanya & Konsultasi:** Inkuiri umum dan penyesuaian anggaran.
    4.  *04. Catatan & Konfirmasi:* Kebutuhan teknis tambahan, ringkasan data, konfirmasi persetujuan syarat & ketentuan.
*   **Submit Action:**
    *   Tombol *"Kirim Reservasi & Hubungi WhatsApp"* memicu penyimpanan data ke database.
    *   Muncul animasi centang emas sukses (*Gold Checkmark Animation*).
    *   Tab baru terbuka otomatis ke nomor WhatsApp Admin membawa draf pesanan rapi.
    *   *Fallback Modal:* Menampilkan tombol cadangan jika peramban memblokir popup.

#### F. Showcase Galeri & Event (Fitur F-03)
*   **Filter Kategori Tabs:** `Semua Acara` | `Wedding & Engagement` | `Corporate Gathering` | `Birthday & Anniversary` | `Gala Dinner`.
*   **Grid Galeri:** Tata letak *masonry* responsif.
*   **Hover Overlay:** Saat kursor melintas di atas foto, muncul lapisan gelap dengan bingkai emas tipis, menampilkan Judul Acara, Tanggal, dan Jumlah Pax.
*   **Lightbox Popup:** Klik pada gambar membuka mode pratinjau resolusi tinggi.

---

### 5.2 Halaman Back-Office (Admin Dashboard)

```
┌──────────────────┬───────────────────────────────────────────────────────────┐
│  HELIOS ADMIN    │  [Search...]                  Admin Restoran (Doni) [v]   │
├──────────────────┼───────────────────────────────────────────────────────────┤
│  [+] Dashboard   │  RINGKASAN STATISTIK OPERASIONAL                          │
│  [o] Reservasi   │  ┌──────────────┐ ┌──────────────┐ ┌────────────────────┐ │
│  [#] Kalender    │  │ 12 PENDING   │ │ 38 CONFIRMED │ │ RP 485.000.000     │ │
│  [ ] Galeri      │  └──────────────┘ └──────────────┘ └────────────────────┘ │
│  [$] Pembayaran  │                                                           │
│  [*] Menu Resto  │  TABEL DATA INKUIRI & RESERVASI TERBARU                   │
│  [-] Logout      │  [Filter Status: Semua] [Pencarian: Nama/Kode...]         │
│                  │  ┌────────┬──────────────┬────────────┬────────┬────────┐ │
│                  │  │ KODE   │ KUSTOMER     │ TGL ACARA  │ STATUS │ AKSI   │ │
│                  │  ├────────┼──────────────┼────────────┼────────┼────────┤ │
│                  │  │ #HL-01 │ Siska Amelia │ 20 Nov '26 │ PENDING│ [Opsi] │ │
│                  │  └────────┴──────────────┴────────────┴────────┴────────┘ │
└──────────────────┴───────────────────────────────────────────────────────────┘
```

#### A. Sidebar Navigasi
*   Warna: `#0E0E10` dengan border kanan `1px solid rgba(212, 175, 55, 0.15)`.
*   Header: Logo HELIOS versi ringkas beraksen emas.
*   Menu: Ikon minimalis dengan label tegas. Menu aktif memiliki latar `rgba(212, 175, 55, 0.1)` dan garis vertikal emas 3px di sisi kiri.

#### B. Manajemen Reservasi & Sinkronisasi Kalender
*   Tabel data dengan status badge warna-warni:
    *   `PENDING` (Kuning Amber)
    *   `CONFIRMED` (Hijau Zamrud)
    *   `CANCELLED` (Merah Muted)
*   *Action Quick Switch:* Admin dapat mengubah status secara langsung. Ketika diklik `CONFIRMED`, sistem memunculkan konfirmasi dialog:  
    *"Konfirmasi reservasi ini? Tanggal 2026-11-20 (Evening) akan otomatis terkunci sebagai BOOKED di kalender publik."*

#### C. Manual Calendar Blocker (Fitur F-08)
*   Antarmuka kalender khusus admin.
*   Admin dapat memilih rentang tanggal atau sesi tunggal, memilih alasan (*Maintenance, Libur Operasional, Acara Internal Owner*), dan menekan tombol *"Kunci Tanggal"*.
*   Tanggal seketika berwarna abu-abu gelap dengan label `BLOCKED_MANUAL`.

#### D. CRUD Galeri & Kompresi Gambar (Fitur F-09)
*   Area *drag-and-drop* berkas gambar dengan pratinjau thumbnail instan.
*   Indikator proses kompresi otomatis ke format WebP.
*   Formulir input judul event, tanggal pelaksanaan, kategori, dan opsi toggle *"Jadikan Featured di Beranda"*.

---

## 6. Micro-Interactions & Animasi

1.  **Gold Shimmer Button Effect:**  
    Garis kilau cahaya tipis yang melintas menyamping secara periodik setiap 4 detik pada tombol primer CTA.
2.  **Card Elevation & Border Glow:**  
    Saat kartu paket banquet disorot (*hover*), kartu sedikit terangkat `-4px`, dan bayangan cahaya emas lembut (`box-shadow: 0 10px 30px rgba(212, 175, 55, 0.25)`) menyala perlahan.
3.  **Calendar Pulse Effect:**  
    Sesi yang berstatus `AVAILABLE` memiliki indikator dot hijau dengan animasi kedipan lambat (*gentle pulse*), menandakan ketersediaan langsung.
4.  **Multi-Step Slide Transition:**  
    Peralihan antar-langkah pada formulir reservasi menggunakan transisi geser halus (*slide & fade-in* 250ms), memberikan kesan aplikasi yang responsif dan gesit.

---

## 7. Responsivitas & Breakpoints

*   **Mobile (< 768px):**
    *   Navigasi bertransformasi menjadi *fullscreen slide-in drawer* berlatar hitam marmer.
    *   Kalender ketersediaan beralih dari tampilan matriks lebar menjadi kartu vertikal yang mudah disentuh dengan jari (*touch-friendly 44px hit-target*).
    *   Formulir multi-step tampil satu kolom penuh.
*   **Tablet (768px – 1024px):**
    *   Kalender dan panel seleksi sesi tersusun dalam layout 2 kolom proporsional.
*   **Desktop (> 1024px):**
    *   Tampilan penuh dengan grid maksimal `1280px` terpusat (*container center*), menyajikan foto arsitektur banquet hall secara megah.

---

## 8. Snippet Konfigurasi Tailwind CSS (Panduan Implementasi)

Pengembang dapat menyalin konfigurasi tema berikut ke dalam berkas `tailwind.config.js`:

```javascript
/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        helios: {
          canvas: '#0B0B0C',
          surface: '#121214',
          elevated: '#1A1A1E',
          gold: {
            50: '#FAF5E8',
            100: '#F5E8C7',
            200: '#F5D77F',
            300: '#E5C158',
            400: '#D4AF37', // Brand Primary Gold
            500: '#C5A059',
            600: '#997A2E',
            700: '#7A5F1C',
            800: '#4E3C0F',
            900: '#2D2307',
          },
          status: {
            available: '#10B981',
            booked: '#EF4444',
            blocked: '#71717A',
            hold: '#F59E0B',
          }
        }
      },
      fontFamily: {
        serif: ['Cinzel', 'serif'],
        display: ['Syncopate', 'sans-serif'],
        sans: ['Plus Jakarta Sans', 'sans-serif'],
      },
      letterSpacing: {
        'ultra-wide': '0.35em',
      },
      boxShadow: {
        'gold-glow': '0 0 25px rgba(212, 175, 55, 0.25)',
        'gold-glow-lg': '0 0 40px rgba(212, 175, 55, 0.45)',
      }
    },
  },
  plugins: [],
}
```

---

## 9. Link Berkas Pendukung
*   Logo Acuan Brand: [logo.png](file:///d:/laragon/www/Sistem-reservasi-Restoran/logo.png)
*   Dokumen Kebutuhan Produk: [PRD.md](file:///d:/laragon/www/Sistem-reservasi-Restoran/PRD.md)
