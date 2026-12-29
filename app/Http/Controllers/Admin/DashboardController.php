<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CalendarSchedule;
use App\Models\GalleryEvent;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\TableReservation;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * Display the Admin back-office operational dashboard.
     */
    public function index(): View
    {
        $pendingCount = Reservation::where('status', 'PENDING')->count();
        $confirmedCount = Reservation::where('status', 'CONFIRMED')->count();
        $cancelledCount = Reservation::where('status', 'CANCELLED')->count();

        $totalRevenue = Reservation::where('status', 'CONFIRMED')->sum('total_amount');
        $totalPaymentsReceived = Payment::where('status', 'VERIFIED')->sum('amount');

        $manualBlockedCount = CalendarSchedule::where('status', 'BLOCKED_MANUAL')->count();
        $galleryCount = GalleryEvent::count();

        $recentReservations = Reservation::with(['customer', 'package'])
            ->latest()
            ->take(6)
            ->get();

        $upcomingEvents = Reservation::with(['customer', 'package'])
            ->where('status', 'CONFIRMED')
            ->where('event_date', '>=', Carbon::today())
            ->orderBy('event_date')
            ->take(5)
            ->get();

        // Restaurant Table Reservations (Model B) Stats
        $tableTodayCount = TableReservation::whereDate('reservation_date', Carbon::today())->count();
        $tablePendingCount = TableReservation::where('status', 'PENDING')->count();
        $recentTableReservations = TableReservation::with(['customer', 'package'])
            ->latest('reservation_date')
            ->take(4)
            ->get();

        return view('admin.dashboard', compact(
            'pendingCount',
            'confirmedCount',
            'cancelledCount',
            'totalRevenue',
            'totalPaymentsReceived',
            'manualBlockedCount',
            'galleryCount',
            'recentReservations',
            'upcomingEvents',
            'tableTodayCount',
            'tablePendingCount',
            'recentTableReservations'
        ));
    }
}
