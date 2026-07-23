<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $properties = $user->properties()->with('photos')->latest()->get();

        return view('owner.properties.index', [
            'properties' => $properties,
            'cap' => Property::MAX_PER_USER,
            'remaining' => $user->remainingListingSlots(),
        ]);
    }

    public function create(): View|RedirectResponse
    {
        $user = auth()->user();

        if (!$user->isPhoneVerified()) {
            return redirect()->route('phone.verify')
                ->with('flash', 'Verify your phone to start posting listings.');
        }

        if (!$user->canPostMoreProperties()) {
            return redirect()->route('owner.properties.index')
                ->with('flash', "You've reached the limit of ".Property::MAX_PER_USER." listings. Delete an old one to post a new one.");
        }

        return view('owner.properties.create');
    }

    public function edit(Property $property): View
    {
        Gate::authorize('update', $property);

        return view('owner.properties.edit', ['property' => $property]);
    }

    public function destroy(Property $property): RedirectResponse
    {
        Gate::authorize('delete', $property);

        foreach ($property->photos as $photo) {
            if (!str_starts_with($photo->path, 'http')) {
                Storage::disk('public')->delete($photo->path);
            }
        }
        $property->delete();

        return redirect()->route('owner.properties.index')->with('flash', 'Listing removed.');
    }

    public function togglePublish(Property $property): RedirectResponse
    {
        Gate::authorize('update', $property);

        if ($property->status === 'published') {
            $property->update(['status' => 'draft']);
            return back()->with('flash', 'Listing unpublished.');
        }

        $property->update([
            'status' => 'published',
            'published_at' => $property->published_at ?? now(),
            'expires_at' => now()->addDays(Property::LISTING_TTL_DAYS),
        ]);

        return back()->with('flash', 'Listing is live.');
    }

    public function renew(Property $property): RedirectResponse
    {
        Gate::authorize('update', $property);
        $property->renew();
        return back()->with('flash', 'Listing renewed for '.Property::LISTING_TTL_DAYS.' more days.');
    }
}
