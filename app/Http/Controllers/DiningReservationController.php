<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTableReservationRequest;
use App\Models\Customer;
use App\Models\DiningPackage;
use App\Models\MenuItem;
use App\Models\TableReservation;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DiningReservationController extends Controller
{
    /**
     * Display public dining & restaurant packages page.
     */
    public function index(): View
    {
        $diningPackages = DiningPackage::where('is_active', true)->get();
        $menuItems = MenuItem::where('is_available', true)->get();

        $nowWib = now(TableReservation::BUSINESS_TIMEZONE);
        $minDate = TableReservation::minimumBookableDate($nowWib);

        $diningScheduleMeta = [
            'timezone' => TableReservation::BUSINESS_TIMEZONE,
            'today' => $nowWib->toDateString(),
            'min_date' => $minDate->toDateString(),
            'current_time' => $nowWib->format('H:i'),
            'time_groups' => collect(TableReservation::TIME_GROUPS)
                ->map(fn (array $slots, string $label): array => [
                    'label' => $label,
                    'slots' => $slots,
                ])
                ->values()
                ->all(),
        ];

        return view('dining.index', compact('diningPackages', 'menuItems', 'diningScheduleMeta'));
    }

    /**
     * Store a new table reservation (Model B - Table Booking & Set Dining Package).
     */
    public function store(StoreTableReservationRequest $request): JsonResponse
    {
        try {
            return DB::transaction(function () use ($request) {
                // Find or create customer
                $customer = Customer::updateOrCreate(
                    ['phone_number' => $request->validated('phone_number')],
                    [
                        'name' => $request->validated('name'),
                        'email' => $request->validated('email'),
                    ]
                );

                $package = DiningPackage::findOrFail($request->validated('dining_package_id'));

                // Generate Unique Table Reservation Code (e.g. TBL-2610-8A7B)
                $dateCode = Carbon::parse($request->validated('reservation_date'))->format('ym');
                $randomCode = strtoupper(Str::random(4));
                $code = "TBL-{$dateCode}-{$randomCode}";

                while (TableReservation::where('reservation_code', $code)->exists()) {
                    $randomCode = strtoupper(Str::random(4));
                    $code = "TBL-{$dateCode}-{$randomCode}";
                }

                $pax = (int) $request->validated('pax');
                // Calculate total price: if min_pax == 2 and package price is per pax or flat
                $totalPrice = $package->price;
                if ($package->slug === 'chefs-signature-5-course-tasting-experience') {
                    $totalPrice = $package->price * $pax;
                }

                $reservation = TableReservation::create([
                    'reservation_code' => $code,
                    'customer_id' => $customer->id,
                    'dining_package_id' => $package->id,
                    'reservation_date' => $request->validated('reservation_date'),
                    'reservation_time' => $request->validated('reservation_time'),
                    'pax' => $pax,
                    'table_area' => $request->validated('table_area'),
                    'status' => 'PENDING',
                    'special_requests' => $request->validated('special_requests'),
                    'total_price' => $totalPrice,
                ]);

                // Construct WhatsApp pre-formatted confirmation message
                $adminPhone = config('services.whatsapp.admin_number', '6282299182200');
                $formattedDate = Carbon::parse($reservation->reservation_date)->translatedFormat('l, d F Y');

                $waText = "🍽️ *RESERVASI MEJA RESTORAN - HELIOS*\n"
                    ."━━━━━━━━━━━━━━━━━━━━━━\n"
                    ."*Kode Booking:* #{$reservation->reservation_code}\n"
                    ."*Nama Pemesan:* {$customer->name}\n"
                    ."*No. WhatsApp:* {$customer->phone_number}\n"
                    ."*Email:* {$customer->email}\n"
                    ."━━━━━━━━━━━━━━━━━━━━━━\n"
                    ."*Paket Pilihan:* {$package->name}\n"
                    ."*Tanggal Kunjungan:* {$formattedDate}\n"
                    ."*Jam Kedatangan:* {$reservation->reservation_time} WIB\n"
                    ."*Jumlah Tamu:* {$reservation->pax} Pax\n"
                    ."*Area Suasana Meja:* {$reservation->table_area_label}\n"
                    .'*Estimasi Total:* Rp '.number_format($reservation->total_price, 0, ',', '.')."\n";

                if ($reservation->special_requests) {
                    $waText .= "*Catatan Tambahan:* {$reservation->special_requests}\n";
                }

                $waText .= "━━━━━━━━━━━━━━━━━━━━━━\n"
                    .'Halo Admin HELIOS Restaurant, saya ingin konfirmasi reservasi meja dining di atas. Mohon bantuannya untuk persiapan jadwal dan penataan meja. Terima kasih!';

                $whatsappUrl = 'https://wa.me/'.$adminPhone.'?text='.urlencode($waText);

                return response()->json([
                    'success' => true,
                    'reservation_code' => $reservation->reservation_code,
                    'whatsapp_url' => $whatsappUrl,
                    'message' => 'Reservasi meja Anda telah berhasil disimpan di sistem!',
                ]);
            });
        } catch (\Throwable $e) {
            Log::error('Table reservation storage error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kendala sistem saat memproses reservasi meja: '.$e->getMessage(),
            ], 500);
        }
    }
}
