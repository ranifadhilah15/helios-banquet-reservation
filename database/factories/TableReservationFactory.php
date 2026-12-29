<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\DiningPackage;
use App\Models\TableReservation;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<TableReservation>
 */
class TableReservationFactory extends Factory
{
    protected $model = TableReservation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reservation_code' => 'TBL-'.Carbon::now()->format('ym').'-'.strtoupper(Str::random(4)),
            'customer_id' => Customer::factory(),
            'dining_package_id' => DiningPackage::factory(),
            'reservation_date' => Carbon::now()->addDays(fake()->numberBetween(1, 14))->format('Y-m-d'),
            'reservation_time' => fake()->randomElement(['12:30', '13:00', '18:30', '19:00', '20:00']),
            'pax' => fake()->randomElement([2, 4, 6, 8]),
            'table_area' => fake()->randomElement(['INDOOR_MAIN', 'ROMANTIC_WINDOW', 'VIP_ROOM', 'OUTDOOR_TERRACE']),
            'table_number' => 'Table '.fake()->randomElement(['W-01', 'W-02', 'M-05', 'VIP-1']),
            'status' => 'PENDING',
            'special_requests' => fake()->optional()->sentence(),
            'total_price' => 1500000,
        ];
    }
}
