<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\DiningPackage;
use App\Models\TableReservation;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TableReservationFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Test public dining page renders with packages and digital menu showcase.
     */
    public function test_dining_public_page_loads_with_packages(): void
    {
        $response = $this->get('/dining');

        $response->assertStatus(200);
        $response->assertSee('Sajian Restoran &amp; Dining Packages', false);
        $response->assertSee('Romantic Candlelight Dinner');
        $response->assertSee('Imperial Family');
        $response->assertSee('Buku Menu Kuliner HELIOS');
    }

    /**
     * Test customer can submit a table reservation (Model B flow).
     */
    public function test_customer_can_book_table_reservation_successfully(): void
    {
        $package = DiningPackage::where('is_active', true)->first();

        $payload = [
            'name' => 'Alexander William',
            'phone_number' => '081298765432',
            'email' => 'alexander.william@example.com',
            'dining_package_id' => $package->id,
            'reservation_date' => now()->addDays(3)->format('Y-m-d'),
            'reservation_time' => '19:30',
            'pax' => 2,
            'table_area' => 'ROMANTIC_WINDOW',
            'special_requests' => 'Anniversary dinner with special bouquet request',
        ];

        $response = $this->postJson('/dining/reservations', $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
        $response->assertJsonStructure([
            'success',
            'message',
            'reservation_code',
            'whatsapp_url',
        ]);

        $this->assertDatabaseHas('customers', [
            'email' => 'alexander.william@example.com',
            'name' => 'Alexander William',
        ]);

        $this->assertDatabaseHas('table_reservations', [
            'dining_package_id' => $package->id,
            'pax' => 2,
            'table_area' => 'ROMANTIC_WINDOW',
            'status' => 'PENDING',
        ]);
    }

    /**
     * Test customer table reservation fails validation when data is incomplete.
     */
    public function test_customer_table_reservation_fails_validation(): void
    {
        $response = $this->postJson('/dining/reservations', [
            'name' => '',
            'phone_number' => '',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name', 'phone_number', 'dining_package_id', 'reservation_date', 'reservation_time', 'pax', 'table_area']);
    }

    /**
     * Test guest cannot view admin table reservations.
     */
    public function test_guest_cannot_access_admin_table_reservations(): void
    {
        $response = $this->get('/admin/table-reservations');
        $response->assertRedirect('/admin/login');
    }

    /**
     * Test admin can view table reservations list.
     */
    public function test_admin_can_view_table_reservations(): void
    {
        $admin = User::first();
        $this->actingAs($admin);

        $response = $this->get('/admin/table-reservations');

        $response->assertStatus(200);
        $response->assertSee('Manajemen Reservasi Meja Restoran');
        $response->assertSee('Model B');
    }

    /**
     * Test admin can view table reservation details.
     */
    public function test_admin_can_view_table_reservation_detail(): void
    {
        $admin = User::first();
        $this->actingAs($admin);

        $reservation = TableReservation::first();

        $response = $this->get("/admin/table-reservations/{$reservation->id}");

        $response->assertStatus(200);
        $response->assertSee($reservation->reservation_code);
        $response->assertSee($reservation->customer->name);
    }

    /**
     * Test admin can update table reservation status.
     */
    public function test_admin_can_update_table_reservation_status(): void
    {
        $admin = User::first();
        $this->actingAs($admin);

        $reservation = TableReservation::where('status', 'PENDING')->first();

        $response = $this->patch("/admin/table-reservations/{$reservation->id}/status", [
            'status' => 'CONFIRMED',
            'admin_notes' => 'Tamu telah konfirmasi via WA',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('table_reservations', [
            'id' => $reservation->id,
            'status' => 'CONFIRMED',
        ]);
    }

    /**
     * Test admin can assign physical table number to reservation.
     */
    public function test_admin_can_assign_table_number(): void
    {
        $admin = User::first();
        $this->actingAs($admin);

        $reservation = TableReservation::first();

        $response = $this->patch("/admin/table-reservations/{$reservation->id}/assign-table", [
            'table_number' => 'W-08',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('table_reservations', [
            'id' => $reservation->id,
            'table_number' => 'W-08',
            'status' => 'CONFIRMED',
        ]);
    }

    /**
     * Test admin can view and create dining packages.
     */
    public function test_admin_can_create_dining_package(): void
    {
        $admin = User::first();
        $this->actingAs($admin);

        $response = $this->get('/admin/dining-packages');
        $response->assertStatus(200);

        $responseCreate = $this->post('/admin/dining-packages', [
            'name' => 'Royal Omakase Experience',
            'price' => 1250000,
            'min_pax' => 2,
            'max_pax' => 6,
            'description' => 'Eksklusif sushi and wagyu experience with personal chef.',
            'menu_inclusions' => "Toro Tartare with Caviar\nA5 Wagyu Striploin\nMatcha Souffle",
            'is_active' => 1,
        ]);

        $responseCreate->assertRedirect('/admin/dining-packages');
        $responseCreate->assertSessionHas('success');

        $this->assertDatabaseHas('dining_packages', [
            'name' => 'Royal Omakase Experience',
            'price' => 1250000,
        ]);
    }

    /**
     * Test customer cannot submit a passed arrival time for today in WIB, while upcoming slots remain valid.
     */
    public function test_customer_cannot_book_passed_dining_time_today_in_wib(): void
    {
        $this->travelTo(Carbon::create(2026, 12, 17, 20, 0, 0, TableReservation::BUSINESS_TIMEZONE));
        $package = DiningPackage::where('is_active', true)->first();

        $passedResponse = $this->postJson('/dining/reservations', [
            'dining_package_id' => $package->id,
            'reservation_date' => '2026-12-17',
            'reservation_time' => '19:30',
            'pax' => 2,
            'table_area' => 'ROMANTIC_WINDOW',
            'name' => 'Siti Aisyah',
            'phone_number' => '081234567801',
            'email' => 'siti@example.com',
        ]);

        $passedResponse->assertStatus(422);
        $passedResponse->assertJsonValidationErrors(['reservation_time']);

        $upcomingResponse = $this->postJson('/dining/reservations', [
            'dining_package_id' => $package->id,
            'reservation_date' => '2026-12-17',
            'reservation_time' => '20:30',
            'pax' => 2,
            'table_area' => 'ROMANTIC_WINDOW',
            'name' => 'Siti Aisyah',
            'phone_number' => '081234567801',
            'email' => 'siti@example.com',
        ]);

        $upcomingResponse->assertStatus(200);
        $upcomingResponse->assertJsonPath('success', true);
    }

    /**
     * Test that once all today dining slots have passed, today is rejected and min_date advances to tomorrow.
     */
    public function test_after_all_today_dining_slots_pass_today_is_rejected_and_min_date_moves_to_tomorrow(): void
    {
        $nightNow = Carbon::create(2026, 12, 17, 23, 0, 0, TableReservation::BUSINESS_TIMEZONE);
        $this->travelTo($nightNow);

        $this->assertSame('2026-12-18', TableReservation::minimumBookableDate($nightNow)->toDateString());

        $pageResponse = $this->get('/dining');
        $pageResponse->assertStatus(200);
        $pageResponse->assertSee('"min_date":"2026-12-18"');
        $pageResponse->assertSee('"current_time":"23:00"');

        $package = DiningPackage::where('is_active', true)->first();

        $todayResponse = $this->postJson('/dining/reservations', [
            'dining_package_id' => $package->id,
            'reservation_date' => '2026-12-17',
            'reservation_time' => '20:30',
            'pax' => 2,
            'table_area' => 'INDOOR_MAIN',
            'name' => 'Reza Mahendra',
            'phone_number' => '081234567802',
            'email' => 'reza@example.com',
        ]);

        $todayResponse->assertStatus(422);
        $todayResponse->assertJsonValidationErrors(['reservation_date', 'reservation_time']);

        $tomorrowResponse = $this->postJson('/dining/reservations', [
            'dining_package_id' => $package->id,
            'reservation_date' => '2026-12-18',
            'reservation_time' => '12:00',
            'pax' => 4,
            'table_area' => 'VIP_ROOM',
            'name' => 'Reza Mahendra',
            'phone_number' => '081234567802',
            'email' => 'reza@example.com',
        ]);

        $tomorrowResponse->assertStatus(200);
        $tomorrowResponse->assertJsonPath('success', true);
    }
}
