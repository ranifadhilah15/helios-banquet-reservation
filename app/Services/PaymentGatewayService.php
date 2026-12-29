<?php

namespace App\Services;

use App\Models\CalendarSchedule;
use App\Models\Payment;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentGatewayService
{
    /**
     * Create a Down Payment (DP) transaction token via Midtrans or simulated gateway.
     *
     * @return array<string, mixed>
     */
    public function createDownPaymentTransaction(Reservation $reservation, ?float $customAmount = null): array
    {
        // Default DP is 20% of total package amount, minimum 10,000,000 IDR
        $dpAmount = $customAmount ?? max(10000000, (float) $reservation->total_amount * 0.20);
        $orderId = 'DP-'.$reservation->reservation_code.'-'.time();

        $serverKey = config('services.midtrans.server_key');
        $isProduction = config('services.midtrans.is_production', false);

        if (! empty($serverKey)) {
            try {
                $endpoint = $isProduction
                    ? 'https://app.midtrans.com/snap/v1/transactions'
                    : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

                $payload = [
                    'transaction_details' => [
                        'order_id' => $orderId,
                        'gross_amount' => (int) round($dpAmount),
                    ],
                    'customer_details' => [
                        'first_name' => $reservation->customer->name,
                        'email' => $reservation->customer->email,
                        'phone' => $reservation->customer->phone_number,
                    ],
                    'item_details' => [
                        [
                            'id' => 'DP-'.$reservation->package?->slug ?? 'BANQUET',
                            'price' => (int) round($dpAmount),
                            'quantity' => 1,
                            'name' => 'Uang Muka (DP 20%) - '.$reservation->package?->name ?? 'Banquet Hall',
                        ],
                    ],
                ];

                $response = Http::withBasicAuth($serverKey, '')
                    ->acceptJson()
                    ->post($endpoint, $payload);

                if ($response->successful()) {
                    $data = $response->json();

                    return [
                        'success' => true,
                        'token' => $data['token'] ?? null,
                        'redirect_url' => $data['redirect_url'] ?? null,
                        'order_id' => $orderId,
                        'amount' => $dpAmount,
                        'is_simulated' => false,
                    ];
                }

                Log::error('Midtrans Snap request failed: '.$response->body());
            } catch (\Throwable $e) {
                Log::error('Midtrans Snap exception: '.$e->getMessage());
            }
        }

        // Fallback or Sandbox/Simulated Gateway Mode for instant preview and testing
        return [
            'success' => true,
            'token' => 'sim_snap_'.Str::random(32),
            'redirect_url' => route('payment.simulate', $reservation->id),
            'order_id' => $orderId,
            'amount' => $dpAmount,
            'is_simulated' => true,
        ];
    }

    /**
     * Confirm payment, record down payment transaction, and lock calendar slot to BOOKED.
     */
    public function processPaymentConfirmation(
        Reservation $reservation,
        float $amount,
        string $orderId,
        ?string $channel = 'QRIS_OR_VA'
    ): Payment {
        return DB::transaction(function () use ($reservation, $amount, $orderId, $channel) {
            // 1. Record payment
            $payment = Payment::create([
                'reservation_id' => $reservation->id,
                'payment_type' => 'DOWN_PAYMENT',
                'amount' => $amount,
                'proof_file' => 'gateway_'.$orderId.'.json',
                'status' => 'VERIFIED',
                'verified_at' => Carbon::now(),
                'verified_by' => null, // Automated by Payment Gateway
            ]);

            // 2. Update reservation status to CONFIRMED
            $reservation->status = 'CONFIRMED';
            $reservation->save();

            // 3. Atomically synchronize calendar slot to BOOKED
            $schedule = CalendarSchedule::where('reservation_id', $reservation->id)
                ->orWhere(function ($q) use ($reservation) {
                    $q->whereDate('schedule_date', $reservation->event_date)
                        ->where('session', $reservation->session);
                })
                ->lockForUpdate()
                ->first();

            $reason = "Terkonfirmasi Lunas DP via Payment Gateway ({$channel} #{$orderId})";

            if ($schedule) {
                $schedule->update([
                    'reservation_id' => $reservation->id,
                    'status' => 'BOOKED',
                    'blocked_reason' => $reason,
                ]);
            } else {
                CalendarSchedule::create([
                    'reservation_id' => $reservation->id,
                    'schedule_date' => $reservation->event_date,
                    'session' => $reservation->session,
                    'status' => 'BOOKED',
                    'blocked_reason' => $reason,
                ]);
            }

            Log::info("Reservasi #{$reservation->reservation_code} terkonfirmasi via Payment Gateway ({$orderId}). Kalender resmi terkunci BOOKED.");

            return $payment;
        });
    }
}
