<?php

namespace Tests\Feature;

use App\Models\CalendarSchedule;
use App\Models\EventPackage;
use App\Models\GalleryEvent;
use App\Models\MenuItem;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReservationFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Test that landing page loads successfully.
     */
    public function test_home_page_loads_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('HELIOS');
        $response->assertSee('LUCK &amp; LIBARE', false);
    }

    /**
     * Test that gallery page loads successfully.
     */
    public function test_gallery_page_loads_successfully(): void
    {
        $response = $this->get('/gallery');
        $response->assertStatus(200);
        $response->assertSee('Dokumentasi Acara');
    }

    /**
     * Test calendar availability endpoint.
     */
    public function test_calendar_availability_endpoint_returns_json(): void
    {
        $response = $this->getJson('/api/calendar-availability?year=2026&month=11');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'year',
            'month',
            'schedules',
        ]);
    }

    /**
     * Test submitting a new reservation with LOCK_DATE updates calendar to PENDING_HOLD.
     */
    public function test_customer_can_submit_reservation_with_lock_date(): void
    {
        $pkg = EventPackage::first();
        $date = Carbon::now()->addDays(40)->format('Y-m-d');

        $payload = [
            'name' => 'Fiona Gabriella',
            'email' => 'fiona.g@example.com',
            'phone_number' => '081299998888',
            'address' => 'Pondok Indah, Jakarta',
            'package_id' => $pkg->id,
            'event_date' => $date,
            'session' => 'EVENING',
            'estimated_pax' => 250,
            'reservation_type' => 'LOCK_DATE',
            'special_requests' => 'Meja VIP di area tengah',
        ];

        $response = $this->postJson('/reservations', $payload);

        $response->assertStatus(200);
        $response->assertJsonPath('success', true);
        $this->assertDatabaseHas('customers', [
            'email' => 'fiona.g@example.com',
        ]);
        $this->assertDatabaseHas('reservations', [
            'session' => 'EVENING',
            'reservation_type' => 'LOCK_DATE',
            'status' => 'PENDING',
        ]);
        $this->assertDatabaseHas('calendar_schedules', [
            'session' => 'EVENING',
            'status' => 'PENDING_HOLD',
        ]);
    }

    /**
     * Test zero double booking: cannot book an already held or booked slot.
     */
    public function test_cannot_book_an_already_held_or_booked_date(): void
    {
        $pkg = EventPackage::first();
        $date = Carbon::now()->addDays(41)->format('Y-m-d');

        // Create an existing locked slot
        CalendarSchedule::create([
            'schedule_date' => $date,
            'session' => 'EVENING',
            'status' => 'BOOKED',
            'blocked_reason' => 'Existing booked slot',
        ]);

        $payload = [
            'name' => 'Calon Kedua',
            'email' => 'kedua@example.com',
            'phone_number' => '081211112222',
            'package_id' => $pkg->id,
            'event_date' => $date,
            'session' => 'EVENING',
            'estimated_pax' => 200,
            'reservation_type' => 'LOCK_DATE',
        ];

        $response = $this->postJson('/reservations', $payload);
        $response->assertStatus(422);
        $response->assertJsonPath('success', false);
    }

    /**
     * Test admin login and reservation confirmation updates calendar slot to BOOKED.
     */
    public function test_admin_can_confirm_reservation_and_calendar_locks_to_booked(): void
    {
        $admin = User::first();
        $res = Reservation::where('status', 'PENDING')->first();

        $response = $this->actingAs($admin)->put('/admin/reservations/'.$res->id.'/status', [
            'status' => 'CONFIRMED',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('reservations', [
            'id' => $res->id,
            'status' => 'CONFIRMED',
        ]);
        $this->assertDatabaseHas('calendar_schedules', [
            'reservation_id' => $res->id,
            'status' => 'BOOKED',
        ]);
    }

    /**
     * Test admin manual calendar blocking and unblocking.
     */
    public function test_admin_can_manually_block_and_unblock_date(): void
    {
        $admin = User::first();
        $blockDate = Carbon::now()->addDays(50)->format('Y-m-d');

        // 1. Block slot
        $response = $this->actingAs($admin)->post('/admin/calendar/block', [
            'schedule_date' => $blockDate,
            'session' => 'FULL_DAY',
            'blocked_reason' => 'Renovasi Lantai Ballroom',
        ]);
        $response->assertRedirect();

        $this->assertDatabaseHas('calendar_schedules', [
            'session' => 'FULL_DAY',
            'status' => 'BLOCKED_MANUAL',
            'blocked_reason' => 'Renovasi Lantai Ballroom',
        ]);

        $schedule = CalendarSchedule::where('session', 'FULL_DAY')
            ->where('status', 'BLOCKED_MANUAL')
            ->first();

        // 2. Unblock slot
        $unblockResponse = $this->actingAs($admin)->delete('/admin/calendar/'.$schedule->id);
        $unblockResponse->assertRedirect();

        $this->assertDatabaseHas('calendar_schedules', [
            'id' => $schedule->id,
            'status' => 'AVAILABLE',
            'blocked_reason' => null,
        ]);
    }

    /**
     * Test admin gallery event creation and deletion.
     */
    public function test_admin_can_crud_gallery_event(): void
    {
        $admin = User::first();

        $response = $this->actingAs($admin)->post('/admin/gallery', [
            'title' => 'The Diamond Gala Dinner Test',
            'category' => 'GALA_DINNER',
            'event_date' => Carbon::now()->subDays(5)->format('Y-m-d'),
            'pax_count' => 300,
            'image_url' => 'https://images.unsplash.com/photo-1519741497674-611481863552',
            'caption' => 'Test event caption',
            'is_featured' => 1,
        ]);

        $response->assertRedirect(route('admin.gallery.index'));
        $this->assertDatabaseHas('gallery_events', [
            'title' => 'The Diamond Gala Dinner Test',
            'category' => 'GALA_DINNER',
            'is_featured' => 1,
        ]);

        $event = GalleryEvent::where('title', 'The Diamond Gala Dinner Test')->first();

        $deleteResponse = $this->actingAs($admin)->delete('/admin/gallery/'.$event->id);
        $deleteResponse->assertRedirect(route('admin.gallery.index'));
        $this->assertDatabaseMissing('gallery_events', [
            'id' => $event->id,
        ]);
    }

    /**
     * Test admin payment verification.
     */
    public function test_admin_can_verify_payment(): void
    {
        $admin = User::first();
        $res = Reservation::first();

        $payment = Payment::create([
            'reservation_id' => $res->id,
            'payment_type' => 'DOWN_PAYMENT',
            'amount' => 5000000,
            'proof_file' => 'test_proof.jpg',
            'status' => 'UNVERIFIED',
        ]);

        $response = $this->actingAs($admin)->put('/admin/payments/'.$payment->id.'/status', [
            'status' => 'VERIFIED',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status' => 'VERIFIED',
            'verified_by' => $admin->id,
        ]);
    }

    /**
     * Test admin can record payment with proof photo.
     */
    public function test_admin_can_record_payment_with_proof_image(): void
    {
        Storage::fake('public');
        $admin = User::first();
        $res = Reservation::first();

        $file = UploadedFile::fake()->image('transfer_receipt.jpg', 600, 800);

        $response = $this->actingAs($admin)->post('/admin/payments', [
            'reservation_id' => $res->id,
            'payment_type' => 'DOWN_PAYMENT',
            'amount' => 10000000,
            'proof_image' => $file,
            'notes' => 'Transfer via BCA KlikPay',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('payments', [
            'reservation_id' => $res->id,
            'payment_type' => 'DOWN_PAYMENT',
            'amount' => 10000000,
            'notes' => 'Transfer via BCA KlikPay',
            'status' => 'VERIFIED',
        ]);

        $payment = Payment::where('reservation_id', $res->id)->latest('id')->first();
        $this->assertNotNull($payment->proof_file);
        Storage::disk('public')->assertExists($payment->proof_file);
    }

    /**
     * Test admin can upload or update proof image for existing payment.
     */
    public function test_admin_can_upload_proof_image_for_existing_payment(): void
    {
        Storage::fake('public');
        $admin = User::first();
        $res = Reservation::first();

        $payment = Payment::create([
            'reservation_id' => $res->id,
            'payment_type' => 'FULL_PAYMENT',
            'amount' => 20000000,
            'status' => 'VERIFIED',
        ]);

        $file = UploadedFile::fake()->image('updated_receipt.png', 500, 500);

        $response = $this->actingAs($admin)->post('/admin/payments/'.$payment->id.'/proof', [
            'proof_image' => $file,
            'notes' => 'Bukti pelunasan fisik EDC diserahkan',
        ]);

        $response->assertRedirect();
        $payment->refresh();
        $this->assertNotNull($payment->proof_file);
        $this->assertEquals('Bukti pelunasan fisik EDC diserahkan', $payment->notes);
        Storage::disk('public')->assertExists($payment->proof_file);
    }

    /**
     * Test admin menu item CRUD with categorization.
     */
    public function test_admin_can_crud_menu_item(): void
    {
        $admin = User::first();

        // 1. Create Menu Item
        $response = $this->actingAs($admin)->post('/admin/menu', [
            'name' => 'Lobster Thermidor Imperial',
            'category' => 'MAIN_COURSE',
            'price' => 650000,
            'description' => 'Fresh Atlantic Lobster baked with rich cream sauce and Gruyere cheese.',
            'image_url' => 'https://images.unsplash.com/photo-1544025162-d76694265947',
            'is_available' => 1,
        ]);

        $response->assertRedirect(route('admin.menu.index'));
        $this->assertDatabaseHas('menu_items', [
            'name' => 'Lobster Thermidor Imperial',
            'category' => 'MAIN_COURSE',
            'price' => 650000,
        ]);

        $item = MenuItem::where('name', 'Lobster Thermidor Imperial')->first();

        // 2. Update Menu Item
        $updateResponse = $this->actingAs($admin)->put('/admin/menu/'.$item->id, [
            'name' => 'Lobster Thermidor Imperial Gold',
            'category' => 'MAIN_COURSE',
            'price' => 700000,
            'description' => 'Updated luxury description.',
            'is_available' => 0,
        ]);
        $updateResponse->assertRedirect(route('admin.menu.index'));
        $this->assertDatabaseHas('menu_items', [
            'id' => $item->id,
            'name' => 'Lobster Thermidor Imperial Gold',
            'is_available' => 0,
        ]);

        // 3. Delete Menu Item
        $deleteResponse = $this->actingAs($admin)->delete('/admin/menu/'.$item->id);
        $deleteResponse->assertRedirect(route('admin.menu.index'));
        $this->assertDatabaseMissing('menu_items', [
            'id' => $item->id,
        ]);
    }

    /**
     * Test customer can pay DP via payment gateway simulation and slot locks to BOOKED automatically.
     */
    public function test_customer_can_pay_dp_via_payment_gateway_and_auto_confirm(): void
    {
        $res = Reservation::where('status', 'PENDING')->first();

        $response = $this->post('/payments/checkout/'.$res->id.'/confirm', [
            'amount' => 15000000,
            'channel' => 'QRIS_INSTANT',
        ]);

        $response->assertRedirect(route('reservations.index'));
        $response->assertSessionHas('payment_success');

        $this->assertDatabaseHas('reservations', [
            'id' => $res->id,
            'status' => 'CONFIRMED',
        ]);

        $this->assertDatabaseHas('calendar_schedules', [
            'reservation_id' => $res->id,
            'status' => 'BOOKED',
        ]);

        $this->assertDatabaseHas('payments', [
            'reservation_id' => $res->id,
            'payment_type' => 'DOWN_PAYMENT',
            'amount' => 15000000,
            'status' => 'VERIFIED',
        ]);
    }

    /**
     * Test artisan command app:release-expired-holds frees slots older than 24 hours.
     */
    public function test_release_expired_holds_command_frees_24h_hold_slots(): void
    {
        $date = Carbon::now()->addDays(25)->format('Y-m-d');

        // Create an expired held slot (> 24 hours old)
        $schedule = CalendarSchedule::create([
            'schedule_date' => $date,
            'session' => 'MORNING',
            'status' => 'PENDING_HOLD',
            'blocked_reason' => 'Hold 24 Jam Test',
        ]);

        // Manipulate updated_at to simulate > 24 hours ago
        $schedule->updated_at = Carbon::now()->subHours(25);
        $schedule->save(['timestamps' => false]);

        $this->artisan('app:release-expired-holds')
            ->expectsOutputToContain('Berhasil melepaskan 1 slot kalender yang kedaluwarsa')
            ->assertExitCode(0);

        $this->assertDatabaseHas('calendar_schedules', [
            'id' => $schedule->id,
            'status' => 'AVAILABLE',
            'blocked_reason' => null,
        ]);
    }

    /**
     * Test calendar availability endpoint marks MORNING and EVENING as NOT_AVAILABLE when FULL_DAY is booked.
     */
    public function test_calendar_availability_returns_not_available_when_full_day_is_booked(): void
    {
        $date = Carbon::now()->addDays(35)->format('Y-m-d');
        $year = Carbon::parse($date)->year;
        $month = Carbon::parse($date)->month;

        CalendarSchedule::create([
            'schedule_date' => $date,
            'session' => 'FULL_DAY',
            'status' => 'BOOKED',
            'blocked_reason' => 'Grand Wedding Banquet',
        ]);

        $response = $this->getJson("/api/calendar-availability?year={$year}&month={$month}");
        $response->assertStatus(200);

        $response->assertJsonPath("schedules.{$date}.FULL_DAY.status", 'BOOKED');
        $response->assertJsonPath("schedules.{$date}.MORNING.status", 'NOT_AVAILABLE');
        $response->assertJsonPath("schedules.{$date}.EVENING.status", 'NOT_AVAILABLE');
        $this->assertStringContainsString('Full Day', $response->json("schedules.{$date}.MORNING.blocked_reason"));
        $this->assertStringContainsString('Full Day', $response->json("schedules.{$date}.EVENING.blocked_reason"));
    }

    /**
     * Test calendar availability endpoint marks FULL_DAY as NOT_AVAILABLE when MORNING or EVENING is booked.
     */
    public function test_calendar_availability_returns_not_available_for_full_day_when_half_day_is_booked(): void
    {
        $date = Carbon::now()->addDays(36)->format('Y-m-d');
        $year = Carbon::parse($date)->year;
        $month = Carbon::parse($date)->month;

        CalendarSchedule::create([
            'schedule_date' => $date,
            'session' => 'MORNING',
            'status' => 'BOOKED',
            'blocked_reason' => 'Morning Corporate Gathering',
        ]);

        $response = $this->getJson("/api/calendar-availability?year={$year}&month={$month}");
        $response->assertStatus(200);

        $response->assertJsonPath("schedules.{$date}.MORNING.status", 'BOOKED');
        $response->assertJsonPath("schedules.{$date}.FULL_DAY.status", 'NOT_AVAILABLE');
        $this->assertStringContainsString('Morning Session', $response->json("schedules.{$date}.FULL_DAY.blocked_reason"));
    }

    /**
     * Test customer cannot book MORNING or EVENING if FULL_DAY is already booked.
     */
    public function test_cannot_book_morning_or_evening_when_full_day_is_booked(): void
    {
        $pkg = EventPackage::first();
        $date = Carbon::now()->addDays(37)->format('Y-m-d');

        CalendarSchedule::create([
            'schedule_date' => $date,
            'session' => 'FULL_DAY',
            'status' => 'BOOKED',
            'blocked_reason' => 'Full Day Exclusive Event',
        ]);

        $payload = [
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@example.com',
            'phone_number' => '081234567890',
            'package_id' => $pkg->id,
            'event_date' => $date,
            'session' => 'MORNING',
            'estimated_pax' => 150,
            'reservation_type' => 'LOCK_DATE',
        ];

        $response = $this->postJson('/reservations', $payload);
        $response->assertStatus(422);
        $response->assertJsonPath('success', false);
        $this->assertStringContainsString('Full Day', $response->json('message'));
    }

    /**
     * Test customer cannot book FULL_DAY if MORNING or EVENING is already booked.
     */
    public function test_cannot_book_full_day_when_morning_or_evening_is_booked(): void
    {
        $pkg = EventPackage::first();
        $date = Carbon::now()->addDays(38)->format('Y-m-d');

        CalendarSchedule::create([
            'schedule_date' => $date,
            'session' => 'EVENING',
            'status' => 'BOOKED',
            'blocked_reason' => 'Evening Birthday Gala',
        ]);

        $payload = [
            'name' => 'Clarissa Wijaya',
            'email' => 'clarissa@example.com',
            'phone_number' => '081298765432',
            'package_id' => $pkg->id,
            'event_date' => $date,
            'session' => 'FULL_DAY',
            'estimated_pax' => 200,
            'reservation_type' => 'LOCK_DATE',
        ];

        $response = $this->postJson('/reservations', $payload);
        $response->assertStatus(422);
        $response->assertJsonPath('success', false);
        $this->assertStringContainsString('Malam (Evening)', $response->json('message'));
    }

    /**
     * Test banquet booking enforces minimum H-3 cutoff in Asia/Jakarta (WIB).
     */
    public function test_customer_cannot_book_banquet_within_h_minus_3_cutoff(): void
    {
        $this->travelTo(Carbon::create(2026, 12, 17, 23, 0, 0, Reservation::BUSINESS_TIMEZONE));
        $pkg = EventPackage::first();

        foreach (['2026-12-17', '2026-12-18', '2026-12-19'] as $blockedDate) {
            CalendarSchedule::where('schedule_date', $blockedDate)->delete();

            $response = $this->postJson('/reservations', [
                'name' => 'Aditya Pratama',
                'email' => 'aditya@example.com',
                'phone_number' => '081234567890',
                'package_id' => $pkg->id,
                'event_date' => $blockedDate,
                'session' => 'EVENING',
                'estimated_pax' => 100,
                'reservation_type' => 'LOCK_DATE',
            ]);

            $response->assertStatus(422);
            $response->assertJsonValidationErrors(['event_date']);
        }
    }

    /**
     * Test banquet booking is accepted starting from H+3 in WIB.
     */
    public function test_customer_can_book_banquet_starting_at_h_plus_3(): void
    {
        $this->travelTo(Carbon::create(2026, 12, 17, 23, 0, 0, Reservation::BUSINESS_TIMEZONE));
        $pkg = EventPackage::first();
        $allowedDate = '2026-12-20';
        CalendarSchedule::where('schedule_date', $allowedDate)->delete();

        $response = $this->postJson('/reservations', [
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@example.com',
            'phone_number' => '081298761234',
            'package_id' => $pkg->id,
            'event_date' => $allowedDate,
            'session' => 'EVENING',
            'estimated_pax' => 150,
            'reservation_type' => 'LOCK_DATE',
        ]);

        $response->assertStatus(200);
        $response->assertJsonPath('success', true);
    }

    /**
     * Test session expiration helpers, calendar availability metadata, and page rendering use WIB time.
     */
    public function test_reservation_session_expiration_and_calendar_meta_respect_wib_time(): void
    {
        $morningNow = Carbon::create(2026, 12, 17, 9, 47, 0, Reservation::BUSINESS_TIMEZONE);
        $eveningNow = Carbon::create(2026, 12, 17, 20, 0, 0, Reservation::BUSINESS_TIMEZONE);
        $nightNow = Carbon::create(2026, 12, 17, 23, 0, 0, Reservation::BUSINESS_TIMEZONE);

        $this->assertTrue(Reservation::isSessionExpiredForDate('2026-12-17', 'MORNING', $morningNow));
        $this->assertTrue(Reservation::isSessionExpiredForDate('2026-12-17', 'FULL_DAY', $morningNow));
        $this->assertTrue(Reservation::isSessionExpiredForDate('2026-12-17', 'EVENING', $morningNow));
        $this->assertTrue(Reservation::isSessionExpiredForDate('2026-12-19', 'EVENING', $morningNow));

        $this->assertTrue(Reservation::isSessionExpiredForDate('2026-12-17', 'EVENING', $eveningNow));
        $this->assertTrue(Reservation::isSessionExpiredForDate('2026-12-17', 'EVENING', $nightNow));
        $this->assertFalse(Reservation::isSessionExpiredForDate('2026-12-20', 'MORNING', $nightNow));
        $this->assertFalse(Reservation::isSessionExpiredForDate('2026-12-20', 'EVENING', $nightNow));
        $this->assertFalse(Reservation::isSessionExpiredForDate('2026-12-20', 'FULL_DAY', $nightNow));
        $this->assertSame('2026-12-20', Reservation::minimumBookingDate($nightNow)->toDateString());

        $this->travelTo(Carbon::create(2026, 12, 17, 21, 0, 0, Reservation::BUSINESS_TIMEZONE));

        $apiResponse = $this->getJson('/api/calendar-availability?year=2026&month=12');
        $apiResponse->assertStatus(200)
            ->assertJsonPath('meta.timezone', 'Asia/Jakarta')
            ->assertJsonPath('meta.today', '2026-12-17')
            ->assertJsonPath('meta.min_booking_date', '2026-12-20')
            ->assertJsonPath('meta.min_advance_days', 3)
            ->assertJsonPath('meta.current_time', '21:00');

        $pageResponse = $this->get('/reservations');
        $pageResponse->assertStatus(200);
        $pageResponse->assertSee('2026-12-20');
    }
}
