<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CalendarSchedule;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservationManagementController extends Controller
{
    /**
     * Display a listing of reservations with filtering and search.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = $request->query('search');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $query = Reservation::with(['customer', 'package', 'calendarSchedule', 'payments'])
            ->latest('created_at');

        if ($status && in_array($status, ['PENDING', 'CONFIRMED', 'CANCELLED'])) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('reservation_code', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($cq) use ($search) {
                        $cq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone_number', 'like', "%{$search}%");
                    });
            });
        }

        if ($dateFrom) {
            $query->whereDate('event_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('event_date', '<=', $dateTo);
        }

        $reservations = $query->paginate(15)->withQueryString();

        return view('admin.reservations.index', compact(
            'reservations',
            'status',
            'search',
            'dateFrom',
            'dateTo'
        ));
    }

    /**
     * Display the specified reservation details.
     */
    public function show(int $id): View
    {
        $reservation = Reservation::with(['customer', 'package', 'calendarSchedule', 'payments.verifiedByUser'])
            ->findOrFail($id);

        return view('admin.reservations.show', compact('reservation'));
    }

    /**
     * Update the reservation status and atomically synchronize calendar_schedules.
     */
    public function updateStatus(int $id, Request $request): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:PENDING,CONFIRMED,CANCELLED'],
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $newStatus = $request->input('status');

        $waUrl = null;
        try {
            DB::transaction(function () use ($id, $newStatus, &$waUrl) {
                $reservation = Reservation::with(['customer', 'package'])->findOrFail($id);

                // Atomic sync with calendar_schedules
                $schedule = CalendarSchedule::where('reservation_id', $reservation->id)
                    ->orWhere(function ($q) use ($reservation) {
                        $q->whereDate('schedule_date', $reservation->event_date)
                            ->where('session', $reservation->session);
                    })
                    ->lockForUpdate()
                    ->first();

                // Prevent double booking if another reservation already booked this slot
                if ($newStatus === 'CONFIRMED' && $schedule && $schedule->status === 'BOOKED' && $schedule->reservation_id && $schedule->reservation_id !== $reservation->id) {
                    throw new \DomainException('Slot tanggal '.Carbon::parse($reservation->event_date)->translatedFormat('d M Y')." ({$reservation->session_label}) sudah terkunci BOOKED oleh reservasi lain (#{$schedule->reservation_id}). Double-booking dicegah.");
                }

                $reservation->status = $newStatus;
                $reservation->save();

                $waUrl = $reservation->getWhatsappUrl($newStatus);

                if ($schedule) {
                    if ($newStatus === 'CONFIRMED') {
                        $schedule->reservation_id = $reservation->id;
                        $schedule->status = 'BOOKED';
                        $schedule->blocked_reason = "Terkonfirmasi Resmi: #{$reservation->reservation_code} ({$reservation->customer->name})";
                        $schedule->save();
                    } elseif ($newStatus === 'CANCELLED') {
                        // Release slot back to AVAILABLE
                        $schedule->status = 'AVAILABLE';
                        $schedule->blocked_reason = null;
                        $schedule->reservation_id = null;
                        $schedule->save();
                    } elseif ($newStatus === 'PENDING') {
                        $schedule->status = ($reservation->reservation_type === 'LOCK_DATE') ? 'PENDING_HOLD' : 'AVAILABLE';
                        $schedule->blocked_reason = "Hold: #{$reservation->reservation_code}";
                        $schedule->save();
                    }
                } else {
                    if ($newStatus === 'CONFIRMED') {
                        CalendarSchedule::create([
                            'reservation_id' => $reservation->id,
                            'schedule_date' => $reservation->event_date,
                            'session' => $reservation->session,
                            'status' => 'BOOKED',
                            'blocked_reason' => "Terkonfirmasi Resmi: #{$reservation->reservation_code} ({$reservation->customer->name})",
                        ]);
                    }
                }
            });
        } catch (\DomainException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()
            ->with('success', "Status reservasi berhasil diubah menjadi {$newStatus} dan kalender publik telah disinkronisasi.")
            ->with('whatsapp_notify_url', $waUrl)
            ->with('whatsapp_notify_status', $newStatus);
    }
}
