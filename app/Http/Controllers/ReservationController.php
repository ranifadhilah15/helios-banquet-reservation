<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservationRequest;
use App\Mail\ReservationSubmittedNotification;
use App\Models\CalendarSchedule;
use App\Models\Customer;
use App\Models\EventPackage;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ReservationController extends Controller
{
    /**
     * Display the banquet reservation page with packages and calendar.
     */
    public function index(): View
    {
        $packages = EventPackage::where('is_active', true)->get();
        $calendarMeta = $this->buildCalendarMeta();

        return view('reservations.index', compact('packages', 'calendarMeta'));
    }

    /**
     * Check real-time date and session availability for a specific month and year.
     */
    public function checkAvailability(Request $request): JsonResponse
    {
        $nowWib = Carbon::now(Reservation::BUSINESS_TIMEZONE);
        $year = (int) $request->query('year', $nowWib->year);
        $month = (int) $request->query('month', $nowWib->month);

        $schedules = CalendarSchedule::query()
            ->whereYear('schedule_date', $year)
            ->whereMonth('schedule_date', $month)
            ->get(['id', 'schedule_date', 'session', 'status', 'blocked_reason']);

        // Group by date for frontend calendar consumption
        $grouped = [];
        foreach ($schedules as $schedule) {
            $dateStr = Carbon::parse($schedule->schedule_date)->format('Y-m-d');
            if (! isset($grouped[$dateStr])) {
                $grouped[$dateStr] = [];
            }
            $grouped[$dateStr][$schedule->session] = [
                'status' => $schedule->status,
                'blocked_reason' => $schedule->blocked_reason,
            ];
        }

        // Enforce Session Interdependence (Overlap Conflicts):
        // 1. If FULL_DAY is booked/held/blocked -> MORNING & EVENING are NOT_AVAILABLE
        // 2. If MORNING or EVENING is booked/held/blocked -> FULL_DAY is NOT_AVAILABLE
        foreach ($grouped as $dateStr => $daySessions) {
            $fullDayStatus = $daySessions['FULL_DAY']['status'] ?? 'AVAILABLE';
            $isFullDayOccupied = in_array($fullDayStatus, ['BOOKED', 'PENDING_HOLD', 'BLOCKED_MANUAL']);

            $morningStatus = $daySessions['MORNING']['status'] ?? 'AVAILABLE';
            $isMorningOccupied = in_array($morningStatus, ['BOOKED', 'PENDING_HOLD', 'BLOCKED_MANUAL']);

            $eveningStatus = $daySessions['EVENING']['status'] ?? 'AVAILABLE';
            $isEveningOccupied = in_array($eveningStatus, ['BOOKED', 'PENDING_HOLD', 'BLOCKED_MANUAL']);

            if ($isFullDayOccupied) {
                $statusDesc = match ($fullDayStatus) {
                    'BOOKED' => 'is Booked',
                    'PENDING_HOLD' => 'is on 24h Hold',
                    'BLOCKED_MANUAL' => 'is Closed',
                    default => 'is Not Available',
                };
                $conflictReason = "Not Available (Full Day Session {$statusDesc})";

                if (! isset($grouped[$dateStr]['MORNING']) || $grouped[$dateStr]['MORNING']['status'] === 'AVAILABLE') {
                    $grouped[$dateStr]['MORNING'] = [
                        'status' => 'NOT_AVAILABLE',
                        'blocked_reason' => $conflictReason,
                        'conflict_with' => 'FULL_DAY',
                    ];
                }

                if (! isset($grouped[$dateStr]['EVENING']) || $grouped[$dateStr]['EVENING']['status'] === 'AVAILABLE') {
                    $grouped[$dateStr]['EVENING'] = [
                        'status' => 'NOT_AVAILABLE',
                        'blocked_reason' => $conflictReason,
                        'conflict_with' => 'FULL_DAY',
                    ];
                }
            }

            if ($isMorningOccupied || $isEveningOccupied) {
                if (! isset($grouped[$dateStr]['FULL_DAY']) || $grouped[$dateStr]['FULL_DAY']['status'] === 'AVAILABLE') {
                    if ($isMorningOccupied && $isEveningOccupied) {
                        $reason = 'Not Available (Morning & Evening Sessions are Booked)';
                    } elseif ($isMorningOccupied) {
                        $mDesc = $morningStatus === 'PENDING_HOLD' ? 'is on 24h Hold' : 'is Booked';
                        $reason = "Not Available (Morning Session {$mDesc})";
                    } else {
                        $eDesc = $eveningStatus === 'PENDING_HOLD' ? 'is on 24h Hold' : 'is Booked';
                        $reason = "Not Available (Evening Session {$eDesc})";
                    }

                    $grouped[$dateStr]['FULL_DAY'] = [
                        'status' => 'NOT_AVAILABLE',
                        'blocked_reason' => $reason,
                        'conflict_with' => $isMorningOccupied && $isEveningOccupied ? 'BOTH' : ($isMorningOccupied ? 'MORNING' : 'EVENING'),
                    ];
                }
            }
        }

        return response()->json([
            'year' => $year,
            'month' => $month,
            'schedules' => $grouped,
            'meta' => $this->buildCalendarMeta($nowWib),
        ]);
    }

    /**
     * Build authoritative WIB schedule window metadata for calendar rendering.
     *
     * @return array{
     *     timezone: string,
     *     today: string,
     *     min_booking_date: string,
     *     min_advance_days: int,
     *     current_time: string,
     *     session_windows: array<string, array{start: string, end: string}>
     * }
     */
    private function buildCalendarMeta(?Carbon $now = null): array
    {
        $nowWib = ($now ?? Carbon::now(Reservation::BUSINESS_TIMEZONE))->copy()->setTimezone(Reservation::BUSINESS_TIMEZONE);

        return [
            'timezone' => Reservation::BUSINESS_TIMEZONE,
            'today' => $nowWib->toDateString(),
            'min_booking_date' => Reservation::minimumBookingDate($nowWib)->toDateString(),
            'min_advance_days' => Reservation::MIN_ADVANCE_DAYS,
            'current_time' => $nowWib->format('H:i'),
            'session_windows' => Reservation::SESSION_WINDOWS,
        ];
    }

    /**
     * Store new reservation with database transaction locking to prevent double-booking.
     */
    public function store(StoreReservationRequest $request): JsonResponse
    {
        try {
            return DB::transaction(function () use ($request) {
                $date = $request->validated('event_date');
                $session = $request->validated('session');

                // Enforce concurrency lock on existing slot
                $existingSchedule = CalendarSchedule::whereDate('schedule_date', $date)
                    ->where('session', $session)
                    ->lockForUpdate()
                    ->first();

                // If date/session is already booked, blocked, or held by lock_date
                if ($existingSchedule && in_array($existingSchedule->status, ['BOOKED', 'BLOCKED_MANUAL', 'PENDING_HOLD'])) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Maaf, tanggal dan sesi waktu yang Anda pilih baru saja dipesan atau sedang tidak tersedia. Silakan pilih tanggal atau sesi alternatif pada kalender.',
                    ], 422);
                }

                // Enforce Mutual Exclusion Conflict between FULL_DAY and MORNING / EVENING
                if ($session === 'FULL_DAY') {
                    $conflictingSession = CalendarSchedule::whereDate('schedule_date', $date)
                        ->whereIn('session', ['MORNING', 'EVENING'])
                        ->whereIn('status', ['BOOKED', 'BLOCKED_MANUAL', 'PENDING_HOLD'])
                        ->lockForUpdate()
                        ->first();

                    if ($conflictingSession) {
                        $conflictLabel = $conflictingSession->session === 'MORNING' ? 'Pagi (Morning)' : 'Malam (Evening)';

                        return response()->json([
                            'success' => false,
                            'message' => "Maaf, sesi {$conflictLabel} pada tanggal ini sudah dipesan atau sedang tidak tersedia, sehingga sesi Full Day tidak dapat dipesan.",
                        ], 422);
                    }
                } else {
                    // Session is MORNING or EVENING
                    $conflictingFullDay = CalendarSchedule::whereDate('schedule_date', $date)
                        ->where('session', 'FULL_DAY')
                        ->whereIn('status', ['BOOKED', 'BLOCKED_MANUAL', 'PENDING_HOLD'])
                        ->lockForUpdate()
                        ->first();

                    if ($conflictingFullDay) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Maaf, sesi Full Day pada tanggal ini sudah dipesan atau sedang tidak tersedia, sehingga sesi Pagi maupun Malam tidak dapat dipesan.',
                        ], 422);
                    }
                }

                // Customer upsert
                $customer = Customer::firstOrCreate(
                    ['email' => $request->validated('email')],
                    [
                        'name' => $request->validated('name'),
                        'phone_number' => $request->validated('phone_number'),
                        'address' => $request->validated('address'),
                    ]
                );

                $customer->update([
                    'name' => $request->validated('name'),
                    'phone_number' => $request->validated('phone_number'),
                    'address' => $request->validated('address') ?? $customer->address,
                ]);

                // Package & total calculation
                $package = EventPackage::findOrFail($request->validated('package_id'));
                $totalAmount = (int) $request->validated('estimated_pax') * (float) $package->price_per_pax;

                // Unique reservation code (e.g., HL-202611-9A8B)
                $dateCode = Carbon::parse($date)->format('ym');
                $randomCode = strtoupper(Str::random(4));
                $reservationCode = "HL-{$dateCode}-{$randomCode}";

                while (Reservation::where('reservation_code', $reservationCode)->exists()) {
                    $randomCode = strtoupper(Str::random(4));
                    $reservationCode = "HL-{$dateCode}-{$randomCode}";
                }

                $reservation = Reservation::create([
                    'reservation_code' => $reservationCode,
                    'customer_id' => $customer->id,
                    'package_id' => $package->id,
                    'event_date' => $date,
                    'session' => $session,
                    'estimated_pax' => $request->validated('estimated_pax'),
                    'reservation_type' => $request->validated('reservation_type'),
                    'status' => 'PENDING',
                    'special_requests' => $request->validated('special_requests'),
                    'total_amount' => $totalAmount,
                ]);

                // Update calendar schedule
                $newStatus = ($request->validated('reservation_type') === 'LOCK_DATE') ? 'PENDING_HOLD' : 'AVAILABLE';
                $reason = ($request->validated('reservation_type') === 'LOCK_DATE')
                    ? "Lock Date Hold 24 Jam (#{$reservation->reservation_code} - {$customer->name})"
                    : "Inquiry Konsultasi (#{$reservation->reservation_code} - {$customer->name})";

                if ($existingSchedule) {
                    $existingSchedule->update([
                        'reservation_id' => $reservation->id,
                        'status' => $newStatus,
                        'blocked_reason' => $reason,
                    ]);
                } else {
                    CalendarSchedule::create([
                        'reservation_id' => $reservation->id,
                        'schedule_date' => $date,
                        'session' => $session,
                        'status' => $newStatus,
                        'blocked_reason' => $reason,
                    ]);
                }

                // Send email notification via queue
                try {
                    Mail::to($customer->email)->queue(new ReservationSubmittedNotification($reservation));
                } catch (\Throwable $mailEx) {
                    Log::warning('Email dispatch failed: '.$mailEx->getMessage());
                }

                // Construct WhatsApp pre-formatted draft message
                $adminPhone = config('services.whatsapp.admin_number', '6282299182200');
                $typeLabel = $reservation->reservation_type === 'LOCK_DATE' ? 'LOCK TANGGAL (HOLD 24 JAM)' : 'TANYA / KONSULTASI';
                $formattedDate = Carbon::parse($reservation->event_date)->translatedFormat('l, d F Y');

                $waText = "🏛️ *INIKUIRI RESERVASI BANQUET - HELIOS*\n"
                    ."━━━━━━━━━━━━━━━━━━━━━━\n"
                    ."*Kode Reservasi:* #{$reservation->reservation_code}\n"
                    ."*Nama Pemesan:* {$customer->name}\n"
                    ."*No. WhatsApp:* {$customer->phone_number}\n"
                    ."*Email:* {$customer->email}\n"
                    ."━━━━━━━━━━━━━━━━━━━━━━\n"
                    ."*Tanggal Acara:* {$formattedDate}\n"
                    ."*Sesi Waktu:* {$reservation->session_label}\n"
                    ."*Estimasi Tamu:* {$reservation->estimated_pax} Pax\n"
                    ."*Pilihan Paket:* {$package->name}\n"
                    ."*Tipe Reservasi:* {$typeLabel}\n"
                    .'*Est. Investasi:* Rp '.number_format($reservation->total_amount, 0, ',', '.')."\n";

                if ($reservation->special_requests) {
                    $waText .= "*Catatan Tambahan:* {$reservation->special_requests}\n";
                }

                $waText .= "━━━━━━━━━━━━━━━━━━━━━━\n"
                    .'Halo Admin Sales HELIOS, saya ingin konfirmasi ketersediaan jadwal di atas dan proses tindak lanjut DP. Terima kasih.';

                $whatsappUrl = 'https://wa.me/'.$adminPhone.'?text='.urlencode($waText);

                return response()->json([
                    'success' => true,
                    'reservation_id' => $reservation->id,
                    'reservation_code' => $reservation->reservation_code,
                    'whatsapp_url' => $whatsappUrl,
                    'payment_checkout_url' => route('payment.simulate', $reservation->id),
                    'reservation_type' => $reservation->reservation_type,
                    'message' => 'Reservasi Anda telah berhasil disimpan di sistem!',
                ]);
            });
        } catch (\Throwable $e) {
            Log::error('Reservation storage error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem saat memproses reservasi: '.$e->getMessage(),
            ], 500);
        }
    }
}
