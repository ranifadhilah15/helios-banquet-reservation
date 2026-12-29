<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryEvent;
use App\Services\ImageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GalleryAdminController extends Controller
{
    public function __construct(
        protected ImageService $imageService
    ) {}

    /**
     * Display a listing of gallery events in admin.
     */
    public function index(): View
    {
        $events = GalleryEvent::latest('event_date')->paginate(10);

        return view('admin.gallery.index', compact('events'));
    }

    /**
     * Show form for creating new gallery event.
     */
    public function create(): View
    {
        return view('admin.gallery.create');
    }

    /**
     * Store new gallery event with image handling.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:WEDDING,CORPORATE,BIRTHDAY,GALA_DINNER,OTHER'],
            'event_date' => ['required', 'date'],
            'pax_count' => ['nullable', 'integer', 'min:1'],
            'caption' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $imagePath = $request->input('image_url');

        if ($request->hasFile('image')) {
            $imagePath = $this->imageService->compressAndConvertToWebp(
                $request->file('image'),
                'gallery',
                1920,
                80
            );
        }

        if (! $imagePath) {
            $imagePath = 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1200&q=80';
        }

        GalleryEvent::create([
            'title' => $request->input('title'),
            'category' => $request->input('category'),
            'event_date' => $request->input('event_date'),
            'pax_count' => $request->input('pax_count'),
            'image_path' => $imagePath,
            'caption' => $request->input('caption'),
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Dokumentasi acara berhasil dikompresi ke WebP dan dipublikasikan!');
    }

    /**
     * Show the form for editing the specified gallery event.
     */
    public function edit(int $id): View
    {
        $event = GalleryEvent::findOrFail($id);

        return view('admin.gallery.edit', compact('event'));
    }

    /**
     * Update the specified gallery event.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $event = GalleryEvent::findOrFail($id);

        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:WEDDING,CORPORATE,BIRTHDAY,GALA_DINNER,OTHER'],
            'event_date' => ['required', 'date'],
            'pax_count' => ['nullable', 'integer', 'min:1'],
            'caption' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $imagePath = $event->image_path;

        if ($request->hasFile('image')) {
            $imagePath = $this->imageService->compressAndConvertToWebp(
                $request->file('image'),
                'gallery',
                1920,
                80
            );
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->input('image_url');
        }

        $event->update([
            'title' => $request->input('title'),
            'category' => $request->input('category'),
            'event_date' => $request->input('event_date'),
            'pax_count' => $request->input('pax_count'),
            'image_path' => $imagePath,
            'caption' => $request->input('caption'),
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Dokumentasi acara berhasil diperbarui!');
    }

    /**
     * Remove the specified gallery event.
     */
    public function destroy(int $id): RedirectResponse
    {
        $event = GalleryEvent::findOrFail($id);
        $event->delete();

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Dokumentasi acara berhasil dihapus dari galeri.');
    }
}
