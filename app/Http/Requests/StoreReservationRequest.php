<?php

namespace App\Http\Requests;

use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreReservationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $todayWib = Carbon::today(Reservation::BUSINESS_TIMEZONE)->toDateString();

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone_number' => ['required', 'string', 'max:25'],
            'address' => ['nullable', 'string', 'max:500'],
            'package_id' => ['required', 'exists:event_packages,id'],
            'event_date' => ['required', 'date', "after_or_equal:{$todayWib}"],
            'session' => ['required', 'in:MORNING,EVENING,FULL_DAY'],
            'estimated_pax' => ['required', 'integer', 'min:10', 'max:2000'],
            'reservation_type' => ['required', 'in:INQUIRY,LOCK_DATE'],
            'special_requests' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Enforce H-3 minimum advance booking and session cutoff time in WIB.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['event_date', 'session'])) {
                    return;
                }

                $nowWib = Carbon::now(Reservation::BUSINESS_TIMEZONE);
                $minBookingDate = Reservation::minimumBookingDate($nowWib);
                $targetDate = Carbon::parse((string) $this->input('event_date'), Reservation::BUSINESS_TIMEZONE)->startOfDay();
                $session = (string) $this->input('session');

                if ($targetDate->lt($minBookingDate)) {
                    $minFormatted = $minBookingDate->translatedFormat('d F Y');
                    $validator->errors()->add(
                        'event_date',
                        "Reservasi Banquet Hall minimal dilakukan H-3 sebelum acara (tanggal paling awal yang dapat dipilih: {$minFormatted})."
                    );

                    return;
                }

                if (Reservation::isSessionExpiredForDate($targetDate, $session, $nowWib)) {
                    $validator->errors()->add(
                        'session',
                        'Sesi waktu yang dipilih sudah melewati batas jam booking.'
                    );
                }
            },
        ];
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email aktif wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'phone_number.required' => 'Nomor WhatsApp wajib diisi.',
            'package_id.required' => 'Silakan pilih paket acara banquet.',
            'package_id.exists' => 'Paket acara yang dipilih tidak valid.',
            'event_date.required' => 'Tanggal acara wajib dipilih.',
            'event_date.after_or_equal' => 'Tanggal acara tidak boleh di masa lampau.',
            'session.required' => 'Sesi waktu acara wajib dipilih.',
            'session.in' => 'Pilihan sesi waktu tidak valid.',
            'estimated_pax.required' => 'Estimasi jumlah pax wajib diisi.',
            'estimated_pax.min' => 'Estimasi tamu minimal 10 pax.',
            'reservation_type.required' => 'Pilih opsi reservasi (Lock Tanggal atau Konsultasi).',
        ];
    }
}
