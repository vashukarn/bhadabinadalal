<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function overview(): View
    {
        $user = auth()->user();
        $properties = $user->properties()->with('photos')->latest()->get();
        $propertyIds = $properties->pluck('id');

        return view('dashboard.overview', [
            'user' => $user,
            'stats' => [
                'listings' => $properties->count(),
                'listings_published' => $properties->where('status', 'published')->count(),
                'cap' => Property::MAX_PER_USER,
                'saved' => $user->favorites()->count(),
                'bids_received_open' => Bid::query()->whereIn('property_id', $propertyIds)->open()->count(),
                'bids_received_total' => Bid::query()->whereIn('property_id', $propertyIds)->count(),
                'bids_sent_open' => $user->bidsMade()->open()->count(),
                'reveals_total' => $properties->loadCount('reveals')->sum('reveals_count'),
                'views_total' => $properties->sum('view_count'),
            ],
            'recentProperties' => $properties->take(3),
            'recentBidsReceived' => Bid::query()
                ->whereIn('property_id', $propertyIds)
                ->with(['property', 'renter'])
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }

    public function listings(): View
    {
        $user = auth()->user();
        $properties = $user->properties()->with('photos')->withCount('reveals')->latest()->get();

        return view('dashboard.listings', [
            'properties' => $properties,
            'cap' => Property::MAX_PER_USER,
            'remaining' => $user->remainingListingSlots(),
        ]);
    }

    public function bidsReceived(): View
    {
        $propertyIds = auth()->user()->properties()->pluck('id');
        $bids = Bid::query()
            ->whereIn('property_id', $propertyIds)
            ->with(['property.photos', 'renter'])
            ->latest()
            ->paginate(20);

        return view('dashboard.bids-received', ['bids' => $bids]);
    }

    public function bidsSent(): View
    {
        $bids = auth()->user()->bidsMade()
            ->with(['property.photos', 'property.owner'])
            ->latest()
            ->paginate(20);

        return view('dashboard.bids-sent', ['bids' => $bids]);
    }

    public function saved(): View
    {
        $properties = auth()->user()
            ->favorites()
            ->with(['photos', 'amenities'])
            ->orderByPivot('created_at', 'desc')
            ->paginate(12);

        return view('dashboard.saved', ['properties' => $properties]);
    }

    public function conversations(): View
    {
        $userId = auth()->id();
        $conversations = \App\Models\Conversation::query()
            ->where(function ($q) use ($userId) {
                $q->where('owner_id', $userId)->orWhere('renter_id', $userId);
            })
            ->with(['property.photos', 'owner', 'renter'])
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at')
            ->get();

        return view('dashboard.conversations', [
            'conversations' => $conversations,
            'firebaseEnabled' => (bool) config('firebase.enabled'),
        ]);
    }

    public function profile(): View
    {
        return view('dashboard.profile', ['user' => auth()->user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $user->update($data);

        return back()->with('flash', 'Profile updated.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $request->user()->update(['password' => Hash::make($request->new_password)]);

        return back()->with('flash', 'Password updated.');
    }
}
