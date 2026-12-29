# PRODUCT REQUIREMENT DOCUMENT (PRD)

## Informasi & Konteks Produk

*   **Nama Produk:** Web Profile Restoran & Integrated Banquet Hall Reservation System
*   **Tipe Platform:** Responsive Web Application (Publik Frontend) & Web Dashboard (Back-Office Admin)
*   **Target Pengguna:**
    1.  **Pengunjung / Customer:** Event Planner, Calon Pengantin, Admin Corporate, Penyelenggara Acara, Pelanggan Restoran.
    2.  **Admin Restoran / Sales Banquet:** Staf pengelola reservasi, manajer operasional, dan admin konten.
*   **Masalah Utama yang Ingin Diselesaikan:**
    *   Proses inkuiri dan reservasi Banquet Hall saat ini masih bersifat manual via telepon/chat tanpa visibilitas tanggal.
    *   Customer sering bertanya ketersediaan tanggal secara berulang karena tidak ada kalender publik real-time.
    *   Kurangnya showcase terstruktur untuk dokumentasi acara (*event gallery*) terdahulu yang siap diisi secara mandiri oleh tim restoran.
*   **Tujuan / Output yang Diharapkan:**
    *   Menyediakan *landing page company profile* restoran yang elegan, responsif, dan informatif.
    *   Mempermudah calon customer mengecek tanggal ketersediaan banquet dan melakukan penguncian tanggal (*lock date*) atau konsultasi dalam hitungan menit.
    *   Menyediakan *Panel Admin* serbaguna untuk manajemen status reservasi, *block* tanggal manual, dan CRUD konten galeri event.
*   **Tech Stack & Batasan Teknis:**
    *   **Backend & Full-stack Framework:** Laravel (PHP 8.2+) dengan arsitektur MVC / Laravel Blade, Laravel Breeze/Filament untuk admin panel, serta Eloquent ORM.
    *   **Frontend Interactivity & Styling:** Tailwind CSS + Alpine.js / Vanilla JS untuk interaksi kalender dan formulir multi-step dinamis.
    *   **Database:** MySQL 8.x (dengan relasi foreign key, indexing, dan locking mechanism).
    *   **Integrasi:** WhatsApp Click-to-Chat / WhatsApp API redirection, Laravel Mail (SMTP / Mailgun / SendGrid) dengan asynchronous queue jobs.
    *   **Image Processing:** Intervention Image / Spatie Media Library untuk kompresi otomatis ke format WebP.

---

## 1. Ringkasan Eksekutif & Problem Statement

### Latar Belakang & "Why Now?"
Restoran modern tidak hanya mengandalkan pendapatan dari pelanggan harian (*dine-in*), melainkan juga memiliki aset bernilai tinggi berupa **Banquet Hall** untuk acara berskala menengah hingga besar (seperti resepsi pernikahan, seminar korporat, perayaan ulang tahun, dan *gala dinner*). 

Saat ini, calon pelanggan menghadapi friksi tinggi dalam memperoleh informasi cepat terkait ketersediaan jadwal, rincian paket, serta fasilitas venue. Di sisi lain, tim sales dan operasional restoran terbebani oleh pertanyaan berulang mengenai tanggal kosong dan rentan mengalami kesalahan pencatatan manual (*double-booking*).

### Solusi Produk
Membangun platform web berbasis **Laravel & MySQL** terintegrasi yang menggabungkan:
1. **Company Profile Restoran:** Menampilkan profil, menu harian, virtual tour venue, dan showcase galeri acara.
2. **Sistem Reservasi Banquet Hall Interaktif:** Kalender ketersediaan tanggal real-time (`calendar_schedules`), formulir reservasi *multi-step* berfitur *lock date*, auto-redirect WhatsApp dengan draf pesan rapi, dan notifikasi konfirmasi email otomatis via Laravel Mailable.
3. **Panel Admin Terpusat:** Dashboard pengelolaan reservasi, perubahan status otomatis terkoneksi ke kalender, blokir tanggal manual, dan manajemen konten galeri event.

---

## 2. Tujuan & Metrik Keberhasilan (Success Metrics & KPIs)

