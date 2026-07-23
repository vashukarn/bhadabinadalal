<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    public function index(): View
    {
        $properties = auth()->user()
            ->favorites()
            ->with(['photos', 'amenities'])
            ->orderByPivot('created_at', 'desc')
            ->paginate(12);

        return view('favorites.index', ['properties' => $properties]);
    }

    public function toggle(Property $property): RedirectResponse
    {
        auth()->user()->favorites()->toggle($property->id);

        return back();
    }
}
