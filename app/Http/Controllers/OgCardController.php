<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Services\OgCardRenderer;
use App\Support\Localities;
use Illuminate\Http\RedirectResponse;

class OgCardController extends Controller
{
    public function __construct(private readonly OgCardRenderer $renderer) {}

    public function property(string $slug): RedirectResponse
    {
        $property = Property::query()->where('slug', $slug)->firstOrFail();
        $url = $this->renderer->forProperty($property);
        return redirect()->away($url, 302);
    }

    public function locality(string $slug): RedirectResponse
    {
        $locality = Localities::find($slug);
        abort_if(!$locality, 404);

        $count = Property::query()->active()->where('locality', $locality['match'] ?? $locality['name'])->count();
        $minRent = Property::query()->active()->where('locality', $locality['match'] ?? $locality['name'])->min('rent_npr');
        $maxRent = Property::query()->active()->where('locality', $locality['match'] ?? $locality['name'])->max('rent_npr');

        $url = $this->renderer->forLocality($locality['name'], $count, $minRent, $maxRent);
        return redirect()->away($url, 302);
    }
}
