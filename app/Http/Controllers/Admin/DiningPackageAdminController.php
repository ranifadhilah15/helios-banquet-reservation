<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiningPackage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DiningPackageAdminController extends Controller
{
    /**
     * Display a listing of the dining packages.
     */
    public function index(): View
    {
        $packages = DiningPackage::withCount('reservations')->latest()->paginate(10);

        return view('admin.dining_packages.index', compact('packages'));
    }

    /**
     * Show the form for creating a new dining package.
     */
    public function create(): View
    {
        return view('admin.dining_packages.create');
    }

    /**
     * Store a newly created dining package in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'min_pax' => ['required', 'integer', 'min:1'],
            'max_pax' => ['required', 'integer', 'min:1', 'gte:min_pax'],
            'description' => ['nullable', 'string', 'max:1500'],
            'menu_inclusions' => ['nullable', 'string'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $inclusions = [];
        if ($request->filled('menu_inclusions')) {
            $lines = explode("\n", $request->input('menu_inclusions'));
            $inclusions = array_values(array_filter(array_map('trim', $lines)));
        }

        $slug = Str::slug($request->input('name'));
        $originalSlug = $slug;
        $counter = 1;
        while (DiningPackage::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }

        DiningPackage::create([
            'name' => $request->input('name'),
            'slug' => $slug,
            'price' => $request->input('price'),
            'min_pax' => $request->input('min_pax'),
            'max_pax' => $request->input('max_pax'),
            'description' => $request->input('description'),
            'menu_inclusions' => $inclusions,
            'image_path' => $request->input('image_url') ?: 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1200&q=80',
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.dining-packages.index')
            ->with('success', 'Paket Dining Restoran berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified dining package.
     */
    public function edit(int $id): View
    {
        $package = DiningPackage::findOrFail($id);

        return view('admin.dining_packages.edit', compact('package'));
    }

    /**
     * Update the specified dining package in storage.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $package = DiningPackage::findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'min_pax' => ['required', 'integer', 'min:1'],
            'max_pax' => ['required', 'integer', 'min:1', 'gte:min_pax'],
            'description' => ['nullable', 'string', 'max:1500'],
            'menu_inclusions' => ['nullable', 'string'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $inclusions = [];
        if ($request->filled('menu_inclusions')) {
            $lines = explode("\n", $request->input('menu_inclusions'));
            $inclusions = array_values(array_filter(array_map('trim', $lines)));
        }

        $package->update([
            'name' => $request->input('name'),
            'price' => $request->input('price'),
            'min_pax' => $request->input('min_pax'),
            'max_pax' => $request->input('max_pax'),
            'description' => $request->input('description'),
            'menu_inclusions' => $inclusions,
            'image_path' => $request->input('image_url') ?: $package->image_path,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.dining-packages.index')
            ->with('success', 'Paket Dining Restoran berhasil diperbarui.');
    }

    /**
     * Remove the specified dining package from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        $package = DiningPackage::findOrFail($id);
        $name = $package->name;
        $package->delete();

        return redirect()->route('admin.dining-packages.index')
            ->with('success', "Paket Dining '{$name}' berhasil dihapus.");
    }
}