*   **North Star Metric:** Total reservasi Banquet Hall berstatus `CONFIRMED` per bulan.
*   **Target KPI Terukur:**
    1.  **Conversion Rate:** Minimal 15% dari pengunjung modul Banquet Hall melakukan inisiasi reservasi (memilih opsi *Konsultasi* atau *Lock Tanggal*).
    2.  **Response Time:** Waktu tindak lanjut (*follow-up*) admin dari reservasi berstatus *Pending* menjadi *Confirmed* di bawah 30 menit melalui notifikasi WhatsApp real-time.
    3.  **Zero Double-Booking:** 0% insiden jadwal tumpang tindih berkat validasi ketat dan *transaction locking* pada database MySQL.
    4.  **Content Freshness:** Minimal 2 event baru dipublikasikan per minggu melalui Panel Admin CRUD Galeri.

---

## 3. User Personas & User Journey

### A. User Personas

#### 1. Siska (28 th) – Calon Pengantin / Event Planner (Customer)
*   **Profil:** Terbiasa serba digital, teliti, memiliki mobilitas tinggi, dan merencanakan pernikahan 6-12 bulan ke depan.
*   **Goal:** Mencari venue Banquet Hall estetik, ingin langsung mengetahui ketersediaan tanggal pernikahan impian di akhir pekan tanpa menunggu balasan chat yang lama.
*   **Pain Point:** Sering menunggu berjam-jam hanya untuk balasan chat admin: *"Apakah tanggal 20 November sesi malam masih kosong?"*.

#### 2. Doni (35 th) – Admin Sales & Operasional Restoran (Admin)
*   **Profil:** Bertanggung jawab atas penjualan banquet hall, penjadwalan acara, serta operasional harian restoran.
*   **Goal:** Mengelola antrean reservasi dengan rapi, menutup tanggal yang telah dipesan secara offline, dan memperbarui portofolio foto acara di website dengan cepat.
*   **Pain Point:** Pencatatan jadwal manual di buku agenda berisiko bentrok (*double-booking*) dan repot mengirim katalog foto berukuran besar satu per satu ke calon klien via WhatsApp.

---

### B. User Journey Map

```mermaid
flowchart TD
    A[Pengunjung Buka Web Profile] --> B[Lihat Profil Restoran, Menu & Overview Banquet]
    B --> C[Buka Kalender Ketersediaan Real-time]
    C --> D{Cek Status Tanggal & Sesi}
    D -- AVAILABLE (Hijau) --> E[Pilih Tanggal & Sesi: Morning / Evening / Full Day]
    D -- BOOKED / BLOCKED (Merah/Abu) --> C
    E --> F[Isi Form Multi-Step]
    F --> F1[Step 1: Info Kontak Customer]
    F1 --> F2[Step 2: Detail Acara & Estimasi Pax]
    F2 --> F3[Step 3: Pilih Opsi Reservasi]
    F3 --> G{Pilihan Opsi}
    G -- Opsi A: Lock Tanggal --> H[Status: PENDING / Type: LOCK_DATE]
    G -- Opsi B: Tanya / Konsultasi --> I[Status: PENDING / Type: INQUIRY]
    H --> J[Submit Form & Simpan ke DB MySQL]
    I --> J
    J --> K[Auto-Redirect ke WhatsApp Admin]
    J --> L[Kirim Email Konfirmasi ke Customer]
    K --> M[Admin Verifikasi DP via Panel Admin]
    M --> N[Admin Update Status -> CONFIRMED]
    N --> O[Kalender Publik Otomatis Terkunci BOOKED]
```

---

## 4. Functional Requirements (Prioritas MoSCoW)

