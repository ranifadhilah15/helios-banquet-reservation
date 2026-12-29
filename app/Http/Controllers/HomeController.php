<?php

namespace App\Http\Controllers;

use App\Models\EventPackage;
use App\Models\GalleryEvent;
use App\Models\MenuItem;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Display the Helios luxury restaurant & banquet landing page.
     */
    public function index(): View
    {
        $packages = EventPackage::where('is_active', true)->get();
        $menuItems = MenuItem::where('is_available', true)->get();
        $featuredEvents = GalleryEvent::where('is_featured', true)->latest()->take(6)->get();

        return view('home', compact('packages', 'menuItems', 'featuredEvents'));
    }
}
