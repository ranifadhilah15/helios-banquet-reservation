<?php

namespace App\Http\Controllers;

use App\Models\GalleryEvent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display the banquet events portfolio gallery with category filter.
     */
    public function index(Request $request): View
    {
        $selectedCategory = $request->query('category', 'ALL');

        $query = GalleryEvent::query()->latest('event_date');

        if ($selectedCategory !== 'ALL' && in_array($selectedCategory, ['WEDDING', 'CORPORATE', 'BIRTHDAY', 'GALA_DINNER', 'OTHER'])) {
            $query->where('category', $selectedCategory);
        }

        $events = $query->paginate(12)->withQueryString();

        $categories = [
            'ALL' => 'Semua Acara',
            'WEDDING' => 'Wedding & Engagement',
            'CORPORATE' => 'Corporate Gathering',
            'BIRTHDAY' => 'Birthday & Anniversary',
            'GALA_DINNER' => 'Gala Dinner',
            'OTHER' => 'Special Events',
        ];

        return view('gallery.index', compact('events', 'categories', 'selectedCategory'));
    }
}
