<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventPackage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventPackageAdminController extends Controller
{
    /**
     * Display a listing of the hall & banquet event packages.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $query = EventPackage::withCount('reservations')->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $packages = $query->paginate(9)->withQueryString();

        return view('admin.event_packages.index', compact('packages', 'search'));
    }

    /**
     * Show the form for creating a new hall & banquet event package.
     */
    public function create(): View
    {
        return view('admin.event_packages.create');
    }

    /**
     * Store a newly created hall & banquet event package in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price_per_pax' => ['required', 'numeric', 'min:0'],
            'min_pax' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:1500'],
            'facilities_included' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $facilities = [];
        if ($request->filled('facilities_included')) {
            $lines = explode("\n", $request->input('facilities_included'));
            $facilities = array_values(array_filter(array_map('trim', $lines)));
        }

        $slug = Str::slug($request->input('name'));
        $originalSlug = $slug;
        $counter = 1;
        while (EventPackage::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }

        EventPackage::create([
            'name' => $request->input('name'),
            'slug' => $slug,
            'price_per_pax' => $request->input('price_per_pax'),
            'min_pax' => $request->input('min_pax'),
            'description' => $request->input('description'),
            'facilities_included' => $facilities,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.event-packages.index')
            ->with('success', 'Paket Hall & Banquet berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified hall & banquet event package.
     */
    public function edit(int $id): View
    {
        $package = EventPackage::findOrFail($id);

        return view('admin.event_packages.edit', compact('package'));
    }

    /**
     * Update the specified hall & banquet event package in storage.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $package = EventPackage::findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price_per_pax' => ['required', 'numeric', 'min:0'],
            'min_pax' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:1500'],
            'facilities_included' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $facilities = [];
        if ($request->filled('facilities_included')) {
            $lines = explode("\n", $request->input('facilities_included'));
            $facilities = array_values(array_filter(array_map('trim', $lines)));
        }

        $package->update([
            'name' => $request->input('name'),
            'price_per_pax' => $request->input('price_per_pax'),
            'min_pax' => $request->input('min_pax'),
            'description' => $request->input('description'),
            'facilities_included' => $facilities,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.event-packages.index')
            ->with('success', 'Paket Hall & Banquet berhasil diperbarui.');
    }

    /**
     * Remove the specified hall & banquet event package from storage.
     */
    public function destroy(int $id): RedirectResponse
    {
        $package = EventPackage::withCount('reservations')->findOrFail($id);

        if ($package->reservations_count > 0) {
            return redirect()->route('admin.event-packages.index')
                ->with('error', "Paket Hall '{$package->name}' tidak dapat dihapus karena telah memiliki {$package->reservations_count} riwayat reservasi. Anda dapat menonaktifkan status paket agar tidak muncul di halaman publik.");
        }

        $name = $package->name;
        $package->delete();

        return redirect()->route('admin.event-packages.index')
            ->with('success', "Paket Hall '{$name}' berhasil dihapus.");
    }
}
