<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CalendarSchedule;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CalendarBlockController extends Controller
{
    /**
     * Display the manual calendar blocker interface.
     */
    public function index(Request $request): View
    {
        $year = (int) $request->query('year', Carbon::now()->year);
        $month = (int) $request->query('month', Carbon::now()->month);

        $schedules = CalendarSchedule::with('reservation.customer')
            ->whereYear('schedule_date', $year)
            ->whereMonth('schedule_date', $month)
            ->orderBy('schedule_date')
            ->get();

        $manualBlocks = CalendarSchedule::where('status', 'BLOCKED_MANUAL')
            ->orderByDesc('schedule_date')
            ->paginate(10);

        return view('admin.calendar.index', compact('schedules', 'manualBlocks', 'year', 'month'));
    }

    /**
     * Store a manual block for date & session.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'schedule_date' => ['required', 'date'],
            'session' => ['required', 'in:MORNING,EVENING,FULL_DAY'],
            'blocked_reason' => ['required', 'string', 'max:255'],
        ], [
            'schedule_date.required' => 'Tanggal wajib dipilih.',
            'session.required' => 'Sesi waktu wajib dipilih.',
            'blocked_reason.required' => 'Alasan pemblokiran tanggal wajib diisi.',
        ]);

        $date = $request->input('schedule_date');
        $session = $request->input('session');
        $reason = $request->input('blocked_reason');

        $schedule = CalendarSchedule::updateOrCreate(
            [
                'schedule_date' => $date,
                'session' => $session,
            ],
            [
                'reservation_id' => null,
                'status' => 'BLOCKED_MANUAL',
                'blocked_reason' => $reason,
            ]
        );

        return redirect()->back()
            ->with('success', "Tanggal {$date} sesi {$session} berhasil diblokir secara manual.");
    }

    /**
     * Unblock a manual blocked slot.
     */
    public function destroy(int $id): RedirectResponse
    {
        $schedule = CalendarSchedule::findOrFail($id);

        if ($schedule->status === 'BLOCKED_MANUAL') {
            $schedule->status = 'AVAILABLE';
            $schedule->blocked_reason = null;
            $schedule->save();

            return redirect()->back()
                ->with('success', 'Blokir tanggal berhasil dibuka kembali menjadi AVAILABLE.');
        }

        return redirect()->back()
            ->with('error', 'Slot jadwal ini terhubung dengan reservasi aktif dan tidak dapat dibuka secara manual.');
    }
}