| ID Fitur | Nama Fitur | Deskripsi & Business Rules | Subsystem / Modul | Prioritas |
| :--- | :--- | :--- | :--- | :--- |
| **F-01** | **Landing Page & Profile** | Menampilkan Hero Section elegan, Profil Singkat Restoran, Menu Favorit (`menu_items`), Google Maps venue, dan Footer informasi kontak. | Modul Company Profile (Publik) | **P0** (Must Have) |
| **F-02** | **Overview Banquet Hall** | Menampilkan galeri foto/virtual tour tata ruang (*layout*), rincian fasilitas (kapasitas pax, sound system, lighting, panggung), dan paket banquet (`event_packages`). | Modul Company Profile (Publik) | **P0** (Must Have) |
| **F-03** | **Showcase Galeri & Event** | Menampilkan grid dokumentasi acara dengan filter kategori dinamis (Wedding, Corporate Gathering, Birthday, Gala Dinner) beserta detail event (`gallery_events`). | Modul Company Profile (Publik) | **P0** (Must Have) |
| **F-04** | **Kalender Ketersediaan Real-time** | Kalender interaktif membaca tabel `calendar_schedules`: tanggal berstatus `AVAILABLE` dapat diklik; tanggal `BOOKED` atau `BLOCKED_MANUAL` berstatus disabled (tidak bisa dipilih). | Modul Reservasi Banquet Hall | **P0** (Must Have) |
| **F-05** | **Form Reservasi Multi-Step** | Form terbagi dalam 4 langkah: <br>• Step 1: Data Kontak (`customers`)<br>• Step 2: Detail Acara (Tanggal, Sesi, Pax, Paket)<br>• Step 3: Opsi Reservasi (`LOCK_DATE` vs `INQUIRY`)<br>• Step 4: Catatan Khusus & Konfirmasi Submit. Didukung *auto-save local storage*. | Modul Reservasi Banquet Hall | **P0** (Must Have) |
| **F-06** | **Auto-Redirect & Notification** | Saat formulir di-submit, data tersimpan ke tabel `reservations`. Browser mengarahkan customer ke WhatsApp Admin dengan teks pesanan terformat rapi, dan Laravel Queue mengirimkan email konfirmasi ke customer. | Modul Reservasi Banquet Hall | **P0** (Must Have) |
| **F-07** | **Admin Dashboard & Status Mgmt** | Dashboard statistik reservasi. Admin dapat memvalidasi dan mengubah status reservasi (`PENDING`, `CONFIRMED`, `CANCELLED`). Saat status diubah ke `CONFIRMED`, tanggal & sesi pada `calendar_schedules` otomatis menjadi `BOOKED`. | Modul Panel Admin (Back-Office) | **P0** (Must Have) |
| **F-08** | **Manual Block Tanggal** | Admin dapat mengunci tanggal dan sesi waktu tertentu secara manual dengan status `BLOCKED_MANUAL` (untuk renovasi, maintenance, atau acara internal pemilik). | Modul Panel Admin (Back-Office) | **P0** (Must Have) |
| **F-09** | **CRUD Galeri & Event** | Pengelolaan konten dokumentasi acara: Tambah (Create), Lihat (Read), Edit (Update), Hapus (Delete) foto & data event di tabel `gallery_events` dengan upload gambar multi-resolusi WebP. | Modul Panel Admin (Back-Office) | **P0** (Must Have) |
| **F-10** | **Manajemen Data Pembayaran (DP)** | Pencatatan transaksi pembayaran uang muka (DP) dan pelunasan pada tabel `payments`, disertai fitur unggah dan verifikasi bukti transfer manual oleh admin. | Modul Panel Admin (Back-Office) | **P1** (Should Have) |
| **F-11** | **Payment Gateway Integration** | Pembayaran otomatis uang muka (DP) melalui integrasi Midtrans / Xendit (QRIS, Virtual Account) untuk opsi *Lock Tanggal* instan. | Modul Reservasi Banquet Hall | **P1** (Should Have) |
| **F-12** | **Filter & Search Reservasi** | Fitur pencarian dan penyaringan data reservasi pada panel admin berdasarkan nama kustomer, nomor WhatsApp, rentang tanggal acara, maupun status. | Modul Panel Admin (Back-Office) | **P2** (Could Have) |

---

## 5. User Stories & Acceptance Criteria

### User Story 1: Mengecek Ketersediaan Tanggal & Sesi (Customer)
> **Sebagai** Customer / Event Planner,  
> **Saya ingin** melihat kalender ketersediaan Banquet Hall secara real-time,  
> **Sehingga** saya dapat memastikan tanggal dan sesi waktu acara yang saya inginkan belum dipesan oleh pihak lain.

