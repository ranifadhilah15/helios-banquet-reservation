<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\EventPackage;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventPackageAdminFeatureTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'email' => 'admin@helios.com',
        ]);
    }

    public function test_guest_cannot_access_event_packages_admin(): void
    {
        $response = $this->get('/admin/event-packages');
        $response->assertRedirect('/admin/login');
    }

    public function test_admin_can_view_event_packages_index(): void
    {
        EventPackage::create([
            'name' => 'Royal Imperial Wedding',
            'slug' => 'royal-imperial-wedding',
            'price_per_pax' => 350000,
            'min_pax' => 150,
            'description' => 'Paket pernikahan megah',
            'facilities_included' => ['Grand Hall 6 Jam', 'Full AC Central'],
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/event-packages');

        $response->assertStatus(200);
        $response->assertSee('Royal Imperial Wedding');
        $response->assertSee('Rp 350.000');
        $response->assertSee('Min. 150 Pax');
        $response->assertSee('Grand Hall 6 Jam');
    }

    public function test_admin_can_search_event_packages(): void
    {
        EventPackage::create([
            'name' => 'Executive Corporate Gala',
            'slug' => 'executive-corporate-gala',
            'price_per_pax' => 200000,
            'min_pax' => 80,
            'description' => 'Paket pertemuan korporat',
            'is_active' => true,
        ]);

        EventPackage::create([
            'name' => 'Sweet Seventeen Celebration',
            'slug' => 'sweet-seventeen-celebration',
            'price_per_pax' => 180000,
            'min_pax' => 50,
            'description' => 'Pesta ulang tahun mewah',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/event-packages?search=Corporate');

        $response->assertStatus(200);
        $response->assertSee('Executive Corporate Gala');
        $response->assertDontSee('Sweet Seventeen Celebration');
    }

    public function test_admin_can_view_create_page(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/event-packages/create');

        $response->assertStatus(200);
        $response->assertSee('Formulir Paket Hall');
    }

    public function test_admin_can_store_new_event_package(): void
    {
        $facilitiesText = "Ballroom Utama 6 Jam\nSound System 15.000W\nLED Screen Videotron 6x4m\nRuang Rias VIP";

        $response = $this->actingAs($this->admin)->post('/admin/event-packages', [
            'name' => 'Crown Platinum Banquet',
            'price_per_pax' => 450000,
            'min_pax' => 200,
            'description' => 'Paket perayaan termegah dengan kapasitas besar',
            'facilities_included' => $facilitiesText,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.event-packages.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('event_packages', [
            'name' => 'Crown Platinum Banquet',
            'slug' => 'crown-platinum-banquet',
            'price_per_pax' => 450000,
            'min_pax' => 200,
            'is_active' => true,
        ]);

        $package = EventPackage::where('slug', 'crown-platinum-banquet')->first();
        $this->assertIsArray($package->facilities_included);
        $this->assertCount(4, $package->facilities_included);
        $this->assertEquals('Ballroom Utama 6 Jam', $package->facilities_included[0]);
    }

    public function test_admin_can_view_edit_page(): void
    {
        $package = EventPackage::create([
            'name' => 'Sapphire Intimate Gala',
            'slug' => 'sapphire-intimate-gala',
            'price_per_pax' => 300000,
            'min_pax' => 75,
            'description' => 'Paket intim keluarga',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->get("/admin/event-packages/{$package->id}/edit");

        $response->assertStatus(200);
        $response->assertSee('Sapphire Intimate Gala');
        $response->assertSee('300000');
    }

    public function test_admin_can_update_event_package(): void
    {
        $package = EventPackage::create([
            'name' => 'Ruby Celebration Package',
            'slug' => 'ruby-celebration-package',
            'price_per_pax' => 220000,
            'min_pax' => 60,
            'description' => 'Deskripsi lama',
            'facilities_included' => ['Fasilitas 1'],
            'is_active' => true,
        ]);

        $newFacilities = "Fasilitas 1 Updated\nFasilitas 2 Baru";

        $response = $this->actingAs($this->admin)->put("/admin/event-packages/{$package->id}", [
            'name' => 'Ruby Celebration Package Deluxe',
            'price_per_pax' => 260000,
            'min_pax' => 80,
            'description' => 'Deskripsi baru yang diperbarui',
            'facilities_included' => $newFacilities,
            'is_active' => '0',
        ]);

        $response->assertRedirect(route('admin.event-packages.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('event_packages', [
            'id' => $package->id,
            'name' => 'Ruby Celebration Package Deluxe',
            'price_per_pax' => 260000,
            'min_pax' => 80,
            'is_active' => false,
        ]);

        $updated = $package->fresh();
        $this->assertCount(2, $updated->facilities_included);
        $this->assertEquals('Fasilitas 1 Updated', $updated->facilities_included[0]);
    }

    public function test_admin_can_delete_event_package_without_reservations(): void
    {
        $package = EventPackage::create([
            'name' => 'Empty Package To Delete',
            'slug' => 'empty-package-to-delete',
            'price_per_pax' => 150000,
            'min_pax' => 50,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->delete("/admin/event-packages/{$package->id}");

        $response->assertRedirect(route('admin.event-packages.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('event_packages', ['id' => $package->id]);
    }

    public function test_admin_cannot_delete_event_package_with_reservations(): void
    {
        $package = EventPackage::create([
            'name' => 'Booked Wedding Package',
            'slug' => 'booked-wedding-package',
            'price_per_pax' => 400000,
            'min_pax' => 100,
            'is_active' => true,
        ]);

        $customer = Customer::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@test.com',
            'phone_number' => '081234567890',
        ]);

        Reservation::create([
            'reservation_code' => 'HL-TEST-PKG-01',
            'customer_id' => $customer->id,
            'package_id' => $package->id,
            'event_date' => Carbon::now()->addDays(30)->toDateString(),
            'session' => 'EVENING',
            'estimated_pax' => 150,
            'status' => 'CONFIRMED',
            'total_amount' => 60000000,
        ]);

        $response = $this->actingAs($this->admin)->delete("/admin/event-packages/{$package->id}");

        $response->assertRedirect(route('admin.event-packages.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('event_packages', ['id' => $package->id]);
    }
}
