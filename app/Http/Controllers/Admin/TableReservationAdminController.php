<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TableReservation;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TableReservationAdminController extends Controller
{
    /**
     * Display a listing of table reservations for the restaurant.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $dateFilter = $request->query('date', 'all');
        $search = $request->query('search');

        $query = TableReservation::with(['customer', 'package'])->latest('reservation_date');

        // Status filter
        if ($status && in_array($status, ['PENDING', 'CONFIRMED', 'SEATED', 'COMPLETED', 'CANCELLED'])) {
            $query->where('status', $status);
        }

        // Date filter
        if ($dateFilter === 'today') {
            $query->whereDate('reservation_date', Carbon::today());
        } elseif ($dateFilter === 'tomorrow') {
            $query->whereDate('reservation_date', Carbon::tomorrow());
        } elseif ($dateFilter !== 'all' && ! empty($dateFilter)) {
            $query->whereDate('reservation_date', $dateFilter);
        }

        // Search filter
        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('reservation_code', 'like', "%{$search}%")
                    ->orWhere('table_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($cq) use ($search) {
                        $cq->where('name', 'like', "%{$search}%")
                            ->orWhere('phone_number', 'like', "%{$search}%");
                    });
            });
        }

        $reservations = $query->paginate(15)->withQueryString();

        // Stats summary
        $stats = [
            'today_count' => TableReservation::whereDate('reservation_date', Carbon::today())->count(),
            'pending_count' => TableReservation::where('status', 'PENDING')->count(),
            'confirmed_count' => TableReservation::where('status', 'CONFIRMED')->count(),
            'seated_count' => TableReservation::where('status', 'SEATED')->count(),
        ];

        return view('admin.table_reservations.index', compact('reservations', 'status', 'dateFilter', 'search', 'stats'));
    }

    /**
     * Display the specified table reservation.
     */
    public function show(int $id): View
    {
        $reservation = TableReservation::with(['customer', 'package'])->findOrFail($id);

        return view('admin.table_reservations.show', compact('reservation'));
    }

    /**
     * Update table reservation status.
     */
    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:PENDING,CONFIRMED,SEATED,COMPLETED,CANCELLED'],
        ]);

        $reservation = TableReservation::with(['customer', 'package'])->findOrFail($id);
        $reservation->status = $request->input('status');
        $reservation->save();

        $waUrl = $reservation->getWhatsappUrl($reservation->status);

        return redirect()->back()
            ->with('success', "Status reservasi #{$reservation->reservation_code} berhasil diubah menjadi {$reservation->status}.")
            ->with('whatsapp_notify_url', $waUrl)
            ->with('whatsapp_notify_status', $reservation->status);
    }

    /**
     * Assign physical table number to reservation.
     */
    public function assignTable(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'table_number' => ['required', 'string', 'max:25'],
        ]);

        $reservation = TableReservation::findOrFail($id);
        $reservation->table_number = $request->input('table_number');
        $reservation->save();

        return redirect()->back()
            ->with('success', "Alokasi meja untuk #{$reservation->reservation_code} berhasil disimpan: {$reservation->table_number}.");
    }

    /**
     * Delete a table reservation.
     */
    public function destroy(int $id): RedirectResponse
    {
        $reservation = TableReservation::findOrFail($id);
        $code = $reservation->reservation_code;
        $reservation->delete();

        return redirect()->route('admin.table-reservations.index')
            ->with('success', "Data reservasi meja #{$code} berhasil dihapus.");
    }
}