#### Acceptance Criteria (Gherkin):
```gherkin
Scenario: Customer melihat ketersediaan tanggal pada kalender interaktif
  Given Customer berada pada halaman Modul Reservasi Banquet Hall
  When Customer membuka tab "Kalender Ketersediaan"
  Then Sistem harus menampilkan kalender bulan berjalan dengan indikator warna:
    | Status Tanggal  | Tampilan / Warna           | Akses Klik        |
    | AVAILABLE       | Hijau / Standar Aktif      | Dapat diklik      |
    | BOOKED          | Merah / Disabled           | Tidak dapat diklik|
    | BLOCKED_MANUAL  | Abu-abu / Disabled         | Tidak dapat diklik|
  And ketika Customer memilih tanggal berstatus AVAILABLE dan sesi waktu (Morning / Evening / Full Day)
  Then sistem mengaktifkan tombol "Lanjut ke Form Reservasi" menuju step pengisian formulir.
```

---

### User Story 2: Pengisian Form Reservasi Multi-Step dengan Opsi Lock Tanggal (Customer)
> **Sebagai** Customer,  
> **Saya ingin** mengisi formulir reservasi dan memilih opsi "Lock Tanggal",  
> **Sehingga** jadwal acara saya sementara diamankan di sistem dan saya langsung terhubung dengan Admin via WhatsApp.

#### Acceptance Criteria (Gherkin):
```gherkin
Scenario: Customer menyelesaikan form reservasi dengan opsi Lock Tanggal
  Given Customer telah memilih tanggal "2026-11-20" dan sesi "EVENING" yang berstatus AVAILABLE
  When Customer melengkapi Step 1 (Info Kontak), Step 2 (Detail Acara & Estimasi Pax), dan memilih Step 3 Opsi "Lock Tanggal & Kirim Reservasi"
  And Customer menekan tombol "Submit Reservasi"
  Then Sistem Laravel menjalankan Database Transaction:
    | Tabel                 | Nilai Record yang Disimpan                                 |
    | customers             | Nama, Email, No. Telepon / WhatsApp                        |
    | reservations          | customer_id, package_id, status: PENDING, type: LOCK_DATE |
    | calendar_schedules    | date: 2026-11-20, session: EVENING, status: PENDING_HOLD    |
  And Sistem membuka tab baru (Auto-Redirect) mengarah ke WhatsApp Web/App Admin dengan pesan draf terformat
  And Sistem memicu background queue job untuk mengirimkan email konfirmasi rincian inkuiri ke email Customer.
```

---

### User Story 3: Pengelolaan Status Reservasi & Penguncian Kalender (Admin)
> **Sebagai** Admin Restoran,  
> **Saya ingin** mengubah status reservasi pelanggan dari PENDING menjadi CONFIRMED setelah DP terverifikasi,  
> **Sehingga** tanggal dan sesi tersebut resmi terkunci permanen di kalender publik sebagai BOOKED.

#### Acceptance Criteria (Gherkin):
```gherkin
Scenario: Admin mengonfirmasi reservasi yang telah membayar uang muka (DP)
  Given Admin telah terautentikasi dan berada di menu "Manajemen Reservasi" pada Panel Admin
  When Admin memilih reservasi kustomer yang berstatus "PENDING"
  And Admin mengubah status reservasi menjadi "CONFIRMED" dan menekan tombol "Simpan Perubahan"
  Then Sistem Laravel mengupdate record pada tabel `reservations` menjadi "CONFIRMED"
  And Sistem secara atomik mengupdate record pada tabel `calendar_schedules` terkait menjadi "BOOKED"
  And Tampilan tanggal dan sesi tersebut pada kalender publik frontend seketika menjadi merah (disabled).
```

---

### User Story 4: CRUD Galeri & Showcase Event (Admin)
> **Sebagai** Admin Restoran,  
> **Saya ingin** menambah dan mengunggah dokumentasi foto acara baru,  
> **Sehingga** galeri di website publik selalu menampilkan portofolio acara terbaru yang memikat calon klien.

