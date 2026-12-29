<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\TableReservation;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class AdminNotificationService
{
    /**
     * Cache key prefix for read notification IDs.
     */
    public const READ_CACHE_PREFIX = 'admin_read_notifs_';

    /**
     * Get read notification IDs for a given user.
     *
     * @return array<int, string>
     */
    public function getReadNotificationIds(?int $userId = null): array
    {
        $uid = $userId ?? Auth::id() ?? 0;
        if ($uid === 0) {
            return [];
        }

        $cached = Cache::get(self::READ_CACHE_PREFIX.$uid, []);

        return is_array($cached) ? $cached : [];
    }

    /**
     * Mark one or more notification IDs as read.
     *
     * @param  string|array<int, string>  $notifIds
     * @return array<int, string>
     */
    public function markAsRead(string|array $notifIds, ?int $userId = null): array
    {
        $uid = $userId ?? Auth::id() ?? 0;
        if ($uid === 0) {
            return [];
        }

        $existing = $this->getReadNotificationIds($uid);
        $toAdd = is_array($notifIds) ? $notifIds : [$notifIds];
        $merged = array_values(array_unique(array_merge($existing, $toAdd)));

        Cache::put(self::READ_CACHE_PREFIX.$uid, $merged, now()->addDays(30));

        return $merged;
    }

    /**
     * Mark all current notifications as read.
     *
     * @return array<int, string>
     */
    public function markAllAsRead(?int $userId = null): array
    {
        $uid = $userId ?? Auth::id() ?? 0;
        if ($uid === 0) {
            return [];
        }

        $allIds = $this->getNotifications($uid)->pluck('id')->all();

        return $this->markAsRead($allIds, $uid);
    }

    /**
     * Get all active admin notifications categorized and prioritized.
     *
     * @return Collection<int, array{
     *     id: string,
     *     category: string,
     *     type: string,
     *     badge: string,
     *     badge_class: string,
     *     icon: string,
     *     icon_color: string,
     *     title: string,
     *     message: string,
     *     time_label: string,
     *     action_url: string,
     *     action_label: string,
     *     whatsapp_url: ?string,
     *     whatsapp_label: ?string,
     *     urgency: string,
     *     timestamp: Carbon,
     *     is_read: bool
     * }>
     */
    public function getNotifications(?int $userId = null): Collection
    {
        $notifications = collect();
        $now = Carbon::now();
        $readIds = $this->getReadNotificationIds($userId);

        // ---------------------------------------------------------------------
        // 1. TODAY'S BRIEFING (Operational Overview for Today)
        // ---------------------------------------------------------------------
        $todayBanquet = Reservation::where('status', 'CONFIRMED')
            ->whereDate('event_date', $now->toDateString())
            ->with(['customer', 'package'])
            ->get();

        $todayTables = TableReservation::whereIn('status', ['PENDING', 'CONFIRMED', 'SEATED'])
            ->whereDate('reservation_date', $now->toDateString())
            ->with(['customer', 'package'])
            ->get();

        if ($todayBanquet->isNotEmpty() || $todayTables->isNotEmpty()) {
            $banquetCount = $todayBanquet->count();
            $tableCount = $todayTables->count();
            $totalGuests = $todayBanquet->sum('estimated_pax') + $todayTables->sum('pax');

            $notifications->push([
                'id' => 'briefing_'.$now->format('Ymd'),
                'category' => 'briefing',
                'type' => 'today_briefing',
                'badge' => 'AGENDA HARI INI',
                'badge_class' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
                'icon' => 'fa-solid fa-clipboard-check',
                'icon_color' => 'text-emerald-400',
                'title' => 'Agenda Operasional Hari Ini ('.$now->translatedFormat('d M Y').')',
                'message' => "Terdapat {$banquetCount} Acara Banquet Hall & {$tableCount} Reservasi Meja Restoran (Total ±{$totalGuests} Tamu). Pastikan tim banquet dan dapur siap.",
                'time_label' => 'Hari Ini',
                'action_url' => route('admin.dashboard'),
                'action_label' => 'Buka Dashboard',
                'whatsapp_url' => null,
                'whatsapp_label' => null,
                'urgency' => 'info',
                'timestamp' => $now->copy()->startOfDay(),
            ]);
        }

        // ---------------------------------------------------------------------
        // 2. TIME-SENSITIVE: HOLD 24 JAM HAMPIR HABIS (<= 4 Jam Tersisa)
        // ---------------------------------------------------------------------
        $pendingHolds = Reservation::where('status', 'PENDING')
            ->where('reservation_type', 'LOCK_DATE')
            ->where('created_at', '>=', $now->copy()->subHours(24))
            ->with(['customer', 'package'])
            ->get();

        foreach ($pendingHolds as $hold) {
            $hoursPassed = $hold->created_at->diffInHours($now);
            $hoursLeft = max(1, 24 - (int) $hoursPassed);

            // Trigger when 4 hours or fewer remain
            if ($hoursLeft <= 4) {
                $customerName = $hold->customer?->name ?? 'Kustomer';
                $phone = $hold->customer?->whatsapp_number ?? '';
                $eventDateStr = Carbon::parse($hold->event_date)->translatedFormat('d M Y');

                $waReminderText = "Halo Bapak/Ibu {$customerName}, kami dari HELIOS Grand Banquet ingin menginformasikan bahwa batas waktu hold reservasi Anda (Kode: #{$hold->reservation_code} untuk tanggal {$eventDateStr}) tersisa {$hoursLeft} jam lagi. Apakah ada kendala dalam proses transfer DP? Terima kasih.";
                $waUrl = $phone ? 'https://wa.me/'.$phone.'?text='.urlencode($waReminderText) : null;

                $notifications->push([
                    'id' => 'hold_warn_'.$hold->id,
                    'category' => 'time',
                    'type' => 'hold_warning',
                    'badge' => "HOLD SISA {$hoursLeft} JAM",
                    'badge_class' => 'bg-rose-500/20 text-rose-300 border-rose-500/40 animate-pulse',
                    'icon' => 'fa-solid fa-hourglass-half',
                    'icon_color' => 'text-rose-400',
                    'title' => "Batas Waktu Hold: #{$hold->reservation_code} ({$customerName})",
                    'message' => "Slot tanggal {$eventDateStr} tersisa {$hoursLeft} jam sebelum sistem membatalkan otomatis dan melepaskan tanggal ke publik.",
                    'time_label' => "Sisa {$hoursLeft} jam",
                    'action_url' => route('admin.reservations.show', $hold->id),
                    'action_label' => 'Detail Reservasi',
                    'whatsapp_url' => $waUrl,
                    'whatsapp_label' => 'Hubungi Kustomer via WA',
                    'urgency' => 'urgent',
                    'timestamp' => $hold->created_at,
                ]);
            }
        }

        // ---------------------------------------------------------------------
        // 3. TIME-SENSITIVE: PELUNASAN JATUH TEMPO (H-7 dan H-3 Acara Hall)
        // ---------------------------------------------------------------------
        $upcomingBanquet = Reservation::where('status', 'CONFIRMED')
            ->whereDate('event_date', '>=', $now->toDateString())
            ->whereDate('event_date', '<=', $now->copy()->addDays(7)->toDateString())
            ->with(['customer', 'package', 'payments'])
            ->get();

        foreach ($upcomingBanquet as $res) {
            $paidAmount = $res->payments->where('status', 'VERIFIED')->sum('amount');
            $expectedTotal = (float) ($res->total_amount ?? (($res->package?->price_per_pax ?? 0) * $res->estimated_pax));
            $remaining = max(0, $expectedTotal - $paidAmount);

            if ($remaining > 0) {
                $daysLeft = (int) $now->copy()->startOfDay()->diffInDays(Carbon::parse($res->event_date)->startOfDay(), false);
                $customerName = $res->customer?->name ?? 'Kustomer';
                $phone = $res->customer?->whatsapp_number ?? '';
                $eventDateStr = Carbon::parse($res->event_date)->translatedFormat('d M Y');
                $remainingFormatted = 'Rp '.number_format($remaining, 0, ',', '.');

                $isUrgent = ($daysLeft <= 3);
                $badgeText = ($daysLeft === 0) ? 'PELUNASAN HARI H' : "PELUNASAN JATUH TEMPO (H-{$daysLeft})";
                $badgeClass = $isUrgent
                    ? 'bg-amber-500/20 text-[#F5D77F] border-amber-500/40'
                    : 'bg-yellow-500/15 text-yellow-300 border-yellow-500/30';

                $waSettlementText = "Halo Bapak/Ibu {$customerName}, kami dari Manajemen HELIOS menginformasikan bahwa acara Anda (Kode: #{$res->reservation_code}) akan berlangsung pada {$eventDateStr} (".($daysLeft == 0 ? 'Hari ini' : "H-{$daysLeft}")."). Mohon kesediaannya untuk menyelesaikan sisa pelunasan sebesar {$remainingFormatted}. Pembayaran dapat ditransfer melalui rekening resmi HELIOS. Terima kasih.";
                $waUrl = $phone ? 'https://wa.me/'.$phone.'?text='.urlencode($waSettlementText) : null;

                $notifications->push([
                    'id' => 'settlement_'.$res->id,
                    'category' => 'time',
                    'type' => 'settlement_due',
                    'badge' => $badgeText,
                    'badge_class' => $badgeClass,
                    'icon' => 'fa-solid fa-file-invoice-dollar',
                    'icon_color' => 'text-[#F5D77F]',
                    'title' => "Pelunasan Belum Selesai: #{$res->reservation_code}",
                    'message' => "Acara {$customerName} berlangsung ".($daysLeft == 0 ? 'HARI INI' : "dalam {$daysLeft} hari")." ({$eventDateStr}). Sisa tagihan: {$remainingFormatted}.",
                    'time_label' => ($daysLeft === 0) ? 'Hari Ini' : "H-{$daysLeft}",
                    'action_url' => route('admin.reservations.show', $res->id),
                    'action_label' => 'Input / Cek Pelunasan',
                    'whatsapp_url' => $waUrl,
                    'whatsapp_label' => 'Ingatkan via WA',
                    'urgency' => $isUrgent ? 'urgent' : 'warning',
                    'timestamp' => Carbon::parse($res->event_date),
                ]);
            }
        }

        // ---------------------------------------------------------------------
        // 4. TIME-SENSITIVE: HOLD OTOMATIS TERLEPAS OLEH SISTEM (3 Hari Terakhir)
        // ---------------------------------------------------------------------
        $recentlyCancelledHolds = Reservation::where('status', 'CANCELLED')
            ->where('special_requests', 'LIKE', '%Sistem: Dibatalkan otomatis%')
            ->where('updated_at', '>=', $now->copy()->subDays(3))
            ->with(['customer', 'package'])
            ->latest('updated_at')
            ->take(5)
            ->get();

        foreach ($recentlyCancelledHolds as $cancelled) {
            $customerName = $cancelled->customer?->name ?? 'Kustomer';
            $eventDateStr = Carbon::parse($cancelled->event_date)->translatedFormat('d M Y');

            $notifications->push([
                'id' => 'hold_exp_'.$cancelled->id,
                'category' => 'time',
                'type' => 'hold_expired',
                'badge' => 'SLOT DILEPAS SISTEM',
                'badge_class' => 'bg-zinc-700/40 text-zinc-300 border-zinc-600/40',
                'icon' => 'fa-solid fa-calendar-xmark',
                'icon_color' => 'text-zinc-400',
                'title' => "Hold Hangus: #{$cancelled->reservation_code} ({$customerName})",
                'message' => "Batas waktu DP 24 jam telah habis. Tanggal {$eventDateStr} ({$cancelled->session_label}) kini terbuka kembali di kalender publik. (Bisa dipulihkan jika kustomer transfer kemudian).",
                'time_label' => $cancelled->updated_at->diffForHumans(),
                'action_url' => route('admin.reservations.show', $cancelled->id),
                'action_label' => 'Buka Data / Pulihkan',
                'whatsapp_url' => null,
                'whatsapp_label' => null,
                'urgency' => 'info',
                'timestamp' => $cancelled->updated_at,
            ]);
        }

        // ---------------------------------------------------------------------
        // 5. ACTION REQUIRED: BOOKING BARU BANQUET HALL (PENDING)
        // ---------------------------------------------------------------------
        $newBanquet = Reservation::where('status', 'PENDING')
            ->with(['customer', 'package'])
            ->latest('created_at')
            ->take(10)
            ->get();

        foreach ($newBanquet as $nb) {
            $customerName = $nb->customer?->name ?? 'Kustomer';
            $eventDateStr = Carbon::parse($nb->event_date)->translatedFormat('d M Y');
            $phone = $nb->customer?->whatsapp_number ?? '';

            $waUrl = $phone ? $nb->getWhatsappUrl('PENDING') : null;

            $notifications->push([
                'id' => 'new_banquet_'.$nb->id,
                'category' => 'booking',
                'type' => 'new_banquet',
                'badge' => 'BOOKING HALL BARU',
                'badge_class' => 'bg-[#D4AF37]/20 text-[#F5D77F] border-[#D4AF37]/40',
                'icon' => 'fa-solid fa-crown',
                'icon_color' => 'text-[#D4AF37]',
                'title' => "Booking Hall Baru: #{$nb->reservation_code}",
                'message' => "{$customerName} memesan {$nb->package?->name} untuk {$eventDateStr} ({$nb->session_label}, {$nb->estimated_pax} Pax). Harap kirim info rekening DP.",
                'time_label' => $nb->created_at->diffForHumans(),
                'action_url' => route('admin.reservations.show', $nb->id),
                'action_label' => 'Review Booking',
                'whatsapp_url' => $waUrl,
                'whatsapp_label' => 'Kirim Instruksi DP via WA',
                'urgency' => 'warning',
                'timestamp' => $nb->created_at,
            ]);
        }

        // ---------------------------------------------------------------------
        // 6. ACTION REQUIRED: BOOKING BARU MEJA RESTO (PENDING)
        // ---------------------------------------------------------------------
        $newTables = TableReservation::where('status', 'PENDING')
            ->with(['customer', 'package'])
            ->latest('created_at')
            ->take(10)
            ->get();

        foreach ($newTables as $nt) {
            $customerName = $nt->customer?->name ?? 'Kustomer';
            $resDateStr = Carbon::parse($nt->reservation_date)->translatedFormat('d M Y');
            $phone = $nt->customer?->whatsapp_number ?? '';

            $waUrl = $phone ? $nt->getWhatsappUrl('PENDING') : null;

            $notifications->push([
                'id' => 'new_table_'.$nt->id,
                'category' => 'booking',
                'type' => 'new_table',
                'badge' => 'RESERVASI MEJA BARU',
                'badge_class' => 'bg-sky-500/20 text-sky-300 border-sky-500/40',
                'icon' => 'fa-solid fa-chair',
                'icon_color' => 'text-sky-400',
                'title' => "Reservasi Meja Resto: #{$nt->reservation_code}",
                'message' => "{$customerName} ({$nt->pax} Orang) memesan untuk {$resDateStr} jam {$nt->reservation_time} WIB. Paket: ".($nt->package?->name ?? 'Standard Dining').'.',
                'time_label' => $nt->created_at->diffForHumans(),
                'action_url' => route('admin.table-reservations.index', ['status' => 'PENDING', 'search' => $nt->reservation_code]),
                'action_label' => 'Konfirmasi Meja',
                'whatsapp_url' => $waUrl,
                'whatsapp_label' => 'Chat Kustomer via WA',
                'urgency' => 'warning',
                'timestamp' => $nt->created_at,
            ]);
        }

        // ---------------------------------------------------------------------
        // 7. OPERASIONAL HARI-H: TAMU RESTO TERLAMBAT (> 30 Menit)
        // ---------------------------------------------------------------------
        $todayConfirmedTables = TableReservation::where('status', 'CONFIRMED')
            ->whereDate('reservation_date', $now->toDateString())
            ->with('customer')
            ->get();

        foreach ($todayConfirmedTables as $lt) {
            try {
                $targetTime = Carbon::createFromFormat('Y-m-d H:i:s', $now->toDateString().' '.$lt->reservation_time);
            } catch (\Throwable) {
                try {
                    $targetTime = Carbon::createFromFormat('Y-m-d H:i', $now->toDateString().' '.$lt->reservation_time);
                } catch (\Throwable) {
                    $targetTime = null;
                }
            }

            if ($targetTime && $now->greaterThan($targetTime->copy()->addMinutes(30))) {
                $customerName = $lt->customer?->name ?? 'Kustomer';
                $phone = $lt->customer?->whatsapp_number ?? '';
                $tableStr = $lt->table_number ? "Meja {$lt->table_number}" : 'Meja Belum Ditentukan';

                $waLateText = "Halo Bapak/Ibu {$customerName}, kami dari HELIOS Restaurant ingin mengonfirmasi kedatangan Anda untuk reservasi #{$lt->reservation_code} ({$tableStr}, {$lt->pax} Orang) jadwal jam {$lt->reservation_time} WIB. Apakah Anda sedang dalam perjalanan menuju restoran? Terima kasih.";
                $waUrl = $phone ? 'https://wa.me/'.$phone.'?text='.urlencode($waLateText) : null;

                $notifications->push([
                    'id' => 'late_table_'.$lt->id,
                    'category' => 'briefing',
                    'type' => 'table_late',
                    'badge' => 'TAMU BELUM TIBA (>30M)',
                    'badge_class' => 'bg-amber-500/20 text-amber-300 border-amber-500/40',
                    'icon' => 'fa-solid fa-user-clock',
                    'icon_color' => 'text-amber-400',
                    'title' => "Keterlambatan Tamu Meja: #{$lt->reservation_code}",
                    'message' => "{$customerName} ({$tableStr}, {$lt->pax} Tamu) belum hadir setelah 30 menit dari jam reservasi ({$lt->reservation_time} WIB).",
                    'time_label' => 'Terlambat > 30m',
                    'action_url' => route('admin.table-reservations.index', ['search' => $lt->reservation_code]),
                    'action_label' => 'Cek Status Meja',
                    'whatsapp_url' => $waUrl,
                    'whatsapp_label' => 'Tanyakan via WA',
                    'urgency' => 'warning',
                    'timestamp' => $targetTime,
                ]);
            }
        }

        // Sort by urgency ('urgent' first, then 'warning', then 'info') and recency
        $urgencyWeight = [
            'urgent' => 1,
            'warning' => 2,
            'info' => 3,
        ];

        return $notifications->map(function ($item) use ($readIds) {
            $item['is_read'] = in_array($item['id'], $readIds);

            return $item;
        })->sortBy(function ($item) use ($urgencyWeight) {
            return $urgencyWeight[$item['urgency']] ?? 99;
        })->values();
    }

    /**
     * Get unread or action-required notification count.
     */
    public function getActionRequiredCount(?int $userId = null): int
    {
        $readIds = $this->getReadNotificationIds($userId);

        return $this->getNotifications($userId)
            ->filter(function ($item) use ($readIds) {
                return ! in_array($item['id'], $readIds) && in_array($item['urgency'], ['urgent', 'warning']);
            })
            ->count();
    }

    /**
     * Get total unread notifications count.
     */
    public function getUnreadCount(?int $userId = null): int
    {
        $readIds = $this->getReadNotificationIds($userId);

        return $this->getNotifications($userId)
            ->filter(fn ($item) => ! in_array($item['id'], $readIds))
            ->count();
    }
}
