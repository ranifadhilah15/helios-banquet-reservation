<?php

namespace App\Http\Requests;

use App\Models\TableReservation;
use Carbon\Carbon;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreTableReservationRequest extends FormRequest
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
        $todayWib = Carbon::now(TableReservation::BUSINESS_TIMEZONE)->toDateString();

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone_number' => ['required', 'string', 'max:25'],
            'dining_package_id' => ['required', 'exists:dining_packages,id'],
            'reservation_date' => ['required', 'date', "after_or_equal:{$todayWib}"],
            'reservation_time' => ['required', 'string', 'max:10', 'date_format:H:i'],
            'pax' => ['required', 'integer', 'min:1', 'max:30'],
            'table_area' => ['required', 'in:INDOOR_MAIN,ROMANTIC_WINDOW,VIP_ROOM,OUTDOOR_TERRACE'],
            'special_requests' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Configure the validator instance to enforce WIB time-slot cutoffs.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['reservation_date', 'reservation_time'])) {
                    return;
                }

                $date = (string) $this->input('reservation_date');
                $time = (string) $this->input('reservation_time');

                if ($date === '' || $time === '') {
                    return;
                }

                if (TableReservation::isTimeSlotPassedForDate($date, $time)) {
                    $nowWib = Carbon::now(TableReservation::BUSINESS_TIMEZONE);
                    $todayWib = $nowWib->toDateString();

                    if ($date === $todayWib && TableReservation::minimumBookableDate($nowWib)->toDateString() !== $todayWib) {
                        $validator->errors()->add(
                            'reservation_date',
                            'Seluruh jam reservasi dining untuk hari ini sudah terlewati. Silakan pilih tanggal besok atau setelahnya.'
                        );
                    }

                    $validator->errors()->add(
                        'reservation_time',
                        'Jam kedatangan yang dipilih sudah terlewati untuk hari ini (WIB). Silakan pilih jam yang masih tersedia.'
                    );
                }
            },
        ];
    }

    /**
     * Custom messages for validation errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap pemesan wajib diisi.',
            'email.required' => 'Alamat email aktif wajib diisi.',
            'phone_number.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'dining_package_id.required' => 'Silakan pilih paket dining yang dikehendaki.',
            'reservation_date.required' => 'Tanggal kunjungan makan wajib dipilih.',
            'reservation_date.after_or_equal' => 'Tanggal kunjungan tidak boleh lewat dari hari ini.',
            'reservation_time.required' => 'Jam kedatangan wajib dipilih.',
            'reservation_time.date_format' => 'Format jam kedatangan tidak valid (gunakan format HH:MM).',
            'pax.required' => 'Jumlah tamu (pax) wajib ditentukan.',
            'table_area.required' => 'Area meja suasana wajib dipilih.',
        ];
    }
}