#### Acceptance Criteria (Gherkin):
```gherkin
Scenario: Admin mengunggah dokumentasi event baru
  Given Admin berada di menu "Galeri & Event" pada Panel Admin
  When Admin menekan tombol "Tambah Event Baru"
  And Admin mengisi Form: Judul Event, Tanggal Acara, Estimasi Pax, Kategori Event, serta memilih berkas foto (JPG/PNG/WebP, max 5MB)
  And Admin menekan tombol "Publikasikan"
  Then Sistem memvalidasi input via FormRequest dan mengompresi gambar ke format .WebP
  And Data berhasil tersimpan ke tabel `gallery_events`
  And Dokumentasi event baru tersebut langsung dapat dilihat oleh publik di halaman "Showcase Galeri & Event".
```

---

## 6. Arsitektur Teknis: Laravel & MySQL

### A. Desain Skema Database (MySQL Relational Schema)

```
+--------------------+        +---------------------+        +-----------------------+
|     customers      |        |     reservations    |        |  calendar_schedules   |
+--------------------+        +---------------------+        +-----------------------+
| id (PK)            |<---1--*| id (PK)             |        | id (PK)               |
| name               |        | reservation_code    |        | reservation_id (FK)   |
| email              |        | customer_id (FK)    |        | schedule_date (DATE)  |
| phone_number       |        | package_id (FK)     |        | session (ENUM)        |
| created_at/upd_at  |        | event_date (DATE)   |        | status (ENUM)         |
+--------------------+        | session (ENUM)      |        | notes                 |
                              | estimated_pax       |        | created_at/upd_at     |
                              | reservation_type    |        +-----------------------+
                              | status (ENUM)       |
                              | special_requests    |        +-----------------------+
                              | total_amount        |        |       payments        |
                              | created_at/upd_at   |        +-----------------------+
                              +---------------------+        | id (PK)               |
                                         |                   | reservation_id (FK)   |
                                         +------------------*| payment_type (ENUM)   |
+--------------------+                                       | amount (DECIMAL)      |
|   event_packages   |                                       | proof_file (VARCHAR)  |
+--------------------+                                       | status (ENUM)         |
| id (PK)            |<--*                                   | verified_at           |
| name               |   |                                   +-----------------------+
| slug               |   |
| price_per_pax      |   |    +---------------------+        +-----------------------+
| min_pax            |   |    |   gallery_events    |        |      menu_items       |
| description        |   |    +---------------------+        +-----------------------+
| is_active          |   |    | id (PK)             |        | id (PK)               |
| created_at/upd_at  |   |    | title               |        | name                  |
+--------------------+   |    | category (ENUM)     |        | category (ENUM)       |
                         |    | event_date (DATE)   |        | price (DECIMAL)       |
                         |    | pax_count           |        | description           |
                         |    | image_path          |        | image_path            |
                         |    | is_featured         |        | is_available          |
                         +----+ created_at/upd_at   |        +-----------------------+
```

### B. Blueprint Migrasi Tabel Utama (Laravel Migration Definition)

```php
// 1. Tabel customers
Schema::create('customers', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email')->index();
    $table->string('phone_number', 25)->index();
    $table->text('address')->nullable();
    $table->timestamps();
});

// 2. Tabel event_packages
Schema::create('event_packages', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->decimal('price_per_pax', 12, 2);
    $table->unsignedInteger('min_pax')->default(50);
    $table->text('description')->nullable();
    $table->json('facilities_included')->nullable();
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});

// 3. Tabel reservations
Schema::create('reservations', function (Blueprint $table) {
    $table->id();
    $table->string('reservation_code', 20)->unique();
    $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
    $table->foreignId('package_id')->nullable()->constrained('event_packages')->nullOnDelete();
    $table->date('event_date')->index();
    $table->enum('session', ['MORNING', 'EVENING', 'FULL_DAY'])->default('EVENING');
    $table->unsignedInteger('estimated_pax');
    $table->enum('reservation_type', ['INQUIRY', 'LOCK_DATE'])->default('INQUIRY');
    $table->enum('status', ['PENDING', 'CONFIRMED', 'CANCELLED'])->default('PENDING')->index();
    $table->text('special_requests')->nullable();
    $table->decimal('total_amount', 14, 2)->nullable();
    $table->timestamps();
});

// 4. Tabel calendar_schedules
Schema::create('calendar_schedules', function (Blueprint $table) {
    $table->id();
    $table->foreignId('reservation_id')->nullable()->constrained('reservations')->nullOnDelete();
    $table->date('schedule_date')->index();
    $table->enum('session', ['MORNING', 'EVENING', 'FULL_DAY']);
    $table->enum('status', ['AVAILABLE', 'PENDING_HOLD', 'BOOKED', 'BLOCKED_MANUAL'])->default('AVAILABLE')->index();
    $table->string('blocked_reason')->nullable();
    $table->timestamps();

    $table->unique(['schedule_date', 'session'], 'unique_schedule_slot');
});

// 5. Tabel gallery_events
Schema::create('gallery_events', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->enum('category', ['WEDDING', 'CORPORATE', 'BIRTHDAY', 'GALA_DINNER', 'OTHER'])->index();
    $table->date('event_date');
    $table->unsignedInteger('pax_count')->nullable();
    $table->string('image_path');
    $table->text('caption')->nullable();
    $table->boolean('is_featured')->default(false);
    $table->timestamps();
});

// 6. Tabel payments
Schema::create('payments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();
    $table->enum('payment_type', ['DOWN_PAYMENT', 'FULL_PAYMENT'])->default('DOWN_PAYMENT');
    $table->decimal('amount', 14, 2);
    $table->string('proof_file')->nullable();
    $table->enum('status', ['UNVERIFIED', 'VERIFIED', 'REJECTED'])->default('UNVERIFIED');
    $table->timestamp('verified_at')->nullable();
    $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
    $table->timestamps();
});
```

