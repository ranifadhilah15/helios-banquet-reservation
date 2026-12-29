<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Services\PaymentGatewayService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentGatewayController extends Controller
{
    public function __construct(
        protected PaymentGatewayService $paymentGatewayService
    ) {}

    /**
     * Initiate Down Payment checkout session.
     */
    public function checkout(int $reservationId, Request $request): JsonResponse|RedirectResponse
    {
        $reservation = Reservation::with(['customer', 'package'])->findOrFail($reservationId);

        $result = $this->paymentGatewayService->createDownPaymentTransaction($reservation);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($result);
        }

        return redirect()->away($result['redirect_url']);
    }

    /**
     * Display the manual bank transfer instruction interface.
     */
    public function simulate(int $reservationId): View
    {
        $reservation = Reservation::with(['customer', 'package', 'payments'])->findOrFail($reservationId);
        $dpAmount = max(10000000, (float) $reservation->total_amount * 0.20);

        $adminPhone = config('services.whatsapp.admin_number', '6282299182200');
        $formattedDate = Carbon::parse($reservation->event_date)->translatedFormat('l, d F Y');

        $waText = "🏛️ *KONFIRMASI BUKTI TRANSFER DP - HELIOS BANQUET*\n"
            ."━━━━━━━━━━━━━━━━━━━━━━\n"
            ."*Kode Reservasi:* #{$reservation->reservation_code}\n"
            ."*Nama Pemesan:* {$reservation->customer->name}\n"
            ."*Tanggal Acara:* {$formattedDate}\n"
            ."*Sesi Waktu:* {$reservation->session_label}\n"
            .'*Paket Acara:* '.($reservation->package?->name ?? 'Custom Package')."\n"
            .'*Nominal DP (20%):* Rp '.number_format($dpAmount, 0, ',', '.')."\n"
            ."━━━━━━━━━━━━━━━━━━━━━━\n"
            .'Halo Admin Sales HELIOS, saya telah melakukan transfer Uang Muka (DP) sesuai nominal di atas. Berikut saya lampirkan bukti struk/screenshot transfer saya. Mohon verifikasi agar slot reservasi kami resmi terkunci (BOOKED). Terima kasih.';

        $whatsappUrl = 'https://wa.me/'.$adminPhone.'?text='.urlencode($waText);

        return view('payments.checkout', compact('reservation', 'dpAmount', 'whatsappUrl'));
    }

    /**
     * Process simulated instant payment confirmation.
     */
    public function confirmSimulation(int $reservationId, Request $request): RedirectResponse
    {
        $reservation = Reservation::with(['customer'])->findOrFail($reservationId);
        $dpAmount = (float) $request->input('amount', max(10000000, (float) $reservation->total_amount * 0.20));
        $channel = $request->input('channel', 'QRIS_INSTANT');
        $orderId = 'DP-'.$reservation->reservation_code.'-'.time();

        $this->paymentGatewayService->processPaymentConfirmation(
            $reservation,
            $dpAmount,
            $orderId,
            $channel
        );

        return redirect()->route('reservations.index')
            ->with('payment_success', 'Pembayaran Uang Muka (DP) sebesar Rp '.number_format($dpAmount, 0, ',', '.')." berhasil diverifikasi! Tanggal dan sesi reservasi #{$reservation->reservation_code} resmi terkunci BOOKED.");
    }

    /**
     * Handle automated Midtrans webhook notification.
     */
    public function webhook(Request $request): JsonResponse
    {
        $payload = $request->all();
        Log::info('Payment Gateway Webhook received:', $payload);

        $orderId = $payload['order_id'] ?? null;
        $transactionStatus = $payload['transaction_status'] ?? null;
        $fraudStatus = $payload['fraud_status'] ?? 'accept';
        $grossAmount = (float) ($payload['gross_amount'] ?? 0);

        if (! $orderId) {
            return response()->json(['message' => 'Invalid order ID'], 400);
        }

        // Extract reservation code from order ID format: DP-HL-YYMM-XXXX-TIMESTAMP
        preg_match('/DP-(HL-[A-Z0-9]+-[A-Z0-9]+)/', $orderId, $matches);
        $reservationCode = $matches[1] ?? null;

        $reservation = Reservation::where('reservation_code', $reservationCode)->first();

        if (! $reservation) {
            return response()->json(['message' => 'Reservation not found'], 404);
        }

        if (in_array($transactionStatus, ['capture', 'settlement']) && $fraudStatus === 'accept') {
            $paymentType = $payload['payment_type'] ?? 'midtrans_qris_va';
            $this->paymentGatewayService->processPaymentConfirmation(
                $reservation,
                $grossAmount,
                $orderId,
                $paymentType
            );

            return response()->json(['status' => 'success', 'message' => 'Payment settled']);
        }

        return response()->json(['status' => 'received', 'transaction_status' => $transactionStatus]);
    }
}
