<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Support\Localities;
use Illuminate\View\View;

class LocalityController extends Controller
{
    public function __invoke(string $slug): View
    {
        $locality = Localities::find($slug);
        abort_if(!$locality, 404);

        $query = Property::query()->active()->forRent()->with(['photos', 'amenities']);

        if (!empty($locality['city_only'])) {
            $query->where('city', $locality['city']);
        } else {
            $query->where('locality', $locality['match']);
        }

        $properties = $query->latest('published_at')->paginate(12);

        $minRent = (clone $query)->min('rent_npr');
        $maxRent = (clone $query)->max('rent_npr');

        return view('rentals-in', [
            'locality' => $locality,
            'slug' => $slug,
            'properties' => $properties,
            'minRent' => $minRent,
            'maxRent' => $maxRent,
            'totalCount' => $properties->total(),
        ]);
    }
}