### C. Komponen Arsitektur Laravel
1. **Routing:**
   * `web.php`: Rute publik untuk Landing Page, Kalender Ketersediaan, Galeri, dan Form Multi-step.
   * `admin.php`: Rute dilindungi middleware `auth` dan role admin untuk manajemen reservasi, blocking kalender, dan CRUD galeri.
2. **Controllers:**
   * `HomeController`: Menampilkan Hero, Menu Items, dan Highlight Banquet.
   * `GalleryController`: Menampilkan galeri event publik dengan filter kategori.
   * `ReservationController`: Menangani fetch kalender JSON (`checkAvailability`), validasi multi-step form, dan penyimpanan reservasi.
   * `Admin\ReservationManagementController`: Mengubah status reservasi, filter data, dan sinkronisasi status kalender.
   * `Admin\CalendarBlockController`: Blocking dan unblocking tanggal/sesi manual.
   * `Admin\GalleryAdminController`: Resource controller untuk CRUD foto dokumentasi event.
3. **Database Concurrency & Transaction:**
   * Penggunaan `DB::transaction()` dengan `lockForUpdate()` pada record `calendar_schedules` untuk menjamin **Zero Double-Booking**.
4. **Queue & Mailables:**
   * `ReservationSubmittedNotification`: Mailable yang dikirimkan via background queue worker (`php artisan queue:work`) saat reservasi disubmit.
5. **Scheduled Task (Laravel Scheduler):**
   * Cron job `app:release-expired-holds` berjalan setiap 30 menit untuk melepaskan tanggal yang berstatus `PENDING_HOLD` jika melewati batas 24 jam tanpa tindak lanjut.

---

## 7. Non-Functional Requirements (NFR)

### Security & Data Privacy
*   **Enkripsi Kredensial:** Password admin di-hash menggunakan algoritma Bcrypt bawaan Laravel (default work factor / cost 12).
*   **CSRF & Protection:** Proteksi wajib CSRF token pada setiap form POST/PUT/DELETE.
*   **SQL Injection Prevention:** Penggunaan Laravel Eloquent ORM dan PDO Prepared Statements pada seluruh query database.
*   **XSS Protection:** Penggunaan sanitasi template engine Blade `{{ $variable }}` untuk mencegah injeksi skrip.
*   **Session Security:** Sesi web diamankan dengan atribut `HttpOnly`, `SameSite=Lax`, dan `Secure` (HTTPS), serta timeout idle session 60 menit.

