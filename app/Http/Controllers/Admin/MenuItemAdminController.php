<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Services\ImageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MenuItemAdminController extends Controller
{
    public function __construct(
        protected ImageService $imageService
    ) {}

    /**
     * Display a listing of the restaurant menu items.
     */
    public function index(Request $request): View
    {
        $category = $request->query('category');
        $search = $request->query('search');

        // Store active category, page, and search in session for reliable fallback across navigations
        $request->session()->put('admin_menu_filters', [
            'category' => $category,
            'search' => $search,
            'page' => $request->query('page'),
        ]);

        $query = MenuItem::query()->latest();

        if ($category && in_array($category, ['APPETIZER', 'MAIN_COURSE', 'DESSERT', 'BEVERAGE', 'SIGNATURE'])) {
            $query->where('category', $category);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $menuItems = $query->paginate(12)->withQueryString();

        $categories = [
            'SIGNATURE' => 'Chef Signature',
            'APPETIZER' => 'Appetizer & Starter',
            'MAIN_COURSE' => 'Main Course',
            'DESSERT' => 'Dessert & Pastry',
            'BEVERAGE' => 'Beverage (Non-Alcohol)',
        ];

        return view('admin.menu.index', compact('menuItems', 'categories', 'category', 'search'));
    }

    /**
     * Show the form for creating a new menu item.
     */
    public function create(Request $request): View
    {
        $categories = [
            'SIGNATURE' => 'Chef Signature',
            'APPETIZER' => 'Appetizer & Starter',
            'MAIN_COURSE' => 'Main Course',
            'DESSERT' => 'Dessert & Pastry',
            'BEVERAGE' => 'Beverage (Non-Alcohol)',
        ];

        $refCategory = $request->query('category', $request->session()->get('admin_menu_filters.category'));
        $refPage = $request->query('page', $request->session()->get('admin_menu_filters.page'));
        $refSearch = $request->query('search', $request->session()->get('admin_menu_filters.search'));

        return view('admin.menu.create', compact('categories', 'refCategory', 'refPage', 'refSearch'));
    }

    /**
     * Store a newly created menu item in storage with WebP image processing.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:APPETIZER,MAIN_COURSE,DESSERT,BEVERAGE,SIGNATURE'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'is_available' => ['nullable', 'boolean'],
            'ref_category' => ['nullable', 'string'],
            'ref_page' => ['nullable', 'integer'],
            'ref_search' => ['nullable', 'string'],
        ]);

        $imagePath = $request->input('image_url');

        if ($request->hasFile('image')) {
            $imagePath = $this->imageService->compressAndConvertToWebp(
                $request->file('image'),
                'menu',
                1200,
                80
            );
        }

        if (! $imagePath) {
            $imagePath = 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=800&q=80';
        }

        $menuItem = MenuItem::create([
            'name' => $request->input('name'),
            'category' => $request->input('category'),
            'price' => $request->input('price'),
            'description' => $request->input('description'),
            'image_path' => $imagePath,
            'is_available' => $request->boolean('is_available', true),
        ]);

        $hasCustomFilter = $request->filled('ref_category') || $request->session()->has('admin_menu_filters.category');
        if ($hasCustomFilter) {
            $targetCategory = $request->input('ref_category', $request->session()->get('admin_menu_filters.category'));
            $redirectParams = array_filter(['category' => $targetCategory]);

            return redirect()->to(route('admin.menu.index', $redirectParams).'#menu-item-'.$menuItem->id)
                ->with('success', 'Menu hidangan berhasil ditambahkan dan gambar dikompresi ke WebP!')
                ->with('updated_item_id', $menuItem->id);
        }

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu hidangan berhasil ditambahkan dan gambar dikompresi ke WebP!')
            ->with('updated_item_id', $menuItem->id);
    }

    /**
     * Show the form for editing the specified menu item.
     */
    public function edit(Request $request, int $id): View
    {
        $menuItem = MenuItem::findOrFail($id);

        $categories = [
            'SIGNATURE' => 'Chef Signature',
            'APPETIZER' => 'Appetizer & Starter',
            'MAIN_COURSE' => 'Main Course',
            'DESSERT' => 'Dessert & Pastry',
            'BEVERAGE' => 'Beverage (Non-Alcohol)',
        ];

        $refCategory = $request->query('category', $request->session()->get('admin_menu_filters.category'));
        $refPage = $request->query('page', $request->session()->get('admin_menu_filters.page'));
        $refSearch = $request->query('search', $request->session()->get('admin_menu_filters.search'));

        return view('admin.menu.edit', compact('menuItem', 'categories', 'refCategory', 'refPage', 'refSearch'));
    }

    /**
     * Update the specified menu item in storage.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $menuItem = MenuItem::findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:APPETIZER,MAIN_COURSE,DESSERT,BEVERAGE,SIGNATURE'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'is_available' => ['nullable', 'boolean'],
            'ref_category' => ['nullable', 'string'],
            'ref_page' => ['nullable', 'integer'],
            'ref_search' => ['nullable', 'string'],
        ]);

        $imagePath = $menuItem->image_path;

        if ($request->hasFile('image')) {
            $imagePath = $this->imageService->compressAndConvertToWebp(
                $request->file('image'),
                'menu',
                1200,
                80
            );
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->input('image_url');
        }

        $menuItem->update([
            'name' => $request->input('name'),
            'category' => $request->input('category'),
            'price' => $request->input('price'),
            'description' => $request->input('description'),
            'image_path' => $imagePath,
            'is_available' => $request->boolean('is_available'),
        ]);

        $sessionFilters = $request->session()->get('admin_menu_filters', []);

        $refCategory = $request->input('ref_category', $request->query('category', $sessionFilters['category'] ?? null));
        $refPage = $request->input('ref_page', $request->query('page', $sessionFilters['page'] ?? null));
        $refSearch = $request->input('ref_search', $request->query('search', $sessionFilters['search'] ?? null));

        $redirectParams = array_filter([
            'category' => $refCategory,
            'page' => $refPage,
            'search' => $refSearch,
        ], fn ($value) => ! is_null($value) && $value !== '');

        if (! empty($redirectParams) || $request->has('ref_category')) {
            $targetUrl = route('admin.menu.index', $redirectParams).'#menu-item-'.$menuItem->id;

            return redirect()->to($targetUrl)
                ->with('success', 'Menu hidangan berhasil diperbarui!')
                ->with('updated_item_id', $menuItem->id);
        }

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu hidangan berhasil diperbarui!')
            ->with('updated_item_id', $menuItem->id);
    }

    /**
     * Remove the specified menu item from storage.
     */
    public function destroy(Request $request, int $id): RedirectResponse
    {
        $menuItem = MenuItem::findOrFail($id);
        $menuItem->delete();

        $sessionFilters = $request->session()->get('admin_menu_filters', []);

        $refCategory = $request->input('ref_category', $request->query('category', $sessionFilters['category'] ?? null));
        $refPage = $request->input('ref_page', $request->query('page', $sessionFilters['page'] ?? null));
        $refSearch = $request->input('ref_search', $request->query('search', $sessionFilters['search'] ?? null));

        $redirectParams = array_filter([
            'category' => $refCategory,
            'page' => $refPage,
            'search' => $refSearch,
        ], fn ($value) => ! is_null($value) && $value !== '');

        return redirect()->route('admin.menu.index', $redirectParams)
            ->with('success', 'Menu hidangan berhasil dihapus.');
    }
}
