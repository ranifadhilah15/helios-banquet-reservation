# HELIOS Restaurant & Grand Banquet Hall — Web Profile & Dual-Reservation System

Sistem Informasi **Web Company Profile** dan **Reservasi Terintegrasi (*Dual-Reservation Ecosystem*)** untuk **PT Helios Nusantara Persada** (*HELIOS Restaurant & Grand Banquet Hall — "Luck & Libare"*), Ruko Golf Island, Pantai Indah Kapuk (PIK), Jakarta Utara.

> **Capstone Project — Mata Kuliah Proyek Perangkat Lunak**  
> **Program Studi S1 Sistem Informasi — Fakultas Sains dan Teknologi**  
> **Universitas Harapan Bangsa**

---

## Informasi Tim & Mitra

| Komponen | Keterangan |
| :--- | :--- |
| **Ketua Tim / Pelaksana Utama** | **Rani Fadhilah** (`NIM. 240112008`) |
| **Anggota Terdaftar** | **Reva Paolina Anggraeni** (`NIM. 240112017`) |
| **Dosen Pembimbing** | **Retno Agus Setiawan, S. Kom., M. T.** |
| **Mitra Industri** | **PT Helios Nusantara Persada** (*HELIOS Luck & Libare*) — PIC: **Fauzyah Septiani** (*SPV HRD*) |

---

## Fitur Utama Sistem

### 1. Portal Publik & Company Profile
- **Beranda Tematik *Modern Royale Dark Luxury*** (`/`): Informasi profil venue, fasilitas *Grand Banquet Hall* (kapasitas hingga 1.000 *standing* / 450 *round table*), paket acara aktif, sorotan menu restoran, peta lokasi, konsultasi WhatsApp, serta aset *favicon* lingkaran resmi.
- **Galeri Dokumentasi Acara** (`/gallery`): Penyaringan dinamis 5 kategori (`WEDDING`, `CORPORATE`, `BIRTHDAY`, `GALA_DINNER`, `OTHER`).

### 2. Sistem Reservasi Banquet Hall — Model A (`/reservations`)
- **Kalender Ketersediaan *Real-Time*** (`/api/calendar-availability`): Menampilkan status slot (`AVAILABLE`, `PENDING_HOLD`, `BOOKED`, `BLOCKED_MANUAL`, `NOT_AVAILABLE`).
- **Matriks *Mutual Exclusion* Antar-Sesi**: Penguncian otomatis antara sesi penuh `FULL_DAY (08:00–22:00 WIB)` dengan sesi parsial `MORNING (08:00–14:00 WIB)` dan `EVENING (16:00–22:00 WIB)`.
- **Kontrol Konkurensi *0% Double-Booking***: Memakai `DB::transaction()`, *pessimistic row locking* (`SELECT ... FOR UPDATE`), serta indeks komposit unik `unique_schedule_slot`.
- **Aturan Batas Waktu WIB (`Asia/Jakarta`)**: Minimal pemesanan **H-3** (`Reservation::minimumBookingDate()`), pemblokiran tanggal lampau pada UI & validasi *backend* HTTP `422`.
- **Alur *Multi-Step* 4 Tahap**: Penyimpanan sementara `localStorage`, opsi `LOCK_DATE` (*soft lock* 24 jam) atau `INQUIRY`, pengalihan WhatsApp otomatis + modal *fallback*, email konfirmasi asinkron (`ReservationSubmittedNotification`), serta *scheduler* pelepas hold setiap 30 menit (`app:release-expired-holds`).

### 3. Sistem Restoran & Fine Dining — Model B (`/dining`)
- **Katalog Menu & Paket Dining**: Menampilkan daftar menu aktif dan paket *dining* (`dining_packages`).
- **Reservasi Meja Restoran** (`/dining/reservations`): Pilihan area meja (`Indoor`, `Window`, `VIP`, `Outdoor`) disertai penyaringan otomatis jam kedatangan WIB (`TableReservation::isTimeSlotPassedForDate()`) agar jam yang telah terlewati pada hari ini tidak tampil, penggeseran tanggal minimum setelah `20:30 WIB`, serta penolakan server HTTP `422`.