### Performance & Latency
*   **Page Load Time:** First Contentful Paint (FCP) halaman publik < 2.0 detik pada jaringan 4G.
*   **API Response Time:** Endpoint AJAX kalender ketersediaan (< 300ms) didukung indeks MySQL pada kolom `schedule_date` dan `session`.
*   **Optimasi Gambar:** Upload gambar dikompres otomatis ke format WebP (maksimal lebar 1920px, kualitas 80%) menggunakan modul backend Image Processing.
*   **Database Query Optimization:** Mencegah masalah *N+1 query* pada Eloquent menggunakan Eager Loading (`with(['customer', 'package'])`).

### Kompatibilitas Perangkat & Platform
*   **Responsive Design:** Tampilan mobile-first yang optimal di ponsel cerdas (375px+), tablet (768px+), dan layar desktop monitor (1280px+).
*   **Cross-Browser Support:** Kompatibel penuh dengan Google Chrome, Safari, Mozilla Firefox, dan Microsoft Edge versi stabil terkini.

---

## 8. Edge Cases & Penanganan Error

1.  **Race Condition (Dua Customer Submit Tanggal & Sesi Bersamaan):**
    *   *Penanganan:* Sistem Laravel menerapkan `DB::transaction()` disertai `SELECT ... FOR UPDATE` pada tabel `calendar_schedules`. Request kedua yang kalah cepat akan menerima notifikasi error elegan:  
        *"Maaf, tanggal dan sesi ini baru saja dipesan oleh pengguna lain. Silakan pilih tanggal atau sesi alternatif."*
2.  **Popup Blocker Mengalangi Auto-Redirect WhatsApp:**
    *   *Penanganan:* Apabila fungsi `window.open()` diblokir oleh peramban pengguna, antarmuka otomatis memunculkan modal dialog sukses disertai tombol fallback yang jelas: *"Klik di sini untuk melanjutkan ke WhatsApp Admin"*.
3.  **Pemilihan Tanggal Lampau (Past Date):**
    *   *Penanganan:* Kalender frontend secara otomatis menonaktifkan (*disable*) seluruh tanggal sebelum hari ini ($t < \text{today}$). Validasi server-side Laravel (`after_or_equal:today`) diterapkan pada Form Request.
4.  **Koneksi Internet Terputus Saat Mengisi Form:**
    *   *Penanganan:* Input formulir Step 1 dan Step 2 disimpan sementara di *Browser Local Storage*. Jika halaman ter-refresh, data yang telah diisi tidak hilang dan dapat dilanjutkan.

---

## 9. Out of Scope (Batasan Cakupan Versi 1.0)

Untuk menjamin peluncuran produk tepat waktu dan fokus pada sasaran inti, fitur berikut berada di luar cakupan rilis versi 1.0:
*   **Sistem Kasir / Point of Sale (POS):** Tidak mencakup transaksi kasir dine-in harian di restoran.
*   **Manajemen Inventory & Bahan Baku:** Tidak mencakup sistem stok dapur/gudang untuk bahan makanan catering.
*   **Aplikasi Mobile Native (iOS / Android):** Aplikasi dikembangkan murni berbasis *Responsive Web App*.
*   **Sistem Refund DP Otomatis:** Pembatalan reservasi dan pengembalian uang muka dikelola manual via komunikasi langsung dengan admin.

---

## 10. Pertanyaan Terbuka, Asumsi & Mitigasi Risiko

### Asumsi Produk
*   **Hold Period 1x24 Jam:** Reservasi berstatus `PENDING` dengan tipe `LOCK_DATE` berhak mengamankan slot tanggal selama maksimal 24 jam. Jika dalam periode tersebut kustomer belum membayar DP / mengonfirmasi, admin berhak membatalkan reservasi agar slot kembali `AVAILABLE`.
*   **Sesi Waktu Banquet:** Pilihan sesi disepakati menjadi 3 opsi:
    1.  *Morning Session:* 08.00 – 14.00 WIB
    2.  *Evening Session:* 16.00 – 22.00 WIB
    3.  *Full Day Session:* 08.00 – 22.00 WIB

### Risiko & Mitigasi
*   **Risiko:** Tim Admin terlambat membalas chat WhatsApp kustomer yang telah mengirim inkuiri.
*   **Mitigasi:** Selain pengalihan otomatis ke WhatsApp, sistem mengirimkan email konfirmasi instan ke kustomer sebagai tanda bukti bahwa reservasi telah terdata di sistem, disertai ringkasan kode reservasi unik.
