<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuItemAdminNavigationFeatureTest extends TestCase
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

    public function test_menu_index_stores_active_filters_in_session(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/menu?category=MAIN_COURSE&page=2&search=wagyu');

        $response->assertStatus(200);
        $response->assertSessionHas('admin_menu_filters', [
            'category' => 'MAIN_COURSE',
            'search' => 'wagyu',
            'page' => '2',
        ]);
    }

    public function test_edit_page_renders_back_and_cancel_links_with_filters_and_anchor(): void
    {
        $menuItem = MenuItem::create([
            'name' => 'Wagyu Striploin A5',
            'category' => 'MAIN_COURSE',
            'price' => 550000,
            'description' => 'Miyazaki A5 Wagyu Beef',
            'image_path' => 'https://images.unsplash.com/sample.jpg',
            'is_available' => true,
        ]);

        $response = $this->actingAs($this->admin)->get("/admin/menu/{$menuItem->id}/edit?category=MAIN_COURSE&page=2&search=wagyu");

        $response->assertStatus(200);
        $response->assertSee('category=MAIN_COURSE');
        $response->assertSee('page=2');
        $response->assertSee('search=wagyu');
        $response->assertSee("#menu-item-{$menuItem->id}");
    }

    public function test_update_menu_item_redirects_back_to_active_category_page_search_and_anchor(): void
    {
        $menuItem = MenuItem::create([
            'name' => 'Grilled Salmon Herb',
            'category' => 'MAIN_COURSE',
            'price' => 220000,
            'description' => 'Norwegian salmon with dill sauce',
            'image_path' => 'https://images.unsplash.com/sample.jpg',
            'is_available' => true,
        ]);

        $response = $this->actingAs($this->admin)->put("/admin/menu/{$menuItem->id}", [
            'name' => 'Grilled Salmon Herb Butter Supreme',
            'category' => 'MAIN_COURSE',
            'price' => 245000,
            'description' => 'Norwegian salmon with herb butter glaze',
            'image_url' => 'https://images.unsplash.com/updated-sample.jpg',
            'is_available' => '1',
            'ref_category' => 'MAIN_COURSE',
            'ref_page' => 2,
            'ref_search' => 'salmon',
        ]);

        $expectedUrl = route('admin.menu.index', [
            'category' => 'MAIN_COURSE',
            'page' => 2,
            'search' => 'salmon',
        ])."#menu-item-{$menuItem->id}";

        $response->assertRedirect($expectedUrl);
        $response->assertSessionHas('success');
        $response->assertSessionHas('updated_item_id', $menuItem->id);

        $this->assertDatabaseHas('menu_items', [
            'id' => $menuItem->id,
            'name' => 'Grilled Salmon Herb Butter Supreme',
            'price' => 245000,
            'image_path' => 'https://images.unsplash.com/updated-sample.jpg',
        ]);
    }

    public function test_update_menu_item_falls_back_to_session_filters_when_not_in_request(): void
    {
        $menuItem = MenuItem::create([
            'name' => 'Truffle Fries Starter',
            'category' => 'APPETIZER',
            'price' => 85000,
            'description' => 'Hand-cut fries with truffle oil',
            'image_path' => 'https://images.unsplash.com/fries.jpg',
            'is_available' => true,
        ]);

        $response = $this->actingAs($this->admin)
            ->withSession([
                'admin_menu_filters' => [
                    'category' => 'APPETIZER',
                    'page' => 3,
                    'search' => 'truffle',
                ],
            ])
            ->put("/admin/menu/{$menuItem->id}", [
                'name' => 'Truffle Parmesan Fries',
                'category' => 'APPETIZER',
                'price' => 95000,
                'description' => 'Hand-cut fries with white truffle oil & parmesan',
                'image_url' => 'https://images.unsplash.com/fries.jpg',
                'is_available' => '1',
            ]);

        $expectedUrl = route('admin.menu.index', [
            'category' => 'APPETIZER',
            'page' => 3,
            'search' => 'truffle',
        ])."#menu-item-{$menuItem->id}";

        $response->assertRedirect($expectedUrl);
        $response->assertSessionHas('updated_item_id', $menuItem->id);

        $this->assertDatabaseHas('menu_items', [
            'id' => $menuItem->id,
            'name' => 'Truffle Parmesan Fries',
            'price' => 95000,
        ]);
    }

    public function test_create_menu_item_redirects_to_new_item_category_with_anchor(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/menu', [
            'name' => 'Molten Chocolate Souffle',
            'category' => 'DESSERT',
            'price' => 110000,
            'description' => 'Warm Valrhona chocolate souffle',
            'image_url' => 'https://images.unsplash.com/souffle.jpg',
            'is_available' => '1',
            'ref_category' => 'DESSERT',
        ]);

        $created = MenuItem::where('name', 'Molten Chocolate Souffle')->firstOrFail();

        $expectedUrl = route('admin.menu.index', [
            'category' => 'DESSERT',
        ])."#menu-item-{$created->id}";

        $response->assertRedirect($expectedUrl);
        $response->assertSessionHas('updated_item_id', $created->id);
    }

    public function test_destroy_menu_item_preserves_active_category_page_and_search(): void
    {
        $menuItem = MenuItem::create([
            'name' => 'Temporary Soup',
            'category' => 'APPETIZER',
            'price' => 70000,
            'description' => 'Soup of the day',
            'image_path' => 'https://images.unsplash.com/soup.jpg',
            'is_available' => true,
        ]);

        $response = $this->actingAs($this->admin)->delete("/admin/menu/{$menuItem->id}", [
            'ref_category' => 'APPETIZER',
            'ref_page' => 2,
            'ref_search' => 'soup',
        ]);

        $expectedUrl = route('admin.menu.index', [
            'category' => 'APPETIZER',
            'page' => 2,
            'search' => 'soup',
        ]);

        $response->assertRedirect($expectedUrl);
        $this->assertDatabaseMissing('menu_items', ['id' => $menuItem->id]);
    }
}
