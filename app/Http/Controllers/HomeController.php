<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $featured = Property::query()
            ->active()
            ->forRent()
            ->with('photos')
            ->latest('published_at')
            ->limit(8)
            ->get();

        return view('home', [
            'featured' => $featured,
        ]);
    }
}
