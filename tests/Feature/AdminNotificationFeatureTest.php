<?php

namespace Tests\Feature;

use App\Models\CalendarSchedule;
use App\Models\Customer;
use App\Models\EventPackage;
use App\Models\Reservation;
use App\Models\TableReservation;
use App\Models\User;
use App\Services\AdminNotificationService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNotificationFeatureTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Customer $customer;

    private EventPackage $package;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'email' => 'admin@helios.com',
        ]);

        $this->customer = Customer::create([
            'name' => 'Suwito Testing',
            'email' => 'suwito@testing.com',
            'phone_number' => '082299182200',
        ]);

        $this->package = EventPackage::create([
            'name' => 'Royal Imperial Wedding',
            'slug' => 'royal-imperial-wedding',
            'price_per_pax' => 250000,
            'min_pax' => 100,
            'description' => 'Paket pernikahan mewah aristokrat',
            'is_active' => true,
        ]);
    }

    public function test_notification_service_detects_new_bookings(): void
    {
        Reservation::create([
            'reservation_code' => 'HL-TEST-001',
            'customer_id' => $this->customer->id,
            'package_id' => $this->package->id,
            'event_date' => Carbon::now()->addDays(20)->toDateString(),
            'session' => 'EVENING',
            'estimated_pax' => 500,
            'total_amount' => 150000000,
            'status' => 'PENDING',
            'reservation_type' => 'LOCK_DATE',
        ]);

        TableReservation::create([
            'reservation_code' => 'TBL-TEST-001',
            'customer_id' => $this->customer->id,
            'reservation_date' => Carbon::now()->addDays(5)->toDateString(),
            'reservation_time' => '19:00',
            'pax' => 4,
            'table_area' => 'INDOOR_MAIN',
            'status' => 'PENDING',
            'total_price' => 2000000,
        ]);

        /** @var AdminNotificationService $service */
        $service = app(AdminNotificationService::class);
        $notifs = $service->getNotifications();

        $types = $notifs->pluck('type')->all();
        $this->assertContains('new_banquet', $types);
        $this->assertContains('new_table', $types);
    }

    public function test_notification_service_detects_settlement_due_in_h_minus_seven(): void
    {
        // Confirmed reservation in 3 days with no payment (full balance unpaid)
        Reservation::create([
            'reservation_code' => 'HL-TEST-SETTLE',
            'customer_id' => $this->customer->id,
            'package_id' => $this->package->id,
            'event_date' => Carbon::now()->addDays(3)->toDateString(),
            'session' => 'EVENING',
            'estimated_pax' => 400,
            'total_amount' => 150000000,
            'status' => 'CONFIRMED',
            'reservation_type' => 'LOCK_DATE',
        ]);

        /** @var AdminNotificationService $service */
        $service = app(AdminNotificationService::class);
        $notifs = $service->getNotifications();

        $settlementNotif = $notifs->firstWhere('type', 'settlement_due');
        $this->assertNotNull($settlementNotif);
        $this->assertStringContainsString('Pelunasan Belum Selesai', $settlementNotif['title']);
        $this->assertEquals('urgent', $settlementNotif['urgency']);
        $this->assertNotNull($settlementNotif['whatsapp_url']);
    }

    public function test_admin_dashboard_renders_notification_center_successfully(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Pusat Notifikasi');
        $response->assertSee('fa-bell', false);
    }

    public function test_double_booking_prevention_on_reactivation(): void
    {
        // Create an existing confirmed booking locking this date & session
        $eventDate = Carbon::now()->addDays(15)->toDateString();

        $res1 = Reservation::create([
            'reservation_code' => 'HL-BOOKED-001',
            'customer_id' => $this->customer->id,
            'package_id' => $this->package->id,
            'event_date' => $eventDate,
            'session' => 'EVENING',
            'estimated_pax' => 500,
            'total_amount' => 150000000,
            'status' => 'CONFIRMED',
            'reservation_type' => 'LOCK_DATE',
        ]);

        CalendarSchedule::create([
            'reservation_id' => $res1->id,
            'schedule_date' => $eventDate,
            'session' => 'EVENING',
            'status' => 'BOOKED',
            'blocked_reason' => 'Terkonfirmasi',
        ]);

        // Second reservation is CANCELLED (customer wants to reactivate late)
        $res2 = Reservation::create([
            'reservation_code' => 'HL-CANCELLED-002',
            'customer_id' => $this->customer->id,
            'package_id' => $this->package->id,
            'event_date' => $eventDate,
            'session' => 'EVENING',
            'estimated_pax' => 500,
            'total_amount' => 150000000,
            'status' => 'CANCELLED',
            'reservation_type' => 'LOCK_DATE',
        ]);

        // Attempting to reactivate res2 to CONFIRMED should be blocked
        $response = $this->actingAs($this->admin)->put(route('admin.reservations.update-status', $res2->id), [
            'status' => 'CONFIRMED',
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('reservations', [
            'id' => $res2->id,
            'status' => 'CANCELLED',
        ]);
    }

    public function test_admin_can_poll_notifications_endpoint(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.notifications.poll'));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'action_count',
            'total_count',
            'notifications',
        ]);
        $response->assertJson([
            'status' => 'success',
        ]);
    }

    public function test_unauthenticated_user_cannot_poll_notifications(): void
    {
        $response = $this->get(route('admin.notifications.poll'));

        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_mark_notification_as_read(): void
    {
        Reservation::create([
            'reservation_code' => 'HL-READ-001',
            'customer_id' => $this->customer->id,
            'package_id' => $this->package->id,
            'event_date' => Carbon::now()->addDays(20)->toDateString(),
            'session' => 'EVENING',
            'estimated_pax' => 300,
            'total_amount' => 75000000,
            'status' => 'PENDING',
            'reservation_type' => 'LOCK_DATE',
        ]);

        /** @var AdminNotificationService $service */
        $service = app(AdminNotificationService::class);
        $notifs = $service->getNotifications($this->admin->id);
        $target = $notifs->firstWhere('type', 'new_banquet');
        $this->assertNotNull($target);
        $this->assertFalse($target['is_read']);

        // Mark this notification as read
        $response = $this->actingAs($this->admin)->postJson(route('admin.notifications.mark-read'), [
            'id' => $target['id'],
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
        ]);
        $response->assertJsonFragment([
            'read_ids' => [$target['id']],
        ]);

        // Verify service state
        $updatedNotifs = $service->getNotifications($this->admin->id);
        $updatedTarget = $updatedNotifs->firstWhere('id', $target['id']);
        $this->assertTrue($updatedTarget['is_read']);
    }

    public function test_admin_can_mark_all_notifications_as_read(): void
    {
        Reservation::create([
            'reservation_code' => 'HL-ALL-001',
            'customer_id' => $this->customer->id,
            'package_id' => $this->package->id,
            'event_date' => Carbon::now()->addDays(10)->toDateString(),
            'session' => 'EVENING',
            'estimated_pax' => 200,
            'total_amount' => 50000000,
            'status' => 'PENDING',
            'reservation_type' => 'LOCK_DATE',
        ]);

        $response = $this->actingAs($this->admin)->postJson(route('admin.notifications.mark-all-read'));

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
            'unread_count' => 0,
            'total_count' => 0,
        ]);

        /** @var AdminNotificationService $service */
        $service = app(AdminNotificationService::class);
        $this->assertEquals(0, $service->getUnreadCount($this->admin->id));
    }
}