### 4. Checkout Uang Muka (DP) & Portal Admin Back-Office (`/admin/*`)
- **Checkout DP 20%** (`/payments/checkout/{id}`): Perhitungan otomatis DP 20% (minimal `Rp 10.000.000`) terintegrasi `PaymentGatewayService` (Midtrans Snap & mode simulasi) beserta pembaruan kalender atomik ke `BOOKED`.
- **11 Modul Admin Terproteksi `auth`**: Dashboard operasional (`/admin/dashboard`), manajemen reservasi *banquet* & *table reservation* (*assign-table*), *Manual Calendar Blocker* (`/admin/calendar`), manajemen pembayaran & verifikasi bukti DP (`/admin/payments`), CRUD Paket Banquet/Dining, Menu & Galeri terkompresi `.webp` (`ImageService`), serta pusat notifikasi proaktif *polling* `/admin/notifications/poll` (peringatan hold <= 4 jam, pelunasan H-7, & agenda hari ini).

---

## Tech Stack

- **Backend**: PHP `^8.3`, Laravel Framework `^13.17` (Arsitektur MVC + *Service Layer*)
- **Database**: MySQL `8.4` (InnoDB *Transactional Row Locking*)
- **Frontend**: Blade Templates, Tailwind CSS `^4.0.0`, Vite `^8.0.0`, Alpine.js `^3.17.4`, Axios `^1.20.0`
- **Quality Assurance**: PHPUnit `^12.5.12`, Laravel Pint `^1.27`

---

## Struktur Dokumentasi Proyek

- [`PRD.md`](PRD.md) — *Product Requirements Document* (kebutuhan fungsional `F-01` s.d. `F-12` & aturan bisnis).
- [`DESIGN.md`](DESIGN.md) — Spesifikasi *Design System*, ERD basis data, serta rancangan antarmuka.
- [`docs/`](docs/) — Arsip lengkap dokumen akademik Capstone (*Proposal*, *Logbook*, *Laporan Akhir*, *Review Metodologi*, *Surat Kesediaan Mitra*, *MoU*, *Formulir Penilaian Mitra*, dan *Slide Presentasi Final*).

---

## Cara Instalasi & Menjalankan Secara Lokal

1. **Clone repositori**
   ```bash
   git clone https://github.com/ranifadhilah15/helios-banquet-reservation.git
   cd helios-banquet-reservation
   ```

2. **Install dependensi PHP & JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan koneksi MySQL (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), pastikan `APP_TIMEZONE=Asia/Jakarta`, serta atur `WHATSAPP_ADMIN_NUMBER` dan kredensial Midtrans Sandbox bila diperlukan.

4. **Migrasi Database, Seeder & Storage Link**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

5. **Build Aset Frontend & Jalankan Server**
   ```bash
   npm run build
   php artisan serve
   ```
   Untuk menjalankan *scheduler* pelepas otomatis *hold > 24 jam* secara lokal:
   ```bash
   php artisan schedule:work
   ```

### Akun Demo Portal Admin (Dari `DatabaseSeeder`)
- **URL Login**: `/admin/login`
- **Email**: `admin@helios.com`
- **Password**: `password`

---

## Pengujian Otomatis & Code Quality

Jalankan seluruh *automated test suite* PHPUnit (mencakup *Banquet Concurrency Locking*, aturan WIB *Banquet & Dining*, *Admin Notifications*, navigasi menu CRUD, serta verifikasi aset *favicon*):

```bash
php artisan test --compact
```

Hasil verifikasi terakhir: **61 test cases, 292 assertions (100% PASSED)**.

Untuk memeriksa konsistensi gaya kode Laravel Pint:
```bash
vendor/bin/pint --test --format agent
```
