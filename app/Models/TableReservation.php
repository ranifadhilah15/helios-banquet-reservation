<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TableReservation extends Model
{
    use HasFactory;

    public const BUSINESS_TIMEZONE = 'Asia/Jakarta';

    /**
     * Dining reservation arrival slots grouped by meal period (WIB).
     *
     * @var array<string, list<string>>
     */
    public const TIME_GROUPS = [
        'Sesi Makan Siang (Lunch)' => ['12:00', '12:30', '13:00', '13:30'],
        'Sesi Makan Malam (Dinner)' => ['18:00', '18:30', '19:00', '19:30', '20:00', '20:30'],
    ];

    /**
     * Determine the earliest bookable dining date in business timezone (WIB).
     */
    public static function minimumBookableDate(?Carbon $now = null): Carbon
    {
        $wibNow = ($now ? $now->copy() : Carbon::now(self::BUSINESS_TIMEZONE))
            ->setTimezone(self::BUSINESS_TIMEZONE);
        $today = $wibNow->copy()->startOfDay();

        foreach (self::TIME_GROUPS as $slots) {
            foreach ($slots as $slot) {
                if (! self::isTimeSlotPassedForDate($today, $slot, $wibNow)) {
                    return $today;
                }
            }
        }

        return $today->addDay();
    }

    /**
     * Determine whether an arrival time slot has passed for the target date in WIB.
     */
    public static function isTimeSlotPassedForDate(string|Carbon $date, string $time, ?Carbon $now = null): bool
    {
        $wibNow = ($now ? $now->copy() : Carbon::now(self::BUSINESS_TIMEZONE))
            ->setTimezone(self::BUSINESS_TIMEZONE);

        $targetDate = $date instanceof Carbon
            ? $date->copy()->setTimezone(self::BUSINESS_TIMEZONE)->startOfDay()
            : Carbon::parse($date, self::BUSINESS_TIMEZONE)->startOfDay();

        $today = $wibNow->copy()->startOfDay();

        if ($targetDate->lt($today)) {
            return true;
        }

        if ($targetDate->gt($today)) {
            return false;
        }

        try {
            $slotTime = Carbon::parse($targetDate->toDateString().' '.trim($time), self::BUSINESS_TIMEZONE);
        } catch (\Throwable) {
            return false;
        }

        return $slotTime->format('H:i') <= $wibNow->format('H:i');
    }

    /**
     * @var list<string>
     */
    protected $fillable = [
        'reservation_code',
        'customer_id',
        'dining_package_id',
        'reservation_date',
        'reservation_time',
        'pax',
        'table_area',
        'table_number',
        'status',
        'special_requests',
        'total_price',
    ];

    /**
     * Get attributes to cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'reservation_date' => 'date',
            'pax' => 'integer',
            'total_price' => 'decimal:2',
        ];
    }

    /**
     * Customer who made the table reservation.
     *
     * @return BelongsTo<Customer, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Selected dining package.
     *
     * @return BelongsTo<DiningPackage, $this>
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(DiningPackage::class, 'dining_package_id');
    }

    /**
     * Human-readable area label.
     */
    public function getTableAreaLabelAttribute(): string
    {
        return match ($this->table_area) {
            'ROMANTIC_WINDOW' => 'Romantic Window View',
            'VIP_ROOM' => 'VIP Private Room',
            'OUTDOOR_TERRACE' => 'Outdoor Skyline Terrace',
            default => 'Indoor Main Dining Hall',
        };
    }

    /**
     * Status styling configuration for badges.
     *
     * @return array{label: string, badge: string, icon: string}
     */
    public function getStatusStyleAttribute(): array
    {
        return match ($this->status) {
            'CONFIRMED' => [
                'label' => 'Confirmed',
                'badge' => 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/40',
                'icon' => 'fa-check-circle',
            ],
            'SEATED' => [
                'label' => 'Tamu Sedang Makan (Seated)',
                'badge' => 'bg-blue-500/20 text-blue-400 border border-blue-500/40',
                'icon' => 'fa-utensils',
            ],
            'COMPLETED' => [
                'label' => 'Selesai (Completed)',
                'badge' => 'bg-zinc-800 text-zinc-300 border border-zinc-700',
                'icon' => 'fa-circle-check',
            ],
            'CANCELLED' => [
                'label' => 'Batal (Cancelled)',
                'badge' => 'bg-rose-500/20 text-rose-400 border border-rose-500/40',
                'icon' => 'fa-ban',
            ],
            default => [
                'label' => 'Menunggu Konfirmasi (Pending)',
                'badge' => 'bg-amber-500/20 text-amber-300 border border-amber-500/40',
                'icon' => 'fa-clock',
            ],
        };
    }

    /**
     * Generate customized WhatsApp notification message based on status.
     */
    public function getWhatsappMessage(?string $status = null): string
    {
        $targetStatus = $status ?? $this->status;
        $customerName = $this->customer?->name ?? 'Tamu Terhormat';
        $code = $this->reservation_code;
        $date = Carbon::parse($this->reservation_date)->translatedFormat('l, d F Y');
        $time = $this->reservation_time;
        $pax = $this->pax;
        $area = $this->table_area_label;
        $tableNum = $this->table_number ?: 'Akan ditentukan saat kedatangan';
        $packageName = $this->package?->name ?? 'Ala Carte / Custom Dining';

        return match ($targetStatus) {
            'CONFIRMED' => "🍽️ *HELIOS RESTAURANT - RESERVASI MEJA DIKONFIRMASI*\n"
                ."━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                ."Halo Bapak/Ibu *{$customerName}*,\n\n"
                ."Kabar baik! Reservasi meja Anda di *HELIOS Restaurant* telah resmi *DIKONFIRMASI (CONFIRMED)*.\n\n"
                ."📋 *Kode Booking:* #{$code}\n"
                ."📅 *Tanggal:* {$date}\n"
                ."⏰ *Jam Kedatangan:* {$time} WIB\n"
                ."👥 *Jumlah Tamu:* {$pax} Orang\n"
                ."🪑 *Nomor Meja:* {$tableNum} ({$area})\n"
                ."🍴 *Paket:* {$packageName}\n\n"
                .'Meja dan hidangan spesial Anda telah kami jadwalkan dengan cermat. Mohon hadir 10-15 menit sebelum waktu reservasi. Sampai jumpa di HELIOS! ✨',

            'SEATED' => "🍽️ *HELIOS RESTAURANT - SELAMAT MENIKMATI SANTAPAN ANDA*\n"
                ."━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                ."Selamat datang di *HELIOS Restaurant*, Bapak/Ibu *{$customerName}*!\n\n"
                ."📋 *Kode Booking:* #{$code}\n"
                ."🪑 *Nomor Meja:* {$tableNum} ({$area})\n"
                ."🍴 *Paket:* {$packageName}\n\n"
                ."Status reservasi meja Anda saat ini telah menempati meja (*SEATED*). Tim service dan kuliner kami siap melayani Anda sepenuh hati. Silakan hubungi staf kami apabila ada permintaan khusus selama bersantap.\n\n"
                .'Selamat menikmati sajian istimewa kami! 🍷',

            'COMPLETED' => "🍽️ *HELIOS RESTAURANT - TERIMA KASIH ATAS KUNJUNGAN ANDA*\n"
                ."━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                ."Yth. Bapak/Ibu *{$customerName}*,\n\n"
                ."Terima kasih banyak telah bersantap dan merayakan momen berharga Anda di *HELIOS Restaurant*.\n\n"
                ."📋 *Kode Booking:* #{$code}\n"
                ."Status reservasi santap Anda telah selesai (*COMPLETED*).\n\n"
                .'Merupakan kebahagiaan bagi kami dapat melayani Anda. Kami sangat menantikan kehadiran Anda kembali di HELIOS Restaurant & Banquet. Semoga hari Anda menyenangkan! ✨',

            'CANCELLED' => "🍽️ *HELIOS RESTAURANT - PEMBERITAHUAN PEMBATALAN RESERVASI MEJA*\n"
                ."━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                ."Halo Bapak/Ibu *{$customerName}*,\n\n"
                ."Kami menginformasikan bahwa reservasi meja Anda di *HELIOS Restaurant* dengan rincian:\n\n"
                ."📋 *Kode Booking:* #{$code}\n"
                ."📅 *Tanggal:* {$date}\n"
                ."⏰ *Waktu:* {$time} WIB\n"
                ."🍴 *Paket:* {$packageName}\n\n"
                ."Telah resmi *DIBATALKAN (CANCELLED)* dan alokasi meja telah dibebaskan kembali di sistem kami.\n\n"
                .'Apabila Anda ingin menjadwalkan kunjungan di lain waktu, kami dengan senang hati siap membantu reservasi baru Anda. Terima kasih.',

            default => "🍽️ *HELIOS RESTAURANT - RESERVASI MEJA MENUNGGU KONFIRMASI*\n"
                ."━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                ."Halo Bapak/Ibu *{$customerName}*,\n\n"
                ."Terima kasih telah melakukan reservasi meja di *HELIOS Restaurant*. Data reservasi Anda telah kami terima:\n\n"
                ."📋 *Kode Booking:* #{$code}\n"
                ."📅 *Tanggal:* {$date}\n"
                ."⏰ *Waktu:* {$time} WIB\n"
                ."👥 *Jumlah Tamu:* {$pax} Orang\n"
                ."🪑 *Area Pilihan:* {$area}\n"
                ."🍴 *Paket:* {$packageName}\n\n"
                .'Saat ini status reservasi Anda adalah *PENDING* dan sedang kami verifikasi ketersediaannya. Kami akan segera menghubungi Anda kembali untuk konfirmasi jadwal. Mohon ditunggu ya! 🙏',
        };
    }

    /**
     * Get WhatsApp URL for specific status.
     */
    public function getWhatsappUrl(?string $status = null): string
    {
        $phone = $this->customer?->whatsapp_number ?? '';
        $text = $this->getWhatsappMessage($status);

        return 'https://wa.me/'.$phone.'?text='.urlencode($text);
    }

    /**
     * Get all status messages and URLs as an array for frontend binding.
     *
     * @return array<string, array{label: string, message: string, url: string}>
     */
    public function getStatusWhatsappDataAttribute(): array
    {
        $statuses = ['PENDING', 'CONFIRMED', 'SEATED', 'COMPLETED', 'CANCELLED'];
        $result = [];

        foreach ($statuses as $st) {
            $result[$st] = [
                'label' => match ($st) {
                    'CONFIRMED' => 'Kirim WA Konfirmasi (Confirmed)',
                    'SEATED' => 'Kirim WA Tamu Tiba (Seated)',
                    'COMPLETED' => 'Kirim WA Terima Kasih (Completed)',
                    'CANCELLED' => 'Kirim WA Pembatalan (Cancelled)',
                    default => 'Kirim WA Status Pending',
                },
                'message' => $this->getWhatsappMessage($st),
                'url' => $this->getWhatsappUrl($st),
            ];
        }

        return $result;
    }
}
