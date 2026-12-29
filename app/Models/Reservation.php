<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Reservation extends Model
{
    use HasFactory;

    public const BUSINESS_TIMEZONE = 'Asia/Jakarta';

    public const MIN_ADVANCE_DAYS = 3;

    /**
     * Banquet session operating windows in WIB (Asia/Jakarta).
     *
     * @var array<string, array{start: string, end: string}>
     */
    public const SESSION_WINDOWS = [
        'MORNING' => ['start' => '08:00', 'end' => '14:00'],
        'EVENING' => ['start' => '16:00', 'end' => '22:00'],
        'FULL_DAY' => ['start' => '08:00', 'end' => '22:00'],
    ];

    /**
     * Earliest selectable banquet event date in business timezone (H-3 minimum advance booking).
     */
    public static function minimumBookingDate(?Carbon $now = null): Carbon
    {
        $wibNow = ($now ?? Carbon::now(self::BUSINESS_TIMEZONE))->copy()->setTimezone(self::BUSINESS_TIMEZONE);

        return $wibNow->startOfDay()->addDays(self::MIN_ADVANCE_DAYS);
    }

    /**
     * Determine whether a banquet session on the given date is no longer bookable.
     */
    public static function isSessionExpiredForDate(string|Carbon $date, string $session, ?Carbon $now = null): bool
    {
        $wibNow = ($now ?? Carbon::now(self::BUSINESS_TIMEZONE))->copy()->setTimezone(self::BUSINESS_TIMEZONE);
        $targetDate = ($date instanceof Carbon ? $date->copy() : Carbon::parse($date, self::BUSINESS_TIMEZONE))
            ->setTimezone(self::BUSINESS_TIMEZONE)
            ->startOfDay();

        if ($targetDate->lt(self::minimumBookingDate($wibNow))) {
            return true;
        }

        if ($targetDate->isSameDay($wibNow)) {
            $startTime = self::SESSION_WINDOWS[$session]['start'] ?? null;
            if ($startTime !== null) {
                $sessionStart = $targetDate->copy()->setTimeFromTimeString($startTime);

                return $wibNow->greaterThanOrEqualTo($sessionStart);
            }
        }

        return false;
    }

    /**
     * @var list<string>
     */
    protected $fillable = [
        'reservation_code',
        'customer_id',
        'package_id',
        'event_date',
        'session',
        'estimated_pax',
        'reservation_type',
        'status',
        'special_requests',
        'total_amount',
    ];

    /**
     * Get attributes to cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'estimated_pax' => 'integer',
            'total_amount' => 'decimal:2',
        ];
    }

    /**
     * Customer who made the reservation.
     *
     * @return BelongsTo<Customer, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Selected event package.
     *
     * @return BelongsTo<EventPackage, $this>
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(EventPackage::class, 'package_id');
    }

    /**
     * Associated schedule slot.
     *
     * @return HasOne<CalendarSchedule, $this>
     */
    public function calendarSchedule(): HasOne
    {
        return $this->hasOne(CalendarSchedule::class);
    }

    /**
     * Associated payments.
     *
     * @return HasMany<Payment, $this>
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get human-readable session label.
     */
    public function getSessionLabelAttribute(): string
    {
        return match ($this->session) {
            'MORNING' => 'Morning (08:00 - 14:00)',
            'EVENING' => 'Evening (16:00 - 22:00)',
            'FULL_DAY' => 'Full Day (08:00 - 22:00)',
            default => $this->session,
        };
    }

    /**
     * Status badge styling classes.
     *
     * @return array{badge: string, text: string}
     */
    public function getStatusStyleAttribute(): array
    {
        return match ($this->status) {
            'CONFIRMED' => [
                'badge' => 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30',
                'text' => 'Terkonfirmasi (CONFIRMED)',
            ],
            'PENDING' => [
                'badge' => 'bg-amber-500/15 text-amber-400 border border-amber-500/30',
                'text' => 'Menunggu (PENDING)',
            ],
            'CANCELLED' => [
                'badge' => 'bg-rose-500/15 text-rose-400 border border-rose-500/30',
                'text' => 'Dibatalkan (CANCELLED)',
            ],
            default => [
                'badge' => 'bg-zinc-700/30 text-zinc-300 border border-zinc-600/30',
                'text' => $this->status,
            ],
        };
    }

    /**
     * Generate customized WhatsApp notification message based on status for Banquet Hall.
     */
    public function getWhatsappMessage(?string $status = null): string
    {
        $targetStatus = $status ?? $this->status;
        $customerName = $this->customer?->name ?? 'Bapak/Ibu Calon Mempelai / Klien';
        $code = $this->reservation_code;
        $date = Carbon::parse($this->event_date)->translatedFormat('l, d F Y');
        $session = $this->session_label;
        $pax = $this->estimated_pax;
        $packageName = $this->package?->name ?? 'Custom Banquet Package';

        return match ($targetStatus) {
            'CONFIRMED' => "🏛️ *HELIOS GRAND BANQUET - RESERVASI RESMI TERKONFIRMASI & TERKUNCI*\n"
                ."━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                ."Selamat Bapak/Ibu *{$customerName}*! 🎉\n\n"
                ."Reservasi tanggal acara Anda di *HELIOS Grand Banquet Hall* telah resmi *DIKONFIRMASI (CONFIRMED & BOOKED)*.\n\n"
                ."📋 *Kode Reservasi:* #{$code}\n"
                ."📅 *Tanggal Acara:* {$date}\n"
                ."🕒 *Sesi Acara:* {$session}\n"
                ."👥 *Estimasi Tamu:* {$pax} Pax\n"
                ."📦 *Paket Banquet:* {$packageName}\n"
                ."🔒 *Status Kalender:* RESMI TERKUNCI (BOOKED)\n\n"
                ."Jadwal venue telah kami amankan secara permanen di sistem. Tim Event Specialist HELIOS akan mendampingi Anda untuk tahap koordinasi teknis, denah ballroom, dan sesi Food Tasting.\n\n"
                .'Terima kasih atas kepercayaan Anda merayakan perhelatan akbar bersama HELIOS! 🥂',

            'CANCELLED' => "🏛️ *HELIOS GRAND BANQUET - PEMBERITAHUAN PEMBATALAN RESERVASI*\n"
                ."━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                ."Halo Bapak/Ibu *{$customerName}*,\n\n"
                ."Kami menginformasikan bahwa reservasi Grand Banquet Hall dengan rincian:\n\n"
                ."📋 *Kode Reservasi:* #{$code}\n"
                ."📅 *Tanggal Acara:* {$date}\n"
                ."🕒 *Sesi Acara:* {$session}\n"
                ."📦 *Paket:* {$packageName}\n\n"
                ."Telah resmi *DIBATALKAN (CANCELLED)* dan slot tanggal tersebut telah dibebaskan kembali pada kalender publik kami.\n\n"
                .'Apabila di kemudian hari Anda memerlukan jadwal alternatif atau ingin berkonsultasi kembali mengenai perencanaan acara, kami dengan senang hati siap melayani Anda. Terima kasih.',

            default => "🏛️ *HELIOS GRAND BANQUET - STATUS RESERVASI PENDING (HOLD)*\n"
                ."━━━━━━━━━━━━━━━━━━━━━━━━━━\n"
                ."Halo Bapak/Ibu *{$customerName}*,\n\n"
                ."Terima kasih telah memilih *HELIOS Grand Banquet Hall* untuk acara istimewa Anda. Rincian inkuiri reservasi Anda:\n\n"
                ."📋 *Kode Reservasi:* #{$code}\n"
                ."📅 *Tanggal Acara:* {$date}\n"
                ."🕒 *Sesi Acara:* {$session}\n"
                ."👥 *Estimasi Tamu:* {$pax} Pax\n"
                ."📦 *Paket:* {$packageName}\n\n"
                ."Saat ini status reservasi Anda adalah *PENDING (HOLD 24 JAM)*. Slot tanggal sementara kami amankan. Untuk verifikasi jadwal resmi dan penguncian tanggal pada kalender, mohon lakukan koordinasi pembayaran Down Payment (DP).\n\n"
                .'Silakan balas pesan ini untuk instruksi pembayaran atau bantuan sales banquet kami. Terima kasih! 🙏',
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
        $statuses = ['PENDING', 'CONFIRMED', 'CANCELLED'];
        $result = [];

        foreach ($statuses as $st) {
            $result[$st] = [
                'label' => match ($st) {
                    'CONFIRMED' => 'Kirim WA Konfirmasi (Confirmed & Locked)',
                    'CANCELLED' => 'Kirim WA Pembatalan (Cancelled)',
                    default => 'Kirim WA Status Pending (Hold)',
                },
                'message' => $this->getWhatsappMessage($st),
                'url' => $this->getWhatsappUrl($st),
            ];
        }

        return $result;
    }
}
